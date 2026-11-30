<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireAuth(): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /MedicalStoreManagement/index.php');
        exit();
    }
}

function requireRole(array $roles): void {
    requireAuth();
    $currentRole = $_SESSION['role'] ?? '';
    if (!in_array($currentRole, $roles, true)) {
        header('Location: /MedicalStoreManagement/dashboard.php');
        exit();
    }
}

function currentUser(): ?array {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? '',
        'full_name' => $_SESSION['full_name'] ?? '',
        'role' => $_SESSION['role'] ?? 'Sales Staff'
    ];
}

function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
        die('Invalid request.');
    }
}
