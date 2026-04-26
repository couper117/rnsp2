<?php require_once __DIR__ . '/config.php'; $page_title='Results';
$res=[]; if($conn){$r=mysqli_query($conn,"SELECT f.*,hs.name hn,hs.short_name hs2,as2.name an,as2.short_name as3,r.home_score,r.away_score,r.winner_team_id,sp.name sport FROM fixtures f JOIN teams ht ON f.home_team_id=ht.id JOIN schools hs ON ht.school_id=hs.id JOIN teams at2 ON f.away_team_id=at2.id JOIN schools as2 ON at2.school_id=as2.id JOIN sports sp ON ht.sport_id=sp.id JOIN results r ON f.id=r.fixture_id WHERE f.status='completed' ORDER BY f.match_date DESC"); while($r&&$row=mysqli_fetch_assoc($r)) $res[]=$row;}
include __DIR__ . '/includes/header.php';?>

<main class="py-12 bg-slate-50 dark:bg-brand-dark min-h-screen">
  <div class="container mx-auto px-4 mb-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div>
        <div class="text-brand-primary font-bold uppercase tracking-widest text-xs mb-2">Match History</div>
        <h1 class="text-5xl font-display font-bold uppercase tracking-tighter">Match <span class="text-brand-primary">Results</span></h1>
      </div>
      <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
        <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:text-white transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-300">Results</span>
      </nav>
    </div>
  </div>

  <section class="container mx-auto px-4">
    <?php if(empty($res)):?>
      <div class="glass-card p-24 text-center rounded-3xl border-dashed border-slate-200 dark:border-white/10">
        <i data-lucide="award" class="w-12 h-12 text-slate-600 mx-auto mb-4 opacity-50"></i>
        <h3 class="text-xl font-display font-bold uppercase">No Results Recorded</h3>
        <p class="text-slate-600 dark:text-slate-500 mt-2">Completed matches will appear here with final scores.</p>
      </div>
    <?php else:?>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <?php foreach($res as $f): 
          $hw=($f['winner_team_id']==$f['home_team_id']); 
          $aw=($f['winner_team_id']==$f['away_team_id']);
          $draw=($f['home_score'] == $f['away_score']);
        ?>
          <a href="match.php?id=<?= $f['id'] ?>" class="glass-card p-8 rounded-3xl group relative overflow-hidden transition-all border-l-4 <?= $draw ? 'border-l-slate-500' : ($hw ? 'border-l-green-500' : 'border-l-brand-primary') ?>">
            <div class="flex justify-between items-center mb-10">
              <span class="px-3 py-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-600 dark:text-slate-400 rounded"><?=e($f['sport'])?></span>
              <div class="flex items-center space-x-2 text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
                <i data-lucide="calendar" class="w-3 h-3"></i>
                <span><?= date('d M Y', strtotime($f['match_date'])) ?></span>
              </div>
            </div>

            <div class="flex items-center justify-between gap-4">
              <!-- Home -->
              <div class="flex-1 flex flex-col items-center space-y-4 text-center">
                <div class="w-16 h-16 rounded-2xl <?= $hw ? 'bg-green-500/10 text-green-500' : 'bg-white shadow-sm dark:shadow-none dark:bg-white/5 text-slate-600 dark:text-slate-500' ?> flex items-center justify-center font-display font-black text-xl transition-colors">
                  
                </div>
                <h3 class="font-display font-bold text-lg uppercase tracking-tight leading-tight <?= $hw ? 'text-slate-900 dark:text-white' : 'text-slate-600 dark:text-slate-400' ?>"><?=e($f['hs2']??$f['hn'])?></h3>
              </div>

              <!-- Score -->
              <div class="flex flex-col items-center space-y-2 px-6">
                <div class="text-5xl font-display font-black tracking-tighter text-slate-900 dark:text-white whitespace-nowrap">
                  <span class="<?= $hw ? 'text-green-500' : '' ?>"><?= $f['home_score'] ?></span>
                  <span class="text-slate-700 mx-1">:</span>
                  <span class="<?= $aw ? 'text-green-500' : '' ?>"><?= $f['away_score'] ?></span>
                </div>
                <span class="px-2 py-0.5 bg-white shadow-sm dark:shadow-none dark:bg-white/5 text-slate-600 dark:text-slate-500 text-[8px] font-bold uppercase rounded">Final</span>
              </div>

              <!-- Away -->
              <div class="flex-1 flex flex-col items-center space-y-4 text-center">
                <div class="w-16 h-16 rounded-2xl <?= $aw ? 'bg-green-500/10 text-green-500' : 'bg-white shadow-sm dark:shadow-none dark:bg-white/5 text-slate-600 dark:text-slate-500' ?> flex items-center justify-center font-display font-black text-xl transition-colors">
                  
                </div>
                <h3 class="font-display font-bold text-lg uppercase tracking-tight leading-tight <?= $aw ? 'text-slate-900 dark:text-white' : 'text-slate-600 dark:text-slate-400' ?>"><?=e($f['as3']??$f['an'])?></h3>
              </div>
            </div>

            <!-- Winner Indicator -->
            <?php if(!$draw): ?>
              <div class="absolute top-1/2 -translate-y-1/2 <?= $hw ? 'left-4' : 'right-4' ?> opacity-10 pointer-events-none">
                <i data-lucide="trophy" class="w-24 h-24 text-green-500"></i>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif;?>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php';?>
