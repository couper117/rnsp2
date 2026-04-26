<?php
require_once __DIR__ . '/config.php';
$page_title = 'Amashuri Kagame Cup';

/* Data Fetching */
$stats = [
    'schools' => db_val("SELECT COUNT(*) FROM schools WHERE active=1"),
    'players' => db_val("SELECT COUNT(*) FROM players WHERE active=1"),
    'matches' => db_val("SELECT COUNT(*) FROM fixtures WHERE status='completed'"),
    'sports'  => db_val("SELECT COUNT(*) FROM sports WHERE active=1"),
];

$upcoming = db_rows("SELECT f.*, ht_s.name h, ht_s.logo hl, at_s.name a, at_s.logo al, s.name sn, s.icon si 
    FROM fixtures f 
    JOIN teams ht ON ht.id=f.home_team_id
    JOIN schools ht_s ON ht_s.id=ht.school_id
    JOIN teams at ON at.id=f.away_team_id
    JOIN schools at_s ON at_s.id=at.school_id
    JOIN sports s ON s.id=ht.sport_id 
    WHERE f.status='scheduled' AND f.match_date >= NOW() 
    ORDER BY f.match_date ASC LIMIT 4");

$live = db_rows("SELECT f.*, r.home_score, r.away_score, ht_s.name h, ht_s.logo hl, at_s.name a, at_s.logo al, s.name sn, s.icon si 
    FROM fixtures f 
    LEFT JOIN results r ON r.fixture_id=f.id
    JOIN teams ht ON ht.id=f.home_team_id
    JOIN schools ht_s ON ht_s.id=ht.school_id
    JOIN teams at ON at.id=f.away_team_id
    JOIN schools at_s ON at_s.id=at.school_id
    JOIN sports s ON s.id=ht.sport_id 
    WHERE f.status='live' LIMIT 1");

$news = db_rows("SELECT * FROM announcements WHERE published=1 ORDER BY pinned DESC, created_at DESC LIMIT 3");

include __DIR__ . '/includes/header.php';
?>

<main>
  <!-- ═══ HERO SECTION ══════════════════════════════════════════ -->
  <section class="relative min-h-[80vh] flex items-center pt-20 pb-32 overflow-hidden bg-slate-50 dark:bg-brand-dark">
    <!-- Background Elements -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
      <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand-primary/10 rounded-full blur-[120px]"></div>
      <div class="absolute top-1/2 -left-24 w-72 h-72 bg-brand-primary/10 rounded-full blur-[100px]"></div>
      <div class="absolute inset-0 bg-[url('<?= UPLOAD_URL ?>hero.jpg')] bg-cover bg-center opacity-30"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
      <div class="grid lg:grid-cols-2 gap-16 items-center">
        <!-- Left: Content -->
        <div class="space-y-8">
          <div class="reveal active inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-brand-primary/10 border border-brand-primary/20 text-brand-primary text-xs font-bold uppercase tracking-widest">
            <span>Official Interschool Championship</span>
          </div>
          <h1 class="reveal active text-6xl md:text-8xl font-display font-bold leading-[0.9] tracking-tighter uppercase">
            Amashuri<br><span class="text-brand-primary text-glow">Kagame Cup</span>
          </h1>
          <p class="reveal active text-xl text-slate-600 dark:text-slate-400 max-w-lg leading-relaxed">
            Witness the rise of Rwanda's future sports stars. Uniting secondary schools across the nation through excellence and competition.
          </p>

          <div class="reveal active flex flex-wrap gap-4 pt-4">
            <a href="<?= BASE_URL ?>/fixtures.php" class="bg-brand-primary hover:bg-yellow-600 text-brand-dark px-8 py-4 rounded-full font-bold shadow-lg transition-all hover:-translate-y-1 active:scale-95">Match Schedule</a>
            <a href="<?= BASE_URL ?>/schools.php" class="bg-white shadow-sm dark:shadow-none dark:bg-white/5 hover:bg-white/10 text-slate-900 dark:text-white border border-slate-200 dark:border-white/10 px-8 py-4 rounded-full font-bold transition-all hover:-translate-y-1 active:scale-95 backdrop-blur-sm">Our Schools</a>
          </div>
        </div>

        <!-- Right: Live / Featured -->
        <div class="reveal active">
          <?php if (!empty($live)): $fm = $live[0]; ?>
            <a href="match.php?id=<?= $fm['id'] ?>" class="glass-card block p-1 rounded-3xl overflow-hidden shadow-2xl transition-transform hover:scale-[1.02]">
              <div class="bg-slate-100 dark:bg-brand-dark/50 p-8 rounded-[1.4rem]">
                <div class="flex justify-between items-center mb-10">
                  <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 bg-brand-primary rounded-full animate-pulse"></span>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-primary">Live Match</span>
                  </div>
                  <span class="text-xs font-medium text-slate-600 dark:text-slate-500 uppercase tracking-widest"><?= e($fm['sn']) ?></span>
                </div>
                
                <div class="grid grid-cols-3 gap-4 items-center text-center">
                  <div class="space-y-4">
                    <div class="w-20 h-20 mx-auto bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded-2xl flex items-center justify-center p-3 border border-slate-200 dark:border-white/5">
                      <?php if ($fm['hl']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($fm['hl']) ?>" class="max-w-full max-h-full object-contain"><?php else: ?><i data-lucide="school" class="w-8 h-8 text-slate-400"></i><?php endif; ?>
                    </div>
                    <h3 class="font-display font-bold text-lg uppercase leading-tight"><?= e($fm['h']) ?></h3>
                  </div>
                  <div class="space-y-2">
                    <div class="text-6xl md:text-7xl font-display font-black tracking-tighter text-slate-900 dark:text-white dark:text-glow" id="heroLiveScore">
                      <span><?= (int)($fm['home_score'] ?? 0) ?></span>–<span><?= (int)($fm['away_score'] ?? 0) ?></span>
                    </div>
                    <div class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-600 dark:text-slate-500">Live</div>
                  </div>

                  <?php if (!empty($live)): ?>
                  <script>
                  setInterval(async()=>{
                    try {
                      const r=await fetch('<?= BASE_URL ?>/api/live.php?fixture=<?= $fm['id'] ?>');
                      const d=await r.json();
                      if(d.home_score!==undefined) {
                        const el = document.getElementById('heroLiveScore');
                        if (el) {
                          el.children[0].textContent = d.home_score;
                          el.children[1].textContent = d.away_score;
                        }
                      }
                    } catch(e) {}
                  }, 10000);
                  </script>
                  <?php endif; ?>
                  <div class="space-y-4">
                    <div class="w-20 h-20 mx-auto bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded-2xl flex items-center justify-center p-3 border border-slate-200 dark:border-white/5">
                      <?php if ($fm['al']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($fm['al']) ?>" class="max-w-full max-h-full object-contain"><?php else: ?><i data-lucide="school" class="w-8 h-8 text-slate-400"></i><?php endif; ?>
                    </div>
                    <h3 class="font-display font-bold text-lg uppercase leading-tight"><?= e($fm['a']) ?></h3>
                  </div>
                </div>
              </div>
            </div>
          <?php else: ?>
            <div class="glass-card p-12 rounded-3xl text-center border-dashed border-slate-200 dark:border-white/10">
              <i data-lucide="trophy" class="w-12 h-12 text-brand-primary mx-auto mb-4 opacity-50"></i>
              <h3 class="text-xl font-display font-bold uppercase">No Live Events</h3>
              <p class="text-sm text-slate-600 dark:text-slate-500 mt-2">Next matches start soon. Stay tuned!</p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══ STATS BAR ═════════════════════════════════════════════ -->
  <section class="py-12 bg-white shadow-sm dark:shadow-none dark:bg-white/5 border-y border-slate-200 dark:border-white/10">
    <div class="container mx-auto px-4">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        <?php foreach (['Schools' => 'schools', 'Athletes' => 'players', 'Matches' => 'matches', 'Sports' => 'sports'] as $label => $key): ?>
          <div class="text-center">
            <div class="text-4xl font-display font-black text-slate-900 dark:text-white"><?= $stats[$key] ?></div>
            <div class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500"><?= $label ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ═══ QUICK ACTIONS ═════════════════════════════════════════ -->
  <section class="py-24">
    <div class="container mx-auto px-4">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        $acts = [
          ['t' => 'Fixtures', 'd' => 'Full match schedule', 'i' => 'calendar', 'l' => 'fixtures.php'],
          ['t' => 'Results', 'd' => 'Latest match scores', 'i' => 'check-circle', 'l' => 'results.php'],
          ['t' => 'Standings', 'd' => 'League tables', 'i' => 'list', 'l' => 'standings.php'],
          ['t' => 'Sports', 'd' => 'All disciplines', 'i' => 'award', 'l' => 'sports.php'],
        ];
        foreach ($acts as $a):
        ?>
        <a href="<?= BASE_URL ?>/<?= $a['l'] ?>" class="glass-card p-8 group">
          <div class="w-12 h-12 rounded-xl bg-white shadow-sm dark:shadow-none dark:bg-white/5 flex items-center justify-center mb-6 group-hover:bg-brand-primary/20 transition-colors text-brand-primary">
            <i data-lucide="<?= $a['i'] ?>" class="w-6 h-6"></i>
          </div>
          <h3 class="text-2xl font-display font-bold uppercase mb-2"><?= $a['t'] ?></h3>
          <p class="text-slate-600 dark:text-slate-400 text-sm"><?= $a['d'] ?></p>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ═══ NEWS & UPCOMING ══════════════════════════════════════ -->
  <section class="py-24 bg-slate-50 dark:bg-brand-dark/50">
    <div class="container mx-auto px-4">
      <div class="grid lg:grid-cols-3 gap-12">
        <div class="lg:col-span-2 space-y-8">
          <h2 class="text-3xl font-display font-bold uppercase tracking-tight">Recent <span class="text-brand-primary">Announcements</span></h2>
          <div class="grid md:grid-cols-2 gap-8">
            <?php foreach ($news as $n): ?>
              <a href="<?= BASE_URL ?>/announcements.php" class="glass-card p-6 block hover:border-brand-primary/30">
                <div class="text-[10px] font-bold text-brand-primary uppercase tracking-widest mb-4"><?= date('M d, Y', strtotime($n['created_at'])) ?></div>
                <h3 class="text-xl font-bold leading-tight mb-3"><?= e($n['title']) ?></h3>
                <p class="text-slate-600 dark:text-slate-500 text-sm line-clamp-2"><?= e(strip_tags($n['body'])) ?></p>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="space-y-8">
          <h2 class="text-3xl font-display font-bold uppercase tracking-tight">Next <span class="text-brand-primary">Games</span></h2>
          <div class="space-y-4">
            <?php foreach ($upcoming as $f): ?>
              <div class="glass-card p-4">
                <div class="flex justify-between text-[10px] font-bold uppercase text-slate-600 dark:text-slate-500 mb-3">
                  <span><?= e($f['sn']) ?></span>
                  <span><?= date('M d · H:i', strtotime($f['match_date'])) ?></span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-xs font-bold truncate flex-1"><?= e($f['h']) ?></span>
                  <span class="px-3 italic text-slate-600 text-[10px] font-bold">VS</span>
                  <span class="text-xs font-bold truncate flex-1 text-right"><?= e($f['a']) ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
