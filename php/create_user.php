<?php
/**
 * Create New System User Backend Handler
 * Medical Store Management System
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

require_login();
require_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        set_flash('error', 'Security validation failed.');
        header('Location: ' . BASE_URL . 'settings.php');
        exit;
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'staff';

    $allowed_roles = ['admin', 'manager', 'pharmacist', 'staff'];
    if (!in_array($role, $allowed_roles, true)) {
        $role = 'staff';
    }

    if (empty($username) || empty($password)) {
        set_flash('error', 'Username and password are required.');
        header('Location: ' . BASE_URL . 'settings.php');
        exit;
    }

    if (strlen($password) < 6) {
        set_flash('error', 'Password must be at least 6 characters long.');
        header('Location: ' . BASE_URL . 'settings.php');
        exit;
    }

    $db = getDB();

    // Check if username already exists
    $check_stmt = $db->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    if ($check_stmt->get_result()->num_rows > 0) {
        set_flash('error', 'Username "' . htmlspecialchars($username) . '" is already taken.');
        $check_stmt->close();
        header('Location: ' . BASE_URL . 'settings.php');
        exit;
    }
    $check_stmt->close();

    // Hash password with PHP bcrypt
    $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $hashed_pass, $role);

    if ($stmt->execute()) {
        set_flash('success', 'User account for "' . htmlspecialchars($username) . '" created with role [' . strtoupper($role) . '].');
    } else {
        set_flash('error', 'Failed to create user: ' . $stmt->error);
    }
    $stmt->close();
}

header('Location: ' . BASE_URL . 'settings.php');
exit;
