<?php
$admin_title = 'Edit Competition';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) go('competitions.php');
$c = null;
if ($conn) { $r = mysqli_query($conn, "SELECT * FROM competitions WHERE id=$id LIMIT 1"); $c = $r ? mysqli_fetch_assoc($r) : null; }
if (!$c) { echo '<div class="alert alert-err">Not found.</div>'; include __DIR__ . '/includes/af.php'; exit; }

$sports = [];
if ($conn) { $r = mysqli_query($conn, "SELECT id,name FROM sports WHERE active=1 ORDER BY name"); while ($r && $row = mysqli_fetch_assoc($r)) $sports[] = $row; }

$err = '';
if ($_POST) {
    csrf_check();
    $name = trim($_POST['name'] ?? '');
    if (!$name) { $err = 'Name is required.'; }
    else {
        $spid = (int)($_POST['sport_id'] ?? 0);
        $ed   = esc(trim($_POST['edition'] ?? ''));
        $lv   = esc($_POST['level'] ?? 'national');
        $sd   = esc($_POST['start_date'] ?? '');
        $edt  = esc($_POST['end_date'] ?? '');
        $ven  = esc(trim($_POST['venue'] ?? ''));
        $stat = esc($_POST['status'] ?? 'upcoming');
        $desc = esc(trim($_POST['description'] ?? ''));
        mysqli_query($conn, "UPDATE competitions SET name='" . esc($name) . "',edition='$ed',sport_id=" . ($spid ? $spid : 'NULL') . ",level='$lv',start_date=" . ($sd ? "'$sd'" : 'NULL') . ",end_date=" . ($edt ? "'$edt'" : 'NULL') . ",venue='$ven',status='$stat',description='$desc' WHERE id=$id");
        log_act('edit_competition', $name);
        go('competitions.php?ok=1');
    }
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="competitions.php">Competitions</a><span>/</span>Edit</div>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<div class="fc">
  <div class="fc-title">Edit: <?= e($c['name']) ?></div>
  <form method="POST">
    <?= csrf_field() ?>
    <div class="fr">
      <div class="fg"><label class="fl">Name *</label><input type="text" name="name" class="fi" required value="<?= e($c['name']) ?>"></div>
      <div class="fg"><label class="fl">Edition</label><input type="text" name="edition" class="fi" value="<?= e($c['edition'] ?? '') ?>"></div>
    </div>
    <div class="fr">
      <div class="fg"><label class="fl">Sport</label><select name="sport_id" class="fi"><option value="">All Sports</option><?php foreach ($sports as $sp): ?><option value="<?= $sp['id'] ?>" <?= $c['sport_id'] == $sp['id'] ? 'selected' : '' ?>><?= e($sp['name']) ?></option><?php endforeach; ?></select></div>
      <div class="fg"><label class="fl">Level</label><select name="level" class="fi"><?php foreach (['district','province','national'] as $lv): ?><option value="<?= $lv ?>" <?= $c['level'] === $lv ? 'selected' : '' ?>><?= ucfirst($lv) ?></option><?php endforeach; ?></select></div>
    </div>
    <div class="fr">
      <div class="fg"><label class="fl">Start Date</label><input type="date" name="start_date" class="fi" value="<?= e($c['start_date'] ?? '') ?>"></div>
      <div class="fg"><label class="fl">End Date</label><input type="date" name="end_date" class="fi" value="<?= e($c['end_date'] ?? '') ?>"></div>
    </div>
    <div class="fr">
      <div class="fg"><label class="fl">Status</label><select name="status" class="fi"><?php foreach (['upcoming','ongoing','completed','cancelled'] as $s): ?><option value="<?= $s ?>" <?= $c['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></div>
      <div class="fg"><label class="fl">Venue</label><input type="text" name="venue" class="fi" value="<?= e($c['venue'] ?? '') ?>"></div>
    </div>
    <div class="fg"><label class="fl">Description</label><textarea name="description" class="fi" rows="2"><?= e($c['description'] ?? '') ?></textarea></div>
    <div style="display:flex;gap:9px"><button type="submit" class="btn btn-g">Update</button><a href="competitions.php" class="btn btn-o">Cancel</a></div>
  </form>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
