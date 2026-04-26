<?php require_once __DIR__ . '/config.php'; $page_title='Fixtures';
$sf=(int)($_GET['sport']??0); $st=trim($_GET['status']??'');
$w='WHERE 1'; if($sf) $w.=" AND sp.id=$sf"; if($st) $w.=" AND f.status='".esc($st)."'";
$fixes=[]; if($conn){$r=mysqli_query($conn,"SELECT f.*, COALESCE(r.home_score,0) as home_score, COALESCE(r.away_score,0) as away_score, hs.name hn,as2.name an,sp.name sport FROM fixtures f 
    LEFT JOIN results r ON r.fixture_id=f.id
    JOIN teams ht ON f.home_team_id=ht.id JOIN schools hs ON ht.school_id=hs.id JOIN teams at2 ON f.away_team_id=at2.id JOIN schools as2 ON at2.school_id=as2.id JOIN sports sp ON ht.sport_id=sp.id $w ORDER BY f.match_date DESC"); while($r&&$row=mysqli_fetch_assoc($r)) $fixes[]=$row;}
$sports=[]; if($conn){$r=mysqli_query($conn,"SELECT id,name FROM sports WHERE active=1 ORDER BY name"); while($r&&$row=mysqli_fetch_assoc($r)) $sports[]=$row;}
include __DIR__ . '/includes/header.php';?>

<main class="py-12 bg-slate-50 dark:bg-brand-dark min-h-screen">
  <div class="container mx-auto px-4 mb-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div>
        <div class="text-brand-primary font-bold uppercase tracking-widest text-xs mb-2">Competition Schedule</div>
        <h1 class="text-5xl font-display font-bold uppercase tracking-tighter">Match <span class="text-brand-primary">Fixtures</span></h1>
      </div>
      <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
        <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:text-white transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-300">Fixtures</span>
      </nav>
    </div>
  </div>

  <section class="container mx-auto px-4">
    <div class="glass-card p-6 rounded-3xl mb-12">
      <form method="GET" class="flex flex-col lg:flex-row gap-4 items-end">
        <div class="flex-1 space-y-2 w-full">
          <label class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 px-1">Filter by Sport</label>
          <select name="sport" class="w-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl px-4 py-3 text-slate-900 dark:text-white outline-none transition-all">
            <option value="" class="bg-slate-50 dark:bg-brand-dark">All Disciplines</option>
            <?php foreach($sports as $sp):?>
              <option value="<?=$sp['id']?>" <?=$sf==$sp['id']?'selected':''?> class="bg-slate-50 dark:bg-brand-dark"><?=e($sp['name'])?></option>
            <?php endforeach;?>
          </select>
        </div>
        <div class="w-full lg:w-64 space-y-2">
          <label class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 px-1">Status</label>
          <select name="status" class="w-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl px-4 py-3 text-slate-900 dark:text-white outline-none transition-all">
            <option value="" class="bg-slate-50 dark:bg-brand-dark">Any Status</option>
            <?php foreach(['scheduled','ongoing','completed','postponed'] as $s):?>
              <option value="<?=$s?>" <?=$st===$s?'selected':''?> class="bg-slate-50 dark:bg-brand-dark"><?=ucfirst($s)?></option>
            <?php endforeach;?>
          </select>
        </div>
        <div class="flex gap-2 w-full lg:w-auto">
          <button type="submit" class="flex-1 lg:flex-none bg-brand-primary hover:bg-yellow-600 text-brand-dark px-8 py-3 rounded-xl font-bold transition-all active:scale-95">
            Filter
          </button>
          <?php if($sf||$st):?>
            <a href="fixtures.php" class="flex-1 lg:flex-none bg-white shadow-sm dark:shadow-none dark:bg-white/5 hover:bg-white/10 text-slate-900 dark:text-white border border-slate-200 dark:border-white/10 px-6 py-3 rounded-xl font-bold transition-all text-center">
              Clear
            </a>
          <?php endif;?>
        </div>
      </form>
    </div>

    <?php if(empty($fixes)):?>
      <div class="glass-card p-24 text-center rounded-3xl border-dashed border-slate-200 dark:border-white/10">
        <i data-lucide="calendar-x" class="w-12 h-12 text-slate-600 mx-auto mb-4"></i>
        <h3 class="text-xl font-display font-bold uppercase">No Matches Found</h3>
        <p class="text-slate-600 dark:text-slate-500 mt-2">Check back later for updated schedules.</p>
      </div>
    <?php else:?>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php foreach($fixes as $f):?>
          <a href="match.php?id=<?= $f['id'] ?>" class="glass-card p-8 rounded-3xl group relative overflow-hidden transition-all hover:border-brand-primary/30">
            <div class="flex justify-between items-center mb-8">
              <span class="px-3 py-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-600 dark:text-slate-400 rounded"><?=e($f['sport'])?></span>
              <div class="text-right">
                <div class="text-xs font-bold text-slate-900 dark:text-white"><?= $f['match_date'] ? date('D, d M Y', strtotime($f['match_date'])) : 'TBD' ?></div>
                <div class="text-[10px] text-slate-600 dark:text-slate-500 font-bold uppercase tracking-widest"><?= $f['match_date'] ? date('H:i', strtotime($f['match_date'])) : '' ?></div>
              </div>
            </div>

            <div class="flex items-center justify-between gap-6 relative z-10">
              <div class="flex-1 text-center space-y-3">
                <div class="w-16 h-16 mx-auto bg-brand-primary/10 rounded-2xl flex items-center justify-center text-brand-primary font-display font-black text-xl">
                  
                </div>
                <h3 class="font-display font-bold text-lg uppercase tracking-tight leading-tight group-hover:text-brand-primary transition-colors"><?=e($f['hn'])?></h3>
              </div>

              <div class="flex flex-col items-center">
                <div class="text-2xl font-display font-black text-slate-700 italic uppercase tracking-widest mb-2">VS</div>
                <?php if($f['status'] === 'completed'): ?>
                  <span class="px-2 py-0.5 bg-green-500/10 text-green-500 text-[8px] font-bold uppercase rounded border border-green-500/20">Final</span>
                <?php elseif($f['status'] === 'ongoing'): ?>
                  <span class="px-2 py-0.5 bg-brand-primary text-white text-[8px] font-bold uppercase rounded animate-pulse">Live</span>
                <?php else: ?>
                  <span class="px-2 py-0.5 bg-white shadow-sm dark:shadow-none dark:bg-white/5 text-slate-600 dark:text-slate-500 text-[8px] font-bold uppercase rounded border border-slate-200 dark:border-white/10"><?= ucfirst($f['status']) ?></span>
                <?php endif; ?>
              </div>

              <div class="flex-1 text-center space-y-3">
                <div class="w-16 h-16 mx-auto bg-brand-primary/10 rounded-2xl flex items-center justify-center text-brand-primary font-display font-black text-xl">
                  
                </div>
                <h3 class="font-display font-bold text-lg uppercase tracking-tight leading-tight group-hover:text-brand-primary transition-colors"><?=e($f['an'])?></h3>
              </div>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-200 dark:border-white/5 flex items-center justify-center text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 space-x-2">
              <i data-lucide="map-pin" class="w-3 h-3"></i>
              <span><?=e($f['venue'] ?? 'Arena Kigali')?></span>
            </div>
          </div>
        <?php endforeach;?>
      </div>
    <?php endif;?>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php';?>
