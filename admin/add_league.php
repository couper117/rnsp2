<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Add / Edit League';
require_admin();
$edit_id = (int)($_GET['edit'] ?? 0);
$lg = null;
if ($edit_id) { $lg = db_row("SELECT * FROM leagues WHERE id=$edit_id"); if (!$lg) go(BASE_URL.'/admin/leagues.php'); $admin_title='Edit League'; }
$sports = db_rows("SELECT id,icon,name FROM sports WHERE active=1 ORDER BY sort_order");
$feds   = db_rows("SELECT id,name,abbreviation FROM federations WHERE active=1 ORDER BY name");
$admins = db_rows("SELECT id,full_name,email FROM users WHERE role IN('admin','league_admin','superadmin') AND active=1 ORDER BY full_name");
$err = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $name   = trim($_POST['name']??''); $sport  = (int)($_POST['sport_id']??0); $fed = (int)($_POST['federation_id']??0)?:'NULL';
    $season = trim($_POST['season']??'2025/2026'); $gender = trim($_POST['gender']??'male');
    $age    = trim($_POST['age_category']??'senior'); $level  = trim($_POST['level']??'national');
    $format = trim($_POST['format']??'league'); $status2= trim($_POST['status']??'upcoming');
    $start  = trim($_POST['start_date']??''); $end    = trim($_POST['end_date']??'');
    $max    = (int)($_POST['max_teams']??16); $adm   = (int)($_POST['admin_user_id']??0)?:'NULL';
    $desc   = trim($_POST['description']??'');
    if (!$name||!$sport) { $err='League name and sport are required.'; }
    else {
        $slug = slugify($name.'-'.$season);
        if ($edit_id) {
            mysqli_query($conn,"UPDATE leagues SET name='".esc($name)."',slug='".esc($slug)."',sport_id=$sport,federation_id=$fed,season='".esc($season)."',gender='".esc($gender)."',age_category='".esc($age)."',level='".esc($level)."',format='".esc($format)."',status='".esc($status2)."',start_date='".esc($start)."',end_date='".esc($end)."',max_teams=$max,admin_user_id=$adm,description='".esc($desc)."' WHERE id=$edit_id");
            log_act('Edit League',$name,'leagues');
        } else {
            mysqli_query($conn,"INSERT INTO leagues (name,slug,sport_id,federation_id,season,gender,age_category,level,format,status,start_date,end_date,max_teams,admin_user_id,description) VALUES('".esc($name)."','".esc($slug)."',$sport,$fed,'".esc($season)."','".esc($gender)."','".esc($age)."','".esc($level)."','".esc($format)."','".esc($status2)."','".esc($start)."','".esc($end)."',$max,$adm,'".esc($desc)."')");
            log_act('Add League',$name,'leagues');
        }
        go(BASE_URL.'/admin/leagues.php?ok=saved');
    }
}
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd"><div><h1><?=$edit_id?'Edit':'Add'?> <span>League</span></h1></div><div class="hd-acts"><a href="leagues.php" class="btn btn-ghost btn-sm"><i data-lucide="arrow-left" class="w-4 h-4 inline"></i> Back</a></div></div>
<?php if($err): ?><div class="alert alert-error"><?=e($err)?></div><?php endif; ?>
<form method="POST">
<?= csrf_field() ?>
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start">
<div class="card"><div class="card-header"><h3>League Details</h3></div><div class="card-body">
  <div class="fg"><label class="fl">League Name <span style="color:var(--red)">*</span></label><input type="text" name="name" class="fi" required value="<?=e($lg['name']??'')?>"></div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
    <div class="fg"><label class="fl">Sport <span style="color:var(--red)">*</span></label>
      <select name="sport_id" class="fi" required><option value="">— Select —</option>
      <?php foreach($sports as $sp): ?><option value="<?=$sp['id']?>" <?=($lg&&$lg['sport_id']==$sp['id'])?'selected':''?>><?=e($sp['icon'])?> <?=e($sp['name'])?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="fg"><label class="fl">Federation</label>
      <select name="federation_id" class="fi"><option value="">— None —</option>
      <?php foreach($feds as $fed): ?><option value="<?=$fed['id']?>" <?=($lg&&$lg['federation_id']==$fed['id'])?'selected':''?>><?=e($fed['abbreviation'])?> — <?=e($fed['name'])?></option><?php endforeach; ?>
      </select>
    </div>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
    <div class="fg"><label class="fl">Season</label><input type="text" name="season" class="fi" value="<?=e($lg['season']??'2025/2026')?>"></div>
    <div class="fg"><label class="fl">Max Teams</label><input type="number" name="max_teams" class="fi" min="2" value="<?=(int)($lg['max_teams']??16)?>"></div>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
    <div class="fg"><label class="fl">Gender / Category</label>
      <select name="gender" class="fi">
        <?php foreach(['male'=>'Male','female'=>'Female','mixed'=>'Mixed','disabled'=>'Para / Disabled'] as $v=>$l): ?><option value="<?=$v?>" <?=($lg&&$lg['gender']===$v)?'selected':''?>><?=$l?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="fg"><label class="fl">Age Category</label>
      <select name="age_category" class="fi">
        <?php foreach(['senior','u20','u17','u15','u13','junior','veteran','all'] as $a): ?><option value="<?=$a?>" <?=($lg&&$lg['age_category']===$a)?'selected':''?>><?=ucfirst($a)?></option><?php endforeach; ?>
      </select>
    </div>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
    <div class="fg"><label class="fl">Level</label>
      <select name="level" class="fi">
        <?php foreach(['national','regional','district','school'] as $lv): ?><option value="<?=$lv?>" <?=($lg&&$lg['level']===$lv)?'selected':''?>><?=ucfirst($lv)?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="fg"><label class="fl">Format</label>
      <select name="format" class="fi">
        <?php foreach(['league'=>'League (Round Robin)','knockout'=>'Knockout','group+knockout'=>'Group + Knockout','round_robin'=>'Round Robin'] as $v=>$l): ?><option value="<?=$v?>" <?=($lg&&$lg['format']===$v)?'selected':''?>><?=$l?></option><?php endforeach; ?>
      </select>
    </div>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
    <div class="fg"><label class="fl">Start Date</label><input type="date" name="start_date" class="fi" value="<?=e($lg['start_date']??'')?>"></div>
    <div class="fg"><label class="fl">End Date</label><input type="date" name="end_date" class="fi" value="<?=e($lg['end_date']??'')?>"></div>
  </div>
  <div class="fg"><label class="fl">Description</label><textarea name="description" class="fi" rows="3"><?=e($lg['description']??'')?></textarea></div>
</div></div>
<div>
  <div class="card" style="margin-bottom:14px"><div class="card-header"><h3>Status &amp; Admin</h3></div><div class="card-body">
    <div class="fg"><label class="fl">League Status</label>
      <select name="status" class="fi">
        <?php foreach(['upcoming','active','completed','suspended'] as $s): ?><option value="<?=$s?>" <?=($lg&&$lg['status']===$s)?'selected':''?>><?=ucfirst($s)?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="fg"><label class="fl">Assign League Admin</label>
      <select name="admin_user_id" class="fi"><option value="">— No Admin —</option>
      <?php foreach($admins as $a): ?><option value="<?=$a['id']?>" <?=($lg&&$lg['admin_user_id']==$a['id'])?'selected':''?>><?=e($a['full_name'])?></option><?php endforeach; ?>
      </select>
    </div>
  </div></div>
  <button type="submit" class="btn btn-red btn-lg" style="width:100%"><?=$edit_id?' Update League':'+ Create League'?></button>
</div>
</div>
</form>
<?php include __DIR__.'/includes/af.php'; ?>
