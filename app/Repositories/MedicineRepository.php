<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class MedicineRepository
{
    private const SELECT = "SELECT m.*, c.name AS category_name,
            COALESCE(SUM(b.quantity_available), 0)::int AS stock,
            MIN(b.expiry_date) FILTER (WHERE b.quantity_available > 0) AS next_expiry
        FROM medicines m
        LEFT JOIN categories c ON c.id = m.category_id
        LEFT JOIN stock_batches b ON b.medicine_id = m.id";

    /** @return array<string, mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare(self::SELECT . ' WHERE m.id = :id GROUP BY m.id, c.name LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** @return array<int, array<string, mixed>> */
    public static function active(): array
    {
        return Database::pdo()->query(
            'SELECT m.id, m.name, m.mrp, m.unit, m.gst_rate,
                    COALESCE(SUM(b.quantity_available), 0)::int AS stock
             FROM medicines m LEFT JOIN stock_batches b ON b.medicine_id = m.id
             WHERE m.is_active = true
             GROUP BY m.id ORDER BY m.name'
        )->fetchAll();
    }

    /** @return array{rows: array<int, array<string, mixed>>, total: int} */
    public static function paginate(string $search, int $categoryId, string $status, int $limit, int $offset): array
    {
        $pdo = Database::pdo();
        $where = ['m.is_active = true'];
        $params = [];
        if ($search !== '') {
            $where[] = '(m.name ILIKE :search OR m.generic_name ILIKE :search2 OR m.manufacturer ILIKE :search3)';
            $params['search'] = '%' . $search . '%';
            $params['search2'] = '%' . $search . '%';
            $params['search3'] = '%' . $search . '%';
        }
        if ($categoryId > 0) {
            $where[] = 'm.category_id = :category';
            $params['category'] = $categoryId;
        }
        $having = self::having($status);
        $sql = self::SELECT . ' WHERE ' . implode(' AND ', $where) . ' GROUP BY m.id, c.name ' . $having;

        $count = $pdo->prepare('SELECT COUNT(*) FROM (' . $sql . ') t');
        foreach ($params as $key => $value) {
            $count->bindValue(':' . $key, $value);
        }
        $count->execute();
        $total = (int) $count->fetchColumn();

        $stmt = $pdo->prepare($sql . ' ORDER BY m.name LIMIT :limit OFFSET :offset');
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return ['rows' => $stmt->fetchAll(), 'total' => $total];
    }

    private static function having(string $status): string
    {
        return match ($status) {
            'low' => 'HAVING COALESCE(SUM(b.quantity_available), 0) > 0
                      AND COALESCE(SUM(b.quantity_available), 0) <= m.reorder_level',
            'out' => 'HAVING COALESCE(SUM(b.quantity_available), 0) = 0',
            'expiring' => "HAVING MIN(b.expiry_date) FILTER (WHERE b.quantity_available > 0)
                           BETWEEN CURRENT_DATE AND CURRENT_DATE + INTERVAL '30 days'",
            'expired' => "HAVING MIN(b.expiry_date) FILTER (WHERE b.quantity_available > 0) < CURRENT_DATE",
            default => '',
        };
    }

    /** @param array<string, mixed> $data */
    public static function create(array $data): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO medicines (name, generic_name, category_id, manufacturer, unit, mrp,
                purchase_price, gst_rate, reorder_level, description)
             VALUES (:name, :generic, :category, :manufacturer, :unit, :mrp, :cost,
                     :gst, :reorder, :description) RETURNING id'
        );
        $stmt->execute(self::params($data));
        return (int) $stmt->fetchColumn();
    }

    /** @param array<string, mixed> $data */
    public static function update(int $id, array $data): void
    {
        $params = self::params($data);
        $params['id'] = $id;
        $params['active'] = (bool) $data['is_active'];
        $stmt = Database::pdo()->prepare(
            'UPDATE medicines SET name = :name, generic_name = :generic, category_id = :category,
                manufacturer = :manufacturer, unit = :unit, mrp = :mrp, purchase_price = :cost,
                gst_rate = :gst, reorder_level = :reorder, description = :description,
                is_active = :active WHERE id = :id'
        );
        $stmt->execute($params);
    }

    /** @param array<string, mixed> $data */
    private static function params(array $data): array
    {
        return [
            'name' => $data['name'],
            'generic' => $data['generic_name'],
            'category' => $data['category_id'] > 0 ? $data['category_id'] : null,
            'manufacturer' => $data['manufacturer'],
            'unit' => $data['unit'],
            'mrp' => (float) $data['mrp'],
            'cost' => (float) $data['purchase_price'],
            'gst' => (float) $data['gst_rate'],
            'reorder' => (int) $data['reorder_level'],
            'description' => $data['description'],
        ];
    }

    public static function deactivate(int $id): void
    {
        $stmt = Database::pdo()->prepare('UPDATE medicines SET is_active = false WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
