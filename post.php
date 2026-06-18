<?php
require_once __DIR__ . '/config.php';

$slug = isset($_GET['slug']) ? clean($_GET['slug']) : '';
$post = $slug !== '' ? fetch_one(
    'SELECT * FROM blog_posts WHERE slug = ? AND status = "published" AND (published_at IS NULL OR published_at <= NOW()) LIMIT 1',
    [$slug]
) : null;

if (!$post) {
    http_response_code(404);
    $page_key = 'blog'; $active = 'blog';
    include __DIR__ . '/header.php';
    echo '<section class="section"><div class="container text-center" style="padding:60px 0"><h1>Article Not Found</h1><p>This article is not available.</p><a href="' . e(url('blog.php')) . '" class="btn btn-blue" style="margin-top:18px">Back to Blog</a></div></section>';
    include __DIR__ . '/footer.php';
    exit;
}

$page_key = 'blog';
$active   = 'blog';

$articleSchema = json_encode([
    '@context' => 'https://schema.org',
    '@type'    => 'BlogPosting',
    'headline' => $post['title'],
    'description' => $post['meta_description'] ?: mb_substr(strip_tags($post['content']), 0, 150),
    'author'   => ['@type' => 'Person', 'name' => $post['author'] ?: 'Admin'],
    'datePublished' => $post['published_at'] ?: $post['created_at'],
    'publisher' => ['@type' => 'Organization', 'name' => setting('institute_name')],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$seo_overrides = [
    'meta_title'       => $post['meta_title'] ?: ($post['title'] . ' | ' . setting('institute_name')),
    'meta_description' => $post['meta_description'] ?: mb_substr(strip_tags($post['content']), 0, 150),
    'meta_keywords'    => $post['meta_keywords'] ?: '',
    'canonical_url'    => $post['canonical_url'] ?: '',
    'og_image'         => asset_url($post['featured_image']),
    'schema_json'      => $post['schema_json'] ?: $articleSchema,
];

$related = fetch_all(
    'SELECT * FROM blog_posts WHERE status = "published" AND id <> ? ORDER BY published_at DESC LIMIT 3',
    [$post['id']]
);
$img = asset_url($post['featured_image']);
include __DIR__ . '/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span>
      <a href="<?= e(url('blog.php')) ?>">Blog</a><span class="sep">/</span><span><?= e($post['title']) ?></span>
    </div>
    <?php if ($post['category']): ?><span class="hero-badge"><?= e($post['category']) ?></span><?php endif; ?>
    <h1><?= e($post['title']) ?></h1>
    <p>By <?= e($post['author'] ?: 'Admin') ?> &middot; <?= e(fmt_date($post['published_at'] ?: $post['created_at'])) ?></p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:820px">
    <?php if ($img): ?><img src="<?= e($img) ?>" alt="<?= e($post['title']) ?>" style="border-radius:var(--radius);margin-bottom:26px;width:100%"><?php endif; ?>
    <div class="post-content"><?= $post['content'] ?></div>

    <div class="card" style="padding:24px;margin-top:34px;background:var(--grad);color:#fff;text-align:center">
      <h3 style="color:#fff;margin-bottom:8px">Want Expert Guidance For Your Exam?</h3>
      <p style="color:rgba(255,255,255,.9);margin-bottom:16px">Book a free demo class and start your preparation the right way.</p>
      <a href="<?= e(url('demo-booking.php')) ?>" class="btn btn-light">Book Free Demo</a>
    </div>
  </div>
</section>

<?php if ($related): ?>
<section class="section" style="background:#fff">
  <div class="container">
    <div class="section-head text-center"><span class="eyebrow">Keep Reading</span><h2>Related Articles</h2></div>
    <div class="grid g-3">
      <?php foreach ($related as $p):
        $rimg = asset_url($p['featured_image'], 'assets/images/course-default.svg'); ?>
        <article class="blog-card reveal">
          <a href="<?= e(post_url($p)) ?>" class="bimg"><img src="<?= e($rimg) ?>" alt="<?= e($p['title']) ?>" loading="lazy"></a>
          <div class="bbody">
            <?php if ($p['category']): ?><span class="bcat"><?= e($p['category']) ?></span><?php endif; ?>
            <h3><a href="<?= e(post_url($p)) ?>"><?= e($p['title']) ?></a></h3>
            <div class="bmeta"><?= e(fmt_date($p['published_at'] ?: $p['created_at'])) ?></div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/footer.php'; ?>
