<?php
require_once __DIR__ . '/../config.php';
require_admin();
$admin_page = 'categories';
$admin_title = 'Course Categories';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id    = (int)($_POST['id'] ?? 0);
        $name  = clean($_POST['category_name'] ?? '');
        $slug  = slugify($_POST['category_slug'] ?: $name);
        $sort  = (int)($_POST['sort_order'] ?? 0);
        $active = isset($_POST['is_active']) ? 1 : 0;
        if ($name === '') {
            flash('Category name is required.', 'error');
        } elseif ($id) {
            db()->prepare('UPDATE course_categories SET category_name=?, category_slug=?, sort_order=?, is_active=? WHERE id=?')
                ->execute([$name, $slug, $sort, $active, $id]);
            flash('Category updated.');
        } else {
            db()->prepare('INSERT INTO course_categories (category_name, category_slug, sort_order, is_active) VALUES (?,?,?,?)')
                ->execute([$name, $slug, $sort, $active]);
            flash('Category added.');
        }
    } elseif ($action === 'delete') {
        db()->prepare('DELETE FROM course_categories WHERE id=?')->execute([(int)$_POST['id']]);
        flash('Category deleted.');
    }
    header('Location: ' . url('admin/categories.php'));
    exit;
}

$editId = (int)($_GET['edit'] ?? 0);
$edit = $editId ? fetch_one('SELECT * FROM course_categories WHERE id=?', [$editId]) : null;
$cats = fetch_all('SELECT c.*, (SELECT COUNT(*) FROM courses WHERE category_id=c.id) AS course_count FROM course_categories c ORDER BY sort_order, category_name');

include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Course Categories</h1><p>Organise your courses into categories for filtering.</p></div>

<div class="grid2">
  <div class="card">
    <div class="card-head"><h3><?= $edit ? 'Edit Category' : 'Add Category' ?></h3></div>
    <div class="card-body">
      <form method="post" action="<?= e(url('admin/categories.php')) ?>" data-lock>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="fg"><label>Category Name</label><input class="inp" name="category_name" value="<?= e($edit['category_name'] ?? '') ?>" required></div>
        <div class="fg"><label>Slug</label><input class="inp" name="category_slug" value="<?= e($edit['category_slug'] ?? '') ?>"><span class="hint">Leave blank to auto-generate.</span></div>
        <div class="form-row">
          <div class="fg"><label>Sort Order</label><input class="inp" type="number" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>"></div>
          <div class="fg"><label>Status</label><label class="hint"><input type="checkbox" name="is_active" value="1" <?= (!$edit || $edit['is_active']) ? 'checked' : '' ?>> Active</label></div>
        </div>
        <button type="submit" class="btn btn-primary"><?= $edit ? 'Update' : 'Add' ?> Category</button>
        <?php if ($edit): ?><a href="<?= e(url('admin/categories.php')) ?>" class="btn btn-light">Cancel</a><?php endif; ?>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h3>All Categories (<?= count($cats) ?>)</h3></div>
    <div class="card-body" style="padding:0">
      <div class="tbl-wrap"><table class="dt">
        <thead><tr><th>Name</th><th>Courses</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (!$cats): ?><tr><td colspan="4" class="empty">No categories yet.</td></tr><?php endif; ?>
        <?php foreach ($cats as $c): ?>
          <tr>
            <td><strong><?= e($c['category_name']) ?></strong><br><span style="font-size:.76rem;color:var(--a-muted)"><?= e($c['category_slug']) ?></span></td>
            <td><?= (int)$c['course_count'] ?></td>
            <td><span class="b <?= $c['is_active'] ? 'green' : 'gray' ?>"><?= $c['is_active'] ? 'Active' : 'Hidden' ?></span></td>
            <td class="actions-cell">
              <a href="<?= e(url('admin/categories.php?edit=' . $c['id'])) ?>" class="btn btn-light btn-sm">Edit</a>
              <form method="post" action="<?= e(url('admin/categories.php')) ?>" data-confirm="Delete this category?" style="display:inline">
                <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <button class="btn btn-danger btn-sm">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
