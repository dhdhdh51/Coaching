<?php
require_once __DIR__ . '/config.php';
$page_key = 'contact';
$active   = 'contact';

$errors = [];
$old = [];
$preCourse = isset($_GET['course']) ? (int)$_GET['course'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $old = $_POST;
    $name     = clean($_POST['name'] ?? '');
    $phone    = clean($_POST['phone'] ?? '');
    $email    = clean($_POST['email'] ?? '');
    $courseId = (int)($_POST['course_id'] ?? 0) ?: null;
    $city     = clean($_POST['city'] ?? '');
    $message  = clean($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Please enter your name.';
    if (!is_valid_phone($phone)) $errors[] = 'Please enter a valid phone number.';
    if ($email !== '' && !is_valid_email($email)) $errors[] = 'Please enter a valid email address.';

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO admission_enquiries (name, phone, email, course_id, city, message, status) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([$name, $phone, $email, $courseId, $city, $message, 'new']);
        header('Location: ' . url('thank-you.php?type=enquiry'));
        exit;
    }
}
include __DIR__ . '/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span><span>Contact</span></div>
    <h1>Contact Us</h1>
    <p>Have a question about admissions, courses or fees? We're here to help.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid" style="grid-template-columns:1fr 1.3fr;gap:30px;align-items:start">
      <!-- Info -->
      <aside class="reveal">
        <div class="card" style="padding:26px">
          <h3 style="margin-bottom:18px">Get In Touch</h3>
          <ul class="footer-contact" style="color:var(--c-ink)">
            <li style="color:var(--c-ink)"><svg viewBox="0 0 24 24" fill="none" stroke="var(--c-secondary)" stroke-width="2" style="color:var(--c-secondary)"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg><span><?= e(setting('address')) ?></span></li>
            <li style="color:var(--c-ink)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--c-secondary)"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg><a href="<?= e(tel_link()) ?>"><?= e(setting('phone_number')) ?></a></li>
            <li style="color:var(--c-ink)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--c-secondary)"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 6l-10 7L2 6"/></svg><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></li>
            <li style="color:var(--c-ink)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--c-secondary)"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><span><?= e(setting('business_hours')) ?></span></li>
          </ul>
          <div class="hero-actions" style="margin-top:8px">
            <a href="<?= e(tel_link()) ?>" class="btn btn-blue btn-sm">Call Now</a>
            <a href="<?= e(whatsapp_link('Hi, I have an admission enquiry.')) ?>" target="_blank" rel="noopener" class="btn btn-wa btn-sm">WhatsApp</a>
          </div>
        </div>
      </aside>

      <!-- Form -->
      <div class="form-card reveal">
        <h3 style="margin-bottom:16px">Admission Enquiry Form</h3>
        <?php if ($errors): ?><div class="alert alert-error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
        <form method="post" action="<?= e(url('contact.php')) ?>" data-lock>
          <?= csrf_field() ?>
          <div class="form-grid">
            <div class="form-group"><label>Name <span class="req">*</span></label><input class="form-control" type="text" name="name" value="<?= e($old['name'] ?? '') ?>" required></div>
            <div class="form-group"><label>Phone <span class="req">*</span></label><input class="form-control" type="tel" name="phone" value="<?= e($old['phone'] ?? '') ?>" required></div>
            <div class="form-group"><label>Email</label><input class="form-control" type="email" name="email" value="<?= e($old['email'] ?? '') ?>"></div>
            <div class="form-group"><label>City</label><input class="form-control" type="text" name="city" value="<?= e($old['city'] ?? '') ?>"></div>
            <div class="form-group full"><label>Course Interested In</label>
              <select class="form-control" name="course_id">
                <option value="">Select a course</option>
                <?= course_options($old['course_id'] ?? $preCourse ?: null) ?>
              </select>
            </div>
            <div class="form-group full"><label>Message</label><textarea class="form-control" name="message" placeholder="How can we help you?"><?= e($old['message'] ?? '') ?></textarea></div>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Send Enquiry</button>
        </form>
      </div>
    </div>

    <div class="table-wrap reveal" style="margin-top:30px;padding:8px"><?= setting('map_embed') ?></div>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
