<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'results';
$admin_title = 'Results';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $a = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    if ($a === 'delete') {
        $row = fetch_one('SELECT student_photo FROM results WHERE id=?', [$id]);
        db()->prepare('DELETE FROM results WHERE id=?')->execute([$id]);
        if ($row && $row['student_photo'] && is_file(UPLOAD_PATH . '/' . $row['student_photo'])) @unlink(UPLOAD_PATH . '/' . $row['student_photo']);
        flash('Result deleted.');
    } elseif ($a === 'toggle') { db()->prepare('UPDATE results SET is_active = 1 - is_active WHERE id=?')->execute([$id]); }
    header('Location: ' . url('admin/results.php')); exit;
}
$results = fetch_all('SELECT r.*, c.course_name FROM results r LEFT JOIN courses c ON c.id=r.course_id ORDER BY r.id DESC');
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
  <div><h1>Results</h1><p>Showcase student selections and achievements.</p></div>
  <a href="<?= e(url('admin/result-add.php')) ?>" class="btn btn-accent">+ Add Result</a>
</div>
<div class="card"><div class="card-body" style="padding:0"><div class="tbl-wrap"><table class="dt">
  <thead><tr><th>Student</th><th>Exam</th><th>Achievement</th><th>Year</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php if (!$results): ?><tr><td colspan="6" class="empty">No results yet.</td></tr><?php endif; ?>
  <?php foreach ($results as $r): ?>
    <tr>
      <td style="display:flex;align-items:center;gap:10px"><img class="thumb" style="border-radius:50%" src="<?= e(asset_url($r['student_photo'],'assets/images/course-default.svg')) ?>" alt=""><strong><?= e($r['student_name']) ?></strong></td>
      <td><?= e($r['exam_name']) ?></td><td><?= e($r['achievement']) ?></td><td><?= e($r['result_year']) ?></td>
      <td><span class="b <?= $r['is_active']?'green':'gray' ?>"><?= $r['is_active']?'Active':'Hidden' ?></span></td>
      <td class="actions-cell">
        <a href="<?= e(url('admin/result-edit.php?id=' . $r['id'])) ?>" class="btn btn-light btn-sm">Edit</a>
        <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-light btn-sm"><?= $r['is_active']?'Hide':'Show' ?></button></form>
        <form method="post" data-confirm="Delete this result?" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div></div></div>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
