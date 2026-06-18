<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'dashboard';
$admin_title = 'Dashboard';

$stats = [
    'enq_total'   => count_rows('admission_enquiries'),
    'enq_new'     => count_rows('admission_enquiries', "status = 'new'"),
    'demo_total'  => count_rows('demo_bookings'),
    'demo_new'    => count_rows('demo_bookings', "status = 'new'"),
    'courses'     => count_rows('courses'),
    'faculty'     => count_rows('faculty'),
    'batches'     => count_rows('batches', 'is_active = 1'),
    'materials'   => count_rows('study_materials'),
    'posts'       => count_rows('blog_posts'),
];

$recentEnq = fetch_all('SELECT e.*, c.course_name FROM admission_enquiries e LEFT JOIN courses c ON c.id = e.course_id ORDER BY e.id DESC LIMIT 6');
$recentDemo = fetch_all('SELECT d.*, c.course_name FROM demo_bookings d LEFT JOIN courses c ON c.id = d.course_id ORDER BY d.id DESC LIMIT 6');

include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Welcome back, <?= e($_SESSION['admin_username']) ?> 👋</h1><p>Here's what's happening at <?= e(setting('institute_name')) ?> today.</p></div>

<div class="stat-grid">
  <div class="stat"><span class="ic o"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4zM22 6l-10 7L2 6"/></svg></span><div><b><?= $stats['enq_total'] ?></b><span>Admission Enquiries</span><?php if ($stats['enq_new']): ?> <span class="b orange"><?= $stats['enq_new'] ?> new</span><?php endif; ?></div></div>
  <div class="stat"><span class="ic b"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/></svg></span><div><b><?= $stats['demo_total'] ?></b><span>Demo Bookings</span><?php if ($stats['demo_new']): ?> <span class="b orange"><?= $stats['demo_new'] ?> new</span><?php endif; ?></div></div>
  <div class="stat"><span class="ic g"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/></svg></span><div><b><?= $stats['courses'] ?></b><span>Total Courses</span></div></div>
  <div class="stat"><span class="ic p"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/></svg></span><div><b><?= $stats['faculty'] ?></b><span>Faculty Members</span></div></div>
  <div class="stat"><span class="ic b"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4M16 2v4M3 10h18"/></svg></span><div><b><?= $stats['batches'] ?></b><span>Active Batches</span></div></div>
  <div class="stat"><span class="ic o"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg></span><div><b><?= $stats['materials'] ?></b><span>Study Materials</span></div></div>
  <div class="stat"><span class="ic g"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/></svg></span><div><b><?= $stats['posts'] ?></b><span>Blog Posts</span></div></div>
  <div class="stat"><span class="ic p"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 7h7l-5.5 4 2 7L12 16l-6.5 4 2-7L2 9h7z"/></svg></span><div><b><?= count_rows('results') ?></b><span>Results Listed</span></div></div>
</div>

<div class="card">
  <div class="card-head"><h3>Quick Actions</h3></div>
  <div class="card-body">
    <div class="quick-grid">
      <a href="<?= e(url('admin/course-add.php')) ?>" class="quick"><span class="qi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg></span><span>Add Course</span></a>
      <a href="<?= e(url('admin/faculty-add.php')) ?>" class="quick"><span class="qi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg></span><span>Add Faculty</span></a>
      <a href="<?= e(url('admin/result-add.php')) ?>" class="quick"><span class="qi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg></span><span>Add Result</span></a>
      <a href="<?= e(url('admin/blog-add.php')) ?>" class="quick"><span class="qi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg></span><span>Write Blog Post</span></a>
      <a href="<?= e(url('admin/settings.php')) ?>" class="quick"><span class="qi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19 12a7 7 0 0 0-.1-1l2-1.5-2-3.5-2.4 1a7 7 0 0 0-1.7-1L14.5 2h-4l-.3 2.5a7 7 0 0 0-1.7 1l-2.4-1-2 3.5 2 1.5a7 7 0 0 0 0 2l-2 1.5 2 3.5 2.4-1a7 7 0 0 0 1.7 1l.3 2.5h4l.3-2.5a7 7 0 0 0 1.7-1l2.4 1 2-3.5-2-1.5c.1-.3.1-.7.1-1z"/></svg></span><span>Site Settings</span></a>
      <a href="<?= e(url('admin/demo-bookings.php')) ?>" class="quick"><span class="qi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4M16 2v4M3 10h18"/></svg></span><span>Demo Bookings</span></a>
      <a href="<?= e(url('admin/admission-enquiries.php')) ?>" class="quick"><span class="qi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/></svg></span><span>Enquiries</span></a>
      <a href="<?= e(url('admin/seo-manager.php')) ?>" class="quick"><span class="qi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg></span><span>SEO Manager</span></a>
    </div>
  </div>
</div>

<div class="grid2">
  <div class="card">
    <div class="card-head"><h3>Recent Demo Bookings</h3><a href="<?= e(url('admin/demo-bookings.php')) ?>" class="btn btn-light btn-sm">View All</a></div>
    <div class="card-body" style="padding:0">
      <div class="tbl-wrap"><table class="dt">
        <thead><tr><th>Student</th><th>Phone</th><th>Course</th><th>Status</th></tr></thead>
        <tbody>
        <?php if (!$recentDemo): ?><tr><td colspan="4" class="empty">No demo bookings yet.</td></tr><?php endif; ?>
        <?php foreach ($recentDemo as $d): ?>
          <tr><td><strong><?= e($d['student_name']) ?></strong><br><span style="font-size:.78rem;color:var(--a-muted)"><?= e(fmt_date($d['created_at'])) ?></span></td>
          <td><?= e($d['phone']) ?></td><td><?= e($d['course_name'] ?? '-') ?></td>
          <td><span class="b <?= $d['status'] === 'new' ? 'orange' : 'blue' ?>"><?= e(ucfirst($d['status'])) ?></span></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h3>Recent Admission Enquiries</h3><a href="<?= e(url('admin/admission-enquiries.php')) ?>" class="btn btn-light btn-sm">View All</a></div>
    <div class="card-body" style="padding:0">
      <div class="tbl-wrap"><table class="dt">
        <thead><tr><th>Name</th><th>Phone</th><th>Course</th><th>Status</th></tr></thead>
        <tbody>
        <?php if (!$recentEnq): ?><tr><td colspan="4" class="empty">No enquiries yet.</td></tr><?php endif; ?>
        <?php foreach ($recentEnq as $en): ?>
          <tr><td><strong><?= e($en['name']) ?></strong><br><span style="font-size:.78rem;color:var(--a-muted)"><?= e(fmt_date($en['created_at'])) ?></span></td>
          <td><?= e($en['phone']) ?></td><td><?= e($en['course_name'] ?? '-') ?></td>
          <td><span class="b <?= $en['status'] === 'new' ? 'orange' : 'blue' ?>"><?= e(ucfirst(str_replace('_',' ',$en['status']))) ?></span></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
