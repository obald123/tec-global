<?php
declare(strict_types=1);

require __DIR__ . '/_init.php';
require_once __DIR__ . '/../includes/admin_layout.php';

$productSummary = $pdo->query(
    'SELECT COUNT(*) AS total_products,
            COALESCE(SUM(CASE WHEN is_published=1 THEN 1 ELSE 0 END), 0) AS published_products,
            COALESCE(SUM(CASE WHEN is_published=0 THEN 1 ELSE 0 END), 0) AS draft_products,
            COALESCE(SUM(CASE WHEN is_featured=1 THEN 1 ELSE 0 END), 0) AS featured_products
     FROM products'
)->fetch() ?: [];
$categorySummary = $pdo->query(
    'SELECT COUNT(*) AS total_categories,
            COALESCE(SUM(CASE WHEN is_active=1 THEN 1 ELSE 0 END), 0) AS active_categories
     FROM categories'
)->fetch() ?: [];
$brandSummary = $pdo->query(
    'SELECT COUNT(*) AS total_brands,
            COALESCE(SUM(CASE WHEN is_featured=1 THEN 1 ELSE 0 END), 0) AS featured_brands
     FROM brands'
)->fetch() ?: [];

$totalProducts = (int) ($productSummary['total_products'] ?? 0);
$publishedProducts = (int) ($productSummary['published_products'] ?? 0);
$draftProducts = (int) ($productSummary['draft_products'] ?? 0);
$featuredProducts = (int) ($productSummary['featured_products'] ?? 0);
$totalCategories = (int) ($categorySummary['total_categories'] ?? 0);
$activeCategories = (int) ($categorySummary['active_categories'] ?? 0);
$totalBrands = (int) ($brandSummary['total_brands'] ?? 0);
$featuredBrands = (int) ($brandSummary['featured_brands'] ?? 0);
$publishedPercent = $totalProducts > 0 ? (int) round($publishedProducts / $totalProducts * 100) : 0;

$categoryStats = $pdo->query(
    'SELECT c.id, c.name, COUNT(p.id) AS product_count
     FROM categories c
     LEFT JOIN products p ON p.category_id=c.id
     GROUP BY c.id, c.name, c.sort_order
     ORDER BY product_count DESC, c.sort_order, c.name
     LIMIT 6'
)->fetchAll();
$maxCategoryProducts = 0;
foreach ($categoryStats as $category) {
    $maxCategoryProducts = max($maxCategoryProducts, (int) $category['product_count']);
}

$recentProducts = $pdo->query(
    'SELECT p.id, p.name, p.is_published, p.updated_at, c.name AS category_name
     FROM products p
     JOIN categories c ON c.id=p.category_id
     ORDER BY p.updated_at DESC, p.id DESC
     LIMIT 5'
)->fetchAll();
foreach ($recentProducts as &$recentProduct) {
    $updatedAt = strtotime((string) $recentProduct['updated_at']);
    $recentProduct['updated_label'] = $updatedAt === false ? '' : date('M j, Y', $updatedAt);
}
unset($recentProduct);

$stats = [
    [
        'label' => 'Total products',
        'value' => $totalProducts,
        'detail' => $publishedProducts . ' published · ' . $draftProducts . ' drafts',
        'href' => 'products.php',
        'action' => 'Manage products',
        'icon' => 'products',
    ],
    [
        'label' => 'Featured products',
        'value' => $featuredProducts,
        'detail' => 'Promoted on the homepage',
        'href' => 'products.php',
        'action' => 'Review featured',
        'icon' => 'featured',
    ],
    [
        'label' => 'Active categories',
        'value' => $activeCategories,
        'detail' => $totalCategories . ' total categories',
        'href' => 'categories.php',
        'action' => 'Manage categories',
        'icon' => 'categories',
    ],
    [
        'label' => 'Featured brands',
        'value' => $featuredBrands,
        'detail' => $totalBrands . ' total brands',
        'href' => 'brands.php',
        'action' => 'Manage brands',
        'icon' => 'brands',
    ],
];

