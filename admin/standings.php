<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Standings';
require_admin();
$lid = (int)($_GET['league'] ?? 0);
if (isset($_GET['recalc']) && $lid) {
    recalc_standings($lid);
    log_act('Recalculate Standings',"League $lid",'standings');
    go(BASE_URL.'/admin/standings.php?league='.$lid.'&ok=recalculated');
}
$my_leagues = get_my_leagues();
$league     = $lid ? db_row("SELECT l.*,s.name sname,s.icon si FROM leagues l JOIN sports s ON s.id=l.sport_id WHERE l.id=$lid") : null;
$standings  = [];
if ($league) {
    $standings = db_rows("SELECT st.*,t.name tname,t.logo tlogo FROM standings st JOIN teams t ON t.id=st.team_id WHERE st.league_id=$lid ORDER BY st.points DESC, st.goal_diff DESC, st.goals_for DESC");
}
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd">
  <div><h1>League <span>Standings</span></h1><div class="page-hd-sub">View and recalculate league tables</div></div>
  <div class="hd-acts">
    <?php if($league): ?>
    <a href="standings.php?league=<?=$lid?>&recalc=1" class="btn btn-gold btn-sm" data-confirm="Recalculate standings from all results?"><i data-lucide="refresh-cw" class="w-4 h-4 inline"></i> Recalculate</a>
    <?php endif; ?>
  </div>
</div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Standings recalculated!</div><?php endif; ?>

<!-- League selector -->
<div style="margin-bottom:20px;display:flex;gap:10px;align-items:center;flex-wrap:wrap">
  <label style="font-size:.78rem;font-weight:600;color:var(--muted)">Select League:</label>
  <select class="fi" style="width:280px" onchange="location='standings.php?league='+this.value">
    <option value="">— Choose a league —</option>
    <?php foreach($my_leagues as $l): ?><option value="<?=$l['id']?>" <?=$lid==$l['id']?'selected':''?>><?=e($l['si'])?> <?=e($l['name'])?></option><?php endforeach; ?>
  </select>
</div>

<?php if($league): ?>
<div class="card">
  <div class="card-header">
    <h3><?=e($league['si'])?> <?=e($league['name'])?> — Standings</h3>
    <span style="font-size:.74rem;color:var(--muted)"><?=e($league['season'])?> · <?=ucfirst($league['gender'])?></span>
  </div>
  <?php if(empty($standings)): ?>
  <div class="empty-state"><div class="empty-icon"></div><p>No standings yet. Add fixtures and enter results first.</p></div>
  <?php else: ?>
  <div style="overflow-x:auto">
  <table class="tbl">
    <thead><tr><th style="width:30px">#</th><th>Team</th><th>P</th><th>W</th><th>D</th><th>L</th><th>GF</th><th>GA</th><th>GD</th><th>Pts</th><th>Form</th></tr></thead>
    <tbody>
    <?php foreach($standings as $i=>$s): ?>
    <tr style="<?=$i<3?'font-weight:600':''?>">
      <td style="text-align:center;color:<?=$i===0?'#F59E0B':($i<3?'var(--red)':'var(--muted)')?>;"><?=$i+1?></td>
      <td><div style="display:flex;align-items:center;gap:8px">
        <?php if($s['tlogo']): ?><img src="<?=UPLOAD_URL?>logos/<?=e($s['tlogo'])?>" style="width:24px;height:24px;border-radius:50%;object-fit:cover"><?php endif; ?>
        <span><?=e($s['tname'])?></span>
      </div></td>
      <td><?=$s['played']?></td><td><?=$s['won']?></td><td><?=$s['drawn']?></td><td><?=$s['lost']?></td>
      <td><?=$s['goals_for']?></td><td><?=$s['goals_against']?></td>
      <td style="color:<?=$s['goal_diff']>0?'var(--green)':($s['goal_diff']<0?'var(--red)':'var(--muted)')?>"><?=$s['goal_diff']>0?'+'.$s['goal_diff']:$s['goal_diff']?></td>
      <td style="font-family:var(--fh);font-size:1.1rem;font-weight:800;color:var(--gold)"><?=$s['points']?></td>
      <td><div style="display:flex;gap:2px">
        <?php foreach(str_split($s['form']??'') as $f): ?>
        <span style="width:18px;height:18px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.6rem;font-weight:700;color:#fff;background:<?=$f==='W'?'var(--green)':($f==='D'?'var(--gold)':'var(--red)')?>"><?=$f?></span>
        <?php endforeach; ?>
      </div></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <?php endif; ?>
</div>
<?php else: ?>
<div class="card"><div class="empty-state"><div class="empty-icon"></div><p>Select a league above to view its standings table.</p></div></div>
<?php endif; ?>
<?php include __DIR__.'/includes/af.php'; ?>
