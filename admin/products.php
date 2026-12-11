<?php
declare(strict_types=1);

require __DIR__ . '/_init.php';
require_once __DIR__ . '/../includes/admin_layout.php';

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY sort_order, name')->fetchAll();
$errorMessage = '';
$uploadedPath = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    if ($action === 'delete' && $id) {
        try {
            $delete = $pdo->prepare('DELETE FROM products WHERE id = ?');
            $delete->execute([$id]);
            flash('success', 'Product deleted.');
            redirect('products.php');
        } catch (PDOException $error) {
            error_log('Product delete failed: ' . $error->getMessage());
            $errorMessage = 'The product could not be deleted.';
        }
    } elseif ($action === 'save') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $slug = slugify(trim((string) ($_POST['slug'] ?? '')) ?: $name);
        $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);
        $brand = trim((string) ($_POST['brand'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $imagePath = trim((string) ($_POST['image_path'] ?? ''));
        $featured = isset($_POST['is_featured']) ? 1 : 0;
        $published = isset($_POST['is_published']) ? 1 : 0;
        $sortOrder = filter_var($_POST['sort_order'] ?? 0, FILTER_VALIDATE_INT);

        try {
            $uploadedPath = save_image_upload('image_file');
            if ($uploadedPath !== null) {
                $imagePath = $uploadedPath;
            }
            if ($name === '' || strlen($name) > 180 || !$categoryId || $description === '' || $sortOrder === false) {
                throw new RuntimeException('Name, category, description, and a valid order are required.');
            }

            if ($id) {
                $save = $pdo->prepare(
                    'UPDATE products SET category_id=?, name=?, slug=?, brand=?, description=?, image_path=?, is_featured=?, is_published=?, sort_order=? WHERE id=?'
                );
                $save->execute([$categoryId, $name, $slug, $brand, $description, $imagePath, $featured, $published, $sortOrder, $id]);
            } else {
                $save = $pdo->prepare(
                    'INSERT INTO products (category_id, name, slug, brand, description, image_path, is_featured, is_published, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $save->execute([$categoryId, $name, $slug, $brand, $description, $imagePath, $featured, $published, $sortOrder]);
            }
            flash('success', 'Product saved.');
            redirect('products.php');
        } catch (RuntimeException $error) {
            if ($uploadedPath !== null && is_file(dirname(__DIR__) . '/' . $uploadedPath)) {
                unlink(dirname(__DIR__) . '/' . $uploadedPath);
            }
            $errorMessage = $error->getMessage();
        } catch (PDOException $error) {
            error_log('Product save failed: ' . $error->getMessage());
            if ($uploadedPath !== null && is_file(dirname(__DIR__) . '/' . $uploadedPath)) {
                unlink(dirname(__DIR__) . '/' . $uploadedPath);
            }
            $errorMessage = 'The product could not be saved. Check that its slug is unique and the category is active.';
        }
    }
}

$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
$product = [
    'id' => '',
    'name' => '',
    'slug' => '',
    'category_id' => '',
    'brand' => '',
    'description' => '',
    'image_path' => '',
    'is_featured' => 0,
    'is_published' => 1,
    'sort_order' => 0,
];
if ($editId) {
    $edit = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $edit->execute([$editId]);
    $loadedProduct = $edit->fetch();
    if ($loadedProduct) {
        $product = $loadedProduct;
    }
}

$rows = $pdo->query(
    'SELECT p.id, p.name, p.brand, p.image_path, p.is_published, c.name AS category_name FROM products p JOIN categories c ON c.id=p.category_id ORDER BY c.sort_order, p.sort_order, p.name'
)->fetchAll();
admin_header('Products');
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h1 class="h2 mb-1">Products</h1><p class="text-secondary mb-0">Manage the product catalogue.</p></div>
  <a class="btn btn-brand" href="products.php">New product</a>
</div>
<?php if ($errorMessage !== ''): ?><div class="alert alert-danger"><?= e($errorMessage) ?></div><?php endif; ?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h2 class="h5 mb-3"><?= $product['id'] ? 'Edit product' : 'Add product' ?></h2>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="save">
          <input type="hidden" name="id" value="<?= e($product['id']) ?>">
          <div class="mb-3"><label class="form-label" for="name">Name</label><input class="form-control" id="name" name="name" maxlength="180" required value="<?= e($product['name']) ?>"></div>
          <div class="mb-3"><label class="form-label" for="slug">URL slug <span class="text-secondary">(optional)</span></label><input class="form-control" id="slug" name="slug" maxlength="200" value="<?= e($product['slug']) ?>"></div>
          <div class="mb-3"><label class="form-label" for="category_id">Category</label><select class="form-select" id="category_id" name="category_id" required><option value="">Choose category</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= (int) $product['category_id'] === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></div>
          <div class="mb-3"><label class="form-label" for="brand">Brand</label><input class="form-control" id="brand" name="brand" maxlength="120" value="<?= e($product['brand']) ?>"></div>
          <div class="mb-3"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="3" required><?= e($product['description']) ?></textarea></div>
          <div class="mb-3"><label class="form-label" for="image_path">Image path or URL</label><input class="form-control" id="image_path" name="image_path" value="<?= e($product['image_path']) ?>"></div>
          <div class="mb-3"><label class="form-label" for="image_file">Upload image (max 5 MB)</label><input class="form-control" id="image_file" name="image_file" type="file" accept="image/jpeg,image/png,image/webp,image/gif"></div>
          <div class="mb-3"><label class="form-label" for="sort_order">Display order</label><input class="form-control" id="sort_order" name="sort_order" type="number" value="<?= e($product['sort_order']) ?>"></div>
          <div class="form-check mb-2"><input class="form-check-input" id="is_featured" name="is_featured" type="checkbox" <?= $product['is_featured'] ? 'checked' : '' ?>><label class="form-check-label" for="is_featured">Feature on homepage</label></div>
          <div class="form-check mb-3"><input class="form-check-input" id="is_published" name="is_published" type="checkbox" <?= $product['is_published'] ? 'checked' : '' ?>><label class="form-check-label" for="is_published">Published</label></div>
          <button class="btn btn-brand" type="submit">Save product</button>
          <?php if ($product['id']): ?><a href="products.php" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card border-0 shadow-sm"><div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Product</th><th>Category</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td><div class="d-flex align-items-center gap-2"><?php if ($row['image_path'] !== ''): ?><img class="cms-table-image rounded" src="<?= e(cms_asset_url($row['image_path'])) ?>" alt=""><?php endif; ?><div><strong><?= e($row['name']) ?></strong><div class="small text-secondary"><?= e($row['brand']) ?></div></div></div></td>
            <td><?= e($row['category_name']) ?></td>
            <td><span class="badge text-bg-<?= $row['is_published'] ? 'success' : 'secondary' ?>"><?= $row['is_published'] ? 'Published' : 'Draft' ?></span></td>
            <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="products.php?edit=<?= (int) $row['id'] ?>">Edit</a>
              <form method="post" class="d-inline" onsubmit="return confirm('Delete this product?')">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="4" class="text-center text-secondary py-4">No products yet.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div></div>
  </div>
</div>
<?php admin_footer(); ?>
