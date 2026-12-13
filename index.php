<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';
$pdo = public_db_or_fail();
$pageTitle = 'Electrical Automation in Kigali, Rwanda';
$heroLabel = setting($pdo, 'hero_label', 'Electrical Automation — Est. 2019, Kigali Rwanda');
$heroTitle = setting($pdo, 'hero_title', 'Powering Rwanda’s Industrial Future');
$heroSubtitle = setting($pdo, 'hero_subtitle', 'Electrical automation solutions for Rwanda and East Africa — supply, installation, maintenance and upgrades.');
$featuredProducts = $pdo->query(
    'SELECT p.name, p.brand, p.description, p.image_path, c.name AS category_name FROM products p JOIN categories c ON c.id=p.category_id WHERE p.is_published=1 AND c.is_active=1 ORDER BY p.is_featured DESC, p.sort_order, p.name LIMIT 6'
)->fetchAll();
$featuredBrands = $pdo->query('SELECT name, logo_path FROM brands WHERE is_featured=1 ORDER BY sort_order, name')->fetchAll();
$companyPhone = setting($pdo, 'phone', '+250 788 618 335');
$companyEmail = setting($pdo, 'email', 'info@tec-global.rw');
$phoneLink = preg_replace('/[^0-9+]/', '', $companyPhone) ?: '+250788618335';
$services = [
    [
        'title' => 'Equipment Supply',
        'description' => 'Source electrical equipment for low-voltage distribution, measurement, protection, and automation requirements.',
        'image' => 'assets/images/hero/automation-control-panel.webp',
    ],
    [
        'title' => 'Installation & Commissioning',
        'description' => 'Installation and commissioning support shaped around your site conditions and project scope.',
        'image' => 'assets/images/hero/high-voltage-switchyard.webp',
    ],
    [
        'title' => 'Maintenance & Upgrades',
        'description' => 'Troubleshooting, preventive maintenance, and upgrades to keep existing systems fit for changing needs.',
        'image' => 'assets/images/hero/power-transmission-sunset.webp',
    ],
    [
        'title' => 'Automation Solutions',
        'description' => 'Practical control solutions that help equipment work together and support dependable operations.',
        'image' => 'assets/images/hero/automation-control-panel.webp',
    ],
];
require __DIR__ . '/includes/site_header.php';
?>
<main>
  <section class="hero">
    <div class="hero-slideshow" aria-hidden="true">
      <img class="hero-slide is-active" src="assets/images/hero/automation-control-panel.webp" alt="" fetchpriority="high" decoding="async">
      <img class="hero-slide" src="assets/images/hero/high-voltage-switchyard.webp" alt="" decoding="async">
      <img class="hero-slide" src="assets/images/hero/power-transmission-sunset.webp" alt="" decoding="async">
    </div>
    <div class="hero-shade"></div>
    <div class="container hero-content">
      <div class="col-xl-8">
        <p class="text-uppercase fw-bold small text-white-50 mb-3"><?= e($heroLabel) ?></p>
        <h1 class="display-3 fw-bold lh-sm mb-4"><?= e($heroTitle) ?></h1>
        <p class="lead text-white-50 mb-4"><?= e($heroSubtitle) ?></p>
        <div class="d-flex flex-wrap gap-3">
          <a class="btn btn-brand btn-lg" href="#contact">Request a Quote</a>
          <a class="btn btn-outline-light btn-lg" href="products.php">Explore Products</a>
        </div>
      </div>
    </div>
  </section>

  <section id="about" class="section-pad">
    <div class="container">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-7 scroll-reveal">
          <p class="brand-text text-uppercase fw-bold small mb-2">Tec-Global Ltd</p>
          <h2 class="display-6 fw-bold mb-3">Rwanda’s Electrical Automation Partner</h2>
          <p class="lead text-secondary">We supply, install, maintain, and upgrade electrical systems for businesses and infrastructure across Rwanda and East Africa.</p>
          <p class="text-secondary mb-0">From low-voltage distribution to medium-voltage switchgear and industrial automation, our team helps customers specify and source the right equipment for their projects.</p>
        </div>
        <div class="col-lg-5 scroll-reveal">
          <div class="p-4 p-md-5 rounded-3 section-tint">
            <p class="brand-text fw-bold mb-2">Based in Kigali</p>
            <h3 class="h4 fw-bold">Local expertise. Global brands.</h3>
            <p class="text-secondary mb-0">Product supply and technical support for industrial, commercial, and infrastructure applications.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="stats-strip section-pad" aria-label="Tec-Global at a glance">
    <div class="container">
      <div class="row g-4">
        <div class="col-6 col-lg-4 scroll-reveal">
          <div class="stat-item">
            <span class="stat-number" data-count-target="2019" data-count-digits="4" aria-hidden="true">2019</span>
            <span class="visually-hidden">2019</span>
            <span class="stat-label">Established in Kigali</span>
          </div>
        </div>
        <div class="col-6 col-lg-4 scroll-reveal">
          <div class="stat-item">
            <span class="stat-number" data-count-target="<?= count($services) ?>" data-count-digits="2" aria-hidden="true"><?= sprintf('%02d', count($services)) ?></span>
            <span class="visually-hidden"><?= sprintf('%02d', count($services)) ?></span>
            <span class="stat-label">Core service areas</span>
          </div>
        </div>
        <div class="col-6 col-lg-4 scroll-reveal">
          <div class="stat-item">
            <span class="stat-number" data-count-target="<?= count($featuredBrands) ?>" data-count-digits="2" aria-hidden="true"><?= sprintf('%02d', count($featuredBrands)) ?></span>
            <span class="visually-hidden"><?= sprintf('%02d', count($featuredBrands)) ?></span>
            <span class="stat-label">Featured brands</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="services" class="section-pad section-tint">
    <div class="container">
      <div class="text-center mb-5 scroll-reveal">
        <p class="brand-text text-uppercase fw-bold small mb-2">What we do</p>
        <h2 class="display-6 fw-bold">Our Services</h2>
      </div>
      <div class="services-list">
        <?php foreach ($services as $index => $service): ?>
          <article id="service-<?= e(slugify($service['title'])) ?>" class="row g-0 align-items-stretch service-feature scroll-reveal<?= $index % 2 === 1 ? ' service-feature--reverse' : '' ?>">
            <div class="col-md-6 service-feature-media">
              <img src="<?= e($service['image']) ?>" alt="" loading="lazy">
              <span class="service-index"><?= sprintf('%02d', $index + 1) ?></span>
            </div>
            <div class="col-md-6 service-feature-copy">
              <div class="service-feature-content">
                <p class="brand-text text-uppercase fw-bold small mb-3">Tec-Global service <?= sprintf('%02d', $index + 1) ?></p>
                <h3 class="display-6 fw-bold mb-3"><?= e($service['title']) ?></h3>
                <p class="text-secondary mb-4"><?= e($service['description']) ?></p>
                <a class="service-link" href="index.php#contact">Discuss your requirements <span aria-hidden="true">&rarr;</span></a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="products" class="section-pad">
    <div class="container">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div><p class="brand-text text-uppercase fw-bold small mb-2">Product catalogue</p><h2 class="display-6 fw-bold mb-0">Featured Products</h2></div>
        <a class="btn btn-outline-primary" href="products.php">View all products</a>
      </div>
      <div class="row g-4">
        <?php foreach ($featuredProducts as $product): ?>
          <div class="col-6 col-lg-4">
            <article class="product-card overflow-hidden">
              <div class="product-image">
                <?php if ($product['image_path'] !== ''): ?><img src="<?= e($product['image_path']) ?>" alt="<?= e($product['name']) ?>" loading="lazy"><?php else: ?><span class="text-secondary">Image coming soon</span><?php endif; ?>
              </div>
              <div class="p-3 p-md-4">
                <span class="badge text-bg-light mb-2"><?= e($product['category_name']) ?></span>
                <h3 class="h6 fw-bold"><?= e($product['name']) ?></h3>
                <p class="small text-secondary"><?= e($product['description']) ?></p>
                <a class="small fw-bold text-decoration-none" href="index.php#contact">Enquire <span aria-hidden="true">&rarr;</span></a>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
        <?php if (!$featuredProducts): ?><div class="col"><p class="text-secondary">Product listings are being updated. Please contact us for current availability.</p></div><?php endif; ?>
      </div>
    </div>
  </section>

  <section id="partners" class="section-pad section-tint">
    <div class="container">
      <div class="text-center mb-5"><p class="brand-text text-uppercase fw-bold small mb-2">Our network</p><h2 class="display-6 fw-bold">Featured Brands</h2></div>
      <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3">
        <?php foreach ($featuredBrands as $brand): ?>
          <div class="col">
            <div class="brand-card p-3 d-flex align-items-center justify-content-center">
              <?php if ($brand['logo_path'] !== ''): ?><img class="brand-image" src="<?= e($brand['logo_path']) ?>" alt="<?= e($brand['name']) ?>" loading="lazy"><?php else: ?><span class="fw-bold"><?= e($brand['name']) ?></span><?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
        <?php if (!$featuredBrands): ?><div class="col-12"><p class="text-center text-secondary">Featured brands will be listed here.</p></div><?php endif; ?>
      </div>
    </div>
  </section>

  <section id="contact" class="section-pad contact-section">
    <div class="container">
      <div class="contact-section-heading text-center mb-5 scroll-reveal">
        <p class="brand-text text-uppercase fw-bold small mb-2">Get in touch</p>
        <h2 class="display-6 fw-bold mb-3">Let’s talk about your project</h2>
        <p class="text-secondary mb-0">Reach our Kigali team for pricing, availability, and technical guidance.</p>
      </div>
      <div class="row g-4 align-items-center">
        <div class="col-lg-5 scroll-reveal">
          <div class="contact-info-card">
            <p class="contact-card-eyebrow">Talk to a real person</p>
            <h3 class="h2 fw-bold mb-3">How can we help?</h3>
            <p class="contact-card-description">Tell us what you’re working on. We’ll help you find the right next step.</p>
            <div class="contact-methods">
              <a class="contact-method" href="tel:<?= e($phoneLink) ?>">
                <span class="contact-method-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 3h3l1.5 4-2 1.5a15 15 0 0 0 6 6l1.5-2 4 1.5v3c0 1.1-.9 2-2 2C11.3 19 5 12.7 5 5c0-1.1.9-2 2-2Z"></path></svg></span>
                <span><small>Call our team</small><strong><?= e($companyPhone) ?></strong></span>
              </a>
              <a class="contact-method" href="mailto:<?= e($companyEmail) ?>">
                <span class="contact-method-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m4 7 8 6 8-6"></path></svg></span>
                <span><small>Email us</small><strong><?= e($companyEmail) ?></strong></span>
              </a>
            </div>
            <div class="contact-social">
              <p class="mb-3">Connect and share</p>
              <?php require __DIR__ . '/includes/social_links.php'; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-7 scroll-reveal">
          <div class="contact-form-card">
            <form id="quote-form">
              <div class="mb-4">
                <h3 class="h4 fw-bold mb-2">Request a quote</h3>
                <p class="text-secondary mb-0">Share a few details and we’ll get back to you.</p>
              </div>
              <div class="row g-3">
                <div class="col-sm-6"><label class="form-label" for="quote-name">Name *</label><input id="quote-name" class="form-control" name="from_name" autocomplete="name" required></div>
                <div class="col-sm-6"><label class="form-label" for="quote-email">Email *</label><input id="quote-email" class="form-control" name="reply_to" type="email" autocomplete="email" required></div>
                <div class="col-12"><label class="form-label" for="quote-company">Company</label><input id="quote-company" class="form-control" name="company" autocomplete="organization"></div>
                <div class="col-12"><label class="form-label" for="quote-service">Service required</label>
                  <select id="quote-service" class="form-select" name="service">
                    <option value="">Select a service</option><option>Supply</option><option>Installation</option><option>Maintenance</option><option>System upgrade</option><option>Solar energy</option><option>Other / consultation</option>
                  </select>
                </div>
                <div class="col-12"><label class="form-label" for="quote-message">Message *</label><textarea id="quote-message" class="form-control" name="message" rows="4" required></textarea></div>
                <div class="col-12"><button class="btn btn-brand w-100" type="submit">Send message</button><div id="quote-status" class="small mt-2" role="status" aria-live="polite"></div></div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="location" class="section-pad section-tint">
    <div class="container">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-5 scroll-reveal">
          <p class="brand-text text-uppercase fw-bold small mb-2">Our location</p>
          <h2 class="display-6 fw-bold mb-3">Based in Kigali, Rwanda</h2>
          <p class="text-secondary">Our team supports electrical and automation projects across Rwanda and East Africa.</p>
          <p class="location-address fw-semibold mb-4">Kigali, Rwanda</p>
          <a class="btn btn-brand" href="https://www.google.com/maps/search/?api=1&amp;query=-1.9441%2C30.0619" target="_blank" rel="noopener noreferrer">Open in Google Maps <span aria-hidden="true">&rarr;</span></a>
          <p class="small text-secondary mt-3 mb-0">The map is centered on Kigali city centre for orientation, not an exact office pin. Contact us to confirm a meeting location.</p>
        </div>
        <div class="col-lg-7 scroll-reveal">
          <div class="location-map-card">
            <div class="location-map-heading">
              <span>Kigali, Rwanda</span>
              <span class="location-map-tag">City orientation</span>
            </div>
            <div class="location-map-art">
              <iframe
                src="https://www.google.com/maps?q=-1.9441%2C30.0619&amp;z=13&amp;output=embed"
                title="Google Maps view centered on Kigali city centre, Rwanda"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
              </iframe>
            </div>
            <div class="location-map-caption">
              <span><span class="location-map-dot" aria-hidden="true"></span> Kigali city centre</span>
              <span>For orientation only</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<script>
  (() => {
    const slideshow = document.querySelector('.hero-slideshow');
    if (!slideshow) return;

    const slides = [...slideshow.querySelectorAll('.hero-slide')];
    if (slides.length < 2) return;

    const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
    let activeIndex = 0;
    window.setInterval(() => {
      if (motionPreference.matches || document.hidden) return;
      slides[activeIndex].classList.remove('is-active');
      activeIndex = (activeIndex + 1) % slides.length;
      slides[activeIndex].classList.add('is-active');
    }, 7000);
  })();
