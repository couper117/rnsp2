<?php
$admin_title = 'Users';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    $did = (int)$_GET['del'];
    if ($did != ($_SESSION['uid'] ?? 0)) {
        mysqli_query($conn, "UPDATE users SET active=0 WHERE id=$did");
        log_act('delete_user', $did);
    }
    go('users.php?ok=1');
}
$users = [];
if ($conn) { $r = mysqli_query($conn, "SELECT * FROM users WHERE active=1 ORDER BY role, full_name"); while ($r && $row = mysqli_fetch_assoc($r)) $users[] = $row; }
$ok = '';
if ($_POST) {
    csrf_check();
    $uname = trim($_POST['username'] ?? ''); $pass = trim($_POST['password'] ?? ''); $full = trim($_POST['full_name'] ?? ''); $email = trim($_POST['email'] ?? ''); $role = esc($_POST['role'] ?? 'editor');
    if (!$uname || !$pass || !$full) { $ok = 'err:Fill all required fields.'; }
    else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $res = @mysqli_query($conn, "INSERT INTO users(username,password,full_name,email,role) VALUES('" . esc($uname) . "','$hash','" . esc($full) . "','" . esc($email) . "','$role')");
        if (!$res) $ok = 'err:Username already exists.';
        else { log_act('add_user', $uname); $ok = '<i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> User added!'; }
    }
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Users</div>
<?php if (isset($_GET['ok']) || $ok): ?>
  <div class="alert <?= strpos($ok, 'err:') === 0 ? 'alert-err' : 'alert-ok' ?> auto-dismiss"><?= e(ltrim($ok, 'err:') ?: '<i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Done!') ?></div>
<?php endif; ?>
<div style="display:grid;grid-template-columns:1.8fr 1fr;gap:20px;align-items:start">
  <div class="tw">
    <div class="tw-head"><span class="tw-title">Admin Users</span></div>
    <table class="at">
      <thead><tr><th>Name</th><th>Username</th><th>Role</th><th>Last Login</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($users as $u): ?>
      <tr>
        <td><strong style="font-size:.86rem"><?= e($u['full_name']) ?></strong></td>
        <td style="font-size:.82rem"><?= e($u['username']) ?></td>
        <td><span class="badge <?= $u['role'] === 'superadmin' ? 'b-gd' : 'b-nv' ?>"><?= e(ucfirst($u['role'])) ?></span></td>
        <td style="font-size:.74rem;color:var(--g500)"><?= $u['last_login'] ? date('d M Y H:i', strtotime($u['last_login'])) : 'Never' ?></td>
        <td class="act">
          <?php if ($u['id'] != ($_SESSION['uid'] ?? 0)): ?>
          <a href="users.php?del=<?= $u['id'] ?>" class="ab ad" data-confirm="Deactivate this user?"></a>
          <?php else: ?><span style="font-size:.72rem;color:var(--g500)">You</span><?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="fc">
    <div class="fc-title">Add User</div>
    <form method="POST">
    <?= csrf_field() ?>
      <div class="fg"><label class="fl">Full Name *</label><input type="text" name="full_name" class="fi" required></div>
      <div class="fg"><label class="fl">Username *</label><input type="text" name="username" class="fi" required></div>
      <div class="fg"><label class="fl">Password *</label><input type="password" name="password" class="fi" required placeholder="Min 6 characters"></div>
      <div class="fg"><label class="fl">Email</label><input type="email" name="email" class="fi"></div>
      <div class="fg"><label class="fl">Role</label>
        <select name="role" class="fi"><option value="editor">Editor</option><option value="admin">Admin</option><option value="superadmin">Super Admin</option></select>
      </div>
      <button type="submit" class="btn btn-g">Add User</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
