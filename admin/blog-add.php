<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'blog-manager';
$admin_title = 'Write Post';
$post = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $title = clean($_POST['title'] ?? '');
    if ($title === '') { flash('Title is required.', 'error'); $post = $_POST; }
    else {
        $slug = slugify($_POST['slug'] ?: $title);
        $base = $slug; $i = 1;
        while (fetch_one('SELECT id FROM blog_posts WHERE slug=?', [$slug])) { $slug = $base . '-' . (++$i); }
        $image = '';
        if (!empty($_FILES['featured_image']['name'])) {
            $up = handle_upload('featured_image', 'image');
            if ($up['ok']) $image = $up['file']; else flash('Image upload failed.', 'error');
        }
        $pub = ($_POST['published_at'] ?? '') ? date('Y-m-d H:i:s', strtotime($_POST['published_at'])) : date('Y-m-d H:i:s');
        $status = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';
        db()->prepare('INSERT INTO blog_posts (title, slug, category, author, featured_image, content, meta_title, meta_description, meta_keywords, canonical_url, schema_json, status, published_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([$title, $slug, clean($_POST['category']??''), clean($_POST['author']??'Admin'), $image, $_POST['content']??'', clean($_POST['meta_title']??''), clean($_POST['meta_description']??''), clean($_POST['meta_keywords']??''), clean($_POST['canonical_url']??''), $_POST['schema_json']??'', $status, $pub]);
        flash('Post created.');
        header('Location: ' . url('admin/blog-manager.php')); exit;
    }
}
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Write Post</h1><p><a href="<?= e(url('admin/blog-manager.php')) ?>">&larr; Back to blog</a></p></div>
<form method="post" action="<?= e(url('admin/blog-add.php')) ?>" enctype="multipart/form-data" data-lock>
  <?= csrf_field() ?>
  <?php include __DIR__ . '/includes/blog-fields.php'; ?>
  <button type="submit" class="btn btn-primary">Publish / Save Post</button>
</form>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
