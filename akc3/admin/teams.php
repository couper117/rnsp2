<?php
$admin_title = 'Teams';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    mysqli_query($conn,"UPDATE teams SET active=0 WHERE id=".(int)$_GET['del']);
    log_act('delete_team',$_GET['del']);
    go('teams.php?ok=1');
}

$school_f = (int)($_GET['school'] ?? 0);
$sport_f  = (int)($_GET['sport']  ?? 0);
$where = "t.active=1";
if ($school_f) $where .= " AND t.school_id=$school_f";
if ($sport_f)  $where .= " AND t.sport_id=$sport_f";

$teams = [];
if ($conn) {
    $r = mysqli_query($conn,"SELECT t.*, s.name sn, sp.name spn,
        (SELECT COUNT(*) FROM players p WHERE p.team_id=t.id AND p.active=1) pc
        FROM teams t
        JOIN schools s ON t.school_id=s.id
        JOIN sports sp ON t.sport_id=sp.id
        WHERE $where ORDER BY s.name, sp.name");
    while ($r && $row = mysqli_fetch_assoc($r)) $teams[] = $row;
}
$schools = [];
if ($conn) { $r=mysqli_query($conn,"SELECT id,name FROM schools WHERE active=1 ORDER BY name"); while($r&&$row=mysqli_fetch_assoc($r)) $schools[]=$row; }
$sports = [];
if ($conn) { $r=mysqli_query($conn,"SELECT id,name FROM sports WHERE active=1 ORDER BY name"); while($r&&$row=mysqli_fetch_assoc($r)) $sports[]=$row; }
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Teams</div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-ok auto-dismiss"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Done!</div><?php endif; ?>

<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;align-items:flex-end">
  <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;flex:1">
    <select name="school" class="fi" style="max-width:220px">
      <option value="">All Schools</option>
      <?php foreach ($schools as $sc): ?><option value="<?= $sc['id'] ?>" <?= $school_f==$sc['id']?'selected':'' ?>><?= e($sc['name']) ?></option><?php endforeach; ?>
    </select>
    <select name="sport" class="fi" style="max-width:180px">
      <option value="">All Sports</option>
      <?php foreach ($sports as $sp): ?><option value="<?= $sp['id'] ?>" <?= $sport_f==$sp['id']?'selected':'' ?>><?= e($sp['name']) ?></option><?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-p btn-sm">Filter</button>
    <?php if ($school_f||$sport_f): ?><a href="teams.php" class="btn btn-o btn-sm">Clear</a><?php endif; ?>
  </form>
  <a href="add_team.php" class="btn btn-p btn-sm">+ Add Team</a>
</div>

<div class="tw">
  <div class="tw-head"><span class="tw-title">Teams (<?= count($teams) ?>)</span></div>
  <div style="overflow-x:auto">
    <table class="at">
      <thead><tr><th>School</th><th>Sport</th><th>Gender</th><th>Age</th><th>Level</th><th>Coach</th><th>Players</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (empty($teams)): ?>
        <tr><td colspan="8" style="text-align:center;padding:22px;color:var(--g500);font-size:.84rem">No teams found.</td></tr>
      <?php else: foreach ($teams as $t): ?>
        <tr>
          <td style="font-size:.86rem"><strong><?= e($t['sn']) ?></strong></td>
          <td><span class="badge b-nv"><?= e($t['spn']) ?></span></td>
          <td style="font-size:.8rem"><?= ucfirst($t['gender']) ?></td>
          <td><span class="badge b-gd"><?= e($t['age_category']) ?></span></td>
          <td style="font-size:.8rem"><?= ucfirst($t['level']) ?></td>
          <td style="font-size:.8rem"><?= e($t['coach_name'] ?? '—') ?></td>
          <td style="text-align:center;font-weight:600"><?= $t['pc'] ?></td>
          <td class="act">
            <a href="players.php?team=<?= $t['id'] ?>" class="ab av2" title="View Players"><i data-lucide="footprints" class="w-4 h-4 inline"></i></a>
            <a href="edit_team.php?id=<?= $t['id'] ?>" class="ab ae" title="Edit"><i data-lucide="edit" class="w-4 h-4 inline"></i></a>
            <a href="teams.php?del=<?= $t['id'] ?>" class="ab ad" data-confirm="Remove this team?" title="Delete"></a>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
