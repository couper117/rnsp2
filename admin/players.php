<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Players';
require_admin();
if (isset($_GET['verify'])) {
    $id=(int)$_GET['verify']; $uid=(int)$_SESSION['rnsp_uid'];
    mysqli_query($conn,"UPDATE players SET status='verified',verified_at=NOW(),verified_by=$uid WHERE id=$id");
    log_act('Verify Player',"ID $id",'players');
    go(BASE_URL.'/admin/players.php?ok=verified');
}
if (isset($_GET['reject'])) {
    $id=(int)$_GET['reject'];
    mysqli_query($conn,"UPDATE players SET status='rejected' WHERE id=$id");
    go(BASE_URL.'/admin/players.php?ok=rejected');
}
$sf     = trim($_GET['status'] ?? '');
$search = trim($_GET['q'] ?? '');
$tf     = (int)($_GET['team'] ?? 0);
$page   = max(1,(int)($_GET['page']??1));
$per    = 25;
$where  = 'WHERE p.active=1';
if ($sf)     $where .= " AND p.status='".esc($sf)."'";
if ($search) $where .= " AND (p.full_name LIKE '%".esc($search)."%' OR p.nationality LIKE '%".esc($search)."%')";
if ($tf)     $where .= " AND p.team_id=$tf";
$total   = db_val("SELECT COUNT(*) c FROM players p $where");
$offset  = ($page-1)*$per;
$players = db_rows("SELECT p.*,t.name tname,t.logo tlogo,
                           (SELECT COUNT(*) FROM player_documents WHERE player_id=p.id) doc_cnt,
                           (SELECT COUNT(*) FROM player_documents WHERE player_id=p.id AND status='approved') doc_app
                    FROM players p
                    JOIN teams t ON t.id=p.team_id
                    $where ORDER BY p.created_at DESC LIMIT $per OFFSET $offset");
$cnt_status=[];
foreach(['pending','verified','rejected'] as $s)
    $cnt_status[$s]=db_val("SELECT COUNT(*) c FROM players WHERE status='$s' AND active=1");
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd">
  <div><h1>Players <span>Registry</span></h1><div class="page-hd-sub">Verify player registrations and manage documents</div></div>
  <div class="hd-acts"><a href="documents.php?status=pending" class="btn btn-outline btn-sm"><i data-lucide="file-text" class="w-4 h-4 inline"></i> Pending Docs (<?=db_val("SELECT COUNT(*) c FROM player_documents WHERE status='pending'")?>)</a></div>
</div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Player <?=e($_GET['ok'])?>!</div><?php endif; ?>
<div style="display:flex;gap:0;border-bottom:2px solid var(--border);margin-bottom:20px">
  <?php foreach([''=>'All','pending'=>'<i data-lucide="hourglass" class="w-4 h-4 inline"></i> Pending','verified'=>'<i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Verified','rejected'=>' Rejected'] as $s=>$label): ?>
  <a href="players.php<?=$s?'?status='.$s:''?>"
     style="padding:10px 18px;font-size:.82rem;font-weight:600;color:<?=$sf===$s?'var(--red)':'var(--muted)'?>;border-bottom:2px solid <?=$sf===$s?'var(--red)':'transparent'?>;margin-bottom:-2px;text-decoration:none">
    <?=$label?><?php if($s&&isset($cnt_status[$s])): ?> <span style="background:var(--surface2);padding:1px 7px;border-radius:20px;font-size:.68rem;margin-left:4px"><?=$cnt_status[$s]?></span><?php endif; ?>
  </a>
  <?php endforeach; ?>
</div>
<form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px">
  <?php if($sf): ?><input type="hidden" name="status" value="<?=e($sf)?>"><?php endif; ?>
  <input name="q" class="fi" style="width:220px" placeholder="Search player or nationality..." value="<?=e($search)?>">
  <button type="submit" class="btn btn-outline btn-sm">Search</button>
  <?php if($search||$tf): ?><a href="players.php<?=$sf?'?status='.$sf:''?>" class="btn btn-ghost btn-sm">Clear</a><?php endif; ?>
  <span style="font-size:.75rem;color:var(--muted);align-self:center"><?=$total?> player<?=$total!=1?'s':''?></span>
</form>
<div class="card">
  <?php if(empty($players)): ?><div class="empty-state"><div class="empty-icon"></div><p>No players found.</p></div>
  <?php else: ?><div style="overflow-x:auto"><table class="tbl">
    <thead><tr><th>Photo</th><th>Player</th><th>Team</th><th>Position</th><th>Age</th><th>Nationality</th><th>Skill</th><th>Docs</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($players as $p):
      $age = $p['date_of_birth'] ? (int)date_diff(date_create($p['date_of_birth']),date_create('today'))->y : null;
    ?>
    <tr>
      <td><?php if($p['photo']): ?><img src="<?=UPLOAD_URL?>players/<?=e($p['photo'])?>" style="width:36px;height:36px;border-radius:50%;object-fit:cover;object-position:top;border:2px solid var(--border)">
      <?php else: ?><div style="width:36px;height:36px;border-radius:50%;background:var(--red-glow);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--red);font-size:.9rem"></div><?php endif; ?></td>
      <td><div style="font-weight:600"><?=e($p['full_name'])?></div><?php if($p['jersey_number']): ?><div style="font-size:.7rem;color:var(--muted)">#<?=$p['jersey_number']?></div><?php endif; ?></td>
      <td><div style="display:flex;align-items:center;gap:6px">
        <?php if($p['tlogo']): ?><img src="<?=UPLOAD_URL?>logos/<?=e($p['tlogo'])?>" style="width:22px;height:22px;border-radius:50%;object-fit:cover"><?php endif; ?>
        <a href="view_team.php?id=<?=$p['team_id']?>" style="font-size:.8rem;color:var(--muted)"><?=e($p['tname'])?></a>
      </div></td>
      <td style="font-size:.78rem;color:var(--muted)"><?=e($p['position']??'—')?></td>
      <td style="font-size:.78rem"><?=$age??'—'?></td>
      <td style="font-size:.78rem;color:var(--muted)"><?=e($p['nationality']??'—')?></td>
      <td><span style="font-size:.7rem;background:var(--blue-glow,rgba(37,99,235,.1));color:#3B82F6;padding:2px 7px;border-radius:4px;font-weight:600"><?=ucfirst($p['skill_level']??'—')?></span></td>
      <td style="text-align:center">
        <a href="documents.php?q=<?=urlencode($p['full_name'])?>" style="font-size:.78rem;font-weight:600;color:<?=$p['doc_app']>=$p['doc_cnt']&&$p['doc_cnt']>0?'var(--green)':'var(--gold)'?>">
          <?=$p['doc_app']?>/<?=$p['doc_cnt']?>
        </a>
      </td>
      <td><?=status_badge($p['status'])?></td>
      <td><div class="action-btns">
        <a href="documents.php?q=<?=urlencode($p['full_name'])?>" class="btn btn-outline btn-sm"><i data-lucide="file-text" class="w-4 h-4 inline"></i> Docs</a>
        <?php if($p['status']==='pending'): ?>
        <a href="players.php?verify=<?=$p['id']?><?=$sf?'&status='.$sf:''?>" class="btn btn-green btn-sm" data-confirm="Verify this player?"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i></a>
        <a href="players.php?reject=<?=$p['id']?><?=$sf?'&status='.$sf:''?>" class="btn btn-danger btn-sm" data-confirm="Reject this player?"></a>
        <?php endif; ?>
      </div></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php echo paginate($total,$per,$page,'players.php'.($sf?'?status='.$sf:'').($search?($sf?'&':'?').'q='.urlencode($search):'')); ?>
  <?php endif; ?>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
