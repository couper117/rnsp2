<?php $admin_title='Edit School'; require_once __DIR__ . '/../config.php'; include __DIR__ . '/includes/ah.php';
$id=(int)($_GET['id']??0); if(!$id) go('schools.php');
$sc=null; if($conn){$r=mysqli_query($conn,"SELECT * FROM schools WHERE id=$id LIMIT 1"); $sc=$r?mysqli_fetch_assoc($r):null;}
if(!$sc){echo '<div class="alert alert-err">School not found.</div>'; include __DIR__ . '/includes/af.php'; exit;}
$provs=[]; if($conn){$r=mysqli_query($conn,"SELECT * FROM provinces ORDER BY name"); while($r&&$row=mysqli_fetch_assoc($r)) $provs[]=$row;}
$dists=[]; if($conn){$r=mysqli_query($conn,"SELECT * FROM districts ORDER BY name"); while($r&&$row=mysqli_fetch_assoc($r)) $dists[]=$row;}
$err='';
if($_POST){
    csrf_check();
  $name=trim($_POST['name']??''); if(!$name){$err='Name required.';}
  else{
    $pid=(int)($_POST['province_id']??0); $did=(int)($_POST['district_id']??0);
    $cat=in_array($_POST['category']??'',['secondary','tvet','primary'])?$_POST['category']:'secondary';
    $f=['name','short_name','code','sector','cell','address','head_teacher','coordinator','coord_phone','coord_email','phone','email'];
    $sets=[]; foreach($f as $k) $sets[]="$k='".esc(trim($_POST[$k]??''))."'";
    $sets[]="category='$cat'"; $sets[]="province_id=".($pid?$pid:'NULL'); $sets[]="district_id=".($did?$did:'NULL');
    mysqli_query($conn,"UPDATE schools SET ".implode(',',$sets)." WHERE id=$id");
    log_act('edit_school',$name); go('schools.php?ok=1');
  }
}
$d=$sc;?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="schools.php">Schools</a><span>/</span>Edit</div>
<?php if($err):?><div class="alert alert-err"><?=e($err)?></div><?php endif;?>
<div class="fc"><div class="fc-title">Edit: <?=e($sc['name'])?></div><form method="POST">
    <?= csrf_field() ?>
<div class="fr"><div class="fg"><label class="fl">Name *</label><input type="text" name="name" class="fi" required value="<?=e($d['name'])?>"></div><div class="fg"><label class="fl">Short Name</label><input type="text" name="short_name" class="fi" value="<?=e($d['short_name']??'')?>"></div></div>
<div class="fr"><div class="fg"><label class="fl">Code</label><input type="text" name="code" class="fi" value="<?=e($d['code']??'')?>"></div><div class="fg"><label class="fl">Category</label><select name="category" class="fi"><?php foreach(['secondary','tvet','primary'] as $c):?><option value="<?=$c?>" <?=$d['category']===$c?'selected':''?>><?=ucfirst($c)?></option><?php endforeach;?></select></div></div>
<div class="fr"><div class="fg"><label class="fl">Province</label><select name="province_id" class="fi"><option value="">None</option><?php foreach($provs as $p):?><option value="<?=$p['id']?>" <?=$d['province_id']==$p['id']?'selected':''?>><?=e($p['name'])?></option><?php endforeach;?></select></div><div class="fg"><label class="fl">District</label><select name="district_id" class="fi"><option value="">None</option><?php foreach($dists as $di):?><option value="<?=$di['id']?>" <?=$d['district_id']==$di['id']?'selected':''?>><?=e($di['name'])?></option><?php endforeach;?></select></div></div>
<div class="fr"><div class="fg"><label class="fl">Sector</label><input type="text" name="sector" class="fi" value="<?=e($d['sector']??'')?>"></div><div class="fg"><label class="fl">Cell</label><input type="text" name="cell" class="fi" value="<?=e($d['cell']??'')?>"></div></div>
<div class="fg"><label class="fl">Address</label><textarea name="address" class="fi" rows="2"><?=e($d['address']??'')?></textarea></div>
<div class="fr"><div class="fg"><label class="fl">Head Teacher</label><input type="text" name="head_teacher" class="fi" value="<?=e($d['head_teacher']??'')?>"></div><div class="fg"><label class="fl">Coordinator</label><input type="text" name="coordinator" class="fi" value="<?=e($d['coordinator']??'')?>"></div></div>
<div class="fr"><div class="fg"><label class="fl">Coord Phone</label><input type="text" name="coord_phone" class="fi" value="<?=e($d['coord_phone']??'')?>"></div><div class="fg"><label class="fl">Coord Email</label><input type="email" name="coord_email" class="fi" value="<?=e($d['coord_email']??'')?>"></div></div>
<div class="fr"><div class="fg"><label class="fl">Phone</label><input type="text" name="phone" class="fi" value="<?=e($d['phone']??'')?>"></div><div class="fg"><label class="fl">Email</label><input type="email" name="email" class="fi" value="<?=e($d['email']??'')?>"></div></div>
<div style="display:flex;gap:9px"><button type="submit" class="btn btn-g">Update</button><a href="schools.php" class="btn btn-o">Cancel</a></div>
</form></div>
<?php include __DIR__ . '/includes/af.php';?>
