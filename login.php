<?php
/**
 * User Authentication Screen
 * Medical Store Management System
 */

require_once __DIR__ . '/php/config.php';
require_once __DIR__ . '/php/db.php';
require_once __DIR__ . '/php/auth.php';

// If already logged in, redirect to dashboard
if (is_logged_in()) {
    header('Location: ' . BASE_URL . 'dashboard.php');
    exit;
}

$error_message = '';
$redirect_to = $_GET['redirect'] ?? 'dashboard.php';

// Handle Login Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf_token($token)) {
        $error_message = 'Security validation failed. Please refresh and try again.';
    } elseif (empty($username) || empty($password)) {
        $error_message = 'Please enter both username and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                // Regenerate session ID for session fixation security
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_role'] = $user['role'];

                set_flash('success', 'Welcome back, ' . $user['username'] . '!');

                $target = (!empty($redirect_to) && strpos($redirect_to, 'http') === false) ? $redirect_to : 'dashboard.php';
                header('Location: ' . $target);
                exit;
            } else {
                $error_message = 'Invalid username or password.';
            }
        } else {
            $error_message = 'Invalid username or password.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= APP_NAME ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Stylesheets (Solid Colors Only) -->
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/login.css">
</head>
<body class="login-page-body">

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-brand">
            <div class="login-logo-box">
                <i data-lucide="cross"></i>
            </div>
            <h1 class="login-title"><?= APP_NAME ?></h1>
            <p class="login-subtitle">Enterprise Medical Store Management</p>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger" style="margin-bottom: 20px;">
                <div class="alert-content">
                    <i data-lucide="alert-circle"></i>
                    <span><?= htmlspecialchars($error_message) ?></span>
                </div>
            </div>
        <?php endif; ?>

        <?php 
        $flash_login_err = get_flash('error');
        if ($flash_login_err): ?>
            <div class="alert alert-danger" style="margin-bottom: 20px;">
                <div class="alert-content">
                    <i data-lucide="alert-circle"></i>
                    <span><?= htmlspecialchars($flash_login_err) ?></span>
                </div>
            </div>
        <?php endif; ?>

        <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?><?= !empty($redirect_to) ? '?redirect=' . urlencode($redirect_to) : '' ?>" method="POST" class="login-form">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <div class="input-icon-group">
                    <i data-lucide="user"></i>
                    <input type="text" id="username" name="username" placeholder="Enter your username" required autofocus autocomplete="username">
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-icon-group">
                    <i data-lucide="lock"></i>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
                    <button type="button" class="password-toggle-btn" id="togglePassword" aria-label="Toggle password visibility">
                        <i data-lucide="eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-login">
                <i data-lucide="log-in"></i>
                <span>Sign In</span>
            </button>
        </form>

        <!-- Quick Demo Credentials Box -->
        <div class="demo-credentials-card">
            <div class="demo-title">
                <i data-lucide="key"></i>
                <span>Demo Accounts (Click to Fill)</span>
            </div>
            <div class="demo-grid">
                <div class="demo-item" data-user="admin" data-pass="admin123">
                    <div class="demo-role">Admin</div>
                    <div class="demo-user-pass">admin / admin123</div>
                </div>
                <div class="demo-item" data-user="pharmacist1" data-pass="pharma123">
                    <div class="demo-role">Pharmacist</div>
                    <div class="demo-user-pass">pharmacist1 / pharma123</div>
                </div>
                <div class="demo-item" data-user="manager1" data-pass="manager123">
                    <div class="demo-role">Manager</div>
                    <div class="demo-user-pass">manager1 / manager123</div>
                </div>
                <div class="demo-item" data-user="staff1" data-pass="staff123">
                    <div class="demo-role">Staff</div>
                    <div class="demo-user-pass">staff1 / staff123</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>js/login.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
</body>
</html>
