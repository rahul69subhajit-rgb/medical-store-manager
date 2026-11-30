<?php
/**
 * Purchases & Stock Inward Management
 * Medical Store Management System
 */

$page_title = 'Purchases & Inward Stock';
require_once __DIR__ . '/includes/header.php';
require_login();
require_once __DIR__ . '/includes/sidebar.php';
require_once __DIR__ . '/includes/topbar.php';

$db = getDB();

$selected_med_id = (int)($_GET['medicine_id'] ?? 0);

// Fetch suppliers
$suppliers_res = $db->query("SELECT id, supplier_name, company_name FROM suppliers WHERE status = 'Active' ORDER BY supplier_name ASC");
$suppliers_list = [];
while ($s = $suppliers_res->fetch_assoc()) {
    $suppliers_list[] = $s;
}

// Fetch all medicines
$medicines_res = $db->query("SELECT id, medicine_name, batch_number, purchase_price, quantity FROM medicines ORDER BY medicine_name ASC");
$medicines_list = [];
while ($m = $medicines_res->fetch_assoc()) {
    $medicines_list[] = $m;
}

// Fetch purchase history
$purchases_res = $db->query("
    SELECT p.*, s.supplier_name, s.company_name, m.medicine_name, m.batch_number 
    FROM purchases p 
    LEFT JOIN suppliers s ON p.supplier_id = s.id 
    LEFT JOIN medicines m ON p.medicine_id = m.id 
    ORDER BY p.id DESC
");

// Total Purchase Spent
$total_spent_res = $db->query("SELECT COALESCE(SUM(total_amount), 0), COUNT(id) FROM purchases");
$total_spent_row = $total_spent_res->fetch_row();
$total_purchase_spend = (float)$total_spent_row[0];
$total_purchase_count = (int)$total_spent_row[1];
?>

<!-- Page Title & Actions -->
<div class="page-actions-bar">
    <div class="page-title-group">
        <h2>Stock Inward & Purchases</h2>
        <p>Record wholesale medicine procurements and automatically increment inventory stock</p>
    </div>
</div>

<div class="bento-main-grid">
    <!-- Inward Stock Form (Col 5) -->
    <div class="card bento-col-5" style="border-top: 3px solid var(--secondary);">
        <div class="card-header">
            <div>
                <h3 class="card-title">
                    <i data-lucide="package-plus"></i>
                    <span>Inward Stock Entry</span>
                </h3>
                <p class="card-subtitle">Add received shipment</p>
            </div>
        </div>

        <form action="<?= BASE_URL ?>php/purchase_add.php" method="POST" onsubmit="return validateForm(this);">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="total_amount" id="pur_total_amount" value="0.00">

            <div class="form-group">
                <label class="form-label">Vendor / Supplier <span class="required">*</span></label>
                <select name="supplier_id" class="form-select" required>
                    <option value="">-- Select Vendor --</option>
                    <?php foreach ($suppliers_list as $sup): ?>
                        <option value="<?= $sup['id'] ?>"><?= htmlspecialchars($sup['supplier_name']) ?> (<?= htmlspecialchars($sup['company_name']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Medicine Item <span class="required">*</span></label>
                <select name="medicine_id" id="pur_medicine_id" class="form-select" required onchange="onPurchaseMedicineSelect(this);">
                    <option value="">-- Select Medicine --</option>
                    <?php foreach ($medicines_list as $med): ?>
                        <option value="<?= $med['id'] ?>" 
                                data-buyprice="<?= $med['purchase_price'] ?>"
                                <?= ($selected_med_id === (int)$med['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($med['medicine_name']) ?> (<?= htmlspecialchars($med['batch_number']) ?>) - Cur Stock: <?= $med['quantity'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Quantity Received <span class="required">*</span></label>
                    <input type="number" name="quantity" id="pur_quantity" class="form-control" value="50" min="1" required oninput="calculatePurchaseTotal();">
                </div>
                <div class="form-group">
                    <label class="form-label">Purchase Rate / Unit (<?= CURRENCY_SYMBOL ?>) <span class="required">*</span></label>
                    <input type="number" step="0.01" name="purchase_price" id="pur_price" class="form-control" placeholder="0.00" required oninput="calculatePurchaseTotal();">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Supplier Invoice / Ref #</label>
                    <input type="text" name="invoice_number" class="form-control" placeholder="e.g. PUR-2026-009">
                </div>
                <div class="form-group">
                    <label class="form-label">Purchase Date <span class="required">*</span></label>
                    <input type="date" name="purchase_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>

            <!-- Calculation Box -->
            <div style="background-color: var(--bg-subtle); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px; margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 14px; font-weight: 600; color: var(--text-main);">Total Inward Cost:</span>
                    <span id="pur_total_display" style="font-family: var(--font-heading); font-size: 20px; font-weight: 800; color: var(--secondary);">₹0.00</span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 14px;">
                <i data-lucide="plus-circle"></i>
                <span>Add to Inventory Stock</span>
            </button>
        </form>
    </div>

    <!-- Purchases History Table (Col 7) -->
    <div class="card bento-col-7">
        <div class="card-header">
            <div>
                <h3 class="card-title">
                    <i data-lucide="truck"></i>
                    <span>Inward Procurement History</span>
                </h3>
                <p class="card-subtitle">Shipment logs & vendor bills</p>
            </div>
            <div class="search-input-group" style="width: 220px;">
                <i data-lucide="search"></i>
                <input type="text" id="tableSearchInput" placeholder="Filter purchases...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Supplier</th>
                        <th>Medicine</th>
                        <th>Qty Added</th>
                        <th>Unit Price</th>
                        <th>Total Cost</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($purchases_res && $purchases_res->num_rows > 0): ?>
                        <?php while ($p = $purchases_res->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <strong style="font-family: monospace; color: var(--primary);"><?= htmlspecialchars($p['invoice_number']) ?></strong>
                                </td>
                                <td>
                                    <?= htmlspecialchars($p['supplier_name']) ?>
                                    <div style="font-size: 11px; color: var(--text-light);"><?= htmlspecialchars($p['company_name']) ?></div>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($p['medicine_name']) ?></strong>
                                    <div style="font-size: 11px; color: var(--text-light);"><?= htmlspecialchars($p['batch_number']) ?></div>
                                </td>
                                <td>
                                    <span class="stock-pill stock-normal">+<?= $p['quantity'] ?> units</span>
                                </td>
                                <td><?= CURRENCY_SYMBOL ?><?= number_format($p['purchase_price'], 2) ?></td>
                                <td>
                                    <strong><?= CURRENCY_SYMBOL ?><?= number_format($p['total_amount'], 2) ?></strong>
                                </td>
                                <td><?= date('d M Y', strtotime($p['purchase_date'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--text-light); padding: 32px;">
                                No purchase orders recorded yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function onPurchaseMedicineSelect(selectEl) {
    const selectedOption = selectEl.options[selectEl.selectedIndex];
    const buyPrice = selectedOption.getAttribute('data-buyprice') || 0;
    const priceInput = document.getElementById('pur_price');
    if (priceInput && buyPrice > 0) {
        priceInput.value = parseFloat(buyPrice).toFixed(2);
    }
    calculatePurchaseTotal();
}

document.addEventListener('DOMContentLoaded', function() {
    const medSelect = document.getElementById('pur_medicine_id');
    if (medSelect && medSelect.value) {
        onPurchaseMedicineSelect(medSelect);
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
