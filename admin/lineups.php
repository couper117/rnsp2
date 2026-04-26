<?php
require_once __DIR__ . '/../config.php';
$admin_title='Lineups';
require_admin();
$fid=(int)($_GET['fixture']??0);
// Get fixtures needing lineups
$upcoming=[];
$r=mysqli_query($conn,"SELECT f.*,ht.name hname,at.name aname,l.name lname FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id WHERE f.status IN('scheduled','live') ORDER BY f.match_date ASC LIMIT 20");
if($r) while($row=mysqli_fetch_assoc($r)) $upcoming[]=$row;
$fix=null;
if ($fid&&$conn) { $r=mysqli_query($conn,"SELECT f.*,ht.name hname,ht.id htid,at.name aname,at.id atid FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id WHERE f.id=$fid LIMIT 1"); $fix=$r?mysqli_fetch_assoc($r):null; }

if ($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['save_lineup'])&&$fid&&$fix) {
  csrf_check();
  $tid=(int)$_POST['team_id'];
  mysqli_query($conn,"DELETE FROM lineups WHERE fixture_id=$fid AND team_id=$tid");
  $players=$_POST['player_id']??[];
  $positions=$_POST['position']??[];
  $jerseys=$_POST['jersey_no']??[];
  $starters=$_POST['is_starter']??[];
  $captain=(int)($_POST['captain_id']??0);
  foreach($players as $i=>$pid) {
    $pid=(int)$pid; if(!$pid) continue;
    $pos=esc($positions[$i]??''); $jn=(int)($jerseys[$i]??0); $is_s=in_array($i,$starters)?1:0; $is_c=($pid===$captain)?1:0;
    mysqli_query($conn,"INSERT INTO lineups (fixture_id,team_id,player_id,position,jersey_no,is_starter,is_captain) VALUES($fid,$tid,$pid,'$pos',$jn,$is_s,$is_c)");
  }
  log_act('Save Lineup',"Fixture $fid, Team $tid",'lineup');
  go(BASE_URL.'/admin/lineups.php?fixture='.$fid.'&ok=1');
}

$hlineup=$alineup=[]; $hplayers=$aplayers=[];
if ($fix) {
  $r=mysqli_query($conn,"SELECT li.*,p.full_name pname FROM lineups li JOIN players p ON p.id=li.player_id WHERE li.fixture_id=$fid AND li.team_id=".(int)$fix['htid']." ORDER BY li.is_starter DESC,li.jersey_no"); if($r) while($row=mysqli_fetch_assoc($r)) $hlineup[]=$row;
  $r=mysqli_query($conn,"SELECT li.*,p.full_name pname FROM lineups li JOIN players p ON p.id=li.player_id WHERE li.fixture_id=$fid AND li.team_id=".(int)$fix['atid']." ORDER BY li.is_starter DESC,li.jersey_no"); if($r) while($row=mysqli_fetch_assoc($r)) $alineup[]=$row;
  $r=mysqli_query($conn,"SELECT id,full_name,jersey_number,position FROM players WHERE team_id=".(int)$fix['htid']." AND active=1 AND status='verified' ORDER BY jersey_number"); if($r) while($row=mysqli_fetch_assoc($r)) $hplayers[]=$row;
  $r=mysqli_query($conn,"SELECT id,full_name,jersey_number,position FROM players WHERE team_id=".(int)$fix['atid']." AND active=1 AND status='verified' ORDER BY jersey_number"); if($r) while($row=mysqli_fetch_assoc($r)) $aplayers[]=$row;
}
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd"><div><h1>Match <span>Lineups</span></h1></div></div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-ok" data-auto-dismiss="4000"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Lineup saved!</div><?php endif; ?>
<div class="g2">
<div>
  <div class="card card-b mb-16">
    <div style="font-family:var(--fh);font-weight:700;margin-bottom:12px">Select Fixture</div>
    <?php foreach($upcoming as $f): ?>
    <a href="lineups.php?fixture=<?=$f['id']?>" style="display:block;padding:10px;background:<?=$fid==$f['id']?'var(--rg)':'var(--d4)'?>;border-radius:6px;margin-bottom:6px;border:1px solid <?=$fid==$f['id']?'rgba(220,38,38,.3)':'var(--bo)'">
      <div style="font-size:.8rem;font-weight:600"><?=e($f['hname'])?> vs <?=e($f['aname'])?></div>
      <div style="font-size:.68rem;color:var(--mu)"><?=e($f['lname'])?>  &middot;  <?=$f['match_date']?date('d M H:i',strtotime($f['match_date'])):'TBD'?></div>
    </a>
    <?php endforeach; ?>
  </div>
</div>
<div>
<?php if($fix): ?>
  <div class="alert alert-info mb-16"><i data-lucide="clipboard-list" class="w-4 h-4 inline"></i> Lineups for: <strong><?=e($fix['hname'])?> vs <?=e($fix['aname'])?></strong></div>
  <?php foreach([['htid','hname',$hplayers,$hlineup],['atid','aname',$aplayers,$alineup]] as [$tidkey,$namekey,$squad,$lineup]): ?>
  <div class="card card-b mb-16">
    <div style="font-family:var(--fh);font-weight:700;margin-bottom:14px;color:var(--gold)"><?=e($fix[$namekey])?> Lineup</div>
    <form method="POST">
      <?=csrf_field()?>
      <input type="hidden" name="team_id" value="<?=$fix[$tidkey]?>">
      <div class="fg"><label class="fl">Captain</label>
        <select name="captain_id" class="fi"><option value="">— Select —</option>
          <?php foreach($squad as $p): ?><option value="<?=$p['id']?>"><?=$p['jersey_number']?:''?> <?=e($p['full_name'])?></option><?php endforeach;?>
        </select>
      </div>
      <?php foreach($squad as $i=>$p): ?>
      <div style="display:grid;grid-template-columns:24px 1fr 80px 50px auto;gap:8px;align-items:center;padding:5px 0;border-bottom:1px solid var(--bo)">
        <input type="checkbox" name="is_starter[]" value="<?=$i?>" <?=count($lineup)<11?'checked':''?> style="accent-color:var(--red)">
        <input type="hidden" name="player_id[]" value="<?=$p['id']?>">
        <span style="font-size:.8rem"><?=$p['jersey_number']?:'-'?> <?=e($p['full_name'])?></span>
        <input name="position[]" class="fi" style="padding:4px 7px;font-size:.74rem" placeholder="Pos" value="<?=e($p['position']??'')?>">
        <input name="jersey_no[]" type="number" class="fi" style="padding:4px 7px;font-size:.74rem;text-align:center" value="<?=$p['jersey_number']?:''?>">
        <span style="font-size:.66rem;color:var(--mu)">starter?</span>
      </div>
      <?php endforeach; ?>
      <button type="submit" name="save_lineup" class="btn btn-red btn-block mt-12"> Save Lineup</button>
    </form>
  </div>
  <?php endforeach; ?>
<?php else: ?><div class="empty-state"><div class="ico"><i data-lucide="clipboard-list" class="w-4 h-4 inline"></i></div>Select a fixture to manage lineups.</div><?php endif; ?>
</div>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
