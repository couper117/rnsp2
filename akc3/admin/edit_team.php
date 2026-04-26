<?php $admin_title='Edit Team'; require_once __DIR__ . '/../config.php'; include __DIR__ . '/includes/ah.php';
$id=(int)($_GET['id']??0); if(!$id) go('teams.php');
$tm=null; if($conn){$r=mysqli_query($conn,"SELECT * FROM teams WHERE id=$id LIMIT 1"); $tm=$r?mysqli_fetch_assoc($r):null;}
if(!$tm){echo '<div class="alert alert-err">Not found.</div>'; include __DIR__ . '/includes/af.php'; exit;}
$schools=[]; if($conn){$r=mysqli_query($conn,"SELECT id,name FROM schools WHERE active=1 ORDER BY name"); while($r&&$row=mysqli_fetch_assoc($r)) $schools[]=$row;}
$sports=[]; if($conn){$r=mysqli_query($conn,"SELECT id,name FROM sports WHERE active=1 ORDER BY name"); while($r&&$row=mysqli_fetch_assoc($r)) $sports[]=$row;}
$err='';
if($_POST){
    csrf_check();
  $sid=(int)($_POST['school_id']??0); $spid=(int)($_POST['sport_id']??0);
  if(!$sid||!$spid){$err='School and sport required.';}
  else{
    $g=esc($_POST['gender']??'male'); $ac=esc($_POST['age_category']??'U17'); $lv=esc($_POST['level']??'district');
    $co=esc(trim($_POST['coach']??'')); $cp=esc(trim($_POST['coach_phone']??'')); $in=(isset($_POST['incl'])&&$_POST['incl'])?1:0;
    mysqli_query($conn,"UPDATE teams SET school_id=$sid,sport_id=$spid,gender='$g',age_category='$ac',level='$lv',coach_name='$co',coach_phone='$cp',is_inclusive=$in WHERE id=$id");
    log_act('edit_team',$id); go('teams.php?ok=1');
  }
}?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="teams.php">Teams</a><span>/</span>Edit</div>
<?php if($err):?><div class="alert alert-err"><?=e($err)?></div><?php endif;?>
<div class="fc"><div class="fc-title">Edit Team</div><form method="POST">
    <?= csrf_field() ?>
<div class="fr"><div class="fg"><label class="fl">School *</label><select name="school_id" class="fi" required><?php foreach($schools as $s):?><option value="<?=$s['id']?>" <?=$tm['school_id']==$s['id']?'selected':''?>><?=e($s['name'])?></option><?php endforeach;?></select></div>
<div class="fg"><label class="fl">Sport *</label><select name="sport_id" class="fi" required><?php foreach($sports as $sp):?><option value="<?=$sp['id']?>" <?=$tm['sport_id']==$sp['id']?'selected':''?>><?=e($sp['name'])?></option><?php endforeach;?></select></div></div>
<div class="fr3"><div class="fg"><label class="fl">Gender</label><select name="gender" class="fi"><?php foreach(['male','female','mixed','inclusive'] as $g):?><option value="<?=$g?>" <?=$tm['gender']===$g?'selected':''?>><?=ucfirst($g)?></option><?php endforeach;?></select></div>
<div class="fg"><label class="fl">Age Category</label><select name="age_category" class="fi"><?php foreach(['U13','U15','U17','U20','Open'] as $a):?><option value="<?=$a?>" <?=$tm['age_category']===$a?'selected':''?>><?=$a?></option><?php endforeach;?></select></div>
<div class="fg"><label class="fl">Level</label><select name="level" class="fi"><?php foreach(['cell','sector','district','province','national'] as $l):?><option value="<?=$l?>" <?=$tm['level']===$l?'selected':''?>><?=ucfirst($l)?></option><?php endforeach;?></select></div></div>
<div class="fr"><div class="fg"><label class="fl">Coach Name</label><input type="text" name="coach" class="fi" value="<?=e($tm['coach_name']??'')?>"></div><div class="fg"><label class="fl">Coach Phone</label><input type="text" name="coach_phone" class="fi" value="<?=e($tm['coach_phone']??'')?>"></div></div>
<div class="fg"><label style="display:flex;align-items:center;gap:7px;cursor:pointer;font-family:var(--fd);font-size:.68rem;letter-spacing:1px;text-transform:uppercase"><input type="checkbox" name="incl" value="1" <?=$tm['is_inclusive']?'checked':''?>> Inclusive Team</label></div>
<div style="display:flex;gap:9px"><button type="submit" class="btn btn-g">Update</button><a href="teams.php" class="btn btn-o">Cancel</a></div>
</form></div>
<?php include __DIR__ . '/includes/af.php';?>
