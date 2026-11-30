<?php
/**
 * Point of Sale (POS) & Sales Management
 * Medical Store Management System
 */

$page_title = 'Point of Sale (POS)';
require_once __DIR__ . '/includes/header.php';
require_login();
require_once __DIR__ . '/includes/sidebar.php';
require_once __DIR__ . '/includes/topbar.php';

$db = getDB();

// Fetch available medicines with stock > 0
$meds_res = $db->query("
    SELECT id, medicine_name, batch_number, category, selling_price, quantity 
    FROM medicines 
    WHERE quantity > 0 AND expiry_date >= CURDATE() 
    ORDER BY medicine_name ASC
");
$medicines_list = [];
while ($m = $meds_res->fetch_assoc()) {
    $medicines_list[] = $m;
}

// Fetch customers
$custs_res = $db->query("SELECT id, customer_name, phone FROM customers ORDER BY customer_name ASC");
$customers_list = [];
while ($c = $custs_res->fetch_assoc()) {
    $customers_list[] = $c;
}

// Fetch Recent Sales
$sales_res = $db->query("
    SELECT s.*, COALESCE(c.customer_name, 'Counter Walk-in') AS customer_name,
           (SELECT COUNT(*) FROM sale_items WHERE sale_id = s.id) AS item_count
    FROM sales s
    LEFT JOIN customers c ON s.customer_id = c.id
    ORDER BY s.id DESC
");
?>

<!-- Page Title & Actions -->
<div class="page-actions-bar">
    <div class="page-title-group">
        <h2>Point of Sale (POS) Checkout</h2>
        <p>Instant patient billing, inventory deduction, and printable receipt generation</p>
    </div>
</div>

<div class="bento-main-grid">
    <!-- POS Terminal Card (Col 5) -->
    <div class="card bento-col-5" style="border-top: 3px solid var(--primary);">
        <div class="card-header">
            <div>
                <h3 class="card-title">
                    <i data-lucide="shopping-cart"></i>
                    <span>New Sale Invoice</span>
                </h3>
                <p class="card-subtitle">Select item and calculate bill</p>
            </div>
        </div>

        <form action="<?= BASE_URL ?>php/sale_add.php" method="POST" id="posForm" onsubmit="return validateForm(this);">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="final_amount" id="pos_final_amount" value="0.00">

            <!-- Customer Selection -->
            <div class="form-group">
                <label class="form-label">Customer / Patient</label>
                <select name="customer_id" class="form-select">
                    <option value="">-- Walk-in Counter Patient --</option>
                    <?php foreach ($customers_list as $cust): ?>
                        <option value="<?= $cust['id'] ?>"><?= htmlspecialchars($cust['customer_name']) ?> (<?= htmlspecialchars($cust['phone']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Medicine Selection -->
            <div class="form-group">
                <label class="form-label">Select Medicine <span class="required">*</span></label>
                <select name="medicine_id" id="pos_medicine_id" class="form-select" required onchange="onMedicineSelect(this);">
                    <option value="">-- Choose Medicine from Stock --</option>
                    <?php foreach ($medicines_list as $med): ?>
                        <option value="<?= $med['id'] ?>" 
                                data-price="<?= $med['selling_price'] ?>" 
                                data-stock="<?= $med['quantity'] ?>"
                                data-batch="<?= htmlspecialchars($med['batch_number']) ?>">
                            <?= htmlspecialchars($med['medicine_name']) ?> [<?= $med['quantity'] ?> in stock] - <?= CURRENCY_SYMBOL ?><?= number_format($med['selling_price'], 2) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Unit Price (<?= CURRENCY_SYMBOL ?>)</label>
                    <input type="number" step="0.01" name="selling_price" id="pos_price" class="form-control" placeholder="0.00" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">Quantity <span class="required">*</span></label>
                    <input type="number" name="quantity" id="pos_quantity" class="form-control" value="1" min="1" required oninput="calculatePOSLineTotal();">
                    <span class="form-help" id="stockNotice">Available: 0 units</span>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Discount (<?= CURRENCY_SYMBOL ?>)</label>
                    <input type="number" step="0.01" name="discount" id="pos_discount" class="form-control" value="0.00" min="0" oninput="calculatePOSLineTotal();">
                </div>
                <div class="form-group">
                    <label class="form-label">GST / Tax (%)</label>
                    <input type="number" step="0.1" name="tax_percent" id="pos_tax" class="form-control" value="<?= TAX_PERCENTAGE ?>" min="0" oninput="calculatePOSLineTotal();">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select">
                        <option value="Cash">Cash</option>
                        <option value="UPI">UPI / Digital</option>
                        <option value="Card">Debit / Credit Card</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Sale Date</label>
                    <input type="date" name="sale_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>

            <!-- Total Calculation Summary Box -->
            <div style="background-color: var(--bg-subtle); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px; margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; font-size: 13px; color: var(--text-muted); margin-bottom: 6px;">
                    <span>Subtotal:</span>
                    <strong id="pos_subtotal_display" style="color: var(--text-main);">₹0.00</strong>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-color); padding-top: 10px; margin-top: 10px;">
                    <span style="font-size: 15px; font-weight: 700; color: var(--text-main);">Grand Total:</span>
                    <span id="pos_grandtotal_display" style="font-family: var(--font-heading); font-size: 22px; font-weight: 800; color: var(--primary);">₹0.00</span>
                </div>
            </div>

            <button type="submit" class="btn btn-success" style="width: 100%; padding: 12px; font-size: 14px;">
                <i data-lucide="check-circle-2"></i>
                <span>Complete Sale & Generate Bill</span>
            </button>
        </form>
    </div>

    <!-- Sales History Table (Col 7) -->
    <div class="card bento-col-7">
        <div class="card-header">
            <div>
                <h3 class="card-title">
                    <i data-lucide="receipt"></i>
                    <span>Sales Invoices History</span>
                </h3>
                <p class="card-subtitle">All completed transactions</p>
            </div>
            <div class="search-input-group" style="width: 220px;">
                <i data-lucide="search"></i>
                <input type="text" id="tableSearchInput" placeholder="Filter invoices...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($sales_res && $sales_res->num_rows > 0): ?>
                        <?php while ($s = $sales_res->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <strong style="font-family: monospace; color: var(--primary);"><?= htmlspecialchars($s['invoice_number']) ?></strong>
                                </td>
                                <td><?= htmlspecialchars($s['customer_name']) ?></td>
                                <td><?= date('d M Y', strtotime($s['sale_date'])) ?></td>
                                <td>
                                    <span class="badge badge-secondary"><?= htmlspecialchars($s['payment_method']) ?></span>
                                </td>
                                <td>
                                    <strong><?= CURRENCY_SYMBOL ?><?= number_format($s['final_amount'], 2) ?></strong>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>billing.php?invoice=<?= urlencode($s['invoice_number']) ?>" class="btn-action btn-action-view" title="Print Invoice / Receipt">
                                        <i data-lucide="printer"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-light); padding: 32px;">
                                No sales recorded yet. Use the checkout form to start selling.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function onMedicineSelect(selectEl) {
    const selectedOption = selectEl.options[selectEl.selectedIndex];
    const price = selectedOption.getAttribute('data-price') || 0;
    const stock = selectedOption.getAttribute('data-stock') || 0;

    const priceInput = document.getElementById('pos_price');
    const qtyInput = document.getElementById('pos_quantity');
    const stockNotice = document.getElementById('stockNotice');

    if (priceInput) priceInput.value = parseFloat(price).toFixed(2);
    if (qtyInput) {
        qtyInput.max = stock;
        if (parseInt(qtyInput.value) > parseInt(stock)) {
            qtyInput.value = stock;
        }
    }
    if (stockNotice) {
        stockNotice.innerText = 'Available in stock: ' + stock + ' units';
        stockNotice.style.color = stock > 0 ? 'var(--text-muted)' : 'var(--danger)';
    }

    calculatePOSLineTotal();
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
