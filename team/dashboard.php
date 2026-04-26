<?php
require_once __DIR__ . '/../config.php';
$admin_title='Dashboard';
require_team();
$myteam=get_my_team();
if (!$myteam) { echo '<script>location="register.php"</script>'; exit; }
$tid=(int)$myteam['id'];
$player_count=$doc_count=$fixture_count=$verified_players=0;
if ($conn) {
  $r=mysqli_query($conn,"SELECT COUNT(*) c FROM players WHERE team_id=$tid AND active=1"); if($r) $player_count=mysqli_fetch_assoc($r)['c'];
  $r=mysqli_query($conn,"SELECT COUNT(*) c FROM players WHERE team_id=$tid AND status='verified' AND active=1"); if($r) $verified_players=mysqli_fetch_assoc($r)['c'];
  $r=mysqli_query($conn,"SELECT COUNT(*) c FROM player_documents pd JOIN players p ON p.id=pd.player_id WHERE p.team_id=$tid AND pd.status='pending'"); if($r) $doc_count=mysqli_fetch_assoc($r)['c'];
  $r=mysqli_query($conn,"SELECT COUNT(*) c FROM fixtures WHERE (home_team_id=$tid OR away_team_id=$tid) AND status IN('scheduled','live')"); if($r) $fixture_count=mysqli_fetch_assoc($r)['c'];
}
$fixtures=[];
if ($conn) {
  $r=mysqli_query($conn,"SELECT f.*,ht.name hname,at.name aname,l.name lname FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id WHERE (f.home_team_id=$tid OR f.away_team_id=$tid) AND f.status IN('scheduled','live','completed') ORDER BY f.match_date DESC LIMIT 5");
  if ($r) while ($row=mysqli_fetch_assoc($r)) $fixtures[]=$row;
}
include __DIR__ . '/includes/th.php';
?>
<div class="page-hd"><div><h1><?= e($myteam['name']) ?></h1><div style="font-size:.72rem;color:var(--mu);margin-top:2px"><?= status_badge($myteam['status']) ?></div></div></div>
<?php if ($myteam['status']==='pending'): ?><div class="alert alert-warn" style="margin-bottom:20px"><i data-lucide="hourglass" class="w-4 h-4 inline"></i> Your team is pending verification. Upload all required player documents and wait for admin approval before you can participate in leagues.</div><?php endif; ?>
<div class="stat-cards">
  <div class="sc red"><div class="sc-n"><?= $player_count ?></div><div class="sc-l">Players</div><div class="sc-ico"><i data-lucide="users"></i></div></div>
  <div class="sc green"><div class="sc-n"><?= $verified_players ?></div><div class="sc-l">Verified</div><div class="sc-ico"><i data-lucide="check-circle"></i></div></div>
  <div class="sc blue"><div class="sc-n"><?= $doc_count ?></div><div class="sc-l">Docs Pending</div><div class="sc-ico"><i data-lucide="file-text"></i></div></div>
  <div class="sc"><div class="sc-n"><?= $fixture_count ?></div><div class="sc-l">Fixtures</div><div class="sc-ico"><i data-lucide="calendar"></i></div></div>
</div>
<div class="card">
  <div class="card-hd"><h2>Recent Fixtures</h2><a href="fixtures.php" class="btn btn-ghost btn-sm">View All</a></div>
  <?php if (empty($fixtures)): ?><div class="empty">No fixtures yet.</div>
  <?php else: ?>
  <table class="tbl"><thead><tr><th>League</th><th>Match</th><th>Date</th><th>Score</th><th>Status</th></tr></thead><tbody>
  <?php foreach ($fixtures as $f): ?>
  <tr>
    <td style="font-size:.74rem;color:var(--mu)"><?= e($f['lname']) ?></td>
    <td><?= e($f['hname']) ?> vs <?= e($f['aname']) ?></td>
    <td style="font-size:.74rem;color:var(--mu)"><?= date('d M Y',strtotime($f['match_date'])) ?></td>
    <td style="font-family:var(--fh);color:var(--gold)"><?= $f['status']==='scheduled'?'—':score_display($f['home_score'],$f['away_score']) ?></td>
    <td><?= status_badge($f['status']) ?></td>
  </tr>
  <?php endforeach; ?>
  </tbody></table>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/tf.php'; ?>
