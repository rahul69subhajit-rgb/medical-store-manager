<?php
/**
 * Edit Customer Backend Handler
 * Medical Store Management System
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        set_flash('error', 'Security validation failed.');
        header('Location: ' . BASE_URL . 'customers.php');
        exit;
    }

    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($id <= 0 || empty($name) || empty($phone)) {
        set_flash('error', 'Invalid customer details.');
        header('Location: ' . BASE_URL . 'customers.php');
        exit;
    }

    $db = getDB();
    $stmt = $db->prepare("UPDATE customers SET customer_name = ?, phone = ?, email = ?, address = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $phone, $email, $address, $id);

    if ($stmt->execute()) {
        set_flash('success', 'Customer updated successfully.');
    } else {
        set_flash('error', 'Failed to update customer: ' . $stmt->error);
    }
    $stmt->close();
}

header('Location: ' . BASE_URL . 'customers.php');
exit;
