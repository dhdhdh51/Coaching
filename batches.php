<?php
require_once __DIR__ . '/config.php';
$page_key = 'batches';
$active   = 'batches';

$batches = fetch_all(
    'SELECT b.*, c.course_name, f.name AS faculty_name FROM batches b
     LEFT JOIN courses c ON c.id = b.course_id
     LEFT JOIN faculty f ON f.id = b.faculty_id
     WHERE b.is_active = 1 ORDER BY b.start_date ASC, b.start_time ASC'
);
$courses = fetch_all('SELECT DISTINCT c.course_name FROM courses c JOIN batches b ON b.course_id = c.id WHERE b.is_active = 1 ORDER BY c.course_name');
$facList = fetch_all('SELECT DISTINCT f.name FROM faculty f JOIN batches b ON b.faculty_id = f.id WHERE b.is_active = 1 ORDER BY f.name');
include __DIR__ . '/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span><span>Batches & Timetable</span></div>
    <h1>Batches &amp; Timetable</h1>
    <p>Pick a batch that fits your routine. Seats are limited &mdash; reserve yours early.</p>
  </div>
</section>

<section class="section">
  <div class="container" data-filterable>
    <div class="filter-bar">
      <input type="search" placeholder="Search batches..." data-filter-search aria-label="Search batches">
      <select data-filter-key="course" aria-label="Filter by course">
        <option value="">All Courses</option>
        <?php foreach ($courses as $c): ?><option value="<?= e($c['course_name']) ?>"><?= e($c['course_name']) ?></option><?php endforeach; ?>
      </select>
      <select data-filter-key="mode" aria-label="Filter by mode">
        <option value="">All Modes</option>
        <option value="Offline">Offline</option><option value="Online">Online</option><option value="Hybrid">Hybrid</option>
      </select>
      <select data-filter-key="slot" aria-label="Filter by time">
        <option value="">All Timings</option>
        <option value="morning">Morning</option><option value="evening">Evening</option>
      </select>
      <select data-filter-key="faculty" aria-label="Filter by faculty">
        <option value="">All Faculty</option>
        <?php foreach ($facList as $f): ?><option value="<?= e($f['name']) ?>"><?= e($f['name']) ?></option><?php endforeach; ?>
      </select>
    </div>

    <div class="grid g-2">
      <?php foreach ($batches as $b):
        $startHour = (int)substr($b['start_time'] ?? '00', 0, 2);
        $slot = $startHour < 12 ? 'morning' : 'evening';
        $seats = (int)$b['available_seats'];
      ?>
      <div class="card reveal" data-filter-item
           data-course="<?= e($b['course_name']) ?>" data-mode="<?= e($b['course_mode']) ?>"
           data-slot="<?= $slot ?>" data-faculty="<?= e($b['faculty_name']) ?>"
           data-search="<?= e(($b['batch_name'] ?? '') . ' ' . ($b['course_name'] ?? '') . ' ' . ($b['faculty_name'] ?? '')) ?>"
           style="padding:22px">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;margin-bottom:12px">
          <div>
            <span class="chip alt"><?= e($b['course_name'] ?? 'Course') ?></span>
            <h3 style="font-size:1.18rem;margin-top:10px"><?= e($b['batch_name']) ?></h3>
          </div>
          <span class="badge <?= $seats > 0 ? 'green' : 'red' ?>"><?= $seats > 0 ? $seats . ' seats left' : 'Full' ?></span>
        </div>
        <ul style="display:grid;gap:9px;font-size:.9rem">
          <li style="display:flex;justify-content:space-between"><span class="muted">Days</span><strong style="color:var(--c-ink)"><?= e($b['class_days']) ?></strong></li>
          <li style="display:flex;justify-content:space-between"><span class="muted">Timing</span><strong style="color:var(--c-ink)"><?= e(fmt_date('2000-01-01 ' . $b['start_time'], 'g:i A')) ?> &ndash; <?= e(fmt_date('2000-01-01 ' . $b['end_time'], 'g:i A')) ?></strong></li>
          <li style="display:flex;justify-content:space-between"><span class="muted">Faculty</span><strong style="color:var(--c-ink)"><?= e($b['faculty_name'] ?? '-') ?></strong></li>
          <li style="display:flex;justify-content:space-between"><span class="muted">Mode</span><span class="badge blue"><?= e($b['course_mode']) ?></span></li>
          <li style="display:flex;justify-content:space-between"><span class="muted">Starts</span><strong style="color:var(--c-ink)"><?= e(fmt_date($b['start_date'])) ?: 'TBA' ?></strong></li>
        </ul>
        <a href="<?= e(url('demo-booking.php')) ?>" class="btn btn-primary btn-block btn-sm" style="margin-top:16px">Reserve Your Seat</a>
      </div>
      <?php endforeach; ?>
    </div>
    <p data-filter-empty style="display:none;text-align:center;padding:40px;color:var(--c-muted)">No batches match your filters.</p>
    <?php if (!$batches): ?><p style="text-align:center;padding:40px;color:var(--c-muted)">New batches will be announced soon.</p><?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
