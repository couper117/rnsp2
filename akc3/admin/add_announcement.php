<?php
$admin_title = 'Add Announcement';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

$err = '';
if ($_POST) {
    csrf_check();
    $title = trim($_POST['title'] ?? '');
    $body  = trim($_POST['body']  ?? '');
    if (!$title || !$body) {
        $err = 'Title and body are required.';
    } else {
        $cat     = esc($_POST['category'] ?? 'general');
        $pub     = isset($_POST['published'])  ? 1 : 0;
        $pin     = isset($_POST['pinned'])     ? 1 : 0;
        $uid     = (int)($_SESSION['uid'] ?? 0);
        mysqli_query($conn, "INSERT INTO announcements(title,body,category,published,pinned,author_id)
            VALUES('" . esc($title) . "','" . esc($body) . "','$cat',$pub,$pin,$uid)");
        log_act('add_announcement', $title);
        go('announcements.php?ok=1');
    }
}
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span><a href="announcements.php">Announcements</a><span>/</span>Add</div>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<div class="fc">
  <div class="fc-title">New Announcement</div>
  <form method="POST">
    <?= csrf_field() ?>
    <div class="fg"><label class="fl">Title *</label><input type="text" name="title" class="fi" required></div>
    <div class="fg"><label class="fl">Category</label>
      <select name="category" class="fi">
        <option value="general">General</option><option value="registration">Registration</option>
        <option value="competition">Competition</option><option value="results">Results</option>
        <option value="urgent">Urgent</option>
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
      <div class="rte" contenteditable="true" data-target="body"></div>
      <input type="hidden" name="body" id="body">
    </div>
    <div style="display:flex;gap:22px;margin-top:4px">
      <label style="display:flex;align-items:center;gap:7px;font-size:.84rem;cursor:pointer"><input type="checkbox" name="published" value="1" checked> Publish immediately</label>
      <label style="display:flex;align-items:center;gap:7px;font-size:.84rem;cursor:pointer"><input type="checkbox" name="pinned" value="1"> Pin to top</label>
    </div>
    <div style="display:flex;gap:9px;margin-top:16px">
      <button type="submit" class="btn btn-g">Publish</button>
      <a href="announcements.php" class="btn btn-o">Cancel</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
