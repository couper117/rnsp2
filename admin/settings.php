<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Site Settings';
require_superadmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    csrf_check();
    foreach ($_POST as $k => $v) {
        if ($k === 'save_settings' || $k === '_csrf') continue;
        mysqli_query($conn,"UPDATE settings SET sval='".esc($v)."' WHERE skey='".esc($k)."'");
    }
    log_act('Update Settings','','settings');
    go(BASE_URL.'/admin/settings.php?ok=saved');
}
$groups = [];
$r = mysqli_query($conn,"SELECT * FROM settings ORDER BY grp,id");
if ($r) while ($row = mysqli_fetch_assoc($r)) $groups[$row['grp']][] = $row;
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd">
  <div><h1>Site <span>Settings</span></h1><div class="page-hd-sub">All settings update live — no restart needed</div></div>
</div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Settings saved!</div><?php endif; ?>
<form method="POST">
  <?=csrf_field()?>
  <div class="tabs-wrap" id="settingsTabs">
    <?php $first=true; foreach($groups as $grp=>$rows): ?>
    <button type="button" class="tab-item <?=$first?'active':''?>" data-tab="grp_<?=$grp?>"><?=ucfirst($grp)?></button>
    <?php $first=false; endforeach; ?>
  </div>
  <?php $first=true; foreach($groups as $grp=>$rows): ?>
  <div class="tab-pane <?=$first?'active':''?>" data-pane="grp_<?=$grp?>">
    <div class="card card-body">
      <?php foreach($rows as $s): ?>
      <div class="fg">
        <label class="fl"><?=e($s['label']??$s['skey'])?> <small class="mono" style="text-transform:none"><?=e($s['skey'])?></small></label>
        <?php $long = (str_contains($s['skey'],'_body')||str_contains($s['skey'],'_intro')||str_contains($s['skey'],'_about')||str_contains($s['skey'],'_history')||str_contains($s['skey'],'_subtitle')); ?>
        <?php if($long): ?>
        <textarea name="<?=e($s['skey'])?>" class="fi" rows="3"><?=e($s['sval']??'')?></textarea>
        <?php else: ?>
        <input name="<?=e($s['skey'])?>" class="fi" value="<?=e($s['sval']??'')?>">
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php $first=false; endforeach; ?>
  <div class="save-bar">
    <span style="font-size:.75rem;color:var(--muted)">Changes take effect immediately on the public site</span>
    <button type="submit" name="save_settings" class="btn btn-red btn-lg">Save All Settings</button>
  </div>
</form>
<?php include __DIR__.'/includes/af.php'; ?>
