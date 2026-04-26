<?php
/**
 * includes/header.php — Public Site Header
 */

/* Auto-detect and load config */
if (!defined('BASE_URL')) {
    $__cfg = realpath(__DIR__ . '/../config.php');
    if (!$__cfg) $__cfg = __DIR__ . '/../config.php';
    require_once $__cfg;
}
if (!isset($_ROOT)) $_ROOT = BASE_URL . '/';

$_site = cfg('site_name','Amashuri Kagame Cup');
$_ed   = cfg('edition','2025/2026');

/* Ticker items */
$_ticks = [];
if ($conn) {
    $r = mysqli_query($conn,"SELECT title FROM announcements WHERE published=1 ORDER BY pinned DESC, created_at DESC LIMIT 8");
    while ($r && $row = mysqli_fetch_assoc($r)) $_ticks[] = $row['title'];
}
$ticker_doubled = array_merge($_ticks, $_ticks);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?=e($page_title ?? $_site)?> | Amashuri Kagame Cup</title>
<meta name="description" content="<?=e(cfg('tagline','Rwanda Interschool Sports'))?>">

<!-- Fonts: Oswald for headings, Inter for body -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        brand: {
          primary: '#ef4444', // Neon Red
          secondary: '#3b82f6', // Electric Blue
          gold: '#C8952B',
          dark: '#0B0F19',
          surface: '#161B22',
        }
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
        display: ['Oswald', 'sans-serif'],
      },
      boxShadow: {
        'glow': '0 0 20px rgba(239, 68, 68, 0.3)',
      }
    }
  }
}
</script>

<!-- Alpine.js -->
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest"></script>

<!-- Custom Styles -->
<link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">

<script>
(function(){
  var saved   = localStorage.getItem('rnsp-theme');
  var prefers = window.matchMedia('(prefers-color-scheme: dark)').matches;
  var theme   = saved || (prefers ? 'dark' : 'light');
  if (theme === 'dark') document.documentElement.classList.add('dark');
})();
</script>

<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='5' fill='%23ef4444'/><text x='16' y='22' text-anchor='middle' font-size='13' font-weight='900' font-family='Oswald' fill='white'>KC</text></svg>">
</head>
<body class="bg-slate-50 dark:bg-brand-dark text-slate-900 dark:text-slate-100 font-sans selection:bg-brand-primary selection:text-white" x-data="{ mobileMenu: false }">

<!-- ═══ LIVE TICKER ═══════════════════════════════════════════ -->
<?php if (!empty($_ticks)): ?>
<div class="bg-brand-dark border-b border-white/10 overflow-hidden py-1.5 hidden md:block">
  <div class="container mx-auto px-4 flex items-center">
    <div class="flex items-center space-x-2 text-brand-primary text-xs font-bold uppercase tracking-widest whitespace-nowrap mr-6">
      <span class="relative flex h-2 w-2">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-primary opacity-75"></span>
        <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-primary"></span>
      </span>
      <span>Updates</span>
    </div>
    <div class="flex-1 overflow-hidden relative">
      <div class="flex animate-marquee whitespace-nowrap space-x-12 text-xs font-medium text-slate-400">
        <?php foreach ($ticker_doubled as $item): ?>
          <span class="flex items-center"><?= e($item) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ═══ HEADER ════════════════════════════════════════════════ -->
