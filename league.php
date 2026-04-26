<?php
require_once __DIR__ . '/config.php';
$id = (int)($_GET['id'] ?? 0);
if (!$id) go(BASE_URL.'/leagues.php');
$league = $sport = null;
if ($conn) {
  $r = mysqli_query($conn,"SELECT l.*,s.name sname,s.icon sicon FROM leagues l JOIN sports s ON s.id=l.sport_id WHERE l.id=$id LIMIT 1");
  if ($r) $league = mysqli_fetch_assoc($r);
}
if (!$league) go(BASE_URL.'/leagues.php');
$page_title = e($league['name']) . ' — RNSP';

// Teams in this league
$teams = [];
$r = mysqli_query($conn,"SELECT t.* FROM teams t JOIN league_teams lt ON lt.team_id=t.id WHERE lt.league_id=$id AND t.active=1 ORDER BY t.name");
if ($r) while ($row = mysqli_fetch_assoc($r)) $teams[] = $row;

// Standings
$standings = [];
$r = mysqli_query($conn,"SELECT st.*,t.name tname,t.logo tlogo FROM standings st JOIN teams t ON t.id=st.team_id WHERE st.league_id=$id ORDER BY st.points DESC,st.goal_diff DESC,st.goals_for DESC");
if ($r) while ($row = mysqli_fetch_assoc($r)) $standings[] = $row;

// Fixtures
$fixtures = $results = [];
$r = mysqli_query($conn,"SELECT f.*,ht.name hname,at.name aname,ht.logo hl,at.logo al FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id WHERE f.league_id=$id AND f.status IN('scheduled','live') ORDER BY f.match_date ASC LIMIT 10");
if ($r) while ($row = mysqli_fetch_assoc($r)) $fixtures[] = $row;
$r = mysqli_query($conn,"SELECT f.*,ht.name hname,at.name aname,ht.logo hl,at.logo al FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id WHERE f.league_id=$id AND f.status='completed' ORDER BY f.match_date DESC LIMIT 10");
if ($r) while ($row = mysqli_fetch_assoc($r)) $results[] = $row;

// Top scorers
$scorers = [];
$r = mysqli_query($conn,"SELECT ts.*,p.full_name pname,p.photo pphoto,t.name tname FROM top_scorers ts JOIN players p ON p.id=ts.player_id JOIN teams t ON t.id=ts.team_id WHERE ts.league_id=$id ORDER BY ts.goals DESC LIMIT 10");
if ($r) while ($row = mysqli_fetch_assoc($r)) $scorers[] = $row;

include __DIR__.'/includes/header.php';
?>

