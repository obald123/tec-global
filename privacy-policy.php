<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';
$pdo = public_db_or_fail();
$pageTitle = 'Privacy Policy';
require __DIR__ . '/includes/site_header.php';
?>
<main class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-9">
      <p class="brand-text text-uppercase fw-bold small mb-2">Tec-Global Ltd</p>
      <h1 class="display-5 fw-bold mb-4">Privacy Policy</h1>
      <section class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
          <h2 class="h4 fw-bold">Contact form</h2>
          <p class="text-secondary">If you send a message using our contact form, your details are transmitted through our email service provider so we can respond. Contact form submissions are not stored in this website’s database.</p>
          <hr class="my-4">
          <h2 class="h4 fw-bold">Brand and product information</h2>
          <p class="text-secondary mb-0">All product names, logos, and brands are property of their respective owners. We are an independent retailer and are not affiliated with, endorsed, or sponsored by these brands.</p>
        </div>
      </section>
    </div>
  </div>
</main>
<?php require __DIR__ . '/includes/site_footer.php'; ?>
