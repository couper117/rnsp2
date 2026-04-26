<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Venues';
require_superadmin();

if (isset($_GET['del'])) { $id=(int)$_GET['del']; mysqli_query($conn,"DELETE FROM venues WHERE id=$id"); log_act('Delete Venue',"ID $id",'venues'); go(BASE_URL.'/admin/venues.php?ok=deleted'); }

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_venue'])) {
    csrf_check();
    $name     = trim($_POST['name'] ?? '');
    $city     = trim($_POST['city'] ?? '');
    $province = trim($_POST['province'] ?? '');
    $capacity = (int)($_POST['capacity'] ?? 0);
    $surface  = trim($_POST['surface'] ?? '');
    $eid      = (int)($_POST['edit_id'] ?? 0);
    if ($name) {
        if ($eid) {
            mysqli_query($conn,"UPDATE venues SET name='".esc($name)."',city='".esc($city)."',province='".esc($province)."',capacity=$capacity,surface='".esc($surface)."' WHERE id=$eid");
            log_act('Edit Venue',$name,'venues');
        } else {
            mysqli_query($conn,"INSERT INTO venues (name,city,province,capacity,surface) VALUES('".esc($name)."','".esc($city)."','".esc($province)."',$capacity,'".esc($surface)."')");
            log_act('Add Venue',$name,'venues');
        }
        go(BASE_URL.'/admin/venues.php?ok=saved');
    }
}

$edit_venue = isset($_GET['edit']) ? db_row("SELECT * FROM venues WHERE id=".(int)$_GET['edit']) : null;
$venues = db_rows("SELECT * FROM venues ORDER BY name");
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd"><div><h1>Venues <span>&amp; Stadiums</span></h1><div class="page-hd-sub">Stadium and venue directory</div></div></div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Saved!</div><?php endif; ?>
<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">
  <div class="card">
    <div class="card-header"><h3>All Venues (<?= count($venues) ?>)</h3></div>
    <?php if(empty($venues)): ?><div class="empty-state"><div class="empty-icon"><i data-lucide="map" class="w-4 h-4 inline"></i></div><p>No venues yet.</p></div>
    <?php else: ?>
    <table class="tbl">
      <thead><tr><th>Venue Name</th><th>City</th><th>Province</th><th>Capacity</th><th>Surface</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach($venues as $v): ?>
      <tr>
        <td style="font-weight:600"><?= e($v['name']) ?></td>
        <td style="color:var(--muted)"><?= e($v['city']??'') ?></td>
        <td style="color:var(--muted)"><?= e($v['province']??'') ?></td>
        <td style="color:var(--muted)"><?= $v['capacity'] ? number_format($v['capacity']) : '—' ?></td>
        <td style="color:var(--muted)"><?= e($v['surface']??'') ?></td>
        <td><div class="action-btns">
          <a href="venues.php?edit=<?= $v['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
          <a href="venues.php?del=<?= $v['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Delete <?= e($v['name']) ?>?">Del</a>
        </div></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
  <div class="card card-body">
    <h3 style="font-family:var(--fh);font-size:1rem;font-weight:700;margin-bottom:16px"><?= $edit_venue ? 'Edit Venue' : 'Add Venue' ?></h3>
    <form method="POST">
      <?= csrf_field() ?>
      <?php if($edit_venue): ?><input type="hidden" name="edit_id" value="<?= $edit_venue['id'] ?>"><?php endif; ?>
      <div class="fg"><label class="fl">Venue Name *</label><input name="name" class="fi" required value="<?= e($edit_venue['name']??'') ?>" placeholder="e.g. Amahoro National Stadium"></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div class="fg"><label class="fl">City</label><input name="city" class="fi" value="<?= e($edit_venue['city']??'') ?>" placeholder="Kigali"></div>
        <div class="fg"><label class="fl">Province</label><input name="province" class="fi" value="<?= e($edit_venue['province']??'') ?>" placeholder="Kigali"></div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div class="fg"><label class="fl">Capacity</label><input name="capacity" type="number" class="fi" value="<?= $edit_venue['capacity']??'' ?>" placeholder="45000"></div>
        <div class="fg"><label class="fl">Surface</label><input name="surface" class="fi" value="<?= e($edit_venue['surface']??'') ?>" placeholder="Grass / Indoor"></div>
      </div>
      <div style="display:flex;gap:8px">
        <button type="submit" name="save_venue" class="btn btn-red"><?= $edit_venue ? 'Update' : 'Add Venue' ?></button>
        <?php if($edit_venue): ?><a href="venues.php" class="btn btn-ghost">Cancel</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
