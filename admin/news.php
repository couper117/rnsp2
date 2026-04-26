<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'News';
require_admin();
if (isset($_GET['del'])) {
    $id=(int)$_GET['del'];
    $n=db_row("SELECT cover_image FROM news WHERE id=$id");
    if ($n && $n['cover_image']) @unlink(UPLOAD_PATH.'news/'.$n['cover_image']);
    mysqli_query($conn,"DELETE FROM news WHERE id=$id");
    log_act('Delete News',"ID $id",'news');
    go(BASE_URL.'/admin/news.php?ok=deleted');
}
if (isset($_GET['toggle'])) {
    $id=(int)$_GET['toggle'];
    mysqli_query($conn,"UPDATE news SET published=1-published WHERE id=$id");
    go(BASE_URL.'/admin/news.php');
}
$search=trim($_GET['q']??''); $page=max(1,(int)($_GET['page']??1)); $per=20;
$where="WHERE 1=1"; if($search) $where.=" AND n.title LIKE '%".esc($search)."%'";
$total=db_val("SELECT COUNT(*) c FROM news n $where");
$offset=($page-1)*$per;
$news=db_rows("SELECT n.*,sp.name sname FROM news n LEFT JOIN sports sp ON sp.id=n.sport_id $where ORDER BY n.created_at DESC LIMIT $per OFFSET $offset");
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd">
  <div><h1>News <span>&amp; Announcements</span></h1></div>
  <div class="hd-acts"><a href="add_news.php" class="btn btn-red">+ New Article</a></div>
</div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Done!</div><?php endif; ?>
<div class="search-bar">
  <form method="GET" style="display:flex;gap:8px">
    <input name="q" class="fi" style="max-width:260px" placeholder="Search articles..." value="<?=e($search)?>">
    <button type="submit" class="btn btn-outline btn-sm">Search</button>
    <?php if($search): ?><a href="news.php" class="btn btn-ghost btn-sm">Clear</a><?php endif; ?>
  </form>
  <span style="font-size:.75rem;color:var(--muted)"><?=$total?> article<?=$total!=1?'s':''?></span>
</div>
<div class="card">
  <div class="card-header"><h3>Articles</h3><a href="add_news.php" class="btn btn-red btn-sm">+ Add</a></div>
  <?php if(empty($news)): ?><div class="empty-state"><div class="empty-icon"><i data-lucide="newspaper" class="w-4 h-4 inline"></i></div><p>No articles yet. <a href="add_news.php" style="color:var(--red)">Add the first one <i data-lucide="arrow-right" class="w-4 h-4 inline"></i></a></p></div>
  <?php else: ?><div style="overflow-x:auto"><table class="tbl" id="news-tbl">
  <thead><tr><th>Image</th><th>Title</th><th>Category</th><th>Sport</th><th>Featured</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach($news as $n): ?>
  <tr>
    <td><?php if($n['cover_image']): ?><img class="thumb" src="<?=UPLOAD_URL?>news/<?=e($n['cover_image'])?>" alt=""><?php else: ?><div class="thumb" style="display:flex;align-items:center;justify-content:center;font-size:1.2rem"><i data-lucide="newspaper" class="w-4 h-4 inline"></i></div><?php endif; ?></td>
    <td style="max-width:220px"><div style="font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?=e($n['title'])?></div></td>
    <td><span style="background:var(--surface2);padding:2px 8px;border-radius:4px;font-size:.68rem;text-transform:uppercase;font-weight:600"><?=e($n['category'])?></span></td>
    <td style="font-size:.78rem;color:var(--muted)"><?=e($n['sname']??'—')?></td>
    <td><?=$n['featured']?'<span style="color:var(--gold);font-size:.8rem"><i data-lucide="star" class="w-4 h-4 inline text-red-400"></i> Yes</span>':'<span style="color:var(--muted);font-size:.8rem">—</span>'?></td>
    <td><?=status_badge($n['published']?'active':'inactive')?></td>
    <td style="font-size:.72rem;color:var(--muted)"><?=date('d M Y',strtotime($n['created_at']))?></td>
    <td><div class="action-btns">
      <a href="edit_news.php?id=<?=$n['id']?>" class="btn btn-outline btn-sm">Edit</a>
      <a href="news.php?toggle=<?=$n['id']?>" class="btn btn-ghost btn-sm"><?=$n['published']?'Hide':'Publish'?></a>
      <a href="news.php?del=<?=$n['id']?>" class="btn btn-danger btn-sm" data-confirm="Delete this article?">Del</a>
    </div></td>
  </tr>
  <?php endforeach; ?>
  </tbody></table></div>
  <?php echo paginate($total,$per,$page,'news.php'.($search?'?q='.urlencode($search):'')); ?>
  <?php endif; ?>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
