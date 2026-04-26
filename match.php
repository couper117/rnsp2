<?php
require_once __DIR__ . '/config.php';
$id = (int)($_GET['id'] ?? 0);
if (!$id) go(url('fixtures'));
$match = null;
if ($conn) {
  $r = mysqli_query($conn,"SELECT f.*,ht.name hname,at.name aname,ht.logo hl,at.logo al,l.name lname,l.id lid,sp.name spname,sp.icon sico FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id JOIN sports sp ON sp.id=l.sport_id WHERE f.id=$id LIMIT 1");
  if ($r) $match = mysqli_fetch_assoc($r);
}
if (!$match) go(url('fixtures'));
$is_live = ($match['status'] === 'live');
$page_title = e($match['hname']) . ' vs ' . e($match['aname']) . ' — RNSP';
$events = []; $lineups_h = []; $lineups_a = [];
if ($conn) {
  $r = mysqli_query($conn,"SELECT me.*,p.full_name pname FROM match_events me LEFT JOIN players p ON p.id=me.player_id WHERE me.fixture_id=$id ORDER BY me.minute ASC,me.id ASC");
  if ($r) while ($row = mysqli_fetch_assoc($r)) $events[] = $row;
  $r = mysqli_query($conn,"SELECT li.*,p.full_name pname FROM lineups li JOIN players p ON p.id=li.player_id WHERE li.fixture_id=$id AND li.team_id=".(int)$match['home_team_id']." ORDER BY li.is_starter DESC,li.jersey_no");
  if ($r) while ($row = mysqli_fetch_assoc($r)) $lineups_h[] = $row;
  $r = mysqli_query($conn,"SELECT li.*,p.full_name pname FROM lineups li JOIN players p ON p.id=li.player_id WHERE li.fixture_id=$id AND li.team_id=".(int)$match['away_team_id']." ORDER BY li.is_starter DESC,li.jersey_no");
  if ($r) while ($row = mysqli_fetch_assoc($r)) $lineups_a[] = $row;
}
$event_icons = ['goal'=>'<i data-lucide="goal" class="w-4 h-4"></i>','own_goal'=>'<i data-lucide="x-circle" class="w-4 h-4 text-red-500"></i>','penalty'=>'<i data-lucide="target" class="w-4 h-4"></i>','red_card'=>'<div class="w-3 h-4 bg-red-500 rounded-sm"></div>','yellow_card'=>'<div class="w-3 h-4 bg-yellow-400 rounded-sm"></div>','substitution'=>'<i data-lucide="arrow-left-right" class="w-4 h-4"></i>','injury'=>'<i data-lucide="bandage" class="w-4 h-4 text-red-400"></i>','var'=>'<i data-lucide="monitor-play" class="w-4 h-4"></i>','kickoff'=>'<i data-lucide="play" class="w-4 h-4"></i>','halftime'=>'<i data-lucide="pause" class="w-4 h-4"></i>','fulltime'=>'<i data-lucide="flag" class="w-4 h-4"></i>'];
include __DIR__.'/includes/header.php';
?>

