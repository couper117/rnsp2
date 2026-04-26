<?php
$admin_title = 'Competitions';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    mysqli_query($conn, "DELETE FROM competitions WHERE id=" . (int)$_GET['del']);
    log_act('delete_competition', $_GET['del']);
    go('competitions.php?ok=1');
}
$comps = [];
if ($conn) {
    $r = mysqli_query($conn, "SELECT c.*, sp.name spn FROM competitions c LEFT JOIN sports sp ON c.sport_id=sp.id ORDER BY c.created_at DESC");
    while ($r && $row = mysqli_fetch_assoc($r)) $comps[] = $row;
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Competitions</div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-ok auto-dismiss"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Done!</div><?php endif; ?>
<div class="tw">
  <div class="tw-head"><span class="tw-title">Competitions (<?= count($comps) ?>)</span><a href="add_competition.php" class="btn btn-p btn-sm">+ Add</a></div>
  <table class="at">
    <thead><tr><th>Name</th><th>Edition</th><th>Sport</th><th>Level</th><th>Status</th><th>Dates</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if (empty($comps)): ?>
      <tr><td colspan="7" style="text-align:center;padding:22px;color:var(--g500)">No competitions yet.</td></tr>
    <?php else: foreach ($comps as $c): ?>
      <tr>
        <td><strong style="font-size:.86rem"><?= e($c['name']) ?></strong></td>
        <td style="font-size:.82rem"><?= e($c['edition'] ?? '—') ?></td>
        <td><?= e($c['spn'] ?? 'All sports') ?></td>
        <td><?= ucfirst($c['level']) ?></td>
        <td><span class="badge <?= $c['status'] === 'ongoing' ? 'b-ok' : ($c['status'] === 'completed' ? 'b-gd' : 'b-nv') ?>"><?= e($c['status']) ?></span></td>
        <td style="font-size:.74rem;color:var(--g500)"><?= $c['start_date'] ? date('d M Y', strtotime($c['start_date'])) : '—' ?></td>
        <td class="act">
          <a href="edit_competition.php?id=<?= $c['id'] ?>" class="ab ae" title="Edit"><i data-lucide="edit" class="w-4 h-4 inline"></i></a>
          <a href="competitions.php?del=<?= $c['id'] ?>" class="ab ad" data-confirm="Delete this competition?"></a>
        </td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
