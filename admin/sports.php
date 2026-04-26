<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Sports';
require_superadmin();
if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    $used = db_val("SELECT COUNT(*) c FROM leagues WHERE sport_id=$id");
    if ($used) { go(BASE_URL.'/admin/sports.php?err=inuse'); }
    mysqli_query($conn,"DELETE FROM sports WHERE id=$id");
    log_act('Delete Sport',"ID $id",'sports');
    go(BASE_URL.'/admin/sports.php?ok=deleted');
}
if (isset($_GET['toggle'])) {
    $id=(int)$_GET['toggle'];
    mysqli_query($conn,"UPDATE sports SET active=1-active WHERE id=$id");
    go(BASE_URL.'/admin/sports.php');
}
$sports = db_rows("SELECT s.*,COUNT(l.id) lc FROM sports s LEFT JOIN leagues l ON l.sport_id=s.id GROUP BY s.id ORDER BY s.sort_order");
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd">
  <div><h1>Sports <span>Management</span></h1><div class="page-hd-sub">Manage all sports on the platform</div></div>
  <div class="hd-acts"><a href="add_sport.php" class="btn btn-red">+ Add Sport</a></div>
</div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Done!</div><?php endif; ?>
<?php if(isset($_GET['err'])&&$_GET['err']==='inuse'): ?><div class="alert alert-warning">Cannot delete — this sport has leagues assigned to it.</div><?php endif; ?>
<div class="card">
  <div class="card-header"><h3>All Sports (<?=count($sports)?>)</h3></div>
  <table class="tbl">
    <thead><tr><th>Icon</th><th>Name</th><th>Category</th><th>Leagues</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($sports as $sp): ?>
    <tr>
      <td style="font-size:1.5rem;text-align:center"><?=e($sp['icon'])?></td>
      <td style="font-weight:600"><?=e($sp['name'])?></td>
      <td><span style="background:var(--surface2);padding:2px 8px;border-radius:4px;font-size:.72rem"><?=e($sp['category'])?></span></td>
      <td style="font-weight:600"><?=$sp['lc']?></td>
      <td class="mono" style="color:var(--muted)"><?=$sp['sort_order']?></td>
      <td><?=status_badge($sp['active']?'active':'inactive')?></td>
      <td><div class="action-btns">
        <a href="add_sport.php?edit=<?=$sp['id']?>" class="btn btn-outline btn-sm">Edit</a>
        <a href="sports.php?toggle=<?=$sp['id']?>" class="btn btn-ghost btn-sm"><?=$sp['active']?'Hide':'Show'?></a>
        <?php if(!$sp['lc']): ?><a href="sports.php?del=<?=$sp['id']?>" class="btn btn-danger btn-sm" data-confirm="Delete <?=e($sp['name'])?>?">Del</a><?php endif; ?>
      </div></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
