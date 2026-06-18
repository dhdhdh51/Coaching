<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'faculty';
$admin_title = 'Edit Faculty';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$facrow = $id ? fetch_one('SELECT * FROM faculty WHERE id=?', [$id]) : null;
if (!$facrow) { flash('Faculty not found.', 'error'); header('Location: ' . url('admin/faculty.php')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $name = clean($_POST['name'] ?? '');
    if ($name === '') {
        flash('Name is required.', 'error');
        $facrow = array_merge($facrow, $_POST);
    } else {
        $photo = $facrow['photo'];
        if (!empty($_FILES['photo']['name'])) {
            $up = handle_upload('photo', 'image');
            if ($up['ok']) {
                if ($photo && is_file(UPLOAD_PATH . '/' . $photo)) @unlink(UPLOAD_PATH . '/' . $photo);
                $photo = $up['file'];
            } else { flash('Photo upload failed.', 'error'); }
        }
        db()->prepare('UPDATE faculty SET name=?, photo=?, subject=?, qualification=?, experience=?, bio=?, specialization=?, social_link=?, is_active=? WHERE id=?')
            ->execute([$name, $photo, clean($_POST['subject']??''), clean($_POST['qualification']??''), clean($_POST['experience']??''), $_POST['bio']??'', clean($_POST['specialization']??''), clean($_POST['social_link']??''), isset($_POST['is_active'])?1:0, $id]);
        flash('Faculty updated.');
        header('Location: ' . url('admin/faculty.php'));
        exit;
    }
}
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Edit Faculty</h1><p><a href="<?= e(url('admin/faculty.php')) ?>">&larr; Back to faculty</a></p></div>
<form method="post" action="<?= e(url('admin/faculty-edit.php?id=' . $id)) ?>" enctype="multipart/form-data" data-lock>
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= $id ?>">
  <?php include __DIR__ . '/includes/faculty-fields.php'; ?>
  <button type="submit" class="btn btn-primary">Update Faculty</button>
</form>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
