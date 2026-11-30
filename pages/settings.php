<?php
require_once __DIR__ . '/../php/auth.php';
requireAuth();
$pageTitle = 'Settings';
$pageKey = 'settings';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="content-card">
  <h3>Application Settings</h3>
  <div class="alert info">The system is configured for local XAMPP hosting at <strong>http://localhost/MedicalStoreManagement</strong>.</div>
  <div class="table-wrap"><table><thead><tr><th>Setting</th><th>Value</th></tr></thead><tbody>
    <tr><td>Database</td><td>medical_store</td></tr>
    <tr><td>Host</td><td>127.0.0.1</td></tr>
    <tr><td>Framework</td><td>PHP + MySQL PDO</td></tr>
    <tr><td>Theme</td><td>Professional medical dashboard</td></tr>
  </tbody></table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
