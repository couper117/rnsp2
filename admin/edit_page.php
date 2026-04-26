<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Edit Page';
require_admin();
$id=(int)($_GET['id']??0);
if (!$id) go(BASE_URL.'/admin/pages.php');
$pg=db_row("SELECT * FROM pages WHERE id=$id");
if (!$pg) go(BASE_URL.'/admin/pages.php');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $content=$_POST['content']??''; $meta=trim($_POST['meta_desc']??'');
    mysqli_query($conn,"UPDATE pages SET content='".esc($content)."',meta_desc='".esc($meta)."' WHERE id=$id");
    log_act('Edit Page',$pg['slug'],'pages');
    go(BASE_URL.'/admin/pages.php?ok=saved');
}
include __DIR__.'/includes/ah.php';
?>
<div class="page-hd"><div><h1>Edit: <span><?=e($pg['title'])?></span></h1></div><div class="hd-acts"><a href="pages.php" class="btn btn-ghost btn-sm"><i data-lucide="arrow-left" class="w-4 h-4 inline"></i> Back</a></div></div>
<div class="card card-body">
  <form method="POST"><?=csrf_field()?>
    <div class="fg"><label class="fl">Meta Description (for SEO)</label><input name="meta_desc" class="fi" value="<?=e($pg['meta_desc']??'')?>" placeholder="Short page description..."></div>
    <div class="fg">
      <label class="fl">Page Content</label>
      <div class="rte-bar"><button type="button" data-cmd="bold" class="rte-btn"><b>B</b></button><button type="button" data-cmd="italic" class="rte-btn"><i>I</i></button><button type="button" data-cmd="underline" class="rte-btn"><u>U</u></button><button type="button" data-cmd="insertUnorderedList" class="rte-btn">• List</button><button type="button" data-cmd="insertOrderedList" class="rte-btn">1. List</button><button type="button" data-cmd="formatBlock" data-val="h2" class="rte-btn">H2</button><button type="button" data-cmd="formatBlock" data-val="h3" class="rte-btn">H3</button><button type="button" data-cmd="formatBlock" data-val="p" class="rte-btn">P</button></div>
      <div id="rteArea" class="rte-area" contenteditable="true"><?=$pg['content']??''?></div>
      <input type="hidden" name="content" id="rteHidden" value="<?=e($pg['content']??'')?>">
    </div>
    <button type="submit" class="btn btn-red">Save Page</button>
  </form>
</div>
<?php include __DIR__.'/includes/af.php'; ?>
