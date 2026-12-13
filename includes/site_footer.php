<?php
$companyName = setting($pdo, 'company_name', 'Tec-Global Ltd');
$companyEmail = setting($pdo, 'email', 'info@tec-global.rw');
$companyPhone = setting($pdo, 'phone', '+250 788 618 335');
$phoneLink = preg_replace('/[^0-9+]/', '', $companyPhone) ?: '+250788618335';
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-project-callout">
      <div>
        <p class="footer-callout-label mb-2">Planning an electrical project?</p>
        <h2 class="footer-callout-title mb-0">Let's work out the right solution.</h2>
      </div>
      <a class="footer-callout-link" href="index.php#contact">Talk to our team <span aria-hidden="true">&rarr;</span></a>
    </div>
    <div class="row g-4 footer-main">
      <div class="col-lg-4">
        <a class="footer-brand-lockup" href="index.php" aria-label="<?= e($companyName) ?> homepage">
          <img src="log.png" alt="<?= e($companyName) ?>">
        </a>
        <p class="footer-description mt-3 mb-0">Electrical equipment and automation support for projects in Rwanda and the wider region.</p>
        <p class="footer-region mt-3 mb-0"><span aria-hidden="true"></span>Kigali, Rwanda</p>
        <p class="footer-social-label mt-4 mb-2">Connect and share</p>
        <?php require __DIR__ . '/social_links.php'; ?>
      </div>
      <div class="col-6 col-lg-2">
        <h2 class="footer-heading">
          <svg class="footer-heading-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"></circle><path d="m15.5 8.5-2.2 4.8-4.8 2.2 2.2-4.8 4.8-2.2Z"></path></svg>
          Explore
        </h2>
        <ul class="footer-links">
          <li><a href="index.php#about">About us</a></li>
          <li><a href="index.php#services">Services</a></li>
          <li><a href="products.php">Products</a></li>
          <li><a href="index.php#partners">Featured brands</a></li>
          <li><a href="index.php#location">Location</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-3">
        <h2 class="footer-heading">
          <svg class="footer-heading-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 2.8 5.8 13h5.1l-.5 8.2L18.2 11h-5.1l.4-8.2Z"></path></svg>
          Services
        </h2>
        <ul class="footer-links">
          <li><a href="index.php#service-equipment-supply">Equipment supply</a></li>
          <li><a href="index.php#service-installation-commissioning">Installation &amp; commissioning</a></li>
          <li><a href="index.php#service-maintenance-upgrades">Maintenance &amp; upgrades</a></li>
          <li><a href="index.php#service-automation-solutions">Automation solutions</a></li>
        </ul>
      </div>
      <div class="col-lg-3">
        <h2 class="footer-heading">
          <svg class="footer-heading-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m4 7 8 6 8-6"></path></svg>
          Contact
        </h2>
        <address class="footer-contact">
          <a href="tel:<?= e($phoneLink) ?>"><?= e($companyPhone) ?></a>
          <a href="mailto:<?= e($companyEmail) ?>"><?= e($companyEmail) ?></a>
        </address>
      </div>
    </div>
    <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 py-3">
      <p class="mb-0 small">&copy; <?= date('Y') ?> <?= e($companyName) ?>. All rights reserved.</p>
      <nav class="footer-legal d-flex flex-wrap gap-3 small" aria-label="Legal and administration">
        <a href="privacy-policy.php">Privacy Policy</a>
        <a href="admin/login.php">CMS Login</a>
        <a href="index.php#location">Kigali, Rwanda</a>
      </nav>
    </div>
  </div>
</footer>
<script>
  (() => {
    const revealItems = document.querySelectorAll('.scroll-reveal');
    const counters = document.querySelectorAll('.stat-number[data-count-target]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || !('IntersectionObserver' in window)) {
      document.documentElement.classList.remove('js');
      return;
    }

    const formatCount = (value, digits) => String(value).padStart(digits, '0');
    const animateCounter = (counter) => {
      const target = Number(counter.dataset.countTarget);
      const digits = Number(counter.dataset.countDigits) || 1;
      if (!Number.isSafeInteger(target) || target < 0) return;

      const duration = 1400;
      const startTime = performance.now();
      const step = (now) => {
        const progress = Math.min((now - startTime) / duration, 1);
        const easedProgress = 1 - Math.pow(1 - progress, 3);
        counter.textContent = formatCount(Math.round(target * easedProgress), digits);
        if (progress < 1) window.requestAnimationFrame(step);
      };
      window.requestAnimationFrame(step);
    };

    counters.forEach((counter) => {
      counter.textContent = formatCount(0, Number(counter.dataset.countDigits) || 1);
    });

    const observer = new IntersectionObserver((entries, currentObserver) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        entry.target.querySelectorAll('.stat-number[data-count-target]').forEach(animateCounter);
        currentObserver.unobserve(entry.target);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });

    revealItems.forEach((item) => observer.observe(item));
  })();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
