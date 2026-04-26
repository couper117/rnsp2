<?php
require_once __DIR__ . '/config.php';
$page_title = cfg('site_name', SITE_NAME) . ' — One Nation. Every Sport.';
$page_desc  = cfg('hero_subtitle', 'The official home of Rwanda sports — leagues, fixtures, live scores and results.');

// ── Fetch all data ──────────────────────────────────────────────────
$sports         = db_rows("SELECT s.*,COUNT(DISTINCT l.id) league_cnt FROM sports s LEFT JOIN leagues l ON l.sport_id=s.id AND l.active=1 WHERE s.active=1 GROUP BY s.id ORDER BY s.sort_order LIMIT 15");
$live_fixtures  = db_rows("SELECT f.*,ht.name h,ht.logo hl,at.name a,at.logo al,l.name ln,sp.icon si FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id JOIN sports sp ON sp.id=l.sport_id WHERE f.status='live' ORDER BY f.match_date ASC LIMIT 5");
$upcoming       = db_rows("SELECT f.*,ht.name h,ht.logo hl,at.name a,at.logo al,l.name ln,sp.icon si FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id JOIN sports sp ON sp.id=l.sport_id WHERE f.status='scheduled' AND f.match_date>=NOW() ORDER BY f.match_date ASC LIMIT 6");
$active_leagues = db_rows("SELECT l.*,s.name sn,s.icon si,COUNT(lt.team_id) tc FROM leagues l JOIN sports s ON s.id=l.sport_id LEFT JOIN league_teams lt ON lt.league_id=l.id WHERE l.active=1 AND l.status='active' GROUP BY l.id ORDER BY s.sort_order,l.id LIMIT 9");
$featured_news  = db_row("SELECT n.*,sp.name sn FROM news n LEFT JOIN sports sp ON sp.id=n.sport_id WHERE n.published=1 AND n.featured=1 ORDER BY n.created_at DESC LIMIT 1");
$recent_news    = db_rows("SELECT n.*,sp.name sn FROM news n LEFT JOIN sports sp ON sp.id=n.sport_id WHERE n.published=1 ORDER BY n.created_at DESC LIMIT 3");
$popular        = db_rows("SELECT f.*,ht.name h,ht.logo hl,at.name a,at.logo al,l.name ln,sp.icon si FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id JOIN sports sp ON sp.id=l.sport_id WHERE f.status IN('live','scheduled') ORDER BY f.status='live' DESC, f.match_date ASC LIMIT 4");

include __DIR__ . '/includes/header.php';
?>

