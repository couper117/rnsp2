<?php
require_once __DIR__ . '/../config.php';
$admin_title='My Players';
require_team();
$myteam=get_my_team(); if (!$myteam) go(BASE_URL.'/team/register.php');
$tid=(int)$myteam['id'];
if (isset($_GET['del'])) {
  $pid=(int)$_GET['del'];
  $r=mysqli_query($conn,"SELECT photo FROM players WHERE id=$pid AND team_id=$tid");
  if ($r&&$row=mysqli_fetch_assoc($r)&&$row['photo']) @unlink(UPLOAD_PATH.'players/'.$row['photo']);
  mysqli_query($conn,"DELETE FROM players WHERE id=$pid AND team_id=$tid");
  log_act('Delete Player',"ID $pid",'team');
  go(BASE_URL.'/team/players.php?ok=1');
}
if ($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['save_player'])) {
  csrf_check();
  $name=trim($_POST['full_name']??''); $dob=trim($_POST['date_of_birth']??''); $nat=trim($_POST['nationality']??'Rwandan');
  $pos=trim($_POST['position']??''); $jn=(int)($_POST['jersey_number']??0); $skill=trim($_POST['skill_level']??'intermediate');
  $gender=trim($_POST['gender']??'male'); $h=(int)($_POST['height_cm']??0); $w=(int)($_POST['weight_kg']??0);
  $photo=upload_file('photo','players');
  $pid=(int)($_POST['player_id']??0);
  if ($name) {
    if ($pid) {
      $old_photo=''; $r=mysqli_query($conn,"SELECT photo FROM players WHERE id=$pid AND team_id=$tid"); if($r&&$row=mysqli_fetch_assoc($r)) $old_photo=$row['photo'];
      $fp=$photo?:$old_photo;
      mysqli_query($conn,"UPDATE players SET full_name='".esc($name)."',date_of_birth='".esc($dob)."',nationality='".esc($nat)."',position='".esc($pos)."',jersey_number=".($jn?:0).",skill_level='".esc($skill)."',gender='".esc($gender)."',height_cm=".($h?:0).",weight_kg=".($w?:0).",photo='".esc($fp)."' WHERE id=$pid AND team_id=$tid");
    } else {
      mysqli_query($conn,"INSERT INTO players (team_id,full_name,date_of_birth,nationality,position,jersey_number,skill_level,gender,height_cm,weight_kg,photo) VALUES($tid,'".esc($name)."','".esc($dob)."','".esc($nat)."','".esc($pos)."',".($jn?:0).",'".esc($skill)."','".esc($gender)."',".($h?:0).",".($w?:0).",'".esc($photo?:'')."')");
    }
    log_act('Save Player',$name,'team');
    go(BASE_URL.'/team/players.php?ok=1');
  }
}
$edit_player=null;
if (isset($_GET['edit'])) { $eid=(int)$_GET['edit']; $r=mysqli_query($conn,"SELECT * FROM players WHERE id=$eid AND team_id=$tid"); if($r) $edit_player=mysqli_fetch_assoc($r); }
$players=[]; $r=mysqli_query($conn,"SELECT * FROM players WHERE team_id=$tid AND active=1 ORDER BY jersey_number,full_name"); if($r) while($row=mysqli_fetch_assoc($r)) $players[]=$row;
include __DIR__ . '/includes/th.php';
?>
<div class="page-hd"><div><h1>My <span>Players</span></h1></div></div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-ok" data-auto-dismiss="4000"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Saved!</div><?php endif; ?>
<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;align-items:start">
<div>
<div class="card">
  <div class="card-hd"><h2>Squad (<?= count($players) ?>)</h2></div>
  <?php if (empty($players)): ?><div class="empty">No players yet. Add your squad <i data-lucide="arrow-right" class="w-4 h-4 inline"></i></div>
  <?php else: ?>
  <table class="tbl"><thead><tr><th></th><th>#</th><th>Name</th><th>Position</th><th>Nationality</th><th>Skill</th><th>Status</th><th>Actions</th></tr></thead><tbody>
  <?php foreach ($players as $p): ?>
  <tr>
    <td><?php if ($p['photo']): ?><img class="player-row-photo" src="<?= UPLOAD_URL ?>players/<?= e($p['photo']) ?>" alt=""><?php else: ?><?php endif; ?></td>
    <td style="font-family:var(--fh);color:var(--r);font-weight:700"><?= $p['jersey_number']?:'-' ?></td>
    <td style="font-weight:600"><?= e($p['full_name']) ?></td>
    <td style="font-size:.78rem;color:var(--mu)"><?= e($p['position']??'—') ?></td>
    <td style="font-size:.78rem;color:var(--mu)"><?= e($p['nationality']) ?></td>
    <td><span class="pill" style="background:rgba(37,99,235,.12);color:#93C5FD"><?= e($p['skill_level']) ?></span></td>
    <td><?= status_badge($p['status']) ?></td>
    <td><div style="display:flex;gap:5px">
      <a href="players.php?edit=<?= $p['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
      <a href="upload_doc.php?player=<?= $p['id'] ?>" class="btn btn-ghost btn-sm"><i data-lucide="file-text" class="w-4 h-4 inline"></i> Docs</a>
      <a href="players.php?del=<?= $p['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Remove <?= e($p['full_name']) ?>?">Del</a>
    </div></td>
  </tr>
  <?php endforeach; ?>
  </tbody></table>
  <?php endif; ?>
