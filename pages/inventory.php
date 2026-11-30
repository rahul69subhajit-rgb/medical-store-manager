<?php
require_once __DIR__ . '/../php/auth.php';
requireAuth();
require_once __DIR__ . '/../php/db.php';
$pageTitle = 'Inventory';
$pageKey = 'inventory';
$items = $pdo->query('SELECT m.*, c.category_name FROM medicines m JOIN categories c ON c.id = m.category_id WHERE m.status = "Active" ORDER BY m.stock_quantity ASC')->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="content-card">
  <h3>Inventory Status</h3>
  <div class="table-wrap"><table><thead><tr><th>Medicine</th><th>Category</th><th>Stock</th><th>Minimum</th><th>Expiry</th><th>Price</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?>
      <tr><td><?php echo htmlspecialchars($item['medicine_name']); ?></td><td><?php echo htmlspecialchars($item['category_name']); ?></td><td><span class="badge <?php echo ((int) $item['stock_quantity'] <= (int) $item['minimum_stock']) ? 'warning' : 'success'; ?>"><?php echo (int) $item['stock_quantity']; ?></span></td><td><?php echo (int) $item['minimum_stock']; ?></td><td><?php echo $item['expiry_date'] ? htmlspecialchars(date('d M Y', strtotime($item['expiry_date']))) : 'N/A'; ?></td><td>₹<?php echo number_format((float) $item['selling_price'], 2); ?></td></tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