</script>
<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
<script>
  const quoteForm = document.getElementById('quote-form');
  const quoteStatus = document.getElementById('quote-status');
  const quoteButton = quoteForm.querySelector('button[type="submit"]');
  const emailServiceId = 'service_v1l88rl';
  const emailTemplateId = 'template_gd9caza';
  if (typeof emailjs !== 'undefined') emailjs.init({ publicKey: 'VC4RgW42eRUke6wh4' });
  quoteForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    quoteButton.disabled = true;
    quoteButton.textContent = 'Sending…';
    quoteStatus.textContent = '';
    try {
      if (typeof emailjs === 'undefined') throw new Error('Email service is unavailable.');
      await emailjs.sendForm(emailServiceId, emailTemplateId, quoteForm);
      quoteForm.reset();
      quoteStatus.className = 'small mt-2 text-success';
      quoteStatus.textContent = 'Thank you. Your message has been sent.';
    } catch (error) {
      console.error('Quote form delivery failed:', error);
      quoteStatus.className = 'small mt-2 text-danger';
      quoteStatus.textContent = 'We could not send your message. Please email ' + <?= json_encode(setting($pdo, 'email', 'info@tec-global.rw'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?> + ' directly.';
    } finally {
      quoteButton.disabled = false;
      quoteButton.textContent = 'Send message';
    }
  });
</script>
<?php require __DIR__ . '/includes/site_footer.php'; ?>
