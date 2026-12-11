<?php
declare(strict_types=1);

require __DIR__ . '/_init.php';
require_once __DIR__ . '/../includes/admin_layout.php';

$errorMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    if ($action === 'delete' && $id) {
        try {
            $delete = $pdo->prepare('DELETE FROM categories WHERE id=?');
            $delete->execute([$id]);
            flash('success', 'Category deleted.');
            redirect('categories.php');
        } catch (PDOException $error) {
            error_log('Category delete failed: ' . $error->getMessage());
            $errorMessage = 'This category cannot be deleted while products still use it.';
        }
    } elseif ($action === 'save') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $slug = slugify(trim((string) ($_POST['slug'] ?? '')) ?: $name);
        $description = trim((string) ($_POST['description'] ?? ''));
        $sortOrder = filter_var($_POST['sort_order'] ?? 0, FILTER_VALIDATE_INT);
        $active = isset($_POST['is_active']) ? 1 : 0;
        if ($name === '' || strlen($name) > 120 || strlen($slug) > 140 || $sortOrder === false) {
            $errorMessage = 'Enter a category name and a valid display order.';
        } else {
            try {
                if ($id) {
                    $save = $pdo->prepare('UPDATE categories SET name=?, slug=?, description=?, sort_order=?, is_active=? WHERE id=?');
                    $save->execute([$name, $slug, $description, $sortOrder, $active, $id]);
                } else {
                    $save = $pdo->prepare('INSERT INTO categories (name, slug, description, sort_order, is_active) VALUES (?, ?, ?, ?, ?)');
                    $save->execute([$name, $slug, $description, $sortOrder, $active]);
                }
                flash('success', 'Category saved.');
                redirect('categories.php');
            } catch (PDOException $error) {
                error_log('Category save failed: ' . $error->getMessage());
                $errorMessage = 'The category could not be saved. Check that its slug is unique.';
            }
        }
    }
}

$category = ['id' => '', 'name' => '', 'slug' => '', 'description' => '', 'sort_order' => 0, 'is_active' => 1];
$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
if ($editId) {
    $query = $pdo->prepare('SELECT * FROM categories WHERE id=?');
    $query->execute([$editId]);
    $category = $query->fetch() ?: $category;
}
$rows = $pdo->query(
    'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id=c.id) AS product_count FROM categories c ORDER BY c.sort_order, c.name'
)->fetchAll();

admin_header('Categories');
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h2 mb-1">Categories</h1><p class="text-secondary mb-0">Organize products shown in the catalogue.</p></div><a class="btn btn-brand" href="categories.php">New category</a></div>
<?php if ($errorMessage !== ''): ?><div class="alert alert-danger"><?= e($errorMessage) ?></div><?php endif; ?>
<div class="row g-4">
  <div class="col-lg-5"><div class="card border-0 shadow-sm"><div class="card-body">
    <h2 class="h5"><?= $category['id'] ? 'Edit category' : 'Add category' ?></h2>
    <form method="post">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e($category['id']) ?>">
      <div class="mb-3"><label class="form-label" for="name">Name</label><input id="name" name="name" class="form-control" maxlength="120" required value="<?= e($category['name']) ?>"></div>
      <div class="mb-3"><label class="form-label" for="slug">Slug <span class="text-secondary">(optional)</span></label><input id="slug" name="slug" class="form-control" value="<?= e($category['slug']) ?>"></div>
      <div class="mb-3"><label class="form-label" for="description">Description</label><textarea id="description" name="description" class="form-control" rows="3"><?= e($category['description']) ?></textarea></div>
      <div class="mb-3"><label class="form-label" for="sort_order">Display order</label><input id="sort_order" name="sort_order" type="number" class="form-control" value="<?= e($category['sort_order']) ?>"></div>
      <div class="form-check mb-3"><input id="is_active" name="is_active" type="checkbox" class="form-check-input" <?= $category['is_active'] ? 'checked' : '' ?>><label for="is_active" class="form-check-label">Active</label></div>
      <button class="btn btn-brand" type="submit">Save category</button>
      <?php if ($category['id']): ?><a href="categories.php" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
    </form>
  </div></div></div>
  <div class="col-lg-7"><div class="card border-0 shadow-sm"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0"><thead><tr><th>Category</th><th>Products</th><th>Status</th><th></th></tr></thead><tbody>
      <?php foreach ($rows as $row): ?><tr>
        <td><strong><?= e($row['name']) ?></strong><div class="small text-secondary"><?= e($row['slug']) ?></div></td>
        <td><?= (int) $row['product_count'] ?></td><td><span class="badge text-bg-<?= $row['is_active'] ? 'success' : 'secondary' ?>"><?= $row['is_active'] ? 'Active' : 'Hidden' ?></span></td>
        <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="categories.php?edit=<?= (int) $row['id'] ?>">Edit</a>
          <form method="post" class="d-inline" onsubmit="return confirm('Delete this category? Products must be moved first.')"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="btn btn-sm btn-outline-danger" type="submit">Delete</button></form>
        </td>
      </tr><?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="4" class="text-center text-secondary py-4">No categories yet.</td></tr><?php endif; ?>
    </tbody></table>
  </div></div></div>
</div>
<?php admin_footer(); ?>
