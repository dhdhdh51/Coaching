<?php
require_once __DIR__ . '/../config.php';

if (is_admin_logged_in()) {
    header('Location: ' . url('admin/dashboard.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $username = clean($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $user = fetch_one('SELECT * FROM admin_users WHERE username = ? LIMIT 1', [$username]);
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['must_change_password'] = (int)$user['must_change_password'] === 1;
            // rehash if needed
            if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                $nh = password_hash($password, PASSWORD_DEFAULT);
                db()->prepare('UPDATE admin_users SET password_hash = ? WHERE id = ?')->execute([$nh, $user['id']]);
            }
            header('Location: ' . url('admin/' . (!empty($_SESSION['must_change_password']) ? 'change-password.php' : 'dashboard.php')));
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
$instName = setting('institute_name', 'Coaching Centre');
$initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $instName), 0, 1) ?: 'C');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>Admin Login &middot; <?= e($instName) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <div class="logo"><?= e($initials) ?></div>
    <h1><?= e($instName) ?></h1>
    <p class="sub">Sign in to your admin dashboard</p>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="<?= e(url('admin/login.php')) ?>" data-lock>
      <?= csrf_field() ?>
      <div class="fg"><label>Username</label><input class="inp" type="text" name="username" autocomplete="username" required autofocus></div>
      <div class="fg"><label>Password</label><input class="inp" type="password" name="password" autocomplete="current-password" required></div>
      <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>
    <p class="sub" style="margin-top:18px;margin-bottom:0;font-size:.8rem">Default: <strong>admin</strong> / <strong>admin123</strong> (change after first login)</p>
  </div>
</div>
<script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
