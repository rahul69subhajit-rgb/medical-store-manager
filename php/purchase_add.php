<?php
/**
 * Inward Stock / Purchase Backend Handler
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
        header('Location: ' . BASE_URL . 'purchases.php');
        exit;
    }

    $supplier_id = (int)($_POST['supplier_id'] ?? 0);
    $medicine_id = (int)($_POST['medicine_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 1);
    $purchase_price = (float)($_POST['purchase_price'] ?? 0);
    $purchase_date = $_POST['purchase_date'] ?? date('Y-m-d');
    $invoice_number = trim($_POST['invoice_number'] ?? '');

    if (empty($invoice_number)) {
        $invoice_number = 'PUR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
    }

    if ($supplier_id <= 0 || $medicine_id <= 0 || $quantity <= 0 || $purchase_price <= 0) {
        set_flash('error', 'Please fill all required purchase details with valid values.');
        header('Location: ' . BASE_URL . 'purchases.php');
        exit;
    }

    $total_amount = $quantity * $purchase_price;
    $db = getDB();

    $db->begin_transaction();

    try {
        // 1. Insert into purchases table
        $pur_stmt = $db->prepare("
            INSERT INTO purchases (invoice_number, supplier_id, medicine_id, quantity, purchase_price, total_amount, purchase_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $pur_stmt->bind_param("siiddds", $invoice_number, $supplier_id, $medicine_id, $quantity, $purchase_price, $total_amount, $purchase_date);
        $pur_stmt->execute();
        $purchase_id = $db->insert_id;
        $pur_stmt->close();

        // 2. Insert into purchase_items table
        $item_stmt = $db->prepare("
            INSERT INTO purchase_items (purchase_id, medicine_id, quantity, purchase_price, subtotal) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $item_stmt->bind_param("iiidd", $purchase_id, $medicine_id, $quantity, $purchase_price, $total_amount);
        $item_stmt->execute();
        $item_stmt->close();

        // 3. Increase medicine stock and update purchase price in medicines table
        $stock_stmt = $db->prepare("
            UPDATE medicines 
            SET quantity = quantity + ?, 
                purchase_price = ?,
                status = IF(quantity + ? > minimum_stock, 'In Stock', 'Low Stock') 
            WHERE id = ?
        ");
        $stock_stmt->bind_param("idii", $quantity, $purchase_price, $quantity, $medicine_id);
        $stock_stmt->execute();
        $stock_stmt->close();

        $db->commit();

        set_flash('success', 'Purchase order recorded! Added ' . $quantity . ' units to medicine stock.');
        header('Location: ' . BASE_URL . 'purchases.php');
        exit;

    } catch (Exception $e) {
        $db->rollback();
        set_flash('error', 'Purchase failed: ' . $e->getMessage());
        header('Location: ' . BASE_URL . 'purchases.php');
        exit;
    }
}

header('Location: ' . BASE_URL . 'purchases.php');
exit;
