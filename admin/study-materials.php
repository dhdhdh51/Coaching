<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'study-materials';
$admin_title = 'Study Material';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $a = $_POST['action'] ?? '';
    if ($a === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $title = clean($_POST['title'] ?? '');
        $cat = clean($_POST['category'] ?? '');
        $desc = clean($_POST['description'] ?? '');
        $ext = clean($_POST['external_link'] ?? '');
        $access = ($_POST['access_type'] ?? 'free') === 'enquiry' ? 'enquiry' : 'free';
        $active = isset($_POST['is_active']) ? 1 : 0;

        if ($title === '') { flash('Title is required.', 'error'); header('Location: ' . url('admin/study-materials.php')); exit; }
        if ($ext !== '' && !is_valid_url($ext)) { flash('External link must be a valid URL.', 'error'); header('Location: ' . url('admin/study-materials.php')); exit; }

        $existing = $id ? fetch_one('SELECT file_path FROM study_materials WHERE id=?', [$id]) : null;
        $file = $existing['file_path'] ?? '';
        if (!empty($_FILES['pdf']['name'])) {
            $up = handle_upload('pdf', 'doc');
            if ($up['ok']) { if ($file && is_file(UPLOAD_PATH . '/' . $file)) @unlink(UPLOAD_PATH . '/' . $file); $file = $up['file']; }
            else flash('PDF upload failed (' . $up['error'] . ').', 'error');
        }

        if ($id) {
            db()->prepare('UPDATE study_materials SET title=?, category=?, description=?, file_path=?, external_link=?, access_type=?, is_active=? WHERE id=?')
                ->execute([$title, $cat, $desc, $file, $ext, $access, $active, $id]);
            flash('Material updated.');
        } else {
            db()->prepare('INSERT INTO study_materials (title, category, description, file_path, external_link, access_type, is_active) VALUES (?,?,?,?,?,?,?)')
                ->execute([$title, $cat, $desc, $file, $ext, $access, $active]);
            flash('Material added.');
        }
    } elseif ($a === 'delete') {
        $id = (int)$_POST['id'];
        $row = fetch_one('SELECT file_path FROM study_materials WHERE id=?', [$id]);
        db()->prepare('DELETE FROM study_materials WHERE id=?')->execute([$id]);
        if ($row && $row['file_path'] && is_file(UPLOAD_PATH . '/' . $row['file_path'])) @unlink(UPLOAD_PATH . '/' . $row['file_path']);
        flash('Material deleted.');
    }
    header('Location: ' . url('admin/study-materials.php')); exit;
}

$editId = (int)($_GET['edit'] ?? 0);
$edit = $editId ? fetch_one('SELECT * FROM study_materials WHERE id=?', [$editId]) : null;
$items = fetch_all('SELECT * FROM study_materials ORDER BY id DESC');
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Study Material</h1><p>Upload PDFs or link external resources. Mark them free or enquiry-required.</p></div>
<div class="grid2">
  <div class="card">
    <div class="card-head"><h3><?= $edit ? 'Edit Material' : 'Add Material' ?></h3></div>
    <div class="card-body">
      <form method="post" action="<?= e(url('admin/study-materials.php')) ?>" enctype="multipart/form-data" data-lock>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="fg"><label>Title</label><input class="inp" name="title" value="<?= e($edit['title'] ?? '') ?>" required></div>
        <div class="fg"><label>Category</label><input class="inp" name="category" value="<?= e($edit['category'] ?? '') ?>" placeholder="e.g. Free PDF Notes" list="matcats">
          <datalist id="matcats"><option>Free PDF Notes</option><option>Previous Year Papers</option><option>Mock Test PDFs</option><option>Current Affairs Notes</option><option>Practice Sets</option><option>Exam Syllabus</option></datalist>
        </div>
        <div class="fg"><label>Description</label><textarea class="inp" name="description"><?= e($edit['description'] ?? '') ?></textarea></div>
        <div class="fg"><label>Upload PDF</label><input class="inp" type="file" name="pdf" accept="application/pdf">
          <?php if (!empty($edit['file_path'])): ?><span class="hint">Current: <a href="<?= e(asset_url($edit['file_path'])) ?>" target="_blank">view file</a></span><?php endif; ?>
        </div>
        <div class="fg"><label>OR External Link</label><input class="inp" name="external_link" value="<?= e($edit['external_link'] ?? '') ?>" placeholder="https://..."></div>
        <div class="form-row">
          <div class="fg"><label>Access Type</label><select class="inp" name="access_type">
            <option value="free" <?= ($edit['access_type'] ?? '')==='free'?'selected':'' ?>>Free / Public</option>
            <option value="enquiry" <?= ($edit['access_type'] ?? '')==='enquiry'?'selected':'' ?>>Enquiry Required</option>
          </select></div>
          <div class="fg"><label>Status</label><label class="hint"><input type="checkbox" name="is_active" value="1" <?= (!$edit || $edit['is_active'])?'checked':'' ?>> Active</label></div>
        </div>
        <button type="submit" class="btn btn-primary"><?= $edit ? 'Update' : 'Add' ?></button>
        <?php if ($edit): ?><a href="<?= e(url('admin/study-materials.php')) ?>" class="btn btn-light">Cancel</a><?php endif; ?>
      </form>
    </div>
  </div>
  <div class="card">
    <div class="card-head"><h3>All Material (<?= count($items) ?>)</h3></div>
    <div class="card-body" style="padding:0"><div class="tbl-wrap"><table class="dt">
      <thead><tr><th>Title</th><th>Category</th><th>Access</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (!$items): ?><tr><td colspan="5" class="empty">No material yet.</td></tr><?php endif; ?>
      <?php foreach ($items as $m): ?>
        <tr>
          <td><strong><?= e($m['title']) ?></strong></td>
          <td><?= e($m['category']) ?></td>
          <td><span class="b <?= $m['access_type']==='enquiry'?'orange':'green' ?>"><?= $m['access_type']==='enquiry'?'Enquiry':'Free' ?></span></td>
          <td><span class="b <?= $m['is_active']?'green':'gray' ?>"><?= $m['is_active']?'Active':'Hidden' ?></span></td>
          <td class="actions-cell">
            <a href="<?= e(url('admin/study-materials.php?edit=' . $m['id'])) ?>" class="btn btn-light btn-sm">Edit</a>
            <form method="post" data-confirm="Delete this material?" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div></div>
  </div>
</div>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
