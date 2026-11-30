<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class ReportRepository
{
    /** @return array<string, mixed> */
    public static function data(string $type, string $from, string $to): array
    {
        $from = $from === '' ? '1900-01-01' : $from;
        $to = $to === '' ? '2999-12-31' : $to;
        return match ($type) {
            'purchases' => self::purchases($from, $to),
            'stock' => self::stock(),
            'expiry' => self::expiry(),
            'profit' => self::profit($from, $to),
            default => self::sales($from, $to),
        };
    }

    /** @return array<int, string> */
    public static function types(): array
    {
        return ['sales', 'purchases', 'profit', 'stock', 'expiry'];
    }

    /** @return array<string, mixed> */
    private static function sales(string $from, string $to): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT s.invoice_number, s.sale_date, COALESCE(c.name, :walkin) AS customer,
                    (SELECT COUNT(*) FROM sale_items si WHERE si.sale_id = s.id) AS items,
                    s.subtotal, s.discount, s.tax_total, s.grand_total, s.payment_method
             FROM sales s LEFT JOIN customers c ON c.id = s.customer_id
             WHERE s.sale_date BETWEEN :from AND :to
             ORDER BY s.sale_date DESC, s.id DESC'
        );
        $stmt->execute(['walkin' => 'Walk in', 'from' => $from, 'to' => $to]);
        $rows = $stmt->fetchAll();
        return [
            'type' => 'sales',
            'label' => 'Sales report',
            'columns' => ['Invoice', 'Date', 'Customer', 'Items', 'Subtotal', 'Discount', 'Tax', 'Total', 'Payment'],
            'rows' => $rows,
            'kpis' => [
                ['label' => 'Net revenue', 'value' => money(array_sum(array_map(static fn (array $r): float => (float) $r['grand_total'], $rows)))],
                ['label' => 'Transactions', 'value' => (string) count($rows)],
                ['label' => 'Tax collected', 'value' => money(array_sum(array_map(static fn (array $r): float => (float) $r['tax_total'], $rows)))],
                ['label' => 'Discount given', 'value' => money(array_sum(array_map(static fn (array $r): float => (float) $r['discount'], $rows)))],
            ],
        ];
    }

    /** @return array<string, mixed> */
    private static function purchases(string $from, string $to): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT p.invoice_number, p.purchase_date, s.name AS supplier,
                    (SELECT COUNT(*) FROM purchase_items pi WHERE pi.purchase_id = p.id) AS items,
                    p.subtotal, p.tax_amount, p.total
             FROM purchases p JOIN suppliers s ON s.id = p.supplier_id
             WHERE p.purchase_date BETWEEN :from AND :to
             ORDER BY p.purchase_date DESC, p.id DESC'
        );
        $stmt->execute(['from' => $from, 'to' => $to]);
        $rows = $stmt->fetchAll();
        return [
            'type' => 'purchases',
            'label' => 'Purchase report',
            'columns' => ['Invoice', 'Date', 'Supplier', 'Items', 'Subtotal', 'Tax', 'Total'],
            'rows' => $rows,
            'kpis' => [
                ['label' => 'Procurement cost', 'value' => money(array_sum(array_map(static fn (array $r): float => (float) $r['total'], $rows)))],
                ['label' => 'Orders', 'value' => (string) count($rows)],
                ['label' => 'Tax paid', 'value' => money(array_sum(array_map(static fn (array $r): float => (float) $r['tax_amount'], $rows)))],
                ['label' => 'Average order', 'value' => money($rows === [] ? 0 : array_sum(array_map(static fn (array $r): float => (float) $r['total'], $rows)) / count($rows))],
            ],
        ];
    }

    /** @return array<string, mixed> */
    private static function profit(string $from, string $to): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT m.name AS medicine, SUM(si.quantity) AS units,
                    SUM(si.line_subtotal) AS revenue,
                    SUM(si.quantity * COALESCE(b.purchase_price, m.purchase_price)) AS cost,
                    SUM(si.line_subtotal) - SUM(si.quantity * COALESCE(b.purchase_price, m.purchase_price)) AS profit
             FROM sale_items si
             JOIN sales s ON s.id = si.sale_id
             JOIN medicines m ON m.id = si.medicine_id
             LEFT JOIN stock_batches b ON b.id = si.batch_id
             WHERE s.sale_date BETWEEN :from AND :to
             GROUP BY m.id ORDER BY profit DESC'
        );
        $stmt->execute(['from' => $from, 'to' => $to]);
        $rows = $stmt->fetchAll();
        return [
            'type' => 'profit',
            'label' => 'Profit report',
            'columns' => ['Medicine', 'Units', 'Revenue', 'Cost', 'Profit'],
            'rows' => $rows,
            'kpis' => [
                ['label' => 'Gross profit', 'value' => money(array_sum(array_map(static fn (array $r): float => (float) $r['profit'], $rows)))],
                ['label' => 'Revenue', 'value' => money(array_sum(array_map(static fn (array $r): float => (float) $r['revenue'], $rows)))],
                ['label' => 'Cost of goods', 'value' => money(array_sum(array_map(static fn (array $r): float => (float) $r['cost'], $rows)))],
                ['label' => 'Products sold', 'value' => (string) count($rows)],
            ],
        ];
    }

    /** @return array<string, mixed> */
    private static function stock(): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT m.name AS medicine, COALESCE(c.name, :uncategorised) AS category,
                    COALESCE(SUM(b.quantity_available), 0)::int AS stock,
                    m.reorder_level, m.mrp,
                    CASE WHEN COALESCE(SUM(b.quantity_available), 0) = 0 THEN :out
                         WHEN COALESCE(SUM(b.quantity_available), 0) <= m.reorder_level THEN :low
                         ELSE :healthy END AS status
             FROM medicines m
             LEFT JOIN categories c ON c.id = m.category_id
             LEFT JOIN stock_batches b ON b.medicine_id = m.id
             WHERE m.is_active = true GROUP BY m.id, c.name ORDER BY m.name'
        );
        $stmt->execute([
            'uncategorised' => 'Uncategorised',
            'out' => 'out',
            'low' => 'low',
            'healthy' => 'healthy',
        ]);
        $rows = $stmt->fetchAll();
        return [
            'type' => 'stock',
            'label' => 'Stock report',
            'columns' => ['Medicine', 'Category', 'Stock', 'Reorder level', 'MRP', 'Status'],
            'rows' => $rows,
            'kpis' => [
                ['label' => 'Products', 'value' => (string) count($rows)],
                ['label' => 'Units in stock', 'value' => number_format((float) array_sum(array_map(static fn (array $r): float => (float) $r['stock'], $rows)))],
                ['label' => 'Stock value', 'value' => money(array_sum(array_map(static fn (array $r): float => (float) $r['stock'] * (float) $r['mrp'], $rows)))],
                ['label' => 'Low stock items', 'value' => (string) count(array_filter($rows, static fn (array $r): bool => $r['status'] !== 'healthy'))],
            ],
        ];
    }

    /** @return array<string, mixed> */
    private static function expiry(): array
    {
        $rows = Database::pdo()->query(
            'SELECT m.name AS medicine, b.batch_number, b.expiry_date,
                    b.quantity_available AS units, (b.expiry_date - CURRENT_DATE) AS days_left,
                    round(b.quantity_available * b.purchase_price, 2) AS value
             FROM stock_batches b JOIN medicines m ON m.id = b.medicine_id
             WHERE b.quantity_available > 0
             ORDER BY b.expiry_date ASC'
        )->fetchAll();
        $soon = array_filter($rows, static fn (array $r): bool => (int) $r['days_left'] <= 30);
        return [
            'type' => 'expiry',
            'label' => 'Expiry report',
            'columns' => ['Medicine', 'Batch', 'Expiry', 'Units', 'Days left', 'Value'],
            'rows' => $rows,
            'kpis' => [
                ['label' => 'Batches tracked', 'value' => (string) count($rows)],
                ['label' => 'Expiring soon', 'value' => (string) count($soon)],
                ['label' => 'Value at risk', 'value' => money(array_sum(array_map(static fn (array $r): float => (float) $r['value'], $soon)))],
                ['label' => 'Already expired', 'value' => (string) count(array_filter($rows, static fn (array $r): bool => (int) $r['days_left'] < 0))],
            ],
        ];
    }
}
