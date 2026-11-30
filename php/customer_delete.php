<?php
/**
 * Delete Customer Backend Handler
 * Medical Store Management System
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

require_login();
require_role(['admin', 'manager']);

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $token = $_GET['token'] ?? '';

    if (!verify_csrf_token($token)) {
        set_flash('error', 'Security validation failed.');
        header('Location: ' . BASE_URL . 'customers.php');
        exit;
    }

    if ($id > 0) {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM customers WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            set_flash('success', 'Customer deleted successfully.');
        } else {
            set_flash('error', 'Could not delete customer: ' . $stmt->error);
        }
        $stmt->close();
    }
}

header('Location: ' . BASE_URL . 'customers.php');
exit;
