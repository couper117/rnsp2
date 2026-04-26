<?php $admin_title='Add Player'; require_once __DIR__ . '/../config.php'; include __DIR__ . '/includes/ah.php';
$teams=[]; if($conn){$r=mysqli_query($conn,"SELECT t.id,t.age_category,t.gender,sp.name spn,s.name sn FROM teams t JOIN schools s ON t.school_id=s.id JOIN sports sp ON t.sport_id=sp.id WHERE t.active=1 ORDER BY s.name,sp.name"); while($r&&$row=mysqli_fetch_assoc($r)) $teams[]=$row;}
$err='';
if($_POST){
    csrf_check();
  $tid=(int)($_POST['team_id']??0); $fn=trim($_POST['full_name']??''); $dob=trim($_POST['dob']??'');
  if(!$tid||!$fn||!$dob){$err='Team, name and DOB are required.';}
  else{
    $tr=mysqli_query($conn,"SELECT school_id FROM teams WHERE id=$tid LIMIT 1");
    $sid=($tr&&$trow=mysqli_fetch_assoc($tr))?(int)$trow['school_id']:'NULL';
    $g=esc($_POST['gender']??'male'); $ac=esc($_POST['age_category']??'U17');
    $pos=esc(trim($_POST['position']??'')); $jn=(int)($_POST['jersey']??0); $jns=$jn?$jn:'NULL';
    $idn=esc(trim($_POST['id_number']??'')); $idt=esc($_POST['id_type']??'national_id');
    $vf=(isset($_POST['verified'])&&$_POST['verified'])?1:0; $dis=(isset($_POST['disability'])&&$_POST['disability'])?1:0;
    mysqli_query($conn,"INSERT INTO players(team_id,school_id,full_name,dob,gender,age_category,position,jersey,id_number,id_type,doc_verified,has_disability) VALUES($tid,$sid,'".esc($fn)."','".esc($dob)."','$g','$ac','$pos',$jns,'$idn','$idt',$vf,$dis)");
    log_act('add_player',$fn); go('players.php?ok=1');
  }
}?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="players.php">Players</a><span>/</span>Add</div>
<?php if($err):?><div class="alert alert-err"><?=e($err)?></div><?php endif;?>
<div class="fc"><div class="fc-title">Add New Player</div><form method="POST">
    <?= csrf_field() ?>
<div class="fg"><label class="fl">Team *</label><select name="team_id" class="fi" required><option value="">Select Team</option><?php foreach($teams as $t):?><option value="<?=$t['id']?>"><?=e($t['sn'].' — '.$t['spn'].' '.$t['age_category'].' '.ucfirst($t['gender']))?></option><?php endforeach;?></select></div>
<div class="fr"><div class="fg"><label class="fl">Full Name *</label><input type="text" name="full_name" class="fi" required></div><div class="fg"><label class="fl">Date of Birth *</label><input type="date" name="dob" class="fi" required></div></div>
<div class="fr3"><div class="fg"><label class="fl">Gender</label><select name="gender" class="fi"><option value="male">Male</option><option value="female">Female</option></select></div><div class="fg"><label class="fl">Age Category</label><select name="age_category" class="fi"><option>U13</option><option>U15</option><option selected>U17</option><option>U20</option><option>Open</option></select></div><div class="fg"><label class="fl">Jersey No.</label><input type="number" name="jersey" class="fi" min="1" max="99"></div></div>
<div class="fr"><div class="fg"><label class="fl">Position / Event</label><input type="text" name="position" class="fi" placeholder="Goalkeeper, Sprinter…"></div><div class="fg"><label class="fl">ID / Cert Number</label><input type="text" name="id_number" class="fi"></div></div>
<div class="fr"><div class="fg"><label class="fl">Doc Type</label><select name="id_type" class="fi"><option value="national_id">National ID</option><option value="birth_cert">Birth Certificate</option><option value="passport">Passport</option></select></div>
<div class="fg"><label class="fl" style="margin-bottom:10px">Options</label><div style="display:flex;flex-direction:column;gap:7px"><label style="display:flex;align-items:center;gap:7px;font-size:.84rem;cursor:pointer"><input type="checkbox" name="verified" value="1"> Document Verified</label><label style="display:flex;align-items:center;gap:7px;font-size:.84rem;cursor:pointer"><input type="checkbox" name="disability" value="1"> Has Disability</label></div></div></div>
<div style="display:flex;gap:9px"><button type="submit" class="btn btn-g">Save Player</button><a href="players.php" class="btn btn-o">Cancel</a></div>
</form></div>
<?php include __DIR__ . '/includes/af.php';?>
