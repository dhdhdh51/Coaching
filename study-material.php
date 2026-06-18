<?php
require_once __DIR__ . '/config.php';
$page_key = 'study-material';
$active   = 'study-material';

$errors = [];
$success = '';

// Handle enquiry-gated lead form (returns download link on success)
$unlockId = 0;
$unlockLink = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'material_lead') {
    require_csrf();
    $name  = clean($_POST['name'] ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $mid   = (int)($_POST['material_id'] ?? 0);

    if ($name === '') $errors[] = 'Please enter your name.';
    if (!is_valid_phone($phone)) $errors[] = 'Please enter a valid phone number.';
    if ($email !== '' && !is_valid_email($email)) $errors[] = 'Please enter a valid email address.';

    $material = $mid ? fetch_one('SELECT * FROM study_materials WHERE id = ? AND is_active = 1', [$mid]) : null;
    if (!$material) $errors[] = 'Requested material is not available.';

    if (!$errors) {
        // Save as an admission enquiry so admin can follow up
        $stmt = db()->prepare('INSERT INTO admission_enquiries (name, phone, email, message, status) VALUES (?,?,?,?,?)');
        $stmt->execute([$name, $phone, $email, 'Study material download request: ' . $material['title'], 'new']);
        $unlockId = $mid;
        $unlockLink = $material['external_link'] ?: asset_url($material['file_path']);
        $success = 'Thank you! Your download is ready below.';
    }
}

$materials = fetch_all('SELECT * FROM study_materials WHERE is_active = 1 ORDER BY category, id DESC');
$cats = fetch_all('SELECT DISTINCT category FROM study_materials WHERE is_active = 1 AND category <> "" ORDER BY category');
include __DIR__ . '/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span><span>Study Material</span></div>
    <h1>Study Material &amp; Resources</h1>
    <p>Download free notes, previous year papers, mock tests and current affairs capsules.</p>
  </div>
</section>

<section class="section">
  <div class="container" data-filterable>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($errors): ?><div class="alert alert-error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>

    <div class="filter-bar">
      <input type="search" placeholder="Search material..." data-filter-search aria-label="Search material">
      <select data-filter-key="category" aria-label="Filter by category">
        <option value="">All Categories</option>
        <?php foreach ($cats as $c): ?><option value="<?= e($c['category']) ?>"><?= e($c['category']) ?></option><?php endforeach; ?>
      </select>
    </div>

    <div class="grid g-3">
      <?php foreach ($materials as $m):
        $link = $m['external_link'] ?: asset_url($m['file_path']);
        $isEnquiry = $m['access_type'] === 'enquiry';
        $justUnlocked = ($unlockId === (int)$m['id']);
      ?>
      <div class="material-card reveal" data-filter-item data-category="<?= e($m['category']) ?>" data-search="<?= e($m['title'] . ' ' . $m['category'] . ' ' . $m['description']) ?>">
        <div class="mtop">
          <span class="micon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg></span>
          <div><h3><?= e($m['title']) ?></h3><span class="chip"><?= e($m['category']) ?></span> <?php if ($isEnquiry): ?><span class="chip alt">Enquiry Required</span><?php endif; ?></div>
        </div>
        <p><?= e($m['description']) ?></p>
        <?php if (!$isEnquiry || $justUnlocked): ?>
          <a href="<?= e($link ?: '#') ?>" <?= $link && $link !== '#' ? 'target="_blank" rel="noopener"' : '' ?> class="btn btn-blue btn-sm">Download Now</a>
        <?php else: ?>
          <details class="material-gate">
            <summary class="btn btn-outline btn-sm" style="list-style:none;cursor:pointer">Get Free Access</summary>
            <form method="post" action="<?= e(url('study-material.php#m' . $m['id'])) ?>" data-lock style="margin-top:14px;display:grid;gap:10px" id="m<?= (int)$m['id'] ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="material_lead">
              <input type="hidden" name="material_id" value="<?= (int)$m['id'] ?>">
              <input class="form-control" type="text" name="name" placeholder="Your Name" required>
              <input class="form-control" type="tel" name="phone" placeholder="Phone Number" required>
              <input class="form-control" type="email" name="email" placeholder="Email (optional)">
              <button type="submit" class="btn btn-primary btn-sm">Unlock Download</button>
            </form>
          </details>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <p data-filter-empty style="display:none;text-align:center;padding:40px;color:var(--c-muted)">No material matches your search.</p>
    <?php if (!$materials): ?><p style="text-align:center;padding:40px;color:var(--c-muted)">Study material will be uploaded soon.</p><?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
