<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Edit League';
require_admin();
$id = (int)($_GET['id'] ?? 0);
if (!$id) go(BASE_URL.'/admin/leagues.php');
$lg = db_row("SELECT * FROM leagues WHERE id=$id");
if (!$lg) go(BASE_URL.'/admin/leagues.php');
if (!is_superadmin()) {
    $my_id = (int)$_SESSION['rnsp_uid'];
    if ($lg && $lg['admin_user_id'] != $my_id) {
        go(BASE_URL . '/admin/leagues.php?err=access');
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name   = trim($_POST['name']??'');
    $sport  = (int)($_POST['sport_id']??0);
    $fed    = (int)($_POST['federation_id']??0);
    $season = trim($_POST['season']??'2025/2026');
    $gender = trim($_POST['gender']??'male');
    $age    = trim($_POST['age_category']??'senior');
    $level  = trim($_POST['level']??'national');
    $format = trim($_POST['format']??'league');
    $status = trim($_POST['status']??'upcoming');
    $max    = (int)($_POST['max_teams']??16);
    $start  = trim($_POST['start_date']??'');
    $end    = trim($_POST['end_date']??'');
    $desc   = trim($_POST['description']??'');
    $admin  = (int)($_POST['admin_user_id']??0);
    $logo   = $lg['logo'];
    if (!empty($_FILES['logo']['name'])) { $nl=upload_file('logo','logos'); if($nl){if($logo)@unlink(UPLOAD_PATH.'logos/'.$logo);$logo=$nl;} }
    if ($name && $sport) {
        mysqli_query($conn,"UPDATE leagues SET name='".esc($name)."',sport_id=$sport,federation_id=".($fed?:0).",season='".esc($season)."',gender='".esc($gender)."',age_category='".esc($age)."',level='".esc($level)."',format='".esc($format)."',status='".esc($status)."',max_teams=$max,start_date='".esc($start)."',end_date='".esc($end)."',description='".esc($desc)."',admin_user_id=".($admin?:0).",logo='".esc($logo)."' WHERE id=$id");
        if ($admin) { mysqli_query($conn,"DELETE FROM league_admins WHERE league_id=$id"); mysqli_query($conn,"INSERT IGNORE INTO league_admins (league_id,user_id) VALUES($id,$admin)"); }
        log_act('Edit League',$name,'leagues');
        go(BASE_URL.'/admin/leagues.php?ok=updated');
    }
}
$sports = db_rows("SELECT id,name,icon FROM sports WHERE active=1 ORDER BY sort_order");
$feds   = db_rows("SELECT id,name,abbreviation FROM federations WHERE active=1 ORDER BY name");
$admins = db_rows("SELECT id,full_name,username FROM users WHERE role IN('superadmin','league_admin') AND active=1 ORDER BY full_name");
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd">
  <div><h1>Edit <span>League</span></h1></div>
  <div class="hd-acts"><a href="leagues.php" class="btn btn-ghost btn-sm"><i data-lucide="arrow-left" class="w-4 h-4 inline"></i> Back</a></div>
</div>
<div class="card card-body" style="max-width:800px">
<form method="POST" enctype="multipart/form-data">
  <?=csrf_field()?>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
    <div class="fg"><label class="fl">League Name *</label><input name="name" class="fi" required value="<?=e($lg['name'])?>"></div>
    <div class="fg"><label class="fl">Season</label><input name="season" class="fi" value="<?=e($lg['season'])?>"></div>
    <div class="fg"><label class="fl">Sport *</label><select name="sport_id" class="fi" required><?php foreach($sports as $sp): ?><option value="<?=$sp['id']?>" <?=$lg['sport_id']==$sp['id']?'selected':''?>><?=e($sp['icon'].' '.$sp['name'])?></option><?php endforeach; ?></select></div>
    <div class="fg"><label class="fl">Federation</label><select name="federation_id" class="fi"><option value="">— None —</option><?php foreach($feds as $f): ?><option value="<?=$f['id']?>" <?=$lg['federation_id']==$f['id']?'selected':''?>><?=e($f['name'])?></option><?php endforeach; ?></select></div>
    <div class="fg"><label class="fl">Gender</label><select name="gender" class="fi"><?php foreach(['male'=>'Male','female'=>'Female','mixed'=>'Mixed','disabled'=>'Para/Disabled'] as $v=>$l): ?><option value="<?=$v?>" <?=$lg['gender']===$v?'selected':''?>><?=$l?></option><?php endforeach; ?></select></div>
    <div class="fg"><label class="fl">Age Category</label><select name="age_category" class="fi"><?php foreach(['senior','u20','u17','u15','u13','junior','veteran','all'] as $a): ?><option value="<?=$a?>" <?=$lg['age_category']===$a?'selected':''?>><?=ucfirst($a)?></option><?php endforeach; ?></select></div>
    <div class="fg"><label class="fl">Level</label><select name="level" class="fi"><?php foreach(['national','regional','district','school'] as $l): ?><option value="<?=$l?>" <?=$lg['level']===$l?'selected':''?>><?=ucfirst($l)?></option><?php endforeach; ?></select></div>
    <div class="fg"><label class="fl">Format</label><select name="format" class="fi"><?php foreach(['league','knockout','group+knockout','round_robin'] as $f): ?><option value="<?=$f?>" <?=$lg['format']===$f?'selected':''?>><?=ucfirst(str_replace('+',' + ',$f))?></option><?php endforeach; ?></select></div>
    <div class="fg"><label class="fl">Status</label><select name="status" class="fi"><?php foreach(['upcoming','active','completed','suspended'] as $s): ?><option value="<?=$s?>" <?=$lg['status']===$s?'selected':''?>><?=ucfirst($s)?></option><?php endforeach; ?></select></div>
    <div class="fg"><label class="fl">Max Teams</label><input name="max_teams" type="number" class="fi" value="<?=$lg['max_teams']?>" min="2" max="64"></div>
    <div class="fg"><label class="fl">Start Date</label><input name="start_date" type="date" class="fi" value="<?=e($lg['start_date']??'')?>"></div>
    <div class="fg"><label class="fl">End Date</label><input name="end_date" type="date" class="fi" value="<?=e($lg['end_date']??'')?>"></div>
    <div class="fg"><label class="fl">League Admin</label><select name="admin_user_id" class="fi"><option value="">— No admin —</option><?php foreach($admins as $a): ?><option value="<?=$a['id']?>" <?=$lg['admin_user_id']==$a['id']?'selected':''?>><?=e($a['full_name'])?> (<?=e($a['username'])?>)</option><?php endforeach; ?></select></div>
    <div class="fg"><label class="fl">Logo <?php if($lg['logo']): ?><img src="<?=UPLOAD_URL?>logos/<?=e($lg['logo'])?>" style="height:20px;vertical-align:middle;border-radius:50%"><?php endif; ?></label><input name="logo" type="file" class="fi" accept="image/*"></div>
  </div>
  <div class="fg"><label class="fl">Description</label><textarea name="description" class="fi" rows="3"><?=e($lg['description']??'')?></textarea></div>
  <button type="submit" class="btn btn-red">Update League</button>
</form>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
