<?php
require_once __DIR__ . '/config.php';
$slug = trim($_GET['s'] ?? '');
$sport = null;
if ($slug && $conn) {
  $r = mysqli_query($conn,"SELECT * FROM sports WHERE slug='".esc($slug)."' AND active=1 LIMIT 1");
  if ($r) $sport = mysqli_fetch_assoc($r);
}
if ($sport) {
  // Single sport view
  $page_title = e($sport['name']) . ' — RNSP';
  $leagues = [];
  $r = mysqli_query($conn,"SELECT l.*,COUNT(lt.team_id) team_cnt FROM leagues l LEFT JOIN league_teams lt ON lt.league_id=l.id WHERE l.sport_id=".(int)$sport['id']." AND l.active=1 GROUP BY l.id ORDER BY l.status='active' DESC,l.gender");
  if ($r) while ($row = mysqli_fetch_assoc($r)) $leagues[] = $row;
  include __DIR__.'/includes/header.php';
?>
<main class="py-12 bg-slate-50 dark:bg-brand-dark min-h-screen">
  <!-- Page Header -->
  <div class="container mx-auto px-4 mb-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div>
        <div class="text-brand-primary font-bold uppercase tracking-widest text-xs mb-2"><?= e($sport['icon']) ?> Sport Profile</div>
        <h1 class="text-5xl font-display font-bold uppercase tracking-tighter"><?= e($sport['name']) ?></h1>
        <?php if ($sport['description']): ?><p class="text-slate-600 dark:text-slate-400 mt-2 max-w-lg"><?= e($sport['description']) ?></p><?php endif; ?>
      </div>
      <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
        <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:text-white transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <a href="sports.php" class="hover:text-slate-900 dark:text-white transition-colors">Sports</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-300"><?= e($sport['name']) ?></span>
      </nav>
    </div>
  </div>

  <section class="container mx-auto px-4">
    <div class="flex items-center justify-between mb-8">
      <h2 class="text-2xl font-display font-bold uppercase tracking-tight">Active <span class="text-brand-primary">Leagues</span></h2>
    </div>
    
    <?php if (empty($leagues)): ?>
      <div class="glass-card p-24 text-center rounded-3xl border-dashed border-slate-200 dark:border-white/10">
        <i data-lucide="info" class="w-12 h-12 text-slate-600 mx-auto mb-4"></i>
        <p class="text-slate-600 dark:text-slate-500">No leagues found for this sport yet.</p>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($leagues as $l): ?>
          <a href="league.php?id=<?= $l['id'] ?>" class="glass-card p-8 rounded-3xl group relative overflow-hidden">
            <div class="absolute -right-8 -top-8 w-32 h-32 bg-brand-primary/5 rounded-full blur-3xl group-hover:bg-brand-primary/20 transition-all"></div>
            <div class="flex items-center justify-between mb-8">
              <span class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500"><?= e($sport['icon']) ?> <?= e($sport['name']) ?></span>
              <span class="text-xs font-bold text-brand-primary"><?= e($l['season']) ?></span>
            </div>
            <h3 class="text-3xl font-display font-bold uppercase mb-6 group-hover:text-brand-primary transition-colors leading-tight"><?= e($l['name']) ?></h3>
            <div class="flex flex-wrap gap-2 mt-auto">
              <span class="px-2 py-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5 text-slate-600 dark:text-slate-400 text-[10px] font-bold uppercase rounded border border-slate-200 dark:border-white/5"><?= ucfirst($l['gender']) ?></span>
              <span class="px-2 py-1 bg-brand-primary/10 text-brand-primary text-[10px] font-bold uppercase rounded border border-brand-primary/20"><?= $l['team_cnt'] ?> Teams</span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</main>
<?php } else {
  // All sports
  $page_title = 'All Sports — RNSP';
  $sports = [];
  if ($conn) {
    $r = mysqli_query($conn,"SELECT s.*,COUNT(DISTINCT l.id) lc,COUNT(DISTINCT t.id) tc FROM sports s LEFT JOIN leagues l ON l.sport_id=s.id AND l.active=1 LEFT JOIN league_teams lt ON lt.league_id=l.id LEFT JOIN teams t ON t.id=lt.team_id WHERE s.active=1 GROUP BY s.id ORDER BY s.sort_order");
    if ($r) while ($row = mysqli_fetch_assoc($r)) $sports[] = $row;
  }
  include __DIR__.'/includes/header.php';
?>
<main class="py-12 bg-slate-50 dark:bg-brand-dark min-h-screen">
  <div class="container mx-auto px-4 mb-12">
    <div class="text-brand-primary font-bold uppercase tracking-widest text-xs mb-2">Discover</div>
    <h1 class="text-5xl font-display font-bold uppercase tracking-tighter">All <span class="text-brand-primary">Sports</span></h1>
  </div>

  <section class="container mx-auto px-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php foreach ($sports as $sp): ?>
        <a href="sports.php?s=<?= e($sp['slug']) ?>" class="glass-card p-10 rounded-3xl group text-center border border-slate-200 dark:border-white/5 hover:border-brand-primary/50">
          <div class="w-20 h-20 mx-auto bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded-2xl flex items-center justify-center text-4xl mb-6 group-hover:scale-110 transition-transform group-hover:bg-brand-primary/10">
            <?= e($sp['icon']) ?>
          </div>
          <h3 class="text-2xl font-display font-bold uppercase mb-2 group-hover:text-slate-900 dark:text-white transition-colors"><?= e($sp['name']) ?></h3>
          <p class="text-xs text-slate-600 dark:text-slate-500 uppercase tracking-widest"><?= $sp['lc'] ?> leagues · <?= $sp['tc'] ?> teams</p>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php } include __DIR__.'/includes/footer.php'; ?>
