<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'blog-manager';
$admin_title = 'Edit Post';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$post = $id ? fetch_one('SELECT * FROM blog_posts WHERE id=?', [$id]) : null;
if (!$post) { flash('Post not found.', 'error'); header('Location: ' . url('admin/blog-manager.php')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $title = clean($_POST['title'] ?? '');
    if ($title === '') { flash('Title is required.', 'error'); $post = array_merge($post, $_POST); }
    else {
        $slug = slugify($_POST['slug'] ?: $title);
        $base = $slug; $i = 1;
        while ($row = fetch_one('SELECT id FROM blog_posts WHERE slug=?', [$slug])) {
            if ((int)$row['id'] === $id) break;
            $slug = $base . '-' . (++$i);
        }
        $image = $post['featured_image'];
        if (!empty($_FILES['featured_image']['name'])) {
            $up = handle_upload('featured_image', 'image');
            if ($up['ok']) { if ($image && is_file(UPLOAD_PATH . '/' . $image)) @unlink(UPLOAD_PATH . '/' . $image); $image = $up['file']; }
            else flash('Image upload failed.', 'error');
        }
        $pub = ($_POST['published_at'] ?? '') ? date('Y-m-d H:i:s', strtotime($_POST['published_at'])) : $post['published_at'];
        $status = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';
        db()->prepare('UPDATE blog_posts SET title=?, slug=?, category=?, author=?, featured_image=?, content=?, meta_title=?, meta_description=?, meta_keywords=?, canonical_url=?, schema_json=?, status=?, published_at=? WHERE id=?')
            ->execute([$title, $slug, clean($_POST['category']??''), clean($_POST['author']??'Admin'), $image, $_POST['content']??'', clean($_POST['meta_title']??''), clean($_POST['meta_description']??''), clean($_POST['meta_keywords']??''), clean($_POST['canonical_url']??''), $_POST['schema_json']??'', $status, $pub, $id]);
        flash('Post updated.');
        header('Location: ' . url('admin/blog-manager.php')); exit;
    }
}
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Edit Post</h1><p><a href="<?= e(url('admin/blog-manager.php')) ?>">&larr; Back to blog</a></p></div>
<form method="post" action="<?= e(url('admin/blog-edit.php?id=' . $id)) ?>" enctype="multipart/form-data" data-lock>
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= $id ?>">
  <?php include __DIR__ . '/includes/blog-fields.php'; ?>
  <button type="submit" class="btn btn-primary">Update Post</button>
</form>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
