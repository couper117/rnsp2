<?php
require_once __DIR__ . '/../config.php'; $admin_title='Team Profile'; require_team();
$myteam=get_my_team(); if (!$myteam) go(BASE_URL.'/team/register.php');
$tid=(int)$myteam['id'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $city=trim($_POST['city']??''); $province=trim($_POST['province']??''); $venue=trim($_POST['home_venue']??'');
  $website=trim($_POST['website']??''); $email2=trim($_POST['email']??''); $phone=trim($_POST['phone']??'');
  $desc=trim($_POST['description']??''); $fy=(int)($_POST['founded_year']??0);
  $jh=trim($_POST['jersey_home']??'#FF0000'); $ja=trim($_POST['jersey_away']??'#FFFFFF');
  $logo=$myteam['logo']; if (!empty($_FILES['logo']['name'])) { $new=upload_file('logo','logos'); if($new){if($logo) @unlink(UPLOAD_PATH.'logos/'.$logo);$logo=$new;} }
  mysqli_query($conn,"UPDATE teams SET city='".esc($city)."',province='".esc($province)."',home_venue='".esc($venue)."',website='".esc($website)."',email='".esc($email2)."',phone='".esc($phone)."',description='".esc($desc)."',founded_year=".($fy?:0).",jersey_home='".esc($jh)."',jersey_away='".esc($ja)."',logo='".esc($logo)."' WHERE id=$tid");
  log_act('Update Team Profile',$myteam['name'],'team');
  go(BASE_URL.'/team/profile.php?ok=1');
}
$myteam=get_my_team();
include __DIR__ . '/includes/th.php';
?>
<div class="page-hd"><div><h1>Team <span>Profile</span></h1></div></div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-ok" data-auto-dismiss="4000"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Profile updated!</div><?php endif; ?>
<div style="display:grid;grid-template-columns:1fr 280px;gap:18px;align-items:start">
<div class="card card-b">
<form method="POST" enctype="multipart/form-data"><?= csrf_field() ?>
  <div class="fr"><div class="fg"><label class="fl">City / District</label><input name="city" class="fi" value="<?=e($myteam['city']??'')?>"></div><div class="fg"><label class="fl">Province</label><input name="province" class="fi" value="<?=e($myteam['province']??'')?>"></div></div>
  <div class="fg"><label class="fl">Home Venue / Stadium</label><input name="home_venue" class="fi" value="<?=e($myteam['home_venue']??'')?>"></div>
  <div class="fr"><div class="fg"><label class="fl">Team Email</label><input name="email" type="email" class="fi" value="<?=e($myteam['email']??'')?>"></div><div class="fg"><label class="fl">Phone</label><input name="phone" class="fi" value="<?=e($myteam['phone']??'')?>"></div></div>
  <div class="fg"><label class="fl">Website</label><input name="website" class="fi" value="<?=e($myteam['website']??'')?>"></div>
  <div class="fg"><label class="fl">Year Founded</label><input name="founded_year" type="number" class="fi" value="<?=$myteam['founded_year']??''?>" placeholder="e.g. 1998"></div>
  <div class="fg"><label class="fl">Team Description</label><textarea name="description" class="fi" rows="4"><?=e($myteam['description']??'')?></textarea></div>
  <div class="fr"><div class="fg"><label class="fl">Home Jersey Colour</label><input name="jersey_home" type="color" class="fi" value="<?=e($myteam['jersey_home']??'#FF0000')?>" style="height:42px"></div><div class="fg"><label class="fl">Away Jersey Colour</label><input name="jersey_away" type="color" class="fi" value="<?=e($myteam['jersey_away']??'#FFFFFF')?>" style="height:42px"></div></div>
  <button type="submit" class="btn btn-red btn-block">Save Profile</button>
</form>
</div>
<div class="card card-b">
  <div style="text-align:center;margin-bottom:16px">
    <?php if ($myteam['logo']): ?><img src="<?=UPLOAD_URL?>logos/<?=e($myteam['logo'])?>" style="width:100px;height:100px;object-fit:contain;margin:0 auto"><?php else: ?><div style="width:100px;height:100px;background:var(--d4);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2.5rem;margin:0 auto"><i data-lucide="trophy" class="w-4 h-4 inline"></i></div><?php endif; ?>
    <div style="font-family:var(--fh);font-size:1.2rem;font-weight:800;margin-top:10px"><?=e($myteam['name'])?></div>
    <div style="margin-top:8px"><?=status_badge($myteam['status'])?></div>
  </div>
  <form method="POST" enctype="multipart/form-data"><?= csrf_field() ?>
    <div class="fg"><label class="fl">Update Logo</label><input name="logo" type="file" class="fi" accept="image/*"></div>
    <button type="submit" class="btn btn-outline btn-block btn-sm">Update Logo</button>
  </form>
</div>
</div>
<?php include __DIR__ . '/includes/tf.php'; ?>
