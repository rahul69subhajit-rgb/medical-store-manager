<?php
/**
 * Create Sale & POS Transaction Backend Handler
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
        header('Location: ' . BASE_URL . 'sales.php');
        exit;
    }

    $customer_id = !empty($_POST['customer_id']) ? (int)$_POST['customer_id'] : null;
    $medicine_id = (int)($_POST['medicine_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 1);
    $selling_price = (float)($_POST['selling_price'] ?? 0);
    $discount = (float)($_POST['discount'] ?? 0);
    $tax_percent = (float)($_POST['tax_percent'] ?? TAX_PERCENTAGE);
    $payment_method = $_POST['payment_method'] ?? 'Cash';
    $sale_date = $_POST['sale_date'] ?? date('Y-m-d');
    $created_by = $_SESSION['username'] ?? 'Admin';

    if ($medicine_id <= 0 || $quantity <= 0) {
        set_flash('error', 'Please select a valid medicine and quantity greater than 0.');
        header('Location: ' . BASE_URL . 'sales.php');
        exit;
    }

    $db = getDB();

    // 1. Check medicine availability and stock
    $med_stmt = $db->prepare("SELECT id, medicine_name, selling_price, quantity, minimum_stock FROM medicines WHERE id = ? FOR UPDATE");
    $med_stmt->bind_param("i", $medicine_id);
    
    // Start DB Transaction
    $db->begin_transaction();

    try {
        $med_stmt->execute();
        $med_res = $med_stmt->get_result();

        if (!$med_res || $med_res->num_rows === 0) {
            throw new Exception('Selected medicine was not found in inventory.');
        }

        $med = $med_res->fetch_assoc();

        if ($med['quantity'] < $quantity) {
            throw new Exception('Insufficient stock! Only ' . $med['quantity'] . ' units available for ' . $med['medicine_name'] . '.');
        }

        if ($selling_price <= 0) {
            $selling_price = (float)$med['selling_price'];
        }

        // Calculate math
        $subtotal = $quantity * $selling_price;
        $taxable_amount = max(0, $subtotal - $discount);
        $tax_amount = ($taxable_amount * $tax_percent) / 100;
        $final_amount = $taxable_amount + $tax_amount;

        // Generate unique invoice number
        $invoice_number = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        // 2. Insert into sales table
        $sale_stmt = $db->prepare("
            INSERT INTO sales (invoice_number, customer_id, total_amount, discount, tax, final_amount, payment_method, sale_date, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $sale_stmt->bind_param(
            "siddddsss",
            $invoice_number, $customer_id, $subtotal, $discount, $tax_amount, $final_amount, $payment_method, $sale_date, $created_by
        );
        $sale_stmt->execute();
        $sale_id = $db->insert_id;
        $sale_stmt->close();

        // 3. Insert into sale_items table
        $item_stmt = $db->prepare("
            INSERT INTO sale_items (sale_id, medicine_id, quantity, selling_price, subtotal) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $item_stmt->bind_param("iiidd", $sale_id, $medicine_id, $quantity, $selling_price, $subtotal);
        $item_stmt->execute();
        $item_stmt->close();

        // 4. Deduct medicine stock & update status
        $new_qty = $med['quantity'] - $quantity;
        $new_status = 'In Stock';
        if ($new_qty <= 0) {
            $new_status = 'Out of Stock';
        } elseif ($new_qty <= $med['minimum_stock']) {
            $new_status = 'Low Stock';
        }

        $stock_stmt = $db->prepare("UPDATE medicines SET quantity = ?, status = ? WHERE id = ?");
        $stock_stmt->bind_param("isi", $new_qty, $new_status, $medicine_id);
        $stock_stmt->execute();
        $stock_stmt->close();

        // Commit Transaction
        $db->commit();

        set_flash('success', 'Sale completed successfully! Invoice #' . $invoice_number . ' generated.');
        header('Location: ' . BASE_URL . 'billing.php?invoice=' . urlencode($invoice_number));
        exit;

    } catch (Exception $e) {
        $db->rollback();
        set_flash('error', $e->getMessage());
        header('Location: ' . BASE_URL . 'sales.php');
        exit;
    }
}

header('Location: ' . BASE_URL . 'sales.php');
exit;
