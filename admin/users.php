<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Users';
require_superadmin();
$me = get_me();
$my_id = (int)$_SESSION['rnsp_uid'];

$edit_id = (int)($_GET['edit'] ?? 0);
$edit_u  = $edit_id ? db_row("SELECT * FROM users WHERE id=$edit_id") : null;

if (isset($_GET['del'])) {
    $id=(int)$_GET['del'];
    if ($id && $id !== $my_id) { 
        mysqli_query($conn,"DELETE FROM users WHERE id=$id AND role!='superadmin'"); 
        log_act('Delete User',"ID $id",'users'); 
    }
    go(BASE_URL.'/admin/users.php?ok=deleted');
}

if (isset($_GET['toggle'])) {
    $id=(int)$_GET['toggle'];
    if ($id !== $my_id) mysqli_query($conn,"UPDATE users SET active=1-active WHERE id=$id");
    go(BASE_URL.'/admin/users.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_user'])) {
    csrf_check();
    $uname = trim($_POST['username']??''); 
    $pass  = trim($_POST['password']??''); 
    $fname = trim($_POST['full_name']??'');
    $email = trim($_POST['email']??''); 
    $role  = $_POST['role']??'editor';
    $eid   = (int)($_POST['edit_id']??0);
    
    $allowed_roles = ['editor','league_admin','superadmin'];
    if (!in_array($role,$allowed_roles)) $role='editor';
    
    if ($uname && $fname && $email) {
        if ($eid) {
            // Update
            $sql = "UPDATE users SET username='".esc($uname)."', full_name='".esc($fname)."', email='".esc($email)."', role='".esc($role)."'";
            if ($pass) {
                if (strlen($pass) >= 8) {
                    $ph = hash('sha256',$pass);
                    $sql .= ", password='$ph'";
                } else {
                    $err = 'Password must be at least 8 characters.';
                }
            }
            if (!isset($err)) {
                $sql .= " WHERE id=$eid";
                if ($eid === $my_id) {
                    // Don't let yourself change your own role if you're not careful? 
                    // Actually, if you're superadmin it's fine.
                }
                mysqli_query($conn, $sql);
                log_act('Edit User', $uname, 'users');
                go(BASE_URL.'/admin/users.php?ok=updated');
            }
        } else {
            // Insert
            if ($pass && strlen($pass) >= 8) {
                $exists = db_val("SELECT COUNT(*) c FROM users WHERE username='".esc($uname)."' OR email='".esc($email)."'");
                if (!$exists) {
                    $ph = hash('sha256',$pass);
                    mysqli_query($conn,"INSERT INTO users (username,password,full_name,email,role,active,verified) VALUES('".esc($uname)."','$ph','".esc($fname)."','".esc($email)."','".esc($role)."',1,1)");
                    log_act('Add User',$uname,'users');
                    go(BASE_URL.'/admin/users.php?ok=added');
                } else { $err = 'Username or email already exists.'; }
            } else { $err = 'Password required (min 8 chars) for new users.'; }
        }
    } else { $err = 'Name, Username and Email are required.'; }
}

