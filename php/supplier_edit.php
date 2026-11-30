<?php
/**
 * Edit Supplier Backend Handler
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

    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['supplier_name'] ?? '');
    $company = trim($_POST['company_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $gst = trim($_POST['gst_number'] ?? '');
    $status = $_POST['status'] ?? 'Active';

    if ($id <= 0 || empty($name) || empty($company)) {
        set_flash('error', 'Invalid supplier details.');
        header('Location: ' . BASE_URL . 'suppliers.php');
        exit;
    }

    $db = getDB();
    $stmt = $db->prepare("UPDATE suppliers SET supplier_name = ?, company_name = ?, phone = ?, email = ?, address = ?, gst_number = ?, status = ? WHERE id = ?");
    $stmt->bind_param("sssssssi", $name, $company, $phone, $email, $address, $gst, $status, $id);

    if ($stmt->execute()) {
        set_flash('success', 'Supplier updated successfully.');
    } else {
        set_flash('error', 'Failed to update supplier: ' . $stmt->error);
    }
    $stmt->close();
}

header('Location: ' . BASE_URL . 'suppliers.php');
exit;
