<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Player Documents';
require_admin();

// Review action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_doc'])) {
    csrf_check();
    $did    = (int)$_POST['doc_id'];
    $status = in_array($_POST['status'] ?? '', ['approved','rejected']) ? $_POST['status'] : 'pending';
    $note   = esc(trim($_POST['review_note'] ?? ''));
    $uid    = (int)$_SESSION['rnsp_uid'];
    mysqli_query($conn, "UPDATE player_documents SET status='$status',review_note='$note',reviewed_by=$uid WHERE id=$did");
    // Auto-verify player when all 3 core docs approved
    if ($status === 'approved') {
        $doc = db_row("SELECT player_id FROM player_documents WHERE id=$did");
        if ($doc) {
            $pid     = (int)$doc['player_id'];
            $req_app = db_val("SELECT COUNT(*) c FROM player_documents WHERE player_id=$pid AND doc_type IN('birth_certificate','passport','national_id') AND status='approved'");
            if ($req_app >= 3) {
                mysqli_query($conn, "UPDATE players SET status='verified',verified_at=NOW(),verified_by=$uid WHERE id=$pid");
            }
        }
    }
    log_act('Review Document', "doc $did <i data-lucide="arrow-right" class="w-4 h-4 inline"></i> $status", 'documents');
    go(BASE_URL . '/admin/documents.php?ok=reviewed&status=' . ($_GET['status'] ?? 'pending'));
}

$sf     = trim($_GET['status'] ?? 'pending');
$search = trim($_GET['q'] ?? '');
$page   = max(1, (int)($_GET['page'] ?? 1));
$per    = 25;

$where  = "WHERE 1=1";
if ($sf !== 'all') $where .= " AND pd.status='" . esc($sf) . "'";
if ($search)       $where .= " AND (p.full_name LIKE '%" . esc($search) . "%' OR t.name LIKE '%" . esc($search) . "%')";

