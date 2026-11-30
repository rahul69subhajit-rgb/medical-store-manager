<?php
/**
 * Medicines Management Screen
 * Medical Store Management System
 */

$page_title = 'Medicine Inventory';
require_once __DIR__ . '/includes/header.php';
require_login();
require_once __DIR__ . '/includes/sidebar.php';
require_once __DIR__ . '/includes/topbar.php';

$db = getDB();

// Get filter parameters
$search_query = trim($_GET['search'] ?? '');
$category_filter = trim($_GET['category'] ?? '');
$status_filter = trim($_GET['status'] ?? '');

// Build query with filters
$sql = "
    SELECT m.*, COALESCE(s.supplier_name, 'None') AS supplier_name, COALESCE(s.company_name, '') AS supplier_company 
    FROM medicines m 
    LEFT JOIN suppliers s ON m.supplier_id = s.id 
    WHERE 1=1
";
$params = [];
$types = "";

if (!empty($search_query)) {
    $sql .= " AND (m.medicine_name LIKE ? OR m.batch_number LIKE ? OR m.manufacturer LIKE ?)";
    $like_str = "%" . $search_query . "%";
    $params[] = $like_str;
    $params[] = $like_str;
    $params[] = $like_str;
    $types .= "sss";
}

if (!empty($category_filter)) {
    $sql .= " AND m.category = ?";
    $params[] = $category_filter;
    $types .= "s";
}

if (!empty($status_filter)) {
    if ($status_filter === 'low_stock') {
        $sql .= " AND m.quantity <= m.minimum_stock AND m.quantity > 0";
    } elseif ($status_filter === 'out_of_stock') {
        $sql .= " AND m.quantity <= 0";
    } elseif ($status_filter === 'expired') {
        $sql .= " AND m.expiry_date < CURDATE()";
    } elseif ($status_filter === 'expiring') {
        $sql .= " AND m.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 90 DAY)";
    } else {
        $sql .= " AND m.status = ?";
        $params[] = $status_filter;
        $types .= "s";
    }
}

$sql .= " ORDER BY m.id DESC";

$stmt = $db->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$medicines_res = $stmt->get_result();

// Get list of active suppliers for dropdown
$suppliers_res = $db->query("SELECT id, supplier_name, company_name FROM suppliers WHERE status = 'Active' ORDER BY supplier_name ASC");
$suppliers_list = [];
while ($sup = $suppliers_res->fetch_assoc()) {
    $suppliers_list[] = $sup;
}

// Categories list
$categories = ['Tablets', 'Capsules', 'Syrups', 'Injections', 'Ointments', 'Drops', 'Antibiotics', 'Vitamins', 'Other'];
?>

<!-- Page Header & Add Button -->
<div class="page-actions-bar">
    <div class="page-title-group">
        <h2>Medicine Inventory</h2>
        <p>Comprehensive catalog, stock tracking, and expiry alerts</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-primary" onclick="openModal('addMedicineModal')">
            <i data-lucide="plus-circle"></i>
            <span>Add New Medicine</span>
        </button>
    </div>
</div>

