<?php
if (!defined('DB_HOST')) require_once __DIR__ . '/../config.php';

// Page meta defaults
$page_title = $page_title ?? cfg('site_name', SITE_NAME) . ' — One Nation. Every Sport.';
$page_desc  = $page_desc  ?? 'The official home of Rwanda sports — leagues, fixtures, live scores and results.';
$page_class = $page_class ?? '';

// Ticker items from live/upcoming matches
$ticker_items = [];
if ($conn) {
    $r = mysqli_query($conn,
        "SELECT f.home_score,f.away_score,f.status,f.match_date,
                ht.name h, at.name a, l.name ln, sp.icon sico
         FROM fixtures f
         JOIN teams ht ON ht.id=f.home_team_id
         JOIN teams at ON at.id=f.away_team_id
         JOIN leagues l  ON l.id=f.league_id
         JOIN sports sp  ON sp.id=l.sport_id
         WHERE f.status IN('live','scheduled') AND f.match_date >= DATE_SUB(NOW(),INTERVAL 3 HOUR)
         ORDER BY f.status='live' DESC, f.match_date ASC
         LIMIT 10"
    );
    if ($r) {
        while ($row = mysqli_fetch_assoc($r)) {
            if ($row['status'] === 'live') {
                $ticker_items[] = $row['sico'] . ' LIVE: ' . $row['h'] . ' ' . (int)$row['home_score'] . '–' . (int)$row['away_score'] . ' ' . $row['a'];
            } else {
                $ticker_items[] = $row['sico'] . ' ' . $row['h'] . ' vs ' . $row['a'] . ' · ' . date('d M H:i', strtotime($row['match_date']));
            }
        }
    }
}
if (empty($ticker_items)) {
    $ticker_items = [
        '<i data-lucide="shield" class="w-4 h-4 inline"></i> Welcome to RNSP — Rwanda National Sports Platform',
        '<i data-lucide="dribbble" class="w-4 h-4 inline"></i> Follow all your favourite leagues in one place',
        '<i data-lucide="trophy" class="w-4 h-4 inline"></i> Register your team and join official leagues',
    ];
}
$ticker_doubled = array_merge($ticker_items, $ticker_items);

// Current language
$cur_lang   = current_lang();
$lang_names = ['en' => 'EN', 'fr' => 'FR', 'rw' => 'RW', 'sw' => 'SW'];
?>
<!DOCTYPE html>
<html lang="<?= e($cur_lang) ?>" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">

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

