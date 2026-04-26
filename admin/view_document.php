<?php
require_once __DIR__ . '/../config.php';
require_admin();
$id  = (int)($_GET['id'] ?? 0);
if (!$id) go(BASE_URL . '/admin/documents.php');
$doc = db_row("SELECT pd.*,p.full_name pname,p.id pid,t.name tname,t.id tid FROM player_documents pd JOIN players p ON p.id=pd.player_id JOIN teams t ON t.id=p.team_id WHERE pd.id=$id");
if (!$doc) go(BASE_URL . '/admin/documents.php');
$file = DOC_PATH . $doc['filename'];
if (!file_exists($file)) $file = UPLOAD_PATH . 'documents/' . $doc['filename'];
$ext  = strtolower(pathinfo($doc['filename'], PATHINFO_EXTENSION));
$admin_title = 'View Document';
$doc_labels  = ['birth_certificate'=>'Birth Certificate','passport'=>'Passport','national_id'=>'National ID','medical'=>'Medical Cert','other'=>'Document'];
// Handle approve/reject from this page
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_doc'])) {
    csrf_check();
    $status = in_array($_POST['status'] ?? '', ['approved','rejected']) ? $_POST['status'] : 'pending';
    $note   = esc(trim($_POST['review_note'] ?? ''));
    $uid    = (int)$_SESSION['rnsp_uid'];
    mysqli_query($conn, "UPDATE player_documents SET status='$status',review_note='$note',reviewed_by=$uid WHERE id=$id");
    if ($status === 'approved') {
        $req_app = db_val("SELECT COUNT(*) c FROM player_documents WHERE player_id=".(int)$doc['pid']." AND doc_type IN('birth_certificate','passport','national_id') AND status='approved'");
        if ($req_app >= 3) mysqli_query($conn, "UPDATE players SET status='verified',verified_at=NOW(),verified_by=$uid WHERE id=".(int)$doc['pid']);
    }
    log_act('Review Document', "doc $id <i data-lucide="arrow-right" class="w-4 h-4 inline"></i> $status", 'documents');
    go(BASE_URL . '/admin/view_document.php?id=' . $id . '&ok=' . $status);
}
include __DIR__ . '/includes/ah.php';
?>
<div class="page-hd">
  <div><h1>Document <span>Viewer</span></h1><div class="page-hd-sub"><?= e($doc['pname']) ?> — <?= e($doc['tname']) ?> — <?= e($doc_labels[$doc['doc_type']] ?? $doc['doc_type']) ?></div></div>
  <div class="hd-acts">
    <a href="documents.php" class="btn btn-ghost btn-sm"><i data-lucide="arrow-left" class="w-4 h-4 inline"></i> Back</a>
    <a href="view_team.php?id=<?= $doc['tid'] ?>" class="btn btn-outline btn-sm">View Team</a>
    <a href="download_document.php?id=<?= $id ?>" class="btn btn-outline btn-sm">⬇ Download</a>
  </div>
</div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Document <?= e($_GET['ok']) ?>!</div><?php endif; ?>
<!-- Doc info -->
<div class="card" style="margin-bottom:18px">
  <div class="card-body" style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px">
    <div><div style="font-size:.62rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;margin-bottom:4px">Player</div><div style="font-weight:600"><?= e($doc['pname']) ?></div></div>
    <div><div style="font-size:.62rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;margin-bottom:4px">Team</div><div><?= e($doc['tname']) ?></div></div>
    <div><div style="font-size:.62rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;margin-bottom:4px">Document Type</div><div><?= e($doc_labels[$doc['doc_type']] ?? $doc['doc_type']) ?></div></div>
    <div><div style="font-size:.62rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;margin-bottom:4px">Status</div><?= status_badge($doc['status']) ?></div>
  </div>
</div>
<!-- Review form -->
<?php if ($doc['status'] === 'pending'): ?>
<div class="card" style="margin-bottom:18px">
  <div class="card-header"><h3>Review This Document</h3></div>
  <div class="card-body">
    <form method="POST" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap">
      <?= csrf_field() ?>
      <div class="fg" style="flex:1;min-width:200px;margin-bottom:0"><label class="fl">Note (optional)</label><input name="review_note" class="fi" placeholder="Optional feedback for team..."></div>
      <button type="submit" name="review_doc" onclick="document.querySelector('[name=status]').value='approved'" class="btn btn-green"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Approve</button>
      <button type="submit" name="review_doc" onclick="document.querySelector('[name=status]').value='rejected'" class="btn btn-danger"> Reject</button>
      <input type="hidden" name="status" value="approved">
    </form>
  </div>
</div>
<?php elseif ($doc['status'] === 'rejected'): ?>
<div class="alert alert-error" style="margin-bottom:18px"> Rejected: <?= e($doc['review_note'] ?? 'No reason given') ?> — <form method="POST" style="display:inline"><?= csrf_field() ?><input type="hidden" name="status" value="approved"><input type="hidden" name="review_note" value="Re-approved after review"><button type="submit" name="review_doc" class="btn btn-green btn-sm">Re-Approve</button></form></div>
<?php elseif ($doc['status'] === 'approved'): ?>
<div class="alert alert-success" style="margin-bottom:18px"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Approved on <?= $doc['reviewed_by'] ? date('d M Y', strtotime($doc['uploaded_at'])) : '—' ?></div>
<?php endif; ?>
<!-- Document preview -->
<div class="card">
  <div class="card-header"><h3>Document Preview</h3></div>
  <div class="card-body text-center">
    <?php if (!file_exists($file)): ?>
    <div class="empty-state"><div class="empty-icon"></div><p>File not found on server. The team may need to re-upload.</p></div>
    <?php elseif ($ext === 'pdf'): ?>
    <iframe src="secure_doc.php?id=<?= $id ?>" width="100%" height="700" style="border:none;border-radius:var(--r)"></iframe>
    <?php elseif (in_array($ext, ['jpg','jpeg','png','gif','webp'])): ?>
    <img src="secure_doc.php?id=<?= $id ?>" style="max-width:100%;max-height:700px;border-radius:var(--r);box-shadow:var(--sh2);margin:0 auto">
    <?php else: ?>
    <div class="empty-state"><div class="empty-icon"><i data-lucide="file-text" class="w-4 h-4 inline"></i></div><p>Preview not available for this file type. <a href="download_document.php?id=<?= $id ?>" style="color:var(--red)">Download to view</a>.</p></div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
