<?php
require_once __DIR__ . '/config.php';
$page_key = 'demo-booking';
$active   = '';

$errors = [];
$old = [];
$preCourse = isset($_GET['course']) ? (int)$_GET['course'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $old = $_POST;
    $studentName = clean($_POST['student_name'] ?? '');
    $parentName  = clean($_POST['parent_name'] ?? '');
    $phone       = clean($_POST['phone'] ?? '');
    $whatsapp    = clean($_POST['whatsapp'] ?? '');
    $email       = clean($_POST['email'] ?? '');
    $city        = clean($_POST['city'] ?? '');
    $courseId    = (int)($_POST['course_id'] ?? 0) ?: null;
    $prefBatch   = clean($_POST['preferred_batch'] ?? '');
    $prefDate    = clean($_POST['preferred_date'] ?? '');
    $prefTime    = clean($_POST['preferred_time'] ?? '');
    $mode        = in_array($_POST['class_mode'] ?? '', ['Offline','Online'], true) ? $_POST['class_mode'] : 'Offline';
    $message     = clean($_POST['message'] ?? '');

    if ($studentName === '') $errors[] = 'Please enter the student name.';
    if (!is_valid_phone($phone)) $errors[] = 'Please enter a valid phone number.';
    if ($whatsapp !== '' && !is_valid_phone($whatsapp)) $errors[] = 'Please enter a valid WhatsApp number.';
    if ($email !== '' && !is_valid_email($email)) $errors[] = 'Please enter a valid email address.';
    if ($prefDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $prefDate)) $errors[] = 'Please choose a valid demo date.';

    if (!$errors) {
        $stmt = db()->prepare(
            'INSERT INTO demo_bookings
             (student_name, parent_name, phone, whatsapp, email, city, course_id, preferred_batch, preferred_date, preferred_time, class_mode, message, status)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)'
        );
        $stmt->execute([
            $studentName, $parentName, $phone, $whatsapp, $email, $city, $courseId,
            $prefBatch, ($prefDate ?: null), $prefTime, $mode, $message, 'new'
        ]);
        header('Location: ' . url('thank-you.php?type=demo'));
        exit;
    }
}

include __DIR__ . '/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span><span>Free Demo Class</span></div>
    <h1>Book Your Free Demo Class</h1>
    <p>Meet our faculty, experience our teaching method and choose the right course before admission.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid" style="grid-template-columns:1.5fr 1fr;gap:30px;align-items:start">
      <div class="form-card reveal">
        <?php if ($errors): ?><div class="alert alert-error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
        <form method="post" action="<?= e(url('demo-booking.php')) ?>" data-lock>
          <?= csrf_field() ?>
          <div class="form-grid">
            <div class="form-group"><label>Student Name <span class="req">*</span></label><input class="form-control" type="text" name="student_name" value="<?= e($old['student_name'] ?? '') ?>" required></div>
            <div class="form-group"><label>Parent Name</label><input class="form-control" type="text" name="parent_name" value="<?= e($old['parent_name'] ?? '') ?>"></div>
            <div class="form-group"><label>Phone Number <span class="req">*</span></label><input class="form-control" type="tel" name="phone" value="<?= e($old['phone'] ?? '') ?>" required></div>
            <div class="form-group"><label>WhatsApp Number</label><input class="form-control" type="tel" name="whatsapp" value="<?= e($old['whatsapp'] ?? '') ?>"></div>
            <div class="form-group"><label>Email</label><input class="form-control" type="email" name="email" value="<?= e($old['email'] ?? '') ?>"></div>
            <div class="form-group"><label>City</label><input class="form-control" type="text" name="city" value="<?= e($old['city'] ?? '') ?>"></div>
            <div class="form-group"><label>Course Interested In</label>
              <select class="form-control" name="course_id">
                <option value="">Select a course</option>
                <?= course_options($old['course_id'] ?? $preCourse ?: null) ?>
              </select>
            </div>
            <div class="form-group"><label>Preferred Batch</label><input class="form-control" type="text" name="preferred_batch" placeholder="e.g. Morning / Weekend" value="<?= e($old['preferred_batch'] ?? '') ?>"></div>
            <div class="form-group"><label>Preferred Demo Date</label><input class="form-control" type="date" name="preferred_date" value="<?= e($old['preferred_date'] ?? '') ?>" min="<?= date('Y-m-d') ?>"></div>
            <div class="form-group"><label>Preferred Demo Time</label><input class="form-control" type="text" name="preferred_time" placeholder="e.g. 10:00 AM" value="<?= e($old['preferred_time'] ?? '') ?>"></div>
            <div class="form-group"><label>Mode</label>
              <select class="form-control" name="class_mode">
                <option value="Offline" <?= ($old['class_mode'] ?? '') === 'Offline' ? 'selected' : '' ?>>Offline</option>
                <option value="Online" <?= ($old['class_mode'] ?? '') === 'Online' ? 'selected' : '' ?>>Online</option>
              </select>
            </div>
            <div class="form-group full"><label>Message</label><textarea class="form-control" name="message" placeholder="Tell us anything specific you'd like to know"><?= e($old['message'] ?? '') ?></textarea></div>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Book My Free Demo Class</button>
        </form>
      </div>

      <aside class="reveal">
        <div class="card" style="padding:26px;background:var(--grad);color:#fff">
          <h3 style="color:#fff;margin-bottom:14px">Why Book A Demo?</h3>
          <ul style="display:grid;gap:12px">
            <?php foreach (['Meet your faculty in person','See our teaching methodology','Get a personalised course plan','Clear all your admission doubts','No cost, no obligation'] as $b): ?>
              <li style="display:flex;gap:10px;align-items:flex-start;color:rgba(255,255,255,.92);font-size:.92rem"><span style="color:#fff">✓</span><?= e($b) ?></li>
            <?php endforeach; ?>
          </ul>
          <a href="<?= e(whatsapp_link('Hi, I would like to book a free demo class.')) ?>" target="_blank" rel="noopener" class="btn btn-light btn-block" style="margin-top:18px">Prefer WhatsApp? Chat Now</a>
        </div>
        <div class="card" style="padding:22px;margin-top:18px">
          <h3 style="font-size:1.05rem;margin-bottom:10px">Need Help?</h3>
          <p style="font-size:.9rem;margin-bottom:12px">Call our admission desk and we'll guide you.</p>
          <a href="<?= e(tel_link()) ?>" class="btn btn-blue btn-block">Call <?= e(setting('phone_number')) ?></a>
        </div>
      </aside>
    </div>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