$users = db_rows("SELECT u.*,(SELECT COUNT(*) FROM league_admins WHERE user_id=u.id) la_count FROM users ORDER BY role DESC,full_name ASC");
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd"><div><h1>Admin <span>Users</span></h1></div></div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Action completed!</div><?php endif; ?>
<?php if(!empty($err)): ?><div class="alert alert-warning"><?=e($err)?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 360px;gap:20px;align-items:start">
<div class="card">
  <div class="card-header"><h3>All Users (<?=count($users)?>)</h3></div>
  <div style="overflow-x:auto">
  <table class="tbl"><thead><tr><th>User</th><th>Username</th><th>Role</th><th>Leagues</th><th>Status</th><th>Actions</th></tr></thead><tbody>
  <?php foreach($users as $u): ?>
  <tr class="<?=$edit_id===$u['id']?'active-row':''?>">
    <td><div style="font-weight:600"><?=e($u['full_name'])?></div><div style="font-size:.72rem;color:var(--muted)"><?=e($u['email']??'')?></div></td>
    <td class="mono"><?=e($u['username'])?></td>
    <td><span style="font-size:.7rem;font-weight:700;padding:2px 8px;border-radius:4px;background:<?=$u['role']==='superadmin'?'rgba(220,38,38,.1)':($u['role']==='league_admin'?'rgba(37,99,235,.1)':'var(--surface2)')?>; color:<?=$u['role']==='superadmin'?'var(--red)':($u['role']==='league_admin'?'#3B82F6':'var(--muted)')?>">
      <?=$u['role']==='superadmin'?'<i data-lucide="star" class="w-4 h-4 inline text-yellow-400"></i> Super Admin':($u['role']==='league_admin'?'<i data-lucide="trophy" class="w-4 h-4 inline"></i> League Admin':ucfirst($u['role']))?></span></td>
    <td style="text-align:center"><?=$u['la_count']?:'-'?></td>
    <td><?=status_badge($u['active']?'active':'inactive')?></td>
    <td><div class="action-btns">
      <a href="users.php?edit=<?=$u['id']?>" class="btn btn-outline btn-sm">Edit</a>
      <?php if($u['id']!==$my_id): ?>
      <a href="users.php?toggle=<?=$u['id']?>" class="btn btn-ghost btn-sm"><?=$u['active']?'Disable':'Enable'?></a>
      <?php if($u['role']!=='superadmin'): ?><a href="users.php?del=<?=$u['id']?>" class="btn btn-danger btn-sm" data-confirm="Delete user <?=e($u['username'])?>?">Del</a><?php endif; ?>
      <?php else: ?><span style="font-size:.7rem;color:var(--muted)">(you)</span><?php endif; ?>
    </div></td>
  </tr>
  <?php endforeach; ?>
  </tbody></table>
  </div>
</div>

<div class="card card-body">
  <div style="font-family:var(--fh);font-size:1rem;font-weight:700;margin-bottom:16px"><?=$edit_u?'Edit User':'Add New User'?></div>       
  <form method="POST"><?=csrf_field()?>
    <?php if($edit_u): ?><input type="hidden" name="edit_id" value="<?=$edit_u['id']?>"><?php endif; ?>
    <div class="fg"><label class="fl">Full Name *</label><input name="full_name" class="fi" required placeholder="Full name" value="<?=e($edit_u['full_name']??'')?>"></div>
    <div class="fg"><label class="fl">Username *</label><input name="username" class="fi" required placeholder="username" autocomplete="off" value="<?=e($edit_u['username']??'')?>"></div>
    <div class="fg"><label class="fl">Email *</label><input name="email" type="email" class="fi" required placeholder="email@rnsp.rw" value="<?=e($edit_u['email']??'')?>"></div>
    <div class="fg"><label class="fl">Password <?=$edit_u?'(leave blank to keep current)':'*'?> (min 8 chars)</label><input name="password" type="password" class="fi" <?=$edit_u?'':'required'?> placeholder="••••••••" autocomplete="new-password"></div>
    <div class="fg"><label class="fl">Role *</label>
      <select name="role" class="fi">
        <option value="league_admin" <?=($edit_u && $edit_u['role']==='league_admin')?'selected':''?>>League Admin</option>
        <option value="editor" <?=($edit_u && $edit_u['role']==='editor')?'selected':''?>>Editor</option>
        <option value="superadmin" <?=($edit_u && $edit_u['role']==='superadmin')?'selected':''?>>Super Admin</option>
      </select>
    </div>
    <div style="display:flex;gap:8px">
      <button type="submit" name="save_user" class="btn btn-red btn-block"><?=$edit_u?'Update User':'Create User'?></button>
      <?php if($edit_u): ?><a href="users.php" class="btn btn-ghost btn-block">Cancel</a><?php endif; ?>
    </div>
  </form>
</div>
</div>
<?php include __DIR__.'/includes/af.php'; ?>