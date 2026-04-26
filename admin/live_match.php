<?php
require_once __DIR__ . '/../config.php'; $admin_title='Live Match Control'; require_admin();
$fid=(int)($_GET['id']??0);
// Handle event submission (AJAX)
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['ajax_event'])) {
  csrf_check();
  header('Content-Type: application/json');
  $fid2=(int)$_POST['fixture_id'];
  $etype=esc($_POST['event_type']??'goal'); $min=(int)$_POST['minute'];
  $pid=!empty($_POST['player_id'])?(int)$_POST['player_id']:null;
  $tid=!empty($_POST['team_id'])?(int)$_POST['team_id']:null;
  $desc=esc(trim($_POST['description']??''));
  mysqli_query($conn,"INSERT INTO match_events (fixture_id,player_id,team_id,event_type,minute,description) VALUES($fid2,".($pid?:NULL).",".($tid?:NULL).",'$etype',$min,'$desc')");
  // Update score if goal
  if (in_array($etype,['goal','penalty'])) {
    $f2=mysqli_fetch_assoc(mysqli_query($conn,"SELECT home_team_id,away_team_id,home_score,away_score FROM fixtures WHERE id=$fid2"));
    if ($f2) {
      $col = $tid==$f2['home_team_id'] ? 'home_score' : 'away_score';
      mysqli_query($conn,"UPDATE fixtures SET $col=$col+1 WHERE id=$fid2");
      mysqli_query($conn,"UPDATE live_match_state SET ".($col=='home_score'?'home_score=home_score+1':'away_score=away_score+1').",minute=$min WHERE fixture_id=$fid2");
    }
  } elseif ($etype==='own_goal') {
    $f2=mysqli_fetch_assoc(mysqli_query($conn,"SELECT home_team_id,away_team_id FROM fixtures WHERE id=$fid2"));
    if ($f2) { $col=$tid==$f2['home_team_id']?'away_score':'home_score'; mysqli_query($conn,"UPDATE fixtures SET $col=$col+1 WHERE id=$fid2"); }
  }
  // Update minute
  mysqli_query($conn,"UPDATE live_match_state SET minute=$min,last_event='".esc(ucfirst(str_replace('_',' ',$etype))." - ".(strip_tags($desc)))."' WHERE fixture_id=$fid2");
  log_act('Match Event',"$etype min $min fixture $fid2",'live');
  $state=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM live_match_state WHERE fixture_id=$fid2"));
  $fx=mysqli_fetch_assoc(mysqli_query($conn,"SELECT home_score,away_score FROM fixtures WHERE id=$fid2"));
  echo json_encode(['ok'=>true,'score'=>score_display($fx['home_score'],$fx['away_score']),'minute'=>$min]);
  exit;
}
// Start/Stop live
if (isset($_GET['start'])) { $fid2=(int)$_GET['start']; mysqli_query($conn,"UPDATE fixtures SET status='live' WHERE id=$fid2"); mysqli_query($conn,"REPLACE INTO live_match_state (fixture_id,home_score,away_score,status,minute) SELECT id,COALESCE(home_score,0),COALESCE(away_score,0),'live',0 FROM fixtures WHERE id=$fid2"); log_act('Start Live',"Fixture $fid2",'live'); go(BASE_URL.'/admin/live_match.php?id='.$fid2); }
if (isset($_GET['stop'])) { $fid2=(int)$_GET['stop']; mysqli_query($conn,"UPDATE fixtures SET status='completed' WHERE id=$fid2"); mysqli_query($conn,"DELETE FROM live_match_state WHERE fixture_id=$fid2"); log_act('Stop Live',"Fixture $fid2",'live'); go(BASE_URL.'/admin/live_match.php'); }

