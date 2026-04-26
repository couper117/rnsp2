<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Teams';
require_admin();
// Approve/Reject team
if (isset($_GET['approve'])) {
    $id=(int)$_GET['approve']; $uid=(int)$_SESSION['rnsp_uid'];
    mysqli_query($conn,"UPDATE teams SET status='verified',verified_at=NOW(),verified_by=$uid WHERE id=$id");
    log_act('Approve Team',"ID $id",'teams');
    go(BASE_URL.'/admin/teams.php?ok=approved');
}
if (isset($_GET['reject'])) {
    $id=(int)$_GET['reject'];
    mysqli_query($conn,"UPDATE teams SET status='rejected' WHERE id=$id");
    log_act('Reject Team',"ID $id",'teams');
    go(BASE_URL.'/admin/teams.php?ok=rejected');
}
if (isset($_GET['suspend'])) {
    $id=(int)$_GET['suspend'];
    mysqli_query($conn,"UPDATE teams SET status='suspended' WHERE id=$id");
    go(BASE_URL.'/admin/teams.php');
}
$sf     = trim($_GET['status'] ?? '');
$search = trim($_GET['q'] ?? '');
$sport_f= (int)($_GET['sport'] ?? 0);
$page   = max(1,(int)($_GET['page']??1));
$per    = 20;
$where  = 'WHERE t.active=1';
if ($sf)     $where .= " AND t.status='".esc($sf)."'";
if ($search) $where .= " AND (t.name LIKE '%".esc($search)."%' OR t.city LIKE '%".esc($search)."%')";
if ($sport_f)$where .= " AND t.sport_id=$sport_f";
$total = db_val("SELECT COUNT(*) c FROM teams t $where");
$offset= ($page-1)*$per;
$teams = db_rows("SELECT t.*,sp.name sname,sp.icon sico,u.full_name mgr_name,u.email mgr_email,
                         (SELECT COUNT(*) FROM players WHERE team_id=t.id AND active=1) pc,
                         (SELECT COUNT(*) FROM players WHERE team_id=t.id AND status='verified') vc
                  FROM teams t
                  LEFT JOIN sports sp ON sp.id=t.sport_id
                  LEFT JOIN users u ON u.id=t.manager_user_id
                  $where ORDER BY t.created_at DESC LIMIT $per OFFSET $offset");
$sports = db_rows("SELECT id,name,icon FROM sports WHERE active=1 ORDER BY sort_order");
$cnt_status = [];
foreach(['pending','verified','rejected','suspended'] as $s)
    $cnt_status[$s] = db_val("SELECT COUNT(*) c FROM teams WHERE status='$s' AND active=1");
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd">
  <div><h1>Teams <span>Management</span></h1><div class="page-hd-sub">Verify and manage all registered teams</div></div>
</div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Team <?=e($_GET['ok'])?>!</div><?php endif; ?>
<!-- Status tabs -->
<div style="display:flex;gap:0;border-bottom:2px solid var(--border);margin-bottom:20px">
  <?php foreach([''=>'All','pending'=>'<i data-lucide="hourglass" class="w-4 h-4 inline"></i> Pending','verified'=>'<i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Verified','rejected'=>' Rejected','suspended'=>' Suspended'] as $s=>$label): ?>
  <a href="teams.php<?=$s?'?status='.$s:''?>"
     style="padding:10px 18px;font-size:.82rem;font-weight:600;color:<?=$sf===$s?'var(--red)':'var(--muted)'?>;border-bottom:2px solid <?=$sf===$s?'var(--red)':'transparent'?>;margin-bottom:-2px;text-decoration:none">
    <?=$label?><?php if($s&&isset($cnt_status[$s])): ?> <span style="background:var(--surface2);padding:1px 7px;border-radius:20px;font-size:.68rem;margin-left:4px"><?=$cnt_status[$s]?></span><?php endif; ?>
  </a>
  <?php endforeach; ?>
</div>
<!-- Search + sport filter -->
<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px">
  <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap">
    <?php if($sf): ?><input type="hidden" name="status" value="<?=e($sf)?>"><?php endif; ?>
    <input name="q" class="fi" style="width:220px" placeholder="Search team or city..." value="<?=e($search)?>">
    <select name="sport" class="fi" style="width:160px"><option value="">All Sports</option><?php foreach($sports as $sp): ?><option value="<?=$sp['id']?>" <?=$sport_f==$sp['id']?'selected':''?>><?=e($sp['icon'].' '.$sp['name'])?></option><?php endforeach; ?></select>
    <button type="submit" class="btn btn-outline btn-sm">Filter</button>
    <?php if($search||$sport_f): ?><a href="teams.php<?=$sf?'?status='.$sf:''?>" class="btn btn-ghost btn-sm">Clear</a><?php endif; ?>
  </form>
  <span style="font-size:.75rem;color:var(--muted);align-self:center"><?=$total?> team<?=$total!=1?'s':''?></span>
</div>
<div class="card">
  <?php if(empty($teams)): ?><div class="empty-state"><div class="empty-icon"><i data-lucide="shield" class="w-4 h-4 inline"></i></div><p>No teams found.</p></div>
  <?php else: ?><div style="overflow-x:auto"><table class="tbl">
    <thead><tr><th>Team</th><th>Sport</th><th>City</th><th>Manager</th><th>Players</th><th>Status</th><th>Registered</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($teams as $t): ?>
    <tr>
      <td><div style="display:flex;align-items:center;gap:8px">
        <?php if($t['logo']): ?><img src="<?=UPLOAD_URL?>logos/<?=e($t['logo'])?>" style="width:34px;height:34px;border-radius:50%;object-fit:cover;border:2px solid var(--border)">
        <?php else: ?><div style="width:34px;height:34px;border-radius:50%;background:var(--red-glow);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--red)"></div><?php endif; ?>
        <div><div style="font-weight:600"><?=e($t['name'])?></div><?php if($t['short_name']): ?><div style="font-size:.7rem;color:var(--muted)"><?=e($t['short_name'])?></div><?php endif; ?></div>
      </div></td>
      <td style="font-size:.78rem;color:var(--muted)"><?=e($t['sico'])?> <?=e($t['sname']??'—')?></td>
      <td style="font-size:.78rem;color:var(--muted)"><?=e($t['city']??'—')?></td>
      <td><div style="font-size:.8rem;font-weight:500"><?=e($t['mgr_name']??'—')?></div><div style="font-size:.7rem;color:var(--muted)"><?=e($t['mgr_email']??'')?></div></td>
      <td style="text-align:center"><span style="font-weight:600"><?=$t['vc']?></span><span style="color:var(--muted)"> / <?=$t['pc']?></span><div style="font-size:.66rem;color:var(--muted)">verified/total</div></td>
      <td><?=status_badge($t['status'])?></td>
      <td style="font-size:.72rem;color:var(--muted)"><?=date('d M Y',strtotime($t['created_at']))?></td>
      <td><div class="action-btns">
        <a href="view_team.php?id=<?=$t['id']?>" class="btn btn-outline btn-sm">View</a>
        <?php if($t['status']==='pending'): ?>
        <a href="teams.php?approve=<?=$t['id']?>" class="btn btn-green btn-sm" data-confirm="Approve this team?"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Approve</a>
        <a href="teams.php?reject=<?=$t['id']?>" class="btn btn-danger btn-sm" data-confirm="Reject this team?"> Reject</a>
        <?php elseif($t['status']==='verified'): ?>
        <a href="teams.php?suspend=<?=$t['id']?>" class="btn btn-ghost btn-sm" data-confirm="Suspend this team?">Suspend</a>
        <?php elseif(in_array($t['status'],['rejected','suspended'])): ?>
        <a href="teams.php?approve=<?=$t['id']?>" class="btn btn-green btn-sm" data-confirm="Re-approve this team?">Re-Approve</a>
        <?php endif; ?>
      </div></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php echo paginate($total,$per,$page,'teams.php'.($sf?'?status='.$sf:'').($search?($sf?'&':'?').'q='.urlencode($search):'')); ?>
  <?php endif; ?>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
