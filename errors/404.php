<?php
if (!defined('DB_HOST')) require_once __DIR__ . '/../config.php';

$page_title = t('page_not_found', 'Page Not Found') . ' — ' . cfg('site_name', SITE_NAME);
$page_class = 'bg-gradient-to-br from-slate-100 to-slate-200 dark:from-brand-dark dark:to-slate-900 min-h-screen';

include __DIR__ . '/../includes/header.php';
?>

<main class="flex-1 flex items-center justify-center px-4 py-24">
  <div class="text-center max-w-2xl mx-auto">
    <!-- Animated 404 -->
    <div class="relative mb-8">
      <div class="text-[12rem] md:text-[16rem] font-display font-black leading-none text-transparent bg-clip-text bg-gradient-to-br from-brand-primary/20 to-brand-secondary/20 select-none">
        404
      </div>
      <div class="absolute inset-0 flex items-center justify-center">
        <div class="w-24 h-24 rounded-full bg-brand-primary/10 flex items-center justify-center animate-bounce">
          <i data-lucide="compass" class="w-12 h-12 text-brand-primary"></i>
        </div>
      </div>
    </div>

    <h1 class="text-3xl md:text-4xl font-display font-bold uppercase tracking-tight mb-4">
      <?= t('page_not_found', 'Page Not Found') ?>
    </h1>
    <p class="text-slate-600 dark:text-slate-400 text-lg mb-8">
      <?= t('page_not_found_desc', "The page you're looking for doesn't exist or has been moved.") ?>
    </p>

    <div class="flex flex-wrap justify-center gap-4">
      <a href="<?= BASE_URL ?>/" class="bg-brand-primary hover:bg-red-600 text-white px-8 py-3 rounded-full font-bold shadow-glow transition-all hover:-translate-y-1 active:scale-95">
        <i data-lucide="home" class="w-4 h-4 inline mr-2"></i>
        <?= t('go_home', 'Go Home') ?>
      </a>
      <a href="<?= BASE_URL ?>/fixtures" class="bg-white dark:bg-white/5 shadow-sm hover:shadow-md text-slate-900 dark:text-white px-8 py-3 rounded-full font-bold transition-all hover:-translate-y-1 active:scale-95 border border-slate-200 dark:border-white/10">
        <i data-lucide="calendar" class="w-4 h-4 inline mr-2"></i>
        <?= t('view_fixtures', 'View Fixtures') ?>
      </a>
    </div>

    <!-- Quick Links -->
    <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4">
      <?php
      $quick_links = [
        ['href' => '/sports', 'icon' => 'dribbble', 'label' => t('sports', 'Sports')],
        ['href' => '/leagues', 'icon' => 'trophy', 'label' => t('leagues', 'Leagues')],
        ['href' => '/news', 'icon' => 'newspaper', 'label' => t('news', 'News')],
        ['href' => '/contact', 'icon' => 'mail', 'label' => t('contact_us', 'Contact')],
      ];
      foreach ($quick_links as $link):
      ?>
        <a href="<?= BASE_URL . $link['href'] ?>" class="glass-card p-4 rounded-xl text-center group hover:border-brand-primary/30 transition-all">
          <i data-lucide="<?= $link['icon'] ?>" class="w-6 h-6 mx-auto mb-2 text-brand-primary group-hover:scale-110 transition-transform"></i>
          <span class="text-sm font-semibold"><?= $link['label'] ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<script>
  lucide.createIcons();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
