<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Results';
require_admin();
$my_leagues = get_my_leagues();
$league_ids = array_column($my_leagues,'id');
$lf   = (int)($_GET['league'] ?? 0);
$page = max(1,(int)($_GET['page']??1)); $per=20;
$where = "WHERE f.status='completed'";
if (!is_superadmin() && $league_ids) { $ids=implode(',',array_map('intval',$league_ids)); $where.=" AND f.league_id IN($ids)"; }
elseif(!is_superadmin()) $where.=' AND 1=0';
if ($lf) $where.=" AND f.league_id=$lf";
$total   = db_val("SELECT COUNT(*) c FROM fixtures f $where");
$offset  = ($page-1)*$per;
$results = db_rows("SELECT f.*,ht.name hname,ht.logo hl,at.name aname,at.logo al,l.name lname,sp.icon sico FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id JOIN sports sp ON sp.id=l.sport_id $where ORDER BY f.match_date DESC LIMIT $per OFFSET $offset");
include __DIR__ . '/includes/ah.php';
?>
<div class="page-hd"><div><h1>Match <span>Results</span></h1><div class="page-hd-sub"><?= $total ?> completed matches</div></div></div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Result saved! Standings updated.</div><?php endif; ?>
<div style="margin-bottom:16px">
  <select class="fi" style="width:240px" onchange="location='results.php?league='+this.value">
    <option value="">All My Leagues</option>
    <?php foreach ($my_leagues as $l): ?><option value="<?= $l['id'] ?>" <?= $lf==$l['id']?'selected':'' ?>><?= e($l['sport_icon']) ?> <?= e($l['name']) ?></option><?php endforeach; ?>
  </select>
</div>
<div class="card">
  <div class="card-header"><h3>Results (<?= $total ?>)</h3></div>
  <?php if (empty($results)): ?><div class="empty-state"><div class="empty-icon"><i data-lucide="inbox" class="w-4 h-4 inline"></i></div><p>No results yet. <a href="enter_result.php" style="color:var(--red)">Enter a result <i data-lucide="arrow-right" class="w-4 h-4 inline"></i></a></p></div>
  <?php else: ?><div style="overflow-x:auto"><table class="tbl">
    <thead><tr><th>Date</th><th>Match</th><th>League</th><th>Score</th><th>HT</th><th>Venue</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($results as $r): ?>
    <tr>
      <td class="mono" style="font-size:.74rem"><?= date('d M Y',strtotime($r['match_date'])) ?></td>
      <td><div style="font-weight:600;font-size:.84rem"><?= e($r['hname']) ?> vs <?= e($r['aname']) ?></div></td>
      <td style="font-size:.76rem;color:var(--muted)"><?= e($r['sico']) ?> <?= e($r['lname']) ?></td>
      <td style="font-family:var(--fh);font-size:1.3rem;font-weight:800;color:var(--gold)"><?= score_display($r['home_score'],$r['away_score']) ?></td>
      <td style="font-size:.78rem;color:var(--muted)"><?= ($r['home_score_ht']!==null)?score_display($r['home_score_ht'],$r['away_score_ht']):'—' ?></td>
      <td style="font-size:.76rem;color:var(--muted)"><?= e($r['venue']??'—') ?></td>
      <td><div class="action-btns">
        <a href="<?= BASE_URL ?>/match.php?id=<?= $r['id'] ?>" target="_blank" class="btn btn-outline btn-sm">View</a>
        <a href="enter_result.php?id=<?= $r['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
      </div></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php echo paginate($total,$per,$page,'results.php'.($lf?'?league='.$lf:'')); ?>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