<!-- Search & Filters Toolbar -->
<div class="filter-search-card">
    <form method="GET" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" style="display: flex; gap: 12px; width: 100%; flex-wrap: wrap; align-items: center;">
        <div class="search-input-group">
            <i data-lucide="search"></i>
            <input type="text" name="search" value="<?= htmlspecialchars($search_query) ?>" placeholder="Search medicine, batch, or manufacturer...">
        </div>

        <div class="filter-group">
            <select name="category" class="filter-select">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat ?>" <?= ($category_filter === $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                <?php endforeach; ?>
            </select>

            <select name="status" class="filter-select">
                <option value="">All Stock Status</option>
                <option value="In Stock" <?= ($status_filter === 'In Stock') ? 'selected' : '' ?>>In Stock</option>
                <option value="low_stock" <?= ($status_filter === 'low_stock') ? 'selected' : '' ?>>Low Stock</option>
                <option value="out_of_stock" <?= ($status_filter === 'out_of_stock') ? 'selected' : '' ?>>Out of Stock</option>
                <option value="expiring" <?= ($status_filter === 'expiring') ? 'selected' : '' ?>>Expiring in 90 Days</option>
                <option value="expired" <?= ($status_filter === 'expired') ? 'selected' : '' ?>>Expired</option>
            </select>

            <button type="submit" class="btn btn-secondary btn-sm">
                <i data-lucide="filter"></i> Filter
            </button>

            <?php if (!empty($search_query) || !empty($category_filter) || !empty($status_filter)): ?>
                <a href="<?= BASE_URL ?>medicines.php" class="btn btn-secondary btn-sm" title="Clear Filters">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Medicines Table Card -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Medicine & Info</th>
                    <th>Category</th>
                    <th>Batch</th>
                    <th>Supplier</th>
                    <th>Buy / Sell Price</th>
                    <th>Profit</th>
                    <th>Stock</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($medicines_res && $medicines_res->num_rows > 0): ?>
                    <?php while ($med = $medicines_res->fetch_assoc()): 
                        $margin = $med['selling_price'] - $med['purchase_price'];
                        $is_expired = (strtotime($med['expiry_date']) < time());
                        $is_expiring = (strtotime($med['expiry_date']) < strtotime('+90 days') && !$is_expired);
                    ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($med['medicine_name']) ?></strong>
                                <div style="font-size: 11.5px; color: var(--text-light);"><?= htmlspecialchars($med['manufacturer']) ?></div>
                            </td>
                            <td><span class="category-badge"><?= htmlspecialchars($med['category']) ?></span></td>
                            <td><span class="batch-pill"><?= htmlspecialchars($med['batch_number']) ?></span></td>
                            <td><?= htmlspecialchars($med['supplier_name']) ?></td>
                            <td>
                                <span style="color: var(--text-muted); font-size: 12px;"><?= CURRENCY_SYMBOL ?><?= number_format($med['purchase_price'], 2) ?></span>
                                <span style="margin: 0 4px;">/</span>
                                <strong><?= CURRENCY_SYMBOL ?><?= number_format($med['selling_price'], 2) ?></strong>
                            </td>
                            <td>
                                <span style="color: <?= $margin >= 0 ? 'var(--success)' : 'var(--danger)' ?>; font-weight: 600;">
                                    +<?= CURRENCY_SYMBOL ?><?= number_format($margin, 2) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($med['quantity'] <= 0): ?>
                                    <span class="stock-pill stock-low">0 units</span>
                                <?php elseif ($med['quantity'] <= $med['minimum_stock']): ?>
                                    <span class="stock-pill stock-low"><?= $med['quantity'] ?> units</span>
                                <?php else: ?>
                                    <span class="stock-pill stock-normal"><?= $med['quantity'] ?> units</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="expiry-tag <?= $is_expired ? 'expiry-urgent' : ($is_expiring ? 'expiry-warning' : '') ?>">
                                    <?= date('d M Y', strtotime($med['expiry_date'])) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($is_expired): ?>
                                    <span class="badge badge-danger">Expired</span>
                                <?php elseif ($med['quantity'] <= 0): ?>
                                    <span class="badge badge-danger">Out of Stock</span>
                                <?php elseif ($med['quantity'] <= $med['minimum_stock']): ?>
                                    <span class="badge badge-warning">Low Stock</span>
                                <?php else: ?>
                                    <span class="badge badge-success">In Stock</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <button type="button" class="btn-action btn-action-edit" title="Edit Medicine" onclick='editMedicine(<?= json_encode($med) ?>)'>
                                        <i data-lucide="edit-3"></i>
                                    </button>
                                    <a href="<?= BASE_URL ?>php/medicine_delete.php?id=<?= $med['id'] ?>&token=<?= csrf_token() ?>" class="btn-action btn-action-delete" title="Delete Medicine" onclick="return confirm('Are you sure you want to delete this medicine?');">
                                        <i data-lucide="trash-2"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i data-lucide="package-x"></i>
                                </div>
                                <h4 class="empty-state-title">No Medicines Found</h4>
                                <p class="empty-state-text">No medicine records match your search criteria. Add a new medicine or clear your filters.</p>
                                <button type="button" class="btn btn-primary btn-sm" onclick="openModal('addMedicineModal')">
                                    <i data-lucide="plus"></i> Add Medicine
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal 1: Add New Medicine -->
<div class="modal-backdrop" id="addMedicineModal">
    <div class="modal modal-lg">
        <div class="modal-header">
            <h3 class="modal-title">Add New Medicine</h3>
            <button type="button" class="modal-close" data-modal-close>
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="<?= BASE_URL ?>php/medicine_add.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Medicine Name <span class="required">*</span></label>
                        <input type="text" name="medicine_name" class="form-control" placeholder="e.g. Paracetamol 650mg" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category <span class="required">*</span></label>
                        <select name="category" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat ?>"><?= $cat ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Batch Number <span class="required">*</span></label>
                        <input type="text" name="batch_number" class="form-control" placeholder="e.g. DOL-8821" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Supplier / Distributor</label>
                        <select name="supplier_id" class="form-select">
                            <option value="">-- Select Supplier --</option>
                            <?php foreach ($suppliers_list as $sup): ?>
                                <option value="<?= $sup['id'] ?>"><?= htmlspecialchars($sup['supplier_name']) ?> (<?= htmlspecialchars($sup['company_name']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Purchase Price (<?= CURRENCY_SYMBOL ?>) <span class="required">*</span></label>
                        <input type="number" step="0.01" name="purchase_price" class="form-control" placeholder="0.00" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Selling Price (<?= CURRENCY_SYMBOL ?>) <span class="required">*</span></label>
                        <input type="number" step="0.01" name="selling_price" class="form-control" placeholder="0.00" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Quantity in Stock <span class="required">*</span></label>
                        <input type="number" name="quantity" class="form-control" placeholder="100" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Minimum Stock Alert Level</label>
                        <input type="number" name="minimum_stock" class="form-control" value="10" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Expiry Date <span class="required">*</span></label>
                        <input type="date" name="expiry_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Manufacturer Company</label>
                        <input type="text" name="manufacturer" class="form-control" placeholder="e.g. Cipla, Micro Labs">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Description / Dosage Notes</label>
                    <textarea name="description" class="form-control" placeholder="Optional clinical indications, composition, or storage instructions..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary">Save Medicine</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Edit Medicine -->
<div class="modal-backdrop" id="editMedicineModal">
    <div class="modal modal-lg">
        <div class="modal-header">
            <h3 class="modal-title">Edit Medicine Details</h3>
            <button type="button" class="modal-close" data-modal-close>
                <i data-lucide="x"></i>
            </button>
        </div>
        <form action="<?= BASE_URL ?>php/medicine_edit.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Medicine Name <span class="required">*</span></label>
                        <input type="text" name="medicine_name" id="edit_medicine_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category <span class="required">*</span></label>
                        <select name="category" id="edit_category" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat ?>"><?= $cat ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Batch Number <span class="required">*</span></label>
                        <input type="text" name="batch_number" id="edit_batch_number" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Supplier</label>
                        <select name="supplier_id" id="edit_supplier_id" class="form-select">
                            <option value="">-- Select Supplier --</option>
                            <?php foreach ($suppliers_list as $sup): ?>
                                <option value="<?= $sup['id'] ?>"><?= htmlspecialchars($sup['supplier_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Purchase Price (<?= CURRENCY_SYMBOL ?>)</label>
                        <input type="number" step="0.01" name="purchase_price" id="edit_purchase_price" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Selling Price (<?= CURRENCY_SYMBOL ?>)</label>
                        <input type="number" step="0.01" name="selling_price" id="edit_selling_price" class="form-control" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" id="edit_quantity" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Minimum Stock Alert</label>
                        <input type="number" name="minimum_stock" id="edit_minimum_stock" class="form-control" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Expiry Date</label>
                        <input type="date" name="expiry_date" id="edit_expiry_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Manufacturer</label>
                        <input type="text" name="manufacturer" id="edit_manufacturer" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="edit_description" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary">Update Medicine</button>
            </div>
        </form>
    </div>
</div>

<script>
function editMedicine(med) {
    document.getElementById('edit_id').value = med.id;
    document.getElementById('edit_medicine_name').value = med.medicine_name;
    document.getElementById('edit_category').value = med.category;
    document.getElementById('edit_batch_number').value = med.batch_number;
    document.getElementById('edit_supplier_id').value = med.supplier_id || '';
    document.getElementById('edit_purchase_price').value = med.purchase_price;
    document.getElementById('edit_selling_price').value = med.selling_price;
    document.getElementById('edit_quantity').value = med.quantity;
    document.getElementById('edit_minimum_stock').value = med.minimum_stock;
    document.getElementById('edit_expiry_date').value = med.expiry_date;
    document.getElementById('edit_manufacturer').value = med.manufacturer || '';
    document.getElementById('edit_description').value = med.description || '';

    openModal('editMedicineModal');
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
