<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Pages';
require_admin();
$pages = db_rows("SELECT * FROM pages ORDER BY id");
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd"><div><h1>Static <span>Pages</span></h1><div class="page-hd-sub">Edit the content of public static pages</div></div></div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Page saved!</div><?php endif; ?>
<div class="card">
  <div class="card-header"><h3>Editable Pages</h3></div>
  <table class="tbl"><thead><tr><th>Page</th><th>URL Slug</th><th>Meta Description</th><th>Last Updated</th><th>Actions</th></tr></thead><tbody>
  <?php foreach($pages as $pg): ?>
  <tr>
    <td style="font-weight:600"><?=e($pg['title'])?></td>
    <td class="mono" style="font-size:.75rem;color:var(--muted)">/<?=e($pg['slug'])?></td>
    <td style="font-size:.75rem;color:var(--muted);max-width:200px;overflow:hidden;text-overflow:ellipsis"><?=e($pg['meta_desc']??'—')?></td>
    <td style="font-size:.72rem;color:var(--muted)"><?=date('d M Y H:i',strtotime($pg['updated_at']))?></td>
    <td><a href="edit_page.php?id=<?=$pg['id']?>" class="btn btn-outline btn-sm"><i data-lucide="edit" class="w-4 h-4 inline"></i>️ Edit Content</a></td>
  </tr>
  <?php endforeach; ?>
  </tbody></table>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
