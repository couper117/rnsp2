<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Add Sport';
require_superadmin();
$edit_id = (int)($_GET['edit'] ?? 0);
$sport   = $edit_id ? db_row("SELECT * FROM sports WHERE id=$edit_id") : null;
if ($sport) $admin_title = 'Edit Sport';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name  = trim($_POST['name']  ?? '');
    $icon  = trim($_POST['icon']  ?? '<i data-lucide="medal" class="w-4 h-4 inline"></i>');
    $cat   = trim($_POST['category'] ?? 'other');
    $desc  = trim($_POST['description'] ?? '');
    $sort  = (int)($_POST['sort_order'] ?? 0);
    $active= (int)(!empty($_POST['active']));
    $id2   = (int)($_POST['sport_id'] ?? 0);
    if ($name) {
        if ($id2) {
            mysqli_query($conn,"UPDATE sports SET name='".esc($name)."',icon='".esc($icon)."',category='".esc($cat)."',description='".esc($desc)."',sort_order=$sort,active=$active WHERE id=$id2");
            log_act('Edit Sport',$name,'sports');
        } else {
            $slug = slugify($name);
            mysqli_query($conn,"INSERT INTO sports (name,slug,icon,category,description,sort_order,active) VALUES('".esc($name)."','".esc($slug)."','".esc($icon)."','".esc($cat)."','".esc($desc)."',$sort,$active)");
            log_act('Add Sport',$name,'sports');
        }
        go(BASE_URL.'/admin/sports.php?ok=saved');
    }
}
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd">
  <div><h1><?=$sport?'Edit':'Add'?> <span>Sport</span></h1></div>
  <div class="hd-acts"><a href="sports.php" class="btn btn-ghost btn-sm"><i data-lucide="arrow-left" class="w-4 h-4 inline"></i> Back</a></div>
</div>
<div class="card card-body" style="max-width:600px">
<form method="POST">
  <?=csrf_field()?>
  <?php if($sport): ?><input type="hidden" name="sport_id" value="<?=$sport['id']?>"><?php endif; ?>
  <div style="display:grid;grid-template-columns:1fr 80px;gap:14px">
    <div class="fg"><label class="fl">Sport Name *</label><input name="name" class="fi" required value="<?=e($sport['name']??'')?>" placeholder="e.g. Football"></div>
    <div class="fg"><label class="fl">Icon</label><input name="icon" class="fi" value="<?=e($sport['icon']??'<i data-lucide="medal" class="w-4 h-4 inline"></i>')?>" placeholder="<i data-lucide="shield" class="w-4 h-4 inline"></i>"></div>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
    <div class="fg"><label class="fl">Category</label>
      <select name="category" class="fi">
        <?php foreach(['field'=>'Field','court'=>'Court','track'=>'Track','water'=>'Water','combat'=>'Combat','racket'=>'Racket','other'=>'Other'] as $v=>$l): ?>
        <option value="<?=$v?>" <?=($sport['category']??'other')===$v?'selected':''?>><?=$l?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="fg"><label class="fl">Sort Order</label><input name="sort_order" type="number" class="fi" value="<?=$sport['sort_order']??0?>" min="0"></div>
  </div>
  <div class="fg"><label class="fl">Description</label><textarea name="description" class="fi" rows="3" placeholder="Brief description..."><?=e($sport['description']??'')?></textarea></div>
  <label class="fcheck mb-16"><input type="checkbox" name="active" value="1" <?=(!$sport||$sport['active'])?'checked':''?>> Active (visible on platform)</label>
  <button type="submit" class="btn btn-red"><?=$sport?'Update':'Add'?> Sport</button>
</form>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