<main class="bg-slate-50 dark:bg-brand-dark min-h-screen" x-data="{ tab: 'standings' }">
  <!-- Page Banner -->
  <div class="relative py-24 overflow-hidden">
    <div class="absolute inset-0 bg-brand-primary/10 blur-[120px] -z-10"></div>
    <div class="container mx-auto px-4 relative">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-8">
        <div class="space-y-4">
          <div class="flex items-center space-x-2 text-brand-primary text-xs font-bold uppercase tracking-[0.2em]">
            <span><?= e($league['sicon']) ?></span>
            <span><?= e($league['sname']) ?></span>
          </div>
          <h1 class="text-6xl md:text-8xl font-display font-bold uppercase tracking-tighter leading-none"><?= e($league['name']) ?></h1>
          <div class="flex flex-wrap gap-3 pt-2">
            <span class="px-3 py-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded text-xs font-bold uppercase text-slate-600 dark:text-slate-400"><?= e($league['season']) ?></span>
            <span class="px-3 py-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded text-xs font-bold uppercase text-slate-600 dark:text-slate-400"><?= ucfirst($league['gender']) ?></span>
            <span class="px-3 py-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded text-xs font-bold uppercase text-slate-600 dark:text-slate-400"><?= ucfirst($league['level']) ?></span>
          </div>
        </div>
        <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
          <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:text-white">Home</a>
          <i data-lucide="chevron-right" class="w-3 h-3"></i>
          <a href="leagues.php" class="hover:text-slate-900 dark:text-white">Leagues</a>
          <i data-lucide="chevron-right" class="w-3 h-3"></i>
          <span class="text-slate-300"><?= e($league['name']) ?></span>
        </nav>
      </div>
    </div>
  </div>

  <section class="pb-24">
    <div class="container mx-auto px-4">
      <!-- Tabs -->
      <div class="flex items-center space-x-1 p-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded-full mb-12 overflow-x-auto no-scrollbar max-w-fit mx-auto backdrop-blur-md border border-slate-200 dark:border-white/10">
        <?php foreach (['standings' => 'Standings', 'fixtures' => 'Fixtures', 'results' => 'Results', 'teams' => 'Teams', 'scorers' => 'Top Scorers'] as $val => $label): ?>
          <button @click="tab = '<?= $val ?>'" :class="tab === '<?= $val ?>' ? 'bg-brand-primary text-white shadow-lg' : 'text-slate-600 dark:text-slate-400 hover:text-white'" class="px-8 py-3 rounded-full text-sm font-bold transition-all whitespace-nowrap">
            <?= $label ?>
          </button>
        <?php endforeach; ?>
      </div>

      <!-- STANDINGS PANEL -->
      <div x-show="tab === 'standings'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
        <?php if (empty($standings)): ?>
          <p class="text-center text-slate-600 dark:text-slate-500 py-12">No standings data available.</p>
        <?php else: ?>
          <div class="glass-card rounded-3xl overflow-hidden overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-white shadow-sm dark:shadow-none dark:bg-white/5 text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
                  <th class="p-6">#</th>
                  <th class="p-6">Team</th>
                  <th class="p-6 text-center">P</th>
                  <th class="p-6 text-center">W</th>
                  <th class="p-6 text-center">D</th>
                  <th class="p-6 text-center">L</th>
                  <th class="p-6 text-center">GD</th>
                  <th class="p-6 text-center text-slate-900 dark:text-white">Pts</th>
                  <th class="p-6">Last 5</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-white/5">
                <?php foreach ($standings as $i => $s): ?>
                  <tr class="hover:bg-white shadow-sm dark:shadow-none dark:bg-white/5 transition-colors group">
                    <td class="p-6 font-display font-bold text-lg text-slate-600 group-hover:text-brand-primary"><?= $i+1 ?></td>
                    <td class="p-6">
                      <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded p-1.5 flex items-center justify-center">
                          <?php if ($s['tlogo']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($s['tlogo']) ?>" class="max-w-full max-h-full object-contain"><?php endif; ?>
                        </div>
                        <span class="font-bold text-sm uppercase"><?= e($s['tname']) ?></span>
                      </div>
                    </td>
                    <td class="p-6 text-center text-sm font-medium"><?= $s['played'] ?></td>
                    <td class="p-6 text-center text-sm font-medium"><?= $s['won'] ?></td>
                    <td class="p-6 text-center text-sm font-medium"><?= $s['drawn'] ?></td>
                    <td class="p-6 text-center text-sm font-medium"><?= $s['lost'] ?></td>
                    <td class="p-6 text-center text-sm font-medium <?= $s['goal_diff'] > 0 ? 'text-green-500' : ($s['goal_diff'] < 0 ? 'text-brand-primary' : 'text-slate-600 dark:text-slate-500') ?>">
                      <?= $s['goal_diff'] > 0 ? '+' : '' ?><?= $s['goal_diff'] ?>
                    </td>
                    <td class="p-6 text-center text-xl font-display font-bold text-slate-900 dark:text-white"><?= $s['points'] ?></td>
                    <td class="p-6">
                      <div class="flex space-x-1">
                        <?php foreach (str_split($s['form'] ?? '') as $f): ?>
                          <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold uppercase <?= $f === 'W' ? 'bg-green-500 text-white' : ($f === 'L' ? 'bg-brand-primary text-white' : 'bg-slate-500 text-white') ?>"><?= $f ?></span>
                        <?php endforeach; ?>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

      <!-- FIXTURES PANEL -->
      <div x-show="tab === 'fixtures'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto">
          <?php foreach ($fixtures as $f): ?>
            <a href="match.php?id=<?= $f['id'] ?>" class="glass-card p-6 rounded-2xl group">
              <div class="flex justify-between items-center mb-6 text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
                <span><?= date('D, d M Y', strtotime($f['match_date'])) ?></span>
                <span><?= date('H:i', strtotime($f['match_date'])) ?></span>
              </div>
              <div class="flex items-center justify-between gap-4">
                <div class="flex-1 flex flex-col items-center space-y-2 text-center">
                  <div class="w-12 h-12 bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded-xl p-2 flex items-center justify-center">
                    <?php if ($f['hl']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($f['hl']) ?>" class="max-w-full max-h-full object-contain"><?php endif; ?>
                  </div>
                  <span class="text-xs font-bold uppercase leading-tight"><?= e($f['hname']) ?></span>
                </div>
                <div class="text-2xl font-display font-black text-slate-700 italic group-hover:text-brand-primary transition-colors uppercase tracking-widest px-4">VS</div>
                <div class="flex-1 flex flex-col items-center space-y-2 text-center">
                  <div class="w-12 h-12 bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded-xl p-2 flex items-center justify-center">
                    <?php if ($f['al']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($f['al']) ?>" class="max-w-full max-h-full object-contain"><?php endif; ?>
                  </div>
                  <span class="text-xs font-bold uppercase leading-tight"><?= e($f['aname']) ?></span>
                </div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- RESULTS PANEL -->
      <div x-show="tab === 'results'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto">
          <?php foreach ($results as $f): ?>
            <a href="match.php?id=<?= $f['id'] ?>" class="glass-card p-6 rounded-2xl group border-l-4 border-l-brand-primary">
              <div class="flex justify-between items-center mb-6 text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
                <span><?= date('D, d M Y', strtotime($f['match_date'])) ?></span>
                <span class="bg-white shadow-sm dark:shadow-none dark:bg-white/5 px-2 py-0.5 rounded">FT</span>
              </div>
              <div class="flex items-center justify-between gap-4">
                <div class="flex-1 flex items-center space-x-4">
                  <div class="w-10 h-10 bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded-lg p-2 flex items-center justify-center">
                    <?php if ($f['hl']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($f['hl']) ?>" class="max-w-full max-h-full object-contain"><?php endif; ?>
                  </div>
                  <span class="text-sm font-bold uppercase truncate"><?= e($f['hname']) ?></span>
                </div>
                <div class="px-6 py-2 bg-slate-50 dark:bg-brand-dark/50 rounded-xl font-display font-bold text-2xl group-hover:text-brand-primary transition-colors">
                  <?= (int)$f['home_score'] ?>–<?= (int)$f['away_score'] ?>
                </div>
                <div class="flex-1 flex items-center justify-end space-x-4">
                  <span class="text-sm font-bold uppercase truncate"><?= e($f['aname']) ?></span>
                  <div class="w-10 h-10 bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded-lg p-2 flex items-center justify-center">
                    <?php if ($f['al']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($f['al']) ?>" class="max-w-full max-h-full object-contain"><?php endif; ?>
                  </div>
                </div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- TEAMS PANEL -->
      <div x-show="tab === 'teams'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
          <?php foreach ($teams as $t): ?>
            <a href="team.php?id=<?= $t['id'] ?>" class="glass-card p-6 rounded-3xl text-center group">
              <div class="w-20 h-20 mx-auto bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded-2xl p-4 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <?php if ($t['logo']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($t['logo']) ?>" class="max-w-full max-h-full object-contain"><?php else: ?><i data-lucide="trophy" class="w-8 h-8 text-brand-primary"></i><?php endif; ?>
              </div>
              <h4 class="font-display font-bold text-lg uppercase leading-tight mb-1"><?= e($t['name']) ?></h4>
              <p class="text-[10px] text-slate-600 dark:text-slate-500 uppercase tracking-widest"><?= e($t['city'] ?? 'Rwanda') ?></p>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- SCORERS PANEL -->
      <div x-show="tab === 'scorers'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="max-w-4xl mx-auto glass-card rounded-3xl overflow-hidden">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-white shadow-sm dark:shadow-none dark:bg-white/5 text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
                <th class="p-6">#</th>
                <th class="p-6">Player</th>
                <th class="p-6">Club</th>
                <th class="p-6 text-center text-slate-900 dark:text-white">Goals</th>
                <th class="p-6 text-center">Assists</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
              <?php foreach ($scorers as $i => $sc): ?>
                <tr class="hover:bg-white shadow-sm dark:shadow-none dark:bg-white/5 transition-colors group">
                  <td class="p-6 font-display font-bold text-lg text-slate-600"><?= $i+1 ?></td>
                  <td class="p-6">
                    <div class="flex items-center space-x-4">
                      <div class="w-10 h-10 bg-white shadow-sm dark:shadow-none dark:bg-white/5 rounded-full overflow-hidden flex items-center justify-center border border-slate-200 dark:border-white/5">
                        <?php if ($sc['pphoto']): ?><img src="<?= UPLOAD_URL ?>players/<?= e($sc['pphoto']) ?>" class="w-full h-full object-cover"><?php else: ?><?php endif; ?>
                      </div>
                      <span class="font-bold text-sm uppercase group-hover:text-brand-primary transition-colors"><?= e($sc['pname']) ?></span>
                    </div>
                  </td>
                  <td class="p-6 text-xs text-slate-600 dark:text-slate-500 font-bold uppercase tracking-widest"><?= e($sc['tname']) ?></td>
                  <td class="p-6 text-center text-2xl font-display font-black text-slate-900 dark:text-white"><?= $sc['goals'] ?></td>
                  <td class="p-6 text-center text-sm font-medium text-slate-600 dark:text-slate-500"><?= $sc['assists'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>
</main>

<?php include __DIR__.'/includes/footer.php'; ?>
