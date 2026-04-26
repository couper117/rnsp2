<?php
$admin_title = 'Fixtures';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    mysqli_query($conn, "DELETE FROM fixtures WHERE id=" . (int)$_GET['del']);
    log_act('delete_fixture', $_GET['del']);
    go('fixtures.php?ok=1');
}
$fixes = [];
if ($conn) {
    $r = mysqli_query($conn, "SELECT f.*, hs.name hn, as2.name an, sp.name spn
        FROM fixtures f
        JOIN teams ht ON f.home_team_id=ht.id JOIN schools hs ON ht.school_id=hs.id
        JOIN teams at2 ON f.away_team_id=at2.id JOIN schools as2 ON at2.school_id=as2.id
        JOIN sports sp ON ht.sport_id=sp.id
        ORDER BY f.created_at DESC LIMIT 200");
    while ($r && $row = mysqli_fetch_assoc($r)) $fixes[] = $row;
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Fixtures</div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-ok auto-dismiss"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Done!</div><?php endif; ?>
<div class="tw">
  <div class="tw-head">
    <span class="tw-title">Fixtures (<?= count($fixes) ?>)</span>
    <div style="display:flex;gap:8px">
      <a href="enter_result.php" class="btn btn-ok btn-sm"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Enter Result</a>
      <a href="add_fixture.php" class="btn btn-p btn-sm">+ Add Fixture</a>
    </div>
  </div>
  <table class="at">
    <thead><tr><th>Home</th><th>Away</th><th>Sport</th><th>Date</th><th>Venue</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if (empty($fixes)): ?>
      <tr><td colspan="7" style="text-align:center;padding:22px;color:var(--g500)">No fixtures yet. <a href="add_fixture.php">Add one</a>.</td></tr>
    <?php else: foreach ($fixes as $f): ?>
      <tr>
        <td style="font-size:.85rem"><strong><?= e($f['hn']) ?></strong></td>
        <td style="font-size:.85rem"><strong><?= e($f['an']) ?></strong></td>
        <td><span class="badge b-nv"><?= e($f['spn']) ?></span></td>
        <td style="font-size:.76rem;color:var(--g500)"><?= $f['match_date'] ? date('d M Y H:i', strtotime($f['match_date'])) : 'TBD' ?></td>
        <td style="font-size:.8rem"><?= e($f['venue'] ?? '—') ?></td>
        <td><span class="badge <?= $f['status'] === 'completed' ? 'b-ok' : ($f['status'] === 'ongoing' ? 'b-gd' : 'b-nv') ?>"><?= e($f['status']) ?></span></td>
        <td class="act">
          <a href="enter_result.php?fixture=<?= $f['id'] ?>" class="ab av2" title="Enter Result"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i></a>
          <a href="edit_fixture.php?id=<?= $f['id'] ?>" class="ab ae" title="Edit"><i data-lucide="edit" class="w-4 h-4 inline"></i></a>
          <a href="fixtures.php?del=<?= $f['id'] ?>" class="ab ad" data-confirm="Delete this fixture?"></a>
        </td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
