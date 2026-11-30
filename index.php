<?php
session_start();
$message = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medical Store Login</title>
  <link rel="stylesheet" href="/MedicalStoreManagement/css/style.css">
</head>
<body class="login-page">
  <div class="login-card">
    <div class="brand-row">
      <div class="brand-badge">MS</div>
      <div>
        <div class="mini-label">Pharmacy</div>
        <h1>Medical Store</h1>
      </div>
    </div>
    <p class="subtitle">Secure access to pharmacy operations</p>
    <?php if ($message !== ''): ?>
      <div class="alert error"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <form action="/MedicalStoreManagement/php/login.php" method="post">
      <div class="field-group">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" placeholder="Enter username" required>
      </div>
      <div class="field-group">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="Enter password" required>
      </div>
      <button type="submit" class="primary-btn">Login</button>
    </form>
    <div class="demo-box">
      <span>Demo:</span>
      <strong>admin / Admin@123</strong>
    </div>
  </div>
</body>
</html>
