<?php
require_once __DIR__ . '/../config.php';
$admin_title='Change Password';
require_team();
$err=''; $ok=false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $cur=trim($_POST['current']??'');$new=trim($_POST['new_pass']??'');$con=trim($_POST['confirm']??'');
  if (!$cur||!$new||!$con) { $err='All fields required.'; }
  elseif (strlen($new)<8) { $err='Min 8 characters.'; }
  elseif ($new!==$con) { $err='Passwords don\'t match.'; }
  else {
    $uid=(int)$_SESSION['rnsp_uid'];$ph=hash('sha256',$cur);
    $r=mysqli_query($conn,"SELECT id FROM users WHERE id=$uid AND password='$ph'");
    if (!$r||!mysqli_num_rows($r)) { $err='Current password incorrect.'; }
    else { mysqli_query($conn,"UPDATE users SET password='".hash('sha256',$new)."' WHERE id=$uid"); $ok=true; }
  }
}
include __DIR__ . '/includes/th.php';
?>
<div class="page-hd"><h1>Change <span>Password</span></h1></div>
<div class="card card-b" style="max-width:420px">
<?php if ($ok): ?><div class="alert alert-ok"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Password updated!</div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<form method="POST"><?= csrf_field() ?>
  <div class="fg"><label class="fl">Current Password</label><input name="current" type="password" class="fi" required></div>
  <div class="fg"><label class="fl">New Password (min 8)</label><input name="new_pass" type="password" class="fi" required></div>
  <div class="fg"><label class="fl">Confirm New</label><input name="confirm" type="password" class="fi" required></div>
  <button type="submit" class="btn btn-red btn-block">Update Password</button>
</form>
</div>
<?php include __DIR__ . '/includes/tf.php'; ?>
