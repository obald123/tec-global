<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

if (!empty($_SESSION['admin_id'])) {
    redirect('index.php');
}

$message = '';
$databaseReady = true;
try {
    $pdo = db();
} catch (PDOException | RuntimeException $error) {
    error_log('Tec-Global CMS login database unavailable: ' . $error->getMessage());
    http_response_code(503);
    $databaseReady = false;
    $message = 'The CMS database is unavailable. Check the server setup.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $databaseReady) {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $query = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1');
    $query->execute([$username]);
    $admin = $query->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        redirect('index.php');
    }

    $message = 'Username or password is incorrect.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CMS Login | Tec-Global Ltd</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/site.css" rel="stylesheet">
</head>
<body class="cms-body">
  <main class="container py-5 cms-login-shell">
    <div class="row justify-content-center">
      <div class="col-sm-10 col-md-7 col-lg-5">
        <div class="card border-0 shadow-sm cms-login-card">
          <div class="card-body p-4 p-md-5">
            <a class="cms-login-brand" href="../index.php"><img src="../log.png" alt="Tec-Global Ltd"></a>
            <p class="admin-eyebrow mt-4 mb-2">Secure administration</p>
            <h1 class="h3 fw-bold mb-2">Welcome back</h1>
            <p class="text-secondary mb-4">Sign in to manage the Tec-Global catalogue and site content.</p>
            <?php if ($message !== ''): ?>
              <div class="alert alert-<?= $databaseReady ? 'danger' : 'warning' ?>" role="alert"><?= e($message) ?></div>
            <?php endif; ?>
            <?php if ($databaseReady): ?>
              <form method="post">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <div class="mb-3">
                  <label for="username" class="form-label">Username</label>
                  <input id="username" name="username" class="form-control" autocomplete="username" required autofocus>
                </div>
                <div class="mb-4">
                  <label for="password" class="form-label">Password</label>
                  <input id="password" name="password" type="password" class="form-control" autocomplete="current-password" required>
                </div>
                <button class="btn btn-brand w-100" type="submit">Sign in</button>
              </form>
            <?php endif; ?>
            <a href="../index.php" class="d-inline-block mt-4 small">Return to website</a>
          </div>
        </div>
      </div>
    </div>
  </main>
</body>
</html>
