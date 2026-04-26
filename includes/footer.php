<?php if (!defined('DB_HOST')) require_once __DIR__ . '/../config.php'; ?>

<!-- ═══ FOOTER ════════════════════════════════════════════════ -->
<footer class="bg-slate-50 dark:bg-brand-dark border-t border-slate-200 dark:border-white/10 pt-16 pb-8" role="contentinfo">
  <div class="container mx-auto px-4">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">

      <!-- Brand -->
      <div class="space-y-6">
        <div class="flex items-center space-x-3">
          <div class="bg-brand-primary text-white font-display font-bold px-3 py-1 rounded text-xl">RNSP</div>
          <div class="font-display font-bold text-lg leading-tight uppercase tracking-tight text-slate-900 dark:text-white">Rwanda Sports</div>
        </div>
        <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed max-w-xs">
          <?= e(cfg('footer_about', 'The official digital platform for all national sports leagues and competitions in Rwanda.')) ?>
        </p>
        
        <!-- Social links -->
        <div class="flex items-center space-x-4">
          <?php 
          $socials = [
            'facebook' => 'facebook',
            'twitter' => 'twitter',
            'instagram' => 'instagram',
            'youtube' => 'youtube'
          ];
          foreach ($socials as $key => $icon): 
            if ($url = cfg('social_' . $key)): ?>
              <a href="<?= e($url) ?>" target="_blank" rel="noopener" class="w-10 h-10 rounded-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 flex items-center justify-center hover:bg-brand-primary hover:border-brand-primary transition-all group" aria-label="<?= ucfirst($key) ?>">
                <i data-lucide="<?= $icon ?>" class="w-5 h-5 text-slate-600 dark:text-slate-400 group-hover:text-slate-900 dark:text-white"></i>
              </a>
            <?php endif; 
          endforeach; ?>
        </div>
      </div>

      <!-- Platform Links -->
      <div>
        <h4 class="font-display font-bold uppercase tracking-widest text-sm mb-6 text-slate-800 dark:text-slate-200"><?= t("platform", "Platform") ?></h4>
        <ul class="space-y-4">
          <?php
          $footer_links = [
            'index' => t('home', 'Home'),
            'sports' => t('all_sports', 'All Sports'),
            'leagues' => t('leagues', 'Leagues'),
            'fixtures' => t('fixtures', 'Fixtures'),
            'results' => t('results', 'Results'),
            'news' => t('news', 'News'),
            'team/register' => t('register', 'Register a Team'),
          ];
          foreach ($footer_links as $url => $label): ?>
            <li><a href="<?= e(url($url)) ?>" class="text-slate-600 dark:text-slate-400 hover:text-brand-primary transition-colors text-sm"><?= $label ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Sports Quick Links -->
      <div>
        <h4 class="font-display font-bold uppercase tracking-widest text-sm mb-6 text-slate-800 dark:text-slate-200"><?= t("sports", "Sports") ?></h4>
        <ul class="space-y-4">
          <?php
          if ($conn) {
              $sports_r = mysqli_query($conn, "SELECT name, slug FROM sports WHERE active=1 ORDER BY sort_order LIMIT 6");
              if ($sports_r) {
                  while ($sp = mysqli_fetch_assoc($sports_r)) {
                      echo '<li><a href="' . e(url('sports')) . '?s=' . e($sp['slug']) . '" class="text-slate-600 dark:text-slate-400 hover:text-brand-primary transition-colors text-sm">' . e($sp['name']) . '</a></li>';
                  }
              }
          }
          ?>
        </ul>
      </div>

      <!-- Admin Portal Box -->
      <div class="glass p-6 rounded-2xl border-slate-200 dark:border-white/10 hover:border-brand-primary/50 transition-colors">
        <div class="flex items-start space-x-4 mb-4">
          <div class="p-3 bg-brand-primary/10 rounded-xl">
            <i data-lucide="shield-check" class="w-6 h-6 text-brand-primary"></i>
          </div>
          <div>
            <h5 class="font-bold text-sm mb-1 text-slate-900 dark:text-white"><?= t("staff_portal", "Staff Portal") ?></h5>
            <p class="text-slate-600 dark:text-slate-400 text-xs">League admins & team managers</p>
          </div>
        </div>
        <a href="<?= e(url('admin/login')) ?>" class="w-full inline-flex items-center justify-center px-4 py-2 bg-white shadow-sm dark:shadow-none dark:bg-white/5 hover:bg-white/10 border border-slate-200 dark:border-white/10 rounded-lg text-sm font-bold transition-all text-slate-900 dark:text-white">
          Management Login
        </a>
      </div>

    </div>

    <!-- Bottom -->
    <div class="pt-8 border-t border-slate-200 dark:border-white/5 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-600 dark:text-slate-500">
      <p>© <?= date('Y') ?> Rwanda National Sports Platform. All rights reserved.</p>
      <div class="flex items-center space-x-6">
        <span>Powered by Rwanda Sports Federation</span>
        <div class="flex items-center space-x-2">
          <div class="w-2 h-2 rounded-full bg-green-500"></div>
          <span><?= t("system_online", "System Online") ?></span>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- JS -->
<script src="<?= BASE_URL ?>/js/main.js"></script>
<?php if (!empty($page_scripts)) echo $page_scripts; ?>

<!-- Initialize Icons -->
<script>
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }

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
