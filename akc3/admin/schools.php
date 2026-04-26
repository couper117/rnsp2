<?php
/**
 * admin/schools.php — Schools List Page
 * ────────────────────────────────────────
 * Displays all registered schools in a searchable table.
 * Columns: name, province, district, contact, teams count, status, actions.
 * Actions: view school detail, edit, soft-delete (sets active=0).
 * ────────────────────────────────────────
 */

$admin_title = 'Schools';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    mysqli_query($conn,"UPDATE schools SET active=0 WHERE id=".(int)$_GET['del']);
    log_act('delete_school',$_GET['del']);
    go('schools.php?ok=1');
}

$prov_f = (int)($_GET['prov'] ?? 0);
$search = trim($_GET['q'] ?? '');
$where = "s.active=1";
if ($prov_f) $where .= " AND s.province_id=$prov_f";
if ($search) $where .= " AND s.name LIKE '%" . esc($search) . "%'";

$schools = [];
if ($conn) {
    $r = mysqli_query($conn,"SELECT s.*, p.name pn, d.name dn,
        (SELECT COUNT(*) FROM teams t WHERE t.school_id=s.id AND t.active=1) tc,
        (SELECT COUNT(*) FROM players pl WHERE pl.school_id=s.id AND pl.active=1) pc
        FROM schools s
        LEFT JOIN provinces p ON s.province_id=p.id
        LEFT JOIN districts d ON s.district_id=d.id
        WHERE $where ORDER BY s.name");
    while ($r && $row = mysqli_fetch_assoc($r)) $schools[] = $row;
}
$provinces = [];
if ($conn) { $r = mysqli_query($conn,"SELECT * FROM provinces ORDER BY name"); while($r&&$row=mysqli_fetch_assoc($r)) $provinces[]=$row; }
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Schools</div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-ok auto-dismiss"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Done!</div><?php endif; ?>

<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;align-items:flex-end">
  <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;flex:1">
    <input type="text" name="q" class="fi" style="max-width:220px" placeholder="Search school…" value="<?= e($search) ?>">
    <select name="prov" class="fi" style="max-width:200px">
      <option value="">All Provinces</option>
      <?php foreach ($provinces as $p): ?><option value="<?= $p['id'] ?>" <?= $prov_f==$p['id']?'selected':'' ?>><?= e($p['name']) ?></option><?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-p btn-sm">Filter</button>
    <?php if ($search||$prov_f): ?><a href="schools.php" class="btn btn-o btn-sm">Clear</a><?php endif; ?>
  </form>
  <a href="add_school.php" class="btn btn-p btn-sm">+ Add School</a>
</div>

<div class="tw">
  <div class="tw-head"><span class="tw-title">Schools (<?= count($schools) ?>)</span></div>
  <div style="overflow-x:auto">
    <table class="at">
      <thead><tr><th>School</th><th>Province</th><th>District</th><th>Coordinator</th><th>Teams</th><th>Players</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (empty($schools)): ?>
        <tr><td colspan="7" style="text-align:center;padding:22px;color:var(--g500);font-size:.84rem">No schools. <a href="import.php">Import CSV</a> or <a href="add_school.php">add manually</a>.</td></tr>
      <?php else: foreach ($schools as $sc): ?>
        <tr>
          <td><strong style="font-size:.86rem"><?= e($sc['name']) ?></strong><?php if ($sc['code']): ?><br><span style="font-size:.72rem;color:var(--g500)"><?= e($sc['code']) ?></span><?php endif; ?></td>
          <td><span class="badge b-nv" style="font-size:.63rem"><?= e($sc['pn'] ?? '—') ?></span></td>
          <td style="font-size:.8rem"><?= e($sc['dn'] ?? '—') ?></td>
          <td style="font-size:.8rem"><?= e($sc['coordinator'] ?? '—') ?><?php if ($sc['coord_phone']): ?><br><span style="font-size:.72rem;color:var(--g500)"><?= e($sc['coord_phone']) ?></span><?php endif; ?></td>
          <td style="text-align:center;font-weight:600"><?= $sc['tc'] ?></td>
          <td style="text-align:center;font-weight:600"><?= $sc['pc'] ?></td>
          <td class="act">
            <a href="view_school.php?id=<?= $sc['id'] ?>" class="ab av2" title="View"><i data-lucide="eye" class="w-4 h-4 inline"></i></a>
            <a href="edit_school.php?id=<?= $sc['id'] ?>" class="ab ae" title="Edit"><i data-lucide="edit" class="w-4 h-4 inline"></i></a>
            <a href="schools.php?del=<?= $sc['id'] ?>" class="ab ad" data-confirm="Deactivate <?= e($sc['name']) ?>?" title="Delete"></a>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
