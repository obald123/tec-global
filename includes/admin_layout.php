<?php
function admin_header(string $title): void
{
    $notice = consume_flash();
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
      <nav class="navbar navbar-expand-lg navbar-dark cms-navbar">
        <div class="container">
          <a class="navbar-brand fw-bold" href="index.php">Tec-Global CMS</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#cms-navigation" aria-controls="cms-navigation" aria-expanded="false" aria-label="Toggle CMS navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="cms-navigation">
            <div class="navbar-nav ms-auto">
              <a class="nav-link" href="products.php">Products</a>
              <a class="nav-link" href="categories.php">Categories</a>
              <a class="nav-link" href="brands.php">Brands</a>
              <a class="nav-link" href="settings.php">Site content</a>
              <a class="nav-link" href="../index.php" target="_blank" rel="noopener">View site</a>
              <form method="post" action="logout.php" class="d-flex">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <button class="nav-link btn btn-link" type="submit">Sign out</button>
              </form>
            </div>
          </div>
        </div>
      </nav>
      <main class="container py-4">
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
