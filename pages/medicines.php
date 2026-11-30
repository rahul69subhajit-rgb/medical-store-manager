<?php
require_once __DIR__ . '/../php/auth.php';
requireAuth();
require_once __DIR__ . '/../php/db.php';

$pageTitle = 'Medicines';
$pageKey = 'medicines';
$token = csrfToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['medicine_name'] ?? '');
    $code = trim($_POST['medicine_code'] ?? '');
    $generic = trim($_POST['generic_name'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $supplierId = (int) ($_POST['supplier_id'] ?? 0);
    $batch = trim($_POST['batch_number'] ?? '');
    $purchase = (float) ($_POST['purchase_price'] ?? 0);
    $selling = (float) ($_POST['selling_price'] ?? 0);
    $stock = (int) ($_POST['stock_quantity'] ?? 0);
    $minimum = (int) ($_POST['minimum_stock'] ?? 0);
    $expiry = $_POST['expiry_date'] ?? null;
    $status = $_POST['status'] ?? 'Active';

    if ($name !== '' && $code !== '' && $categoryId > 0 && $supplierId > 0) {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE medicines SET medicine_code = ?, medicine_name = ?, generic_name = ?, category_id = ?, supplier_id = ?, batch_number = ?, purchase_price = ?, selling_price = ?, stock_quantity = ?, minimum_stock = ?, expiry_date = ?, status = ? WHERE id = ?');
            $stmt->execute([$code, $name, $generic, $categoryId, $supplierId, $batch, $purchase, $selling, $stock, $minimum, $expiry ?: null, $status, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO medicines (medicine_code, medicine_name, generic_name, category_id, supplier_id, batch_number, purchase_price, selling_price, stock_quantity, minimum_stock, expiry_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$code, $name, $generic, $categoryId, $supplierId, $batch, $purchase, $selling, $stock, $minimum, $expiry ?: null, $status]);
        }
    }

    header('Location: /MedicalStoreManagement/pages/medicines.php');
    exit();
}

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editItem = null;
if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM medicines WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}

$categories = $pdo->query('SELECT id, category_name FROM categories WHERE status = "Active" ORDER BY category_name')->fetchAll();
$suppliers = $pdo->query('SELECT id, supplier_name FROM suppliers WHERE status = "Active" ORDER BY supplier_name')->fetchAll();
$items = $pdo->query('SELECT m.*, c.category_name, s.supplier_name FROM medicines m JOIN categories c ON c.id = m.category_id JOIN suppliers s ON s.id = m.supplier_id ORDER BY m.id DESC')->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="content-card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:18px;">
    <h3><?php echo $editItem ? 'Edit Medicine' : 'Add Medicine'; ?></h3>
    <?php if ($editItem): ?><a href="/MedicalStoreManagement/pages/medicines.php" class="btn btn-secondary">Cancel</a><?php endif; ?>
  </div>

  <form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
    <?php if ($editItem): ?><input type="hidden" name="id" value="<?php echo (int) $editItem['id']; ?>"><?php endif; ?>
    <div class="form-row">
      <div class="form-group"><label for="medicine_code">Medicine Code</label><input id="medicine_code" name="medicine_code" class="form-control" value="<?php echo htmlspecialchars($editItem['medicine_code'] ?? ''); ?>" required></div>
      <div class="form-group"><label for="medicine_name">Medicine Name</label><input id="medicine_name" name="medicine_name" class="form-control" value="<?php echo htmlspecialchars($editItem['medicine_name'] ?? ''); ?>" required></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label for="generic_name">Generic Name</label><input id="generic_name" name="generic_name" class="form-control" value="<?php echo htmlspecialchars($editItem['generic_name'] ?? ''); ?>"></div>
      <div class="form-group"><label for="batch_number">Batch Number</label><input id="batch_number" name="batch_number" class="form-control" value="<?php echo htmlspecialchars($editItem['batch_number'] ?? ''); ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label for="category_id">Category</label><select id="category_id" name="category_id" class="form-select" required><option value="">Select category</option><?php foreach ($categories as $category): ?><option value="<?php echo (int) $category['id']; ?>" <?php echo (($editItem['category_id'] ?? 0) == $category['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($category['category_name']); ?></option><?php endforeach; ?></select></div>
      <div class="form-group"><label for="supplier_id">Supplier</label><select id="supplier_id" name="supplier_id" class="form-select" required><option value="">Select supplier</option><?php foreach ($suppliers as $supplier): ?><option value="<?php echo (int) $supplier['id']; ?>" <?php echo (($editItem['supplier_id'] ?? 0) == $supplier['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($supplier['supplier_name']); ?></option><?php endforeach; ?></select></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label for="purchase_price">Purchase Price</label><input id="purchase_price" type="number" step="0.01" name="purchase_price" class="form-control" value="<?php echo htmlspecialchars((string) ($editItem['purchase_price'] ?? 0)); ?>" required></div>
      <div class="form-group"><label for="selling_price">Selling Price</label><input id="selling_price" type="number" step="0.01" name="selling_price" class="form-control" value="<?php echo htmlspecialchars((string) ($editItem['selling_price'] ?? 0)); ?>" required></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label for="stock_quantity">Stock Quantity</label><input id="stock_quantity" type="number" name="stock_quantity" class="form-control" value="<?php echo htmlspecialchars((string) ($editItem['stock_quantity'] ?? 0)); ?>" required></div>
      <div class="form-group"><label for="minimum_stock">Minimum Stock</label><input id="minimum_stock" type="number" name="minimum_stock" class="form-control" value="<?php echo htmlspecialchars((string) ($editItem['minimum_stock'] ?? 0)); ?>" required></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label for="expiry_date">Expiry Date</label><input id="expiry_date" type="date" name="expiry_date" class="form-control" value="<?php echo htmlspecialchars($editItem['expiry_date'] ?? ''); ?>"></div>
      <div class="form-group"><label for="status">Status</label><select id="status" name="status" class="form-select"><option value="Active" <?php echo (($editItem['status'] ?? 'Active') === 'Active') ? 'selected' : ''; ?>>Active</option><option value="Inactive" <?php echo (($editItem['status'] ?? 'Active') === 'Inactive') ? 'selected' : ''; ?>>Inactive</option></select></div>
    </div>
    <button class="btn btn-primary" type="submit"><?php echo $editItem ? 'Update Medicine' : 'Save Medicine'; ?></button>
  </form>
</div>

<div class="content-card" style="margin-top:20px;">
  <h3>Medicine List</h3>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Code</th><th>Name</th><th>Category</th><th>Supplier</th><th>Stock</th><th>Price</th><th>Expiry</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?php echo htmlspecialchars($item['medicine_code']); ?></td>
            <td><?php echo htmlspecialchars($item['medicine_name']); ?></td>
            <td><?php echo htmlspecialchars($item['category_name']); ?></td>
            <td><?php echo htmlspecialchars($item['supplier_name']); ?></td>
            <td><?php echo (int) $item['stock_quantity']; ?></td>
            <td>₹<?php echo number_format((float) $item['selling_price'], 2); ?></td>
            <td><?php echo $item['expiry_date'] ? htmlspecialchars(date('d M Y', strtotime($item['expiry_date']))) : 'N/A'; ?></td>
            <td class="table-actions"><a class="btn btn-secondary" href="/MedicalStoreManagement/pages/medicines.php?edit=<?php echo (int) $item['id']; ?>">Edit</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
