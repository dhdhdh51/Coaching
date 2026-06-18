<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'results';
$admin_title = 'Add Result';
$courses = fetch_all('SELECT id, course_name FROM courses ORDER BY course_name');
$result = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $name = clean($_POST['student_name'] ?? '');
    if ($name === '') { flash('Student name is required.', 'error'); $result = $_POST; }
    else {
        $photo = '';
        if (!empty($_FILES['student_photo']['name'])) {
            $up = handle_upload('student_photo', 'image');
            if ($up['ok']) $photo = $up['file']; else flash('Photo upload failed.', 'error');
        }
        db()->prepare('INSERT INTO results (student_name, student_photo, exam_name, achievement, course_id, result_year, description, is_active) VALUES (?,?,?,?,?,?,?,?)')
            ->execute([$name, $photo, clean($_POST['exam_name']??''), clean($_POST['achievement']??''), ((int)($_POST['course_id']??0))?:null, clean($_POST['result_year']??''), $_POST['description']??'', isset($_POST['is_active'])?1:0]);
        flash('Result added.');
        header('Location: ' . url('admin/results.php')); exit;
    }
}
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Add Result</h1><p><a href="<?= e(url('admin/results.php')) ?>">&larr; Back to results</a></p></div>
<form method="post" action="<?= e(url('admin/result-add.php')) ?>" enctype="multipart/form-data" data-lock>
  <?= csrf_field() ?>
  <?php include __DIR__ . '/includes/result-fields.php'; ?>
  <button type="submit" class="btn btn-primary">Save Result</button>
</form>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
