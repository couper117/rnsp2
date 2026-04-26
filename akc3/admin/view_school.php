<?php
$admin_title = 'View School';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) go('schools.php');
$sc = null;
if ($conn) {
    $r = mysqli_query($conn,"SELECT s.*, p.name pn, d.name dn FROM schools s LEFT JOIN provinces p ON s.province_id=p.id LEFT JOIN districts d ON s.district_id=d.id WHERE s.id=$id AND s.active=1 LIMIT 1");
    $sc = $r ? mysqli_fetch_assoc($r) : null;
}
if (!$sc) { echo '<div class="alert alert-err">School not found.</div>'; include __DIR__ . '/includes/af.php'; exit; }

$teams = [];
if ($conn) {
    $r = mysqli_query($conn,"SELECT t.*, sp.name spn, (SELECT COUNT(*) FROM players p WHERE p.team_id=t.id AND p.active=1) pc FROM teams t JOIN sports sp ON t.sport_id=sp.id WHERE t.school_id=$id AND t.active=1 ORDER BY sp.name");
    while ($r && $row = mysqli_fetch_assoc($r)) $teams[] = $row;
}
$total_players = array_sum(array_column($teams, 'pc'));
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="schools.php">Schools</a><span>/</span>View</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">
  <div class="fc">
    <div class="fc-title" style="display:flex;justify-content:space-between;align-items:center">
      <span><?= e($sc['name']) ?></span>
      <a href="edit_school.php?id=<?= $sc['id'] ?>" class="btn btn-g btn-sm"><i data-lucide="edit" class="w-4 h-4 inline"></i> Edit</a>
    </div>
    <div class="sr"><div class="sr-lbl">Code</div><div><?= e($sc['code'] ?? '—') ?></div></div>
    <div class="sr"><div class="sr-lbl">Category</div><div><span class="badge b-nv"><?= ucfirst($sc['category'] ?? 'secondary') ?></span></div></div>
    <div class="sr"><div class="sr-lbl">Province</div><div><?= e($sc['pn'] ?? '—') ?></div></div>
    <div class="sr"><div class="sr-lbl">District</div><div><?= e($sc['dn'] ?? '—') ?></div></div>
    <div class="sr"><div class="sr-lbl">Sector / Cell</div><div><?= e(($sc['sector'] ?? '—') . ' / ' . ($sc['cell'] ?? '—')) ?></div></div>
    <div class="sr"><div class="sr-lbl">Head Teacher</div><div><?= e($sc['head_teacher'] ?? '—') ?></div></div>
  </div>
  <div class="fc">
    <div class="fc-title">Contact & Registration</div>
    <div class="sr"><div class="sr-lbl">Coordinator</div><div><?= e($sc['coordinator'] ?? '—') ?></div></div>
    <div class="sr"><div class="sr-lbl">Coord Phone</div><div><?= e($sc['coord_phone'] ?? '—') ?></div></div>
    <div class="sr"><div class="sr-lbl">Coord Email</div><div><?= e($sc['coord_email'] ?? '—') ?></div></div>
    <div class="sr"><div class="sr-lbl">School Phone</div><div><?= e($sc['phone'] ?? '—') ?></div></div>
    <div class="sr"><div class="sr-lbl">School Email</div><div><?= e($sc['email'] ?? '—') ?></div></div>
    <div class="sr"><div class="sr-lbl">Teams / Players</div><div><strong><?= count($teams) ?></strong> teams · <strong><?= $total_players ?></strong> players</div></div>
  </div>
</div>

<div class="tw">
  <div class="tw-head">
    <span class="tw-title">Teams (<?= count($teams) ?>)</span>
    <a href="add_team.php?school=<?= $sc['id'] ?>" class="btn btn-p btn-sm">+ Add Team</a>
  </div>
  <div style="overflow-x:auto">
    <table class="at">
      <thead><tr><th>Sport</th><th>Gender</th><th>Age</th><th>Level</th><th>Coach</th><th>Players</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (empty($teams)): ?>
        <tr><td colspan="7" style="text-align:center;padding:22px;color:var(--g500);font-size:.84rem">No teams registered yet.</td></tr>
      <?php else: foreach ($teams as $t): ?>
        <tr>
          <td><span class="badge b-nv"><?= e($t['spn']) ?></span></td>
          <td style="font-size:.82rem"><?= ucfirst($t['gender']) ?></td>
          <td><span class="badge b-gd"><?= e($t['age_category']) ?></span></td>
          <td style="font-size:.82rem"><?= ucfirst($t['level']) ?></td>
          <td style="font-size:.82rem"><?= e($t['coach_name'] ?? '—') ?></td>
          <td style="text-align:center;font-weight:600"><?= $t['pc'] ?></td>
          <td class="act">
            <a href="players.php?team=<?= $t['id'] ?>" class="ab av2" title="Players"><i data-lucide="footprints" class="w-4 h-4 inline"></i></a>
            <a href="edit_team.php?id=<?= $t['id'] ?>" class="ab ae" title="Edit"><i data-lucide="edit" class="w-4 h-4 inline"></i></a>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
