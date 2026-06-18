<?php
require_once __DIR__ . '/config.php';
$page_key = 'terms';
$active   = '';
$inst = setting('institute_name');
include __DIR__ . '/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span><span>Terms &amp; Conditions</span></div>
    <h1>Terms &amp; Conditions</h1>
    <p>Please read these terms carefully before using our website and services.</p>
  </div>
</section>
<section class="section">
  <div class="container post-content" style="max-width:820px">
    <p>By accessing the <?= e($inst) ?> website and using our services, you agree to the following terms and conditions.</p>
    <h2>Use of Website</h2>
    <p>The content on this website is provided for general information about our courses, faculty, batches and resources. We strive to keep information accurate and up to date but do not guarantee completeness at all times.</p>
    <h2>Admissions &amp; Fees</h2>
    <p>Course fees, batch schedules and offers are subject to change. Final fees, discounts and installment options are confirmed at the time of admission. Demo classes are free and carry no obligation to enroll.</p>
    <h2>Study Material</h2>
    <p>Study material provided by us is for the personal use of enrolled and registered students. Redistribution or commercial use without permission is not allowed.</p>
    <h2>Results &amp; Testimonials</h2>
    <p>Results and testimonials shown reflect the achievements of individual students. Individual outcomes depend on each student's effort, consistency and circumstances.</p>
    <h2>Limitation of Liability</h2>
    <p>We are not liable for any indirect loss arising from the use of this website. External links are provided for convenience and we are not responsible for their content.</p>
    <h2>Contact</h2>
    <p>For any questions about these terms, contact us at <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>.</p>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
