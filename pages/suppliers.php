<?php
require_once __DIR__ . '/../php/auth.php';
requireAuth();
require_once __DIR__ . '/../php/db.php';

$pageTitle = 'Suppliers';
$pageKey = 'suppliers';
$token = csrfToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['supplier_name'] ?? '');
    $company = trim($_POST['company_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $gst = trim($_POST['gst_number'] ?? '');
    $status = $_POST['status'] ?? 'Active';

    if ($name !== '') {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE suppliers SET supplier_name = ?, company_name = ?, phone = ?, email = ?, address = ?, city = ?, state = ?, gst_number = ?, status = ? WHERE id = ?');
            $stmt->execute([$name, $company, $phone, $email, $address, $city, $state, $gst, $status, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO suppliers (supplier_name, company_name, phone, email, address, city, state, gst_number, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$name, $company, $phone, $email, $address, $city, $state, $gst, $status]);
        }
    }

    header('Location: /MedicalStoreManagement/pages/suppliers.php');
    exit();
}

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editItem = null;
if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM suppliers WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}

$items = $pdo->query('SELECT * FROM suppliers ORDER BY id DESC')->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="content-card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:18px;">
    <h3><?php echo $editItem ? 'Edit Supplier' : 'Add Supplier'; ?></h3>
    <?php if ($editItem): ?><a href="/MedicalStoreManagement/pages/suppliers.php" class="btn btn-secondary">Cancel</a><?php endif; ?>
  </div>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
    <?php if ($editItem): ?><input type="hidden" name="id" value="<?php echo (int) $editItem['id']; ?>"><?php endif; ?>
    <div class="form-row">
      <div class="form-group"><label>Supplier Name</label><input name="supplier_name" class="form-control" value="<?php echo htmlspecialchars($editItem['supplier_name'] ?? ''); ?>" required></div>
      <div class="form-group"><label>Company Name</label><input name="company_name" class="form-control" value="<?php echo htmlspecialchars($editItem['company_name'] ?? ''); ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Phone</label><input name="phone" class="form-control" value="<?php echo htmlspecialchars($editItem['phone'] ?? ''); ?>"></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($editItem['email'] ?? ''); ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>City</label><input name="city" class="form-control" value="<?php echo htmlspecialchars($editItem['city'] ?? ''); ?>"></div>
      <div class="form-group"><label>State</label><input name="state" class="form-control" value="<?php echo htmlspecialchars($editItem['state'] ?? ''); ?>"></div>
    </div>
    <div class="form-group"><label>Address</label><textarea name="address" class="form-control"><?php echo htmlspecialchars($editItem['address'] ?? ''); ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>GST Number</label><input name="gst_number" class="form-control" value="<?php echo htmlspecialchars($editItem['gst_number'] ?? ''); ?>"></div>
      <div class="form-group"><label>Status</label><select name="status" class="form-select"><option value="Active" <?php echo (($editItem['status'] ?? 'Active') === 'Active') ? 'selected' : ''; ?>>Active</option><option value="Inactive" <?php echo (($editItem['status'] ?? 'Active') === 'Inactive') ? 'selected' : ''; ?>>Inactive</option></select></div>
    </div>
    <button class="btn btn-primary" type="submit"><?php echo $editItem ? 'Update Supplier' : 'Save Supplier'; ?></button>
  </form>
</div>

<div class="content-card" style="margin-top:20px;">
  <h3>Supplier List</h3>
  <div class="table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Company</th><th>Phone</th><th>City</th><th>Status</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?>
      <tr><td><?php echo (int) $item['id']; ?></td><td><?php echo htmlspecialchars($item['supplier_name']); ?></td><td><?php echo htmlspecialchars($item['company_name'] ?? ''); ?></td><td><?php echo htmlspecialchars($item['phone'] ?? ''); ?></td><td><?php echo htmlspecialchars($item['city'] ?? ''); ?></td><td><span class="badge <?php echo $item['status'] === 'Active' ? 'success' : 'warning'; ?>"><?php echo htmlspecialchars($item['status']); ?></span></td><td class="table-actions"><a class="btn btn-secondary" href="/MedicalStoreManagement/pages/suppliers.php?edit=<?php echo (int) $item['id']; ?>">Edit</a></td></tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
