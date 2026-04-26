<?php
require_once __DIR__ . '/config.php';
$id = (int)($_GET['id'] ?? 0);
if (!$id) go(BASE_URL.'/fixtures.php');
$match = null;
if ($conn) {
  $r = mysqli_query($conn,"SELECT f.*,hs.name hname,hs.logo hl,as2.name aname,as2.logo al,s.name sname,s.icon sico 
    FROM fixtures f 
    JOIN teams ht ON ht.id=f.home_team_id JOIN schools hs ON hs.id=ht.school_id
    JOIN teams at ON at.id=f.away_team_id JOIN schools as2 ON as2.id=at.school_id
    JOIN sports s ON s.id=ht.sport_id 
    WHERE f.id=$id LIMIT 1");
  if ($r) $match = mysqli_fetch_assoc($r);
}
if (!$match) go(BASE_URL.'/fixtures.php');
$is_live = ($match['status'] === 'live' || $match['status'] === 'ongoing');
$page_title = e($match['hname']) . ' vs ' . e($match['aname']) . ' — Kagame Cup';

$event_icons = ['goal'=>'<i data-lucide="goal" class="w-4 h-4"></i>','own_goal'=>'<i data-lucide="x-circle" class="w-4 h-4 text-red-500"></i>','penalty'=>'<i data-lucide="target" class="w-4 h-4"></i>','red_card'=>'<div class="w-3 h-4 bg-red-500 rounded-sm"></div>','yellow_card'=>'<div class="w-3 h-4 bg-yellow-400 rounded-sm"></div>','substitution'=>'<i data-lucide="arrow-left-right" class="w-4 h-4"></i>','injury'=>'<i data-lucide="bandage" class="w-4 h-4 text-red-400"></i>','var'=>'<i data-lucide="monitor-play" class="w-4 h-4"></i>','kickoff'=>'<i data-lucide="play" class="w-4 h-4"></i>','halftime'=>'<i data-lucide="pause" class="w-4 h-4"></i>','fulltime'=>'<i data-lucide="flag" class="w-4 h-4"></i>'];
include __DIR__.'/includes/header.php';
?>

<main class="bg-slate-50 dark:bg-brand-dark min-h-screen">
  <div class="bg-white shadow-sm dark:shadow-none dark:bg-white/5 py-4 border-b border-slate-200 dark:border-white/5">
    <div class="container mx-auto px-4">
      <nav class="flex items-center space-x-2 text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
        <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:hover:text-white transition-colors"><?= t('home', 'Home') ?></a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <a href="fixtures.php" class="hover:text-slate-900 dark:hover:text-white transition-colors"><?= t('fixtures', 'Fixtures') ?></a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-900 dark:text-white"><?= e($match['hname']) ?> vs <?= e($match['aname']) ?></span>
      </nav>
    </div>
  </div>

  <section class="py-16 relative overflow-hidden">
    <div class="absolute inset-0 bg-brand-primary/5 blur-[100px] -z-10"></div>
    <div class="container mx-auto px-4 text-center">
      <div class="mb-8 flex flex-col items-center space-y-4">
        <div class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-400">
          <span><?= e($match['sico']) ?> <?= e($match['sname']) ?></span>
          <span>·</span>
          <span>Amashuri Kagame Cup</span>
        </div>
        <?php if ($is_live): ?>
          <span class="inline-flex items-center space-x-2 px-3 py-1 bg-brand-primary text-white text-[10px] font-bold uppercase rounded animate-pulse">
            <span class="w-2 h-2 bg-white rounded-full"></span>
            <span><?= t('live_match', 'Live Match') ?></span>
          </span>
        <?php else: ?>
          <span class="px-3 py-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-400 text-[10px] font-bold uppercase rounded"><?= t($match['status'], ucfirst($match['status'])) ?></span>
        <?php endif; ?>
      </div>

      <div class="flex flex-col md:flex-row items-center justify-center gap-8 md:gap-24">
        <div class="flex-1 flex flex-col items-center space-y-6">
          <div class="w-32 h-32 md:w-44 md:h-44 bg-white shadow dark:shadow-none dark:bg-white/5 rounded-3xl p-6 flex items-center justify-center border border-slate-200 dark:border-white/5 shadow-2xl transition-transform hover:scale-105">
            <?php if ($match['hl']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($match['hl']) ?>" class="max-w-full max-h-full object-contain"><?php else: ?><i data-lucide="school" class="w-12 h-12 text-slate-400"></i><?php endif; ?>
          </div>
          <h2 class="text-3xl md:text-5xl font-display font-bold uppercase tracking-tighter leading-none text-slate-900 dark:text-white"><?= e($match['hname']) ?></h2>
        </div>

        <div class="flex flex-col items-center space-y-4 py-8">
          <div class="text-7xl md:text-9xl font-display font-black tracking-tighter text-slate-900 dark:text-white dark:text-glow flex items-center space-x-4" id="liveScore">
            <span><?= $match['status'] === 'scheduled' ? '–' : (int)$match['home_score'] ?></span>
            <span class="text-slate-300 dark:text-slate-700 italic">:</span>
            <span><?= $match['status'] === 'scheduled' ? '–' : (int)$match['away_score'] ?></span>
          </div>
          <div class="text-xs font-bold uppercase tracking-[0.3em] text-slate-600 dark:text-slate-500">
            <?= $match['status'] === 'completed' ? 'Full Time' : ($is_live ? 'In Progress' : date('H:i', strtotime($match['match_date']))) ?>
          </div>
        </div>

        <div class="flex-1 flex flex-col items-center space-y-6">
          <div class="w-32 h-32 md:w-44 md:h-44 bg-white shadow dark:shadow-none dark:bg-white/5 rounded-3xl p-6 flex items-center justify-center border border-slate-200 dark:border-white/5 shadow-2xl transition-transform hover:scale-105">
            <?php if ($match['al']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($match['al']) ?>" class="max-w-full max-h-full object-contain"><?php else: ?><i data-lucide="school" class="w-12 h-12 text-slate-400"></i><?php endif; ?>
          </div>
          <h2 class="text-3xl md:text-5xl font-display font-bold uppercase tracking-tighter leading-none text-slate-900 dark:text-white"><?= e($match['aname']) ?></h2>
        </div>
      </div>

      <div class="mt-12 text-sm text-slate-600 dark:text-slate-500 font-medium">
        <div class="flex items-center justify-center space-x-4">
          <span class="flex items-center space-x-2"><i data-lucide="calendar" class="w-4 h-4"></i> <span><?= date('D d M Y', strtotime($match['match_date'])) ?></span></span>
          <span class="flex items-center space-x-2"><i data-lucide="map-pin" class="w-4 h-4"></i> <span><?= e($match['venue'] ?: 'Arena Kigali') ?></span></span>
        </div>
      </div>
    </div>
  </section>
</main>

<?php if ($is_live): ?>
<script>
setInterval(async()=>{
  try {
    const r=await fetch('<?= BASE_URL ?>/api/live.php?fixture=<?= $id ?>');
    const d=await r.json();
    if(d.home_score!==undefined) {
      const el = document.getElementById('liveScore');
      if (el) {
        el.children[0].textContent = d.home_score;
        el.children[2].textContent = d.away_score;
      }
    }
  } catch(e) {}
}, 10000);
</script>
<?php endif; ?>

<?php include __DIR__.'/includes/footer.php'; ?>