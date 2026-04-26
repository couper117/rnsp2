<?php require_once __DIR__ . '/config.php'; $page_title='Sports';
$sports=[]; if($conn){$r=mysqli_query($conn,"SELECT sp.*,COUNT(DISTINCT t.id) tc,COUNT(DISTINCT p.id) pc FROM sports sp LEFT JOIN teams t ON t.sport_id=sp.id AND t.active=1 LEFT JOIN players p ON p.team_id=t.id AND p.active=1 WHERE sp.active=1 GROUP BY sp.id ORDER BY sp.sort_order"); while($r&&$row=mysqli_fetch_assoc($r)) $sports[]=$row;}
$icons=['Football'=>'<i data-lucide="shield" class="w-4 h-4 inline"></i>','Basketball'=>'<i data-lucide="dribbble" class="w-4 h-4 inline"></i>','Volleyball'=>'<i data-lucide="circle" class="w-4 h-4 inline"></i>','Handball'=>'<i data-lucide="activity" class="w-4 h-4 inline"></i>','Athletics'=>'<i data-lucide="footprints" class="w-4 h-4 inline"></i>','Table Tennis'=>'<i data-lucide="table-tennis" class="w-4 h-4 inline"></i>','Karate'=>'','Rugby'=>'<i data-lucide="egg" class="w-4 h-4 inline"></i>'];
include __DIR__ . '/includes/header.php';?>

<main class="py-12 bg-slate-50 dark:bg-brand-dark min-h-screen">
  <div class="container mx-auto px-4 mb-12">
    <div class="text-brand-primary font-bold uppercase tracking-widest text-xs mb-2">Disciplines</div>
    <h1 class="text-5xl font-display font-bold uppercase tracking-tighter">Sports <span class="text-brand-primary">Categories</span></h1>
  </div>

  <section class="container mx-auto px-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      <?php foreach($sports as $sp):
        $icon = isset($icons[$sp['name']]) ? $icons[$sp['name']] : '<i data-lucide="trophy" class="w-4 h-4 inline"></i>';
      ?>
        <div class="glass-card p-10 rounded-3xl group text-center border border-slate-200 dark:border-white/5 hover:border-brand-primary/50 relative overflow-hidden">
          <!-- Background Icon -->
          <div class="absolute -right-4 -bottom-4 opacity-5 text-8xl group-hover:scale-125 transition-transform">
            <?= $icon ?>
          </div>

          <div class="w-24 h-24 mx-auto bg-brand-primary/10 rounded-3xl flex items-center justify-center text-5xl mb-8 group-hover:scale-110 transition-transform">
            <?= $icon ?>
          </div>

          <h3 class="text-2xl font-display font-bold uppercase mb-2 group-hover:text-slate-900 dark:text-white transition-colors"><?=e($sp['name'])?></h3>
          <span class="inline-block px-3 py-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-full text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 mb-6">
            <?=ucfirst($sp['type'])?> Category
          </span>

          <?php if($sp['description']):?>
            <p class="text-slate-600 dark:text-slate-500 text-sm mb-8 line-clamp-2"><?=e($sp['description'])?></p>
          <?php endif;?>

          <div class="grid grid-cols-2 gap-4 pt-6 border-t border-slate-200 dark:border-white/5">
            <div class="text-center">
              <div class="text-2xl font-display font-black text-slate-900 dark:text-white"><?= $sp['tc'] ?></div>
              <div class="text-[8px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500"><?= t("teams", "Teams") ?></div>
            </div>
            <div class="text-center border-l border-slate-200 dark:border-white/5">
              <div class="text-2xl font-display font-black text-brand-primary"><?= $sp['pc'] ?></div>
              <div class="text-[8px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500"><?= t("players", "Players") ?></div>
            </div>
          </div>
        </div>
      <?php endforeach;?>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php';?>
