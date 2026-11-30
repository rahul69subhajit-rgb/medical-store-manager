<?php
/**
 * System Settings & User Management
 * Medical Store Management System
 */

$page_title = 'System Settings';
require_once __DIR__ . '/includes/header.php';
require_login();
require_once __DIR__ . '/includes/sidebar.php';
require_once __DIR__ . '/includes/topbar.php';

$db = getDB();
$current_user = current_user();

// Handle Password Change Form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_password') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        set_flash('error', 'Security token mismatch.');
        header('Location: ' . BASE_URL . 'settings.php');
        exit;
    }

    $current_pass = $_POST['current_password'] ?? '';
    $new_pass = $_POST['new_password'] ?? '';
    $confirm_pass = $_POST['confirm_password'] ?? '';

    if (empty($current_pass) || empty($new_pass)) {
        set_flash('error', 'Please fill all password fields.');
    } elseif ($new_pass !== $confirm_pass) {
        set_flash('error', 'New password and confirmation do not match.');
    } elseif (strlen($new_pass) < 6) {
        set_flash('error', 'New password must be at least 6 characters.');
    } else {
        $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $current_user['id']);
        $stmt->execute();
        $user_hash = $stmt->get_result()->fetch_assoc()['password'] ?? '';
        $stmt->close();

        if (password_verify($current_pass, $user_hash)) {
            $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
            $up_stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
            $up_stmt->bind_param("si", $new_hash, $current_user['id']);
            if ($up_stmt->execute()) {
                set_flash('success', 'Your password has been successfully updated.');
            } else {
                set_flash('error', 'Failed to update password: ' . $up_stmt->error);
            }
            $up_stmt->close();
        } else {
            set_flash('error', 'Current password was incorrect.');
        }
    }
    header('Location: ' . BASE_URL . 'settings.php');
    exit;
}

// Fetch all system users (if admin or manager)
$users_res = $db->query("SELECT id, username, role, created_at FROM users ORDER BY id ASC");
?>

<!-- Page Title -->
<div class="page-actions-bar">
    <div class="page-title-group">
        <h2>System Settings & Preferences</h2>
        <p>Manage store profile, account credentials, and system user privileges</p>
    </div>
    <?php if ($current_user['role'] === 'admin'): ?>
        <div class="page-actions">
            <button type="button" class="btn btn-primary" onclick="openModal('addUserModal')">
                <i data-lucide="user-plus"></i>
                <span>Add System User</span>
            </button>
        </div>
    <?php endif; ?>
</div>

<div class="bento-main-grid">
    <!-- Store Profile Configuration Card (Col 6) -->
    <div class="card bento-col-6">
        <div class="card-header">
            <div>
                <h3 class="card-title">
                    <i data-lucide="store"></i>
                    <span>Store Identity & Compliance</span>
                </h3>
                <p class="card-subtitle">Pharmacy license and tax parameters</p>
            </div>
        </div>

        <div style="font-size: 13.5px; line-height: 1.8;">
            <div style="margin-bottom: 12px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                <span style="color: var(--text-muted); font-size: 12px; display: block;">Pharmacy Name:</span>
                <strong>MedStore Pharmacy & Healthcare</strong>
            </div>

            <div style="margin-bottom: 12px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                <span style="color: var(--text-muted); font-size: 12px; display: block;">Store Location:</span>
                <span>101, Medical Plaza, Hospital Road, Pune - 411001</span>
            </div>

            <div style="margin-bottom: 12px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                <span style="color: var(--text-muted); font-size: 12px; display: block;">Contact & Email:</span>
                <span>+91 (020) 2554-9898 / contact@medstore.com</span>
            </div>

            <div style="margin-bottom: 12px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                <span style="color: var(--text-muted); font-size: 12px; display: block;">Drug License No:</span>
                <span class="batch-pill">MH-PUN-2024-8891</span>
            </div>

            <div style="margin-bottom: 12px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                <span style="color: var(--text-muted); font-size: 12px; display: block;">GSTIN / Tax ID:</span>
                <span class="batch-pill">27AABCM9988D1Z8</span>
            </div>

            <div>
                <span style="color: var(--text-muted); font-size: 12px; display: block;">Standard Tax Rate:</span>
                <strong><?= TAX_PERCENTAGE ?>% (GST)</strong>
            </div>
        </div>
    </div>

    <!-- Security & Password Change Card (Col 6) -->
    <div class="card bento-col-6">
        <div class="card-header">
            <div>
                <h3 class="card-title">
                    <i data-lucide="shield-check"></i>
                    <span>Change My Password</span>
                </h3>
                <p class="card-subtitle">Logged in as: <strong><?= htmlspecialchars($current_user['username']) ?></strong> (<?= strtoupper($current_user['role']) ?>)</p>
            </div>
        </div>

        <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST" onsubmit="return validateForm(this);">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="action" value="change_password">

            <div class="form-group">
                <label class="form-label">Current Password <span class="required">*</span></label>
                <input type="password" name="current_password" class="form-control" placeholder="Enter current password" required>
            </div>

            <div class="form-group">
                <label class="form-label">New Password <span class="required">*</span></label>
                <input type="password" name="new_password" class="form-control" placeholder="Minimum 6 characters" required>
            </div>

            <div class="form-group">
                <label class="form-label">Confirm New Password <span class="required">*</span></label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Re-type new password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 8px;">
                <i data-lucide="lock"></i> Update Password
            </button>
        </form>
    </div>

    <!-- User Management Table (Col 12) -->
    <?php if ($current_user['role'] === 'admin'): ?>
        <div class="card bento-col-12">
            <div class="card-header">
                <div>
                    <h3 class="card-title">
                        <i data-lucide="users"></i>
                        <span>System User Accounts & Role Permissions</span>
                    </h3>
                    <p class="card-subtitle">Active accounts authorized to access the system</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Username</th>
                            <th>Role / Permission Level</th>
                            <th>Created Timestamp</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($u = $users_res->fetch_assoc()): ?>
                            <tr>
                                <td>#<?= $u['id'] ?></td>
                                <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                                <td>
                                    <?php if ($u['role'] === 'admin'): ?>
                                        <span class="badge badge-danger">ADMIN (Full Access)</span>
                                    <?php elseif ($u['role'] === 'manager'): ?>
                                        <span class="badge badge-warning">MANAGER</span>
                                    <?php elseif ($u['role'] === 'pharmacist'): ?>
                                        <span class="badge badge-info">PHARMACIST</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">STAFF</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d M Y, h:i A', strtotime($u['created_at'])) ?></td>
                                <td><span class="badge badge-success">Active</span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal: Add New System User -->
<?php if ($current_user['role'] === 'admin'): ?>
    <div class="modal-backdrop" id="addUserModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Create New System User</h3>
                <button type="button" class="modal-close" data-modal-close>
                    <i data-lucide="x"></i>
                </button>
            </div>
            <form action="<?= BASE_URL ?>php/create_user.php" method="POST" onsubmit="return validateForm(this);">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Username <span class="required">*</span></label>
                        <input type="text" name="username" class="form-control" placeholder="e.g. pharmacist2" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password <span class="required">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">System Role <span class="required">*</span></label>
                        <select name="role" class="form-select" required>
                            <option value="pharmacist">Pharmacist (Inventory & POS)</option>
                            <option value="manager">Manager (Inventory, POS, Reports, HR)</option>
                            <option value="staff">Staff (POS Sales Only)</option>
                            <option value="admin">Administrator (Complete System Control)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                    <button type="submit" class="btn btn-primary">Create User</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
