<?php
/** sitemap.php - dynamically generated XML sitemap. */
require_once __DIR__ . '/config.php';

header('Content-Type: application/xml; charset=utf-8');

$urls = [];
$static = ['index.php','about.php','courses.php','faculty.php','results.php','batches.php',
           'study-material.php','gallery.php','testimonials.php','demo-booking.php','blog.php',
           'contact.php','privacy-policy.php','terms.php'];
foreach ($static as $s) {
    $loc = $s === 'index.php' ? url('') : url($s);
    $urls[] = ['loc' => $loc, 'priority' => $s === 'index.php' ? '1.0' : '0.8', 'lastmod' => date('Y-m-d')];
}

// Courses
try {
    foreach (fetch_all('SELECT course_slug, updated_at FROM courses WHERE is_active = 1') as $c) {
        $urls[] = ['loc' => url('course.php?slug=' . $c['course_slug']), 'priority' => '0.7', 'lastmod' => fmt_date($c['updated_at'], 'Y-m-d') ?: date('Y-m-d')];
    }
    foreach (fetch_all('SELECT slug, updated_at FROM blog_posts WHERE status = "published"') as $p) {
        $urls[] = ['loc' => url('post.php?slug=' . $p['slug']), 'priority' => '0.6', 'lastmod' => fmt_date($p['updated_at'], 'Y-m-d') ?: date('Y-m-d')];
    }
} catch (Throwable $e) {
    // DB not ready; static URLs still output
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
    echo '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
    echo '    <priority>' . $u['priority'] . "</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>';
