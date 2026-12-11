<?php
declare(strict_types=1);

require __DIR__ . '/_init.php';
require_once __DIR__ . '/../includes/admin_layout.php';

$errorMessage = '';
$uploadedPath = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if ($action === 'delete' && $id) {
        $delete = $pdo->prepare('DELETE FROM brands WHERE id=?');
        $delete->execute([$id]);
        flash('success', 'Brand deleted.');
        redirect('brands.php');
    }

    if ($action === 'save') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $slug = slugify(trim((string) ($_POST['slug'] ?? '')) ?: $name);
        $logoPath = trim((string) ($_POST['logo_path'] ?? ''));
        $sortOrder = filter_var($_POST['sort_order'] ?? 0, FILTER_VALIDATE_INT);
        $featured = isset($_POST['is_featured']) ? 1 : 0;
        try {
            $uploadedPath = save_image_upload('logo_file');
            if ($uploadedPath !== null) {
                $logoPath = $uploadedPath;
            }
            if ($name === '' || strlen($name) > 120 || strlen($slug) > 140 || $sortOrder === false) {
                throw new RuntimeException('Enter a brand name and a valid display order.');
            }
            if ($id) {
                $save = $pdo->prepare('UPDATE brands SET name=?, slug=?, logo_path=?, is_featured=?, sort_order=? WHERE id=?');
                $save->execute([$name, $slug, $logoPath, $featured, $sortOrder, $id]);
            } else {
                $save = $pdo->prepare('INSERT INTO brands (name, slug, logo_path, is_featured, sort_order) VALUES (?, ?, ?, ?, ?)');
                $save->execute([$name, $slug, $logoPath, $featured, $sortOrder]);
            }
            flash('success', 'Brand saved.');
            redirect('brands.php');
        } catch (RuntimeException $error) {
            if ($uploadedPath !== null && is_file(dirname(__DIR__) . '/' . $uploadedPath)) {
                unlink(dirname(__DIR__) . '/' . $uploadedPath);
            }
            $errorMessage = $error->getMessage();
        } catch (PDOException $error) {
            error_log('Brand save failed: ' . $error->getMessage());
            if ($uploadedPath !== null && is_file(dirname(__DIR__) . '/' . $uploadedPath)) {
                unlink(dirname(__DIR__) . '/' . $uploadedPath);
            }
            $errorMessage = 'The brand could not be saved. Check that its slug is unique.';
        }
    }
}

$brand = ['id' => '', 'name' => '', 'slug' => '', 'logo_path' => '', 'is_featured' => 1, 'sort_order' => 0];
$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
if ($editId) {
    $query = $pdo->prepare('SELECT * FROM brands WHERE id=?');
    $query->execute([$editId]);
    $brand = $query->fetch() ?: $brand;
}
$rows = $pdo->query('SELECT * FROM brands ORDER BY sort_order, name')->fetchAll();

admin_header('Featured brands');
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h2 mb-1">Featured brands</h1><p class="text-secondary mb-0">Manage the logos shown on the homepage.</p></div><a class="btn btn-brand" href="brands.php">New brand</a></div>
<?php if ($errorMessage !== ''): ?><div class="alert alert-danger"><?= e($errorMessage) ?></div><?php endif; ?>
<div class="row g-4">
  <div class="col-lg-5"><div class="card border-0 shadow-sm"><div class="card-body">
    <h2 class="h5"><?= $brand['id'] ? 'Edit brand' : 'Add brand' ?></h2>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e($brand['id']) ?>">
      <div class="mb-3"><label class="form-label" for="name">Brand name</label><input id="name" name="name" class="form-control" maxlength="120" required value="<?= e($brand['name']) ?>"></div>
      <div class="mb-3"><label class="form-label" for="slug">Slug <span class="text-secondary">(optional)</span></label><input id="slug" name="slug" class="form-control" value="<?= e($brand['slug']) ?>"></div>
      <div class="mb-3"><label class="form-label" for="logo_path">Logo path or URL</label><input id="logo_path" name="logo_path" class="form-control" value="<?= e($brand['logo_path']) ?>"></div>
      <div class="mb-3"><label class="form-label" for="logo_file">Upload logo (max 5 MB)</label><input id="logo_file" name="logo_file" type="file" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif"></div>
      <div class="mb-3"><label class="form-label" for="sort_order">Display order</label><input id="sort_order" name="sort_order" type="number" class="form-control" value="<?= e($brand['sort_order']) ?>"></div>
      <div class="form-check mb-3"><input id="is_featured" name="is_featured" type="checkbox" class="form-check-input" <?= $brand['is_featured'] ? 'checked' : '' ?>><label for="is_featured" class="form-check-label">Show on homepage</label></div>
      <button class="btn btn-brand" type="submit">Save brand</button>
      <?php if ($brand['id']): ?><a href="brands.php" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
    </form>
  </div></div></div>
  <div class="col-lg-7"><div class="card border-0 shadow-sm"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0"><thead><tr><th>Brand</th><th>Homepage</th><th></th></tr></thead><tbody>
      <?php foreach ($rows as $row): ?><tr>
        <td><div class="d-flex align-items-center gap-3"><?php if ($row['logo_path'] !== ''): ?><img class="cms-table-image rounded" src="<?= e(cms_asset_url($row['logo_path'])) ?>" alt=""><?php endif; ?><div><strong><?= e($row['name']) ?></strong><div class="small text-secondary"><?= e($row['slug']) ?></div></div></div></td>
        <td><?= $row['is_featured'] ? 'Featured' : 'Hidden' ?></td>
        <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="brands.php?edit=<?= (int) $row['id'] ?>">Edit</a>
          <form method="post" class="d-inline" onsubmit="return confirm('Delete this brand?')"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="btn btn-sm btn-outline-danger" type="submit">Delete</button></form>
        </td>
      </tr><?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="3" class="text-center text-secondary py-4">No brands yet.</td></tr><?php endif; ?>
    </tbody></table>
  </div></div></div>
</div>
<?php admin_footer(); ?>
