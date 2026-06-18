<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'faculty';
$admin_title = 'Faculty';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $a = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    if ($a === 'delete') {
        $row = fetch_one('SELECT photo FROM faculty WHERE id=?', [$id]);
        db()->prepare('DELETE FROM faculty WHERE id=?')->execute([$id]);
        if ($row && $row['photo'] && is_file(UPLOAD_PATH . '/' . $row['photo'])) @unlink(UPLOAD_PATH . '/' . $row['photo']);
        flash('Faculty deleted.');
    } elseif ($a === 'toggle') {
        db()->prepare('UPDATE faculty SET is_active = 1 - is_active WHERE id=?')->execute([$id]);
    }
    header('Location: ' . url('admin/faculty.php'));
    exit;
}
$faculty = fetch_all('SELECT * FROM faculty ORDER BY id DESC');
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
  <div><h1>Faculty</h1><p>Manage faculty profiles shown on the website.</p></div>
  <a href="<?= e(url('admin/faculty-add.php')) ?>" class="btn btn-accent">+ Add Faculty</a>
</div>
<div class="card"><div class="card-body" style="padding:0"><div class="tbl-wrap"><table class="dt">
  <thead><tr><th>Name</th><th>Subject</th><th>Experience</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php if (!$faculty): ?><tr><td colspan="5" class="empty">No faculty yet.</td></tr><?php endif; ?>
  <?php foreach ($faculty as $f): ?>
    <tr>
      <td style="display:flex;align-items:center;gap:10px"><img class="thumb" src="<?= e(asset_url($f['photo'],'assets/images/course-default.svg')) ?>" alt=""><strong><?= e($f['name']) ?></strong></td>
      <td><?= e($f['subject']) ?></td><td><?= e($f['experience']) ?></td>
      <td><span class="b <?= $f['is_active']?'green':'gray' ?>"><?= $f['is_active']?'Active':'Hidden' ?></span></td>
      <td class="actions-cell">
        <a href="<?= e(url('admin/faculty-edit.php?id=' . $f['id'])) ?>" class="btn btn-light btn-sm">Edit</a>
        <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$f['id'] ?>"><button class="btn btn-light btn-sm"><?= $f['is_active']?'Hide':'Show' ?></button></form>
        <form method="post" data-confirm="Delete this faculty member?" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$f['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div></div></div>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
