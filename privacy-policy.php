<?php
require_once __DIR__ . '/config.php';
$page_key = 'privacy-policy';
$active   = '';
$inst = setting('institute_name');
include __DIR__ . '/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span><span>Privacy Policy</span></div>
    <h1>Privacy Policy</h1>
    <p>How <?= e($inst) ?> collects, uses and protects your information.</p>
  </div>
</section>
<section class="section">
  <div class="container post-content" style="max-width:820px">
    <p>At <?= e($inst) ?>, we respect your privacy and are committed to protecting the personal information you share with us. This policy explains what we collect and how we use it.</p>
    <h2>Information We Collect</h2>
    <p>When you submit an enquiry, book a demo class or download study material, we may collect your name, phone number, email, city and the course you are interested in. We collect this information only to respond to your request and assist with admissions.</p>
    <h2>How We Use Your Information</h2>
    <ul>
      <li>To contact you regarding your enquiry, demo booking or admission.</li>
      <li>To share relevant course, batch and exam-related updates.</li>
      <li>To improve our services and respond to your questions.</li>
    </ul>
    <h2>Data Protection</h2>
    <p>We store your information securely and do not sell or rent it to third parties. Access is limited to authorised staff who need it to assist you.</p>
    <h2>Cookies &amp; Analytics</h2>
    <p>We may use analytics tools to understand how visitors use our website. These tools may set cookies to measure traffic and improve user experience.</p>
    <h2>Your Choices</h2>
    <p>You can request that we update or remove your contact details at any time by reaching out through our <a href="<?= e(url('contact.php')) ?>">contact page</a>.</p>
    <h2>Contact</h2>
    <p>For any privacy-related questions, email us at <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a> or call <a href="<?= e(tel_link()) ?>"><?= e(setting('phone_number')) ?></a>.</p>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
