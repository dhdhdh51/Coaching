<?php
/**
 * header.php  -  shared site head + navigation.
 *
 * Each page should set before including:
 *   $page_key       (string)  e.g. 'home', 'courses'  -> SEO lookup key
 *   $seo_overrides  (array)    optional dynamic SEO (course/blog detail)
 *   $active         (string)   optional nav highlight key
 */
require_once __DIR__ . '/config.php';

$page_key      = $page_key ?? 'home';
$seo_overrides = $seo_overrides ?? [];
$active        = $active ?? $page_key;

$instName = setting('institute_name', 'Coaching Centre');
$tagline  = setting('tagline', '');
$logo     = asset_url(setting('logo'));
$favicon  = asset_url(setting('favicon'));
$initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $instName), 0, 1) ?: 'C');

$navItems = [
    'home'           => ['Home', url('index.php')],
    'about'          => ['About', url('about.php')],
    'courses'        => ['Courses', url('courses.php')],
    'faculty'        => ['Faculty', url('faculty.php')],
    'results'        => ['Results', url('results.php')],
    'batches'        => ['Batches', url('batches.php')],
    'study-material' => ['Study Material', url('study-material.php')],
    'blog'           => ['Blog', url('blog.php')],
    'contact'        => ['Contact', url('contact.php')],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?= render_seo($page_key, $seo_overrides) ?>
<?php if ($favicon): ?><link rel="icon" href="<?= e($favicon) ?>"><?php else: ?>
<link rel="icon" href="data:image/svg+xml,<?= rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" rx="22" fill="' . setting('primary_color','#0a1f44') . '"/><text x="50" y="68" font-size="58" font-family="Arial" font-weight="bold" fill="#fff" text-anchor="middle">' . $initials . '</text></svg>') ?>">
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
<style><?= theme_css_vars() ?></style>
<?= render_analytics() ?>
</head>
<body class="has-mobile-bar">

<!-- Top bar -->
<div class="topbar">
  <div class="container">
    <div class="tb-left">
      <a class="tb-item" href="<?= e(tel_link()) ?>">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        <?= e(setting('phone_number')) ?>
      </a>
      <span class="tb-item hide-sm">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z" opacity="0"/><path d="M22 6l-10 7L2 6"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg>
        <?= e(setting('email')) ?>
      </span>
      <span class="tb-item hide-sm">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
        <?= e(setting('business_hours')) ?>
      </span>
    </div>
    <div class="tb-social">
      <?php if ($l = setting('facebook_link')): ?><a href="<?= e($l) ?>" target="_blank" rel="noopener" aria-label="Facebook"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.5 9.9v-7H8v-2.9h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6v1.8H17l-.4 2.9h-2.3v7A10 10 0 0 0 22 12z"/></svg></a><?php endif; ?>
      <?php if ($l = setting('instagram_link')): ?><a href="<?= e($l) ?>" target="_blank" rel="noopener" aria-label="Instagram"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a><?php endif; ?>
      <?php if ($l = setting('youtube_link')): ?><a href="<?= e($l) ?>" target="_blank" rel="noopener" aria-label="YouTube"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M23 12s0-3.5-.4-5.1c-.2-.9-.9-1.6-1.8-1.8C19.2 4.7 12 4.7 12 4.7s-7.2 0-8.8.4c-.9.2-1.6.9-1.8 1.8C1 8.5 1 12 1 12s0 3.5.4 5.1c.2.9.9 1.6 1.8 1.8 1.6.4 8.8.4 8.8.4s7.2 0 8.8-.4c.9-.2 1.6-.9 1.8-1.8.4-1.6.4-5.1.4-5.1zM9.7 15.3V8.7l6.2 3.3-6.2 3.3z"/></svg></a><?php endif; ?>
    </div>
  </div>
</div>

<!-- Header -->
<header class="site-header">
  <div class="container">
    <nav class="nav" aria-label="Primary">
      <a class="brand" href="<?= e(url('index.php')) ?>">
        <?php if ($logo): ?>
          <img src="<?= e($logo) ?>" alt="<?= e($instName) ?> logo">
        <?php else: ?>
          <span class="brand-logo-fallback"><?= e($initials) ?></span>
        <?php endif; ?>
        <span class="brand-text">
          <strong><?= e($instName) ?></strong>
          <?php if ($tagline): ?><span><?= e($tagline) ?></span><?php endif; ?>
        </span>
      </a>

      <ul class="nav-menu" id="navMenu">
        <?php foreach ($navItems as $key => $it): ?>
          <li><a href="<?= e($it[1]) ?>" class="<?= $active === $key ? 'active' : '' ?>"><?= e($it[0]) ?></a></li>
        <?php endforeach; ?>
        <li style="margin-top:8px"><a href="<?= e(url('demo-booking.php')) ?>" class="btn btn-primary btn-block" style="color:#fff">Book Free Demo</a></li>
      </ul>

      <div class="nav-actions">
        <a href="<?= e(url('demo-booking.php')) ?>" class="btn btn-primary btn-sm" style="display:none">Book Demo</a>
        <a href="<?= e(url('demo-booking.php')) ?>" class="btn btn-primary btn-sm desktop-cta">Book Free Demo</a>
        <button class="hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false" aria-controls="navMenu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </nav>
  </div>
</header>
<div class="nav-overlay" id="navOverlay"></div>
<style>
.desktop-cta{display:inline-flex}
@media(max-width:860px){.desktop-cta{display:none}}
</style>

<main>
