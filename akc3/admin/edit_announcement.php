<?php
$admin_title = 'Edit Announcement';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) go('announcements.php');
$ann = null;
if ($conn) { $r = mysqli_query($conn, "SELECT * FROM announcements WHERE id=$id LIMIT 1"); $ann = $r ? mysqli_fetch_assoc($r) : null; }
if (!$ann) { echo '<div class="alert alert-err">Not found.</div>'; include __DIR__ . '/includes/af.php'; exit; }

$err = '';
if ($_POST) {
    csrf_check();
    $title = trim($_POST['title'] ?? ''); $body = trim($_POST['body'] ?? '');
    if (!$title || !$body) { $err = 'Title and body required.'; }
    else {
        $cat = esc($_POST['category'] ?? 'general');
        $pub = isset($_POST['published']) ? 1 : 0;
        $pin = isset($_POST['pinned'])    ? 1 : 0;
        mysqli_query($conn, "UPDATE announcements SET title='" . esc($title) . "',body='" . esc($body) . "',category='$cat',published=$pub,pinned=$pin WHERE id=$id");
        log_act('edit_announcement', $title);
        go('announcements.php?ok=1');
    }
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="announcements.php">Announcements</a><span>/</span>Edit</div>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<div class="fc">
  <div class="fc-title">Edit: <?= e($ann['title']) ?></div>
  <form method="POST">
    <?= csrf_field() ?>
    <div class="fg"><label class="fl">Title *</label><input type="text" name="title" class="fi" required value="<?= e($ann['title']) ?>"></div>
    <div class="fg"><label class="fl">Category</label>
      <select name="category" class="fi">
        <?php foreach (['general','registration','competition','results','urgent'] as $c): ?>
        <option value="<?= $c ?>" <?= $ann['category'] === $c ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="fg">
      <label class="fl">Body *</label>
      <div class="rte-bar">
        <button class="rte-btn" data-cmd="bold"><strong>B</strong></button>
        <button class="rte-btn" data-cmd="italic"><em>I</em></button>
        <button class="rte-btn" data-cmd="underline"><u>U</u></button>
        <button class="rte-btn" data-cmd="insertUnorderedList">• List</button>
        <button class="rte-btn" data-cmd="insertOrderedList">1. List</button>
        <button class="rte-btn" data-cmd="removeFormat">Clear</button>
      </div>
      <div class="rte" contenteditable="true" data-target="body"><?= $ann['body'] ?></div>
      <input type="hidden" name="body" id="body" value="<?= e($ann['body']) ?>">
    </div>
    <div style="display:flex;gap:22px;margin-top:4px">
      <label style="display:flex;align-items:center;gap:7px;font-size:.84rem;cursor:pointer"><input type="checkbox" name="published" value="1" <?= $ann['published'] ? 'checked' : '' ?>> Published</label>
      <label style="display:flex;align-items:center;gap:7px;font-size:.84rem;cursor:pointer"><input type="checkbox" name="pinned" value="1" <?= $ann['pinned'] ? 'checked' : '' ?>> Pinned</label>
    </div>
    <div style="display:flex;gap:9px;margin-top:16px">
      <button type="submit" class="btn btn-g">Update</button>
      <a href="announcements.php" class="btn btn-o">Cancel</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