// Load fixture
$fixture=null; $events=[]; $teams_h=[]; $teams_a=[];
if ($fid && $conn) {
  $r=mysqli_query($conn,"SELECT f.*,ht.name hname,at.name aname,l.name lname FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id WHERE f.id=$fid LIMIT 1");
  if ($r) $fixture=mysqli_fetch_assoc($r);
  if ($fixture) {
    $r=mysqli_query($conn,"SELECT me.*,p.full_name pname FROM match_events me LEFT JOIN players p ON p.id=me.player_id WHERE me.fixture_id=$fid ORDER BY me.minute DESC,me.id DESC");
    if($r) while($row=mysqli_fetch_assoc($r)) $events[]=$row;
    $r=mysqli_query($conn,"SELECT id,full_name,jersey_number FROM players WHERE team_id=".(int)$fixture['home_team_id']." AND active=1 AND status='verified' ORDER BY jersey_number");
    if($r) while($row=mysqli_fetch_assoc($r)) $teams_h[]=$row;
    $r=mysqli_query($conn,"SELECT id,full_name,jersey_number FROM players WHERE team_id=".(int)$fixture['away_team_id']." AND active=1 AND status='verified' ORDER BY jersey_number");
    if($r) while($row=mysqli_fetch_assoc($r)) $teams_a[]=$row;
  }
}
// List all live + upcoming fixtures
$all_fixtures=[];
$my_leagues = get_my_leagues();
$lids = array_column($my_leagues,'id');
if ($lids && $conn) {
  $lstr=implode(',',array_map('intval',$lids));
  $r=mysqli_query($conn,"SELECT f.*,ht.name hname,at.name aname,l.name lname FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id WHERE f.league_id IN($lstr) AND f.status IN('scheduled','live') ORDER BY f.status='live' DESC,f.match_date ASC LIMIT 20");
  if($r) while($row=mysqli_fetch_assoc($r)) $all_fixtures[]=$row;
}
$eicons=['goal'=>'<i data-lucide="shield" class="w-4 h-4 inline"></i>','own_goal'=>'<i data-lucide="shield" class="w-4 h-4 inline"></i>','penalty'=>'<i data-lucide="shield" class="w-4 h-4 inline"></i>(P)','red_card'=>'<div class="w-3 h-4 bg-red-500 rounded-sm inline-block"></div>','yellow_card'=>'<div class="w-3 h-4 bg-yellow-400 rounded-sm inline-block"></div>','substitution'=>'<i data-lucide="refresh-cw" class="w-4 h-4 inline"></i>','injury'=>'<i data-lucide="bandage" class="w-4 h-4 inline"></i>','var'=>'<i data-lucide="monitor" class="w-4 h-4 inline"></i>','kickoff'=>'<i data-lucide="play" class="w-4 h-4 inline"></i>','halftime'=>'<i data-lucide="pause" class="w-4 h-4 inline"></i>','fulltime'=>'<i data-lucide="flag" class="w-4 h-4 inline"></i>'];
include __DIR__ . '/includes/ah.php';
?>
<div class="page-hd"><div><h1><i data-lucide="radio" class="w-4 h-4 inline text-red-500"></i> Live Match <em>Control</em></h1></div></div>
<?php if ($fixture): ?>
<!-- LIVE CONTROL PANEL -->
<div class="live-ctrl mb-16">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:8px">
    <div>
      <span class="<?= $fixture['status']==='live'?'pill p-live':'text-mu' ?>"><?= $fixture['status']==='live'?'<i data-lucide="radio" class="w-4 h-4 inline text-red-500"></i> LIVE':'Not Live' ?></span>
      <span style="font-size:.74rem;color:var(--mu);margin-left:10px"><?= e($fixture['lname']) ?></span>
    </div>
    <?php if ($fixture['status']==='live'): ?>
    <a href="live_match.php?stop=<?= $fixture['id'] ?>" class="btn btn-danger btn-sm" data-confirm="End live match?">⏹ End Match</a>
    <?php else: ?>
    <a href="live_match.php?start=<?= $fixture['id'] ?>" class="btn btn-red btn-sm"><i data-lucide="play" class="w-4 h-4 inline"></i> Start Live</a>
    <?php endif; ?>
  </div>
  <div class="live-scoreboard">
    <div class="ls-team"><?= e($fixture['hname']) ?></div>
    <div id="scoreDisplay" class="ls-score"><?= score_display($fixture['home_score'],$fixture['away_score']) ?></div>
    <div class="ls-team"><?= e($fixture['aname']) ?></div>
  </div>
</div>

<!-- ADD EVENT FORM -->
<?php if ($fixture['status']==='live'): ?>
<div class="card card-b mb-16">
  <div style="font-family:var(--fh);font-weight:700;margin-bottom:14px;color:var(--wh)">Add Match Event</div>
  <div class="fr3">
    <div class="fg"><label class="fl">Event Type</label>
      <select id="ev_type" class="fi">
        <option value="goal"><i data-lucide="shield" class="w-4 h-4 inline"></i> Goal</option><option value="own_goal"><i data-lucide="shield" class="w-4 h-4 inline"></i> Own Goal</option>
        <option value="penalty"><i data-lucide="shield" class="w-4 h-4 inline"></i> Penalty</option><option value="yellow_card"><div class="w-3 h-4 bg-yellow-400 rounded-sm inline-block"></div> Yellow Card</option>
        <option value="red_card"><div class="w-3 h-4 bg-red-500 rounded-sm inline-block"></div> Red Card</option><option value="substitution"><i data-lucide="refresh-cw" class="w-4 h-4 inline"></i> Substitution</option>
        <option value="injury"><i data-lucide="bandage" class="w-4 h-4 inline"></i> Injury</option><option value="var"><i data-lucide="monitor" class="w-4 h-4 inline"></i> VAR</option>
        <option value="kickoff"><i data-lucide="play" class="w-4 h-4 inline"></i> Kick Off</option><option value="halftime"><i data-lucide="pause" class="w-4 h-4 inline"></i> Half Time</option>
        <option value="fulltime"><i data-lucide="flag" class="w-4 h-4 inline"></i> Full Time</option>
      </select>
    </div>
    <div class="fg"><label class="fl">Minute</label><input id="ev_min" type="number" class="fi" min="1" max="120" value="1"></div>
    <div class="fg"><label class="fl">Team</label>
      <select id="ev_team" class="fi">
        <option value="<?= $fixture['home_team_id'] ?>"><?= e($fixture['hname']) ?></option>
        <option value="<?= $fixture['away_team_id'] ?>"><?= e($fixture['aname']) ?></option>
      </select>
    </div>
  </div>
  <div class="fr2">
    <div class="fg"><label class="fl">Player</label>
      <select id="ev_player" class="fi">
        <option value="">— Select player —</option>
        <optgroup label="<?= e($fixture['hname']) ?>">
          <?php foreach ($teams_h as $p): ?><option value="<?= $p['id'] ?>" data-team="<?= $fixture['home_team_id'] ?>"><?= ($p['jersey_number']?'#'.$p['jersey_number'].' ':'') ?><?= e($p['full_name']) ?></option><?php endforeach; ?>
        </optgroup>
        <optgroup label="<?= e($fixture['aname']) ?>">
          <?php foreach ($teams_a as $p): ?><option value="<?= $p['id'] ?>" data-team="<?= $fixture['away_team_id'] ?>"><?= ($p['jersey_number']?'#'.$p['jersey_number'].' ':'') ?><?= e($p['full_name']) ?></option><?php endforeach; ?>
        </optgroup>
      </select>
    </div>
    <div class="fg"><label class="fl">Description / Note</label><input id="ev_desc" class="fi" placeholder="Optional note"></div>
  </div>
  <button class="btn btn-red" onclick="addEvent()">Add Event</button>
  <span id="ev_status" style="font-size:.78rem;color:var(--grn);margin-left:12px"></span>
