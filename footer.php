<?php
/** footer.php - shared footer, floating CTAs, sticky mobile bar. */
if (!defined('APP_BOOTSTRAPPED')) { require_once __DIR__ . '/config.php'; }

$instName = setting('institute_name', 'Coaching Centre');
$initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $instName), 0, 1) ?: 'C');
$logo     = asset_url(setting('logo'));
$waMsg    = 'Hi, I would like to know more about your courses and admission process.';
?>
</main>

<!-- Final mini CTA strip -->
<section class="section-sm" style="background:#fff;border-top:1px solid var(--c-line)">
  <div class="container">
    <div class="cta-band reveal">
      <h2>Ready To Start Your Success Journey?</h2>
      <p>Join the right batch, learn from expert faculty and prepare with confidence.</p>
      <div class="hero-actions">
        <a href="<?= e(url('contact.php')) ?>" class="btn btn-light">Enquire for Admission</a>
        <a href="<?= e(url('demo-booking.php')) ?>" class="btn btn-primary">Book Free Demo</a>
        <a href="<?= e(whatsapp_link($waMsg)) ?>" target="_blank" rel="noopener" class="btn btn-wa">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.8 4.9-1.3A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-2.9.8.8-2.8-.2-.3A8 8 0 1 1 12 20zm4.4-6c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1l-.8 1c-.2.2-.3.2-.5.1a6.6 6.6 0 0 1-3.2-2.8c-.2-.4.2-.4.6-1.2.1-.2 0-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.7.7-1 1.6-1 2.6.1 1.5 1 2.8 1.2 3 .1.2 2 3.1 4.9 4.3 1.8.7 2.5.8 3.3.7.5-.1 1.4-.6 1.6-1.2.2-.6.2-1 .1-1.2 0-.1-.2-.2-.4-.3z"/></svg>
          WhatsApp Now
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="f-brand">
          <?php if ($logo): ?><img src="<?= e($logo) ?>" alt="<?= e($instName) ?>" style="height:46px">
          <?php else: ?><span class="brand-logo-fallback"><?= e($initials) ?></span><?php endif; ?>
          <strong><?= e($instName) ?></strong>
        </div>
        <p><?= e(setting('footer_text')) ?></p>
        <div class="f-social">
          <?php if ($l = setting('facebook_link')): ?><a href="<?= e($l) ?>" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.5 9.9v-7H8v-2.9h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6v1.8H17l-.4 2.9h-2.3v7A10 10 0 0 0 22 12z"/></svg></a><?php endif; ?>
          <?php if ($l = setting('instagram_link')): ?><a href="<?= e($l) ?>" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a><?php endif; ?>
          <?php if ($l = setting('youtube_link')): ?><a href="<?= e($l) ?>" target="_blank" rel="noopener" aria-label="YouTube"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M23 12s0-3.5-.4-5.1c-.2-.9-.9-1.6-1.8-1.8C19.2 4.7 12 4.7 12 4.7s-7.2 0-8.8.4c-.9.2-1.6.9-1.8 1.8C1 8.5 1 12 1 12s0 3.5.4 5.1c.2.9.9 1.6 1.8 1.8 1.6.4 8.8.4 8.8.4s7.2 0 8.8-.4c.9-.2 1.6-.9 1.8-1.8.4-1.6.4-5.1.4-5.1zM9.7 15.3V8.7l6.2 3.3-6.2 3.3z"/></svg></a><?php endif; ?>
        </div>
      </div>

      <div>
        <h4>Quick Links</h4>
        <ul class="footer-links">
          <li><a href="<?= e(url('about.php')) ?>">About Us</a></li>
          <li><a href="<?= e(url('courses.php')) ?>">Courses</a></li>
          <li><a href="<?= e(url('faculty.php')) ?>">Faculty</a></li>
          <li><a href="<?= e(url('results.php')) ?>">Results</a></li>
          <li><a href="<?= e(url('gallery.php')) ?>">Gallery</a></li>
          <li><a href="<?= e(url('testimonials.php')) ?>">Testimonials</a></li>
        </ul>
      </div>

      <div>
        <h4>Resources</h4>
        <ul class="footer-links">
          <li><a href="<?= e(url('batches.php')) ?>">Batches & Timetable</a></li>
          <li><a href="<?= e(url('study-material.php')) ?>">Study Material</a></li>
          <li><a href="<?= e(url('blog.php')) ?>">Blog</a></li>
          <li><a href="<?= e(url('demo-booking.php')) ?>">Free Demo Class</a></li>
          <li><a href="<?= e(url('privacy-policy.php')) ?>">Privacy Policy</a></li>
          <li><a href="<?= e(url('terms.php')) ?>">Terms & Conditions</a></li>
        </ul>
      </div>

      <div>
        <h4>Get In Touch</h4>
        <ul class="footer-contact">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg><span><?= e(setting('address')) ?></span></li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg><a href="<?= e(tel_link()) ?>"><?= e(setting('phone_number')) ?></a></li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 6l-10 7L2 6"/></svg><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><span><?= e(setting('business_hours')) ?></span></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> <?= e($instName) ?>. All rights reserved.</span>
      <span>Admissions Open &mdash; <a href="<?= e(url('demo-booking.php')) ?>" style="color:var(--c-accent);font-weight:700">Book a Free Demo Class</a></span>
    </div>
  </div>
