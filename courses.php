<?php
require_once __DIR__ . '/config.php';
$page_key = 'courses';
$active   = 'courses';

$courses = fetch_all(
    'SELECT c.*, cc.category_name, cc.category_slug FROM courses c
     LEFT JOIN course_categories cc ON cc.id = c.category_id
     WHERE c.is_active = 1 ORDER BY c.is_featured DESC, c.course_name ASC'
);
$categories = fetch_all('SELECT * FROM course_categories WHERE is_active = 1 ORDER BY sort_order, category_name');
include __DIR__ . '/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span><span>Courses</span></div>
    <h1>Our Courses</h1>
    <p>Explore exam-focused programs with expert faculty, structured study plans and regular mock tests.</p>
  </div>
</section>

<section class="section">
  <div class="container" data-filterable>
    <div class="filter-bar">
      <input type="search" placeholder="Search courses..." data-filter-search aria-label="Search courses">
      <select data-filter-key="category" aria-label="Filter by category">
        <option value="">All Categories</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= e($cat['category_slug']) ?>"><?= e($cat['category_name']) ?></option>
        <?php endforeach; ?>
      </select>
      <select data-filter-key="mode" aria-label="Filter by mode">
        <option value="">All Modes</option>
        <option value="Offline">Offline</option>
        <option value="Online">Online</option>
        <option value="Hybrid">Hybrid</option>
      </select>
    </div>

    <div class="grid g-3">
      <?php foreach ($courses as $c) echo render_course_card($c); ?>
    </div>
    <p data-filter-empty style="display:none;text-align:center;padding:40px;color:var(--c-muted)">No courses match your filters. Try a different search.</p>

    <?php if (!$courses): ?>
      <p style="text-align:center;padding:40px;color:var(--c-muted)">Courses will be added soon. Please check back later.</p>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