<style>
  [x-cloak] { display: none !important; }
  .glass { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(0, 0, 0, 0.1); }
  html.dark .glass { background: rgba(15, 23, 42, 0.8); border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
  .text-glow { text-shadow: 0 0 10px rgba(239, 68, 68, 0.3); }
  html.dark .text-glow { text-shadow: 0 0 10px rgba(239, 68, 68, 0.5); }
</style>

<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='16' fill='%23ef4444'/><text y='.9em' font-size='42' font-family='Oswald' x='6' fill='white'>RN</text></svg>">
</head>
<body class="bg-slate-50 dark:bg-brand-dark text-slate-900 dark:text-slate-100 font-sans selection:bg-brand-primary selection:text-white <?= e($page_class) ?>" x-data="{ mobileMenu: false }">

<!-- ═══ LIVE TICKER ═══════════════════════════════════════════ -->
<div class="bg-brand-dark border-b border-white/10 overflow-hidden py-1.5 hidden md:block">
  <div class="container mx-auto px-4 flex items-center">
    <div class="flex items-center space-x-2 text-brand-primary text-xs font-bold uppercase tracking-widest whitespace-nowrap mr-6">
      <span class="relative flex h-2 w-2">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-primary opacity-75"></span>
        <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-primary"></span>
      </span>
      <span><?= t('live_now','Live Updates') ?></span>
    </div>
    <div class="flex-1 overflow-hidden relative">
      <div class="flex animate-marquee whitespace-nowrap space-x-12 text-xs font-medium text-slate-400">
        <?php foreach ($ticker_doubled as $item): ?>
          <span class="flex items-center"><?= $item ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<!-- ═══ HEADER ════════════════════════════════════════════════ -->
<header class="sticky top-0 z-50 glass" role="banner">
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-between h-20">

      <!-- Logo -->
      <a href="<?= e(url('index')) ?>" class="flex items-center space-x-3 group" aria-label="RNSP Home">
        <div class="bg-brand-primary text-white font-display font-bold px-3 py-1 rounded text-xl group-hover:scale-105 transition-transform">RNSP</div>
        <div class="hidden sm:block">
          <div class="font-display font-bold text-lg leading-tight uppercase tracking-tight">Rwanda Sports</div>
          <div class="text-[10px] text-slate-400 uppercase tracking-[0.2em]">National Platform</div>
        </div>
      </a>

      <!-- Desktop Navigation -->
      <nav class="hidden lg:flex items-center space-x-1" role="navigation">
        <?php
        $nav_links = [
          'index' => t('home', 'Home'),
          'sports' => t('sports', 'Sports'),
          'leagues' => t('leagues', 'Leagues'),
          'fixtures' => t('fixtures', 'Fixtures'),
          'results' => t('results', 'Results'),
          'news' => t('news', 'News'),
          'akc3/index' => t('kagame_cup', 'Kagame Cup'),
          'contact' => t('contact_us', 'Contact Us'),
        ];
        foreach ($nav_links as $url => $label):
          $clean_url = url($url);
          $is_active = strpos($_SERVER['REQUEST_URI'], $url) !== false || (basename($_SERVER['PHP_SELF']) == $url);
        ?>
          <a href="<?= e($clean_url) ?>" class="px-4 py-2 rounded-full text-sm font-semibold transition-all <?= $is_active ? 'bg-brand-primary text-white' : 'text-slate-400 hover:text-white hover:bg-white/5' ?>">
            <?= $label ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <!-- Right controls -->
      <div class="flex items-center space-x-4">
        <!-- Language Switcher -->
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

        <!-- Theme toggle (using Alpine) -->
        <button @click="document.documentElement.classList.toggle('dark'); localStorage.setItem('rnsp-theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light')" 
                class="p-2 rounded-full hover:bg-white/5 text-slate-400 transition-colors" aria-label="Toggle theme">
          <i data-lucide="moon" class="w-5 h-5 block dark:hidden"></i>
          <i data-lucide="sun" class="w-5 h-5 hidden dark:block"></i>
        </button>

        <?php if (logged_in()): ?>
          <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center space-x-2 p-1.5 rounded-full bg-white/5 border border-white/10 hover:border-brand-primary transition-all">
              <div class="w-8 h-8 rounded-full bg-brand-primary flex items-center justify-center font-bold text-xs text-white">
                <?= substr($_SESSION['user_name'] ?? 'U', 0, 1) ?>
              </div>
              <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 transition-transform" :class="open ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="open" @click.away="open = false" x-cloak x-transition class="absolute right-0 mt-2 w-48 glass rounded-xl overflow-hidden shadow-2xl py-1">
              <?php if (is_any_admin()): ?>
                <a href="<?= e(url('admin/dashboard')) ?>" class="block px-4 py-2 text-sm hover:bg-white/5">Admin Portal</a>
              <?php elseif (is_team_mgr()): ?>
                <a href="<?= e(url('team/dashboard')) ?>" class="block px-4 py-2 text-sm hover:bg-white/5">Team Manager</a>
              <?php endif; ?>
              <a href="<?= e(url('logout')) ?>" class="block px-4 py-2 text-sm text-red-400 hover:bg-white/5"><?= t('logout','Logout') ?></a>
            </div>
          </div>
        <?php else: ?>
          <a href="<?= e(url('login')) ?>" class="hidden sm:block text-sm font-bold hover:text-brand-primary transition-colors"><?= t('login','Login') ?></a>
          <a href="<?= e(url('team/register')) ?>" class="bg-brand-primary hover:bg-red-600 text-white px-5 py-2.5 rounded-full text-sm font-bold shadow-glow transition-all active:scale-95"><?= t('register','Register Team') ?></a>
        <?php endif; ?>

        <!-- Mobile hamburger -->
        <button @click="mobileMenu = true" class="lg:hidden p-2 text-slate-400" aria-label="Open menu">
          <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
      </div>

    </div>
  </div>

  <!-- Mobile Menu Overlay -->
  <div x-show="mobileMenu" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-full" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-full" class="fixed inset-0 z-[60] glass lg:hidden">
    <div class="flex flex-col h-full p-6">
      <div class="flex items-center justify-between mb-12">
        <div class="bg-brand-primary text-white font-display font-bold px-3 py-1 rounded text-xl">RNSP</div>
        <button @click="mobileMenu = false" class="p-2 text-slate-400">
          <i data-lucide="x" class="w-8 h-8"></i>
        </button>
      </div>
      <nav class="flex flex-col space-y-6">
        <?php foreach ($nav_links as $url => $label): ?>
          <a href="<?= e(url($url)) ?>" class="text-3xl font-display font-bold hover:text-brand-primary transition-colors"><?= $label ?></a>
        <?php endforeach; ?>
        <hr class="border-white/10">
        <?php if (!logged_in()): ?>
          <a href="<?= e(url('login')) ?>" class="text-xl font-bold"><?= t('login','Sign In') ?></a>
        <?php endif; ?>
      </nav>
    </div>
  </div>
</header>

<script>
  // Initialize Lucide icons
  lucide.createIcons();
</script>

