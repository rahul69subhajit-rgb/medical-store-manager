<?php
/**
 * Customers Directory
 * Medical Store Management System
 */

$page_title = 'Customers Directory';
require_once __DIR__ . '/includes/header.php';
require_login();
require_once __DIR__ . '/includes/sidebar.php';
require_once __DIR__ . '/includes/topbar.php';

$db = getDB();

$search_query = trim($_GET['search'] ?? '');

$sql = "
    SELECT c.*, 
           COUNT(s.id) AS total_orders, 
           COALESCE(SUM(s.final_amount), 0) AS total_spent 
    FROM customers c 
    LEFT JOIN sales s ON c.id = s.customer_id 
    WHERE 1=1
";
$params = [];
$types = "";

if (!empty($search_query)) {
    $sql .= " AND (c.customer_name LIKE ? OR c.phone LIKE ? OR c.email LIKE ? OR c.address LIKE ?)";
    $like = "%" . $search_query . "%";
    $params = [$like, $like, $like, $like];
    $types = "ssss";
}

$sql .= " GROUP BY c.id ORDER BY c.id DESC";

$stmt = $db->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$customers_res = $stmt->get_result();

$total_customers = (int)$db->query("SELECT COUNT(*) FROM customers")->fetch_row()[0];
?>

<!-- Page Title & Add Button -->
<div class="page-actions-bar">
    <div class="page-title-group">
        <h2>Customer Directory</h2>
        <p>Manage patient profiles, contact records, and prescription histories</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-primary" onclick="openModal('addCustomerModal')">
            <i data-lucide="user-plus"></i>
            <span>Add New Customer</span>
        </button>
    </div>
</div>

<!-- Customer KPI -->
<div class="bento-kpi-grid" style="grid-template-columns: 1fr; margin-bottom: 20px;">
    <div class="kpi-card" style="max-width: 320px;">
        <div class="kpi-top">
            <span class="kpi-label">Registered Customers</span>
            <div class="kpi-icon-wrapper kpi-green">
                <i data-lucide="users"></i>
            </div>
        </div>
        <div class="kpi-value"><?= number_format($total_customers) ?></div>
        <div class="kpi-footer">
            <span class="badge badge-success">Patient Records</span>
        </div>
    </div>
</div>

<!-- Search Bar -->
<div class="filter-search-card">
    <form method="GET" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" style="display: flex; gap: 12px; width: 100%; align-items: center;">
        <div class="search-input-group">
            <i data-lucide="search"></i>
            <input type="text" name="search" value="<?= htmlspecialchars($search_query) ?>" placeholder="Search customer by name, phone, or email...">
        </div>
        <button type="submit" class="btn btn-secondary btn-sm">
            <i data-lucide="search"></i> Search
        </button>
        <?php if (!empty($search_query)): ?>
            <a href="<?= BASE_URL ?>customers.php" class="btn btn-secondary btn-sm">Reset</a>
        <?php endif; ?>
    </form>
</div>

<!-- Customers Table Card -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Invoices</th>
                    <th>Total Spent</th>
                    <th>Registered Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($customers_res && $customers_res->num_rows > 0): ?>
                    <?php while ($cust = $customers_res->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($cust['customer_name']) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($cust['phone']) ?></td>
                            <td><?= htmlspecialchars($cust['email'] ?: 'N/A') ?></td>
                            <td>
                                <span style="font-size: 12px; color: var(--text-muted); max-width: 200px; display: inline-block;">
                                    <?= htmlspecialchars($cust['address'] ?: 'N/A') ?>
                                </span>
                            </td>
                            <td><span class="badge badge-secondary"><?= $cust['total_orders'] ?> orders</span></td>
                            <td>
                                <strong><?= CURRENCY_SYMBOL ?><?= number_format($cust['total_spent'], 2) ?></strong>
                            </td>
                            <td><?= date('d M Y', strtotime($cust['created_at'])) ?></td>
                            <td>
                                <div class="table-actions">
                                    <button type="button" class="btn-action btn-action-edit" title="Edit Customer" onclick='editCustomer(<?= json_encode($cust) ?>)'>
                                        <i data-lucide="edit-3"></i>
                                    </button>
                                    <a href="<?= BASE_URL ?>php/customer_delete.php?id=<?= $cust['id'] ?>&token=<?= csrf_token() ?>" class="btn-action btn-action-delete" title="Delete Customer" onclick="return confirm('Are you sure you want to delete this customer?');">
                                        <i data-lucide="trash-2"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i data-lucide="user-x"></i>
                                </div>
                                <h4 class="empty-state-title">No Customers Found</h4>
                                <p class="empty-state-text">No customer profiles match your search.</p>
                                <button type="button" class="btn btn-primary btn-sm" onclick="openModal('addCustomerModal')">
                                    <i data-lucide="plus"></i> Add Customer
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Add Customer -->
<div class="modal-backdrop" id="addCustomerModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Add New Customer</h3>
            <button type="button" class="modal-close" data-modal-close>
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="<?= BASE_URL ?>php/customer_add.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Customer Name <span class="required">*</span></label>
                    <input type="text" name="customer_name" class="form-control" placeholder="e.g. Rahul Deshmukh" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Phone Number <span class="required">*</span></label>
                        <input type="text" name="phone" class="form-control" placeholder="e.g. 9890123456" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="customer@example.com">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Home / Delivery Address</label>
                    <textarea name="address" class="form-control" placeholder="Flat / Building, Area, Landmark, City..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary">Save Customer</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Customer -->
<div class="modal-backdrop" id="editCustomerModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Edit Customer Profile</h3>
            <button type="button" class="modal-close" data-modal-close>
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="<?= BASE_URL ?>php/customer_edit.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="id" id="edit_cust_id">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Customer Name <span class="required">*</span></label>
                    <input type="text" name="customer_name" id="edit_cust_name" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Phone Number <span class="required">*</span></label>
                        <input type="text" name="phone" id="edit_cust_phone" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" id="edit_cust_email" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Address</label>
                    <textarea name="address" id="edit_cust_address" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary">Update Profile</button>
            </div>
        </form>
    </div>
</div>

<script>
function editCustomer(cust) {
    document.getElementById('edit_cust_id').value = cust.id;
    document.getElementById('edit_cust_name').value = cust.customer_name;
    document.getElementById('edit_cust_phone').value = cust.phone;
    document.getElementById('edit_cust_email').value = cust.email || '';
    document.getElementById('edit_cust_address').value = cust.address || '';

    openModal('editCustomerModal');
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
