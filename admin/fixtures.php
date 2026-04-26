<?php
require_once __DIR__ . '/../config.php';
$admin_title='Fixtures';
require_admin();
// Delete
if (isset($_GET['del'])) { $id=(int)$_GET['del']; mysqli_query($conn,"DELETE FROM fixtures WHERE id=$id"); log_act('Delete Fixture',"ID $id",'fixture'); go(BASE_URL.'/admin/fixtures.php?ok=1'); }
// Set live/complete
if (isset($_GET['set_live'])) { $id=(int)$_GET['set_live']; mysqli_query($conn,"UPDATE fixtures SET status='live' WHERE id=$id"); mysqli_query($conn,"INSERT INTO live_match_state (fixture_id,minute,home_score,away_score) VALUES($id,0,0,0) ON DUPLICATE KEY UPDATE status='live'"); go(BASE_URL.'/admin/fixtures.php'); }
$lf=(int)($_GET['league']??0); $sf=trim($_GET['status']??'');
$leagues=[]; $r=mysqli_query($conn,"SELECT l.id,l.name,s.icon si FROM leagues l JOIN sports s ON s.id=l.sport_id WHERE l.active=1 ORDER BY s.sort_order,l.id");
if($r) while($row=mysqli_fetch_assoc($r)) $leagues[]=$row;
$where="WHERE 1";
if($lf) $where.=" AND f.league_id=$lf";
if($sf) $where.=" AND f.status='".esc($sf)."'";
$fixtures=[]; $r=mysqli_query($conn,"SELECT f.*,ht.name hname,at.name aname,l.name lname,sp.icon sico FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id JOIN sports sp ON sp.id=l.sport_id $where ORDER BY f.status='live' DESC,f.match_date DESC LIMIT 60");
if($r) while($row=mysqli_fetch_assoc($r)) $fixtures[]=$row;
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd"><div><h1>Fixtures <span></span></h1></div><div class="hd-acts"><a href="add_fixture.php" class="btn btn-red">+ Add Fixture</a></div></div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-ok" data-auto-dismiss="4000"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Done!</div><?php endif; ?>
<div style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap">
  <a class="btn btn-ghost btn-sm <?=!$sf?'btn-outline':''?>" href="fixtures.php<?=$lf?'?league='.$lf:''?>">All</a>
  <?php foreach(['scheduled','live','completed','postponed'] as $s): ?><a class="btn btn-ghost btn-sm <?=$sf===$s?'btn-outline':''?>" href="fixtures.php?status=<?=$s?><?=$lf?'&league='.$lf:''?>"><?=$s==='live'?'<i data-lucide="radio" class="w-4 h-4 inline text-red-500"></i> ':''?><?=ucfirst($s)?></a><?php endforeach; ?>
</div>
<div class="card"><div class="card-header"><h2>Fixtures (<?=count($fixtures)?>)</h2>
<?php $sf_param = $sf ? "&status=".esc($sf) : ""; ?>
<select class="fi" style="width:220px" onchange="if(this.value)location='fixtures.php?league='+this.value+'<?= $sf_param ?>'"><option value="">All Leagues</option>
<?php foreach($leagues as $l): ?><option value="<?=$l['id']?>" <?=$lf==$l['id']?'selected':''?>><?=e($l['si'])?> <?=e($l['name'])?></option><?php endforeach; ?></select>
</div>
<?php if(empty($fixtures)): ?><div class="empty-state"><div class="ico"><i data-lucide="calendar" class="w-4 h-4 inline"></i></div>No fixtures.</div>
<?php else: ?>
<table class="tbl"><thead><tr><th>League</th><th>Match</th><th>Date</th><th>Venue</th><th>Score</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($fixtures as $f): ?>
<tr>
  <td style="font-size:.7rem;color:var(--mu)"><?=e($f['sico'])?> <?=e(mb_substr($f['lname'],0,22))?></td>
  <td style="font-weight:600;white-space:nowrap"><?=e($f['hname'])?> <span style="color:var(--mu)">vs</span> <?=e($f['aname'])?></td>
  <td style="font-size:.74rem;color:var(--mu);white-space:nowrap"><?=$f['match_date']?date('D d M H:i',strtotime($f['match_date'])):'—'?></td>
  <td style="font-size:.72rem;color:var(--mu)"><?=e(mb_substr($f['venue']??'—',0,20))?></td>
  <td style="font-family:var(--fh);color:var(--gold)"><?=$f['status']==='scheduled'?'—':score_display($f['home_score'],$f['away_score'])?></td>
  <td><?=status_badge($f['status'])?></td>
  <td><div class="acts">
    <?php if($f['status']==='scheduled'): ?><a href="fixtures.php?set_live=<?=$f['id']?>" class="btn btn-outline btn-sm" data-confirm="Set this match LIVE?"><i data-lucide="radio" class="w-4 h-4 inline text-red-500"></i> Go Live</a><?php endif; ?>
    <?php if(in_array($f['status'],['live','scheduled'])): ?><a href="enter_result.php?id=<?=$f['id']?>" class="btn btn-gold btn-sm"><i data-lucide="shield" class="w-4 h-4 inline"></i> Result</a><?php endif; ?>
    <a href="edit_fixture.php?id=<?=$f['id']?>" class="btn btn-ghost btn-sm">Edit</a>
    <a href="lineups.php?fixture=<?=$f['id']?>" class="btn btn-ghost btn-sm">Lineup</a>
    <a href="fixtures.php?del=<?=$f['id']?>" class="btn btn-danger btn-sm" data-confirm="Delete this fixture?">Del</a>
  </div></td>
</tr>
<?php endforeach; ?>
</tbody></table>
<?php endif; ?>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
