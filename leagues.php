<?php
require_once __DIR__ . '/config.php';
$page_title = 'Leagues — RNSP';
$sport_filter = (int)($_GET['sport'] ?? 0);
$gender_filter = trim($_GET['gender'] ?? '');
$sports = []; $leagues = [];
if ($conn) {
  $r = mysqli_query($conn,"SELECT id,name,icon FROM sports WHERE active=1 ORDER BY sort_order");
  if ($r) while ($row = mysqli_fetch_assoc($r)) $sports[] = $row;
  $where = "WHERE l.active=1";
  if ($sport_filter) $where .= " AND l.sport_id=$sport_filter";
  if ($gender_filter) $where .= " AND l.gender='".esc($gender_filter)."'";
  $r = mysqli_query($conn,"SELECT l.*,s.name sname,s.icon sicon,COUNT(lt.team_id) tc FROM leagues l JOIN sports s ON s.id=l.sport_id LEFT JOIN league_teams lt ON lt.league_id=l.id $where GROUP BY l.id ORDER BY l.status='active' DESC,s.sort_order,l.id");
  if ($r) while ($row = mysqli_fetch_assoc($r)) $leagues[] = $row;
}
include __DIR__.'/includes/header.php';
?>

<main class="py-12 bg-slate-50 dark:bg-brand-dark min-h-screen">
  <!-- Page Header -->
  <div class="container mx-auto px-4 mb-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div>
        <div class="text-brand-primary font-bold uppercase tracking-widest text-xs mb-2">Competitions</div>
        <h1 class="text-5xl font-display font-bold uppercase tracking-tighter">All <span class="text-brand-primary">Leagues</span></h1>
      </div>
      <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
        <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:text-white transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-300">Leagues</span>
      </nav>
    </div>
  </div>

  <!-- Filter Bar -->
  <div class="container mx-auto px-4 mb-8 space-y-4">
    <!-- Sport Filter -->
    <div class="flex items-center space-x-2 overflow-x-auto pb-2 no-scrollbar">
      <a href="leagues.php" class="px-5 py-2.5 rounded-full font-bold text-xs whitespace-nowrap transition-all <?= !$sport_filter ? 'bg-brand-primary text-white shadow-glow' : 'bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-400 hover:text-white hover:bg-white/10' ?>">
        All Sports
      </a>
      <?php foreach ($sports as $sp): ?>
        <a href="leagues.php?sport=<?= $sp['id'] ?><?= $gender_filter ? '&gender='.$gender_filter : '' ?>" class="flex items-center space-x-2 px-5 py-2.5 rounded-full font-bold text-xs whitespace-nowrap transition-all <?= $sport_filter == $sp['id'] ? 'bg-brand-primary text-white shadow-glow' : 'bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-400 hover:text-white hover:bg-white/10' ?>">
          <span><?= e($sp['icon']) ?></span>
          <span><?= e($sp['name']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Gender Filter -->
    <div class="flex items-center space-x-2 overflow-x-auto pb-4 no-scrollbar">
      <a href="leagues.php<?= $sport_filter ? '?sport='.$sport_filter : '' ?>" class="px-5 py-2.5 rounded-full font-bold text-xs whitespace-nowrap transition-all <?= !$gender_filter ? 'bg-white/20 text-slate-900 dark:text-white' : 'bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:text-white hover:bg-white/10' ?>">
        All Genders
      </a>
      <?php foreach (['male', 'female', 'mixed', 'disabled'] as $g): ?>
        <a href="leagues.php?gender=<?= $g ?><?= $sport_filter ? '&sport='.$sport_filter : '' ?>" class="px-5 py-2.5 rounded-full font-bold text-xs whitespace-nowrap transition-all <?= $gender_filter === $g ? 'bg-white/20 text-slate-900 dark:text-white' : 'bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:text-white hover:bg-white/10' ?>">
          <?= ucfirst($g) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Leagues Grid -->
  <div class="container mx-auto px-4">
    <?php if (empty($leagues)): ?>
      <div class="glass-card p-24 text-center rounded-3xl border-dashed border-slate-200 dark:border-white/10">
        <i data-lucide="info" class="w-12 h-12 text-slate-600 mx-auto mb-4"></i>
        <h3 class="text-xl font-display font-bold uppercase">No Leagues Found</h3>
        <p class="text-slate-600 dark:text-slate-500 mt-2">Try adjusting your filters to find more competitions.</p>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($leagues as $l): ?>
          <a href="league.php?id=<?= $l['id'] ?>" class="glass-card p-8 rounded-3xl group relative overflow-hidden">
            <!-- Background Glow -->
            <div class="absolute -right-8 -top-8 w-32 h-32 bg-brand-primary/5 rounded-full blur-3xl group-hover:bg-brand-primary/20 transition-all"></div>
            
            <div class="flex items-center justify-between mb-8">
              <div class="flex items-center space-x-2 px-3 py-1 rounded-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/5 text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-400">
                <span><?= e($l['sicon']) ?></span>
                <span><?= e($l['sname']) ?></span>
              </div>
              <span class="text-xs font-bold text-brand-primary"><?= e($l['season']) ?></span>
            </div>

            <h3 class="text-3xl font-display font-bold uppercase mb-6 group-hover:text-brand-primary transition-colors leading-tight"><?= e($l['name']) ?></h3>
            
            <div class="flex flex-wrap gap-2 mt-auto">
              <?php if ($l['status'] === 'active'): ?>
                <span class="px-2 py-1 bg-green-500/10 text-green-500 text-[10px] font-bold uppercase rounded border border-green-500/20">Active</span>
              <?php else: ?>
                <span class="px-2 py-1 bg-slate-500/10 text-slate-600 dark:text-slate-500 text-[10px] font-bold uppercase rounded border border-slate-500/20"><?= ucfirst($l['status']) ?></span>
              <?php endif; ?>
              <span class="px-2 py-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5 text-slate-600 dark:text-slate-400 text-[10px] font-bold uppercase rounded border border-slate-200 dark:border-white/5"><?= ucfirst($l['gender']) ?></span>
              <span class="px-2 py-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5 text-slate-600 dark:text-slate-400 text-[10px] font-bold uppercase rounded border border-slate-200 dark:border-white/5"><?= e($l['level']) ?></span>
              <span class="px-2 py-1 bg-brand-primary/10 text-brand-primary text-[10px] font-bold uppercase rounded border border-brand-primary/20"><?= $l['tc'] ?> Teams</span>
            </div>

            <div class="mt-8 flex items-center text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 group-hover:text-slate-900 dark:text-white transition-colors">
              <span>View Standings</span>
              <i data-lucide="arrow-right" class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform"></i>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php include __DIR__.'/includes/footer.php'; ?>
