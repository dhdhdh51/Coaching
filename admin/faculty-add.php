<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'faculty';
$admin_title = 'Add Faculty';
$facrow = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $name = clean($_POST['name'] ?? '');
    if ($name === '') {
        flash('Name is required.', 'error');
        $facrow = $_POST;
    } else {
        $photo = '';
        if (!empty($_FILES['photo']['name'])) {
            $up = handle_upload('photo', 'image');
            if ($up['ok']) $photo = $up['file']; else flash('Photo upload failed.', 'error');
        }
        db()->prepare('INSERT INTO faculty (name, photo, subject, qualification, experience, bio, specialization, social_link, is_active) VALUES (?,?,?,?,?,?,?,?,?)')
            ->execute([$name, $photo, clean($_POST['subject']??''), clean($_POST['qualification']??''), clean($_POST['experience']??''), $_POST['bio']??'', clean($_POST['specialization']??''), clean($_POST['social_link']??''), isset($_POST['is_active'])?1:0]);
        flash('Faculty added.');
        header('Location: ' . url('admin/faculty.php'));
        exit;
    }
}
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Add Faculty</h1><p><a href="<?= e(url('admin/faculty.php')) ?>">&larr; Back to faculty</a></p></div>
<form method="post" action="<?= e(url('admin/faculty-add.php')) ?>" enctype="multipart/form-data" data-lock>
  <?= csrf_field() ?>
  <?php include __DIR__ . '/includes/faculty-fields.php'; ?>
  <button type="submit" class="btn btn-primary">Save Faculty</button>
</form>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
