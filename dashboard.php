<?php
require_once __DIR__ . '/php/auth.php';
requireAuth();
require_once __DIR__ . '/php/db.php';
$pageTitle = 'Dashboard';
$pageKey = 'dashboard';
$user = currentUser();

$counts = [
    'medicines' => $pdo->query('SELECT COUNT(*) FROM medicines WHERE status = "Active"')->fetchColumn(),
    'customers' => $pdo->query('SELECT COUNT(*) FROM customers WHERE status = "Active"')->fetchColumn(),
    'suppliers' => $pdo->query('SELECT COUNT(*) FROM suppliers WHERE status = "Active"')->fetchColumn(),
    'employees' => $pdo->query('SELECT COUNT(*) FROM employees WHERE status = "Active"')->fetchColumn(),
    'low_stock' => $pdo->query('SELECT COUNT(*) FROM medicines WHERE status = "Active" AND stock_quantity <= minimum_stock')->fetchColumn(),
    'expiring' => $pdo->query('SELECT COUNT(*) FROM medicines WHERE status = "Active" AND expiry_date IS NOT NULL AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)')->fetchColumn(),
];

$todaySales = (float) $pdo->query('SELECT COALESCE(SUM(grand_total), 0) FROM sales WHERE sale_date = CURDATE()')->fetchColumn();
$todayProfit = (float) $pdo->query('SELECT COALESCE(SUM((si.selling_price - si.purchase_price) * si.quantity), 0) FROM sale_items si JOIN sales s ON s.id = si.sale_id WHERE s.sale_date = CURDATE()')->fetchColumn();
$recentSales = $pdo->query('SELECT s.invoice_number, c.customer_name, s.grand_total, s.payment_method, s.sale_date FROM sales s JOIN customers c ON c.id = s.customer_id ORDER BY s.id DESC LIMIT 5')->fetchAll();
$lowStockList = $pdo->query('SELECT medicine_name, stock_quantity, minimum_stock FROM medicines WHERE status = "Active" AND stock_quantity <= minimum_stock ORDER BY stock_quantity ASC LIMIT 5')->fetchAll();
$expiryList = $pdo->query('SELECT medicine_name, expiry_date FROM medicines WHERE status = "Active" AND expiry_date IS NOT NULL AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) ORDER BY expiry_date ASC LIMIT 5')->fetchAll();
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<div class="summary-grid">
  <div class="summary-card"><p>Today's Sales</p><h3>₹<?php echo number_format($todaySales, 2); ?></h3><span>Current day</span></div>
  <div class="summary-card"><p>Today's Profit</p><h3>₹<?php echo number_format($todayProfit, 2); ?></h3><span>Actual margin</span></div>
  <div class="summary-card"><p>Total Medicines</p><h3><?php echo number_format((int)$counts['medicines']); ?></h3><span>Active catalog</span></div>
  <div class="summary-card"><p>Total Customers</p><h3><?php echo number_format((int)$counts['customers']); ?></h3><span>Customer base</span></div>
  <div class="summary-card"><p>Total Suppliers</p><h3><?php echo number_format((int)$counts['suppliers']); ?></h3><span>Vendors</span></div>
  <div class="summary-card"><p>Total Employees</p><h3><?php echo number_format((int)$counts['employees']); ?></h3><span>Staff</span></div>
  <div class="summary-card"><p>Low Stock</p><h3><?php echo number_format((int)$counts['low_stock']); ?></h3><span>Inventory alerts</span></div>
  <div class="summary-card"><p>Expiring Soon</p><h3><?php echo number_format((int)$counts['expiring']); ?></h3><span>30-day caution</span></div>
</div>

<div class="content-row">
  <div class="content-card">
    <h3>Recent Sales</h3>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Invoice</th><th>Customer</th><th>Amount</th><th>Method</th><th>Date</th></tr>
        </thead>
        <tbody>
          <?php foreach ($recentSales as $sale): ?>
            <tr>
              <td><?php echo htmlspecialchars($sale['invoice_number']); ?></td>
              <td><?php echo htmlspecialchars($sale['customer_name']); ?></td>
              <td>₹<?php echo number_format((float)$sale['grand_total'], 2); ?></td>
              <td><?php echo htmlspecialchars($sale['payment_method']); ?></td>
              <td><?php echo htmlspecialchars(date('d M Y', strtotime($sale['sale_date']))); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="content-card">
    <h3>Alerts</h3>
    <?php if ($lowStockList): foreach ($lowStockList as $item): ?>
      <div class="alert warning"><strong><?php echo htmlspecialchars($item['medicine_name']); ?></strong><br> Stock: <?php echo (int)$item['stock_quantity']; ?> / Min: <?php echo (int)$item['minimum_stock']; ?></div>
    <?php endforeach; else: ?><div class="alert success">No low-stock medicines.</div><?php endif; ?>

    <?php if ($expiryList): foreach ($expiryList as $item): ?>
      <div class="alert error"><strong><?php echo htmlspecialchars($item['medicine_name']); ?></strong><br> Expires: <?php echo htmlspecialchars(date('d M Y', strtotime($item['expiry_date']))); ?></div>
    <?php endforeach; else: ?><div class="alert success">No medicine expiry alerts.</div><?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
