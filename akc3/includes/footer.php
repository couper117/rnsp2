<?php
/**
 * includes/footer.php — Public Site Footer
 */

$_em = cfg('contact_email','info@kagamecup.rw');
$_ph = cfg('contact_phone','+250 788 000 000');
$_ad = cfg('contact_address','Kigali, Rwanda');
$_ft = cfg('footer_text','Amashuri Kagame Cup');
?>

<!-- ═══ FOOTER ════════════════════════════════════════════════ -->
<footer class="bg-slate-50 dark:bg-brand-dark border-t border-slate-200 dark:border-white/10 pt-16 pb-8" role="contentinfo">
  <div class="container mx-auto px-4">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">

      <!-- Brand -->
      <div class="space-y-6">
        <div class="flex items-center space-x-3">
          <div class="bg-brand-primary text-brand-dark font-display font-bold px-3 py-1 rounded text-xl">KC</div>
          <div class="font-display font-bold text-lg leading-tight uppercase tracking-tight text-slate-900 dark:text-white">Kagame Cup</div>
        </div>
        <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed max-w-xs">
          Rwanda&rsquo;s premier interschool sports championship — uniting secondary schools from all provinces through sport.
        </p>
        
        <!-- Social (Static icons for now) -->
        <div class="flex items-center space-x-4">
          <a href="#" class="w-10 h-10 rounded-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 flex items-center justify-center hover:bg-brand-primary transition-all group">
            <i data-lucide="facebook" class="w-5 h-5 text-slate-600 dark:text-slate-400 group-hover:text-brand-dark"></i>
          </a>
          <a href="#" class="w-10 h-10 rounded-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 flex items-center justify-center hover:bg-brand-primary transition-all group">
            <i data-lucide="twitter" class="w-5 h-5 text-slate-600 dark:text-slate-400 group-hover:text-brand-dark"></i>
          </a>
          <a href="#" class="w-10 h-10 rounded-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 flex items-center justify-center hover:bg-brand-primary transition-all group">
            <i data-lucide="instagram" class="w-5 h-5 text-slate-600 dark:text-slate-400 group-hover:text-brand-dark"></i>
          </a>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h4 class="font-display font-bold uppercase tracking-widest text-sm mb-6 text-slate-800 dark:text-slate-200"><?= t("competition", "Competition") ?></h4>
        <ul class="space-y-4">
          <?php
          $footer_links = [
            'index.php' => t('home', 'Home'),
            'about.php' => t('about', 'About KC'),
            'schools.php' => t('schools', 'Participating Schools'),
            'fixtures.php' => t('fixtures', 'Match Schedule'),
            'results.php' => t('results', 'Match Results'),
            'standings.php' => t('standings', 'Leagues & Standings'),
          ];
          foreach ($footer_links as $url => $label): ?>
            <li><a href="<?= BASE_URL ?>/<?= $url ?>" class="text-slate-600 dark:text-slate-400 hover:text-brand-primary transition-colors text-sm"><?= $label ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Info Links -->
      <div>
        <h4 class="font-display font-bold uppercase tracking-widest text-sm mb-6 text-slate-800 dark:text-slate-200"><?= t("information", "Information") ?></h4>
        <ul class="space-y-4">
          <li><a href="<?= BASE_URL ?>/sports.php" class="text-slate-600 dark:text-slate-400 hover:text-brand-primary transition-colors text-sm">Sports Disciplines</a></li>
          <li><a href="<?= BASE_URL ?>/announcements.php" class="text-slate-600 dark:text-slate-400 hover:text-brand-primary transition-colors text-sm">Latest Announcements</a></li>
          <li><a href="<?= BASE_URL ?>/regulations.php" class="text-slate-600 dark:text-slate-400 hover:text-brand-primary transition-colors text-sm">Rules & Regulations</a></li>
          <li><a href="<?= BASE_URL ?>/contact.php" class="text-slate-600 dark:text-slate-400 hover:text-brand-primary transition-colors text-sm">Contact Support</a></li>
        </ul>
      </div>

      <!-- Admin Portal Box -->
      <div class="glass p-6 rounded-2xl border-slate-200 dark:border-white/10 hover:border-brand-primary/50 transition-colors">
        <div class="flex items-start space-x-4 mb-4">
          <div class="p-3 bg-brand-primary/10 rounded-xl">
            <i data-lucide="lock" class="w-6 h-6 text-brand-primary"></i>
          </div>
          <div>
            <h5 class="font-bold text-sm mb-1 text-slate-900 dark:text-white"><?= t("staff_only", "Staff Only") ?></h5>
            <p class="text-slate-600 dark:text-slate-400 text-xs">AKC3 Management Portal</p>
          </div>
        </div>
        <a href="<?= BASE_URL ?>/admin/login.php" class="w-full inline-flex items-center justify-center px-4 py-2 bg-white shadow-sm dark:shadow-none dark:bg-white/5 hover:bg-white/10 border border-slate-200 dark:border-white/10 rounded-lg text-sm font-bold transition-all text-slate-900 dark:text-white">
          Admin Login
        </a>
      </div>

    </div>

    <!-- Bottom -->
    <div class="pt-8 border-t border-slate-200 dark:border-white/5 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-600 dark:text-slate-500">
      <p>© <?= date('Y') ?> <?= e($_ft) ?>. Organized by RSSF & MINEDUC.</p>
      <div class="flex items-center space-x-6">
        <a href="<?= RNSP_URL ?>" class="flex items-center space-x-2 text-brand-primary hover:text-slate-900 dark:text-white transition-colors">
          <i data-lucide="globe" class="w-3 h-3"></i>
          <span>RNSP Main Platform</span>
        </a>
        <div class="flex items-center space-x-2">
          <div class="w-2 h-2 rounded-full bg-green-500"></div>
          <span><?= t("active", "Active") ?></span>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Scripts -->
<script src="<?= BASE_URL ?>/js/main.js"></script>
<script>
  if (typeof lucide !== 'undefined') lucide.createIcons();

  // Reveal Animation Observer
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('active');
      }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
</script>

</body>
</html>
