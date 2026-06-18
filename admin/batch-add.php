<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'batches';
$admin_title = 'Add Batch';
$courses = fetch_all('SELECT id, course_name FROM courses ORDER BY course_name');
$facultyList = fetch_all('SELECT id, name FROM faculty ORDER BY name');
$batch = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $name = clean($_POST['batch_name'] ?? '');
    if ($name === '') { flash('Batch name is required.', 'error'); $batch = $_POST; }
    else {
        db()->prepare('INSERT INTO batches (course_id, faculty_id, batch_name, start_date, end_date, class_days, start_time, end_time, available_seats, course_mode, is_active) VALUES (?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([
                ((int)($_POST['course_id']??0))?:null, ((int)($_POST['faculty_id']??0))?:null, $name,
                ($_POST['start_date']?:null), ($_POST['end_date']?:null), clean($_POST['class_days']??''),
                ($_POST['start_time']?:null), ($_POST['end_time']?:null), (int)($_POST['available_seats']??0),
                in_array($_POST['course_mode']??'',['Offline','Online','Hybrid'],true)?$_POST['course_mode']:'Offline',
                isset($_POST['is_active'])?1:0,
            ]);
        flash('Batch added.');
        header('Location: ' . url('admin/batches.php')); exit;
    }
}
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Add Batch</h1><p><a href="<?= e(url('admin/batches.php')) ?>">&larr; Back to batches</a></p></div>
<form method="post" action="<?= e(url('admin/batch-add.php')) ?>" data-lock>
  <?= csrf_field() ?>
  <?php include __DIR__ . '/includes/batch-fields.php'; ?>
  <button type="submit" class="btn btn-primary">Save Batch</button>
</form>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
