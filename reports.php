<?php
/**
 * Reports & Analytics Hub
 * Medical Store Management System
 */

$page_title = 'Financial & Inventory Reports';
require_once __DIR__ . '/includes/header.php';
require_login();
require_once __DIR__ . '/includes/sidebar.php';
require_once __DIR__ . '/includes/topbar.php';

$db = getDB();

$report_type = $_GET['type'] ?? 'sales';
$start_date = $_GET['start_date'] ?? date('Y-m-01'); // 1st of current month
$end_date = $_GET['end_date'] ?? date('Y-m-d');

// 1. Sales Summary for Date Range
$sales_summary_stmt = $db->prepare("
    SELECT COUNT(id) AS total_invoices, 
           COALESCE(SUM(total_amount), 0) AS gross_sales, 
           COALESCE(SUM(discount), 0) AS total_discounts, 
           COALESCE(SUM(tax), 0) AS total_taxes, 
           COALESCE(SUM(final_amount), 0) AS net_revenue 
    FROM sales 
    WHERE sale_date BETWEEN ? AND ?
");
$sales_summary_stmt->bind_param("ss", $start_date, $end_date);
$sales_summary_stmt->execute();
$sales_summary = $sales_summary_stmt->get_result()->fetch_assoc();
$sales_summary_stmt->close();

// 2. Purchases Summary for Date Range
$pur_summary_stmt = $db->prepare("
    SELECT COUNT(id) AS total_purchases, 
           COALESCE(SUM(total_amount), 0) AS total_purchase_cost,
           COALESCE(SUM(quantity), 0) AS total_units_inward
    FROM purchases 
    WHERE purchase_date BETWEEN ? AND ?
");
$pur_summary_stmt->bind_param("ss", $start_date, $end_date);
$pur_summary_stmt->execute();
$pur_summary = $pur_summary_stmt->get_result()->fetch_assoc();
$pur_summary_stmt->close();

// 3. Profit Calculation for Date Range
$profit_stmt = $db->prepare("
    SELECT COALESCE(SUM((si.selling_price - m.purchase_price) * si.quantity), 0) AS calculated_profit
    FROM sale_items si
    JOIN sales s ON si.sale_id = s.id
    JOIN medicines m ON si.medicine_id = m.id
    WHERE s.sale_date BETWEEN ? AND ?
");
$profit_stmt->bind_param("ss", $start_date, $end_date);
$profit_stmt->execute();
$profit_data = $profit_stmt->get_result()->fetch_assoc();
$calculated_profit = (float)$profit_data['calculated_profit'];
$profit_stmt->close();

// Query based on Selected Report Type
if ($report_type === 'sales') {
    $report_stmt = $db->prepare("
        SELECT s.*, COALESCE(c.customer_name, 'Counter Patient') AS customer_name 
        FROM sales s 
        LEFT JOIN customers c ON s.customer_id = c.id 
        WHERE s.sale_date BETWEEN ? AND ? 
        ORDER BY s.id DESC
    ");
    $report_stmt->bind_param("ss", $start_date, $end_date);
    $report_stmt->execute();
    $report_rows = $report_stmt->get_result();
} elseif ($report_type === 'purchases') {
    $report_stmt = $db->prepare("
        SELECT p.*, s.supplier_name, m.medicine_name, m.batch_number 
        FROM purchases p 
        LEFT JOIN suppliers s ON p.supplier_id = s.id 
        LEFT JOIN medicines m ON p.medicine_id = m.id 
        WHERE p.purchase_date BETWEEN ? AND ? 
        ORDER BY p.id DESC
    ");
    $report_stmt->bind_param("ss", $start_date, $end_date);
    $report_stmt->execute();
    $report_rows = $report_stmt->get_result();
} elseif ($report_type === 'low_stock') {
    $report_rows = $db->query("
        SELECT m.*, COALESCE(s.supplier_name, 'N/A') AS supplier_name 
        FROM medicines m 
        LEFT JOIN suppliers s ON m.supplier_id = s.id 
        WHERE m.quantity <= m.minimum_stock 
        ORDER BY m.quantity ASC
    ");
} elseif ($report_type === 'expiry') {
    $report_rows = $db->query("
        SELECT m.*, COALESCE(s.supplier_name, 'N/A') AS supplier_name 
        FROM medicines m 
        LEFT JOIN suppliers s ON m.supplier_id = s.id 
        WHERE m.expiry_date <= DATE_ADD(CURDATE(), INTERVAL 90 DAY) 
        ORDER BY m.expiry_date ASC
    ");
}
?>

<!-- Page Header & Actions -->
<div class="page-actions-bar no-print">
    <div class="page-title-group">
        <h2>Executive Store Reports</h2>
        <p>Comprehensive audit logs, revenue balances, and stock inventory sheets</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-primary" onclick="window.print();">
            <i data-lucide="printer"></i>
            <span>Print Report</span>
        </button>
    </div>
</div>

<!-- Filters & Date Range Selection Bar -->
<div class="filter-search-card no-print">
    <form method="GET" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" style="display: flex; gap: 14px; width: 100%; flex-wrap: wrap; align-items: center;">
        <div style="display: flex; align-items: center; gap: 8px;">
            <label class="form-label" style="margin: 0;">Report Type:</label>
            <select name="type" class="filter-select" onchange="this.form.submit()">
                <option value="sales" <?= ($report_type === 'sales') ? 'selected' : '' ?>>Sales Report</option>
                <option value="purchases" <?= ($report_type === 'purchases') ? 'selected' : '' ?>>Procurement Report</option>
                <option value="low_stock" <?= ($report_type === 'low_stock') ? 'selected' : '' ?>>Low Stock Alert Report</option>
                <option value="expiry" <?= ($report_type === 'expiry') ? 'selected' : '' ?>>Expiry Audit Report</option>
            </select>
        </div>

        <?php if ($report_type === 'sales' || $report_type === 'purchases'): ?>
            <div style="display: flex; align-items: center; gap: 8px;">
                <label class="form-label" style="margin: 0;">From:</label>
                <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>" class="filter-select">
            </div>

            <div style="display: flex; align-items: center; gap: 8px;">
                <label class="form-label" style="margin: 0;">To:</label>
                <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>" class="filter-select">
            </div>

            <button type="submit" class="btn btn-secondary btn-sm">
                <i data-lucide="calendar"></i> Update Report
            </button>
        <?php endif; ?>
    </form>
</div>

<!-- Financial Summary KPIs for Date Range -->
<div class="bento-kpi-grid">
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Sales Revenue</span>
            <div class="kpi-icon-wrapper kpi-green">
                <i data-lucide="wallet"></i>
            </div>
        </div>
        <div class="kpi-value"><?= CURRENCY_SYMBOL ?><?= number_format($sales_summary['net_revenue'], 2) ?></div>
        <div class="kpi-footer">
            <span class="badge badge-success"><?= $sales_summary['total_invoices'] ?> Invoices</span>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Procurement Cost</span>
            <div class="kpi-icon-wrapper kpi-blue">
                <i data-lucide="truck"></i>
            </div>
        </div>
        <div class="kpi-value"><?= CURRENCY_SYMBOL ?><?= number_format($pur_summary['total_purchase_cost'], 2) ?></div>
        <div class="kpi-footer">
            <span class="badge badge-info"><?= $pur_summary['total_units_inward'] ?> units inward</span>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Estimated Gross Profit</span>
            <div class="kpi-icon-wrapper kpi-teal">
                <i data-lucide="trending-up"></i>
            </div>
        </div>
        <div class="kpi-value"><?= CURRENCY_SYMBOL ?><?= number_format($calculated_profit, 2) ?></div>
        <div class="kpi-footer">
            <span class="badge badge-success">Margin realized</span>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Tax Collected (GST)</span>
            <div class="kpi-icon-wrapper kpi-purple">
                <i data-lucide="percent"></i>
            </div>
        </div>
        <div class="kpi-value"><?= CURRENCY_SYMBOL ?><?= number_format($sales_summary['total_taxes'], 2) ?></div>
        <div class="kpi-footer">
            <span class="badge badge-secondary">Govt. Tax Liability</span>
        </div>
    </div>
</div>

<!-- Detailed Data Sheet Card -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i data-lucide="file-spreadsheet"></i>
            <span>
                <?php 
                if ($report_type === 'sales') echo "Sales Breakdown (" . date('d M Y', strtotime($start_date)) . " to " . date('d M Y', strtotime($end_date)) . ")";
                elseif ($report_type === 'purchases') echo "Inward Purchases Breakdown (" . date('d M Y', strtotime($start_date)) . " to " . date('d M Y', strtotime($end_date)) . ")";
                elseif ($report_type === 'low_stock') echo "Critical Stock Shortages List";
                elseif ($report_type === 'expiry') echo "Expiring / Expired Drugs Inspection List";
                ?>
            </span>
        </h3>
    </div>

    <div class="table-responsive">
        <?php if ($report_type === 'sales'): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Subtotal</th>
                        <th>Discount</th>
                        <th>Tax</th>
                        <th>Final Amount</th>
                        <th>Method</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($report_rows && $report_rows->num_rows > 0): ?>
                        <?php while ($r = $report_rows->fetch_assoc()): ?>
                            <tr>
                                <td><strong style="font-family: monospace; color: var(--primary);"><?= htmlspecialchars($r['invoice_number']) ?></strong></td>
                                <td><?= htmlspecialchars($r['customer_name']) ?></td>
                                <td><?= date('d M Y', strtotime($r['sale_date'])) ?></td>
                                <td><?= CURRENCY_SYMBOL ?><?= number_format($r['total_amount'], 2) ?></td>
                                <td style="color: var(--success);">- <?= CURRENCY_SYMBOL ?><?= number_format($r['discount'], 2) ?></td>
                                <td><?= CURRENCY_SYMBOL ?><?= number_format($r['tax'], 2) ?></td>
                                <td><strong><?= CURRENCY_SYMBOL ?><?= number_format($r['final_amount'], 2) ?></strong></td>
                                <td><span class="badge badge-secondary"><?= htmlspecialchars($r['payment_method']) ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="8" style="text-align: center; padding: 24px; color: var(--text-light);">No sales in this date range.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php elseif ($report_type === 'purchases'): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Supplier</th>
                        <th>Medicine</th>
                        <th>Quantity</th>
                        <th>Unit Rate</th>
                        <th>Total Cost</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($report_rows && $report_rows->num_rows > 0): ?>
                        <?php while ($r = $report_rows->fetch_assoc()): ?>
                            <tr>
                                <td><strong style="font-family: monospace; color: var(--primary);"><?= htmlspecialchars($r['invoice_number']) ?></strong></td>
                                <td><?= htmlspecialchars($r['supplier_name']) ?></td>
                                <td><?= htmlspecialchars($r['medicine_name']) ?> (<?= htmlspecialchars($r['batch_number']) ?>)</td>
                                <td><strong><?= $r['quantity'] ?> units</strong></td>
                                <td><?= CURRENCY_SYMBOL ?><?= number_format($r['purchase_price'], 2) ?></td>
                                <td><strong><?= CURRENCY_SYMBOL ?><?= number_format($r['total_amount'], 2) ?></strong></td>
                                <td><?= date('d M Y', strtotime($r['purchase_date'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align: center; padding: 24px; color: var(--text-light);">No purchases in this date range.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php elseif ($report_type === 'low_stock'): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Medicine</th>
                        <th>Category</th>
                        <th>Current Stock</th>
                        <th>Minimum Stock</th>
                        <th>Supplier</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($report_rows && $report_rows->num_rows > 0): ?>
                        <?php while ($r = $report_rows->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($r['medicine_name']) ?></strong></td>
                                <td><span class="category-badge"><?= htmlspecialchars($r['category']) ?></span></td>
                                <td><span class="stock-pill stock-low"><?= $r['quantity'] ?> units</span></td>
                                <td><?= $r['minimum_stock'] ?> units</td>
                                <td><?= htmlspecialchars($r['supplier_name']) ?></td>
                                <td><span class="badge badge-warning">Low Stock</span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center; padding: 24px; color: var(--success);">All stock levels are optimal.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php elseif ($report_type === 'expiry'): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Medicine</th>
                        <th>Batch</th>
                        <th>Expiry Date</th>
                        <th>Stock Remaining</th>
                        <th>Purchase Value</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($report_rows && $report_rows->num_rows > 0): ?>
                        <?php while ($r = $report_rows->fetch_assoc()): 
                            $is_exp = (strtotime($r['expiry_date']) < time());
                        ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($r['medicine_name']) ?></strong></td>
                                <td><span class="batch-pill"><?= htmlspecialchars($r['batch_number']) ?></span></td>
                                <td><?= date('d M Y', strtotime($r['expiry_date'])) ?></td>
                                <td><?= $r['quantity'] ?> units</td>
                                <td><?= CURRENCY_SYMBOL ?><?= number_format($r['purchase_price'] * $r['quantity'], 2) ?></td>
                                <td>
                                    <?php if ($is_exp): ?>
                                        <span class="badge badge-danger">Expired</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Expiring Soon</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center; padding: 24px; color: var(--success);">No expired or expiring items found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
