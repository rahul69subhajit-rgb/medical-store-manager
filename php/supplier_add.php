<?php
/**
 * Add Supplier Backend Handler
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
        header('Location: ' . BASE_URL . 'suppliers.php');
        exit;
    }

    $name = trim($_POST['supplier_name'] ?? '');
    $company = trim($_POST['company_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $gst = trim($_POST['gst_number'] ?? '');
    $status = $_POST['status'] ?? 'Active';

    if (empty($name) || empty($company) || empty($phone)) {
        set_flash('error', 'Supplier name, company name, and phone are required.');
        header('Location: ' . BASE_URL . 'suppliers.php');
        exit;
    }

    $db = getDB();
    $stmt = $db->prepare("INSERT INTO suppliers (supplier_name, company_name, phone, email, address, gst_number, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $company, $phone, $email, $address, $gst, $status);

    if ($stmt->execute()) {
        set_flash('success', 'Supplier "' . htmlspecialchars($name) . '" added successfully.');
    } else {
        set_flash('error', 'Failed to add supplier: ' . $stmt->error);
    }
    $stmt->close();
}

header('Location: ' . BASE_URL . 'suppliers.php');
exit;
