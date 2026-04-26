<?php
$admin_title = 'Change Password';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

$ok = ''; $err = '';
if ($_POST) {
    csrf_check();
    $cur  = $_POST['current']  ?? '';
    $new  = $_POST['newpass']  ?? '';
    $conf = $_POST['confirm']  ?? '';
    $uid  = (int)($_SESSION['uid'] ?? 0);
    $r    = mysqli_query($conn, "SELECT password FROM users WHERE id=$uid LIMIT 1");
    $row  = $r ? mysqli_fetch_assoc($r) : null;
    if (!$row || !password_verify($cur, $row['password'])) {
        $err = 'Current password is incorrect.';
    } elseif (strlen($new) < 6) {
        $err = 'New password must be at least 6 characters.';
    } elseif ($new !== $conf) {
        $err = 'Passwords do not match.';
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password='$hash' WHERE id=$uid");
        log_act('change_password', '');
        $ok = '<i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Password updated successfully!';
    }
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Change Password</div>
<?php if ($ok): ?><div class="alert alert-ok auto-dismiss"><?= e($ok) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<div class="fc" style="max-width:480px">
  <div class="fc-title">Change Your Password</div>
  <form method="POST">
    <?= csrf_field() ?>
    <div class="fg"><label class="fl">Current Password *</label><input type="password" name="current" class="fi" required></div>
    <div class="fg"><label class="fl">New Password *</label><input type="password" name="newpass" class="fi" required placeholder="Min 6 characters"></div>
    <div class="fg"><label class="fl">Confirm New Password *</label><input type="password" name="confirm" class="fi" required></div>
    <button type="submit" class="btn btn-g">Update Password</button>
  </form>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
