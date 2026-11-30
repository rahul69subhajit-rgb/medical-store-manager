<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class SaleRepository
{
    /** @return array{rows: array<int, array<string, mixed>>, total: int} */
    public static function paginate(string $search, string $from, string $to, int $limit, int $offset): array
    {
        $pdo = Database::pdo();
        $where = [];
        $params = [];
        if ($search !== '') {
            $where[] = '(s.invoice_number ILIKE :search OR c.name ILIKE :search2)';
            $params['search'] = '%' . $search . '%';
            $params['search2'] = '%' . $search . '%';
        }
        if ($from !== '') {
            $where[] = 's.sale_date >= :from';
            $params['from'] = $from;
        }
        if ($to !== '') {
            $where[] = 's.sale_date <= :to';
            $params['to'] = $to;
        }
        $clause = $where === [] ? '' : 'WHERE ' . implode(' AND ', $where);
        $count = $pdo->prepare("SELECT COUNT(*) FROM sales s LEFT JOIN customers c ON c.id = s.customer_id {$clause}");
        foreach ($params as $key => $value) {
            $count->bindValue(':' . $key, $value);
        }
        $count->execute();
        $total = (int) $count->fetchColumn();

        $stmt = $pdo->prepare(
            "SELECT s.*, c.name AS customer_name, u.name AS created_by_name,
                    (SELECT COUNT(*) FROM sale_items si WHERE si.sale_id = s.id) AS item_count
             FROM sales s LEFT JOIN customers c ON c.id = s.customer_id
             LEFT JOIN users u ON u.id = s.created_by
             {$clause} ORDER BY s.sale_date DESC, s.id DESC LIMIT :limit OFFSET :offset"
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
            'SELECT s.*, c.name AS customer_name, c.phone AS customer_phone, c.address AS customer_address,
                    u.name AS created_by_name, st.store_name, st.store_address, st.store_phone,
                    st.store_email, st.gst_number, st.drug_license_no, st.invoice_prefix
             FROM sales s LEFT JOIN customers c ON c.id = s.customer_id
             LEFT JOIN users u ON u.id = s.created_by CROSS JOIN settings st
             WHERE s.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** @return array<int, array<string, mixed>> */
    public static function items(int $id): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT si.*, m.name AS medicine_name, m.generic_name, m.unit, b.batch_number, b.expiry_date
             FROM sale_items si JOIN medicines m ON m.id = si.medicine_id
             LEFT JOIN stock_batches b ON b.id = si.batch_id
             WHERE si.sale_id = :id ORDER BY si.id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    /**
     * Allocates stock first expiry first out inside one transaction.
     *
     * @param array<string, mixed> $header
     * @param array<int, array<string, mixed>> $items
     */
    public static function create(array $header, array $items, int $userId, string $prefix): int
    {
        return Database::transaction(static function (\PDO $pdo) use ($header, $items, $userId, $prefix): int {
            $id = (int) $pdo->query("SELECT nextval(pg_get_serial_sequence('sales', 'id'))")->fetchColumn();
            $invoice = $prefix . '-' . date('Y') . '-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);

            $medicineStmt = $pdo->prepare('SELECT name, mrp, gst_rate FROM medicines WHERE id = :id AND is_active = true');
            $batchStmt = $pdo->prepare(
                'SELECT id, quantity_available FROM stock_batches
                 WHERE medicine_id = :id AND quantity_available > 0 AND expiry_date >= CURRENT_DATE
                 ORDER BY expiry_date ASC, id ASC FOR UPDATE'
            );
            $deductStmt = $pdo->prepare(
                'UPDATE stock_batches SET quantity_available = quantity_available - :qty WHERE id = :id'
            );
            $itemStmt = $pdo->prepare(
                'INSERT INTO sale_items (sale_id, medicine_id, batch_id, quantity, unit_price,
                    gst_rate, line_subtotal, line_tax, line_total)
                 VALUES (:sale, :medicine, :batch, :quantity, :price, :gst,
                         :subtotal, :tax, :total)'
            );

            $lines = [];
            $subtotal = 0.0;
            $taxTotal = 0.0;
            foreach ($items as $item) {
                $medicineId = (int) $item['medicine_id'];
                $needed = (int) $item['quantity'];
                $medicineStmt->execute(['id' => $medicineId]);
                $medicine = $medicineStmt->fetch();
                if ($medicine === false) {
                    throw new \InvalidArgumentException('One of the selected medicines is not available.');
                }
                $batchStmt->execute(['id' => $medicineId]);
                $batches = $batchStmt->fetchAll();
                $available = array_sum(array_map(static fn (array $b): int => (int) $b['quantity_available'], $batches));
                if ($available < $needed) {
                    throw new \InvalidArgumentException(
                        'Not enough sellable stock for ' . (string) $medicine['name'] . '.'
                    );
                }
                $remaining = $needed;
                $unitPrice = (float) $medicine['mrp'];
                $gst = (float) $medicine['gst_rate'];
                foreach ($batches as $batch) {
                    if ($remaining <= 0) {
                        break;
                    }
                    $take = min($remaining, (int) $batch['quantity_available']);
                    $deductStmt->execute(['qty' => $take, 'id' => (int) $batch['id']]);
                    $lineSubtotal = round($take * $unitPrice, 2);
                    $lineTax = round($lineSubtotal * $gst / 100, 2);
                    $lines[] = [
                        'medicine' => $medicineId,
                        'batch' => (int) $batch['id'],
                        'quantity' => $take,
                        'price' => $unitPrice,
                        'gst' => $gst,
                        'subtotal' => $lineSubtotal,
                        'tax' => $lineTax,
                        'total' => round($lineSubtotal + $lineTax, 2),
                    ];
                    $subtotal += $lineSubtotal;
                    $taxTotal += $lineTax;
                    $remaining -= $take;
                }
            }
            if ($lines === []) {
                throw new \InvalidArgumentException('Add at least one medicine to the bill.');
            }

            $discount = min((float) $header['discount'], $subtotal);
            $taxTotal = round($taxTotal, 2);
            $grandTotal = round($subtotal - $discount + $taxTotal, 2);
            $saleStmt = $pdo->prepare(
                'INSERT INTO sales (id, invoice_number, customer_id, subtotal, discount, tax_total,
                    grand_total, payment_method, sale_date, created_by) OVERRIDING SYSTEM VALUE
                 VALUES (:id, :invoice, :customer, :subtotal, :discount, :tax, :total,
                         :method, :date, :user)'
            );
            $saleStmt->execute([
                'id' => $id,
                'invoice' => $invoice,
                'customer' => (int) $header['customer_id'] > 0 ? (int) $header['customer_id'] : null,
                'subtotal' => round($subtotal, 2),
                'discount' => round($discount, 2),
                'tax' => $taxTotal,
                'total' => $grandTotal,
                'method' => (string) $header['payment_method'],
                'date' => (string) $header['sale_date'],
                'user' => $userId,
            ]);
            foreach ($lines as $line) {
                $itemStmt->execute([
                    'sale' => $id,
                    'medicine' => $line['medicine'],
                    'batch' => $line['batch'],
                    'quantity' => $line['quantity'],
                    'price' => $line['price'],
                    'gst' => $line['gst'],
                    'subtotal' => $line['subtotal'],
                    'tax' => $line['tax'],
                    'total' => $line['total'],
                ]);
            }
            return $id;
        });
    }
}
