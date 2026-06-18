<?php
require_once __DIR__ . '/../config.php';
require_admin();

$statuses = ['new','contacted','confirmed','attended','converted','cancelled'];

// Build filter WHERE
$where = []; $params = [];
$q = clean($_GET['q'] ?? '');
$fStatus = $_GET['status'] ?? '';
$fFrom = $_GET['from'] ?? '';
$fTo = $_GET['to'] ?? '';
if ($q !== '') {
    $where[] = '(d.student_name LIKE ? OR d.phone LIKE ? OR d.city LIKE ? OR c.course_name LIKE ?)';
    $like = "%$q%"; array_push($params, $like, $like, $like, $like);
}
if (in_array($fStatus, $statuses, true)) { $where[] = 'd.status = ?'; $params[] = $fStatus; }
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $fFrom)) { $where[] = 'DATE(d.created_at) >= ?'; $params[] = $fFrom; }
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $fTo)) { $where[] = 'DATE(d.created_at) <= ?'; $params[] = $fTo; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// CSV export (before any output)
if (($_GET['export'] ?? '') === 'csv') {
    $rows = fetch_all("SELECT d.*, c.course_name FROM demo_bookings d LEFT JOIN courses c ON c.id=d.course_id $whereSql ORDER BY d.id DESC", $params);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="demo-bookings-' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID','Student','Parent','Phone','WhatsApp','Email','City','Course','Pref Batch','Pref Date','Pref Time','Mode','Status','Follow-up','Notes','Created']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['id'],$r['student_name'],$r['parent_name'],$r['phone'],$r['whatsapp'],$r['email'],$r['city'],$r['course_name'],$r['preferred_batch'],$r['preferred_date'],$r['preferred_time'],$r['class_mode'],$r['status'],$r['follow_up_date'],$r['notes'],$r['created_at']]);
    }
    fclose($out);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $a = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    if ($a === 'update') {
        $st = in_array($_POST['status'] ?? '', $statuses, true) ? $_POST['status'] : 'new';
        $notes = clean($_POST['notes'] ?? '');
        $fu = ($_POST['follow_up_date'] ?? '') ?: null;
        db()->prepare('UPDATE demo_bookings SET status=?, notes=?, follow_up_date=? WHERE id=?')->execute([$st, $notes, $fu, $id]);
        flash('Booking updated.');
    } elseif ($a === 'delete') {
        db()->prepare('DELETE FROM demo_bookings WHERE id=?')->execute([$id]);
        flash('Booking deleted.');
    }
    header('Location: ' . url('admin/demo-bookings.php')); exit;
}

$admin_page = 'demo-bookings';
$admin_title = 'Demo Bookings';
$bookings = fetch_all("SELECT d.*, c.course_name FROM demo_bookings d LEFT JOIN courses c ON c.id=d.course_id $whereSql ORDER BY d.id DESC", $params);

function status_badge($s) {
    $map = ['new'=>'orange','contacted'=>'blue','confirmed'=>'purple','attended'=>'blue','converted'=>'green','cancelled'=>'red'];
    return $map[$s] ?? 'gray';
}
include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
  <div><h1>Demo Bookings</h1><p>Manage and follow up on free demo class bookings.</p></div>
  <a href="<?= e(url('admin/demo-bookings.php?export=csv&' . http_build_query(['q'=>$q,'status'=>$fStatus,'from'=>$fFrom,'to'=>$fTo]))) ?>" class="btn btn-success">Export CSV</a>
</div>

<div class="card"><div class="card-body">
  <form method="get" class="filters">
    <input class="inp" type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, phone, city, course">
    <select class="inp" name="status"><option value="">All statuses</option><?php foreach ($statuses as $s): ?><option value="<?= $s ?>" <?= $fStatus===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select>
    <input class="inp" type="date" name="from" value="<?= e($fFrom) ?>" title="From date">
    <input class="inp" type="date" name="to" value="<?= e($fTo) ?>" title="To date">
    <button class="btn btn-primary btn-sm">Filter</button>
    <a href="<?= e(url('admin/demo-bookings.php')) ?>" class="btn btn-light btn-sm">Reset</a>
  </form>
</div></div>

<div class="card"><div class="card-body" style="padding:0"><div class="tbl-wrap"><table class="dt">
  <thead><tr><th>Student</th><th>Contact</th><th>Course</th><th>Preferred</th><th>Status</th><th>Action</th></tr></thead>
  <tbody>
  <?php if (!$bookings): ?><tr><td colspan="6" class="empty">No demo bookings found.</td></tr><?php endif; ?>
  <?php foreach ($bookings as $d): ?>
    <tr>
      <td><strong><?= e($d['student_name']) ?></strong><br><span style="font-size:.76rem;color:var(--a-muted)"><?= e($d['city']) ?> · <?= e(fmt_date($d['created_at'])) ?></span></td>
      <td><?= e($d['phone']) ?><?php if ($d['whatsapp']): ?><br><a href="<?= e('https://wa.me/' . preg_replace('/\D/','',$d['whatsapp'])) ?>" target="_blank" style="font-size:.78rem;color:#0a8a5f">WhatsApp</a><?php endif; ?></td>
      <td><?= e($d['course_name'] ?? '-') ?><br><span class="b gray"><?= e($d['class_mode']) ?></span></td>
      <td style="font-size:.82rem"><?= e(fmt_date($d['preferred_date'])) ?: '—' ?><br><?= e($d['preferred_time']) ?> <?= e($d['preferred_batch']) ?></td>
      <td><span class="b <?= status_badge($d['status']) ?>"><?= e(ucfirst($d['status'])) ?></span><?php if ($d['follow_up_date']): ?><br><span style="font-size:.72rem;color:var(--a-muted)">FU: <?= e(fmt_date($d['follow_up_date'])) ?></span><?php endif; ?></td>
      <td><button class="btn btn-light btn-sm" onclick="document.getElementById('row<?= (int)$d['id'] ?>').classList.toggle('hidden-row')">Manage</button></td>
    </tr>
    <tr id="row<?= (int)$d['id'] ?>" class="hidden-row">
      <td colspan="6" style="background:#fafbff">
        <?php if ($d['message']): ?><p style="font-size:.85rem;margin-bottom:10px"><strong>Message:</strong> <?= e($d['message']) ?></p><?php endif; ?>
        <form method="post" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
          <?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
          <div class="fg" style="margin:0"><label>Status</label><select class="inp" name="status"><?php foreach ($statuses as $s): ?><option value="<?= $s ?>" <?= $d['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></div>
          <div class="fg" style="margin:0"><label>Follow-up Date</label><input class="inp" type="date" name="follow_up_date" value="<?= e($d['follow_up_date']) ?>"></div>
          <div class="fg" style="margin:0;flex:1;min-width:200px"><label>Notes</label><input class="inp" name="notes" value="<?= e($d['notes']) ?>"></div>
          <button class="btn btn-primary btn-sm">Save</button>
        </form>
        <form method="post" data-confirm="Delete this booking?" style="margin-top:8px"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$d['id'] ?>"><button class="btn btn-danger btn-sm">Delete Booking</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div></div></div>
<style>.hidden-row{display:none}</style>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
