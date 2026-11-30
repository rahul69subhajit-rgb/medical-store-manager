<?php
require_once __DIR__ . '/../php/auth.php';
requireAuth();
require_once __DIR__ . '/../php/db.php';
$pageTitle = 'Expiry';
$pageKey = 'expiry';
$items = $pdo->query('SELECT * FROM medicines WHERE status = "Active" AND expiry_date IS NOT NULL ORDER BY expiry_date ASC')->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="content-card">
  <h3>Expiry Tracking</h3>
  <div class="table-wrap"><table><thead><tr><th>Medicine</th><th>Batch</th><th>Expiry</th><th>Days Left</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?>
      <?php $diff = (int) floor((strtotime($item['expiry_date']) - time()) / 86400); ?>
      <tr><td><?php echo htmlspecialchars($item['medicine_name']); ?></td><td><?php echo htmlspecialchars($item['batch_number'] ?? ''); ?></td><td><?php echo htmlspecialchars(date('d M Y', strtotime($item['expiry_date']))); ?></td><td><?php echo $diff < 0 ? 'Expired' : htmlspecialchars((string) $diff); ?></td><td><span class="badge <?php echo $diff <= 30 ? 'warning' : 'success'; ?>"><?php echo $diff <= 30 ? 'Attention' : 'Healthy'; ?></span></td></tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
