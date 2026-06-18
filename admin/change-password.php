<?php
require_once __DIR__ . '/../config.php';
require_admin();

$admin_page = 'change-password';
$admin_title = 'Change Password';
$forced = !empty($_SESSION['must_change_password']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $current = (string)($_POST['current_password'] ?? '');
    $new     = (string)($_POST['new_password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    $user = fetch_one('SELECT * FROM admin_users WHERE id = ?', [$_SESSION['admin_id']]);
    $errs = [];

    if (!$user || !password_verify($current, $user['password_hash'])) {
        $errs[] = 'Your current password is incorrect.';
    }
    if (strlen($new) < 8) {
        $errs[] = 'New password must be at least 8 characters.';
    }
    if ($new !== $confirm) {
        $errs[] = 'New password and confirmation do not match.';
    }
    if ($current !== '' && $current === $new) {
        $errs[] = 'New password must be different from the current password.';
    }

    if (!$errs) {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        db()->prepare('UPDATE admin_users SET password_hash = ?, must_change_password = 0 WHERE id = ?')
            ->execute([$hash, $user['id']]);
        $_SESSION['must_change_password'] = false;
        flash('Password updated successfully.');
        header('Location: ' . url('admin/dashboard.php'));
        exit;
    }
    foreach ($errs as $er) { flash($er, 'error'); }
}

include __DIR__ . '/includes/admin-header.php';
?>
<div class="page-title"><h1>Change Password</h1><p>Keep your admin account secure with a strong password.</p></div>

<?php if ($forced): ?>
  <div class="alert alert-info">For security, please change the default password before continuing.</div>
<?php endif; ?>

<div class="card" style="max-width:520px">
  <div class="card-body">
    <form method="post" action="<?= e(url('admin/change-password.php')) ?>" data-lock>
      <?= csrf_field() ?>
      <div class="fg"><label>Current Password</label><input class="inp" type="password" name="current_password" required></div>
      <div class="fg"><label>New Password</label><input class="inp" type="password" name="new_password" required minlength="8"><span class="hint">At least 8 characters.</span></div>
      <div class="fg"><label>Confirm New Password</label><input class="inp" type="password" name="confirm_password" required minlength="8"></div>
      <button type="submit" class="btn btn-primary">Update Password</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/includes/admin-footer.php'; ?>
