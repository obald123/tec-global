<?php
$pageTitle = $pageTitle ?? 'Tec-Global Ltd';
$companyName = setting($pdo, 'company_name', 'Tec-Global Ltd');
$siteCssVersion = filemtime(__DIR__ . '/../assets/css/site.css') ?: '1';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Electrical automation solutions for Rwanda and East Africa.">
  <title><?= e($pageTitle) ?> | <?= e($companyName) ?></title>
  <script>document.documentElement.classList.add('js');</script>
  <link rel="icon" type="image/png" href="log.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/site.css?v=<?= e($siteCssVersion) ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand site-brand py-1" href="index.php" aria-label="Tec-Global homepage">
      <span class="site-brand-lockup">
        <img src="log.png" alt="Tec-Global Ltd" class="site-logo">
      </span>
      <span class="site-brand-caption"><span aria-hidden="true"></span>Kigali &middot; Rwanda</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#site-navigation" aria-controls="site-navigation" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="site-navigation">
      <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
        <a class="nav-link" href="index.php#about">About</a>
        <a class="nav-link" href="index.php#services">Services</a>
        <a class="nav-link" href="products.php">Products</a>
        <a class="nav-link" href="index.php#partners">Featured Brands</a>
        <a class="nav-link" href="index.php#location">Location</a>
        <a class="nav-link" href="index.php#contact">Contact</a>
        <a class="btn btn-brand ms-lg-2" href="index.php#contact">Get a Quote</a>
      </div>
    </div>
  </div>
</nav>