<header class="sticky top-0 z-50 glass" role="banner">
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-between h-20">

      <!-- Logo -->
      <a href="<?= BASE_URL ?>/index.php" class="flex items-center space-x-3 group" aria-label="KC Home">
        <div class="bg-brand-primary text-brand-dark font-display font-bold px-3 py-1 rounded text-xl group-hover:scale-105 transition-transform">KC</div>
        <div class="hidden sm:block">
          <div class="font-display font-bold text-lg leading-tight uppercase tracking-tight"><?= e($_site) ?></div>
          <div class="text-[10px] text-slate-400 uppercase tracking-[0.2em]"><?= e($_ed) ?> Edition</div>
        </div>
      </a>

      <!-- Desktop Navigation -->
      <nav class="hidden lg:flex items-center space-x-1" role="navigation">
        <?php
        $nav_links = [
          'index.php' => t('home', 'Home'),
          'about.php' => t('about', 'About'),
          'schools.php' => t('schools', 'Schools'),
          'fixtures.php' => t('fixtures', 'Fixtures'),
          'results.php' => t('results', 'Results'),
          'standings.php' => t('standings', 'Standings'),
          'sports.php' => t('sports', 'Sports'),
          'announcements.php' => t('news', 'News'),
        ];
        foreach ($nav_links as $url => $label):
          $is_active = strpos($_SERVER['REQUEST_URI'], $url) !== false || (basename($_SERVER['PHP_SELF']) == $url);
        ?>
          <a href="<?= BASE_URL ?>/<?= $url ?>" class="px-3 py-2 rounded-full text-sm font-semibold transition-all <?= $is_active ? 'bg-brand-primary text-brand-dark' : 'text-slate-400 hover:text-white hover:bg-white/5' ?>">
            <?= $label ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <!-- Right controls -->
      <div class="flex items-center space-x-4">
        <!-- Back to RNSP -->
        <a href="<?= RNSP_URL ?>" class="hidden md:flex items-center space-x-2 text-xs font-bold uppercase text-slate-400 hover:text-white transition-colors">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
          <span><?= t('main_site', 'Main Site') ?></span>
        </a>

        <!-- Language Switcher -->
        <?php
        $cur_lang   = current_lang();
        $lang_names = ['en' => 'EN', 'fr' => 'FR', 'rw' => 'RW', 'sw' => 'SW'];
        ?>
        <div class="relative" x-data="{ langOpen: false }">
          <button @click="langOpen = !langOpen" class="flex items-center space-x-1 p-2 rounded-full hover:bg-white/5 text-slate-400 hover:text-white transition-colors text-[10px] font-bold uppercase tracking-widest" aria-label="Change language">
            <i data-lucide="globe" class="w-4 h-4"></i>
            <span><?= e($lang_names[$cur_lang] ?? 'EN') ?></span>
          </button>
          <div x-show="langOpen" @click.away="langOpen = false" x-cloak x-transition class="absolute right-0 mt-2 w-16 glass rounded-xl overflow-hidden shadow-2xl py-1 z-50">
            <?php foreach ($lang_names as $code => $label): ?>
              <a href="?setlang=<?= $code ?>" class="block px-2 py-2 text-xs font-bold text-center transition-colors <?= $cur_lang === $code ? 'text-brand-primary bg-white/5' : 'text-slate-400 hover:bg-white/5 hover:text-white' ?>"><?= $label ?></a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Theme toggle -->
        <button @click="document.documentElement.classList.toggle('dark'); localStorage.setItem('rnsp-theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light')" 
                class="p-2 rounded-full hover:bg-white/5 text-slate-400 transition-colors" aria-label="Toggle theme">
          <i data-lucide="moon" class="w-5 h-5 block dark:hidden"></i>
          <i data-lucide="sun" class="w-5 h-5 hidden dark:block"></i>
        </button>

        <?php if (logged_in()): 
          $_me = get_me();
          $_ini = substr($_me['full_name'] ?? 'U', 0, 1);
        ?>
          <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center space-x-2 p-1 rounded-full bg-white/5 border border-white/10 hover:border-brand-primary transition-all">
              <div class="w-8 h-8 rounded-full bg-brand-primary flex items-center justify-center font-bold text-xs text-white">
                <?= e($_ini) ?>
              </div>
              <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 transition-transform" :class="open ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="open" @click.away="open = false" x-cloak x-transition class="absolute right-0 mt-2 w-48 glass rounded-xl overflow-hidden shadow-2xl py-1 z-50">
              <a href="<?= BASE_URL ?>/admin/dashboard.php" class="block px-4 py-2 text-sm text-slate-900 dark:text-white hover:bg-white/5"><?= t('dashboard', 'Dashboard') ?></a>
              <a href="<?= BASE_URL ?>/logout.php" class="block px-4 py-2 text-sm text-red-500 hover:bg-white/5"><?= t('logout', 'Logout') ?></a>
            </div>
          </div>
        <?php else: ?>
          <a href="<?= BASE_URL ?>/admin/login.php" class="hidden sm:block text-xs font-bold hover:text-brand-primary transition-colors"><?= t('login', 'Admin') ?></a>
        <?php endif; ?>

        <!-- Mobile hamburger -->
        <button @click="mobileMenu = true" class="lg:hidden p-2 text-slate-400" aria-label="Open menu">
          <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
      </div>

    </div>
  </div>

  <!-- Mobile Menu -->
  <div x-show="mobileMenu" x-cloak x-transition class="fixed inset-0 z-[60] glass lg:hidden">
    <div class="flex flex-col h-full p-6">
      <div class="flex items-center justify-between mb-12">
        <div class="bg-brand-primary text-brand-dark font-display font-bold px-3 py-1 rounded text-xl">KC</div>
        <button @click="mobileMenu = false" class="p-2 text-slate-400"><i data-lucide="x" class="w-8 h-8"></i></button>
      </div>
      <nav class="flex flex-col space-y-6">
        <?php foreach ($nav_links as $url => $label): ?>
          <a href="<?= BASE_URL ?>/<?= $url ?>" class="text-3xl font-display font-bold hover:text-brand-primary transition-colors"><?= $label ?></a>
        <?php endforeach; ?>
        <hr class="border-white/10">
        <a href="<?= RNSP_URL ?>" class="text-xl font-bold flex items-center space-x-2"><i data-lucide="arrow-left" class="w-5 h-5"></i> <span>Back to RNSP</span></a>
      </nav>
    </div>
  </div>
</header>

<script>lucide.createIcons();</script>

<?php if (!empty($DB_ERROR)): ?>
  <div class="container mx-auto px-4 mt-8">
    <div class="bg-red-500/10 border border-red-500/20 text-red-500 p-4 rounded-xl text-sm font-bold flex items-center space-x-3">
      <i data-lucide="alert-triangle" class="w-5 h-5"></i>
      <span><?= e($DB_ERROR) ?></span>
    </div>
  </div>
<?php endif; ?>
