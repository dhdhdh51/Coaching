<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'gallery';
$admin_title = 'Gallery';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $a = $_POST['action'] ?? '';
    if ($a === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $title = clean($_POST['title'] ?? '');
        $cat = clean($_POST['category'] ?? '');
        $sort = (int)($_POST['sort_order'] ?? 0);
        $active = isset($_POST['is_active']) ? 1 : 0;
        $existing = $id ? fetch_one('SELECT image FROM gallery WHERE id=?', [$id]) : null;
        $img = $existing['image'] ?? '';
        if (!empty($_FILES['image']['name'])) {
            $up = handle_upload('image', 'image');
            if ($up['ok']) { if ($img && is_file(UPLOAD_PATH . '/' . $img)) @unlink(UPLOAD_PATH . '/' . $img); $img = $up['file']; }
            else flash('Image upload failed.', 'error');
        }
        if (!$img) { flash('An image is required.', 'error'); header('Location: ' . url('admin/gallery.php')); exit; }
        if ($id) {
            db()->prepare('UPDATE gallery SET title=?, image=?, category=?, sort_order=?, is_active=? WHERE id=?')->execute([$title, $img, $cat, $sort, $active, $id]);
            flash('Gallery item updated.');
        } else {
            db()->prepare('INSERT INTO gallery (title, image, category, sort_order, is_active) VALUES (?,?,?,?,?)')->execute([$title, $img, $cat, $sort, $active]);
            flash('Image added to gallery.');
        }
    } elseif ($a === 'delete') {
        $id = (int)$_POST['id'];
        $row = fetch_one('SELECT image FROM gallery WHERE id=?', [$id]);
        db()->prepare('DELETE FROM gallery WHERE id=?')->execute([$id]);
        if ($row && $row['image'] && is_file(UPLOAD_PATH . '/' . $row['image'])) @unlink(UPLOAD_PATH . '/' . $row['image']);
        flash('Image deleted.');
    }
    header('Location: ' . url('admin/gallery.php')); exit;
}
$editId = (int)($_GET['edit'] ?? 0);
$edit = $editId ? fetch_one('SELECT * FROM gallery WHERE id=?', [$editId]) : null;
$items = fetch_all('SELECT * FROM gallery ORDER BY sort_order, id DESC');
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Gallery</h1><p>Add photos of classrooms, events, faculty and result celebrations.</p></div>
<div class="grid2">
  <div class="card">
    <div class="card-head"><h3><?= $edit ? 'Edit Image' : 'Add Image' ?></h3></div>
    <div class="card-body">
      <form method="post" action="<?= e(url('admin/gallery.php')) ?>" enctype="multipart/form-data" data-lock>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="fg"><label>Title</label><input class="inp" name="title" value="<?= e($edit['title'] ?? '') ?>"></div>
        <div class="fg"><label>Category</label><input class="inp" name="category" value="<?= e($edit['category'] ?? '') ?>" list="galcats">
          <datalist id="galcats"><option>Classroom</option><option>Faculty</option><option>Student Activities</option><option>Results Celebration</option><option>Seminar</option><option>Study Material</option><option>Events</option></datalist>
        </div>
        <div class="fg"><label>Image</label><input class="inp" type="file" name="image" accept="image/*" <?= $edit ? '' : 'required' ?>>
          <?php if (!empty($edit['image'])): ?><img class="img-preview" src="<?= e(asset_url($edit['image'])) ?>"><?php endif; ?>
        </div>
        <div class="fg"><label>Sort Order</label><input class="inp" type="number" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>"></div>
        <div class="fg"><label class="hint"><input type="checkbox" name="is_active" value="1" <?= (!$edit || $edit['is_active'])?'checked':'' ?>> Show in gallery</label></div>
        <button type="submit" class="btn btn-primary"><?= $edit ? 'Update' : 'Add' ?></button>
        <?php if ($edit): ?><a href="<?= e(url('admin/gallery.php')) ?>" class="btn btn-light">Cancel</a><?php endif; ?>
      </form>
    </div>
  </div>
  <div class="card">
    <div class="card-head"><h3>Gallery Items (<?= count($items) ?>)</h3></div>
    <div class="card-body">
      <?php if (!$items): ?><p class="empty">No images yet.</p><?php endif; ?>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:12px">
        <?php foreach ($items as $g): ?>
          <div style="border:1px solid var(--a-line);border-radius:10px;overflow:hidden;position:relative">
            <img src="<?= e(asset_url($g['image'])) ?>" alt="" style="width:100%;height:90px;object-fit:cover">
            <div style="padding:7px;font-size:.75rem"><strong><?= e($g['category'] ?: 'Uncategorised') ?></strong><?php if (!$g['is_active']): ?> <span class="b gray">Hidden</span><?php endif; ?></div>
            <div style="display:flex;gap:4px;padding:0 7px 7px">
              <a href="<?= e(url('admin/gallery.php?edit=' . $g['id'])) ?>" class="btn btn-light btn-sm" style="flex:1;justify-content:center">Edit</a>
              <form method="post" data-confirm="Delete?" style="flex:1"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$g['id'] ?>"><button class="btn btn-danger btn-sm btn-block">Del</button></form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
