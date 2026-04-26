<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Change Password';
require_admin();
$err = ''; $ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $cur = trim($_POST['current']??''); $new = trim($_POST['new_pass']??''); $con = trim($_POST['confirm']??'');
    if (!$cur||!$new||!$con) { $err='All fields are required.'; }
    elseif (strlen($new) < 8) { $err='New password must be at least 8 characters.'; }
    elseif ($new !== $con) { $err='New passwords do not match.'; }
    else {
        $uid=(int)$_SESSION['rnsp_uid']; $ph=hash('sha256',$cur);
        $r=mysqli_query($conn,"SELECT id FROM users WHERE id=$uid AND password='$ph'");
        if (!$r||!mysqli_num_rows($r)) { $err='Current password is incorrect.'; }
        else { mysqli_query($conn,"UPDATE users SET password='".hash('sha256',$new)."' WHERE id=$uid"); log_act('Change Password','','account'); $ok=true; }
    }
}
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd"><div><h1>Change <span>Password</span></h1></div></div>
<div class="card card-body" style="max-width:460px">
  <?php if($ok): ?><div class="alert alert-success"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Password updated successfully!</div><?php endif; ?>
  <?php if($err): ?><div class="alert alert-warning"><?=e($err)?></div><?php endif; ?>
  <form method="POST"><?=csrf_field()?>
    <div class="fg"><label class="fl">Current Password</label><input name="current" type="password" class="fi" required></div>
    <div class="fg"><label class="fl">New Password (min 8 characters)</label><input name="new_pass" type="password" class="fi" required></div>
    <div class="fg"><label class="fl">Confirm New Password</label><input name="confirm" type="password" class="fi" required></div>
    <button type="submit" class="btn btn-red btn-block">Update Password</button>
  </form>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
