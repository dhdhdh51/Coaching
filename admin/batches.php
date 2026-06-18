<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'batches';
$admin_title = 'Batches';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $a = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    if ($a === 'delete') { db()->prepare('DELETE FROM batches WHERE id=?')->execute([$id]); flash('Batch deleted.'); }
    elseif ($a === 'toggle') { db()->prepare('UPDATE batches SET is_active = 1 - is_active WHERE id=?')->execute([$id]); }
    header('Location: ' . url('admin/batches.php')); exit;
}
$batches = fetch_all('SELECT b.*, c.course_name, f.name AS faculty_name FROM batches b LEFT JOIN courses c ON c.id=b.course_id LEFT JOIN faculty f ON f.id=b.faculty_id ORDER BY b.id DESC');
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
  <div><h1>Batches</h1><p>Manage your class schedule and timetable.</p></div>
  <a href="<?= e(url('admin/batch-add.php')) ?>" class="btn btn-accent">+ Add Batch</a>
</div>
<div class="card"><div class="card-body" style="padding:0"><div class="tbl-wrap"><table class="dt">
  <thead><tr><th>Batch</th><th>Course</th><th>Days / Time</th><th>Faculty</th><th>Seats</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php if (!$batches): ?><tr><td colspan="7" class="empty">No batches yet.</td></tr><?php endif; ?>
  <?php foreach ($batches as $b): ?>
    <tr>
      <td><strong><?= e($b['batch_name']) ?></strong><br><span class="b blue"><?= e($b['course_mode']) ?></span></td>
      <td><?= e($b['course_name'] ?? '-') ?></td>
      <td><?= e($b['class_days']) ?><br><span style="font-size:.78rem;color:var(--a-muted)"><?= e(fmt_date('2000-01-01 '.$b['start_time'],'g:i A')) ?> - <?= e(fmt_date('2000-01-01 '.$b['end_time'],'g:i A')) ?></span></td>
      <td><?= e($b['faculty_name'] ?? '-') ?></td>
      <td><?= (int)$b['available_seats'] ?></td>
      <td><span class="b <?= $b['is_active']?'green':'gray' ?>"><?= $b['is_active']?'Active':'Hidden' ?></span></td>
      <td class="actions-cell">
        <a href="<?= e(url('admin/batch-edit.php?id=' . $b['id'])) ?>" class="btn btn-light btn-sm">Edit</a>
        <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><button class="btn btn-light btn-sm"><?= $b['is_active']?'Hide':'Show' ?></button></form>
        <form method="post" data-confirm="Delete this batch?" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div></div></div>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
