<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Federations';
require_superadmin();

if (isset($_GET['del'])) { $id=(int)$_GET['del']; mysqli_query($conn,"DELETE FROM federations WHERE id=$id"); log_act('Delete Federation',"ID $id",'federations'); go(BASE_URL.'/admin/federations.php?ok=deleted'); }

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_fed'])) {
    csrf_check();
    $name  = trim($_POST['name'] ?? '');
    $abbr  = trim($_POST['abbreviation'] ?? '');
    $sport = (int)($_POST['sport_id'] ?? 0);
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $web   = trim($_POST['website'] ?? '');
    $desc  = trim($_POST['description'] ?? '');
    $eid   = (int)($_POST['edit_id'] ?? 0);
    $logo  = upload_file('logo', 'logos') ?: '';
    if ($name) {
        if ($eid) {
            $old = db_row("SELECT logo FROM federations WHERE id=$eid");
            $fl  = $logo ?: ($old['logo'] ?? '');
            mysqli_query($conn,"UPDATE federations SET name='".esc($name)."',abbreviation='".esc($abbr)."',sport_id=".($sport?:0).",email='".esc($email)."',phone='".esc($phone)."',website='".esc($web)."',description='".esc($desc)."',logo='".esc($fl)."' WHERE id=$eid");
            log_act('Edit Federation',$name,'federations');
        } else {
            mysqli_query($conn,"INSERT INTO federations (name,abbreviation,sport_id,email,phone,website,description,logo) VALUES('".esc($name)."','".esc($abbr)."',".($sport?:0).",'".esc($email)."','".esc($phone)."','".esc($web)."','".esc($desc)."','".esc($logo)."')");
            log_act('Add Federation',$name,'federations');
        }
        go(BASE_URL.'/admin/federations.php?ok=saved');
    }
}

$edit_fed = isset($_GET['edit']) ? db_row("SELECT * FROM federations WHERE id=".(int)$_GET['edit']) : null;
$feds     = db_rows("SELECT f.*,s.name sname,s.icon sicon,COUNT(l.id) lc FROM federations f LEFT JOIN sports s ON s.id=f.sport_id LEFT JOIN leagues l ON l.federation_id=f.id GROUP BY f.id ORDER BY f.name");
$sports   = db_rows("SELECT id,name,icon FROM sports WHERE active=1 ORDER BY sort_order");
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd"><div><h1>Sports <span>Federations</span></h1><div class="page-hd-sub">Governing bodies for each sport (FERWAFA, FERWABA, etc.)</div></div></div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Saved!</div><?php endif; ?>
<div style="display:grid;grid-template-columns:1fr 360px;gap:20px;align-items:start">
  <div class="card">
    <div class="card-header"><h3>All Federations (<?= count($feds) ?>)</h3></div>
    <?php if(empty($feds)): ?><div class="empty-state"><div class="empty-icon"><i data-lucide="landmark" class="w-4 h-4 inline"></i></div><p>No federations yet.</p></div>
    <?php else: ?>
    <table class="tbl">
      <thead><tr><th>Logo</th><th>Federation</th><th>Sport</th><th>Leagues</th><th>Contact</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach($feds as $fed): ?>
      <tr>
        <td><?php if($fed['logo']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($fed['logo']) ?>" style="width:36px;height:36px;object-fit:contain;border-radius:4px"><?php else: ?><div style="width:36px;height:36px;border-radius:4px;background:var(--surface2);display:flex;align-items:center;justify-content:center;font-size:1.2rem"><i data-lucide="landmark" class="w-4 h-4 inline"></i></div><?php endif; ?></td>
        <td><div style="font-weight:600"><?= e($fed['name']) ?></div><div style="font-size:.72rem;color:var(--red);font-weight:600"><?= e($fed['abbreviation']) ?></div></td>
        <td style="font-size:.82rem"><?= e($fed['sicon']??'') ?> <?= e($fed['sname']??'—') ?></td>
        <td style="font-weight:600;color:var(--red)"><?= $fed['lc'] ?></td>
        <td style="font-size:.74rem;color:var(--muted)"><?= e($fed['email']??'') ?><br><?= e($fed['phone']??'') ?></td>
        <td><div class="action-btns">
          <a href="federations.php?edit=<?= $fed['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
          <a href="federations.php?del=<?= $fed['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Delete <?= e($fed['name']) ?>?">Del</a>
        </div></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
  <div class="card card-body">
    <h3 style="font-family:var(--fh);font-size:1rem;font-weight:700;margin-bottom:16px"><?= $edit_fed ? 'Edit Federation' : 'Add Federation' ?></h3>
    <form method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <?php if($edit_fed): ?><input type="hidden" name="edit_id" value="<?= $edit_fed['id'] ?>"><?php endif; ?>
      <div class="fg"><label class="fl">Full Name *</label><input name="name" class="fi" required value="<?= e($edit_fed['name']??'') ?>" placeholder="e.g. Rwanda Football Association"></div>
      <div class="fg"><label class="fl">Abbreviation</label><input name="abbreviation" class="fi" value="<?= e($edit_fed['abbreviation']??'') ?>" placeholder="e.g. FERWAFA"></div>
      <div class="fg"><label class="fl">Sport</label>
        <select name="sport_id" class="fi">
          <option value="">— Select sport —</option>
          <?php foreach($sports as $sp): ?><option value="<?= $sp['id'] ?>" <?= ($edit_fed['sport_id']??0)==$sp['id']?'selected':'' ?>><?= e($sp['icon'].' '.$sp['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="fg"><label class="fl">Email</label><input name="email" type="email" class="fi" value="<?= e($edit_fed['email']??'') ?>"></div>
      <div class="fg"><label class="fl">Phone</label><input name="phone" class="fi" value="<?= e($edit_fed['phone']??'') ?>"></div>
      <div class="fg"><label class="fl">Website</label><input name="website" class="fi" value="<?= e($edit_fed['website']??'') ?>" placeholder="https://..."></div>
      <div class="fg"><label class="fl">Description</label><textarea name="description" class="fi" rows="2"><?= e($edit_fed['description']??'') ?></textarea></div>
      <div class="fg"><label class="fl">Logo</label><input name="logo" type="file" class="fi" accept="image/*">
        <?php if($edit_fed&&$edit_fed['logo']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($edit_fed['logo']) ?>" style="height:40px;margin-top:6px;border-radius:4px"><?php endif; ?></div>
      <div style="display:flex;gap:8px">
        <button type="submit" name="save_fed" class="btn btn-red"><?= $edit_fed ? 'Update' : 'Add Federation' ?></button>
        <?php if($edit_fed): ?><a href="federations.php" class="btn btn-ghost">Cancel</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
