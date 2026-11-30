<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class InventoryRepository
{
    /**
     * Available batches ordered first expiry first out.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function fefoBatches(int $medicineId): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT b.*, s.name AS supplier_name
             FROM stock_batches b LEFT JOIN suppliers s ON s.id = b.supplier_id
             WHERE b.medicine_id = :id AND b.quantity_available > 0
             ORDER BY b.expiry_date ASC, b.id ASC'
        );
        $stmt->execute(['id' => $medicineId]);
        return $stmt->fetchAll();
    }

    /**
     * @return array<int, array<string, mixed>> all medicines with sellable stock
     */
    public static function sellable(): array
    {
        return Database::pdo()->query(
            'SELECT m.id, m.name, m.mrp, m.gst_rate, m.unit,
                    SUM(b.quantity_available)::int AS stock,
                    MIN(b.expiry_date) AS first_expiry
             FROM medicines m JOIN stock_batches b ON b.medicine_id = m.id
             WHERE m.is_active = true AND b.quantity_available > 0 AND b.expiry_date >= CURRENT_DATE
             GROUP BY m.id ORDER BY m.name'
        )->fetchAll();
    }

    /** @return array{rows: array<int, array<string, mixed>>, total: int} */
    public static function batches(string $search, string $status, int $limit, int $offset): array
    {
        $pdo = Database::pdo();
        $where = ['b.quantity_available > 0'];
        $params = [];
        if ($search !== '') {
            $where[] = '(m.name ILIKE :search OR b.batch_number ILIKE :search2)';
            $params['search'] = '%' . $search . '%';
            $params['search2'] = '%' . $search . '%';
        }
        $where = match ($status) {
            'expiring' => [...$where, "b.expiry_date BETWEEN CURRENT_DATE AND CURRENT_DATE + INTERVAL '30 days'"],
            'expired' => [...$where, 'b.expiry_date < CURRENT_DATE'],
            default => $where,
        };
        $clause = 'WHERE ' . implode(' AND ', $where);

        $count = $pdo->prepare("SELECT COUNT(*) FROM stock_batches b JOIN medicines m ON m.id = b.medicine_id {$clause}");
        foreach ($params as $key => $value) {
            $count->bindValue(':' . $key, $value);
        }
        $count->execute();
        $total = (int) $count->fetchColumn();

        $stmt = $pdo->prepare(
            "SELECT b.*, m.name AS medicine_name, m.reorder_level, s.name AS supplier_name
             FROM stock_batches b
             JOIN medicines m ON m.id = b.medicine_id
             LEFT JOIN suppliers s ON s.id = b.supplier_id
             {$clause} ORDER BY b.expiry_date ASC, m.name LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return ['rows' => $stmt->fetchAll(), 'total' => $total];
    }

    /** @return array<int, array<string, mixed>> */
    public static function lowStock(): array
    {
        return Database::pdo()->query(
            'SELECT m.id, m.name, m.reorder_level, COALESCE(SUM(b.quantity_available), 0)::int AS stock
             FROM medicines m LEFT JOIN stock_batches b ON b.medicine_id = m.id
             WHERE m.is_active = true GROUP BY m.id HAVING COALESCE(SUM(b.quantity_available), 0) <= m.reorder_level
             ORDER BY stock ASC LIMIT 8'
        )->fetchAll();
    }

    /** @return array<int, array<string, mixed>> */
    public static function expiringSoon(): array
    {
        return Database::pdo()->query(
            "SELECT b.id, b.batch_number, b.expiry_date, b.quantity_available,
                    m.name AS medicine_name, (b.expiry_date - CURRENT_DATE) AS days_left
             FROM stock_batches b JOIN medicines m ON m.id = b.medicine_id
             WHERE b.quantity_available > 0 AND b.expiry_date <= CURRENT_DATE + INTERVAL '30 days'
             ORDER BY b.expiry_date ASC LIMIT 8"
        )->fetchAll();
    }

    /** @param array<string, mixed> $data */
    public static function adjust(array $data, int $userId): void
    {
        Database::transaction(static function (\PDO $pdo) use ($data, $userId): void {
            $type = (string) $data['adjustment_type'];
            $delta = $type === 'increase' ? abs((int) $data['quantity']) : -abs((int) $data['quantity']);
            $batchId = (int) $data['batch_id'];
            $stmt = $pdo->prepare(
                'UPDATE stock_batches SET quantity_available = quantity_available + :delta
                 WHERE id = :id AND quantity_available + :delta2 >= 0'
            );
            $stmt->execute(['delta' => $delta, 'delta2' => $delta, 'id' => $batchId]);
            if ($stmt->rowCount() === 0) {
                throw new \InvalidArgumentException('That adjustment would make the batch stock negative.');
            }
            $stmt = $pdo->prepare(
                'INSERT INTO stock_adjustments
                    (medicine_id, batch_id, adjustment_type, quantity_delta, reason_code, reason, created_by)
                 VALUES ((SELECT medicine_id FROM stock_batches WHERE id = :id), :id2, :type, :delta,
                         :reason_code, :reason, :user)'
            );
            $stmt->execute([
                'id' => $batchId,
                'id2' => $batchId,
                'type' => $type,
                'delta' => $delta,
                'reason_code' => $data['reason_code'],
                'reason' => $data['reason'],
                'user' => $userId,
            ]);
        });
    }

    /** @return array<int, array<string, mixed>> */
    public static function batchOptions(): array
    {
        return Database::pdo()->query(
            'SELECT b.id, b.batch_number, b.expiry_date, b.quantity_available, m.name AS medicine_name
             FROM stock_batches b JOIN medicines m ON m.id = b.medicine_id
             WHERE b.quantity_available > 0 ORDER BY m.name, b.expiry_date'
        )->fetchAll();
    }
}
