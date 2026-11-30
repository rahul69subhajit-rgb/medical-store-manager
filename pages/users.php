<?php
require_once __DIR__ . '/../php/auth.php';
requireAuth();
requireRole(['Admin']);
require_once __DIR__ . '/../php/db.php';
$pageTitle = 'Users';
$pageKey = 'users';
$token = csrfToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $role = $_POST['role'] ?? 'Sales Staff';
    $status = $_POST['status'] ?? 'Active';
    $password = $_POST['password'] ?? '';

    if ($username !== '' && $fullName !== '') {
        if ($id > 0) {
            $sql = 'UPDATE users SET username = ?, full_name = ?, email = ?, phone = ?, role = ?, status = ?';
            $params = [$username, $fullName, $email, $phone, $role, $status];
            if ($password !== '') {
                $sql .= ', password = ?';
                $params[] = password_hash($password, PASSWORD_DEFAULT);
            }
            $sql .= ' WHERE id = ?';
            $params[] = $id;
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (username, password, full_name, email, phone, role, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$username, password_hash($password !== '' ? $password : 'Admin@123', PASSWORD_DEFAULT), $fullName, $email, $phone, $role, $status]);
        }
    }

    header('Location: /MedicalStoreManagement/pages/users.php');
    exit();
}

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editItem = null;
if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}
$items = $pdo->query('SELECT id, username, full_name, email, phone, role, status FROM users ORDER BY id DESC')->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="content-card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:18px;">
    <h3><?php echo $editItem ? 'Edit User' : 'Add User'; ?></h3>
    <?php if ($editItem): ?><a href="/MedicalStoreManagement/pages/users.php" class="btn btn-secondary">Cancel</a><?php endif; ?>
  </div>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
    <?php if ($editItem): ?><input type="hidden" name="id" value="<?php echo (int) $editItem['id']; ?>"><?php endif; ?>
    <div class="form-row">
      <div class="form-group"><label>Username</label><input name="username" class="form-control" value="<?php echo htmlspecialchars($editItem['username'] ?? ''); ?>" required></div>
      <div class="form-group"><label>Full Name</label><input name="full_name" class="form-control" value="<?php echo htmlspecialchars($editItem['full_name'] ?? ''); ?>" required></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($editItem['email'] ?? ''); ?>"></div>
      <div class="form-group"><label>Phone</label><input name="phone" class="form-control" value="<?php echo htmlspecialchars($editItem['phone'] ?? ''); ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Role</label><select name="role" class="form-select"><option value="Admin" <?php echo (($editItem['role'] ?? 'Sales Staff') === 'Admin') ? 'selected' : ''; ?>>Admin</option><option value="Pharmacist" <?php echo (($editItem['role'] ?? 'Sales Staff') === 'Pharmacist') ? 'selected' : ''; ?>>Pharmacist</option><option value="Sales Staff" <?php echo (($editItem['role'] ?? 'Sales Staff') === 'Sales Staff') ? 'selected' : ''; ?>>Sales Staff</option></select></div>
      <div class="form-group"><label>Status</label><select name="status" class="form-select"><option value="Active" <?php echo (($editItem['status'] ?? 'Active') === 'Active') ? 'selected' : ''; ?>>Active</option><option value="Inactive" <?php echo (($editItem['status'] ?? 'Active') === 'Inactive') ? 'selected' : ''; ?>>Inactive</option></select></div>
    </div>
    <div class="form-group"><label>Password <?php echo $editItem ? '(leave blank to keep current)' : ''; ?></label><input type="password" name="password" class="form-control" <?php echo $editItem ? '' : 'required'; ?>></div>
    <button class="btn btn-primary" type="submit"><?php echo $editItem ? 'Update User' : 'Save User'; ?></button>
  </form>
</div>

<div class="content-card" style="margin-top:20px;">
  <h3>User List</h3>
  <div class="table-wrap"><table><thead><tr><th>ID</th><th>Username</th><th>Name</th><th>Role</th><th>Status</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?>
      <tr><td><?php echo (int) $item['id']; ?></td><td><?php echo htmlspecialchars($item['username']); ?></td><td><?php echo htmlspecialchars($item['full_name']); ?></td><td><?php echo htmlspecialchars($item['role']); ?></td><td><span class="badge <?php echo $item['status'] === 'Active' ? 'success' : 'warning'; ?>"><?php echo htmlspecialchars($item['status']); ?></span></td><td class="table-actions"><a class="btn btn-secondary" href="/MedicalStoreManagement/pages/users.php?edit=<?php echo (int) $item['id']; ?>">Edit</a></td></tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
