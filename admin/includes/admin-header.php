<?php
/**
 * admin-header.php - admin layout head + sidebar.
 * Expects: $admin_page (active key), $admin_title (string).
 * The including page MUST call require_admin() before output.
 */
if (!defined('APP_BOOTSTRAPPED')) { require_once __DIR__ . '/../../config.php'; }
if (!is_admin_logged_in()) { header('Location: ' . url('admin/login.php')); exit; }

$admin_page  = $admin_page ?? '';
$admin_title = $admin_title ?? 'Admin';
$instName = setting('institute_name', 'Coaching Centre');
$initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $instName), 0, 1) ?: 'C');

// Counts for sidebar badges
$newDemos = count_rows('demo_bookings', "status = 'new'");
$newEnq   = count_rows('admission_enquiries', "status = 'new'");

function a_active($k, $cur) { return $k === $cur ? 'active' : ''; }

$nav = [
    'Overview' => [
        ['dashboard', 'Dashboard', 'dashboard.php', 'M3 3h7v7H3zM14 3h7v7h-7zM14 14h7v7h-7zM3 14h7v7H3z'],
    ],
    'Content' => [
        ['courses', 'Courses', 'courses.php', 'M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z'],
        ['categories', 'Categories', 'categories.php', 'M3 3h7v7H3zM14 3h7v7h-7z'],
        ['faculty', 'Faculty', 'faculty.php', 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2'],
        ['batches', 'Batches', 'batches.php', 'M8 2v4M16 2v4M3 10h18'],
        ['results', 'Results', 'results.php', 'M12 2l3 7h7l-5.5 4 2 7L12 16'],
        ['testimonials', 'Testimonials', 'testimonials.php', 'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z'],
        ['gallery', 'Gallery', 'gallery.php', 'M3 3h18v18H3zM3 15l5-5 4 4 5-5 4 4'],
        ['study-materials', 'Study Material', 'study-materials.php', 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'],
        ['blog-manager', 'Blog', 'blog-manager.php', 'M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7'],
    ],
    'Leads' => [
        ['demo-bookings', 'Demo Bookings', 'demo-bookings.php', 'M8 2v4M16 2v4M3 10h18', $newDemos],
        ['admission-enquiries', 'Admission Enquiries', 'admission-enquiries.php', 'M4 4h16v16H4zM22 6l-10 7L2 6', $newEnq],
    ],
    'Settings' => [
        ['settings', 'Site Settings', 'settings.php', 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z'],
        ['seo-manager', 'SEO Manager', 'seo-manager.php', 'M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16zM21 21l-4.3-4.3'],
        ['change-password', 'Change Password', 'change-password.php', 'M19 11H5a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7a2 2 0 0 0-2-2zM7 11V7a5 5 0 0 1 10 0v4'],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title><?= e($admin_title) ?> &middot; Admin &middot; <?= e($instName) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body>
<div class="admin">
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <span class="lg"><?= e($initials) ?></span>
      <div><strong><?= e(mb_strimwidth($instName, 0, 18, '')) ?></strong><span>Admin Panel</span></div>
    </div>
    <nav>
      <?php foreach ($nav as $group => $items): ?>
        <div class="navlabel"><?= e($group) ?></div>
        <?php foreach ($items as $it):
          $count = $it[4] ?? 0; ?>
          <a href="<?= e(url('admin/' . $it[2])) ?>" class="<?= a_active($it[0], $admin_page) ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="<?= $it[3] ?>"/></svg>
            <?= e($it[1]) ?>
            <?php if ($count > 0): ?><span class="badge-count"><?= (int)$count ?></span><?php endif; ?>
          </a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>
  </aside>
  <div class="sb-overlay" id="sbOverlay"></div>

  <div class="main">
    <div class="topbar-admin">
      <button class="menu-btn" id="menuBtn" aria-label="Toggle menu"><span></span><span></span><span></span></button>
      <div style="font-weight:700;color:var(--a-primary)"><?= e($admin_title) ?></div>
      <div class="right">
        <a href="<?= e(url('index.php')) ?>" target="_blank">View Site &#8599;</a>
        <a href="<?= e(url('admin/logout.php')) ?>" class="btn btn-light btn-sm">Logout</a>
      </div>
    </div>
    <div class="content">
      <?php foreach (get_flashes() as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
      <?php endforeach; ?>
