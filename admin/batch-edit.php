<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'batches';
$admin_title = 'Edit Batch';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$batch = $id ? fetch_one('SELECT * FROM batches WHERE id=?', [$id]) : null;
if (!$batch) { flash('Batch not found.', 'error'); header('Location: ' . url('admin/batches.php')); exit; }
$courses = fetch_all('SELECT id, course_name FROM courses ORDER BY course_name');
$facultyList = fetch_all('SELECT id, name FROM faculty ORDER BY name');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $name = clean($_POST['batch_name'] ?? '');
    if ($name === '') { flash('Batch name is required.', 'error'); $batch = array_merge($batch, $_POST); }
    else {
        db()->prepare('UPDATE batches SET course_id=?, faculty_id=?, batch_name=?, start_date=?, end_date=?, class_days=?, start_time=?, end_time=?, available_seats=?, course_mode=?, is_active=? WHERE id=?')
            ->execute([
                ((int)($_POST['course_id']??0))?:null, ((int)($_POST['faculty_id']??0))?:null, $name,
                ($_POST['start_date']?:null), ($_POST['end_date']?:null), clean($_POST['class_days']??''),
                ($_POST['start_time']?:null), ($_POST['end_time']?:null), (int)($_POST['available_seats']??0),
                in_array($_POST['course_mode']??'',['Offline','Online','Hybrid'],true)?$_POST['course_mode']:'Offline',
                isset($_POST['is_active'])?1:0, $id,
            ]);
        flash('Batch updated.');
        header('Location: ' . url('admin/batches.php')); exit;
    }
}
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Edit Batch</h1><p><a href="<?= e(url('admin/batches.php')) ?>">&larr; Back to batches</a></p></div>
<form method="post" action="<?= e(url('admin/batch-edit.php?id=' . $id)) ?>" data-lock>
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= $id ?>">
  <?php include __DIR__ . '/includes/batch-fields.php'; ?>
  <button type="submit" class="btn btn-primary">Update Batch</button>
</form>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