$total  = db_val("SELECT COUNT(*) c FROM player_documents pd JOIN players p ON p.id=pd.player_id JOIN teams t ON t.id=p.team_id $where");
$offset = ($page - 1) * $per;
$docs   = db_rows("SELECT pd.*,p.full_name pname,p.photo pphoto,t.name tname,t.id tid,u.full_name rname
                   FROM player_documents pd
                   JOIN players p  ON p.id=pd.player_id
                   JOIN teams t    ON t.id=p.team_id
                   LEFT JOIN users u ON u.id=pd.reviewed_by
                   $where ORDER BY pd.uploaded_at DESC LIMIT $per OFFSET $offset");

$counts = [
    'pending'  => db_val("SELECT COUNT(*) c FROM player_documents WHERE status='pending'"),
    'approved' => db_val("SELECT COUNT(*) c FROM player_documents WHERE status='approved'"),
    'rejected' => db_val("SELECT COUNT(*) c FROM player_documents WHERE status='rejected'"),
    'all'      => db_val("SELECT COUNT(*) c FROM player_documents"),
];

$doc_labels = ['birth_certificate'=>'🪪 Birth Cert','passport'=>' Passport','national_id'=>'🪪 National ID','medical'=>' Medical','other'=>'<i data-lucide="file-text" class="w-4 h-4 inline"></i> Other'];

include __DIR__ . '/includes/ah.php';
?>
<div class="page-hd">
  <div><h1>Player <span>Documents</span></h1><div class="page-hd-sub">Review verification documents uploaded by teams</div></div>
  <div class="hd-acts">
    <?php if ($counts['pending']): ?>
    <span style="background:var(--red);color:#fff;padding:5px 14px;border-radius:20px;font-size:.72rem;font-weight:700"><?= $counts['pending'] ?> Pending</span>
    <?php endif; ?>
  </div>
</div>

<?php if (isset($_GET['ok'])): ?>
<div class="alert alert-success" data-auto-dismiss="4000"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Document reviewed. Player auto-verified when Birth Cert + Passport + National ID all approved.</div>
<?php endif; ?>

<!-- Status tabs -->
<div style="display:flex;border-bottom:2px solid var(--border);margin-bottom:20px;gap:0">
  <?php foreach (['pending'=>'<i data-lucide="hourglass" class="w-4 h-4 inline"></i> Pending','approved'=>'<i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Approved','rejected'=>' Rejected','all'=>'All'] as $s=>$lbl): ?>
  <a href="documents.php?status=<?= $s ?>" style="padding:10px 20px;font-size:.82rem;font-weight:600;color:<?= $sf===$s?'var(--red)':'var(--muted)'?>;border-bottom:2px solid <?= $sf===$s?'var(--red)':'transparent'?>;margin-bottom:-2px;text-decoration:none;transition:all .2s">
    <?= $lbl ?> <span style="background:var(--surface2);padding:1px 7px;border-radius:20px;font-size:.68rem"><?= $counts[$s] ?></span>
  </a>
  <?php endforeach; ?>
</div>

<form method="GET" style="margin-bottom:16px;display:flex;gap:10px;flex-wrap:wrap">
  <input type="hidden" name="status" value="<?= e($sf) ?>">
  <input name="q" class="fi" style="max-width:260px" placeholder="Search player or team..." value="<?= e($search) ?>">
  <button type="submit" class="btn btn-outline btn-sm">Search</button>
  <?php if ($search): ?><a href="documents.php?status=<?= e($sf) ?>" class="btn btn-ghost btn-sm">Clear</a><?php endif; ?>
</form>

<div class="alert alert-info">
   Documents are stored securely. Click <strong>View</strong> to open a document. Players are automatically <strong>Verified</strong> when Birth Certificate, Passport, and National ID are all approved.
</div>

<?php if (empty($docs)): ?>
<div class="card"><div class="empty-state"><div class="empty-icon"><i data-lucide="file-text" class="w-4 h-4 inline"></i></div><p>No <?= $sf !== 'all' ? $sf : '' ?> documents.</p></div></div>
<?php else: ?>
<div class="card">
  <div class="card-header"><h3>Documents (<?= $total ?>)</h3></div>
  <div style="overflow-x:auto">
  <table class="tbl">
    <thead><tr><th>Player</th><th>Team</th><th>Type</th><th>File</th><th>Uploaded</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($docs as $d): ?>
    <tr>
      <td>
        <div style="display:flex;align-items:center;gap:8px">
          <?php if ($d['pphoto']): ?>
          <img src="<?= UPLOAD_URL ?>players/<?= e($d['pphoto']) ?>" style="width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid var(--border)">
          <?php else: ?>
          <div style="width:32px;height:32px;border-radius:50%;background:var(--red-glow);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--red)"></div>
          <?php endif; ?>
          <span style="font-weight:600;font-size:.84rem"><?= e($d['pname']) ?></span>
        </div>
      </td>
      <td><a href="view_team.php?id=<?= $d['tid'] ?>" class="btn btn-ghost btn-sm"><?= e($d['tname']) ?></a></td>
      <td><span style="background:var(--surface2);padding:3px 8px;border-radius:4px;font-size:.72rem;font-weight:600"><?= $doc_labels[$d['doc_type']] ?? e($d['doc_type']) ?></span></td>
      <td style="font-size:.72rem;color:var(--muted)"><?= e($d['original_name'] ?? $d['filename']) ?><br><span style="color:var(--faint)"><?= $d['file_size'] ? round($d['file_size']/1024,1).' KB' : '' ?></span></td>
      <td style="font-size:.72rem;color:var(--muted)"><?= date('d M Y', strtotime($d['uploaded_at'])) ?></td>
      <td><?= status_badge($d['status']) ?><?php if ($d['review_note']): ?><br><small style="color:var(--muted);font-size:.68rem"><?= e($d['review_note']) ?></small><?php endif; ?></td>
      <td>
        <div class="action-btns">
          <a href="view_document.php?id=<?= $d['id'] ?>" target="_blank" class="btn btn-outline btn-sm"><i data-lucide="eye" class="w-4 h-4 inline"></i> View</a>
          <?php if ($d['status'] !== 'approved'): ?>
          <form method="POST" style="display:inline"><?= csrf_field() ?>
            <input type="hidden" name="doc_id" value="<?= $d['id'] ?>">
            <input type="hidden" name="status" value="approved">
            <input type="hidden" name="review_note" value="Approved">
            <button type="submit" name="review_doc" class="btn btn-green btn-sm"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i></button>
          </form>
          <?php endif; ?>
          <?php if ($d['status'] !== 'rejected'): ?>
          <button onclick="showReject(<?= $d['id'] ?>)" class="btn btn-danger btn-sm"></button>
          <?php endif; ?>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <?php echo paginate($total,$per,$page,'documents.php?status='.e($sf).($search?'&q='.urlencode($search):'')); ?>
</div>
<?php endif; ?>

<!-- Reject modal -->
<div id="rejectModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center">
  <div style="background:var(--surface);border:1.5px solid var(--border);border-radius:var(--r2);padding:28px;max-width:400px;width:90%;box-shadow:var(--sh3)">
    <h3 style="font-family:var(--fh);font-size:1.2rem;margin-bottom:16px">Reject Document</h3>
    <form method="POST"><?= csrf_field() ?>
      <input type="hidden" name="doc_id" id="rejectDocId">
      <input type="hidden" name="status" value="rejected">
      <div class="fg"><label class="fl">Reason (shown to team)</label><textarea name="review_note" class="fi" rows="3" required placeholder="e.g. Document is blurry, please re-upload a clear copy"></textarea></div>
      <div style="display:flex;gap:8px">
        <button type="submit" name="review_doc" class="btn btn-danger">Reject</button>
        <button type="button" onclick="document.getElementById('rejectModal').style.display='none'" class="btn btn-ghost">Cancel</button>
      </div>
    </form>
  </div>
</div>
<script>
function showReject(id){document.getElementById('rejectDocId').value=id;var m=document.getElementById('rejectModal');m.style.display='flex';}
document.getElementById('rejectModal').addEventListener('click',function(e){if(e.target===this)this.style.display='none';});
</script>
<?php include __DIR__ . '/includes/af.php'; ?>
