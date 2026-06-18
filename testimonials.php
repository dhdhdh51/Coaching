<?php
require_once __DIR__ . '/config.php';
$page_key = 'testimonials';
$active   = '';

$testimonials = fetch_all('SELECT * FROM testimonials WHERE is_active = 1 ORDER BY id DESC');
include __DIR__ . '/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span><span>Testimonials</span></div>
    <h1>Student Testimonials</h1>
    <p>Genuine feedback from students who trusted us with their preparation.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid g-3">
      <?php foreach ($testimonials as $t) echo render_testimonial_card($t); ?>
    </div>
    <?php if (!$testimonials): ?><p style="text-align:center;padding:40px;color:var(--c-muted)">Testimonials will be added soon.</p><?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
