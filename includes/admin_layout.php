<?php
function admin_header(string $title): void
{
    $notice = consume_flash();
    $currentPage = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $navigation = [
        'index.php' => 'Overview',
        'products.php' => 'Products',
        'categories.php' => 'Categories',
        'brands.php' => 'Brands',
        'settings.php' => 'Site content',
    ];
    ?>
    <!doctype html>
    <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?= e($title) ?> | Tec-Global CMS</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="../assets/css/site.css" rel="stylesheet">
    </head>
    <body class="cms-body">
      <nav class="navbar navbar-expand-lg navbar-dark cms-navbar sticky-top">
        <div class="container">
          <a class="navbar-brand cms-brand" href="index.php" aria-label="Tec-Global CMS dashboard">
            <img src="../log.png" alt="">
            <span class="cms-brand-badge">CMS</span>
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#cms-navigation" aria-controls="cms-navigation" aria-expanded="false" aria-label="Toggle CMS navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="cms-navigation">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
              <?php foreach ($navigation as $href => $label): ?>
                <a class="nav-link<?= $currentPage === $href ? ' active' : '' ?>" href="<?= e($href) ?>"<?= $currentPage === $href ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
              <?php endforeach; ?>
              <a class="nav-link cms-view-site" href="../index.php" target="_blank" rel="noopener noreferrer">View site <span aria-hidden="true">&nearr;</span></a>
              <span class="cms-user-chip"><?= e($_SESSION['admin_username'] ?? '') ?></span>
              <form method="post" action="logout.php" class="d-flex ms-lg-2">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <button class="nav-link btn btn-link cms-signout" type="submit">Sign out</button>
              </form>
            </div>
          </div>
        </div>
      </nav>
      <main class="container py-4 cms-main">
        <?php if ($notice !== null): ?>
          <div class="alert alert-<?= e($notice['type']) ?> alert-dismissible fade show" role="status">
            <?= e($notice['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php endif; ?>
    <?php
}

function admin_footer(): void
{
    ?>
      </main>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
}
