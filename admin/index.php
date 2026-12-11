<?php
declare(strict_types=1);

require __DIR__ . '/_init.php';
require_once __DIR__ . '/../includes/admin_layout.php';

$counts = [];
foreach (['products', 'categories', 'brands'] as $table) {
    $counts[$table] = (int) $pdo->query('SELECT COUNT(*) FROM ' . $table)->fetchColumn();
}

admin_header('Dashboard');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h1 class="h2 mb-1">Content dashboard</h1>
    <p class="text-secondary mb-0">Signed in as <?= e($_SESSION['admin_username'] ?? '') ?>.</p>
  </div>
</div>
<div class="row g-3">
  <?php foreach (['products' => 'Products', 'categories' => 'Categories', 'brands' => 'Featured brands'] as $key => $label): ?>
    <div class="col-sm-6 col-lg-4">
      <div class="card h-100 border-0 shadow-sm">
        <div class="card-body">
          <p class="text-secondary mb-1"><?= e($label) ?></p>
          <p class="display-6 fw-bold mb-3"><?= $counts[$key] ?></p>
          <a class="btn btn-outline-primary btn-sm" href="<?= e($key) ?>.php">Manage <?= e(strtolower($label)) ?></a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<div class="card border-0 shadow-sm mt-4">
  <div class="card-body">
    <h2 class="h5">Site content</h2>
    <p class="text-secondary">Update the homepage hero and company contact information.</p>
    <a class="btn btn-brand btn-sm" href="settings.php">Edit site content</a>
  </div>
</div>
<?php admin_footer(); ?>
