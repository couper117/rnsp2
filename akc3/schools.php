<?php require_once __DIR__ . '/config.php'; $page_title='Schools';
$pf=(int)($_GET['province']??0); $q=trim($_GET['q']??'');
$w="WHERE s.active=1"; if($pf) $w.=" AND s.province_id=$pf"; if($q) $w.=" AND s.name LIKE '%".esc($q)."%'";
$schools=[];
if($conn){$r=mysqli_query($conn,"SELECT s.*,p.name pname,d.name dname,COUNT(DISTINCT t.id) tc,COUNT(DISTINCT pl.id) pc FROM schools s LEFT JOIN provinces p ON s.province_id=p.id LEFT JOIN districts d ON s.district_id=d.id LEFT JOIN teams t ON t.school_id=s.id AND t.active=1 LEFT JOIN players pl ON pl.school_id=s.id AND pl.active=1 $w GROUP BY s.id ORDER BY s.name"); while($r&&$row=mysqli_fetch_assoc($r)) $schools[]=$row;}
$provs=[]; if($conn){$r=mysqli_query($conn,"SELECT * FROM provinces ORDER BY name"); while($r&&$row=mysqli_fetch_assoc($r)) $provs[]=$row;}
include __DIR__ . '/includes/header.php';?>

<main class="py-12 bg-slate-50 dark:bg-brand-dark min-h-screen">
  <!-- Page Header -->
  <div class="container mx-auto px-4 mb-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div>
        <div class="text-brand-primary font-bold uppercase tracking-widest text-xs mb-2">Registered</div>
        <h1 class="text-5xl font-display font-bold uppercase tracking-tighter">Participating <span class="text-brand-primary">Schools</span></h1>
      </div>
      <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
        <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:text-white transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-300">Schools</span>
      </nav>
    </div>
  </div>

  <section class="container mx-auto px-4">
    <!-- Filter Section -->
    <div class="glass-card p-6 rounded-3xl mb-12">
      <form method="GET" class="flex flex-col lg:flex-row gap-4 items-end">
        <div class="flex-1 space-y-2 w-full">
          <label class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 px-1">Search Name</label>
          <div class="relative">
            <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-600 dark:text-slate-500"></i>
            <input type="text" name="q" value="<?=e($q)?>" placeholder="Enter school name..." 
                   class="w-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl pl-12 pr-4 py-3 text-slate-900 dark:text-white focus:border-brand-primary outline-none transition-all">
          </div>
        </div>
        <div class="w-full lg:w-64 space-y-2">
          <label class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 px-1">Province</label>
          <select name="province" class="w-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl px-4 py-3 text-slate-900 dark:text-white outline-none transition-all">
            <option value="" class="bg-slate-50 dark:bg-brand-dark">All Provinces</option>
            <?php foreach($provs as $p):?>
              <option value="<?=$p['id']?>" <?=$pf==$p['id']?'selected':''?> class="bg-slate-50 dark:bg-brand-dark"><?=e($p['name'])?></option>
            <?php endforeach;?>
          </select>
        </div>
        <div class="flex gap-2 w-full lg:w-auto">
          <button type="submit" class="flex-1 lg:flex-none bg-brand-primary hover:bg-yellow-600 text-brand-dark px-8 py-3 rounded-xl font-bold transition-all active:scale-95">
            Filter
          </button>
          <?php if($pf||$q):?>
            <a href="schools.php" class="flex-1 lg:flex-none bg-white shadow-sm dark:shadow-none dark:bg-white/5 hover:bg-white/10 text-slate-900 dark:text-white border border-slate-200 dark:border-white/10 px-6 py-3 rounded-xl font-bold transition-all text-center">
              Clear
            </a>
          <?php endif;?>
        </div>
      </form>
    </div>

    <div class="flex items-center justify-between mb-8">
      <p class="text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
        Showing <span class="text-brand-primary"><?=count($schools)?></span> registered schools
      </p>
    </div>

    <?php if(empty($schools)):?>
      <div class="glass-card p-24 text-center rounded-3xl border-dashed border-slate-200 dark:border-white/10">
        <i data-lucide="info" class="w-12 h-12 text-slate-600 mx-auto mb-4"></i>
        <h3 class="text-xl font-display font-bold uppercase">No Schools Found</h3>
        <p class="text-slate-600 dark:text-slate-500 mt-2">Adjust your search or filters to see more results.</p>
      </div>
    <?php else:?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach($schools as $s):?>
          <div class="glass-card p-8 rounded-3xl group relative overflow-hidden">
            <div class="flex items-start justify-between mb-8">
              <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded-2xl bg-brand-primary/10 flex items-center justify-center text-brand-primary font-display font-black text-2xl group-hover:scale-110 transition-transform">
                  
                </div>
                <div>
                  <h3 class="text-xl font-display font-bold uppercase group-hover:text-brand-primary transition-colors leading-tight">
                    <?=e($s['name'])?>
                  </h3>
                  <p class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 mt-1 flex items-center">
                    <i data-lucide="map-pin" class="w-3 h-3 mr-1"></i>
                    <?=e($s['dname']??'')?><?=($s['dname']&&$s['pname'])?', ':''?><?=e($s['pname']??'')?>
                  </p>
                </div>
              </div>
            </div>

            <div class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-200 dark:border-white/5 items-center">
              <div class="text-center">
                <div class="text-2xl font-display font-black text-slate-900 dark:text-white"><?= $s['tc'] ?></div>
                <div class="text-[8px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500"><?= t("teams", "Teams") ?></div>
              </div>
              <div class="text-center">
                <div class="text-2xl font-display font-black text-brand-primary"><?= $s['pc'] ?></div>
                <div class="text-[8px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">Athletes</div>
              </div>
              <div class="text-right">
                <span class="inline-block px-3 py-1 bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-full text-[9px] font-bold uppercase text-slate-600 dark:text-slate-400">
                  <?= ucfirst($s['category']) ?>
                </span>
              </div>
            </div>

            <!-- Background Decoration -->
            <div class="absolute -right-12 -bottom-12 w-32 h-32 bg-brand-primary/5 rounded-full blur-3xl group-hover:bg-brand-primary/10 transition-all"></div>
          </div>
        <?php endforeach;?>
      </div>
    <?php endif;?>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php';?>
