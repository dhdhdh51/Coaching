<?php
require_once __DIR__ . '/config.php';
$page_key = 'home';
$active   = '';
$type = $_GET['type'] ?? 'enquiry';
$heading = $type === 'demo' ? 'Your Free Demo Class Is Booked!' : 'Thank You For Your Enquiry!';
$msg = $type === 'demo'
    ? 'We have received your demo class booking. Our team will contact you shortly to confirm the date and time.'
    : 'We have received your enquiry. Our admission team will get in touch with you very soon.';

$seo_overrides = ['robots_meta' => 'noindex, follow'];
include __DIR__ . '/header.php';
?>
<section class="section">
  <div class="container" style="max-width:640px;text-align:center;padding:40px 0">
    <div style="width:96px;height:96px;border-radius:50%;background:rgba(16,185,129,.12);display:grid;place-items:center;margin:0 auto 22px">
      <svg width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="#0a8a5f" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
    </div>
    <h1 style="margin-bottom:12px"><?= e($heading) ?></h1>
    <p style="font-size:1.05rem;margin-bottom:26px"><?= e($msg) ?></p>
    <div class="hero-actions" style="justify-content:center">
      <a href="<?= e(whatsapp_link('Hi, I just submitted a request on your website.')) ?>" target="_blank" rel="noopener" class="btn btn-wa">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.8 4.9-1.3A10 10 0 1 0 12 2zm4.4 12c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1l-.8 1c-.2.2-.3.2-.5.1a6.6 6.6 0 0 1-3.2-2.8c-.2-.4.2-.4.6-1.2.1-.2 0-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.7.7-1 1.6-1 2.6.1 1.5 1 2.8 1.2 3 .1.2 2 3.1 4.9 4.3 1.8.7 2.5.8 3.3.7.5-.1 1.4-.6 1.6-1.2.2-.6.2-1 .1-1.2 0-.1-.2-.2-.4-.3z"/></svg>
        Chat on WhatsApp
      </a>
      <a href="<?= e(tel_link()) ?>" class="btn btn-blue">Call Us Now</a>
      <a href="<?= e(url('courses.php')) ?>" class="btn btn-outline">Explore Courses</a>
    </div>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
