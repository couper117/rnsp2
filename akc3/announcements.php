<?php require_once __DIR__ . '/config.php'; $page_title='Announcements';
$cat=trim($_GET['category']??''); $w=$cat?"AND category='".esc($cat)."'":'';
$anns=[]; if($conn){$r=mysqli_query($conn,"SELECT a.*,u.full_name author FROM announcements a LEFT JOIN users u ON a.author_id=u.id WHERE a.published=1 $w ORDER BY a.pinned DESC,a.created_at DESC"); while($r&&$row=mysqli_fetch_assoc($r)) $anns[]=$row;}
include __DIR__ . '/includes/header.php';?>

<main class="py-12 bg-slate-50 dark:bg-brand-dark min-h-screen">
  <div class="container mx-auto px-4 mb-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div>
        <div class="text-brand-primary font-bold uppercase tracking-widest text-xs mb-2">News & Updates</div>
        <h1 class="text-5xl font-display font-bold uppercase tracking-tighter">Official <span class="text-brand-primary">Announcements</span></h1>
      </div>
      <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
        <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:text-white transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-300">Announcements</span>
      </nav>
    </div>
  </div>

  <section class="container mx-auto px-4">
    <!-- Category Filter -->
    <div class="flex items-center space-x-2 overflow-x-auto pb-8 no-scrollbar">
      <?php foreach([''=>'All','general'=>'General','registration'=>'Registration','competition'=>'Competition','results'=>'Results','urgent'=>'Urgent'] as $k=>$v):?>
        <a href="announcements.php<?=$k?'?category='.$k:''?>" 
           class="px-6 py-2.5 rounded-full font-bold text-xs whitespace-nowrap transition-all <?= $cat===$k ? 'bg-brand-primary text-brand-dark shadow-lg' : 'bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-400 hover:text-white hover:bg-white/10' ?>">
          <?= $v ?>
        </a>
      <?php endforeach;?>
    </div>

    <?php if(empty($anns)):?>
      <div class="glass-card p-24 text-center rounded-3xl border-dashed border-slate-200 dark:border-white/10">
        <i data-lucide="bell-off" class="w-12 h-12 text-slate-600 mx-auto mb-4"></i>
        <p class="text-slate-600 dark:text-slate-500 font-bold uppercase tracking-widest text-xs">No announcements in this category yet.</p>
      </div>
    <?php else:?>
      <div class="grid gap-8 max-w-4xl">
        <?php foreach($anns as $a):?>
          <div class="glass-card p-8 md:p-10 rounded-3xl group relative overflow-hidden transition-all hover:border-brand-primary/30 <?= $a['category']==='urgent' ? 'border-l-4 border-l-red-500' : ($a['pinned'] ? 'border-l-4 border-l-brand-primary' : '') ?>">
            
            <div class="flex flex-wrap items-center gap-4 mb-6">
              <span class="px-2.5 py-0.5 bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 text-[9px] font-bold uppercase tracking-widest text-brand-primary rounded flex items-center">
                <?= ucfirst($a['category']) ?>
                <?php if($a['pinned']): ?><i data-lucide="pin" class="w-3 h-3 ml-1"></i><?php endif; ?>
              </span>
              <span class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 flex items-center">
                <i data-lucide="calendar" class="w-3 h-3 mr-2"></i>
                <?= date('d M Y', strtotime($a['created_at'])) ?>
              </span>
              <?php if($a['author']): ?>
                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 flex items-center">
                  
                  <?= e($a['author']) ?>
                </span>
              <?php endif; ?>
            </div>

            <h2 class="text-2xl md:text-3xl font-display font-bold uppercase mb-6 group-hover:text-slate-900 dark:text-white transition-colors leading-tight">
              <?= e($a['title']) ?>
            </h2>

            <div class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed mb-8 whitespace-pre-line">
              <?= nl2br(e(strip_tags($a['body']))) ?>
            </div>

            <!-- Bg Decoration for Pinned/Urgent -->
            <?php if($a['pinned'] || $a['category']==='urgent'): ?>
              <div class="absolute -right-8 -top-8 w-24 h-24 <?= $a['category']==='urgent' ? 'bg-red-500/5' : 'bg-brand-primary/5' ?> rounded-full blur-3xl group-hover:opacity-100 transition-opacity"></div>
            <?php endif; ?>
          </div>
        <?php endforeach;?>
      </div>
    <?php endif;?>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php';?>
