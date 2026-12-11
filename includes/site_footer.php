<?php $companyName = setting($pdo, 'company_name', 'Tec-Global Ltd'); ?>
<footer class="site-footer mt-5">
  <div class="container py-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
    <p class="mb-0 small">&copy; <?= date('Y') ?> <?= e($companyName) ?>. All rights reserved. Kigali, Rwanda.</p>
    <div class="d-flex gap-4 small">
      <a href="privacy-policy.php">Privacy Policy</a>
      <a href="admin/login.php">CMS Login</a>
    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
