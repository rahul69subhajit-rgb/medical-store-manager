<?php
session_start();
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /MedicalStoreManagement/index.php');
    exit();
}
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['error'] = 'Please enter username and password.';
    header('Location: /MedicalStoreManagement/index.php');
    exit();
}

$stmt = $pdo->prepare('SELECT id, username, password, full_name, role FROM users WHERE username = ? AND status = "Active" LIMIT 1');
$stmt->execute([$username]);
$user = $stmt->fetch();

$passwordMatches = false;
if ($user) {
    $storedPassword = (string) ($user['password'] ?? '');
    $passwordMatches = password_verify($password, $storedPassword)
        || hash_equals($storedPassword, $password)
        || hash_equals(md5($password), $storedPassword)
        || hash_equals(sha1($password), $storedPassword);
}

if (!$user || !$passwordMatches) {
    $_SESSION['error'] = 'Invalid username or password.';
    header('Location: /MedicalStoreManagement/index.php');
    exit();
}

$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['full_name'] = $user['full_name'];
$_SESSION['role'] = $user['role'];
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
header('Location: /MedicalStoreManagement/dashboard.php');
exit();
