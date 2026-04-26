<?php
$admin_title = 'Add Fixture';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

$teams = [];
if ($conn) {
    $r = mysqli_query($conn, "SELECT t.id, t.gender, t.age_category, sp.name spn, s.name sn
        FROM teams t JOIN schools s ON t.school_id=s.id JOIN sports sp ON t.sport_id=sp.id
        WHERE t.active=1 ORDER BY s.name, sp.name");
    while ($r && $row = mysqli_fetch_assoc($r)) $teams[] = $row;
}
$comps = [];
if ($conn) {
    $r = mysqli_query($conn, "SELECT * FROM competitions ORDER BY name");
    while ($r && $row = mysqli_fetch_assoc($r)) $comps[] = $row;
}
$err = '';
if ($_POST) {
    csrf_check();
    $hid = (int)($_POST['home_team_id'] ?? 0);
    $aid = (int)($_POST['away_team_id'] ?? 0);
    if (!$hid || !$aid || $hid === $aid) {
        $err = 'Select two different teams.';
    } else {
        $cid   = (int)($_POST['competition_id'] ?? 0);
        $md    = esc($_POST['match_date'] ?? '');
        $venue = esc(trim($_POST['venue'] ?? ''));
        $round = esc(trim($_POST['round'] ?? ''));
        $stage = esc($_POST['stage'] ?? 'group');
        $notes = esc(trim($_POST['notes'] ?? ''));
        mysqli_query($conn, "INSERT INTO fixtures(competition_id,home_team_id,away_team_id,match_date,venue,round,stage,notes)
            VALUES(" . ($cid ? $cid : 'NULL') . ",$hid,$aid," . ($md ? "'$md'" : 'NULL') . ",'$venue','$round','$stage','$notes')");
        log_act('add_fixture', "$hid vs $aid");
        go('fixtures.php?ok=1');
    }
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="fixtures.php">Fixtures</a><span>/</span>Add</div>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<div class="fc">
  <div class="fc-title">Add New Fixture</div>
  <form method="POST">
    <?= csrf_field() ?>
    <div class="fg"><label class="fl">Competition (optional)</label>
      <select name="competition_id" class="fi">
        <option value="">— None / Standalone —</option>
        <?php foreach ($comps as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="fr">
      <div class="fg"><label class="fl">Home Team *</label>
        <select name="home_team_id" class="fi" required>
          <option value="">Select home team</option>
          <?php foreach ($teams as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['sn'] . ' — ' . $t['spn'] . ' ' . $t['age_category'] . ' ' . ucfirst($t['gender'])) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="fg"><label class="fl">Away Team *</label>
        <select name="away_team_id" class="fi" required>
          <option value="">Select away team</option>
          <?php foreach ($teams as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['sn'] . ' — ' . $t['spn'] . ' ' . $t['age_category'] . ' ' . ucfirst($t['gender'])) ?></option><?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="fr">
      <div class="fg"><label class="fl">Match Date &amp; Time</label><input type="datetime-local" name="match_date" class="fi"></div>
      <div class="fg"><label class="fl">Venue</label><input type="text" name="venue" class="fi" placeholder="Stadium / Pitch name"></div>
    </div>
    <div class="fr">
      <div class="fg"><label class="fl">Round / Group</label><input type="text" name="round" class="fi" placeholder="Group A, Round 1…"></div>
      <div class="fg"><label class="fl">Stage</label>
        <select name="stage" class="fi">
          <option value="group">Group Stage</option><option value="round16">Round of 16</option>
          <option value="quarterfinal">Quarter-Final</option><option value="semifinal">Semi-Final</option>
          <option value="final">Final</option><option value="third_place">3rd Place Play-off</option>
        </select>
      </div>
    </div>
    <div class="fg"><label class="fl">Notes</label><input type="text" name="notes" class="fi"></div>
    <div style="display:flex;gap:9px">
      <button type="submit" class="btn btn-g">Save Fixture</button>
      <a href="fixtures.php" class="btn btn-o">Cancel</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
