<?php require_once __DIR__ . '/config.php'; $page_title='Standings';
$cid=(int)($_GET['competition']??0);
$comps=[]; if($conn){$r=mysqli_query($conn,"SELECT c.*,sp.name sname FROM competitions c LEFT JOIN sports sp ON c.sport_id=sp.id ORDER BY c.created_at DESC"); while($r&&$row=mysqli_fetch_assoc($r)) $comps[]=$row;}
$rows=[]; if($conn&&$cid){$r=mysqli_query($conn,"SELECT st.*,s.name sn,s.short_name sn2 FROM standings st JOIN teams t ON st.team_id=t.id JOIN schools s ON t.school_id=s.id WHERE st.competition_id=$cid ORDER BY st.points DESC,(st.gf-st.ga) DESC"); while($r&&$row=mysqli_fetch_assoc($r)) $rows[]=$row;}
include __DIR__ . '/includes/header.php';?>

<main class="py-12 bg-slate-50 dark:bg-brand-dark min-h-screen">
  <div class="container mx-auto px-4 mb-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div>
        <div class="text-brand-primary font-bold uppercase tracking-widest text-xs mb-2">League Tables</div>
        <h1 class="text-5xl font-display font-bold uppercase tracking-tighter">Competition <span class="text-brand-primary"><?= t("standings", "Standings") ?></span></h1>
      </div>
      <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
        <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:text-white transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-300"><?= t("standings", "Standings") ?></span>
      </nav>
    </div>
  </div>

  <section class="container mx-auto px-4">
    <div class="glass-card p-6 rounded-3xl mb-12">
      <form method="GET" class="flex flex-col md:flex-row gap-4 items-end">
        <div class="flex-1 space-y-2 w-full">
          <label class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 px-1">Select Competition</label>
          <select name="competition" class="w-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl px-4 py-3 text-slate-900 dark:text-white focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all outline-none">
            <option value="" class="bg-slate-50 dark:bg-brand-dark">Choose a league...</option>
            <?php foreach($comps as $c):?>
              <option value="<?=$c['id']?>" <?=$cid==$c['id']?'selected':''?> class="bg-slate-50 dark:bg-brand-dark">
                <?=e($c['name'].' ('.$c['edition'].')')?>
              </option>
            <?php endforeach;?>
          </select>
        </div>
        <button type="submit" class="bg-brand-primary hover:bg-yellow-600 text-brand-dark px-8 py-3.5 rounded-xl font-bold transition-all active:scale-95 whitespace-nowrap w-full md:w-auto">
          View Table
        </button>
      </form>
    </div>

    <?php if($cid && empty($rows)):?>
      <div class="glass-card p-24 text-center rounded-3xl border-dashed border-slate-200 dark:border-white/10">
        <i data-lucide="info" class="w-12 h-12 text-slate-600 mx-auto mb-4"></i>
        <p class="text-slate-600 dark:text-slate-500 font-bold uppercase tracking-widest text-xs">No standings data recorded for this competition yet.</p>
      </div>
    <?php elseif(!empty($rows)):?>
      <div class="glass-card rounded-3xl overflow-hidden shadow-2xl overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-white shadow-sm dark:shadow-none dark:bg-white/5 text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
              <th class="p-6">#</th>
              <th class="p-6">School</th>
              <th class="p-6 text-center">P</th>
              <th class="p-6 text-center">W</th>
              <th class="p-6 text-center">D</th>
              <th class="p-6 text-center">L</th>
              <th class="p-6 text-center">GF</th>
              <th class="p-6 text-center text-slate-600 dark:text-slate-400">GA</th>
              <th class="p-6 text-center">GD</th>
              <th class="p-6 text-center text-slate-900 dark:text-white">Pts</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-white/5">
            <?php foreach($rows as $i=>$s): $gd=$s['gf']-$s['ga'];?>
              <tr class="hover:bg-white shadow-sm dark:shadow-none dark:bg-white/5 transition-colors group">
                <td class="p-6 font-display font-bold text-lg text-slate-600 group-hover:text-brand-primary"><?= $i+1 ?></td>
                <td class="p-6">
                  <span class="font-bold text-sm uppercase group-hover:text-slate-900 dark:text-white transition-colors"><?=e($s['sn2']??$s['sn'])?></span>
                </td>
                <td class="p-6 text-center text-sm font-medium"><?= $s['played'] ?></td>
                <td class="p-6 text-center text-sm font-medium"><?= $s['won'] ?></td>
                <td class="p-6 text-center text-sm font-medium"><?= $s['drawn'] ?></td>
                <td class="p-6 text-center text-sm font-medium"><?= $s['lost'] ?></td>
                <td class="p-6 text-center text-sm font-medium"><?= $s['gf'] ?></td>
                <td class="p-6 text-center text-sm font-medium text-slate-600 dark:text-slate-500"><?= $s['ga'] ?></td>
                <td class="p-6 text-center text-sm font-medium <?= $gd > 0 ? 'text-green-500' : ($gd < 0 ? 'text-brand-primary' : 'text-slate-600 dark:text-slate-500') ?>">
                  <?= ($gd > 0 ? '+' : '') . $gd ?>
                </td>
                <td class="p-6 text-center text-xl font-display font-bold text-slate-900 dark:text-white"><?= $s['points'] ?></td>
              </tr>
            <?php endforeach;?>
          </tbody>
        </table>
      </div>
    <?php else:?>
      <div class="glass-card p-24 text-center rounded-3xl border-dashed border-slate-200 dark:border-white/10">
        <i data-lucide="arrow-up" class="w-12 h-12 text-slate-600 mx-auto mb-4 animate-bounce"></i>
        <p class="text-slate-600 dark:text-slate-500 font-bold uppercase tracking-widest text-xs">Please select a competition from the dropdown above to view the live standings.</p>
      </div>
    <?php endif;?>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php';?>
