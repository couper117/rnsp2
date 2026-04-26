<?php
$admin_title = 'Sports';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    mysqli_query($conn, "UPDATE sports SET active=0 WHERE id=" . (int)$_GET['del']);
    log_act('delete_sport', $_GET['del']);
    go('sports_mgr.php?ok=1');
}
$ok = '';
if ($_POST && isset($_POST['add_name'])) {
    csrf_check();
    $name = trim($_POST['add_name'] ?? '');
    if ($name) {
        $type = esc($_POST['add_type'] ?? 'team');
        $desc = esc(trim($_POST['add_desc'] ?? ''));
        mysqli_query($conn, "INSERT INTO sports(name,type,description) VALUES('" . esc($name) . "','$type','$desc')");
        log_act('add_sport', $name);
        $ok = "<i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Sport '$name' added!";
    }
}
$sports = [];
if ($conn) {
    $r = mysqli_query($conn, "SELECT sp.*, COUNT(t.id) tc FROM sports sp LEFT JOIN teams t ON t.sport_id=sp.id AND t.active=1 WHERE sp.active=1 GROUP BY sp.id ORDER BY sp.sort_order, sp.name");
    while ($r && $row = mysqli_fetch_assoc($r)) $sports[] = $row;
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Sports Manager</div>
<?php if (isset($_GET['ok']) || $ok): ?><div class="alert alert-ok auto-dismiss"><?= e($ok ?: '<i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Done!') ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1.8fr 1fr;gap:20px;align-items:start">
  <div class="tw">
    <div class="tw-head"><span class="tw-title">Active Sports (<?= count($sports) ?>)</span></div>
    <table class="at">
      <thead><tr><th>Sport</th><th>Type</th><th>Teams</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($sports as $sp): ?>
      <tr>
        <td><strong style="font-size:.86rem"><?= e($sp['name']) ?></strong><?php if ($sp['description']): ?><br><span style="font-size:.73rem;color:var(--g500)"><?= e($sp['description']) ?></span><?php endif; ?></td>
        <td><span class="badge b-nv"><?= ucfirst($sp['type']) ?></span></td>
        <td><?= $sp['tc'] ?></td>
        <td class="act"><a href="sports_mgr.php?del=<?= $sp['id'] ?>" class="ab ad" data-confirm="Remove this sport?"></a></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="fc">
    <div class="fc-title">Add New Sport</div>
    <form method="POST">
    <?= csrf_field() ?>
    <?= csrf_field() ?>
      <div class="fg"><label class="fl">Sport Name *</label><input type="text" name="add_name" class="fi" required placeholder="e.g. Swimming"></div>
      <div class="fg"><label class="fl">Type</label>
        <select name="add_type" class="fi"><option value="team">Team Sport</option><option value="individual">Individual Sport</option></select>
      </div>
      <div class="fg"><label class="fl">Description</label><input type="text" name="add_desc" class="fi"></div>
      <button type="submit" class="btn btn-g">Add Sport</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