admin_header('Dashboard');
?>
<section class="admin-dashboard-header">
  <div>
    <p class="admin-eyebrow mb-2">Workspace overview</p>
    <h1 class="admin-page-title mb-2">Dashboard</h1>
    <p class="text-secondary mb-0">Welcome back, <?= e($_SESSION['admin_username'] ?? '') ?>. Here’s the latest catalogue overview.</p>
  </div>
  <div class="admin-dashboard-actions">
    <span class="admin-date"><?= e(date('D, M j, Y')) ?></span>
    <a class="btn btn-brand" href="../index.php" target="_blank" rel="noopener noreferrer">View live site <span aria-hidden="true">&nearr;</span></a>
  </div>
</section>

<section class="row g-3 mb-4" aria-label="Catalogue summary">
  <?php foreach ($stats as $stat): ?>
    <div class="col-sm-6 col-xl-3">
      <article class="admin-stat-card h-100">
        <div class="admin-stat-card-top">
          <span class="admin-stat-icon" aria-hidden="true">
            <?php if ($stat['icon'] === 'products'): ?>
              <svg viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"></path><path d="m4.5 7.7 7.5 4.2 7.5-4.2M12 12v9"></path></svg>
            <?php elseif ($stat['icon'] === 'featured'): ?>
              <svg viewBox="0 0 24 24"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z"></path></svg>
            <?php elseif ($stat['icon'] === 'categories'): ?>
              <svg viewBox="0 0 24 24"><rect x="4" y="4" width="6" height="6" rx="1"></rect><rect x="14" y="4" width="6" height="6" rx="1"></rect><rect x="4" y="14" width="6" height="6" rx="1"></rect><rect x="14" y="14" width="6" height="6" rx="1"></rect></svg>
            <?php else: ?>
              <svg viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"></circle><circle cx="17" cy="9" r="2.5"></circle><path d="M2.8 20a5.2 5.2 0 0 1 10.4 0m1.1-4.5a4.5 4.5 0 0 1 6.9 3.8"></path></svg>
            <?php endif; ?>
          </span>
          <span class="admin-stat-kicker">Catalogue</span>
        </div>
        <p class="admin-stat-label"><?= e($stat['label']) ?></p>
        <p class="admin-stat-value"><?= (int) $stat['value'] ?></p>
        <div class="admin-stat-card-bottom">
          <span><?= e($stat['detail']) ?></span>
          <a href="<?= e($stat['href']) ?>"><?= e($stat['action']) ?> <span aria-hidden="true">&rarr;</span></a>
        </div>
      </article>
    </div>
  <?php endforeach; ?>
</section>

