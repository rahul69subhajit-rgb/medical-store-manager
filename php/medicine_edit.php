<?php
/**
 * Edit Medicine Backend Handler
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
        header('Location: ' . BASE_URL . 'medicines.php');
        exit;
    }

    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['medicine_name'] ?? '');
    $category = trim($_POST['category'] ?? 'Tablets');
    $batch = trim($_POST['batch_number'] ?? '');
    $supplier_id = !empty($_POST['supplier_id']) ? (int)$_POST['supplier_id'] : null;
    $purchase_price = (float)($_POST['purchase_price'] ?? 0);
    $selling_price = (float)($_POST['selling_price'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    $minimum_stock = (int)($_POST['minimum_stock'] ?? 10);
    $expiry_date = $_POST['expiry_date'] ?? date('Y-m-d');
    $manufacturer = trim($_POST['manufacturer'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Determine status
    $status = 'In Stock';
    if (strtotime($expiry_date) < time()) {
        $status = 'Expired';
    } elseif ($quantity <= 0) {
        $status = 'Out of Stock';
    } elseif ($quantity <= $minimum_stock) {
        $status = 'Low Stock';
    }

    if ($id <= 0 || empty($name)) {
        set_flash('error', 'Invalid medicine details.');
        header('Location: ' . BASE_URL . 'medicines.php');
        exit;
    }

    $db = getDB();
    $stmt = $db->prepare("
        UPDATE medicines 
        SET medicine_name = ?, category = ?, batch_number = ?, supplier_id = ?, purchase_price = ?, selling_price = ?, quantity = ?, minimum_stock = ?, expiry_date = ?, manufacturer = ?, description = ?, status = ? 
        WHERE id = ?
    ");
    $stmt->bind_param(
        "sssiddiissssi",
        $name, $category, $batch, $supplier_id, $purchase_price, $selling_price, $quantity, $minimum_stock, $expiry_date, $manufacturer, $description, $status, $id
    );

    if ($stmt->execute()) {
        set_flash('success', 'Medicine updated successfully.');
    } else {
        set_flash('error', 'Failed to update medicine: ' . $stmt->error);
    }
    $stmt->close();
}

header('Location: ' . BASE_URL . 'medicines.php');
exit;
