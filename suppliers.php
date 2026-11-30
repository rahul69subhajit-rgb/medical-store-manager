<?php
/**
 * Suppliers Management Screen
 * Medical Store Management System
 */

$page_title = 'Suppliers Directory';
require_once __DIR__ . '/includes/header.php';
require_login();
require_once __DIR__ . '/includes/sidebar.php';
require_once __DIR__ . '/includes/topbar.php';

$db = getDB();

$search_query = trim($_GET['search'] ?? '');

$sql = "SELECT * FROM suppliers WHERE 1=1";
$params = [];
$types = "";

if (!empty($search_query)) {
    $sql .= " AND (supplier_name LIKE ? OR company_name LIKE ? OR phone LIKE ? OR email LIKE ? OR gst_number LIKE ?)";
    $like = "%" . $search_query . "%";
    $params = [$like, $like, $like, $like, $like];
    $types = "sssss";
}

$sql .= " ORDER BY id DESC";

$stmt = $db->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$suppliers_res = $stmt->get_result();

$total_suppliers = (int)$db->query("SELECT COUNT(*) FROM suppliers")->fetch_row()[0];
$active_suppliers = (int)$db->query("SELECT COUNT(*) FROM suppliers WHERE status = 'Active'")->fetch_row()[0];
?>

<!-- Page Title & Actions -->
<div class="page-actions-bar">
    <div class="page-title-group">
        <h2>Suppliers & Distributors</h2>
        <p>Manage pharmaceutical vendors, supply agreements, and tax IDs</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-primary" onclick="openModal('addSupplierModal')">
            <i data-lucide="plus-circle"></i>
            <span>Add New Supplier</span>
        </button>
    </div>
</div>

<!-- Supplier KPI Row -->
<div class="bento-kpi-grid" style="grid-template-columns: repeat(2, 1fr); margin-bottom: 20px;">
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Total Suppliers</span>
            <div class="kpi-icon-wrapper kpi-blue">
                <i data-lucide="building-2"></i>
            </div>
        </div>
        <div class="kpi-value"><?= number_format($total_suppliers) ?></div>
        <div class="kpi-footer">
            <span class="badge badge-info">Registered Vendors</span>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Active Vendors</span>
            <div class="kpi-icon-wrapper kpi-green">
                <i data-lucide="check-circle-2"></i>
            </div>
        </div>
        <div class="kpi-value"><?= number_format($active_suppliers) ?></div>
        <div class="kpi-footer">
            <span class="badge badge-success">Available for Inward Orders</span>
        </div>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="filter-search-card">
    <form method="GET" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" style="display: flex; gap: 12px; width: 100%; align-items: center;">
        <div class="search-input-group">
            <i data-lucide="search"></i>
            <input type="text" name="search" value="<?= htmlspecialchars($search_query) ?>" placeholder="Search by name, company, phone, or GST number...">
        </div>
        <button type="submit" class="btn btn-secondary btn-sm">
            <i data-lucide="search"></i> Search
        </button>
        <?php if (!empty($search_query)): ?>
            <a href="<?= BASE_URL ?>suppliers.php" class="btn btn-secondary btn-sm">Reset</a>
        <?php endif; ?>
    </form>
</div>

<!-- Suppliers Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Supplier Contact</th>
                    <th>Company / Firm</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>GST Number</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($suppliers_res && $suppliers_res->num_rows > 0): ?>
                    <?php while ($sup = $suppliers_res->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($sup['supplier_name']) ?></strong>
                                <div style="font-size: 11.5px; color: var(--text-light); max-width: 250px;"><?= htmlspecialchars($sup['address']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($sup['company_name']) ?></td>
                            <td><?= htmlspecialchars($sup['phone']) ?></td>
                            <td><?= htmlspecialchars($sup['email']) ?></td>
                            <td><span class="batch-pill"><?= htmlspecialchars($sup['gst_number'] ?: 'N/A') ?></span></td>
                            <td>
                                <?php if ($sup['status'] === 'Active'): ?>
                                    <span class="badge badge-success">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <button type="button" class="btn-action btn-action-edit" title="Edit Supplier" onclick='editSupplier(<?= json_encode($sup) ?>)'>
                                        <i data-lucide="edit-3"></i>
                                    </button>
                                    <a href="<?= BASE_URL ?>php/supplier_delete.php?id=<?= $sup['id'] ?>&token=<?= csrf_token() ?>" class="btn-action btn-action-delete" title="Delete Supplier" onclick="return confirm('Are you sure you want to delete this supplier?');">
                                        <i data-lucide="trash-2"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i data-lucide="building"></i>
                                </div>
                                <h4 class="empty-state-title">No Suppliers Found</h4>
                                <p class="empty-state-text">No supplier records found. Click below to add a new vendor.</p>
                                <button type="button" class="btn btn-primary btn-sm" onclick="openModal('addSupplierModal')">
                                    <i data-lucide="plus"></i> Add Supplier
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Add Supplier -->
<div class="modal-backdrop" id="addSupplierModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Add New Supplier</h3>
            <button type="button" class="modal-close" data-modal-close>
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="<?= BASE_URL ?>php/supplier_add.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Contact Person <span class="required">*</span></label>
                        <input type="text" name="supplier_name" class="form-control" placeholder="e.g. Ramesh Gupta" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Company / Agency Name <span class="required">*</span></label>
                        <input type="text" name="company_name" class="form-control" placeholder="e.g. Sun Pharma Distributors" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Phone Number <span class="required">*</span></label>
                        <input type="text" name="phone" class="form-control" placeholder="e.g. 9822011223" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="orders@distributor.com">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">GST / Tax Identification</label>
                        <input type="text" name="gst_number" class="form-control" placeholder="27AABCS1429B1Z1">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Office / Warehouse Address</label>
                    <textarea name="address" class="form-control" placeholder="Street, Industrial Area, City, State..." required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary">Save Supplier</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Supplier -->
<div class="modal-backdrop" id="editSupplierModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Edit Supplier</h3>
            <button type="button" class="modal-close" data-modal-close>
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="<?= BASE_URL ?>php/supplier_edit.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="id" id="edit_sup_id">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Contact Person <span class="required">*</span></label>
                        <input type="text" name="supplier_name" id="edit_sup_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Company Name <span class="required">*</span></label>
                        <input type="text" name="company_name" id="edit_sup_company" class="form-control" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Phone Number <span class="required">*</span></label>
                        <input type="text" name="phone" id="edit_sup_phone" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" id="edit_sup_email" class="form-control">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">GST Number</label>
                        <input type="text" name="gst_number" id="edit_sup_gst" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" id="edit_sup_status" class="form-select">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Address</label>
                    <textarea name="address" id="edit_sup_address" class="form-control" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary">Update Supplier</button>
            </div>
        </form>
    </div>
</div>

<script>
function editSupplier(sup) {
    document.getElementById('edit_sup_id').value = sup.id;
    document.getElementById('edit_sup_name').value = sup.supplier_name;
    document.getElementById('edit_sup_company').value = sup.company_name;
    document.getElementById('edit_sup_phone').value = sup.phone;
    document.getElementById('edit_sup_email').value = sup.email;
    document.getElementById('edit_sup_gst').value = sup.gst_number || '';
    document.getElementById('edit_sup_status').value = sup.status;
    document.getElementById('edit_sup_address').value = sup.address;

    openModal('editSupplierModal');
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
