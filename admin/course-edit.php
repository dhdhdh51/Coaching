<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'courses';
$admin_title = 'Edit Course';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$course = $id ? fetch_one('SELECT * FROM courses WHERE id=?', [$id]) : null;
if (!$course) { flash('Course not found.', 'error'); header('Location: ' . url('admin/courses.php')); exit; }

$categories  = fetch_all('SELECT * FROM course_categories ORDER BY sort_order, category_name');
$facultyList = fetch_all('SELECT id, name FROM faculty ORDER BY name');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $name = clean($_POST['course_name'] ?? '');
    if ($name === '') {
        flash('Course name is required.', 'error');
    } else {
        $slug = slugify($_POST['course_slug'] ?: $name);
        $base = $slug; $i = 1;
        while ($row = fetch_one('SELECT id FROM courses WHERE course_slug = ?', [$slug])) {
            if ((int)$row['id'] === $id) break;
            $slug = $base . '-' . (++$i);
        }

        $image = $course['course_image'];
        if (!empty($_FILES['course_image']['name'])) {
            $up = handle_upload('course_image', 'image');
            if ($up['ok']) {
                if ($image && is_file(UPLOAD_PATH . '/' . $image)) @unlink(UPLOAD_PATH . '/' . $image);
                $image = $up['file'];
            } else { flash('Image upload failed (' . $up['error'] . ').', 'error'); }
        }

        $stmt = db()->prepare(
            'UPDATE courses SET category_id=?, course_name=?, course_slug=?, course_image=?, short_description=?,
             full_description=?, duration=?, regular_fee=?, offer_fee=?, batch_type=?, course_mode=?, eligibility=?,
             syllabus=?, study_material_info=?, mock_test_info=?, faculty_id=?, is_featured=?, is_active=?,
             meta_title=?, meta_description=?, meta_keywords=?, schema_json=? WHERE id=?'
        );
        $stmt->execute([
            ((int)($_POST['category_id'] ?? 0)) ?: null, $name, $slug, $image,
            clean($_POST['short_description'] ?? ''), $_POST['full_description'] ?? '',
            clean($_POST['duration'] ?? ''),
            ($_POST['regular_fee'] !== '' ? (float)$_POST['regular_fee'] : null),
            ($_POST['offer_fee'] !== '' ? (float)$_POST['offer_fee'] : null),
            clean($_POST['batch_type'] ?? ''),
            in_array($_POST['course_mode'] ?? '', ['Offline','Online','Hybrid'], true) ? $_POST['course_mode'] : 'Offline',
            $_POST['eligibility'] ?? '', $_POST['syllabus'] ?? '', $_POST['study_material_info'] ?? '',
            $_POST['mock_test_info'] ?? '', ((int)($_POST['faculty_id'] ?? 0)) ?: null,
            isset($_POST['is_featured']) ? 1 : 0, isset($_POST['is_active']) ? 1 : 0,
            clean($_POST['meta_title'] ?? ''), clean($_POST['meta_description'] ?? ''),
            clean($_POST['meta_keywords'] ?? ''), $_POST['schema_json'] ?? '', $id,
        ]);
        flash('Course updated successfully.');
        header('Location: ' . url('admin/courses.php'));
        exit;
    }
    $course = array_merge($course, $_POST);
}

include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Edit Course</h1><p><a href="<?= e(url('admin/courses.php')) ?>">&larr; Back to courses</a></p></div>
<form method="post" action="<?= e(url('admin/course-edit.php?id=' . $id)) ?>" enctype="multipart/form-data" data-lock>
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= $id ?>">
  <?php include __DIR__ . '/includes/course-fields.php'; ?>
  <button type="submit" class="btn btn-primary">Update Course</button>
</form>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
