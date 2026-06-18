<?php
require_once __DIR__ . '/../config.php';
require_admin();

$statuses = ['new','contacted','interested','follow_up','admitted','not_interested'];

$where = []; $params = [];
$q = clean($_GET['q'] ?? '');
$fStatus = $_GET['status'] ?? '';
$fCourse = (int)($_GET['course'] ?? 0);
if ($q !== '') {
    $where[] = '(e.name LIKE ? OR e.phone LIKE ? OR e.city LIKE ? OR e.email LIKE ?)';
    $like = "%$q%"; array_push($params, $like, $like, $like, $like);
}
if (in_array($fStatus, $statuses, true)) { $where[] = 'e.status = ?'; $params[] = $fStatus; }
if ($fCourse) { $where[] = 'e.course_id = ?'; $params[] = $fCourse; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

if (($_GET['export'] ?? '') === 'csv') {
    $rows = fetch_all("SELECT e.*, c.course_name FROM admission_enquiries e LEFT JOIN courses c ON c.id=e.course_id $whereSql ORDER BY e.id DESC", $params);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="enquiries-' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID','Name','Phone','Email','City','Course','Message','Status','Follow-up','Notes','Created']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['id'],$r['name'],$r['phone'],$r['email'],$r['city'],$r['course_name'],$r['message'],$r['status'],$r['follow_up_date'],$r['notes'],$r['created_at']]);
    }
    fclose($out);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $a = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    if ($a === 'update') {
        $st = in_array($_POST['status'] ?? '', $statuses, true) ? $_POST['status'] : 'new';
        db()->prepare('UPDATE admission_enquiries SET status=?, notes=?, follow_up_date=? WHERE id=?')
            ->execute([$st, clean($_POST['notes'] ?? ''), (($_POST['follow_up_date'] ?? '') ?: null), $id]);
        flash('Enquiry updated.');
    } elseif ($a === 'delete') {
        db()->prepare('DELETE FROM admission_enquiries WHERE id=?')->execute([$id]);
        flash('Enquiry deleted.');
    }
    header('Location: ' . url('admin/admission-enquiries.php')); exit;
}

$admin_page = 'admission-enquiries';
$admin_title = 'Admission Enquiries';
$enquiries = fetch_all("SELECT e.*, c.course_name FROM admission_enquiries e LEFT JOIN courses c ON c.id=e.course_id $whereSql ORDER BY e.id DESC", $params);
$courses = fetch_all('SELECT id, course_name FROM courses ORDER BY course_name');

function enq_badge($s) {
    $map = ['new'=>'orange','contacted'=>'blue','interested'=>'purple','follow_up'=>'blue','admitted'=>'green','not_interested'=>'red'];
    return $map[$s] ?? 'gray';
}
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
  <div><h1>Admission Enquiries</h1><p>Track and follow up on admission enquiries.</p></div>
  <a href="<?= e(url('admin/admission-enquiries.php?export=csv&' . http_build_query(['q'=>$q,'status'=>$fStatus,'course'=>$fCourse]))) ?>" class="btn btn-success">Export CSV</a>
</div>

<div class="card"><div class="card-body">
  <form method="get" class="filters">
    <input class="inp" type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, phone, email, city">
    <select class="inp" name="status"><option value="">All statuses</option><?php foreach ($statuses as $s): ?><option value="<?= $s ?>" <?= $fStatus===$s?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option><?php endforeach; ?></select>
    <select class="inp" name="course"><option value="">All courses</option><?php foreach ($courses as $c): ?><option value="<?= (int)$c['id'] ?>" <?= $fCourse===(int)$c['id']?'selected':'' ?>><?= e($c['course_name']) ?></option><?php endforeach; ?></select>
    <button class="btn btn-primary btn-sm">Filter</button>
    <a href="<?= e(url('admin/admission-enquiries.php')) ?>" class="btn btn-light btn-sm">Reset</a>
  </form>
</div></div>

<div class="card"><div class="card-body" style="padding:0"><div class="tbl-wrap"><table class="dt">
  <thead><tr><th>Name</th><th>Contact</th><th>Course</th><th>Status</th><th>Action</th></tr></thead>
  <tbody>
  <?php if (!$enquiries): ?><tr><td colspan="5" class="empty">No enquiries found.</td></tr><?php endif; ?>
  <?php foreach ($enquiries as $en): ?>
    <tr>
      <td><strong><?= e($en['name']) ?></strong><br><span style="font-size:.76rem;color:var(--a-muted)"><?= e($en['city']) ?> · <?= e(fmt_date($en['created_at'])) ?></span></td>
      <td><?= e($en['phone']) ?><?php if ($en['email']): ?><br><span style="font-size:.76rem;color:var(--a-muted)"><?= e($en['email']) ?></span><?php endif; ?></td>
      <td><?= e($en['course_name'] ?? '-') ?></td>
      <td><span class="b <?= enq_badge($en['status']) ?>"><?= e(ucfirst(str_replace('_',' ',$en['status']))) ?></span><?php if ($en['follow_up_date']): ?><br><span style="font-size:.72rem;color:var(--a-muted)">FU: <?= e(fmt_date($en['follow_up_date'])) ?></span><?php endif; ?></td>
      <td><button class="btn btn-light btn-sm" onclick="document.getElementById('erow<?= (int)$en['id'] ?>').classList.toggle('hidden-row')">Manage</button></td>
    </tr>
    <tr id="erow<?= (int)$en['id'] ?>" class="hidden-row">
      <td colspan="5" style="background:#fafbff">
        <?php if ($en['message']): ?><p style="font-size:.85rem;margin-bottom:10px"><strong>Message:</strong> <?= e($en['message']) ?></p><?php endif; ?>
        <form method="post" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
          <?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= (int)$en['id'] ?>">
          <div class="fg" style="margin:0"><label>Status</label><select class="inp" name="status"><?php foreach ($statuses as $s): ?><option value="<?= $s ?>" <?= $en['status']===$s?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option><?php endforeach; ?></select></div>
          <div class="fg" style="margin:0"><label>Follow-up Date</label><input class="inp" type="date" name="follow_up_date" value="<?= e($en['follow_up_date']) ?>"></div>
          <div class="fg" style="margin:0;flex:1;min-width:200px"><label>Notes</label><input class="inp" name="notes" value="<?= e($en['notes']) ?>"></div>
          <button class="btn btn-primary btn-sm">Save</button>
        </form>
        <form method="post" data-confirm="Delete this enquiry?" style="margin-top:8px"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$en['id'] ?>"><button class="btn btn-danger btn-sm">Delete Enquiry</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div></div></div>
<style>.hidden-row{display:none}</style>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
