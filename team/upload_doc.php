<?php
require_once __DIR__ . '/../config.php';
$admin_title='Upload Documents';
require_team();
$myteam=get_my_team(); if (!$myteam) go(BASE_URL.'/team/register.php');
$tid=(int)$myteam['id'];
$pid=(int)($_GET['player']??0);
$player=null;
if ($pid && $conn) { $r=mysqli_query($conn,"SELECT * FROM players WHERE id=$pid AND team_id=$tid"); if($r) $player=mysqli_fetch_assoc($r); }
if (!$player) go(BASE_URL.'/team/players.php');
if ($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['upload_doc'])) {
  csrf_check();
  $dtype=trim($_POST['doc_type']??'');
  $fn=upload_document('document',$pid);
  if ($fn&&$dtype) {
    $oname=esc(basename($_FILES['document']['name']??''));
    $sz=(int)($_FILES['document']['size']??0);
    $mime=esc($_FILES['document']['type']??'');
    mysqli_query($conn,"INSERT INTO player_documents (player_id,doc_type,filename,original_name,file_size,mime_type) VALUES($pid,'".esc($dtype)."','".esc($fn)."','$oname',$sz,'$mime')");
    log_act('Upload Document',$dtype.' for player '.$pid,'team');
    go(BASE_URL.'/team/upload_doc.php?player='.$pid.'&ok=1');
  }
}
$docs=[];
if ($conn) { $r=mysqli_query($conn,"SELECT * FROM player_documents WHERE player_id=$pid ORDER BY uploaded_at DESC"); if($r) while($row=mysqli_fetch_assoc($r)) $docs[]=$row; }
include __DIR__ . '/includes/th.php';
?>
<div class="page-hd"><div><h1>Documents: <span><?= e($player['full_name']) ?></span></h1></div><div><a href="players.php" class="btn btn-ghost btn-sm"><i data-lucide="arrow-left" class="w-4 h-4 inline"></i> Players</a></div></div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-ok" data-auto-dismiss="4000"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Document uploaded!</div><?php endif; ?>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start">
<div class="card card-b">
  <div style="font-family:var(--fh);font-weight:700;margin-bottom:14px">Upload New Document</div>
  <div class="alert alert-warn"> Documents are stored securely and only visible to administrators for verification.</div>
  <form method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="fg"><label class="fl">Document Type *</label>
      <select name="doc_type" class="fi" required>
        <option value="">Select type</option>
        <option value="birth_certificate">Birth Certificate</option>
        <option value="passport">Passport</option>
        <option value="national_id">National ID</option>
        <option value="medical">Medical Certificate</option>
        <option value="other">Other</option>
      </select>
    </div>
    <div class="fg"><label class="fl">File (PDF, JPG, PNG — max 8MB)</label><input name="document" type="file" class="fi" accept=".pdf,.jpg,.jpeg,.png" required></div>
    <button type="submit" name="upload_doc" class="btn btn-red btn-block">Upload Document</button>
  </form>
</div>
<div class="card card-b">
  <div style="font-family:var(--fh);font-weight:700;margin-bottom:14px">Uploaded Documents (<?= count($docs) ?>)</div>
  <?php if (empty($docs)): ?><div class="empty">No documents yet. Upload required documents above.</div>
  <?php else: foreach ($docs as $d): ?>
  <div class="doc-item">
    <div class="doc-ico"><i data-lucide="file-text" class="w-4 h-4 inline"></i></div>
    <div style="flex:1">
      <div class="doc-name"><?= e(str_replace('_',' ',ucfirst($d['doc_type']))) ?></div>
      <div class="doc-type"><?= date('d M Y',strtotime($d['uploaded_at'])) ?></div>
    </div>
    <?= status_badge($d['status']) ?>
    <?php if ($d['review_note']): ?><span style="font-size:.68rem;color:#FCA5A5;margin-left:6px" title="<?= e($d['review_note']) ?>"><i data-lucide="alert-triangle" class="w-4 h-4 inline text-yellow-500"></i></span><?php endif; ?>
  </div>
  <?php endforeach; endif; ?>
</div>
</div>
<?php include __DIR__ . '/includes/tf.php'; ?>