<main>
  <!-- ═══ HERO SECTION ══════════════════════════════════════════ -->
  <section class="relative min-h-[85vh] flex items-center pt-20 pb-32 overflow-hidden bg-slate-50 dark:bg-brand-dark">
    <!-- Background Elements -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
      <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand-primary/20 rounded-full blur-[120px]"></div>
      <div class="absolute top-1/2 -left-24 w-72 h-72 bg-brand-secondary/20 rounded-full blur-[100px]"></div>
      <div class="absolute inset-0 bg-[url('<?= UPLOAD_URL ?>hero.jpg')] bg-cover bg-center opacity-40"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
      <div class="grid lg:grid-cols-2 gap-16 items-center">
        <!-- Left: Content -->
        <div class="space-y-8">
          <div class="reveal active inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-brand-primary/10 border border-brand-primary/20 text-brand-primary text-xs font-bold uppercase tracking-widest">
            <span>Official National Sports Platform</span>
          </div>
          <h1 class="reveal active text-6xl md:text-8xl font-display font-bold leading-[0.9] tracking-tighter uppercase">
            <?php
            $lines = explode("\n", cfg('hero_title', "One Nation.\nEvery Sport."));
            echo e($lines[0]);
            if (!empty($lines[1])) echo '<br><span class="text-brand-primary text-glow">' . e($lines[1]) . '</span>';
            ?>
          </h1>
          <p class="reveal active text-xl text-slate-600 dark:text-slate-400 max-w-lg leading-relaxed">
            <?= e(cfg('hero_subtitle', 'Follow every league, every match, every sport — all in one place.')) ?>
          </p>

          <div class="reveal active flex flex-wrap gap-4 pt-4">
            <a href="<?= BASE_URL ?>/leagues.php" class="bg-brand-primary hover:bg-red-600 text-white px-8 py-4 rounded-full font-bold shadow-glow transition-all hover:-translate-y-1 active:scale-95"><?= t('explore_leagues', 'Explore Leagues') ?></a>
            <a href="<?= BASE_URL ?>/fixtures.php" class="bg-white shadow-sm dark:shadow-none dark:bg-white/5 hover:bg-white/10 text-slate-900 dark:text-white border border-slate-200 dark:border-white/10 px-8 py-4 rounded-full font-bold transition-all hover:-translate-y-1 active:scale-95 backdrop-blur-sm"><?= t("live_scores", "Live Scores") ?></a>
          </div>

          <!-- Quick Stats or Chips -->
          <div class="reveal active pt-12 flex flex-wrap gap-3">
            <?php foreach (array_slice($sports, 0, 6) as $sp): ?>
              <a href="<?= BASE_URL ?>/sports.php?s=<?= e($sp['slug']) ?>" class="sport-chip">
                <span><?= e($sp['icon']) ?></span>
                <span><?= e($sp['name']) ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Right: Featured Match / Scoreboard -->
        <div class="reveal active">
          <?php if (!empty($live_fixtures)): $fm = $live_fixtures[0]; ?>
            <div class="glass-card p-1 rounded-3xl overflow-hidden shadow-2xl">
              <div class="bg-slate-50 dark:bg-brand-dark/50 p-8 rounded-[1.4rem]">
                <div class="flex justify-between items-center mb-10">
                  <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 bg-brand-primary rounded-full animate-pulse"></span>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-primary">Live Match</span>
                  </div>
                  <span class="text-xs font-medium text-slate-600 dark:text-slate-500 uppercase tracking-widest"><?= e($fm['ln']) ?></span>
                </div>
                
                <div class="grid grid-cols-3 gap-4 items-center text-center">
                  <!-- Home -->
                  <div class="space-y-4">
                    <div class="w-20 h-20 mx-auto bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded-2xl flex items-center justify-center p-3 border border-slate-200 dark:border-white/5">
                      <?php if ($fm['hl']): ?>
                        <img src="<?= UPLOAD_URL ?>logos/<?= e($fm['hl']) ?>" alt="<?= e($fm['h']) ?>" class="max-w-full max-h-full object-contain">
                      <?php else: ?>
                        <i data-lucide="shield" class="w-10 h-10 text-slate-400"></i>
                      <?php endif; ?>
                    </div>
                    <h3 class="font-display font-bold text-lg uppercase leading-tight"><?= e($fm['h']) ?></h3>
                  </div>

                  <!-- Score -->
                  <div class="space-y-2">
                    <div class="text-6xl md:text-7xl font-display font-black tracking-tighter text-slate-900 dark:text-white dark:text-glow" id="heroLiveScore">
                      <span><?= (int)$fm['home_score'] ?></span>–<span><?= (int)$fm['away_score'] ?></span>
                    </div>
                    <div class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-600 dark:text-slate-500">Live</div>
                  </div>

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

                  <!-- Away -->
                  <div class="space-y-4">
                    <div class="w-20 h-20 mx-auto bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded-2xl flex items-center justify-center p-3 border border-slate-200 dark:border-white/5">
                      <?php if ($fm['al']): ?>
                        <img src="<?= UPLOAD_URL ?>logos/<?= e($fm['al']) ?>" alt="<?= e($fm['a']) ?>" class="max-w-full max-h-full object-contain">
                      <?php else: ?>
                        <i data-lucide="shield" class="w-10 h-10 text-slate-400"></i>
                      <?php endif; ?>
                    </div>
                    <h3 class="font-display font-bold text-lg uppercase leading-tight"><?= e($fm['a']) ?></h3>
                  </div>
                </div>

                <div class="mt-12 flex justify-center">
                  <a href="<?= BASE_URL ?>/match.php?id=<?= $fm['id'] ?>" class="text-xs font-bold uppercase tracking-widest text-brand-primary hover:text-slate-900 dark:text-white transition-colors flex items-center space-x-2">
                    <span>Match Center</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                  </a>
                </div>
              </div>
            </div>
          <?php else: ?>
            <!-- Upcoming Feature Match Placeholder -->
            <div class="glass-card p-12 rounded-3xl text-center border-dashed border-slate-200 dark:border-white/10">
              <i data-lucide="calendar" class="w-12 h-12 text-slate-600 mx-auto mb-4"></i>
              <h3 class="text-xl font-display font-bold uppercase">No Live Matches</h3>
              <p class="text-sm text-slate-600 dark:text-slate-500 mt-2">Check the fixtures for upcoming games.</p>
              <a href="<?= BASE_URL ?>/fixtures.php" class="mt-6 inline-block text-brand-primary font-bold uppercase text-xs tracking-widest">View Schedule</a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══ QUICK ACTIONS GRID ════════════════════════════════════ -->
  <section class="py-24 -mt-20 relative z-20">
    <div class="container mx-auto px-4">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <?php
        $actions = [
          ['title' => 'Fixtures', 'desc' => 'Upcoming matches & schedules', 'icon' => 'calendar', 'link' => 'fixtures.php', 'color' => 'brand-primary'],
          ['title' => 'Results', 'desc' => 'Final scores & match reports', 'icon' => 'trophy', 'link' => 'results.php', 'color' => 'yellow-500'],
          ['title' => 'Standings', 'desc' => 'League tables & rankings', 'icon' => 'list-ordered', 'link' => 'leagues.php', 'color' => 'blue-500'],
          ['title' => 'Teams', 'desc' => 'Explore registered clubs', 'icon' => 'users', 'link' => 'sports.php', 'color' => 'green-500'],
        ];
        foreach ($actions as $act):
        ?>
        <a href="<?= BASE_URL ?>/<?= $act['link'] ?>" class="glass-card p-8 group overflow-hidden relative">
          <div class="absolute -right-4 -bottom-4 opacity-5 group-hover:opacity-10 transition-opacity">
            <i data-lucide="<?= $act['icon'] ?>" class="w-24 h-24"></i>
          </div>
          <div class="w-12 h-12 rounded-xl bg-white shadow-sm dark:shadow-none dark:bg-white/5 flex items-center justify-center mb-6 group-hover:bg-brand-primary/20 transition-colors">
            <i data-lucide="<?= $act['icon'] ?>" class="w-6 h-6 text-brand-primary"></i>
          </div>
          <h3 class="text-2xl font-display font-bold uppercase mb-2"><?= $act['title'] ?></h3>
          <p class="text-slate-600 dark:text-slate-400 text-sm"><?= $act['desc'] ?></p>
        </a>
        <?php endforeach; ?>

      </div>
    </div>
  </section>

  <!-- ═══ LATEST NEWS & RESULTS ═════════════════════════════════ -->
  <section class="py-24 bg-slate-50 dark:bg-brand-dark/50">
    <div class="container mx-auto px-4">
      <div class="grid lg:grid-cols-3 gap-12">
        
        <!-- Left 2 Cols: Featured News -->
        <div class="lg:col-span-2 space-y-8">
          <div class="flex items-center justify-between">
            <h2 class="text-3xl font-display font-bold uppercase tracking-tight">Latest <span class="text-brand-primary">News</span></h2>
            <a href="<?= BASE_URL ?>/news.php" class="text-sm font-bold uppercase text-slate-600 dark:text-slate-500 hover:text-slate-900 dark:text-white transition-colors"><?= t("view_all", "View All") ?></a>
          </div>

          <div class="grid md:grid-cols-2 gap-8">
            <?php foreach ($recent_news as $news): ?>
              <a href="<?= BASE_URL ?>/news.php?id=<?= $news['id'] ?>" class="group">
                <div class="aspect-video rounded-2xl bg-white shadow-sm dark:shadow-none dark:bg-white/5 overflow-hidden mb-4 border border-slate-200 dark:border-white/5 relative">
                  <?php if (!empty($news['cover_image'])): ?>
                    <img src="<?= UPLOAD_URL ?>gallery/<?= e($news['cover_image']) ?>" alt="" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                  <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center bg-slate-100 dark:bg-white/5">
                      <i data-lucide="newspaper" class="w-12 h-12 text-slate-300"></i>
                    </div>
                  <?php endif; ?>
                  <div class="absolute top-4 left-4">
                    <span class="px-2 py-1 bg-brand-primary text-white text-[10px] font-bold uppercase rounded"><?= e($news['sn']) ?></span>
                  </div>
                </div>
                <h3 class="text-xl font-bold leading-tight group-hover:text-brand-primary transition-colors text-slate-900 dark:text-white"><?= e($news['title']) ?></h3>
                <p class="text-slate-600 dark:text-slate-500 text-sm mt-2 line-clamp-2"><?= e(strip_tags($news['excerpt'] ?? $news['body'])) ?></p>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Right Col: Recent Results -->
        <div class="space-y-8">
          <div class="flex items-center justify-between">
            <h2 class="text-3xl font-display font-bold uppercase tracking-tight">Recent <span class="text-brand-primary">Results</span></h2>
          </div>
          
          <div class="space-y-4">
            <?php foreach ($popular as $res): ?>
              <a href="<?= BASE_URL ?>/match.php?id=<?= $res['id'] ?>" class="block glass-card p-4 hover:border-brand-primary/30">
                <div class="flex items-center justify-between text-[10px] uppercase font-bold text-slate-600 dark:text-slate-500 mb-3">
                  <span><?= e($res['ln']) ?></span>
                  <span><?= date('M d', strtotime($res['match_date'])) ?></span>
                </div>
                <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-3 flex-1">
                    <span class="font-bold text-sm truncate"><?= e($res['h']) ?></span>
                    <?php if ($res['hl']): ?>
                      <img src="<?= UPLOAD_URL ?>logos/<?= e($res['hl']) ?>" class="w-6 h-6 object-contain opacity-80">
                    <?php endif; ?>
                  </div>
                  <div class="px-4 font-display font-bold text-xl">
                    <?= $res['status'] === 'scheduled' ? 'vs' : (int)$res['home_score'] . '–' . (int)$res['away_score'] ?>
                  </div>
                  <div class="flex items-center justify-end space-x-3 flex-1">
                    <?php if ($res['al']): ?>
                      <img src="<?= UPLOAD_URL ?>logos/<?= e($res['al']) ?>" class="w-6 h-6 object-contain opacity-80">
                    <?php endif; ?>
                    <span class="font-bold text-sm truncate"><?= e($res['a']) ?></span>
                  </div>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

      </div>
    </div>
  </section>
</main>

<script>
  // Simple reveal observer
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('active');
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
