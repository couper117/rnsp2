<?php
/**
 * admin/login.php — Admin Login Page
 * ─────────────────────────────────────
 * Handles both GET (show form) and POST (process login).
 * On successful login: creates $_SESSION['uid'] and redirects to dashboard.
 * Brute-force protection: none built-in — add rate limiting on production.
 * Default credentials:  admin / manager123  (change after install!)
 * ─────────────────────────────────────
 */

define('IS_ADMIN', true);
define('PUBLIC_PAGE', true);
require_once __DIR__ . '/../config.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (logged_in()) go('dashboard.php');

$err = '';
if ($_POST) {
    csrf_check();
    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');
    if (!$u || !$p) {
        $err = 'Enter username and password.';
    } elseif ($conn) {
        $r = mysqli_query($conn, "SELECT * FROM users WHERE username='" . esc($u) . "' AND active=1 LIMIT 1");
        $row = $r ? mysqli_fetch_assoc($r) : null;
        if ($row && password_verify($p, $row['password'])) {
            $_SESSION['akc_uid']  = $row['id'];
            $_SESSION['role'] = $row['role'];
            mysqli_query($conn, "UPDATE users SET last_login=NOW() WHERE id=" . (int)$row['id']);
            log_act('login', $u);
            go('dashboard.php');
        } else {
            $err = 'Incorrect username or password.';
        }
    } else {
        $err = 'Database not connected. Edit config.php first.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login — Kagame Cup</title>
<link rel="stylesheet" href="css/admin.css">
<style>
body{display:flex;align-items:center;justify-content:center;min-height:100vh;background:var(--navy)}
.login-wrap{width:100%;max-width:420px;padding:16px}
.login-card{background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.4)}
.login-top{background:var(--navy);padding:36px 32px 28px;text-align:center;border-bottom:3px solid var(--gold)}
.login-logo{font-family:var(--fd);font-size:2rem;color:var(--gold);letter-spacing:3px}
.login-sub{font-size:.7rem;color:rgba(255,255,255,.4);letter-spacing:3px;text-transform:uppercase;margin-top:6px}
.login-body{padding:32px}
.login-title{font-family:var(--fd);font-size:1rem;color:var(--navy);margin-bottom:22px;text-align:center;letter-spacing:.5px}
.login-err{background:rgba(196,43,28,.08);color:var(--red);border:1px solid rgba(196,43,28,.2);border-radius:6px;padding:10px 14px;font-size:.85rem;margin-bottom:16px;text-align:center}
.login-btn{width:100%;background:var(--gold);color:var(--navy);border:none;border-radius:6px;padding:11px;font-family:var(--fd);font-size:.9rem;letter-spacing:1px;text-transform:uppercase;cursor:pointer;margin-top:6px;transition:background .2s}
.login-btn:hover{background:var(--gold-lt)}
.login-back{text-align:center;margin-top:16px;font-size:.78rem;color:var(--g500)}
.login-back a{color:var(--navy);font-weight:600}
</style>
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <div class="login-top">
      <div class="login-logo">KAGAME CUP</div>
      <div class="login-sub">Admin Panel</div>
    </div>
    <div class="login-body">
      <div class="login-title">Sign In to Continue</div>
      <?php if ($err): ?><div class="login-err"><i data-lucide="alert-triangle" class="w-4 h-4 inline text-red-500"></i> <?= e($err) ?></div><?php endif; ?>
      <?php if ($DB_ERROR): ?><div class="login-err"><i data-lucide="alert-triangle" class="w-4 h-4 inline text-red-500"></i> <?= e($DB_ERROR) ?></div><?php endif; ?>
      <form method="POST">
    <?= csrf_field() ?>
        <div class="fg"><label class="fl">Username</label><input type="text" name="username" class="fi" required autofocus autocomplete="username"></div>
        <div class="fg"><label class="fl">Password</label><input type="password" name="password" class="fi" required autocomplete="current-password"></div>
        <button type="submit" class="login-btn">Login <i data-lucide="arrow-right" class="w-4 h-4 inline"></i></button>
      </form>
      <div class="login-back"><a href="../index.php"><i data-lucide="arrow-left" class="w-4 h-4 inline"></i> Back to Website</a></div>
    </div>
  </div>
</div>
</body>
</html>
