<?php
$admin_title = 'Results';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

$results = [];
if ($conn) {
    $r = mysqli_query($conn, "SELECT r.*, f.match_date, hs.name hn, as2.name an, sp.name spn, r.home_score, r.away_score
        FROM results r
        JOIN fixtures f ON r.fixture_id=f.id
        JOIN teams ht ON f.home_team_id=ht.id JOIN schools hs ON ht.school_id=hs.id
        JOIN teams at2 ON f.away_team_id=at2.id JOIN schools as2 ON at2.school_id=as2.id
        JOIN sports sp ON ht.sport_id=sp.id
        ORDER BY f.match_date DESC");
    while ($r && $row = mysqli_fetch_assoc($r)) $results[] = $row;
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Results</div>
<div class="tw">
  <div class="tw-head">
    <span class="tw-title">Results (<?= count($results) ?>)</span>
    <a href="enter_result.php" class="btn btn-ok btn-sm">+ Enter Result</a>
  </div>
  <table class="at">
    <thead><tr><th>Home</th><th>Score</th><th>Away</th><th>Sport</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if (empty($results)): ?>
      <tr><td colspan="6" style="text-align:center;padding:22px;color:var(--g500)">No results yet.</td></tr>
    <?php else: foreach ($results as $r): ?>
      <tr>
        <td style="font-size:.86rem"><strong><?= e($r['hn']) ?></strong></td>
        <td style="font-family:var(--fd);font-size:1.1rem;color:var(--navy);text-align:center"><?= $r['home_score'] ?> – <?= $r['away_score'] ?></td>
        <td style="font-size:.86rem"><strong><?= e($r['an']) ?></strong></td>
        <td><span class="badge b-nv"><?= e($r['spn']) ?></span></td>
        <td style="font-size:.76rem;color:var(--g500)"><?= $r['match_date'] ? date('d M Y', strtotime($r['match_date'])) : '—' ?></td>
        <td class="act"><a href="enter_result.php?fixture=<?= $r['fixture_id'] ?>" class="ab ae" title="Edit"><i data-lucide="edit" class="w-4 h-4 inline"></i></a></td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