<main class="bg-slate-50 dark:bg-brand-dark min-h-screen">
  <div class="bg-white shadow-sm dark:shadow-none dark:bg-white/5 py-4 border-b border-slate-200 dark:border-white/5">
    <div class="container mx-auto px-4">
      <nav class="flex items-center space-x-2 text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
        <a href="<?= e(url('index')) ?>" class="hover:text-slate-900 dark:hover:text-white transition-colors"><?= t('home', 'Home') ?></a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <a href="<?= e(url('leagues')) ?>" class="hover:text-slate-900 dark:hover:text-white transition-colors"><?= t('leagues', 'Leagues') ?></a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <a href="<?= e(url('league')) ?>?id=<?= $match['lid'] ?>" class="hover:text-slate-900 dark:hover:text-white transition-colors"><?= e($match['lname']) ?></a>
      </nav>
    </div>
  </div>

  <section class="py-16 relative overflow-hidden">
    <div class="absolute inset-0 bg-brand-primary/5 blur-[100px] -z-10"></div>
    <div class="container mx-auto px-4 text-center">
      <div class="mb-8 flex flex-col items-center space-y-4">
        <div class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-400">
          <span><?= e($match['sico']) ?> <?= e($match['spname']) ?></span>
          <span>·</span>
          <span><?= e($match['lname']) ?></span>
        </div>
        <?php if ($is_live): ?>
          <span class="inline-flex items-center space-x-2 px-3 py-1 bg-brand-primary text-white text-[10px] font-bold uppercase rounded animate-pulse">
            <span class="w-2 h-2 bg-white rounded-full"></span>
            <span><?= t('live_match', 'Live Match') ?></span>
          </span>
        <?php else: ?>
          <span class="px-3 py-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-400 text-[10px] font-bold uppercase rounded"><?= ucfirst($match['status']) ?></span>
        <?php endif; ?>
      </div>

      <div class="flex flex-col md:flex-row items-center justify-center gap-8 md:gap-24">
        <div class="flex-1 flex flex-col items-center space-y-6">
          <div class="w-32 h-32 md:w-44 md:h-44 bg-white shadow dark:shadow-none dark:bg-white/5 rounded-3xl p-6 flex items-center justify-center border border-slate-200 dark:border-white/5 shadow-2xl transition-transform hover:scale-105">
            <?php if ($match['hl']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($match['hl']) ?>" class="max-w-full max-h-full object-contain"><?php else: ?><i data-lucide="shield" class="w-12 h-12 text-slate-400"></i><?php endif; ?>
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
            <?= $match['status'] === 'completed' ? t('completed','Full Time') : ($match['status'] === 'live' ? t('ongoing','In Progress') : date('H:i', strtotime($match['match_date']))) ?>
          </div>
        </div>

        <div class="flex-1 flex flex-col items-center space-y-6">
          <div class="w-32 h-32 md:w-44 md:h-44 bg-white shadow dark:shadow-none dark:bg-white/5 rounded-3xl p-6 flex items-center justify-center border border-slate-200 dark:border-white/5 shadow-2xl transition-transform hover:scale-105">
            <?php if ($match['al']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($match['al']) ?>" class="max-w-full max-h-full object-contain"><?php else: ?><i data-lucide="shield" class="w-12 h-12 text-slate-400"></i><?php endif; ?>
          </div>
          <h2 class="text-3xl md:text-5xl font-display font-bold uppercase tracking-tighter leading-none text-slate-900 dark:text-white"><?= e($match['aname']) ?></h2>
        </div>
      </div>

      <div class="mt-12 text-sm text-slate-600 dark:text-slate-500 font-medium">
        <div class="flex items-center justify-center space-x-4">
          <span class="flex items-center space-x-2"><i data-lucide="calendar" class="w-4 h-4"></i> <span><?= date('D d M Y', strtotime($match['match_date'])) ?></span></span>
          <span class="flex items-center space-x-2"><i data-lucide="map-pin" class="w-4 h-4"></i> <span><?= e($match['venue'] ?: 'TBD') ?></span></span>
        </div>
      </div>
    </div>
  </section>

  <section class="pb-24">
    <div class="container mx-auto px-4">
      <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
          <div class="flex items-center space-x-4 mb-8">
            <h3 class="text-2xl font-display font-bold uppercase tracking-tight text-slate-900 dark:text-white"><?= t('match_timeline', 'Match Timeline') ?></h3>
            <div class="h-px flex-1 bg-slate-200 dark:bg-white/10"></div>
          </div>
          <div id="eventsContainer">
            <?php if (empty($events)): ?>
              <div class="glass-card p-12 text-center rounded-2xl">
                <p class="text-slate-600 dark:text-slate-500 text-sm"><?= t('waiting_for_events', 'Waiting for match events...') ?></p>
              </div>
            <?php else: ?>
              <div class="space-y-4">
                <?php foreach ($events as $ev): ?>
                  <div class="glass-card p-6 rounded-2xl flex items-center space-x-6 relative overflow-hidden group">
                    <div class="text-xl font-display font-black text-brand-primary w-12"><?= $ev['minute'] ?>'</div>
                    <div class="w-10 h-10 rounded-xl bg-white shadow-sm dark:shadow-none dark:bg-white/5 flex items-center justify-center text-xl">
                      <?= $event_icons[$ev['event_type']] ?? '•' ?>
                    </div>
                    <div class="flex-1">
                      <div class="font-bold text-sm uppercase group-hover:text-slate-900 dark:group-hover:text-white transition-colors text-slate-900 dark:text-white"><?= e($ev['pname'] ?? ucfirst(str_replace('_',' ',$ev['event_type']))) ?></div>
                      <?php if ($ev['description']): ?><p class="text-xs text-slate-600 dark:text-slate-500 mt-1"><?= e($ev['description']) ?></p><?php endif; ?>
                    </div>
                    <div class="absolute right-0 top-0 h-full w-1 bg-brand-primary/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <div class="space-y-8">
          <div class="flex items-center space-x-4 mb-4">
            <h3 class="text-2xl font-display font-bold uppercase tracking-tight text-slate-900 dark:text-white"><?= t('lineups', 'Lineups') ?></h3>
          </div>
          <div class="glass-card rounded-3xl overflow-hidden border border-slate-200 dark:border-white/5 shadow-2xl">
            <div class="grid grid-cols-2 bg-white shadow-sm dark:shadow-none dark:bg-white/5" x-data="{ side: 'home' }">
              <button @click="side = 'home'" :class="side === 'home' ? 'bg-slate-100 dark:bg-white/5 text-slate-900 dark:text-white' : 'text-slate-600 dark:text-slate-500'" class="p-4 text-xs font-bold uppercase tracking-widest transition-all">
                <?= e($match['hname']) ?>
              </button>
              <button @click="side = 'away'" :class="side === 'away' ? 'bg-slate-100 dark:bg-white/5 text-slate-900 dark:text-white' : 'text-slate-600 dark:text-slate-500'" class="p-4 text-xs font-bold uppercase tracking-widest transition-all">
                <?= e($match['aname']) ?>
              </button>
              <div x-show="side === 'home'" class="col-span-2 p-6 space-y-2">
                <?php foreach ($lineups_h as $pl): ?>
                  <div class="flex items-center space-x-4 p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-white/5 transition-colors">
                    <span class="w-8 font-display font-bold text-brand-primary"><?= $pl['jersey_no'] ?></span>
                    <span class="text-sm font-bold uppercase text-slate-900 dark:text-white"><?= e($pl['pname']) ?></span>
                    <?php if ($pl['is_captain']): ?><span class="px-1.5 py-0.5 bg-yellow-500/10 text-yellow-600 dark:text-yellow-500 text-[8px] font-bold rounded">C</span><?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>
              <div x-show="side === 'away'" x-cloak class="col-span-2 p-6 space-y-2">
                <?php foreach ($lineups_a as $pl): ?>
                  <div class="flex items-center space-x-4 p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-white/5 transition-colors">
                    <span class="w-8 font-display font-bold text-brand-primary"><?= $pl['jersey_no'] ?></span>
                    <span class="text-sm font-bold uppercase text-slate-900 dark:text-white"><?= e($pl['pname']) ?></span>
                    <?php if ($pl['is_captain']): ?><span class="px-1.5 py-0.5 bg-yellow-500/10 text-yellow-600 dark:text-yellow-500 text-[8px] font-bold rounded">C</span><?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php if ($is_live): ?>
<script>
let lastEventCount = <?= count($events) ?>;
const eventIcons = <?= json_encode($event_icons) ?>;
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
      if (d.events && d.events.length > lastEventCount) {
        const container = document.getElementById('eventsContainer');
        if (container) {
          let html = '<div class="space-y-4">';
          d.events.forEach(ev => {
            const icon = eventIcons[ev.event_type] || '•';
            html += `<div class="glass-card p-6 rounded-2xl flex items-center space-x-6 relative overflow-hidden group reveal active">
                <div class="text-xl font-display font-black text-brand-primary w-12">${ev.minute}'</div>
                <div class="w-10 h-10 rounded-xl bg-white shadow dark:shadow-none dark:bg-white/5 flex items-center justify-center text-xl">${icon}</div>
                <div class="flex-1">
                  <div class="font-bold text-sm uppercase group-hover:text-slate-900 dark:group-hover:text-white transition-colors text-slate-900 dark:text-white">${ev.pname || ev.event_type}</div>
                  ${ev.description ? `<p class="text-xs text-slate-600 dark:text-slate-500 mt-1">${ev.description}</p>` : ''}
                </div>
                <div class="absolute right-0 top-0 h-full w-1 bg-brand-primary/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
              </div>`;
          });
          html += '</div>';
          container.innerHTML = html;
          lastEventCount = d.events.length;
          if (typeof lucide !== 'undefined') lucide.createIcons();
        }
      }
    }
  } catch(e) {}
}, 10000);
</script>
<?php endif; ?>

<?php include __DIR__.'/includes/footer.php'; ?>