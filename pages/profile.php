<?php
require_once __DIR__ . '/../php/auth.php';
requireAuth();
require_once __DIR__ . '/../php/db.php';
$pageTitle = 'Profile';
$pageKey = 'profile';
$user = currentUser();
$token = csrfToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('UPDATE users SET full_name = ?, email = ?, phone = ?' . ($password !== '' ? ', password = ?' : '') . ' WHERE id = ?');
    $params = [$fullName, $email, $phone];
    if ($password !== '') { $params[] = password_hash($password, PASSWORD_DEFAULT); }
    $params[] = (int) ($user['id'] ?? 0);
    $stmt->execute($params);
    $_SESSION['full_name'] = $fullName;
    header('Location: /MedicalStoreManagement/pages/profile.php');
    exit();
}

$profile = $pdo->prepare('SELECT username, full_name, email, phone, role FROM users WHERE id = ? LIMIT 1');
$profile->execute([(int) ($user['id'] ?? 0)]);
$profile = $profile->fetch();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="content-card">
  <h3>My Profile</h3>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
    <div class="form-row">
      <div class="form-group"><label>Username</label><input class="form-control" value="<?php echo htmlspecialchars($profile['username'] ?? ''); ?>" disabled></div>
      <div class="form-group"><label>Role</label><input class="form-control" value="<?php echo htmlspecialchars($profile['role'] ?? ''); ?>" disabled></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Full Name</label><input name="full_name" class="form-control" value="<?php echo htmlspecialchars($profile['full_name'] ?? ''); ?>" required></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($profile['email'] ?? ''); ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Phone</label><input name="phone" class="form-control" value="<?php echo htmlspecialchars($profile['phone'] ?? ''); ?>"></div>
      <div class="form-group"><label>New Password</label><input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password"></div>
    </div>
    <button class="btn btn-primary" type="submit">Update Profile</button>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
