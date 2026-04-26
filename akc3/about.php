<?php require_once __DIR__ . '/config.php'; $page_title='About';
$pg=null; if($conn){$r=mysqli_query($conn,"SELECT * FROM pages WHERE slug='about' AND published=1 LIMIT 1"); if($r) $pg=mysqli_fetch_assoc($r);}
include __DIR__ . '/includes/header.php';?>

<main class="py-12 bg-slate-50 dark:bg-brand-dark min-h-screen">
  <div class="container mx-auto px-4 mb-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div>
        <div class="text-brand-primary font-bold uppercase tracking-widest text-xs mb-2">Our Mission</div>
        <h1 class="text-5xl font-display font-bold uppercase tracking-tighter">About the <span class="text-brand-primary">Cup</span></h1>
      </div>
      <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
        <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:text-white transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-300">About</span>
      </nav>
    </div>
  </div>

  <section class="container mx-auto px-4 pb-24">
    <div class="max-w-4xl mx-auto">
      <?php if($pg):?>
        <div class="glass-card p-10 md:p-16 rounded-3xl relative overflow-hidden reveal active">
          <!-- Stylized Quote Icon -->
          <div class="absolute -left-4 -top-4 opacity-5 text-[12rem] font-display font-black text-brand-primary pointer-events-none">"</div>
          
          <article class="prose prose-invert prose-brand-primary max-w-none prose-headings:font-display prose-headings:uppercase prose-headings:tracking-tight prose-p:text-slate-600 dark:text-slate-400 prose-p:text-lg prose-p:leading-relaxed">
            <?= $pg['content'] ?>
          </article>

          <!-- Decoration -->
          <div class="absolute -right-24 -bottom-24 w-64 h-64 bg-brand-primary/5 rounded-full blur-[100px] -z-10"></div>
        </div>
      <?php else:?>
        <div class="glass-card p-24 text-center rounded-3xl border-dashed border-slate-200 dark:border-white/10">
          <i data-lucide="help-circle" class="w-12 h-12 text-slate-600 mx-auto mb-4 opacity-50"></i>
          <p class="text-slate-600 dark:text-slate-500 font-bold uppercase tracking-widest text-xs">Information about the competition is currently being updated.</p>
        </div>
      <?php endif;?>

      <!-- Quick Stats / Highlights -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
        <div class="glass-card p-8 rounded-3xl text-center">
          <div class="text-brand-primary mb-4 flex justify-center"><i data-lucide="shield-check" class="w-8 h-8"></i></div>
          <h4 class="font-display font-bold uppercase mb-2">Excellence</h4>
          <p class="text-xs text-slate-600 dark:text-slate-500">Fostering high-level performance across all disciplines.</p>
        </div>
        <div class="glass-card p-8 rounded-3xl text-center">
          <div class="text-brand-primary mb-4 flex justify-center"><i data-lucide="users" class="w-8 h-8"></i></div>
          <h4 class="font-display font-bold uppercase mb-2">Unity</h4>
          <p class="text-xs text-slate-600 dark:text-slate-500">Bringing students together from every province of Rwanda.</p>
        </div>
        <div class="glass-card p-8 rounded-3xl text-center">
          <div class="text-brand-primary mb-4 flex justify-center"><i data-lucide="trending-up" class="w-8 h-8"></i></div>
          <h4 class="font-display font-bold uppercase mb-2">Talent</h4>
          <p class="text-xs text-slate-600 dark:text-slate-500">Identifying and nurturing the future stars of Rwandan sport.</p>
        </div>
      </div>
    </div>
  </section>
</main>

<style>
  /* Custom Tailwind Typography style overrides for white/gold theme */
  .prose h1, .prose h2, .prose h3 { color: #fff !important; margin-top: 2.5rem !important; margin-bottom: 1.25rem !important; }
  .prose h3 { color: #C8952B !important; }
  .prose strong { color: #fff !important; }
  .prose ul li::marker { color: #C8952B !important; }
</style>

<?php include __DIR__ . '/includes/footer.php';?>
