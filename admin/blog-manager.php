<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'blog-manager';
$admin_title = 'Blog';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $a = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    if ($a === 'delete') {
        $row = fetch_one('SELECT featured_image FROM blog_posts WHERE id=?', [$id]);
        db()->prepare('DELETE FROM blog_posts WHERE id=?')->execute([$id]);
        if ($row && $row['featured_image'] && is_file(UPLOAD_PATH . '/' . $row['featured_image'])) @unlink(UPLOAD_PATH . '/' . $row['featured_image']);
        flash('Post deleted.');
    }
    header('Location: ' . url('admin/blog-manager.php')); exit;
}
$posts = fetch_all('SELECT * FROM blog_posts ORDER BY id DESC');
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
  <div><h1>Blog</h1><p>Write and manage blog posts and exam updates.</p></div>
  <a href="<?= e(url('admin/blog-add.php')) ?>" class="btn btn-accent">+ Write Post</a>
</div>
<div class="card"><div class="card-body" style="padding:0"><div class="tbl-wrap"><table class="dt">
  <thead><tr><th>Title</th><th>Category</th><th>Author</th><th>Status</th><th>Published</th><th>Actions</th></tr></thead>
  <tbody>
  <?php if (!$posts): ?><tr><td colspan="6" class="empty">No posts yet.</td></tr><?php endif; ?>
  <?php foreach ($posts as $p): ?>
    <tr>
      <td><strong><?= e($p['title']) ?></strong></td>
      <td><?= e($p['category']) ?></td><td><?= e($p['author']) ?></td>
      <td><span class="b <?= $p['status']==='published'?'green':'gray' ?>"><?= ucfirst($p['status']) ?></span></td>
      <td style="font-size:.82rem"><?= e(fmt_date($p['published_at'])) ?: '—' ?></td>
      <td class="actions-cell">
        <?php if ($p['status']==='published'): ?><a href="<?= e(post_url($p)) ?>" target="_blank" class="btn btn-light btn-sm">View</a><?php endif; ?>
        <a href="<?= e(url('admin/blog-edit.php?id=' . $p['id'])) ?>" class="btn btn-light btn-sm">Edit</a>
        <form method="post" data-confirm="Delete this post?" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div></div></div>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
