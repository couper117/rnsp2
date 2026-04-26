<?php $admin_title='Edit Player'; require_once __DIR__ . '/../config.php'; include __DIR__ . '/includes/ah.php';
$id=(int)($_GET['id']??0); if(!$id) go('players.php');
$pl=null; if($conn){$r=mysqli_query($conn,"SELECT * FROM players WHERE id=$id LIMIT 1"); $pl=$r?mysqli_fetch_assoc($r):null;}
if(!$pl){echo '<div class="alert alert-err">Not found.</div>'; include __DIR__ . '/includes/af.php'; exit;}
$teams=[]; if($conn){$r=mysqli_query($conn,"SELECT t.id,t.age_category,t.gender,sp.name spn,s.name sn FROM teams t JOIN schools s ON t.school_id=s.id JOIN sports sp ON t.sport_id=sp.id WHERE t.active=1 ORDER BY s.name,sp.name"); while($r&&$row=mysqli_fetch_assoc($r)) $teams[]=$row;}
$err='';
if($_POST){
    csrf_check();
  $fn=trim($_POST['full_name']??''); $dob=trim($_POST['dob']??'');
  if(!$fn||!$dob){$err='Name and DOB required.';}
  else{
    $tid=(int)($_POST['team_id']??0); $g=esc($_POST['gender']??'male'); $ac=esc($_POST['age_category']??'U17');
    $pos=esc(trim($_POST['position']??'')); $jn=(int)($_POST['jersey']??0); $jns=$jn?$jn:'NULL';
    $idn=esc(trim($_POST['id_number']??'')); $idt=esc($_POST['id_type']??'national_id');
    $vf=(isset($_POST['verified'])&&$_POST['verified'])?1:0; $dis=(isset($_POST['disability'])&&$_POST['disability'])?1:0;
    mysqli_query($conn,"UPDATE players SET team_id=$tid,full_name='".esc($fn)."',dob='".esc($dob)."',gender='$g',age_category='$ac',position='$pos',jersey=$jns,id_number='$idn',id_type='$idt',doc_verified=$vf,has_disability=$dis WHERE id=$id");
    log_act('edit_player',$fn); go('players.php?ok=1');
  }
}?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="players.php">Players</a><span>/</span>Edit</div>
<?php if($err):?><div class="alert alert-err"><?=e($err)?></div><?php endif;?>
<div class="fc"><div class="fc-title">Edit: <?=e($pl['full_name'])?></div><form method="POST">
    <?= csrf_field() ?>
<div class="fg"><label class="fl">Team</label><select name="team_id" class="fi"><?php foreach($teams as $t):?><option value="<?=$t['id']?>" <?=$pl['team_id']==$t['id']?'selected':''?>><?=e($t['sn'].' — '.$t['spn'].' '.$t['age_category'])?></option><?php endforeach;?></select></div>
<div class="fr"><div class="fg"><label class="fl">Full Name *</label><input type="text" name="full_name" class="fi" required value="<?=e($pl['full_name'])?>"></div><div class="fg"><label class="fl">Date of Birth *</label><input type="date" name="dob" class="fi" required value="<?=e($pl['dob'])?>"></div></div>
<div class="fr3"><div class="fg"><label class="fl">Gender</label><select name="gender" class="fi"><?php foreach(['male','female'] as $g):?><option value="<?=$g?>" <?=$pl['gender']===$g?'selected':''?>><?=ucfirst($g)?></option><?php endforeach;?></select></div><div class="fg"><label class="fl">Age Category</label><select name="age_category" class="fi"><?php foreach(['U13','U15','U17','U20','Open'] as $a):?><option value="<?=$a?>" <?=$pl['age_category']===$a?'selected':''?>><?=$a?></option><?php endforeach;?></select></div><div class="fg"><label class="fl">Jersey No.</label><input type="number" name="jersey" class="fi" min="1" max="99" value="<?=e($pl['jersey']??'')?>"></div></div>
<div class="fr"><div class="fg"><label class="fl">Position</label><input type="text" name="position" class="fi" value="<?=e($pl['position']??'')?>"></div><div class="fg"><label class="fl">ID Number</label><input type="text" name="id_number" class="fi" value="<?=e($pl['id_number']??'')?>"></div></div>
<div class="fr"><div class="fg"><label class="fl">Doc Type</label><select name="id_type" class="fi"><?php foreach(['national_id'=>'National ID','birth_cert'=>'Birth Certificate','passport'=>'Passport'] as $k=>$v):?><option value="<?=$k?>" <?=$pl['id_type']===$k?'selected':''?>><?=$v?></option><?php endforeach;?></select></div>
<div class="fg"><label class="fl" style="margin-bottom:10px">Options</label><div style="display:flex;flex-direction:column;gap:7px"><label style="display:flex;align-items:center;gap:7px;font-size:.84rem;cursor:pointer"><input type="checkbox" name="verified" value="1" <?=$pl['doc_verified']?'checked':''?>> Verified</label><label style="display:flex;align-items:center;gap:7px;font-size:.84rem;cursor:pointer"><input type="checkbox" name="disability" value="1" <?=$pl['has_disability']?'checked':''?>> Disability</label></div></div></div>
<div style="display:flex;gap:9px"><button type="submit" class="btn btn-g">Update</button><a href="players.php" class="btn btn-o">Cancel</a></div>
</form></div>
<?php include __DIR__ . '/includes/af.php';?>
