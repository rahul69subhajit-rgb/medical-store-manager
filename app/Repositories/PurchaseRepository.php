<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class PurchaseRepository
{
    /** @return array{rows: array<int, array<string, mixed>>, total: int} */
    public static function paginate(string $search, int $limit, int $offset): array
    {
        $pdo = Database::pdo();
        $where = $search !== '' ? 'WHERE p.invoice_number ILIKE :search OR s.name ILIKE :search2' : '';
        $params = [];
        if ($search !== '') {
            $params = ['search' => '%' . $search . '%', 'search2' => '%' . $search . '%'];
        }
        $count = $pdo->prepare(
            "SELECT COUNT(*) FROM purchases p LEFT JOIN suppliers s ON s.id = p.supplier_id {$where}"
        );
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $stmt = $pdo->prepare(
            "SELECT p.*, s.name AS supplier_name
             FROM purchases p JOIN suppliers s ON s.id = p.supplier_id
             {$where} ORDER BY p.purchase_date DESC, p.id DESC LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return ['rows' => $stmt->fetchAll(), 'total' => $total];
    }

    /** @return array<string, mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT p.*, s.name AS supplier_name, u.name AS created_by_name
             FROM purchases p JOIN suppliers s ON s.id = p.supplier_id
             LEFT JOIN users u ON u.id = p.created_by WHERE p.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** @return array<int, array<string, mixed>> */
    public static function items(int $id): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT pi.*, m.name AS medicine_name, b.batch_number, b.expiry_date
             FROM purchase_items pi JOIN medicines m ON m.id = pi.medicine_id
             LEFT JOIN stock_batches b ON b.id = pi.batch_id
             WHERE pi.purchase_id = :id ORDER BY pi.id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    /**
     * @param array<string, mixed> $header
     * @param array<int, array<string, mixed>> $items
     */
    public static function create(array $header, array $items, int $userId, string $prefix): int
    {
        return Database::transaction(static function (\PDO $pdo) use ($header, $items, $userId, $prefix): int {
            $id = (int) $pdo->query("SELECT nextval(pg_get_serial_sequence('purchases', 'id'))")->fetchColumn();
            $invoice = $prefix . '-PUR-' . date('Y') . '-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
            $subtotal = 0.0;
            $tax = 0.0;
            foreach ($items as $item) {
                $line = (float) $item['quantity'] * (float) $item['unit_cost'];
                $subtotal += $line;
                $tax += $line * ((float) $item['gst_rate'] / 100);
            }
            $tax = round($tax, 2);
            $total = round($subtotal + $tax, 2);

            $stmt = $pdo->prepare(
                'INSERT INTO purchases (id, invoice_number, supplier_id, purchase_date, subtotal,
                    tax_amount, total, notes, created_by) OVERRIDING SYSTEM VALUE
                 VALUES (:id, :invoice, :supplier, :date, :subtotal, :tax, :total, :notes, :user)'
            );
            $stmt->execute([
                'id' => $id,
                'invoice' => $invoice,
                'supplier' => (int) $header['supplier_id'],
                'date' => (string) $header['purchase_date'],
                'subtotal' => round($subtotal, 2),
                'tax' => $tax,
                'total' => $total,
                'notes' => (string) $header['notes'],
                'user' => $userId,
            ]);

            $itemStmt = $pdo->prepare(
                'INSERT INTO purchase_items (purchase_id, medicine_id, batch_id, quantity, unit_cost, line_total)
                 VALUES (:purchase, :medicine, :batch, :quantity, :cost, :total)'
            );
            $batchStmt = $pdo->prepare(
                'INSERT INTO stock_batches (medicine_id, batch_number, expiry_date, quantity_received,
                    quantity_available, purchase_price, supplier_id, purchase_id)
                 VALUES (:medicine, :batch_number, :expiry, :quantity, :quantity2, :cost, :supplier, :purchase)'
            );
            $priceStmt = $pdo->prepare('UPDATE medicines SET purchase_price = :cost WHERE id = :id');
            foreach ($items as $item) {
                $batchStmt->execute([
                    'medicine' => (int) $item['medicine_id'],
                    'batch_number' => (string) $item['batch_number'],
                    'expiry' => (string) $item['expiry_date'],
                    'quantity' => (int) $item['quantity'],
                    'quantity2' => (int) $item['quantity'],
                    'cost' => (float) $item['unit_cost'],
                    'supplier' => (int) $header['supplier_id'],
                    'purchase' => $id,
                ]);
                $batchId = (int) $pdo->lastInsertId('stock_batches_id_seq');
                $itemStmt->execute([
                    'purchase' => $id,
                    'medicine' => (int) $item['medicine_id'],
                    'batch' => $batchId,
                    'quantity' => (int) $item['quantity'],
                    'cost' => (float) $item['unit_cost'],
                    'total' => round((float) $item['quantity'] * (float) $item['unit_cost'], 2),
                ]);
                $priceStmt->execute(['cost' => (float) $item['unit_cost'], 'id' => (int) $item['medicine_id']]);
            }
            return $id;
        });
    }
}
