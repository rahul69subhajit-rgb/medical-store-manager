<?php
/**
 * Add Customer Backend Handler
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

    $name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (empty($name) || empty($phone)) {
        set_flash('error', 'Customer name and phone number are required.');
        header('Location: ' . BASE_URL . 'customers.php');
        exit;
    }

    $db = getDB();
    $stmt = $db->prepare("INSERT INTO customers (customer_name, phone, email, address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $phone, $email, $address);

    if ($stmt->execute()) {
        set_flash('success', 'Customer "' . htmlspecialchars($name) . '" added successfully.');
    } else {
        set_flash('error', 'Failed to add customer: ' . $stmt->error);
    }
    $stmt->close();
}

header('Location: ' . BASE_URL . 'customers.php');
exit;
