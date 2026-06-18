<?php
require_once __DIR__ . '/config.php';
$page_key = 'blog';
$active   = 'blog';

$posts = fetch_all(
    'SELECT * FROM blog_posts WHERE status = "published" AND (published_at IS NULL OR published_at <= NOW())
     ORDER BY published_at DESC, id DESC'
);
$cats = fetch_all('SELECT DISTINCT category FROM blog_posts WHERE status = "published" AND category <> "" ORDER BY category');
include __DIR__ . '/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span><span>Blog</span></div>
    <h1>Blog &amp; Exam Updates</h1>
    <p>Exam tips, preparation strategies, notifications and current affairs.</p>
  </div>
</section>

<section class="section">
  <div class="container" data-filterable>
    <?php if ($cats): ?>
    <div class="filter-bar">
      <input type="search" placeholder="Search articles..." data-filter-search aria-label="Search blog">
      <select data-filter-key="category" aria-label="Filter by category">
        <option value="">All Categories</option>
        <?php foreach ($cats as $c): ?><option value="<?= e($c['category']) ?>"><?= e($c['category']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

    <div class="grid g-3">
      <?php foreach ($posts as $p):
        $img = asset_url($p['featured_image'], 'assets/images/course-default.svg'); ?>
        <article class="blog-card reveal" data-filter-item data-category="<?= e($p['category']) ?>" data-search="<?= e($p['title'] . ' ' . $p['category']) ?>">
          <a href="<?= e(post_url($p)) ?>" class="bimg"><img src="<?= e($img) ?>" alt="<?= e($p['title']) ?>" loading="lazy"></a>
          <div class="bbody">
            <?php if ($p['category']): ?><span class="bcat"><?= e($p['category']) ?></span><?php endif; ?>
            <h3><a href="<?= e(post_url($p)) ?>"><?= e($p['title']) ?></a></h3>
            <p style="font-size:.9rem"><?= e(mb_substr(trim(strip_tags($p['content'])), 0, 110)) ?>...</p>
            <div class="bmeta"><?= e($p['author'] ?: 'Admin') ?> &middot; <?= e(fmt_date($p['published_at'] ?: $p['created_at'])) ?></div>
            <a href="<?= e(post_url($p)) ?>" class="btn btn-outline btn-sm" style="margin-top:6px">Read Article</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <p data-filter-empty style="display:none;text-align:center;padding:40px;color:var(--c-muted)">No articles match your search.</p>
    <?php if (!$posts): ?><p style="text-align:center;padding:40px;color:var(--c-muted)">Articles will be published soon.</p><?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
