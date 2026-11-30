<?php
require_once __DIR__ . '/../php/auth.php';
requireAuth();
require_once __DIR__ . '/../php/db.php';

$pageTitle = 'Customers';
$pageKey = 'customers';
$token = csrfToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $gender = $_POST['gender'] ?? null;
    $dob = $_POST['date_of_birth'] ?? null;
    $status = $_POST['status'] ?? 'Active';

    if ($name !== '') {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE customers SET customer_name = ?, phone = ?, email = ?, address = ?, gender = ?, date_of_birth = ?, status = ? WHERE id = ?');
            $stmt->execute([$name, $phone, $email, $address, $gender, $dob ?: null, $status, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO customers (customer_name, phone, email, address, gender, date_of_birth, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$name, $phone, $email, $address, $gender, $dob ?: null, $status]);
        }
    }

    header('Location: /MedicalStoreManagement/pages/customers.php');
    exit();
}

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editItem = null;
if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM customers WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}
$items = $pdo->query('SELECT * FROM customers ORDER BY id DESC')->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="content-card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:18px;">
    <h3><?php echo $editItem ? 'Edit Customer' : 'Add Customer'; ?></h3>
    <?php if ($editItem): ?><a href="/MedicalStoreManagement/pages/customers.php" class="btn btn-secondary">Cancel</a><?php endif; ?>
  </div>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
    <?php if ($editItem): ?><input type="hidden" name="id" value="<?php echo (int) $editItem['id']; ?>"><?php endif; ?>
    <div class="form-row">
      <div class="form-group"><label>Customer Name</label><input name="customer_name" class="form-control" value="<?php echo htmlspecialchars($editItem['customer_name'] ?? ''); ?>" required></div>
      <div class="form-group"><label>Phone</label><input name="phone" class="form-control" value="<?php echo htmlspecialchars($editItem['phone'] ?? ''); ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($editItem['email'] ?? ''); ?>"></div>
      <div class="form-group"><label>Gender</label><select name="gender" class="form-select"><option value="">Select</option><option value="Male" <?php echo (($editItem['gender'] ?? '') === 'Male') ? 'selected' : ''; ?>>Male</option><option value="Female" <?php echo (($editItem['gender'] ?? '') === 'Female') ? 'selected' : ''; ?>>Female</option><option value="Other" <?php echo (($editItem['gender'] ?? '') === 'Other') ? 'selected' : ''; ?>>Other</option></select></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Date of Birth</label><input type="date" name="date_of_birth" class="form-control" value="<?php echo htmlspecialchars($editItem['date_of_birth'] ?? ''); ?>"></div>
      <div class="form-group"><label>Status</label><select name="status" class="form-select"><option value="Active" <?php echo (($editItem['status'] ?? 'Active') === 'Active') ? 'selected' : ''; ?>>Active</option><option value="Inactive" <?php echo (($editItem['status'] ?? 'Active') === 'Inactive') ? 'selected' : ''; ?>>Inactive</option></select></div>
    </div>
    <div class="form-group"><label>Address</label><textarea name="address" class="form-control"><?php echo htmlspecialchars($editItem['address'] ?? ''); ?></textarea></div>
    <button class="btn btn-primary" type="submit"><?php echo $editItem ? 'Update Customer' : 'Save Customer'; ?></button>
  </form>
</div>

<div class="content-card" style="margin-top:20px;">
  <h3>Customer List</h3>
  <div class="table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Status</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?>
      <tr><td><?php echo (int) $item['id']; ?></td><td><?php echo htmlspecialchars($item['customer_name']); ?></td><td><?php echo htmlspecialchars($item['phone'] ?? ''); ?></td><td><?php echo htmlspecialchars($item['email'] ?? ''); ?></td><td><span class="badge <?php echo $item['status'] === 'Active' ? 'success' : 'warning'; ?>"><?php echo htmlspecialchars($item['status']); ?></span></td><td class="table-actions"><a class="btn btn-secondary" href="/MedicalStoreManagement/pages/customers.php?edit=<?php echo (int) $item['id']; ?>">Edit</a></td></tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
