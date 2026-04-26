<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Team Registrations';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review'])) {
    csrf_check();
    $rid    = (int)$_POST['reg_id'];
    $status = in_array($_POST['status'],['approved','rejected']) ? $_POST['status'] : 'pending';
    $note   = trim($_POST['notes'] ?? '');
    $uid    = (int)$_SESSION['rnsp_uid'];
    mysqli_query($conn,"UPDATE team_registrations SET status='".esc($status)."',reviewed_at=NOW(),reviewed_by=$uid,notes='".esc($note)."' WHERE id=$rid");
    if ($status === 'approved') {
        // Add team to league
        $reg = db_row("SELECT * FROM team_registrations WHERE id=$rid");
        if ($reg) {
            mysqli_query($conn,"INSERT IGNORE INTO league_teams (league_id,team_id) VALUES(".(int)$reg['league_id'].",".(int)$reg['team_id'].")");
            // Initialize standings row
            mysqli_query($conn,"INSERT IGNORE INTO standings (league_id,team_id,played,won,drawn,lost,goals_for,goals_against,points) VALUES(".(int)$reg['league_id'].",".(int)$reg['team_id'].",0,0,0,0,0,0,0)");
        }
    }
    log_act('Review Registration',"reg $rid <i data-lucide="arrow-right" class="w-4 h-4 inline"></i> $status",'registrations');
    go(BASE_URL.'/admin/team_registrations.php?ok='.urlencode($status));
}
$sf   = trim($_GET['status'] ?? 'pending');
$regs = db_rows("SELECT tr.*,t.name tname,t.logo tlogo,l.name lname,sp.name spname,sp.icon sico,
                        u.full_name reviewer
                 FROM team_registrations tr
                 JOIN teams t ON t.id=tr.team_id
                 JOIN leagues l ON l.id=tr.league_id
                 JOIN sports sp ON sp.id=l.sport_id
                 LEFT JOIN users u ON u.id=tr.reviewed_by
                 WHERE tr.status='".esc($sf)."'
                 ORDER BY tr.submitted_at DESC LIMIT 50");
$cnt = ['pending'=>db_val("SELECT COUNT(*) c FROM team_registrations WHERE status='pending'"),
        'approved'=>db_val("SELECT COUNT(*) c FROM team_registrations WHERE status='approved'"),
        'rejected'=>db_val("SELECT COUNT(*) c FROM team_registrations WHERE status='rejected'")];
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd">
  <div><h1>Team <span>Registrations</span></h1><div class="page-hd-sub">Approve or reject teams applying to join leagues</div></div>
</div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Registration <?=e($_GET['ok'])?>!</div><?php endif; ?>
<div style="display:flex;gap:0;border-bottom:2px solid var(--border);margin-bottom:20px">
  <?php foreach(['pending'=>'<i data-lucide="hourglass" class="w-4 h-4 inline"></i> Pending','approved'=>'<i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Approved','rejected'=>' Rejected'] as $s=>$label): ?>
  <a href="team_registrations.php?status=<?=$s?>"
     style="padding:10px 18px;font-size:.82rem;font-weight:600;color:<?=$sf===$s?'var(--red)':'var(--muted)'?>;border-bottom:2px solid <?=$sf===$s?'var(--red)':'transparent'?>;margin-bottom:-2px;text-decoration:none">
    <?=$label?> <span style="background:var(--surface2);padding:1px 7px;border-radius:20px;font-size:.68rem;margin-left:4px"><?=$cnt[$s]?></span>
  </a>
  <?php endforeach; ?>
</div>
<?php if(empty($regs)): ?><div class="card"><div class="empty-state"><div class="empty-icon"><i data-lucide="edit-3" class="w-4 h-4 inline"></i></div><p>No <?=$sf?> registrations.</p></div></div>
<?php else: ?>
<?php foreach($regs as $r): ?>
<div class="card card-body" style="margin-bottom:12px">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap">
    <div style="display:flex;gap:12px;align-items:center">
      <?php if($r['tlogo']): ?><img src="<?=UPLOAD_URL?>logos/<?=e($r['tlogo'])?>" style="width:48px;height:48px;border-radius:50%;object-fit:cover;border:2px solid var(--border)"><?php else: ?><div style="width:48px;height:48px;border-radius:50%;background:var(--red-glow);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1.2rem;color:var(--red)"></div><?php endif; ?>
      <div>
        <div style="font-weight:700;font-size:1rem"><?=e($r['tname'])?></div>
        <div style="font-size:.78rem;color:var(--muted)">Applying to: <strong style="color:var(--text)"><?=e($r['sico'])?> <?=e($r['lname'])?> (<?=e($r['spname'])?>)</strong></div>
        <div style="font-size:.72rem;color:var(--faint);margin-top:2px">Submitted: <?=date('d M Y H:i',strtotime($r['submitted_at']))?></div>
        <?php if($r['notes']): ?><div style="font-size:.75rem;color:var(--muted);margin-top:4px;background:var(--surface2);padding:4px 8px;border-radius:4px">Note: <?=e($r['notes'])?></div><?php endif; ?>
      </div>
    </div>
    <div style="display:flex;align-items:center;gap:8px">
      <?=status_badge($r['status'])?>
      <?php if($r['status']==='pending'): ?>
      <form method="POST" style="display:inline-flex;gap:6px;align-items:center">
        <?=csrf_field()?>
        <input type="hidden" name="reg_id" value="<?=$r['id']?>">
        <input name="notes" class="fi" style="width:180px;padding:5px 10px;font-size:.75rem" placeholder="Optional note...">
        <button name="review" type="submit" onclick="this.form.querySelector('[name=status]').value='approved'" class="btn btn-green btn-sm"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Approve</button>
        <button name="review" type="submit" onclick="this.form.querySelector('[name=status]').value='rejected'" class="btn btn-danger btn-sm"> Reject</button>
        <input type="hidden" name="status" value="approved">
      </form>
      <?php elseif($r['reviewer']): ?>
      <span style="font-size:.72rem;color:var(--muted)">by <?=e($r['reviewer'])?></span>
      <?php endif; ?>
      <a href="view_team.php?id=<?=$r['team_id']?>" class="btn btn-outline btn-sm">View Team</a>
    </div>
  </div>
</div>
<?php endforeach; ?>
<?php endif; ?>
<?php include __DIR__.'/includes/af.php'; ?>
