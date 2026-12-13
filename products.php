<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';
$pdo = public_db_or_fail();
$pageTitle = 'Products';
$categories = $pdo->query('SELECT id, name, slug FROM categories WHERE is_active=1 ORDER BY sort_order, name')->fetchAll();
$products = $pdo->query(
    'SELECT p.id, p.name, p.slug, p.brand, p.description, p.image_path, p.category_id, c.name AS category_name FROM products p JOIN categories c ON c.id=p.category_id WHERE p.is_published=1 AND c.is_active=1 ORDER BY c.sort_order, p.sort_order, p.name'
)->fetchAll();
require __DIR__ . '/includes/site_header.php';
?>
<main>
  <section class="products-hero">
    <div class="container products-hero-content scroll-reveal">
      <p class="text-uppercase fw-bold small text-white-50 mb-3">Tec-Global Ltd product catalogue</p>
      <h1 class="display-2 fw-bold mb-4">Electrical Products</h1>
      <p class="lead mb-4">Equipment sourced and supplied for projects across Rwanda.</p>
      <a class="btn btn-brand btn-lg" href="#product-list">Browse the catalogue <span aria-hidden="true">&darr;</span></a>
    </div>
  </section>
  <div class="container py-5">
  <div class="row g-3 align-items-center mb-4">
    <div class="col-lg-4"><label class="visually-hidden" for="product-search">Search products</label><input id="product-search" class="form-control" type="search" placeholder="Search products or brands"></div>
    <div class="col-lg-8"><div class="d-flex gap-2 overflow-auto py-1" role="group" aria-label="Filter products by category">
      <button class="btn btn-brand btn-sm category-filter flex-shrink-0 active" type="button" data-category="all">All products</button>
      <?php foreach ($categories as $category): ?><button class="btn btn-outline-primary btn-sm category-filter flex-shrink-0" type="button" data-category="<?= (int) $category['id'] ?>"><?= e($category['name']) ?></button><?php endforeach; ?>
    </div></div>
  </div>
  <div class="row g-3 g-lg-4" id="product-list">
    <?php foreach ($products as $product): ?>
      <div class="col-6 col-md-4 col-xl-3 product-result" data-category="<?= (int) $product['category_id'] ?>" data-search="<?= e(strtolower($product['name'] . ' ' . $product['brand'] . ' ' . $product['description'])) ?>">
        <article class="product-card overflow-hidden">
          <div class="product-image">
            <?php if ($product['image_path'] !== ''): ?><img src="<?= e($product['image_path']) ?>" alt="<?= e($product['name']) ?>" loading="lazy"><?php else: ?><span class="text-secondary">Image coming soon</span><?php endif; ?>
          </div>
          <div class="p-3 d-flex flex-column h-100">
            <span class="small brand-text fw-semibold"><?= e($product['category_name']) ?></span>
            <?php if ($product['brand'] !== ''): ?><span class="text-secondary small"><?= e($product['brand']) ?></span><?php endif; ?>
            <h2 class="h6 fw-bold mt-2"><?= e($product['name']) ?></h2>
            <p class="small text-secondary flex-grow-1"><?= e($product['description']) ?></p>
            <a class="btn btn-sm btn-outline-primary align-self-start" href="index.php#contact">Enquire</a>
          </div>
        </article>
      </div>
    <?php endforeach; ?>
  </div>
  <p id="no-products" class="text-center text-secondary py-5 d-none">No products match your search.</p>
  </div>
</main>
<script>
  const search = document.getElementById('product-search');
  const results = [...document.querySelectorAll('.product-result')];
  const noProducts = document.getElementById('no-products');
  let activeCategory = 'all';
  function filterProducts() {
    const term = search.value.trim().toLowerCase();
    let visible = 0;
    results.forEach((card) => {
      const categoryMatches = activeCategory === 'all' || card.dataset.category === activeCategory;
      const searchMatches = card.dataset.search.includes(term);
      card.classList.toggle('d-none', !(categoryMatches && searchMatches));
      if (categoryMatches && searchMatches) visible++;
    });
    noProducts.classList.toggle('d-none', visible > 0);
  }
  document.querySelectorAll('.category-filter').forEach((button) => {
    button.addEventListener('click', () => {
      activeCategory = button.dataset.category;
      document.querySelectorAll('.category-filter').forEach((item) => {
        item.classList.toggle('active', item === button);
        item.classList.toggle('btn-brand', item === button);
        item.classList.toggle('btn-outline-primary', item !== button);
      });
      filterProducts();
    });
  });
  search.addEventListener('input', filterProducts);
</script>
<?php require __DIR__ . '/includes/site_footer.php'; ?>
