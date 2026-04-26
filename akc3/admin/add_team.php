<?php $admin_title='Add Team'; require_once __DIR__ . '/../config.php'; include __DIR__ . '/includes/ah.php';
$schools=[]; if($conn){$r=mysqli_query($conn,"SELECT id,name FROM schools WHERE active=1 ORDER BY name"); while($r&&$row=mysqli_fetch_assoc($r)) $schools[]=$row;}
$sports=[]; if($conn){$r=mysqli_query($conn,"SELECT id,name FROM sports WHERE active=1 ORDER BY name"); while($r&&$row=mysqli_fetch_assoc($r)) $sports[]=$row;}
$pre_school=(int)($_GET['school']??0); $err='';
if($_POST){
    csrf_check();
  $sid=(int)($_POST['school_id']??0); $spid=(int)($_POST['sport_id']??0);
  if(!$sid||!$spid){$err='School and sport are required.';}
  else{
    $g=esc($_POST['gender']??'male'); $ac=esc($_POST['age_category']??'U17'); $lv=esc($_POST['level']??'district');
    $co=esc(trim($_POST['coach']??'')); $cp=esc(trim($_POST['coach_phone']??'')); $in=(isset($_POST['incl'])&&$_POST['incl'])?1:0;
    mysqli_query($conn,"INSERT INTO teams(school_id,sport_id,gender,age_category,level,coach_name,coach_phone,is_inclusive) VALUES($sid,$spid,'$g','$ac','$lv','$co','$cp',$in)");
    log_act('add_team',"School $sid Sport $spid"); go('teams.php?ok=1');
  }
}?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="teams.php">Teams</a><span>/</span>Add</div>
<?php if($err):?><div class="alert alert-err"><?=e($err)?></div><?php endif;?>
<div class="fc"><div class="fc-title">Add New Team</div><form method="POST">
    <?= csrf_field() ?>
<div class="fr"><div class="fg"><label class="fl">School *</label><select name="school_id" class="fi" required><option value="">Select School</option><?php foreach($schools as $s):?><option value="<?=$s['id']?>" <?=$pre_school==$s['id']?'selected':''?>><?=e($s['name'])?></option><?php endforeach;?></select></div>
<div class="fg"><label class="fl">Sport *</label><select name="sport_id" class="fi" required><option value="">Select Sport</option><?php foreach($sports as $sp):?><option value="<?=$sp['id']?>"><?=e($sp['name'])?></option><?php endforeach;?></select></div></div>
<div class="fr3"><div class="fg"><label class="fl">Gender</label><select name="gender" class="fi"><option value="male">Male</option><option value="female">Female</option><option value="mixed">Mixed</option><option value="inclusive">Inclusive</option></select></div>
<div class="fg"><label class="fl">Age Category</label><select name="age_category" class="fi"><option>U13</option><option>U15</option><option selected>U17</option><option>U20</option><option>Open</option></select></div>
<div class="fg"><label class="fl">Level</label><select name="level" class="fi"><option value="cell">Cell</option><option value="sector">Sector</option><option value="district" selected>District</option><option value="province">Province</option><option value="national">National</option></select></div></div>
<div class="fr"><div class="fg"><label class="fl">Coach Name</label><input type="text" name="coach" class="fi"></div><div class="fg"><label class="fl">Coach Phone</label><input type="text" name="coach_phone" class="fi"></div></div>
<div class="fg"><label style="display:flex;align-items:center;gap:7px;font-family:var(--fd);font-size:.68rem;letter-spacing:1px;text-transform:uppercase;cursor:pointer"><input type="checkbox" name="incl" value="1"> Inclusive Team</label></div>
<div style="display:flex;gap:9px"><button type="submit" class="btn btn-g">Save Team</button><a href="teams.php" class="btn btn-o">Cancel</a></div>
</form></div>
<?php include __DIR__ . '/includes/af.php';?>
