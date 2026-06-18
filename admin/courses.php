<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'courses';
$admin_title = 'Courses';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    require_csrf();
    $id = (int)$_POST['id'];
    $row = fetch_one('SELECT course_image FROM courses WHERE id=?', [$id]);
    db()->prepare('DELETE FROM courses WHERE id=?')->execute([$id]);
    if ($row && $row['course_image'] && is_file(UPLOAD_PATH . '/' . $row['course_image'])) {
        @unlink(UPLOAD_PATH . '/' . $row['course_image']);
    }
    flash('Course deleted.');
    header('Location: ' . url('admin/courses.php'));
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle') {
    require_csrf();
    db()->prepare('UPDATE courses SET is_active = 1 - is_active WHERE id=?')->execute([(int)$_POST['id']]);
    header('Location: ' . url('admin/courses.php'));
    exit;
}

$courses = fetch_all(
    'SELECT c.*, cc.category_name FROM courses c LEFT JOIN course_categories cc ON cc.id=c.category_id ORDER BY c.id DESC'
);
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
  <div><h1>Courses</h1><p>Manage all your course offerings.</p></div>
  <a href="<?= e(url('admin/course-add.php')) ?>" class="btn btn-accent">+ Add Course</a>
</div>

<div class="card">
  <div class="card-body" style="padding:0">
    <div class="tbl-wrap"><table class="dt">
      <thead><tr><th>Course</th><th>Category</th><th>Fee</th><th>Mode</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (!$courses): ?><tr><td colspan="7" class="empty">No courses yet. <a href="<?= e(url('admin/course-add.php')) ?>">Add your first course</a>.</td></tr><?php endif; ?>
      <?php foreach ($courses as $c): ?>
        <tr>
          <td style="display:flex;align-items:center;gap:10px"><img class="thumb" src="<?= e(asset_url($c['course_image'],'assets/images/course-default.svg')) ?>" alt=""><div><strong><?= e($c['course_name']) ?></strong><br><span style="font-size:.76rem;color:var(--a-muted)"><?= e($c['duration']) ?></span></div></td>
          <td><?= e($c['category_name'] ?? '-') ?></td>
          <td><?= $c['offer_fee'] ? money($c['offer_fee']) : ($c['regular_fee'] ? money($c['regular_fee']) : '-') ?></td>
          <td><span class="b blue"><?= e($c['course_mode']) ?></span></td>
          <td><?= $c['is_featured'] ? '<span class="b orange">Featured</span>' : '<span class="b gray">No</span>' ?></td>
          <td><span class="b <?= $c['is_active'] ? 'green' : 'gray' ?>"><?= $c['is_active'] ? 'Active' : 'Hidden' ?></span></td>
          <td class="actions-cell">
            <a href="<?= e(url('admin/course-edit.php?id=' . $c['id'])) ?>" class="btn btn-light btn-sm">Edit</a>
            <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn btn-light btn-sm"><?= $c['is_active'] ? 'Hide' : 'Show' ?></button></form>
            <form method="post" data-confirm="Delete this course permanently?" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
</div>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
