<?php
/**
 * Add Medicine Backend Handler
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

    $name = trim($_POST['medicine_name'] ?? '');
    $category = trim($_POST['category'] ?? 'Tablets');
    $batch = trim($_POST['batch_number'] ?? '');
    $supplier_id = !empty($_POST['supplier_id']) ? (int)$_POST['supplier_id'] : null;
    $purchase_price = (float)($_POST['purchase_price'] ?? 0);
    $selling_price = (float)($_POST['selling_price'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    $minimum_stock = (int)($_POST['minimum_stock'] ?? 10);
    $expiry_date = $_POST['expiry_date'] ?? date('Y-m-d', strtotime('+1 year'));
    $manufacturer = trim($_POST['manufacturer'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Determine initial status
    $status = 'In Stock';
    if (strtotime($expiry_date) < time()) {
        $status = 'Expired';
    } elseif ($quantity <= 0) {
        $status = 'Out of Stock';
    } elseif ($quantity <= $minimum_stock) {
        $status = 'Low Stock';
    }

    if (empty($name) || empty($batch)) {
        set_flash('error', 'Medicine name and batch number are required.');
        header('Location: ' . BASE_URL . 'medicines.php');
        exit;
    }

    $db = getDB();
    $stmt = $db->prepare("
        INSERT INTO medicines (medicine_name, category, batch_number, supplier_id, purchase_price, selling_price, quantity, minimum_stock, expiry_date, manufacturer, description, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "sssiddiissss",
        $name, $category, $batch, $supplier_id, $purchase_price, $selling_price, $quantity, $minimum_stock, $expiry_date, $manufacturer, $description, $status
    );

    if ($stmt->execute()) {
        set_flash('success', 'Medicine "' . htmlspecialchars($name) . '" added successfully.');
    } else {
        set_flash('error', 'Failed to add medicine: ' . $stmt->error);
    }
    $stmt->close();
}

header('Location: ' . BASE_URL . 'medicines.php');
exit;
