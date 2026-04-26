<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Leagues';
require_admin();
if (isset($_GET['del']) && is_superadmin()) {
    $id=(int)$_GET['del'];
    $used=db_val("SELECT COUNT(*) c FROM fixtures WHERE league_id=$id");
    if($used) go(BASE_URL.'/admin/leagues.php?err=inuse');
    mysqli_query($conn,"DELETE FROM leagues WHERE id=$id");
    log_act('Delete League',"ID $id",'leagues');
    go(BASE_URL.'/admin/leagues.php?ok=deleted');
}
if (isset($_GET['toggle'])) {
    $id=(int)$_GET['toggle'];
    mysqli_query($conn,"UPDATE leagues SET active=1-active WHERE id=$id");
    go(BASE_URL.'/admin/leagues.php');
}
$my_leagues = get_my_leagues();
$sports     = db_rows("SELECT id,name,icon FROM sports WHERE active=1 ORDER BY sort_order");
$sf  = trim($_GET['sport'] ?? '');
$gf  = trim($_GET['gender'] ?? '');
$filtered = $my_leagues;
if ($sf) $filtered = array_filter($filtered, function($l) use($sf){ return $l['sport_id'] == $sf; });
if ($gf) $filtered = array_filter($filtered, function($l) use($gf){ return $l['gender'] === $gf; });
$filtered = array_values($filtered);
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd">
  <div><h1>Leagues <span>&amp; Competitions</span></h1><div class="page-hd-sub"><?=is_superadmin()?'All leagues':'Your assigned leagues'?></div></div>
  <div class="hd-acts">
    <?php if(is_superadmin()): ?><a href="add_league.php" class="btn btn-red">+ Create League</a><?php endif; ?>
  </div>
</div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> <?=ucfirst(str_replace(['created','updated','deleted'],['League created','League updated','League deleted'],$_GET['ok']))?></div><?php endif; ?>
<?php if(isset($_GET['err'])&&$_GET['err']==='inuse'): ?><div class="alert alert-warning">Cannot delete — this league has fixtures.</div><?php endif; ?>

<!-- Filters -->
<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;align-items:center">
  <select class="fi" style="width:180px" onchange="location='leagues.php?sport='+this.value+'<?=$gf?'&gender='.$gf:''?>'">
    <option value="">All Sports</option>
    <?php foreach($sports as $sp): ?><option value="<?=$sp['id']?>" <?=$sf==$sp['id']?'selected':''?>><?=e($sp['icon'].' '.$sp['name'])?></option><?php endforeach; ?>
  </select>
  <select class="fi" style="width:160px" onchange="location='leagues.php?gender='+this.value+'<?=$sf?'&sport='.$sf:''?>'">
    <option value="">All Genders</option>
    <?php foreach(['male'=>'Male','female'=>'Female','mixed'=>'Mixed','disabled'=>'Para/Disabled'] as $v=>$l): ?>
    <option value="<?=$v?>" <?=$gf===$v?'selected':''?>><?=$l?></option>
    <?php endforeach; ?>
  </select>
  <span style="font-size:.75rem;color:var(--muted)"><?=count($filtered)?> league<?=count($filtered)!=1?'s':''?></span>
  <?php if($sf||$gf): ?><a href="leagues.php" class="btn btn-ghost btn-sm">Clear</a><?php endif; ?>
</div>

<div class="card">
  <div class="card-header"><h3>Leagues</h3></div>
  <?php if(empty($filtered)): ?>
  <div class="empty-state"><div class="empty-icon"><i data-lucide="trophy" class="w-4 h-4 inline"></i></div><p>No leagues found. <?php if(is_superadmin()): ?><a href="add_league.php" style="color:var(--red)">Create the first league <i data-lucide="arrow-right" class="w-4 h-4 inline"></i></a><?php endif; ?></p></div>
  <?php else: ?>
  <div style="overflow-x:auto"><table class="tbl">
    <thead><tr><th>League</th><th>Sport</th><th>Season</th><th>Gender</th><th>Level</th><th>Teams</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($filtered as $l):
      $team_cnt = db_val("SELECT COUNT(*) c FROM league_teams WHERE league_id=".(int)$l['id']);
    ?>
    <tr>
      <td>
        <div style="display:flex;align-items:center;gap:8px">
          <?php if($l['logo']): ?><img src="<?=UPLOAD_URL?>logos/<?=e($l['logo'])?>" style="width:28px;height:28px;border-radius:50%;object-fit:cover"><?php endif; ?>
          <div><div style="font-weight:600"><?=e($l['name'])?></div><div style="font-size:.7rem;color:var(--muted)"><?=e($l['sport_icon'].' '.$l['sport_name'])?></div></div>
        </div>
      </td>
      <td style="font-size:.78rem;color:var(--muted)"><?=e($l['sport_icon'])?> <?=e($l['sport_name'])?></td>
      <td style="font-size:.78rem"><?=e($l['season'])?></td>
      <td><span style="font-size:.72rem;font-weight:600;background:var(--surface2);padding:2px 8px;border-radius:4px"><?=ucfirst($l['gender'])?></span></td>
      <td style="font-size:.72rem;color:var(--muted)"><?=ucfirst($l['level'])?></td>
      <td style="font-weight:600"><?=$team_cnt?>/<?=$l['max_teams']?></td>
      <td><?=status_badge($l['status'])?></td>
      <td><div class="action-btns">
        <a href="<?=BASE_URL?>/admin/fixtures.php?league=<?=$l['id']?>" class="btn btn-outline btn-sm"><i data-lucide="calendar" class="w-4 h-4 inline"></i> Fixtures</a>
        <a href="<?=BASE_URL?>/admin/standings.php?league=<?=$l['id']?>" class="btn btn-outline btn-sm"></a>
        <?php if(is_superadmin()): ?>
        <a href="edit_league.php?id=<?=$l['id']?>" class="btn btn-ghost btn-sm">Edit</a>
        <a href="leagues.php?toggle=<?=$l['id']?>" class="btn btn-ghost btn-sm"><?=$l['active']?'Hide':'Show'?></a>
        <a href="leagues.php?del=<?=$l['id']?>" class="btn btn-danger btn-sm" data-confirm="Delete league?">Del</a>
        <?php endif; ?>
      </div></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
