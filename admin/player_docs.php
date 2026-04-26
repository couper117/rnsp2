<?php
require_once __DIR__ . '/../config.php'; $admin_title='Player Documents'; require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['review_doc'])) {
  csrf_check();
  $did=(int)$_POST['doc_id']; $status=trim($_POST['status']??''); $note=trim($_POST['review_note']??'');
  $uid=(int)$_SESSION['rnsp_uid'];
  mysqli_query($conn,"UPDATE player_documents SET status='".esc($status)."',review_note='".esc($note)."',reviewed_by=$uid WHERE id=$did");
  if ($status==='approved') {
    $r=mysqli_query($conn,"SELECT player_id FROM player_documents WHERE id=$did");
    if ($r&&$row=mysqli_fetch_assoc($r)) {
      $pid=(int)$row['player_id'];
      // Check if all required docs approved
      $r2=mysqli_query($conn,"SELECT COUNT(*) c FROM player_documents WHERE player_id=$pid AND status='approved'");
      if ($r2&&mysqli_fetch_assoc($r2)['c']>=1) mysqli_query($conn,"UPDATE players SET status='verified',verified_at=NOW(),verified_by=$uid WHERE id=$pid");
    }
  }
  log_act('Review Document',"ID $did <i data-lucide="arrow-right" class="w-4 h-4 inline"></i> $status",'documents');
  go(BASE_URL.'/admin/player_docs.php?ok=1');
}
$status_f=trim($_GET['status']??'pending');
$docs=[]; $r=mysqli_query($conn,"SELECT pd.*,p.full_name pname,p.team_id,t.name tname FROM player_documents pd JOIN players p ON p.id=pd.player_id JOIN teams t ON t.id=p.team_id WHERE pd.status='".esc($status_f)."' ORDER BY pd.uploaded_at DESC LIMIT 50");
if ($r) while ($row=mysqli_fetch_assoc($r)) $docs[]=$row;
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd"><div><h1>Player <span>Documents</span></h1></div></div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-ok" data-auto-dismiss="4000"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Updated!</div><?php endif; ?>
<div class="filter-bar">
  <?php foreach(['pending','approved','rejected'] as $s): ?>
  <a class="fbtn <?=$status_f===$s?'on':''?>" href="player_docs.php?status=<?=$s?>"><?=ucfirst($s)?></a>
  <?php endforeach; ?>
</div>
<?php if (empty($docs)): ?><div class="card"><div class="empty-state">No <?=$status_f?> documents.</div></div>
<?php else: ?>
<div class="card"><table class="tbl"><thead><tr><th>Player</th><th>Team</th><th>Type</th><th>Date</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach ($docs as $d): ?>
<tr>
  <td style="font-weight:600"><?=e($d['pname'])?></td>
  <td class="text-muted"><?=e($d['tname'])?></td>
  <td><span class="pill pill-info"><?=e(str_replace('_',' ',ucfirst($d['doc_type'])))?></span></td>
  <td class="mono" style="font-size:.72rem"><?=date('d M Y',strtotime($d['uploaded_at']))?></td>
  <td><?=status_badge($d['status'])?></td>
  <td>
    <form method="POST" style="display:flex;gap:6px;align-items:center">
      <?= csrf_field() ?>
      <input type="hidden" name="doc_id" value="<?=$d['id']?>">
      <input name="review_note" class="fi" style="width:140px;padding:4px 8px;font-size:.72rem" placeholder="Note (optional)" value="<?=e($d['review_note']??'')?>">
      <button name="review_doc" value="1" type="submit" onclick="this.form.querySelector('[name=status]').value='approved'" class="btn btn-green btn-sm">Approve</button>
      <button name="review_doc" value="1" type="submit" onclick="this.form.querySelector('[name=status]').value='rejected'" class="btn btn-red btn-sm">Reject</button>
      <input type="hidden" name="status" value="approved">
    </form>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<?php include __DIR__.'/includes/af.php'; ?>
