<?php
require_once __DIR__ . '/../php/auth.php';
requireAuth();
require_once __DIR__ . '/../php/db.php';
$pageTitle = 'Reports';
$pageKey = 'reports';
$monthlySales = $pdo->query('SELECT DATE_FORMAT(sale_date, "%b %Y") AS period, COALESCE(SUM(grand_total),0) AS total FROM sales GROUP BY DATE_FORMAT(sale_date, "%Y-%m") ORDER BY sale_date DESC LIMIT 6')->fetchAll();
$topMedicines = $pdo->query('SELECT m.medicine_name, SUM(si.quantity) AS qty FROM sale_items si JOIN medicines m ON m.id = si.medicine_id GROUP BY m.id ORDER BY qty DESC LIMIT 5')->fetchAll();
$summary = [
    'total_sales' => (float) $pdo->query('SELECT COALESCE(SUM(grand_total),0) FROM sales')->fetchColumn(),
    'total_purchases' => (float) $pdo->query('SELECT COALESCE(SUM(grand_total),0) FROM purchases')->fetchColumn(),
    'total_customers' => (int) $pdo->query('SELECT COUNT(*) FROM customers WHERE status = "Active"')->fetchColumn(),
    'stock_value' => (float) $pdo->query('SELECT COALESCE(SUM(stock_quantity * purchase_price),0) FROM medicines')->fetchColumn(),
];
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="summary-grid">
  <div class="summary-card"><p>Total Sales</p><h3>₹<?php echo number_format($summary['total_sales'], 2); ?></h3></div>
  <div class="summary-card"><p>Total Purchases</p><h3>₹<?php echo number_format($summary['total_purchases'], 2); ?></h3></div>
  <div class="summary-card"><p>Customers</p><h3><?php echo number_format($summary['total_customers']); ?></h3></div>
  <div class="summary-card"><p>Stock Value</p><h3>₹<?php echo number_format($summary['stock_value'], 2); ?></h3></div>
</div>
<div class="content-row">
  <div class="content-card">
    <h3>Monthly Sales</h3>
    <div class="table-wrap"><table><thead><tr><th>Period</th><th>Amount</th></tr></thead><tbody>
      <?php foreach ($monthlySales as $row): ?><tr><td><?php echo htmlspecialchars($row['period']); ?></td><td>₹<?php echo number_format((float) $row['total'], 2); ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </div>
  <div class="content-card">
    <h3>Top Selling Medicines</h3>
    <div class="table-wrap"><table><thead><tr><th>Medicine</th><th>Qty Sold</th></tr></thead><tbody>
      <?php foreach ($topMedicines as $item): ?><tr><td><?php echo htmlspecialchars($item['medicine_name']); ?></td><td><?php echo (int) $item['qty']; ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
