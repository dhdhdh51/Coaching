<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'seo-manager';
$admin_title = 'SEO Manager';

$fields = ['meta_title','meta_description','meta_keywords','slug','canonical_url','robots_meta',
           'og_title','og_description','og_image','twitter_title','twitter_description','twitter_image',
           'schema_json','focus_keyword','custom_header_scripts','custom_footer_scripts'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $pageKey = clean($_POST['page_key'] ?? '');
    $row = fetch_one('SELECT id FROM seo_settings WHERE page_key = ?', [$pageKey]);
    if ($row) {
        $set = [];
        $params = [];
        foreach ($fields as $f) {
            $set[] = "`$f` = ?";
            $params[] = trim((string)($_POST[$f] ?? ''));
        }
        $params[] = $pageKey;
        $sql = 'UPDATE seo_settings SET ' . implode(', ', $set) . ' WHERE page_key = ?';
        db()->prepare($sql)->execute($params);
        flash('SEO settings saved for "' . $pageKey . '".');
    } else {
        flash('Page not found.', 'error');
    }
    header('Location: ' . url('admin/seo-manager.php?page=' . urlencode($pageKey)));
    exit;
}

$pages = fetch_all('SELECT page_key, page_name FROM seo_settings ORDER BY id');
$current = $_GET['page'] ?? ($pages[0]['page_key'] ?? '');
$seo = fetch_one('SELECT * FROM seo_settings WHERE page_key = ?', [$current]) ?: [];
function gv($a, $k) { return $a[$k] ?? ''; }

include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>SEO Manager</h1><p>Control meta tags, social cards, schema and custom scripts per page.</p></div>

<div class="filters">
  <form method="get" action="<?= e(url('admin/seo-manager.php')) ?>">
    <label style="align-self:center;font-weight:600">Select Page:</label>
    <select class="inp" name="page" onchange="this.form.submit()">
      <?php foreach ($pages as $p): ?>
        <option value="<?= e($p['page_key']) ?>" <?= $p['page_key'] === $current ? 'selected' : '' ?>><?= e($p['page_name']) ?></option>
      <?php endforeach; ?>
    </select>
    <noscript><button class="btn btn-light btn-sm">Load</button></noscript>
  </form>
</div>

<form method="post" action="<?= e(url('admin/seo-manager.php')) ?>" data-lock>
  <?= csrf_field() ?>
  <input type="hidden" name="page_key" value="<?= e($current) ?>">

  <div class="card">
    <div class="card-head"><h3>Basic Meta &mdash; <?= e(gv($seo,'page_name')) ?></h3></div>
    <div class="card-body">
      <div class="fg"><label>Meta Title</label><input class="inp" name="meta_title" value="<?= e(gv($seo,'meta_title')) ?>"></div>
      <div class="fg"><label>Meta Description</label><textarea class="inp" name="meta_description"><?= e(gv($seo,'meta_description')) ?></textarea></div>
      <div class="form-row">
        <div class="fg"><label>Meta Keywords</label><input class="inp" name="meta_keywords" value="<?= e(gv($seo,'meta_keywords')) ?>"></div>
        <div class="fg"><label>Focus Keyword</label><input class="inp" name="focus_keyword" value="<?= e(gv($seo,'focus_keyword')) ?>"></div>
        <div class="fg"><label>Slug</label><input class="inp" name="slug" value="<?= e(gv($seo,'slug')) ?>"></div>
        <div class="fg"><label>Canonical URL</label><input class="inp" name="canonical_url" value="<?= e(gv($seo,'canonical_url')) ?>"></div>
        <div class="fg"><label>Robots Meta</label><input class="inp" name="robots_meta" value="<?= e(gv($seo,'robots_meta') ?: 'index, follow') ?>"></div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h3>Open Graph &amp; Twitter</h3></div>
    <div class="card-body">
      <div class="form-row">
        <div class="fg"><label>OG Title</label><input class="inp" name="og_title" value="<?= e(gv($seo,'og_title')) ?>"></div>
        <div class="fg"><label>OG Image URL</label><input class="inp" name="og_image" value="<?= e(gv($seo,'og_image')) ?>"></div>
        <div class="fg full"><label>OG Description</label><textarea class="inp" name="og_description"><?= e(gv($seo,'og_description')) ?></textarea></div>
        <div class="fg"><label>Twitter Title</label><input class="inp" name="twitter_title" value="<?= e(gv($seo,'twitter_title')) ?>"></div>
        <div class="fg"><label>Twitter Image URL</label><input class="inp" name="twitter_image" value="<?= e(gv($seo,'twitter_image')) ?>"></div>
        <div class="fg full"><label>Twitter Description</label><textarea class="inp" name="twitter_description"><?= e(gv($seo,'twitter_description')) ?></textarea></div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h3>Schema &amp; Custom Scripts</h3></div>
    <div class="card-body">
      <div class="fg"><label>Schema JSON-LD</label><textarea class="inp" name="schema_json" rows="4" style="font-family:monospace"><?= e(gv($seo,'schema_json')) ?></textarea><span class="hint">Paste valid JSON-LD (without the &lt;script&gt; tag).</span></div>
      <div class="form-row">
        <div class="fg"><label>Custom Header Scripts</label><textarea class="inp" name="custom_header_scripts" style="font-family:monospace"><?= e(gv($seo,'custom_header_scripts')) ?></textarea></div>
        <div class="fg"><label>Custom Footer Scripts</label><textarea class="inp" name="custom_footer_scripts" style="font-family:monospace"><?= e(gv($seo,'custom_footer_scripts')) ?></textarea></div>
      </div>
    </div>
  </div>

  <button type="submit" class="btn btn-primary">Save SEO Settings</button>
</form>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
