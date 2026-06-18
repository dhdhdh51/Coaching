<?php
require_once __DIR__ . '/config.php';
$page_key = 'gallery';
$active   = 'gallery';

$images = fetch_all('SELECT * FROM gallery WHERE is_active = 1 ORDER BY sort_order ASC, id DESC');
$cats = fetch_all('SELECT DISTINCT category FROM gallery WHERE is_active = 1 AND category <> "" ORDER BY category');
include __DIR__ . '/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a><span class="sep">/</span><span>Gallery</span></div>
    <h1>Gallery</h1>
    <p>A glimpse of our classrooms, events, faculty and proud result celebrations.</p>
  </div>
</section>

<section class="section">
  <div class="container" data-filterable>
    <?php if ($cats): ?>
    <div class="filter-bar">
      <input type="search" placeholder="Search gallery..." data-filter-search aria-label="Search gallery">
      <select data-filter-key="category" aria-label="Filter by category">
        <option value="">All Categories</option>
        <?php foreach ($cats as $c): ?><option value="<?= e($c['category']) ?>"><?= e($c['category']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <?php endif; ?>

    <div class="gallery-grid">
      <?php foreach ($images as $g): ?>
        <a href="<?= e(asset_url($g['image'])) ?>" target="_blank" rel="noopener" class="gitem" data-filter-item data-category="<?= e($g['category']) ?>" data-search="<?= e($g['title'] . ' ' . $g['category']) ?>">
          <img src="<?= e(asset_url($g['image'])) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
          <?php if ($g['title']): ?><span class="gcap"><?= e($g['title']) ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
    <p data-filter-empty style="display:none;text-align:center;padding:40px;color:var(--c-muted)">No photos match your search.</p>
    <?php if (!$images): ?><p style="text-align:center;padding:40px;color:var(--c-muted)">Photos will be added to the gallery soon.</p><?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
