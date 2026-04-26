<?php $admin_title='Add School'; require_once __DIR__ . '/../config.php'; include __DIR__ . '/includes/ah.php';
$provs=[]; if($conn){$r=mysqli_query($conn,"SELECT * FROM provinces ORDER BY name"); while($r&&$row=mysqli_fetch_assoc($r)) $provs[]=$row;}
$dists=[]; if($conn){$r=mysqli_query($conn,"SELECT * FROM districts ORDER BY name"); while($r&&$row=mysqli_fetch_assoc($r)) $dists[]=$row;}
$err='';
if($_POST){
    csrf_check();
  $name=trim($_POST['name']??''); if(!$name){$err='School name is required.';}
  else{
    $pid=(int)($_POST['province_id']??0); $did=(int)($_POST['district_id']??0);
    $cat=in_array($_POST['category']??'',['secondary','tvet','primary'])?$_POST['category']:'secondary';
    $f=['name','short_name','code','sector','cell','address','head_teacher','coordinator','coord_phone','coord_email','phone','email'];
    $v=[]; foreach($f as $k) $v[$k]=esc(trim($_POST[$k]??''));
    mysqli_query($conn,"INSERT INTO schools(name,short_name,code,category,province_id,district_id,sector,cell,address,head_teacher,coordinator,coord_phone,coord_email,phone,email) VALUES('{$v['name']}','{$v['short_name']}','{$v['code']}','$cat',".($pid?$pid:'NULL').",".($did?$did:'NULL').",'{$v['sector']}','{$v['cell']}','{$v['address']}','{$v['head_teacher']}','{$v['coordinator']}','{$v['coord_phone']}','{$v['coord_email']}','{$v['phone']}','{$v['email']}')");
    log_act('add_school',$name); go('schools.php?ok=1');
  }
}?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="schools.php">Schools</a><span>/</span>Add</div>
<?php if($err):?><div class="alert alert-err"><?=e($err)?></div><?php endif;?>
<div class="fc"><div class="fc-title">Add New School</div><form method="POST">
    <?= csrf_field() ?>
<div class="fr"><div class="fg"><label class="fl">School Name *</label><input type="text" name="name" class="fi" required></div><div class="fg"><label class="fl">Short Name</label><input type="text" name="short_name" class="fi"></div></div>
<div class="fr"><div class="fg"><label class="fl">Code</label><input type="text" name="code" class="fi"></div><div class="fg"><label class="fl">Category</label><select name="category" class="fi"><option value="secondary">Secondary</option><option value="tvet">TVET</option><option value="primary">Primary</option></select></div></div>
<div class="fr"><div class="fg"><label class="fl">Province</label><select name="province_id" class="fi"><option value="">None</option><?php foreach($provs as $p):?><option value="<?=$p['id']?>"><?=e($p['name'])?></option><?php endforeach;?></select></div><div class="fg"><label class="fl">District</label><select name="district_id" class="fi"><option value="">None</option><?php foreach($dists as $d):?><option value="<?=$d['id']?>"><?=e($d['name'])?></option><?php endforeach;?></select></div></div>
<div class="fr"><div class="fg"><label class="fl">Sector</label><input type="text" name="sector" class="fi"></div><div class="fg"><label class="fl">Cell</label><input type="text" name="cell" class="fi"></div></div>
<div class="fg"><label class="fl">Address</label><textarea name="address" class="fi" rows="2"></textarea></div>
<div class="fr"><div class="fg"><label class="fl">Head Teacher</label><input type="text" name="head_teacher" class="fi"></div><div class="fg"><label class="fl">Sports Coordinator</label><input type="text" name="coordinator" class="fi"></div></div>
<div class="fr"><div class="fg"><label class="fl">Coordinator Phone</label><input type="text" name="coord_phone" class="fi"></div><div class="fg"><label class="fl">Coordinator Email</label><input type="email" name="coord_email" class="fi"></div></div>
<div class="fr"><div class="fg"><label class="fl">School Phone</label><input type="text" name="phone" class="fi"></div><div class="fg"><label class="fl">School Email</label><input type="email" name="email" class="fi"></div></div>
<div style="display:flex;gap:9px"><button type="submit" class="btn btn-g">Save School</button><a href="schools.php" class="btn btn-o">Cancel</a></div>
</form></div>
<?php include __DIR__ . '/includes/af.php';?>
