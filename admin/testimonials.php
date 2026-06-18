<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'testimonials';
$admin_title = 'Testimonials';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $a = $_POST['action'] ?? '';
    if ($a === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = clean($_POST['student_name'] ?? '');
        $course = clean($_POST['course_name'] ?? '');
        $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
        $review = clean($_POST['review'] ?? '');
        $city = clean($_POST['city'] ?? '');
        $video = clean($_POST['video_url'] ?? '');
        $active = isset($_POST['is_active']) ? 1 : 0;
        if ($name === '') { flash('Student name is required.', 'error'); header('Location: ' . url('admin/testimonials.php')); exit; }
        $existing = $id ? fetch_one('SELECT photo FROM testimonials WHERE id=?', [$id]) : null;
        $photo = $existing['photo'] ?? '';
        if (!empty($_FILES['photo']['name'])) {
            $up = handle_upload('photo', 'image');
            if ($up['ok']) { if ($photo && is_file(UPLOAD_PATH . '/' . $photo)) @unlink(UPLOAD_PATH . '/' . $photo); $photo = $up['file']; }
            else flash('Photo upload failed.', 'error');
        }
        if ($id) {
            db()->prepare('UPDATE testimonials SET student_name=?, photo=?, course_name=?, rating=?, review=?, city=?, video_url=?, is_active=? WHERE id=?')->execute([$name, $photo, $course, $rating, $review, $city, $video, $active, $id]);
            flash('Testimonial updated.');
        } else {
            db()->prepare('INSERT INTO testimonials (student_name, photo, course_name, rating, review, city, video_url, is_active) VALUES (?,?,?,?,?,?,?,?)')->execute([$name, $photo, $course, $rating, $review, $city, $video, $active]);
            flash('Testimonial added.');
        }
    } elseif ($a === 'delete') {
        $id = (int)$_POST['id'];
        $row = fetch_one('SELECT photo FROM testimonials WHERE id=?', [$id]);
        db()->prepare('DELETE FROM testimonials WHERE id=?')->execute([$id]);
        if ($row && $row['photo'] && is_file(UPLOAD_PATH . '/' . $row['photo'])) @unlink(UPLOAD_PATH . '/' . $row['photo']);
        flash('Testimonial deleted.');
    }
    header('Location: ' . url('admin/testimonials.php')); exit;
}
$editId = (int)($_GET['edit'] ?? 0);
$edit = $editId ? fetch_one('SELECT * FROM testimonials WHERE id=?', [$editId]) : null;
$items = fetch_all('SELECT * FROM testimonials ORDER BY id DESC');
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Testimonials</h1><p>Manage student reviews shown on your website.</p></div>
<div class="grid2">
  <div class="card">
    <div class="card-head"><h3><?= $edit ? 'Edit Testimonial' : 'Add Testimonial' ?></h3></div>
    <div class="card-body">
      <form method="post" action="<?= e(url('admin/testimonials.php')) ?>" enctype="multipart/form-data" data-lock>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="form-row">
          <div class="fg"><label>Student Name</label><input class="inp" name="student_name" value="<?= e($edit['student_name'] ?? '') ?>" required></div>
          <div class="fg"><label>Course</label><input class="inp" name="course_name" value="<?= e($edit['course_name'] ?? '') ?>"></div>
          <div class="fg"><label>City</label><input class="inp" name="city" value="<?= e($edit['city'] ?? '') ?>"></div>
          <div class="fg"><label>Rating (1-5)</label><input class="inp" type="number" min="1" max="5" name="rating" value="<?= (int)($edit['rating'] ?? 5) ?>"></div>
          <div class="fg"><label>Video URL (optional)</label><input class="inp" name="video_url" value="<?= e($edit['video_url'] ?? '') ?>"></div>
          <div class="fg"><label>Photo</label><input class="inp" type="file" name="photo" accept="image/*"><?php if (!empty($edit['photo'])): ?><img class="img-preview" style="border-radius:50%" src="<?= e(asset_url($edit['photo'])) ?>"><?php endif; ?></div>
          <div class="fg full"><label>Review</label><textarea class="inp" name="review"><?= e($edit['review'] ?? '') ?></textarea></div>
          <div class="fg"><label class="hint"><input type="checkbox" name="is_active" value="1" <?= (!$edit || $edit['is_active'])?'checked':'' ?>> Active</label></div>
        </div>
        <button type="submit" class="btn btn-primary"><?= $edit ? 'Update' : 'Add' ?></button>
        <?php if ($edit): ?><a href="<?= e(url('admin/testimonials.php')) ?>" class="btn btn-light">Cancel</a><?php endif; ?>
      </form>
    </div>
  </div>
  <div class="card">
    <div class="card-head"><h3>All Testimonials (<?= count($items) ?>)</h3></div>
    <div class="card-body" style="padding:0"><div class="tbl-wrap"><table class="dt">
      <thead><tr><th>Student</th><th>Course</th><th>Rating</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (!$items): ?><tr><td colspan="5" class="empty">No testimonials yet.</td></tr><?php endif; ?>
      <?php foreach ($items as $t): ?>
        <tr>
          <td><strong><?= e($t['student_name']) ?></strong><br><span style="font-size:.76rem;color:var(--a-muted)"><?= e($t['city']) ?></span></td>
          <td><?= e($t['course_name']) ?></td>
          <td style="color:#ffb800"><?= str_repeat('★', (int)$t['rating']) ?></td>
          <td><span class="b <?= $t['is_active']?'green':'gray' ?>"><?= $t['is_active']?'Active':'Hidden' ?></span></td>
          <td class="actions-cell">
            <a href="<?= e(url('admin/testimonials.php?edit=' . $t['id'])) ?>" class="btn btn-light btn-sm">Edit</a>
            <form method="post" data-confirm="Delete?" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$t['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div></div>
  </div>
</div>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
