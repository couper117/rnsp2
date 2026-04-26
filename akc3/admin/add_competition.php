<?php
$admin_title = 'Add Competition';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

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
        $g    = esc(trim($_POST['gender'] ?? 'mixed'));
        $ac   = esc(trim($_POST['age_category'] ?? 'Open'));
        $lv   = esc($_POST['level'] ?? 'national');
        $sd   = esc($_POST['start_date'] ?? '');
        $edt  = esc($_POST['end_date'] ?? '');
        $ven  = esc(trim($_POST['venue'] ?? ''));
        $stat = esc($_POST['status'] ?? 'upcoming');
        $desc = esc(trim($_POST['description'] ?? ''));
        mysqli_query($conn, "INSERT INTO competitions(name,edition,sport_id,gender,age_category,level,start_date,end_date,venue,status,description)
            VALUES('" . esc($name) . "','$ed'," . ($spid ? $spid : 'NULL') . ",'$g','$ac','$lv'," . ($sd ? "'$sd'" : 'NULL') . "," . ($edt ? "'$edt'" : 'NULL') . ",'$ven','$stat','$desc')");
        log_act('add_competition', $name);
        go('competitions.php?ok=1');
    }
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="competitions.php">Competitions</a><span>/</span>Add</div>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<div class="fc">
  <div class="fc-title">Add Competition</div>
  <form method="POST">
    <?= csrf_field() ?>
    <div class="fr"><div class="fg"><label class="fl">Name *</label><input type="text" name="name" class="fi" required></div><div class="fg"><label class="fl">Edition</label><input type="text" name="edition" class="fi" value="2025/2026"></div></div>
    <div class="fr">
      <div class="fg"><label class="fl">Sport</label><select name="sport_id" class="fi"><option value="">All Sports</option><?php foreach ($sports as $sp): ?><option value="<?= $sp['id'] ?>"><?= e($sp['name']) ?></option><?php endforeach; ?></select></div>
      <div class="fg"><label class="fl">Level</label><select name="level" class="fi"><option value="district">District</option><option value="province">Province</option><option value="national" selected>National</option></select></div>
    </div>
    <div class="fr">
      <div class="fg"><label class="fl">Age Category</label><input type="text" name="age_category" class="fi" placeholder="U17 / Open / Mixed…"></div>
      <div class="fg"><label class="fl">Status</label><select name="status" class="fi"><option value="upcoming" selected>Upcoming</option><option value="ongoing">Ongoing</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select></div>
    </div>
    <div class="fr"><div class="fg"><label class="fl">Start Date</label><input type="date" name="start_date" class="fi"></div><div class="fg"><label class="fl">End Date</label><input type="date" name="end_date" class="fi"></div></div>
    <div class="fg"><label class="fl">Venue</label><input type="text" name="venue" class="fi"></div>
    <div class="fg"><label class="fl">Description</label><textarea name="description" class="fi" rows="2"></textarea></div>
    <div style="display:flex;gap:9px"><button type="submit" class="btn btn-g">Save</button><a href="competitions.php" class="btn btn-o">Cancel</a></div>
  </form>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
