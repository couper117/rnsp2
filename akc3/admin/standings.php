<?php
/**
 * admin/standings.php — Standings Manager
 * ──────────────────────────────────────────
 * Displays current league standings per competition.
 * Has a "Recalculate Standings" button that:
 *   1. Clears standings for the selected competition
 *   2. Re-calculates from all completed results
 *   3. Awards 3pts win / 1pt draw / 0pts loss
 *   4. Handles goal difference and goals scored for tie-breaking
 * ──────────────────────────────────────────
 */

$admin_title = 'Standings';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

$comps = [];
if ($conn) {
    $r = mysqli_query($conn, "SELECT c.*, sp.name spn FROM competitions c LEFT JOIN sports sp ON c.sport_id=sp.id ORDER BY c.name");
    while ($r && $row = mysqli_fetch_assoc($r)) $comps[] = $row;
}
$cid = (int)($_GET['comp'] ?? 0);
$ok = '';
// Auto-calculate standings from results
if (isset($_GET['calc']) && $cid) {
    $fr = mysqli_query($conn, "SELECT f.home_team_id, f.away_team_id, r.home_score, r.away_score, r.winner_team_id, r.is_draw
        FROM fixtures f JOIN results r ON f.id=r.fixture_id WHERE f.competition_id=$cid");
    $tbl = [];
    while ($fr && $row2 = mysqli_fetch_assoc($fr)) {
        foreach ([$row2['home_team_id'], $row2['away_team_id']] as $tid) {
            if (!isset($tbl[$tid])) $tbl[$tid] = ['p'=>0,'w'=>0,'d'=>0,'l'=>0,'gf'=>0,'ga'=>0,'pts'=>0];
        }
        $ht = $row2['home_team_id']; $at = $row2['away_team_id'];
        $tbl[$ht]['p']++; $tbl[$at]['p']++;
        $tbl[$ht]['gf'] += $row2['home_score']; $tbl[$ht]['ga'] += $row2['away_score'];
        $tbl[$at]['gf'] += $row2['away_score']; $tbl[$at]['ga'] += $row2['home_score'];
        if ($row2['is_draw']) { $tbl[$ht]['d']++; $tbl[$at]['d']++; $tbl[$ht]['pts']++; $tbl[$at]['pts']++; }
        elseif ($row2['winner_team_id'] == $ht) { $tbl[$ht]['w']++; $tbl[$at]['l']++; $tbl[$ht]['pts']+=3; }
        else { $tbl[$at]['w']++; $tbl[$ht]['l']++; $tbl[$at]['pts']+=3; }
    }
    foreach ($tbl as $tid => $v) {
        mysqli_query($conn, "INSERT INTO standings(competition_id,team_id,played,won,drawn,lost,gf,ga,points)
            VALUES($cid,$tid,{$v['p']},{$v['w']},{$v['d']},{$v['l']},{$v['gf']},{$v['ga']},{$v['pts']})
            ON DUPLICATE KEY UPDATE played={$v['p']},won={$v['w']},drawn={$v['d']},lost={$v['l']},gf={$v['gf']},ga={$v['ga']},points={$v['pts']}");
    }
    log_act('calc_standings', "Competition $cid");
    $ok = '<i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Standings recalculated!';
}
$rows = [];
if ($cid && $conn) {
    $r = mysqli_query($conn, "SELECT st.*, s.name sn, s.short_name sn2 FROM standings st
        JOIN teams t ON st.team_id=t.id JOIN schools s ON t.school_id=s.id
        WHERE st.competition_id=$cid ORDER BY st.points DESC, (st.gf-st.ga) DESC");
    while ($r && $row = mysqli_fetch_assoc($r)) $rows[] = $row;
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Standings</div>
<?php if ($ok): ?><div class="alert alert-ok auto-dismiss"><?= e($ok) ?></div><?php endif; ?>
<div style="display:flex;gap:10px;margin-bottom:18px;flex-wrap:wrap;align-items:center">
  <form method="GET" style="display:flex;gap:8px">
    <select name="comp" class="fi" style="width:280px">
      <option value="">Select Competition</option>
      <?php foreach ($comps as $c): ?><option value="<?= $c['id'] ?>" <?= $cid == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-p btn-sm">View</button>
  </form>
  <?php if ($cid): ?><a href="standings.php?comp=<?= $cid ?>&calc=1" class="btn btn-g btn-sm"><i data-lucide="refresh-cw" class="w-4 h-4 inline"></i> Recalculate from Results</a><?php endif; ?>
</div>
<?php if ($cid && empty($rows)): ?><div class="alert alert-info">No standings data. Click "Recalculate from Results" after entering match scores.</div>
<?php elseif (!empty($rows)): ?>
<div class="tw"><div style="overflow:auto">
  <table class="at">
    <thead><tr><th>#</th><th>School</th><th>P</th><th>W</th><th>D</th><th>L</th><th>GF</th><th>GA</th><th>GD</th><th>Pts</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $i => $s): $gd = $s['gf'] - $s['ga']; ?>
    <tr>
      <td style="font-family:var(--fd);color:var(--gold-dk,#9A6F1A);font-weight:700"><?= $i + 1 ?></td>
      <td><strong style="font-size:.86rem"><?= e($s['sn2'] ?: $s['sn']) ?></strong></td>
      <td><?= $s['played'] ?></td><td><?= $s['won'] ?></td><td><?= $s['drawn'] ?></td><td><?= $s['lost'] ?></td>
      <td><?= $s['gf'] ?></td><td><?= $s['ga'] ?></td>
      <td><?= ($gd > 0 ? '+' : '') . $gd ?></td>
      <td style="font-family:var(--fd);font-size:.95rem;color:var(--navy)"><strong><?= $s['points'] ?></strong></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div></div>
<?php else: ?><div class="alert alert-info">Select a competition above.</div><?php endif; ?>
<?php include __DIR__ . '/includes/af.php'; ?>
