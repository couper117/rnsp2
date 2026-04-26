<?php
$admin_title = 'Site Settings';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

$ok = '';
if ($_POST && isset($_POST['keys'])) {
    csrf_check();
    foreach ($_POST['keys'] as $key) {
        $val = esc(trim($_POST['vals'][$key] ?? ''));
        $k   = esc($key);
        mysqli_query($conn, "UPDATE settings SET sval='$val' WHERE skey='$k'");
    }
    log_act('update_settings', 'Site settings saved');
    $ok = '<i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Settings saved successfully!';
}

$settings = [];
if ($conn) {
    $r = mysqli_query($conn, "SELECT * FROM settings ORDER BY sgroup, id");
    while ($r && $row = mysqli_fetch_assoc($r)) $settings[$row['sgroup']][] = $row;
}
$groups = ['general' => '<i data-lucide="globe" class="w-4 h-4 inline"></i> General', 'homepage' => ' Homepage', 'competition' => '<i data-lucide="trophy" class="w-4 h-4 inline"></i> Competition', 'contact' => '<i data-lucide="phone" class="w-4 h-4 inline"></i> Contact', 'social' => ' Social Media'];
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Site Settings</div>
<?php if ($ok): ?><div class="alert alert-ok auto-dismiss"><?= e($ok) ?></div><?php endif; ?>

<form method="POST">
    <?= csrf_field() ?>
    <?= csrf_field() ?>
  <input type="hidden" name="keys[]" value="placeholder">
  <?php foreach ($groups as $gkey => $glabel): if (empty($settings[$gkey])) continue; ?>
  <div class="fc" style="margin-bottom:18px">
    <div class="fc-title"><?= $glabel ?></div>
    <?php foreach ($settings[$gkey] as $s): ?>
    <input type="hidden" name="keys[]" value="<?= e($s['skey']) ?>">
    <div class="sg">
      <div class="sr">
        <div><div class="sr-lbl"><?= e($s['slabel'] ?? $s['skey']) ?></div><div class="sr-key"><?= e($s['skey']) ?></div></div>
        <div>
          <?php if ($s['stype'] === 'textarea'): ?>
            <textarea name="vals[<?= e($s['skey']) ?>]" class="fi" rows="3"><?= e($s['sval'] ?? '') ?></textarea>
          <?php elseif ($s['stype'] === 'boolean'): ?>
            <select name="vals[<?= e($s['skey']) ?>]" class="fi">
              <option value="1" <?= ($s['sval'] ?? '') == '1' ? 'selected' : '' ?>>Yes / Open</option>
              <option value="0" <?= ($s['sval'] ?? '') == '0' ? 'selected' : '' ?>>No / Closed</option>
            </select>
          <?php else: ?>
            <input type="text" name="vals[<?= e($s['skey']) ?>]" class="fi" value="<?= e($s['sval'] ?? '') ?>">
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endforeach; ?>
  <button type="submit" class="btn btn-g btn-lg"> Save All Settings</button>
</form>
<?php include __DIR__ . '/includes/af.php'; ?>
