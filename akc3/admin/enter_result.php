<?php
$admin_title = 'Enter Result';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

$prefill = (int)($_GET['fixture'] ?? 0);
$ok = ''; $err = '';

if ($_POST) {
    csrf_check();
    $fid = (int)($_POST['fixture_id'] ?? 0);
    $hs  = (int)($_POST['home_score'] ?? 0);
    $as2 = (int)($_POST['away_score'] ?? 0);
    if (!$fid) {
        $err = 'Select a fixture.';
    } else {
        $fr   = mysqli_query($conn, "SELECT home_team_id, away_team_id FROM fixtures WHERE id=$fid LIMIT 1");
        $frow = $fr ? mysqli_fetch_assoc($fr) : null;
        if ($frow) {
            $wtid = 'NULL'; $draw = 0;
            if ($hs > $as2)     $wtid = (int)$frow['home_team_id'];
            elseif ($as2 > $hs) $wtid = (int)$frow['away_team_id'];
            else                $draw = 1;
            $notes = esc(trim($_POST['notes'] ?? ''));
            $uid   = (int)($_SESSION['uid'] ?? 0);
            mysqli_query($conn, "INSERT INTO results(fixture_id,home_score,away_score,winner_team_id,is_draw,notes,entered_by)
                VALUES($fid,$hs,$as2," . ($wtid === 'NULL' ? 'NULL' : $wtid) . ",$draw,'$notes',$uid)
                ON DUPLICATE KEY UPDATE home_score=$hs,away_score=$as2,winner_team_id=" . ($wtid === 'NULL' ? 'NULL' : $wtid) . ",is_draw=$draw,notes='$notes'");
            mysqli_query($conn, "UPDATE fixtures SET status='completed' WHERE id=$fid");
            log_act('enter_result', "Fixture $fid: $hs-$as2");
            $ok = "<i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Result saved! ($hs – $as2)";
            $prefill = 0;
        } else { $err = 'Fixture not found.'; }
    }
}

$pending = [];
if ($conn) {
    $r = mysqli_query($conn, "SELECT f.id, hs.name hn, as2.name an, sp.name spn, f.match_date
        FROM fixtures f
        JOIN teams ht ON f.home_team_id=ht.id JOIN schools hs ON ht.school_id=hs.id
        JOIN teams at2 ON f.away_team_id=at2.id JOIN schools as2 ON at2.school_id=as2.id
        JOIN sports sp ON ht.sport_id=sp.id
        LEFT JOIN results r ON f.id=r.fixture_id
        WHERE r.id IS NULL AND f.status != 'cancelled'
        ORDER BY f.match_date IS NULL, f.match_date");
    while ($r && $row = mysqli_fetch_assoc($r)) $pending[] = $row;
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="results.php">Results</a><span>/</span>Enter Result</div>
<?php if ($ok): ?><div class="alert alert-ok auto-dismiss"><?= e($ok) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 1.4fr;gap:22px;align-items:start">
  <div class="fc">
    <div class="fc-title">Enter / Update Score</div>
    <form method="POST">
    <?= csrf_field() ?>
      <div class="fg">
        <label class="fl">Select Fixture *</label>
        <select name="fixture_id" class="fi" required>
          <option value="">— Pick a pending fixture —</option>
          <?php foreach ($pending as $p): ?>
          <option value="<?= $p['id'] ?>" <?= $prefill == $p['id'] ? 'selected' : '' ?>>
            <?= e($p['hn'] . ' vs ' . $p['an'] . ' (' . $p['spn'] . ')') ?>
            <?= $p['match_date'] ? ' — ' . date('d M Y', strtotime($p['match_date'])) : '' ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="fr">
        <div class="fg"><label class="fl">Home Score</label><input type="number" name="home_score" class="fi" min="0" value="0" required></div>
        <div class="fg"><label class="fl">Away Score</label><input type="number" name="away_score" class="fi" min="0" value="0" required></div>
      </div>
      <div class="fg"><label class="fl">Match Notes</label><input type="text" name="notes" class="fi" placeholder="Extra time, penalties…"></div>
      <button type="submit" class="btn btn-g btn-lg" style="width:100%;justify-content:center">Save Result</button>
    </form>
  </div>

  <div class="tw">
    <div class="tw-head"><span class="tw-title">Pending Fixtures (<?= count($pending) ?>)</span></div>
    <table class="at">
      <thead><tr><th>Home</th><th>Away</th><th>Sport</th><th>Date</th><th>Action</th></tr></thead>
      <tbody>
      <?php if (empty($pending)): ?>
        <tr><td colspan="5" style="text-align:center;padding:18px;color:var(--g500)">All fixtures have results!</td></tr>
      <?php else: foreach ($pending as $p): ?>
        <tr>
          <td style="font-size:.83rem"><?= e($p['hn']) ?></td>
          <td style="font-size:.83rem"><?= e($p['an']) ?></td>
          <td><span class="badge b-nv"><?= e($p['spn']) ?></span></td>
          <td style="font-size:.74rem;color:var(--g500)"><?= $p['match_date'] ? date('d M Y', strtotime($p['match_date'])) : 'TBD' ?></td>
          <td><a href="enter_result.php?fixture=<?= $p['id'] ?>" class="btn btn-g btn-sm">Score</a></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
