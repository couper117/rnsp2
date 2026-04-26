<?php
require_once __DIR__ . '/../config.php';
if (logged_in() && is_team_manager()) go(BASE_URL.'/team/dashboard.php');
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $u=trim($_POST['username']??''); $p=trim($_POST['password']??'');
  if ($u&&$p&&$conn) {
    $ph=hash('sha256',$p);
    $r=mysqli_query($conn,"SELECT * FROM users WHERE (username='".esc($u)."' OR email='".esc($u)."') AND password='$ph' AND active=1 AND role='team_manager' LIMIT 1");
    if ($r && $row=mysqli_fetch_assoc($r)) { 
        $_SESSION['rnsp_uid']=$row['id'];
        $_SESSION['rnsp_role']=$row['role'];
        mysqli_query($conn,"UPDATE users SET last_login=NOW() WHERE id=".(int)$row['id']);
        go(BASE_URL.'/team/dashboard.php'); 
    }
  }
  $err='Invalid credentials or account not activated.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Team Login — RNSP</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Barlow+Condensed:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/team/css/team.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { margin: 0; padding: 0; }
        .login-header-icon {
            width: 60px;
            height: 60px;
            background: var(--red);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 8px 16px rgba(220, 38, 38, 0.3);
            color: white;
        }
    </style>
</head>
<body class="login-bg">
    <div class="login-card glass animate-fade-in">
        <div style="text-align:center;margin-bottom:32px">
            <div class="login-header-icon">
                <i data-lucide="shield" style="width:32px;height:32px"></i>
            </div>
            <div style="font-family:'Barlow Condensed',sans-serif;font-size:2.2rem;font-weight:800;color:var(--text);letter-spacing:0.5px">TEAM PORTAL</div>
            <div style="font-size:0.85rem;color:var(--muted);margin-top:4px;text-transform:uppercase;letter-spacing:1px;font-weight:600">Rwanda National Sports Platform</div>
        </div>

        <?php if ($err): ?>
            <div class="alert alert-error animate-shake">
                <i data-lucide="alert-circle" class="w-4 h-4 inline"></i> <?= e($err) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <?= csrf_field() ?>
            <div class="fg">
                <label class="fl">Username or Email</label>
                <div style="position:relative">
                    <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--faint)"><i data-lucide="user" class="w-4 h-4"></i></span>
                    <input name="username" class="fi" style="padding-left:38px" required autofocus placeholder="Enter your username">
                </div>
            </div>
            <div class="fg">
                <label class="fl">Password</label>
                <div style="position:relative">
                    <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--faint)"><i data-lucide="lock" class="w-4 h-4"></i></span>
                    <input name="password" type="password" class="fi" style="padding-left:38px" required placeholder="••••••••">
                </div>
            </div>
            
            <button type="submit" class="btn btn-red btn-block" style="height:44px;font-size:0.9rem;margin-top:10px">
                Sign In <i data-lucide="log-in" class="w-4 h-4"></i>
            </button>
        </form>

        <div style="text-align:center;margin-top:24px;padding-top:20px;border-top:1px solid var(--border);font-size:0.85rem;color:var(--muted)">
            Don't have an account? <a href="register.php" style="color:var(--red);font-weight:700">Register your team</a>
            <div style="margin-top:16px">
                <a href="<?= BASE_URL ?>/index.php" style="color:var(--faint);display:inline-flex;align-items:center;gap:6px">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Home
                </a>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
