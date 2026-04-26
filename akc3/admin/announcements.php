<?php
$admin_title = 'Announcements';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    mysqli_query($conn, "DELETE FROM announcements WHERE id=" . (int)$_GET['del']);
    log_act('delete_announcement', $_GET['del']);
    go('announcements.php?ok=1');
}
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $aid = (int)$_GET['toggle'];
    mysqli_query($conn, "UPDATE announcements SET published = 1 - published WHERE id=$aid");
    go('announcements.php?ok=1');
}
$anns = [];
if ($conn) {
    $r = mysqli_query($conn, "SELECT a.*, u.full_name author FROM announcements a LEFT JOIN users u ON a.author_id=u.id ORDER BY a.pinned DESC, a.created_at DESC");
    while ($r && $row = mysqli_fetch_assoc($r)) $anns[] = $row;
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Announcements</div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-ok auto-dismiss"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Done!</div><?php endif; ?>
<div class="tw">
  <div class="tw-head">
    <span class="tw-title">Announcements (<?= count($anns) ?>)</span>
    <a href="add_announcement.php" class="btn btn-p btn-sm">+ New Post</a>
  </div>
  <table class="at">
    <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Pinned</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if (empty($anns)): ?>
      <tr><td colspan="6" style="text-align:center;padding:22px;color:var(--g500)">No announcements.</td></tr>
    <?php else: foreach ($anns as $a): ?>
      <tr>
        <td style="font-size:.86rem"><strong><?= e($a['title']) ?></strong></td>
        <td><span class="badge b-nv"><?= e(ucfirst($a['category'])) ?></span></td>
        <td>
          <a href="announcements.php?toggle=<?= $a['id'] ?>" class="badge <?= $a['published'] ? 'b-ok' : 'b-no' ?>" style="cursor:pointer">
            <?= $a['published'] ? ' Published' : ' Hidden' ?>
          </a>
        </td>
        <td><?= $a['pinned'] ? '<span class="badge b-gd"> Pinned</span>' : '—' ?></td>
        <td style="font-size:.74rem;color:var(--g500)"><?= date('d M Y', strtotime($a['created_at'])) ?></td>
        <td class="act">
          <a href="edit_announcement.php?id=<?= $a['id'] ?>" class="ab ae" title="Edit"><i data-lucide="edit" class="w-4 h-4 inline"></i></a>
          <a href="announcements.php?del=<?= $a['id'] ?>" class="ab ad" data-confirm="Delete this announcement?" title="Delete"></a>
        </td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
