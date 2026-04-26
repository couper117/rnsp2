<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Add / Edit News';
require_admin();

$edit_id = (int)($_GET['edit'] ?? 0);
$article = null;
if ($edit_id) {
    $article = db_row("SELECT * FROM news WHERE id=$edit_id");
    if (!$article) go(BASE_URL.'/admin/news.php');
    $admin_title = 'Edit Article';
}

$sports  = db_rows("SELECT id,icon,name FROM sports WHERE active=1 ORDER BY sort_order");
$leagues = get_my_leagues();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $title    = trim($_POST['title'] ?? '');
    $excerpt  = trim($_POST['excerpt'] ?? '');
    $body     = $_POST['body'] ?? '';
    $category = trim($_POST['category'] ?? 'news');
    $sport_id = (int)($_POST['sport_id'] ?? 0) ?: 'NULL';
    $league_id= (int)($_POST['league_id'] ?? 0) ?: 'NULL';
    $featured = isset($_POST['featured']) ? 1 : 0;
    $published= isset($_POST['published']) ? 1 : 0;

    if (!$title) {
        $err = 'Title is required.';
    } else {
        $slug     = slugify($title);
        $cover    = $article['cover_image'] ?? '';

        // Handle new image upload
        $new_img  = upload_file('cover_image', 'news');
        if ($new_img) {
            if ($cover) @unlink(UPLOAD_PATH . 'news/' . $cover);
            $cover = $new_img;
        }

        if ($edit_id) {
            mysqli_query($conn, "UPDATE news SET title='".esc($title)."',slug='".esc($slug)."',
                excerpt='".esc($excerpt)."',body='".esc($body)."',category='".esc($category)."',
                sport_id=$sport_id,league_id=$league_id,featured=$featured,published=$published,
                cover_image='".esc($cover)."' WHERE id=$edit_id");
            log_act('Edit News', $title, 'news');
        } else {
            $me = get_me();
            $author_id = (int)($_SESSION['rnsp_uid'] ?? 0);
            mysqli_query($conn, "INSERT INTO news (title,slug,excerpt,body,category,sport_id,league_id,featured,published,cover_image,author_id)
                VALUES('".esc($title)."','".esc($slug)."','".esc($excerpt)."','".esc($body)."','".esc($category)."',
                $sport_id,$league_id,$featured,$published,'".esc($cover)."',$author_id)");
            log_act('Add News', $title, 'news');
        }
        go(BASE_URL.'/admin/news.php?ok=saved');
    }
}
include __DIR__ . '/includes/ah.php';
?>
<div class="page-hd">
  <div><h1><?= $edit_id ? 'Edit' : 'Add' ?> <span>Article</span></h1></div>
  <div class="hd-acts"><a href="news.php" class="btn btn-ghost btn-sm"><i data-lucide="arrow-left" class="w-4 h-4 inline"></i> Back</a></div>
</div>
<?php if (!empty($err)): ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>

<form method="POST" enctype="multipart/form-data">
<?= csrf_field() ?>
<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start">
<div>
  <div class="card" style="margin-bottom:16px">
    <div class="card-header"><h3>Article Content</h3></div>
    <div class="card-body">
      <div class="fg"><label class="fl">Title <span style="color:var(--red)">*</span></label>
        <input type="text" name="title" class="fi" required placeholder="Article title..." value="<?= e($article['title'] ?? '') ?>">
      </div>
      <div class="fg"><label class="fl">Excerpt / Summary <span style="color:var(--muted);font-weight:400;font-size:.68rem">(shown in listings)</span></label>
        <textarea name="excerpt" class="fi" rows="3" placeholder="Short summary..."><?= e($article['excerpt'] ?? '') ?></textarea>
      </div>
      <div class="fg"><label class="fl">Full Article Body</label>
        <div style="border:1.5px solid var(--border);border-radius:var(--r);overflow:hidden">
          <div style="background:var(--surface2);padding:6px 10px;border-bottom:1px solid var(--border);display:flex;gap:4px;flex-wrap:wrap">
            <?php
            $btns = [['bold','<b>B</b>'],['italic','<i>I</i>'],['underline','<u>U</u>'],
                     ['insertUnorderedList','• List'],['insertOrderedList','1. List'],
                     ['formatBlock|h2','H2'],['formatBlock|h3','H3'],['formatBlock|p','¶ Para'],
                     ['createLink',' Link'],['insertImage',' Image']];
            foreach ($btns as $b):
                $parts  = explode('|', $b[0]);
                $cmd    = $parts[0];
                $val    = isset($parts[1]) ? "data-val=\"{$parts[1]}\"" : '';
            ?>
            <button type="button" data-cmd="<?= $cmd ?>" <?= $val ?> class="rte-btn"><?= $b[1] ?></button>
            <?php endforeach; ?>
          </div>
          <div id="rteArea" class="rte-area" contenteditable="true" style="min-height:280px"><?= $article['body'] ?? '' ?></div>
          <input type="hidden" name="body" id="rteHidden" value="<?= e($article['body'] ?? '') ?>">
        </div>
      </div>
    </div>
  </div>
</div>
<div>
  <div class="card" style="margin-bottom:16px">
    <div class="card-header"><h3>Settings</h3></div>
    <div class="card-body">
      <div class="fg"><label class="fl">Category</label>
        <select name="category" class="fi">
          <?php 
          $cats = ['news'=>'News','announcement'=>'Announcement','result'=>'Result','transfer'=>'Transfer','injury'=>'Injury','other'=>'Other'];
          foreach ($cats as $v => $l): ?>
          <option value="<?= $v ?>" <?= ($article['category'] ?? 'news') === $v ? 'selected' : '' ?>><?= $l ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="fg"><label class="fl">Related Sport</label>
        <select name="sport_id" class="fi">
          <option value="">— All Sports —</option>
          <?php foreach ($sports as $sp): ?>
          <option value="<?= $sp['id'] ?>" <?= isset($article['sport_id']) && $article['sport_id']==$sp['id'] ? 'selected' : '' ?>><?= e($sp['icon']) ?> <?= e($sp['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="fg"><label class="fl">Related League</label>
        <select name="league_id" class="fi">
          <option value="">— All Leagues —</option>
          <?php foreach ($leagues as $l): ?>
          <option value="<?= $l['id'] ?>" <?= isset($article['league_id']) && $article['league_id']==$l['id'] ? 'selected' : '' ?>><?= e($l['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php if (!empty($article['cover_image'])): ?>
      <div class="fg">
        <label class="fl">Current Cover</label>
        <img src="<?= UPLOAD_URL ?>news/<?= e($article['cover_image']) ?>" style="width:100%;border-radius:var(--r);margin-bottom:6px;max-height:120px;object-fit:cover">
      </div>
      <?php endif; ?>
      <div class="fg"><label class="fl"><?= !empty($article['cover_image']) ? 'Replace' : 'Cover' ?> Image</label>
        <input type="file" name="cover_image" class="fi" accept="image/*">
      </div>
      <div style="display:flex;flex-direction:column;gap:8px;padding-top:8px;border-top:1px solid var(--border)">
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:.84rem">
          <input type="checkbox" name="featured" value="1" <?= !empty($article['featured']) ? 'checked' : '' ?> style="accent-color:var(--gold)">
          <span><i data-lucide="star" class="w-4 h-4 inline text-red-400"></i> Featured article</span>
        </label>
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:.84rem">
          <input type="checkbox" name="published" value="1" <?= !isset($article) || !empty($article['published']) ? 'checked' : '' ?> style="accent-color:var(--green)">
          <span><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Published (visible to public)</span>
        </label>
      </div>
    </div>
  </div>
  <button type="submit" class="btn btn-red btn-lg" style="width:100%">
    <?= $edit_id ? ' Update Article' : '+ Publish Article' ?>
  </button>
</div>
</div>
</form>
<?php include __DIR__ . '/includes/af.php'; ?>