</footer>

<!-- Floating WhatsApp + Call -->
<div class="float-actions">
  <a class="fab wa" href="<?= e(whatsapp_link($waMsg)) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.8 4.9-1.3A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-2.9.8.8-2.8-.2-.3A8 8 0 1 1 12 20zm4.4-6c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1l-.8 1c-.2.2-.3.2-.5.1a6.6 6.6 0 0 1-3.2-2.8c-.2-.4.2-.4.6-1.2.1-.2 0-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.7.7-1 1.6-1 2.6.1 1.5 1 2.8 1.2 3 .1.2 2 3.1 4.9 4.3 1.8.7 2.5.8 3.3.7.5-.1 1.4-.6 1.6-1.2.2-.6.2-1 .1-1.2 0-.1-.2-.2-.4-.3z"/></svg>
  </a>
  <a class="fab call" href="<?= e(tel_link()) ?>" aria-label="Call now">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
  </a>
</div>

<!-- Floating Book Free Demo (desktop/tablet) -->
<a class="demo-fab" href="<?= e(url('demo-booking.php')) ?>">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/></svg>
  Book Free Demo Class
</a>

<!-- Sticky mobile call / whatsapp / demo bar -->
<div class="mobile-bar">
  <div class="mb-grid">
    <a class="call" href="<?= e(tel_link()) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
      Call Now
    </a>
    <a class="wa" href="<?= e(whatsapp_link($waMsg)) ?>" target="_blank" rel="noopener">
      <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.8 4.9-1.3A10 10 0 1 0 12 2zm4.4 12c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1l-.8 1c-.2.2-.3.2-.5.1a6.6 6.6 0 0 1-3.2-2.8c-.2-.4.2-.4.6-1.2.1-.2 0-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.7.7-1 1.6-1 2.6.1 1.5 1 2.8 1.2 3 .1.2 2 3.1 4.9 4.3 1.8.7 2.5.8 3.3.7.5-.1 1.4-.6 1.6-1.2.2-.6.2-1 .1-1.2 0-.1-.2-.2-.4-.3z"/></svg>
      WhatsApp
    </a>
    <a class="demo" href="<?= e(url('demo-booking.php')) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/></svg>
      Free Demo
    </a>
  </div>
</div>

<script src="<?= e(url('assets/js/main.js')) ?>"></script>
<?php
// custom footer scripts from SEO settings (current page)
$pk = $page_key ?? '';
if ($pk) {
    $seoRow = get_seo($pk);
    if (!empty($seoRow['custom_footer_scripts'])) {
        echo $seoRow['custom_footer_scripts'] . "\n";
    }
}
?>
</body>
</html>
