<?php
require_once __DIR__ . '/../config.php';
if (logged_in() && is_any_admin()) go(BASE_URL.'/admin/dashboard.php');
$err = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $u = trim($_POST['username']??''); $p = trim($_POST['password']??'');
    if ($u && $p && $conn) {
        $ph = hash('sha256',$p);
        $r  = mysqli_query($conn,"SELECT * FROM users WHERE (username='".esc($u)."' OR email='".esc($u)."') AND password='$ph' AND active=1 AND role IN('superadmin','league_admin') LIMIT 1");
        if ($r && $row=mysqli_fetch_assoc($r)) {
            $_SESSION['rnsp_uid']  = $row['id'];
            $_SESSION['rnsp_role'] = $row['role'];
            mysqli_query($conn,"UPDATE users SET last_login=NOW() WHERE id=".(int)$row['id']);
            log_act('Admin Login','','auth');
            go(BASE_URL.'/admin/dashboard.php');
        }
    }
    $err = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Login — RNSP</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Barlow+Condensed:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/admin/css/admin.css">
<style>
body{display:flex;align-items:center;justify-content:center;min-height:100vh;padding:20px;background:var(--bg)}
.login-box{background:var(--surface);border:1.5px solid var(--border);border-radius:var(--r2);padding:36px;width:100%;max-width:400px;box-shadow:var(--sh2)}
.login-box::before{content:'';display:block;height:3px;background:linear-gradient(90deg,var(--red),var(--gold));border-radius:var(--r2) var(--r2) 0 0;margin:-36px -36px 28px}
.login-logo{font-family:'Barlow Condensed',sans-serif;font-size:2rem;font-weight:800;color:var(--red);margin-bottom:4px}
.login-sub{font-size:.78rem;color:var(--muted);margin-bottom:24px}
</style>
<script>(function(){var s=localStorage.getItem('rnsp-theme'),p=window.matchMedia('(prefers-color-scheme:dark)').matches,t=s||(p?'dark':'light');if(t==='dark')document.documentElement.classList.add('dark');})();</script>
</head>
<body>
<div class="login-box">
  <div class="login-logo">RNSP</div>
  <div class="login-sub">Rwanda National Sports Platform — Admin Portal</div>
  <?php if($err): ?><div class="alert alert-warning"><i data-lucide="alert-triangle" class="w-4 h-4 inline text-red-500"></i>️ <?= e($err) ?></div><?php endif; ?>
  <form method="POST">
    <?= csrf_field() ?>
    <div class="fg"><label class="fl">Username or Email</label><input name="username" class="fi" required autofocus placeholder="Enter your username or email"></div>
    <div class="fg"><label class="fl">Password</label><input name="password" type="password" class="fi" required placeholder="••••••••"></div>
    <button type="submit" class="btn btn-red btn-block" style="margin-top:8px">Sign In <i data-lucide="arrow-right" class="w-4 h-4 inline"></i></button>
  </form>
  <div style="text-align:center;margin-top:16px;font-size:.75rem;color:var(--muted)">
    <a href="<?= BASE_URL ?>/index.php" style="color:var(--muted)"><i data-lucide="arrow-left" class="w-4 h-4 inline"></i> Back to Public Site</a>
    &nbsp;·&nbsp;
    <a href="<?= BASE_URL ?>/team/login.php" style="color:var(--muted)">Team Portal <i data-lucide="arrow-right" class="w-4 h-4 inline"></i></a>
  </div>
</div>
<script>
var s=localStorage.getItem('rnsp-theme'),p=window.matchMedia('(prefers-color-scheme:dark)').matches;
var TM={apply:function(t){document.documentElement.classList.toggle('dark',t==='dark');localStorage.setItem('rnsp-theme',t);}};
TM.apply(s||(p?'dark':'light'));
</script>
</body>
</html>