</div>
<?php endif; ?>

<!-- EVENTS LIST -->
<div class="card">
  <div class="card-header"><h2>Match Events</h2></div>
  <div id="eventsList">
  <?php if (empty($events)): ?><div class="empty-state">No events yet.</div>
  <?php else: foreach ($events as $ev): ?>
  <div style="display:flex;align-items:center;gap:10px;padding:9px 14px;border-bottom:1px solid var(--bo)">
    <span style="font-family:var(--fh);color:var(--red);font-weight:700;min-width:32px"><?= $ev['minute'] ?>'</span>
    <span><?= $eicons[$ev['event_type']]??'•' ?></span>
    <span style="font-size:.84rem"><?= e($ev['pname']??ucfirst(str_replace('_',' ',$ev['event_type']))) ?></span>
    <?php if ($ev['description']): ?><span style="font-size:.74rem;color:var(--mu)">— <?= e($ev['description']) ?></span><?php endif; ?>
  </div>
  <?php endforeach; endif; ?>
  </div>
</div>

<script>
async function addEvent() {
  const type=document.getElementById('ev_type').value;
  const min=document.getElementById('ev_min').value;
  const team=document.getElementById('ev_team').value;
  const player=document.getElementById('ev_player').value;
  const desc=document.getElementById('ev_desc').value;
  const status=document.getElementById('ev_status');
  const fd=new FormData();
  fd.append('ajax_event','1'); fd.append('fixture_id','<?= $fixture['id'] ?>');
  fd.append('event_type',type); fd.append('minute',min); fd.append('team_id',team);
  fd.append('player_id',player); fd.append('description',desc);
  fd.append('_csrf', window.RNSP_ADMIN.csrf);
  const r=await fetch('live_match.php',{method:'POST',body:fd});
  const d=await r.json();
  if (d.ok) { document.getElementById('scoreDisplay').textContent=d.score; status.textContent='<i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Event added!'; setTimeout(()=>{status.textContent='';},2000); location.reload(); }
}
</script>

<?php else: ?>
<!-- FIXTURE SELECTOR -->
<div class="card">
  <div class="card-header"><h2>// Select Fixture to Manage</h2></div>
  <?php if (empty($all_fixtures)): ?><div class="empty-state"><div class="eico"><i data-lucide="calendar" class="w-4 h-4 inline"></i></div>No scheduled or live fixtures.</div>
  <?php else: ?>
  <table class="tbl"><thead><tr><th>League</th><th>Match</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead><tbody>
  <?php foreach ($all_fixtures as $f): ?>
  <tr>
    <td style="font-size:.72rem;color:var(--mu)"><?= e($f['lname']) ?></td>
    <td style="font-weight:600"><?= e($f['hname']) ?> vs <?= e($f['aname']) ?></td>
    <td class="mono text-mu" style="font-size:.72rem"><?= date('d M H:i',strtotime($f['match_date'])) ?></td>
    <td><?= status_badge($f['status']) ?></td>
    <td><a href="live_match.php?id=<?= $f['id'] ?>" class="btn btn-red btn-sm"><i data-lucide="radio" class="w-4 h-4 inline text-red-500"></i> Manage</a></td>
  </tr>
  <?php endforeach; ?>
  </tbody></table>
  <?php endif; ?>
</div>
<?php endif; ?>
<?php include __DIR__ . '/includes/af.php'; ?>
