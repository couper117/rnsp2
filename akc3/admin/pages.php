<?php
$admin_title = 'Pages';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';
$pages = [];
if ($conn) { $r = mysqli_query($conn, "SELECT * FROM pages ORDER BY slug"); while ($r && $row = mysqli_fetch_assoc($r)) $pages[] = $row; }
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Pages</div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-ok auto-dismiss"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Saved!</div><?php endif; ?>
<div class="tw">
  <div class="tw-head"><span class="tw-title">Static Pages</span></div>
  <table class="at">
    <thead><tr><th>Page</th><th>Slug</th><th>Status</th><th>Last Updated</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($pages as $p): ?>
    <tr>
      <td><strong><?= e($p['title']) ?></strong></td>
      <td><code style="font-size:.76rem;background:var(--g100);padding:2px 7px;border-radius:4px"><?= e($p['slug']) ?></code></td>
      <td><span class="badge <?= $p['published'] ? 'b-ok' : 'b-no' ?>"><?= $p['published'] ? 'Live' : 'Hidden' ?></span></td>
      <td style="font-size:.76rem;color:var(--g500)"><?= date('d M Y H:i', strtotime($p['updated_at'])) ?></td>
      <td class="act">
        <a href="edit_page.php?id=<?= $p['id'] ?>" class="ab ae" title="Edit"><i data-lucide="edit" class="w-4 h-4 inline"></i></a>
        <a href="../<?= e($p['slug']) ?>.php" target="_blank" class="ab av2" title="View Live"><i data-lucide="globe" class="w-4 h-4 inline"></i></a>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
