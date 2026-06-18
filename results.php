<?php
require_once __DIR__ . '/config.php';
$page_key = 'results';
$active   = 'results';

$results = fetch_all(
    'SELECT r.*, c.course_name FROM results r
     LEFT JOIN courses c ON c.id = r.course_id
     WHERE r.is_active = 1 ORDER BY r.result_year DESC, r.id DESC'
);
$years = fetch_all('SELECT DISTINCT result_year FROM results WHERE is_active = 1 AND result_year <> "" ORDER BY result_year DESC');
$exams = fetch_all('SELECT DISTINCT exam_name FROM results WHERE is_active = 1 AND exam_name <> "" ORDER BY exam_name');
include __DIR__ . '/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span><span>Results</span></div>
    <h1>Results &amp; Selections</h1>
    <p>Real students, real selections. Explore the achievements of our proud students.</p>
  </div>
</section>

<section class="section counters" style="padding:46px 0">
  <div class="container">
    <div class="counter-grid">
      <div class="counter"><div class="num"><span data-count="10000">0</span><span class="accent">+</span></div><div class="lbl">Students Trained</div></div>
      <div class="counter"><div class="num"><span data-count="500">0</span><span class="accent">+</span></div><div class="lbl">Selections</div></div>
      <div class="counter"><div class="num"><span data-count="15">0</span><span class="accent">+</span></div><div class="lbl">Years Experience</div></div>
      <div class="counter"><div class="num"><span data-count="<?= max(1, count_rows('results','is_active=1')) ?>">0</span><span class="accent">+</span></div><div class="lbl">Listed Results</div></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container" data-filterable>
    <div class="filter-bar">
      <input type="search" placeholder="Search by student or exam..." data-filter-search aria-label="Search results">
      <select data-filter-key="exam" aria-label="Filter by exam">
        <option value="">All Exams</option>
        <?php foreach ($exams as $ex): ?><option value="<?= e($ex['exam_name']) ?>"><?= e($ex['exam_name']) ?></option><?php endforeach; ?>
      </select>
      <select data-filter-key="year" aria-label="Filter by year">
        <option value="">All Years</option>
        <?php foreach ($years as $y): ?><option value="<?= e($y['result_year']) ?>"><?= e($y['result_year']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="grid g-3">
      <?php foreach ($results as $r) echo render_result_card($r); ?>
    </div>
    <p data-filter-empty style="display:none;text-align:center;padding:40px;color:var(--c-muted)">No results match your filters.</p>
    <?php if (!$results): ?><p style="text-align:center;padding:40px;color:var(--c-muted)">Results will be published soon.</p><?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
