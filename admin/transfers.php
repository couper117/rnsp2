<?php
require_once __DIR__ . '/../config.php'; $admin_title='Transfers'; require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_transfer'])) {
  csrf_check();
  $pid=(int)$_POST['player_id']; $from=(int)($_POST['from_team_id']??0); $to=(int)$_POST['to_team_id'];
  $date=trim($_POST['transfer_date']??date('Y-m-d')); $type=trim($_POST['transfer_type']??'permanent'); $fee=floatval($_POST['fee']??0); $notes=trim($_POST['notes']??'');
  if ($pid&&$to) {
    mysqli_query($conn,"INSERT INTO transfers (player_id,from_team_id,to_team_id,transfer_date,transfer_type,fee,notes) VALUES($pid,".($from?:NULL).",$to,'".esc($date)."','".esc($type)."',$fee,'".esc($notes)."')");
    mysqli_query($conn,"UPDATE players SET team_id=$to WHERE id=$pid");
    log_act('Add Transfer',"Player $pid <i data-lucide="arrow-right" class="w-4 h-4 inline"></i> Team $to",'transfers');
    go(BASE_URL.'/admin/transfers.php?ok=1');
  }
}
$players=[]; $r=mysqli_query($conn,"SELECT p.id,p.full_name,t.name tname FROM players p JOIN teams t ON t.id=p.team_id WHERE p.active=1 ORDER BY p.full_name"); if($r) while($row=mysqli_fetch_assoc($r)) $players[]=$row;
$teams=[]; $r=mysqli_query($conn,"SELECT id,name FROM teams WHERE active=1 ORDER BY name"); if($r) while($row=mysqli_fetch_assoc($r)) $teams[]=$row;
$transfers=[]; $r=mysqli_query($conn,"SELECT tr.*,p.full_name pname,ft.name fname,tt.name tname FROM transfers tr JOIN players p ON p.id=tr.player_id LEFT JOIN teams ft ON ft.id=tr.from_team_id JOIN teams tt ON tt.id=tr.to_team_id ORDER BY tr.created_at DESC LIMIT 30");
if($r) while($row=mysqli_fetch_assoc($r)) $transfers[]=$row;
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd"><div><h1>Player <span>Transfers</span></h1></div></div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-ok" data-auto-dismiss="4000"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Transfer recorded!</div><?php endif; ?>
<div style="display:grid;grid-template-columns:1fr 340px;gap:18px;align-items:start">
<div class="card"><div class="card-header"><h2>// Transfer History</h2></div>
<?php if (empty($transfers)): ?><div class="empty-state">No transfers yet.</div><?php else: ?>
<table class="tbl"><thead><tr><th>Player</th><th>From</th><th>To</th><th>Type</th><th>Date</th></tr></thead><tbody>
<?php foreach ($transfers as $tr): ?><tr><td><?=e($tr['pname'])?></td><td class="text-muted"><?=e($tr['fname']??'—')?></td><td><?=e($tr['tname'])?></td><td><span class="pill pill-info"><?=e($tr['transfer_type'])?></span></td><td class="mono" style="font-size:.72rem"><?=date('d M Y',strtotime($tr['created_at']))?></td></tr><?php endforeach; ?>
</tbody></table><?php endif; ?></div>
<div class="card card-b"><div class="card-hd mb-12"><h2>// Record Transfer</h2></div>
<form method="POST"><?= csrf_field() ?>
  <div class="fg"><label class="fl">Player *</label><select name="player_id" class="fi" required><option value="">Select player</option><?php foreach($players as $p): ?><option value="<?=$p['id']?>"><?=e($p['full_name'])?> (<?=e($p['tname'])?>)</option><?php endforeach; ?></select></div>
  <div class="fg"><label class="fl">From Team</label><select name="from_team_id" class="fi"><option value="">Free agent</option><?php foreach($teams as $t): ?><option value="<?=$t['id']?>"><?=e($t['name'])?></option><?php endforeach; ?></select></div>
  <div class="fg"><label class="fl">To Team *</label><select name="to_team_id" class="fi" required><option value="">Select team</option><?php foreach($teams as $t): ?><option value="<?=$t['id']?>"><?=e($t['name'])?></option><?php endforeach; ?></select></div>
  <div class="fr"><div class="fg"><label class="fl">Date</label><input name="transfer_date" type="date" class="fi" value="<?=date('Y-m-d')?>"></div><div class="fg"><label class="fl">Type</label><select name="transfer_type" class="fi"><option>permanent</option><option>loan</option><option>free</option><option>return_from_loan</option></select></div></div>
  <div class="fg"><label class="fl">Fee (RWF)</label><input name="fee" type="number" class="fi" value="0"></div>
  <div class="fg"><label class="fl">Notes</label><textarea name="notes" class="fi" rows="2"></textarea></div>
  <button type="submit" name="add_transfer" class="btn btn-red btn-block">Record Transfer</button>
</form></div>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