<div class="row g-4">
  <div class="col-lg-7">
    <section class="admin-panel h-100" aria-labelledby="category-chart-title">
      <div class="admin-panel-heading">
        <div>
          <p class="admin-eyebrow mb-1">Inventory breakdown</p>
          <h2 id="category-chart-title" class="h5 mb-0">Products by category</h2>
        </div>
        <a class="admin-panel-link" href="categories.php">All categories <span aria-hidden="true">&rarr;</span></a>
      </div>
      <?php if ($categoryStats): ?>
        <div class="admin-category-chart">
          <?php foreach ($categoryStats as $category): ?>
            <?php
            $productCount = (int) $category['product_count'];
            $barWidth = $maxCategoryProducts > 0 ? (int) round($productCount / $maxCategoryProducts * 100) : 0;
            ?>
            <div class="admin-category-row">
              <div class="admin-category-label">
                <span><?= e($category['name']) ?></span>
                <strong><?= $productCount ?></strong>
              </div>
              <div class="admin-chart-track" role="progressbar" aria-label="<?= e($category['name']) ?> products" aria-valuenow="<?= $productCount ?>" aria-valuemin="0" aria-valuemax="<?= max(1, $maxCategoryProducts) ?>">
                <span style="width: <?= $barWidth ?>%"></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="admin-empty-state mb-0">Add a category to see your catalogue breakdown.</p>
      <?php endif; ?>
    </section>
  </div>
  <div class="col-lg-5">
    <section class="admin-panel h-100" aria-labelledby="publication-chart-title">
      <div class="admin-panel-heading">
        <div>
          <p class="admin-eyebrow mb-1">Visibility</p>
          <h2 id="publication-chart-title" class="h5 mb-0">Publication status</h2>
        </div>
        <a class="admin-panel-link" href="products.php">Manage <span aria-hidden="true">&rarr;</span></a>
      </div>
      <div class="admin-publication-summary">
        <div class="admin-donut" role="img" aria-label="<?= $publishedPercent ?> percent of products are published">
          <svg viewBox="0 0 120 120" aria-hidden="true">
            <circle class="admin-donut-track" cx="60" cy="60" r="46" pathLength="100"></circle>
            <circle class="admin-donut-value" cx="60" cy="60" r="46" pathLength="100" stroke-dasharray="<?= $publishedPercent ?> 100"></circle>
          </svg>
          <span><?= $publishedPercent ?><small>%</small></span>
        </div>
        <div class="admin-publication-legend">
          <div class="admin-legend-item">
            <span class="admin-legend-dot is-published" aria-hidden="true"></span>
            <span><strong>Published</strong><small><?= $publishedProducts ?> products visible</small></span>
          </div>
          <div class="admin-legend-item">
            <span class="admin-legend-dot is-draft" aria-hidden="true"></span>
            <span><strong>Drafts</strong><small><?= $draftProducts ?> products hidden</small></span>
          </div>
        </div>
      </div>
      <div class="admin-publication-footnote">
        <span><?= $totalProducts ?> total catalogue products</span>
        <span><?= $totalBrands ?> brands in CMS</span>
      </div>
    </section>
  </div>
</div>

<section class="admin-panel mt-4" aria-labelledby="recent-products-title">
  <div class="admin-panel-heading">
    <div>
      <p class="admin-eyebrow mb-1">Recently changed</p>
      <h2 id="recent-products-title" class="h5 mb-0">Latest product updates</h2>
    </div>
    <a class="admin-panel-link" href="products.php">View products <span aria-hidden="true">&rarr;</span></a>
  </div>
  <?php if ($recentProducts): ?>
    <div class="table-responsive">
      <table class="table admin-recent-table align-middle mb-0">
        <thead><tr><th>Product</th><th>Category</th><th>Status</th><th class="text-end">Updated</th></tr></thead>
        <tbody>
          <?php foreach ($recentProducts as $product): ?>
            <tr>
              <td><a href="products.php?edit=<?= (int) $product['id'] ?>"><?= e($product['name']) ?></a></td>
              <td><?= e($product['category_name']) ?></td>
              <td><span class="badge rounded-pill text-bg-<?= $product['is_published'] ? 'success' : 'secondary' ?>"><?= $product['is_published'] ? 'Published' : 'Draft' ?></span></td>
              <td class="text-end text-secondary"><?= e($product['updated_label']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="admin-empty-state mb-0">Products you add or edit will appear here.</p>
  <?php endif; ?>
</section>

<section class="admin-quick-actions mt-4" aria-label="Quick actions">
  <a class="admin-quick-link" href="products.php">
    <span class="admin-quick-icon" aria-hidden="true">+</span>
    <span><strong>Add a product</strong><small>Expand your catalogue</small></span>
    <span class="admin-quick-arrow" aria-hidden="true">&rarr;</span>
  </a>
  <a class="admin-quick-link" href="brands.php">
    <span class="admin-quick-icon" aria-hidden="true">+</span>
    <span><strong>Manage brands</strong><small>Update featured partners</small></span>
    <span class="admin-quick-arrow" aria-hidden="true">&rarr;</span>
  </a>
  <a class="admin-quick-link" href="settings.php">
    <span class="admin-quick-icon" aria-hidden="true">+</span>
    <span><strong>Edit site content</strong><small>Update homepage details</small></span>
    <span class="admin-quick-arrow" aria-hidden="true">&rarr;</span>
  </a>
</section>
<?php admin_footer(); ?>
