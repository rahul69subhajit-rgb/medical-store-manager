<?php
require_once __DIR__ . '/../php/auth.php';
requireAuth();
require_once __DIR__ . '/../php/db.php';

$pageTitle = 'Purchases';
$pageKey = 'purchases';
$token = csrfToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $supplierId = (int) ($_POST['supplier_id'] ?? 0);
    $purchaseDate = $_POST['purchase_date'] ?? date('Y-m-d');
    $invoice = trim($_POST['invoice_number'] ?? '');
    $tax = (float) ($_POST['tax'] ?? 0);
    $discount = (float) ($_POST['discount'] ?? 0);
    $payment = $_POST['payment_method'] ?? 'Cash';
    $notes = trim($_POST['notes'] ?? '');
    $medicineId = (int) ($_POST['medicine_id'] ?? 0);
    $quantity = (int) ($_POST['quantity'] ?? 0);
    $purchasePrice = (float) ($_POST['purchase_price'] ?? 0);
    $sellingPrice = (float) ($_POST['selling_price'] ?? 0);
    $expiry = $_POST['expiry_date'] ?? null;

    if ($supplierId > 0 && $invoice !== '' && $medicineId > 0 && $quantity > 0) {
        $subtotal = $quantity * $purchasePrice;
        $grand = ($subtotal + $tax) - $discount;
        $stmt = $pdo->prepare('INSERT INTO purchases (invoice_number, supplier_id, purchase_date, subtotal, tax, discount, grand_total, payment_method, notes, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$invoice, $supplierId, $purchaseDate, $subtotal, $tax, $discount, $grand, $payment, $notes, $_SESSION['user_id']]);
        $purchaseId = (int) $pdo->lastInsertId();
        $pdo->prepare('INSERT INTO purchase_items (purchase_id, medicine_id, quantity, purchase_price, selling_price, expiry_date, subtotal) VALUES (?, ?, ?, ?, ?, ?, ?)')->execute([$purchaseId, $medicineId, $quantity, $purchasePrice, $sellingPrice, $expiry ?: null, $subtotal]);
        $pdo->prepare('UPDATE medicines SET stock_quantity = stock_quantity + ?, purchase_price = ?, selling_price = ?, expiry_date = IFNULL(expiry_date, ?) WHERE id = ?')->execute([$quantity, $purchasePrice, $sellingPrice, $expiry ?: null, $medicineId]);
    }

    header('Location: /MedicalStoreManagement/pages/purchases.php');
    exit();
}

$medicines = $pdo->query('SELECT id, medicine_name, purchase_price, selling_price FROM medicines WHERE status = "Active" ORDER BY medicine_name')->fetchAll();
$suppliers = $pdo->query('SELECT id, supplier_name FROM suppliers WHERE status = "Active" ORDER BY supplier_name')->fetchAll();
$items = $pdo->query('SELECT p.*, s.supplier_name FROM purchases p JOIN suppliers s ON s.id = p.supplier_id ORDER BY p.id DESC')->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="content-card">
  <h3>Add Purchase</h3>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
    <div class="form-row">
      <div class="form-group"><label>Invoice Number</label><input name="invoice_number" class="form-control" required></div>
      <div class="form-group"><label>Purchase Date</label><input type="date" name="purchase_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Supplier</label><select name="supplier_id" class="form-select" required><option value="">Select supplier</option><?php foreach ($suppliers as $supplier): ?><option value="<?php echo (int) $supplier['id']; ?>"><?php echo htmlspecialchars($supplier['supplier_name']); ?></option><?php endforeach; ?></select></div>
      <div class="form-group"><label>Payment Method</label><select name="payment_method" class="form-select"><option value="Cash">Cash</option><option value="UPI">UPI</option><option value="Card">Card</option><option value="Bank Transfer">Bank Transfer</option></select></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Medicine</label><select name="medicine_id" class="form-select" required><option value="">Select medicine</option><?php foreach ($medicines as $medicine): ?><option value="<?php echo (int) $medicine['id']; ?>"><?php echo htmlspecialchars($medicine['medicine_name']); ?> (₹<?php echo number_format((float) $medicine['purchase_price'], 2); ?>)</option><?php endforeach; ?></select></div>
      <div class="form-group"><label>Quantity</label><input type="number" min="1" name="quantity" class="form-control" value="1" required></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Purchase Price</label><input type="number" step="0.01" name="purchase_price" class="form-control" value="0" required></div>
      <div class="form-group"><label>Selling Price</label><input type="number" step="0.01" name="selling_price" class="form-control" value="0" required></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Tax</label><input type="number" step="0.01" name="tax" class="form-control" value="0"></div>
      <div class="form-group"><label>Discount</label><input type="number" step="0.01" name="discount" class="form-control" value="0"></div>
    </div>
    <div class="form-group"><label>Expiry Date</label><input type="date" name="expiry_date" class="form-control"></div>
    <div class="form-group"><label>Notes</label><textarea name="notes" class="form-control"></textarea></div>
    <button class="btn btn-primary" type="submit">Save Purchase</button>
  </form>
</div>

<div class="content-card" style="margin-top:20px;">
  <h3>Purchase History</h3>
  <div class="table-wrap"><table><thead><tr><th>Invoice</th><th>Supplier</th><th>Date</th><th>Grand Total</th><th>Payment</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?>
      <tr><td><?php echo htmlspecialchars($item['invoice_number']); ?></td><td><?php echo htmlspecialchars($item['supplier_name']); ?></td><td><?php echo htmlspecialchars(date('d M Y', strtotime($item['purchase_date']))); ?></td><td>₹<?php echo number_format((float) $item['grand_total'], 2); ?></td><td><?php echo htmlspecialchars($item['payment_method']); ?></td></tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
