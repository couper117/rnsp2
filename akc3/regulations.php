<?php require_once __DIR__ . '/config.php'; $page_title='Regulations';
$pg=null; if($conn){$r=mysqli_query($conn,"SELECT * FROM pages WHERE slug='regulations' AND published=1 LIMIT 1"); if($r) $pg=mysqli_fetch_assoc($r);}
include __DIR__ . '/includes/header.php';?>
<div class="page-banner"><div class="container banner-inner"><div class="banner-eye">Official Rules</div><h1 class="banner-h">Regulations</h1></div></div>
<section><div class="container" style="max-width:920px"><?php if($pg):?><div class="card rv"><div class="card-body" style="line-height:1.85;font-size:.96rem"><?=$pg['content']?></div></div><?php else:?><p style="color:var(--g500)">Regulations coming soon.</p><?php endif;?></div></section>
<?php include __DIR__ . '/includes/footer.php';?>
