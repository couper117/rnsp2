<?php
require_once __DIR__ . '/../config.php'; $admin_title='Join a League'; require_team();
$myteam=get_my_team(); if (!$myteam) go(BASE_URL.'/team/register.php');
$tid=(int)$myteam['id'];
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['apply_league'])) {
  csrf_check();
  $lid=(int)$_POST['league_id'];
  if ($lid && $myteam['status']==='verified') {
    $r=mysqli_query($conn,"SELECT id FROM team_registrations WHERE team_id=$tid AND league_id=$lid AND status='pending' LIMIT 1");
    if (!$r||!mysqli_num_rows($r)) {
      mysqli_query($conn,"INSERT INTO team_registrations (team_id,league_id) VALUES($tid,$lid)");
      log_act('Apply League',"Team $tid <i data-lucide="arrow-right" class="w-4 h-4 inline"></i> League $lid",'team');
    }
    go(BASE_URL.'/team/leagues.php?ok=1');
  }
}
$leagues=[]; $r=mysqli_query($conn,"SELECT l.*,s.name sname,s.icon sicon FROM leagues l JOIN sports s ON s.id=l.sport_id WHERE l.sport_id=".(int)($myteam['sport_id']??0)." AND l.active=1 AND l.status='active' ORDER BY l.name");
if ($r) while ($row=mysqli_fetch_assoc($r)) $leagues[]=$row;
$my_regs=[]; $r=mysqli_query($conn,"SELECT league_id,status FROM team_registrations WHERE team_id=$tid");
if ($r) while ($row=mysqli_fetch_assoc($r)) $my_regs[$row['league_id']]=$row['status'];
include __DIR__ . '/includes/th.php';
?>
<div class="page-hd"><div><h1>Join a <span>League</span></h1></div></div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-ok" data-auto-dismiss="4000"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Application submitted! Wait for admin approval.</div><?php endif; ?>
<?php if ($myteam['status']!=='verified'): ?><div class="alert alert-warn"><i data-lucide="alert-triangle" class="w-4 h-4 inline text-yellow-500"></i>️ Your team must be verified before applying to leagues. Ensure all player documents are uploaded and approved.</div><?php endif; ?>
<?php if (empty($leagues)): ?><div class="card"><div class="empty">No active leagues for your sport right now.</div></div>
<?php else: ?>
<?php foreach ($leagues as $l): ?>
<div class="card card-b mb-12">
  <div class="flex-bc">
    <div>
      <div style="font-family:var(--fh);font-size:1.1rem;font-weight:700"><?=e($l['sicon'])?> <?=e($l['name'])?></div>
      <div style="font-size:.74rem;color:var(--mu);margin-top:3px"><?=e($l['season'])?> · <?=ucfirst($l['gender'])?> · <?=ucfirst($l['level'])?></div>
    </div>
    <?php if (isset($my_regs[$l['id']])): ?>
      <span class="pill p-<?=$my_regs[$l['id']]?>"><?=ucfirst($my_regs[$l['id']])?></span>
    <?php elseif ($myteam['status']==='verified'): ?>
      <form method="POST"><?= csrf_field() ?><input type="hidden" name="league_id" value="<?=$l['id']?>"><button type="submit" name="apply_league" class="btn btn-red btn-sm">Apply to Join</button></form>
    <?php else: ?>
      <span class="pill p-pending">Verify Team First</span>
    <?php endif; ?>
  </div>
</div>
<?php endforeach; ?>
<?php endif; ?>
<?php include __DIR__ . '/includes/tf.php'; ?>
