<?php
$user = currentUser();
?>
<div class="app-shell">
  <aside class="sidebar">
    <div class="brand-box">
      <div class="brand-badge">MS</div>
      <div>
        <div class="mini-label">Pharmacy</div>
        <strong>Medical Store</strong>
      </div>
    </div>

    <nav class="nav-list">
      <a class="nav-link <?php echo ($pageKey ?? '') === 'dashboard' ? 'active' : ''; ?>" href="/MedicalStoreManagement/dashboard.php">Dashboard</a>
      <div class="nav-group">Management</div>
      <a class="nav-link <?php echo ($pageKey ?? '') === 'medicines' ? 'active' : ''; ?>" href="/MedicalStoreManagement/pages/medicines.php">Medicines</a>
      <a class="nav-link <?php echo ($pageKey ?? '') === 'categories' ? 'active' : ''; ?>" href="/MedicalStoreManagement/pages/categories.php">Categories</a>
      <a class="nav-link <?php echo ($pageKey ?? '') === 'suppliers' ? 'active' : ''; ?>" href="/MedicalStoreManagement/pages/suppliers.php">Suppliers</a>
      <a class="nav-link <?php echo ($pageKey ?? '') === 'customers' ? 'active' : ''; ?>" href="/MedicalStoreManagement/pages/customers.php">Customers</a>
      <a class="nav-link <?php echo ($pageKey ?? '') === 'sales' ? 'active' : ''; ?>" href="/MedicalStoreManagement/pages/sales.php">Sales</a>
      <a class="nav-link <?php echo ($pageKey ?? '') === 'purchases' ? 'active' : ''; ?>" href="/MedicalStoreManagement/pages/purchases.php">Purchases</a>
      <a class="nav-link <?php echo ($pageKey ?? '') === 'inventory' ? 'active' : ''; ?>" href="/MedicalStoreManagement/pages/inventory.php">Inventory</a>
      <a class="nav-link <?php echo ($pageKey ?? '') === 'expiry' ? 'active' : ''; ?>" href="/MedicalStoreManagement/pages/expiry.php">Expiry</a>
      <a class="nav-link <?php echo ($pageKey ?? '') === 'reports' ? 'active' : ''; ?>" href="/MedicalStoreManagement/pages/reports.php">Reports</a>
      <a class="nav-link <?php echo ($pageKey ?? '') === 'profile' ? 'active' : ''; ?>" href="/MedicalStoreManagement/pages/profile.php">Profile</a>
      <a class="nav-link <?php echo ($pageKey ?? '') === 'settings' ? 'active' : ''; ?>" href="/MedicalStoreManagement/pages/settings.php">Settings</a>
      <?php if (($user['role'] ?? '') === 'Admin'): ?>
        <a class="nav-link <?php echo ($pageKey ?? '') === 'users' ? 'active' : ''; ?>" href="/MedicalStoreManagement/pages/users.php">Users</a>
      <?php endif; ?>
      <a class="nav-link danger-link" href="/MedicalStoreManagement/php/logout.php">Logout</a>
    </nav>
  </aside>

  <main class="main-panel">
    <header class="topbar">
      <div>
        <div class="mini-label">Operations Overview</div>
        <h1><?php echo htmlspecialchars($pageTitle ?? 'Medical Store'); ?></h1>
      </div>
      <div class="topbar-actions">
        <div class="user-chip">
          <span>Welcome</span>
          <strong><?php echo htmlspecialchars(($user['full_name'] ?? 'User')); ?></strong>
        </div>
        <a href="/MedicalStoreManagement/php/logout.php" class="logout-btn">Logout</a>
      </div>
    </header>
