<?php
/**
 * User Logout Handler
 * Medical Store Management System
 */

require_once __DIR__ . '/php/config.php';
require_once __DIR__ . '/php/auth.php';

// Unset all session variables
$_SESSION = [];

// Destroy session cookie if present
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Start a fresh session to pass the logout flash message
session_start();
set_flash('success', 'You have been successfully logged out.');

header('Location: ' . BASE_URL . 'login.php');
exit;