</div>
</div>
<div class="card card-b">
  <div style="font-family:var(--fh);font-size:1rem;font-weight:700;margin-bottom:16px;color:var(--wh)"><?= $edit_player ? 'Edit Player' : 'Add Player' ?></div>
  <form method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <?php if ($edit_player): ?><input type="hidden" name="player_id" value="<?= $edit_player['id'] ?>"><?php endif; ?>
    <div class="fg"><label class="fl">Full Name *</label><input name="full_name" class="fi" required value="<?= e($edit_player['full_name']??'') ?>" placeholder="Player's full name"></div>
    <div class="fg"><label class="fl">Passport Photo</label><input name="photo" type="file" class="fi" accept="image/*">
    <?php if ($edit_player&&$edit_player['photo']): ?><img src="<?= UPLOAD_URL ?>players/<?= e($edit_player['photo']) ?>" style="height:60px;border-radius:50%;margin-top:6px"><?php endif; ?></div>
    <div class="fg"><label class="fl">Date of Birth</label><input name="date_of_birth" type="date" class="fi" value="<?= e($edit_player['date_of_birth']??'') ?>"></div>
    <div class="fg"><label class="fl">Nationality</label><input name="nationality" class="fi" value="<?= e($edit_player['nationality']??'Rwandan') ?>"></div>
    <div class="fg"><label class="fl">Gender</label><select name="gender" class="fi"><?php foreach(['male','female','other'] as $g): ?><option <?= ($edit_player['gender']??'male')===$g?'selected':'' ?>><?= $g ?></option><?php endforeach; ?></select></div>
    <div class="fr">
      <div class="fg"><label class="fl">Position</label><input name="position" class="fi" value="<?= e($edit_player['position']??'') ?>" placeholder="e.g. Forward"></div>
      <div class="fg"><label class="fl">Jersey #</label><input name="jersey_number" type="number" class="fi" value="<?= $edit_player['jersey_number']??'' ?>"></div>
    </div>
    <div class="fg"><label class="fl">Skill Level</label><select name="skill_level" class="fi"><?php foreach(['beginner','intermediate','advanced','professional','elite'] as $sk): ?><option <?= ($edit_player['skill_level']??'intermediate')===$sk?'selected':'' ?>><?= $sk ?></option><?php endforeach; ?></select></div>
    <button type="submit" name="save_player" class="btn btn-red btn-block"><?= $edit_player?'Update':'Add Player' ?></button>
    <?php if ($edit_player): ?><a href="players.php" class="btn btn-ghost btn-block" style="margin-top:6px">Cancel</a><?php endif; ?>
  </form>
</div>
</div>
<?php include __DIR__ . '/includes/tf.php'; ?>
