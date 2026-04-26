<?php
$admin_title = 'Edit Page';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) go('pages.php');
$pg = null;
if ($conn) { $r = mysqli_query($conn, "SELECT * FROM pages WHERE id=$id LIMIT 1"); $pg = $r ? mysqli_fetch_assoc($r) : null; }
if (!$pg) { echo '<div class="alert alert-err">Page not found.</div>'; include __DIR__ . '/includes/af.php'; exit; }

$err = '';
if ($_POST) {
    csrf_check();
    $title   = trim($_POST['title']   ?? '');
    $content = trim($_POST['content'] ?? '');
    if (!$title) { $err = 'Title required.'; }
    else {
        $pub = isset($_POST['published']) ? 1 : 0;
        mysqli_query($conn, "UPDATE pages SET title='" . esc($title) . "',content='" . esc($content) . "',published=$pub WHERE id=$id");
        log_act('edit_page', $pg['slug']);
        go('pages.php?ok=1');
    }
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="pages.php">Pages</a><span>/</span>Edit</div>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<div class="fc">
  <div class="fc-title">Edit Page: <?= e($pg['title']) ?></div>
  <form method="POST">
    <?= csrf_field() ?>
    <div class="fg"><label class="fl">Page Title *</label><input type="text" name="title" class="fi" required value="<?= e($pg['title']) ?>"></div>
    <div class="fg">
      <label class="fl">Content (HTML rich text)</label>
      <div class="rte-bar">
        <button class="rte-btn" data-cmd="bold"><strong>B</strong></button>
        <button class="rte-btn" data-cmd="italic"><em>I</em></button>
        <button class="rte-btn" data-cmd="underline"><u>U</u></button>
        <button class="rte-btn" data-cmd="formatBlock" data-val="h2">H2</button>
        <button class="rte-btn" data-cmd="formatBlock" data-val="h3">H3</button>
        <button class="rte-btn" data-cmd="formatBlock" data-val="p">P</button>
        <button class="rte-btn" data-cmd="insertUnorderedList">• List</button>
        <button class="rte-btn" data-cmd="insertOrderedList">1. List</button>
        <button class="rte-btn" data-cmd="removeFormat">Clear</button>
      </div>
      <div class="rte" contenteditable="true" data-target="content" style="min-height:280px"><?= $pg['content'] ?></div>
      <input type="hidden" name="content" id="content" value="<?= e($pg['content']) ?>">
    </div>
    <label style="display:flex;align-items:center;gap:7px;font-size:.84rem;cursor:pointer;margin-bottom:16px">
      <input type="checkbox" name="published" value="1" <?= $pg['published'] ? 'checked' : '' ?>> Published (visible on site)
    </label>
    <div style="display:flex;gap:9px">
      <button type="submit" class="btn btn-g">Save Page</button>
      <a href="pages.php" class="btn btn-o">Cancel</a>
      <a href="../<?= e($pg['slug']) ?>.php" target="_blank" class="btn btn-o"><i data-lucide="globe" class="w-4 h-4 inline"></i> Preview</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
