<?php
require_once __DIR__ . '/../php/auth.php';
requireAuth();
require_once __DIR__ . '/../php/db.php';

$pageTitle = 'Categories';
$pageKey = 'categories';
$token = csrfToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['category_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? 'Active';

    if ($name !== '') {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE categories SET category_name = ?, description = ?, status = ? WHERE id = ?');
            $stmt->execute([$name, $description, $status, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO categories (category_name, description, status) VALUES (?, ?, ?)');
            $stmt->execute([$name, $description, $status]);
        }
    }

    header('Location: /MedicalStoreManagement/pages/categories.php');
    exit();
}

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editItem = null;
if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}

$items = $pdo->query('SELECT * FROM categories ORDER BY id DESC')->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<div class="content-card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:18px;">
    <h3><?php echo $editItem ? 'Edit Category' : 'Add Category'; ?></h3>
    <?php if ($editItem): ?>
      <a href="/MedicalStoreManagement/pages/categories.php" class="btn btn-secondary">Cancel</a>
    <?php endif; ?>
  </div>

  <form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
    <?php if ($editItem): ?>
      <input type="hidden" name="id" value="<?php echo (int) $editItem['id']; ?>">
    <?php endif; ?>
    <div class="form-row">
      <div class="form-group">
        <label for="category_name">Category Name</label>
        <input id="category_name" name="category_name" class="form-control" value="<?php echo htmlspecialchars($editItem['category_name'] ?? ''); ?>" required>
      </div>
      <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status" class="form-select">
          <option value="Active" <?php echo (($editItem['status'] ?? 'Active') === 'Active') ? 'selected' : ''; ?>>Active</option>
          <option value="Inactive" <?php echo (($editItem['status'] ?? 'Active') === 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label for="description">Description</label>
      <textarea id="description" name="description" class="form-control"><?php echo htmlspecialchars($editItem['description'] ?? ''); ?></textarea>
    </div>
    <button class="btn btn-primary" type="submit"><?php echo $editItem ? 'Update Category' : 'Save Category'; ?></button>
  </form>
</div>

<div class="content-card" style="margin-top:20px;">
  <h3>Category List</h3>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>ID</th><th>Name</th><th>Status</th><th>Description</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?php echo (int) $item['id']; ?></td>
            <td><?php echo htmlspecialchars($item['category_name']); ?></td>
            <td><span class="badge <?php echo $item['status'] === 'Active' ? 'success' : 'warning'; ?>"><?php echo htmlspecialchars($item['status']); ?></span></td>
            <td><?php echo htmlspecialchars($item['description'] ?? ''); ?></td>
            <td class="table-actions"><a class="btn btn-secondary" href="/MedicalStoreManagement/pages/categories.php?edit=<?php echo (int) $item['id']; ?>">Edit</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
