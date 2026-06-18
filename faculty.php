<?php
require_once __DIR__ . '/config.php';
$page_key = 'faculty';
$active   = 'faculty';

$faculty = fetch_all('SELECT * FROM faculty WHERE is_active = 1 ORDER BY id ASC');
$subjects = fetch_all('SELECT DISTINCT subject FROM faculty WHERE is_active = 1 AND subject <> "" ORDER BY subject');
include __DIR__ . '/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span><span>Faculty</span></div>
    <h1>Expert Faculty</h1>
    <p>Meet the experienced mentors who simplify tough concepts and keep you exam-ready.</p>
  </div>
</section>

<section class="section">
  <div class="container" data-filterable>
    <div class="filter-bar">
      <input type="search" placeholder="Search faculty..." data-filter-search aria-label="Search faculty">
      <select data-filter-key="subject" aria-label="Filter by subject">
        <option value="">All Subjects</option>
        <?php foreach ($subjects as $s): ?>
          <option value="<?= e($s['subject']) ?>"><?= e($s['subject']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="grid g-4">
      <?php foreach ($faculty as $f) echo render_faculty_card($f); ?>
    </div>
    <p data-filter-empty style="display:none;text-align:center;padding:40px;color:var(--c-muted)">No faculty match your search.</p>
    <?php if (!$faculty): ?><p style="text-align:center;padding:40px;color:var(--c-muted)">Faculty profiles will be added soon.</p><?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
