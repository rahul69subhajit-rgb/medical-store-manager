<?php
require_once __DIR__ . '/../php/auth.php';
requireAuth();
require_once __DIR__ . '/../php/db.php';

$pageTitle = 'Sales';
$pageKey = 'sales';
$token = csrfToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $customerId = (int) ($_POST['customer_id'] ?? 0);
    $saleDate = $_POST['sale_date'] ?? date('Y-m-d');
    $invoice = trim($_POST['invoice_number'] ?? '');
    $tax = (float) ($_POST['tax'] ?? 0);
    $discount = (float) ($_POST['discount'] ?? 0);
    $payment = $_POST['payment_method'] ?? 'Cash';
    $status = $_POST['payment_status'] ?? 'Paid';
    $medicineId = (int) ($_POST['medicine_id'] ?? 0);
    $quantity = (int) ($_POST['quantity'] ?? 0);
    $price = (float) ($_POST['selling_price'] ?? 0);

    if ($customerId > 0 && $invoice !== '' && $medicineId > 0 && $quantity > 0) {
        $medicine = $pdo->prepare('SELECT id, stock_quantity, purchase_price, selling_price FROM medicines WHERE id = ? AND status = "Active" LIMIT 1');
        $medicine->execute([$medicineId]);
        $medicine = $medicine->fetch();
        if ($medicine && (int) $medicine['stock_quantity'] >= $quantity) {
            $subtotal = $quantity * $price;
            $grand = ($subtotal + $tax) - $discount;
            $stmt = $pdo->prepare('INSERT INTO sales (invoice_number, customer_id, sale_date, subtotal, tax, discount, grand_total, payment_method, payment_status, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$invoice, $customerId, $saleDate, $subtotal, $tax, $discount, $grand, $payment, $status, $_SESSION['user_id']]);
            $saleId = (int) $pdo->lastInsertId();
            $pdo->prepare('INSERT INTO sale_items (sale_id, medicine_id, quantity, selling_price, purchase_price, subtotal) VALUES (?, ?, ?, ?, ?, ?)')->execute([$saleId, $medicineId, $quantity, $price, $medicine['purchase_price'], $subtotal]);
            $pdo->prepare('UPDATE medicines SET stock_quantity = stock_quantity - ? WHERE id = ?')->execute([$quantity, $medicineId]);
        }
    }

    header('Location: /MedicalStoreManagement/pages/sales.php');
    exit();
}

$customers = $pdo->query('SELECT id, customer_name FROM customers WHERE status = "Active" ORDER BY customer_name')->fetchAll();
$medicines = $pdo->query('SELECT id, medicine_name, selling_price, stock_quantity FROM medicines WHERE status = "Active" ORDER BY medicine_name')->fetchAll();
$items = $pdo->query('SELECT s.*, c.customer_name FROM sales s JOIN customers c ON c.id = s.customer_id ORDER BY s.id DESC')->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="content-card">
  <h3>Add Sale</h3>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
    <div class="form-row">
      <div class="form-group"><label>Invoice Number</label><input name="invoice_number" class="form-control" required></div>
      <div class="form-group"><label>Sale Date</label><input type="date" name="sale_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Customer</label><select name="customer_id" class="form-select" required><option value="">Select customer</option><?php foreach ($customers as $customer): ?><option value="<?php echo (int) $customer['id']; ?>"><?php echo htmlspecialchars($customer['customer_name']); ?></option><?php endforeach; ?></select></div>
      <div class="form-group"><label>Payment Status</label><select name="payment_status" class="form-select"><option value="Paid">Paid</option><option value="Pending">Pending</option><option value="Partial">Partial</option></select></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Medicine</label><select name="medicine_id" class="form-select" required><option value="">Select medicine</option><?php foreach ($medicines as $medicine): ?><option value="<?php echo (int) $medicine['id']; ?>"><?php echo htmlspecialchars($medicine['medicine_name']); ?> (Stock: <?php echo (int) $medicine['stock_quantity']; ?>)</option><?php endforeach; ?></select></div>
      <div class="form-group"><label>Quantity</label><input type="number" min="1" name="quantity" class="form-control" value="1" required></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Selling Price</label><input type="number" step="0.01" name="selling_price" class="form-control" value="0" required></div>
      <div class="form-group"><label>Payment Method</label><select name="payment_method" class="form-select"><option value="Cash">Cash</option><option value="UPI">UPI</option><option value="Card">Card</option><option value="Bank Transfer">Bank Transfer</option></select></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Tax</label><input type="number" step="0.01" name="tax" class="form-control" value="0"></div>
      <div class="form-group"><label>Discount</label><input type="number" step="0.01" name="discount" class="form-control" value="0"></div>
    </div>
    <button class="btn btn-primary" type="submit">Save Sale</button>
  </form>
</div>

<div class="content-card" style="margin-top:20px;">
  <h3>Sales History</h3>
  <div class="table-wrap"><table><thead><tr><th>Invoice</th><th>Customer</th><th>Date</th><th>Grand Total</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?>
      <tr><td><?php echo htmlspecialchars($item['invoice_number']); ?></td><td><?php echo htmlspecialchars($item['customer_name']); ?></td><td><?php echo htmlspecialchars(date('d M Y', strtotime($item['sale_date']))); ?></td><td>₹<?php echo number_format((float) $item['grand_total'], 2); ?></td><td><span class="badge <?php echo $item['payment_status'] === 'Paid' ? 'success' : ($item['payment_status'] === 'Pending' ? 'warning' : 'danger'); ?>"><?php echo htmlspecialchars($item['payment_status']); ?></span></td></tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
