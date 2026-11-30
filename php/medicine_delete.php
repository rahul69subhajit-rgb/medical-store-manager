<?php
/**
 * Delete Medicine Backend Handler
 * Medical Store Management System
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

require_login();
require_role(['admin', 'manager']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['id'])) {
    $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
    $token = $_POST['csrf_token'] ?? $_GET['token'] ?? '';

    if (!verify_csrf_token($token)) {
        set_flash('error', 'Security validation failed.');
        header('Location: ' . BASE_URL . 'medicines.php');
        exit;
    }

    if ($id > 0) {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM medicines WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            set_flash('success', 'Medicine deleted successfully.');
        } else {
            set_flash('error', 'Could not delete medicine: ' . $stmt->error);
        }
        $stmt->close();
    }
}

header('Location: ' . BASE_URL . 'medicines.php');
exit;
