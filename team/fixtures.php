<?php
require_once __DIR__ . '/../config.php'; $admin_title='Our Fixtures'; require_team();
$myteam=get_my_team(); if (!$myteam) go(BASE_URL.'/team/register.php');
$tid=(int)$myteam['id'];
$fixtures=[];
if ($conn) {
  $r=mysqli_query($conn,"SELECT f.*,ht.name hname,at.name aname,l.name lname,sp.name spname FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id JOIN sports sp ON sp.id=l.sport_id WHERE (f.home_team_id=$tid OR f.away_team_id=$tid) ORDER BY f.match_date DESC LIMIT 30");
  if ($r) while ($row=mysqli_fetch_assoc($r)) $fixtures[]=$row;
}
include __DIR__ . '/includes/th.php';
?>
<div class="page-hd"><div><h1>Our <span>Fixtures</span></h1></div></div>
<?php if (empty($fixtures)): ?><div class="card"><div class="empty">No fixtures yet. Join a league to get fixtures scheduled.</div></div>
<?php else: ?>
<div class="card"><table class="tbl"><thead><tr><th>League</th><th>Match</th><th>Date</th><th>Score</th><th>Venue</th><th>Status</th></tr></thead><tbody>
<?php foreach ($fixtures as $f): ?>
<tr>
  <td style="font-size:.75rem;color:var(--mu)"><?=e($f['spname'])?> · <?=e($f['lname'])?></td>
  <td style="font-weight:600"><?=e($f['hname'])?> <span style="color:var(--mu)">vs</span> <?=e($f['aname'])?></td>
  <td class="mono" style="font-size:.74rem"><?=date('D d M Y · H:i',strtotime($f['match_date']))?></td>
  <td style="font-family:var(--fh);font-size:1.1rem;color:var(--gold)"><?=$f['status']==='scheduled'?'—':score_display($f['home_score'],$f['away_score'])?></td>
  <td class="text-muted" style="font-size:.74rem"><?=e($f['venue']??'—')?></td>
  <td><?=status_badge($f['status'])?></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<?php include __DIR__ . '/includes/tf.php'; ?>
