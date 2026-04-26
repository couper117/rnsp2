<?php
$admin_title = 'Edit Fixture';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) go('fixtures.php');
$fx = null;
if ($conn) { $r = mysqli_query($conn, "SELECT * FROM fixtures WHERE id=$id LIMIT 1"); $fx = $r ? mysqli_fetch_assoc($r) : null; }
if (!$fx) { echo '<div class="alert alert-err">Fixture not found.</div>'; include __DIR__ . '/includes/af.php'; exit; }

$teams = [];
if ($conn) {
    $r = mysqli_query($conn, "SELECT t.id, t.gender, t.age_category, sp.name spn, s.name sn FROM teams t JOIN schools s ON t.school_id=s.id JOIN sports sp ON t.sport_id=sp.id WHERE t.active=1 ORDER BY s.name");
    while ($r && $row = mysqli_fetch_assoc($r)) $teams[] = $row;
}
$comps = [];
if ($conn) { $r = mysqli_query($conn, "SELECT * FROM competitions ORDER BY name"); while ($r && $row = mysqli_fetch_assoc($r)) $comps[] = $row; }

$err = '';
if ($_POST) {
    csrf_check();
    $hid = (int)($_POST['home_team_id'] ?? 0); $aid = (int)($_POST['away_team_id'] ?? 0);
    if (!$hid || !$aid || $hid === $aid) { $err = 'Select two different teams.'; }
    else {
        $cid = (int)($_POST['competition_id'] ?? 0);
        $md = esc($_POST['match_date'] ?? ''); $venue = esc(trim($_POST['venue'] ?? ''));
        $round = esc(trim($_POST['round'] ?? '')); $stage = esc($_POST['stage'] ?? 'group');
        $status = esc($_POST['status'] ?? 'scheduled'); $notes = esc(trim($_POST['notes'] ?? ''));
        mysqli_query($conn, "UPDATE fixtures SET competition_id=" . ($cid ? $cid : 'NULL') . ",home_team_id=$hid,away_team_id=$aid,match_date=" . ($md ? "'$md'" : 'NULL') . ",venue='$venue',round='$round',stage='$stage',status='$status',notes='$notes' WHERE id=$id");
        log_act('edit_fixture', $id);
        go('fixtures.php?ok=1');
    }
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="fixtures.php">Fixtures</a><span>/</span>Edit</div>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<div class="fc">
  <div class="fc-title">Edit Fixture</div>
  <form method="POST">
    <?= csrf_field() ?>
    <div class="fg"><label class="fl">Competition</label>
      <select name="competition_id" class="fi"><option value="">None</option>
        <?php foreach ($comps as $c): ?><option value="<?= $c['id'] ?>" <?= $fx['competition_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="fr">
      <div class="fg"><label class="fl">Home Team</label><select name="home_team_id" class="fi">
        <?php foreach ($teams as $t): ?><option value="<?= $t['id'] ?>" <?= $fx['home_team_id'] == $t['id'] ? 'selected' : '' ?>><?= e($t['sn'] . ' — ' . $t['spn']) ?></option><?php endforeach; ?>
      </select></div>
      <div class="fg"><label class="fl">Away Team</label><select name="away_team_id" class="fi">
        <?php foreach ($teams as $t): ?><option value="<?= $t['id'] ?>" <?= $fx['away_team_id'] == $t['id'] ? 'selected' : '' ?>><?= e($t['sn'] . ' — ' . $t['spn']) ?></option><?php endforeach; ?>
      </select></div>
    </div>
    <div class="fr">
      <div class="fg"><label class="fl">Match Date</label><input type="datetime-local" name="match_date" class="fi" value="<?= $fx['match_date'] ? date('Y-m-d\TH:i', strtotime($fx['match_date'])) : '' ?>"></div>
      <div class="fg"><label class="fl">Venue</label><input type="text" name="venue" class="fi" value="<?= e($fx['venue'] ?? '') ?>"></div>
    </div>
    <div class="fr">
      <div class="fg"><label class="fl">Round</label><input type="text" name="round" class="fi" value="<?= e($fx['round'] ?? '') ?>"></div>
      <div class="fg"><label class="fl">Stage</label><select name="stage" class="fi">
        <?php foreach (['group','round16','quarterfinal','semifinal','final','third_place'] as $s): ?>
        <option value="<?= $s ?>" <?= $fx['stage'] === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $s)) ?></option>
        <?php endforeach; ?>
      </select></div>
    </div>
    <div class="fr">
      <div class="fg"><label class="fl">Status</label><select name="status" class="fi">
        <?php foreach (['scheduled','ongoing','completed','postponed','cancelled'] as $s): ?>
        <option value="<?= $s ?>" <?= $fx['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select></div>
      <div class="fg"><label class="fl">Notes</label><input type="text" name="notes" class="fi" value="<?= e($fx['notes'] ?? '') ?>"></div>
    </div>
    <div style="display:flex;gap:9px"><button type="submit" class="btn btn-g">Update</button><a href="fixtures.php" class="btn btn-o">Cancel</a></div>
  </form>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
