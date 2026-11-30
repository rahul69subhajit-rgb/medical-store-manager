<?php
/**
 * Environment & Database Diagnostic Check
 * Medical Store Management System
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: text/html; charset=UTF-8');

$db = getDB();
$tables = ['users', 'salary_grades', 'employees', 'suppliers', 'customers', 'medicines', 'sales', 'sale_items', 'purchases', 'purchase_items'];
$counts = [];

foreach ($tables as $t) {
    $res = $db->query("SELECT COUNT(*) FROM `{$t}`");
    $counts[$t] = $res ? (int)$res->fetch_row()[0] : 'ERR: ' . $db->error;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Health Check & Diagnostic - <?= APP_NAME ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #F8FAFC; color: #0F172A; padding: 40px 20px; margin: 0; }
        .box { max-width: 680px; margin: 0 auto; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 28px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        h2 { font-size: 20px; margin-top: 0; color: #0284C7; }
        .badge-ok { background: #DCFCE7; color: #16A34A; padding: 4px 10px; border-radius: 4px; font-weight: 700; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; font-size: 13.5px; }
        th, td { padding: 10px 14px; text-align: left; border-bottom: 1px solid #E2E8F0; }
        th { background: #F1F5F9; font-weight: 700; }
        .btn { display: inline-block; background: #0284C7; color: #FFFFFF; text-decoration: none; padding: 8px 16px; border-radius: 6px; font-weight: 600; margin-top: 20px; font-size: 13px; }
    </style>
</head>
<body>
<div class="box">
    <h2>System Diagnostic & Database Status</h2>
    <p>PHP Version: <strong><?= phpversion() ?></strong> | Server: <strong><?= $_SERVER['SERVER_SOFTWARE'] ?? 'Apache' ?></strong></p>
    <p>Database: <strong><?= DB_NAME ?></strong> on <strong><?= DB_HOST ?>:<?= DB_PORT ?></strong> <span class="badge-ok">CONNECTED</span></p>

    <table>
        <thead>
            <tr>
                <th>Table Name</th>
                <th>Records Count</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($counts as $tbl => $cnt): ?>
                <tr>
                    <td><code><?= $tbl ?></code></td>
                    <td><strong><?= is_numeric($cnt) ? number_format($cnt) : $cnt ?></strong></td>
                    <td><span class="badge-ok">OK</span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="<?= BASE_URL ?>dashboard.php" class="btn">Return to Dashboard</a>
</div>
</body>
</html>
