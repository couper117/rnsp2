<?php
require_once __DIR__ . '/config.php';
$page_title = 'Results — RNSP';
$sport_filter = (int)($_GET['sport'] ?? 0);
$sports = []; $results = [];
if ($conn) {
  $r = mysqli_query($conn,"SELECT id,name,icon FROM sports WHERE active=1 ORDER BY sort_order");
  if ($r) while ($row = mysqli_fetch_assoc($r)) $sports[] = $row;
  $where = "WHERE f.status='completed'";
  if ($sport_filter) $where .= " AND l.sport_id=$sport_filter";
  $r = mysqli_query($conn,"SELECT f.*,ht.name hname,at.name aname,ht.logo hl,at.logo al,l.name lname,sp.icon sico FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id JOIN sports sp ON sp.id=l.sport_id $where ORDER BY f.match_date DESC LIMIT 40");
  if ($r) while ($row = mysqli_fetch_assoc($r)) $results[] = $row;
}
include __DIR__.'/includes/header.php';
?>

<main class="py-12 bg-slate-50 dark:bg-brand-dark min-h-screen">
  <!-- Page Header -->
  <div class="container mx-auto px-4 mb-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div>
        <div class="text-brand-primary font-bold uppercase tracking-widest text-xs mb-2">Scores</div>
        <h1 class="text-5xl font-display font-bold uppercase tracking-tighter">Match <span class="text-brand-primary">Results</span></h1>
      </div>
      <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
        <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:text-white transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-300">Results</span>
      </nav>
    </div>
  </div>

  <!-- Filter Bar -->
  <div class="container mx-auto px-4 mb-12">
    <div class="flex items-center space-x-2 overflow-x-auto pb-4 no-scrollbar">
      <a href="results.php" class="px-6 py-3 rounded-full font-bold text-sm whitespace-nowrap transition-all <?= !$sport_filter ? 'bg-brand-primary text-white shadow-glow' : 'bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-400 hover:text-white hover:bg-white/10' ?>">
        All Sports
      </a>
      <?php foreach ($sports as $sp): ?>
        <a href="results.php?sport=<?= $sp['id'] ?>" class="flex items-center space-x-2 px-6 py-3 rounded-full font-bold text-sm whitespace-nowrap transition-all <?= $sport_filter == $sp['id'] ? 'bg-brand-primary text-white shadow-glow' : 'bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-400 hover:text-white hover:bg-white/10' ?>">
          <span><?= e($sp['icon']) ?></span>
          <span><?= e($sp['name']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Results Grid -->
  <div class="container mx-auto px-4">
    <?php if (empty($results)): ?>
      <div class="glass-card p-24 text-center rounded-3xl border-dashed border-slate-200 dark:border-white/10">
        <i data-lucide="info" class="w-12 h-12 text-slate-600 mx-auto mb-4"></i>
        <h3 class="text-xl font-display font-bold uppercase">No Results Found</h3>
        <p class="text-slate-600 dark:text-slate-500 mt-2">No completed matches found for the selected sport.</p>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($results as $f): ?>
          <a href="match.php?id=<?= $f['id'] ?>" class="glass-card p-6 rounded-2xl group flex flex-col h-full border-l-4 <?= (int)$f['home_score'] > (int)$f['away_score'] ? 'border-l-green-500' : ((int)$f['away_score'] > (int)$f['home_score'] ? 'border-l-brand-primary' : 'border-l-slate-500') ?>">
            <div class="flex justify-between items-center mb-6">
              <div class="flex items-center space-x-2 text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
                <span><?= e($f['sico']) ?></span>
                <span><?= e($f['lname']) ?></span>
              </div>
              <span class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-400">
                <?= date('d M Y', strtotime($f['match_date'])) ?>
              </span>
            </div>

            <div class="flex-1 flex flex-col justify-center space-y-4 py-4">
              <!-- Home Team -->
              <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                  <div class="w-10 h-10 bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded-lg flex items-center justify-center p-1.5 border border-slate-200 dark:border-white/5">
                    <?php if ($f['hl']): ?>
                      <img src="<?= UPLOAD_URL ?>logos/<?= e($f['hl']) ?>" alt="" class="max-w-full max-h-full object-contain">
                    <?php else: ?>
                      <i data-lucide="shield" class="w-5 h-5 text-slate-400"></i>
                    <?php endif; ?>
                  </div>
                  <span class="font-display font-bold text-lg uppercase group-hover:text-brand-primary transition-colors <?= (int)$f['home_score'] > (int)$f['away_score'] ? 'text-slate-900 dark:text-white' : 'text-slate-600 dark:text-slate-400' ?>"><?= e($f['hname']) ?></span>
                </div>
                <span class="font-display font-bold text-2xl <?= (int)$f['home_score'] > (int)$f['away_score'] ? 'text-green-500' : 'text-slate-600 dark:text-slate-400' ?>"><?= (int)$f['home_score'] ?></span>
              </div>

              <!-- Final Badge -->
              <div class="flex items-center space-x-4">
                <div class="h-px flex-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5"></div>
                <span class="text-[9px] font-bold uppercase tracking-[0.3em] text-slate-600 bg-white shadow-sm dark:shadow-none dark:bg-white/5 px-2 py-0.5 rounded">Final</span>
                <div class="h-px flex-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5"></div>
              </div>

              <!-- Away Team -->
              <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                  <div class="w-10 h-10 bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded-lg flex items-center justify-center p-1.5 border border-slate-200 dark:border-white/5">
                    <?php if ($f['al']): ?>
                      <img src="<?= UPLOAD_URL ?>logos/<?= e($f['al']) ?>" alt="" class="max-w-full max-h-full object-contain">
                    <?php else: ?>
                      <i data-lucide="shield" class="w-5 h-5 text-slate-400"></i>
                    <?php endif; ?>
                  </div>
                  <span class="font-display font-bold text-lg uppercase group-hover:text-brand-primary transition-colors <?= (int)$f['away_score'] > (int)$f['home_score'] ? 'text-slate-900 dark:text-white' : 'text-slate-600 dark:text-slate-400' ?>"><?= e($f['aname']) ?></span>
                </div>
                <span class="font-display font-bold text-2xl <?= (int)$f['away_score'] > (int)$f['home_score'] ? 'text-green-500' : 'text-slate-600 dark:text-slate-400' ?>"><?= (int)$f['away_score'] ?></span>
              </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-200 dark:border-white/5 flex items-center justify-between">
              <div class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
                Match Details
              </div>
              <i data-lucide="chevron-right" class="w-4 h-4 text-slate-600 group-hover:text-brand-primary transition-all"></i>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php include __DIR__.'/includes/footer.php'; ?>
