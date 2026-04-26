<?php
// Robust path — works regardless of how PHP resolves __DIR__
$_base = realpath(__DIR__ . '/../../');
if (!$_base) $_base = dirname(dirname(__DIR__));
if (!defined('DB_HOST')) require_once $_base . '/config.php';
require_admin();
$me  = get_me();
$pg  = basename($_SERVER['PHP_SELF'], '.php');
$admin_title = isset($admin_title) ? $admin_title : 'Admin Panel';
$is_sa = is_superadmin();
$cnt_teams = $cnt_docs = $cnt_msgs = $cnt_live = $cnt_regs = 0;
if ($conn) {
    $cnt_teams = db_val("SELECT COUNT(*) c FROM teams WHERE status='pending'");
    $cnt_docs  = db_val("SELECT COUNT(*) c FROM player_documents WHERE status='pending'");
    $cnt_msgs  = db_val("SELECT COUNT(*) c FROM contacts WHERE status='new'");
    $cnt_live  = db_val("SELECT COUNT(*) c FROM fixtures WHERE status='live'");
    $cnt_regs  = db_val("SELECT COUNT(*) c FROM team_registrations WHERE status='pending'");
}

// Pass CSRF token for API calls
$csrf_token = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= e($admin_title) ?> — RNSP Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/admin/css/admin.css">
<script>
(function(){
  var s = localStorage.getItem('rnsp-theme');
  var p = window.matchMedia('(prefers-color-scheme:dark)').matches;
  var t = s || (p ? 'dark' : 'light');
  if (t === 'dark') document.documentElement.classList.add('dark');
})();
</script>
<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
window.RNSP_ADMIN = { csrf: '<?= e($csrf_token) ?>', baseUrl: '<?= e(BASE_URL) ?>' };
document.addEventListener('DOMContentLoaded', function() { lucide.createIcons(); });
</script>
<?php if (!empty($extra_css)) echo $extra_css; ?>
</head>
<body>

<aside class="sidebar" id="adminSidebar">
  <!-- Mobile Close Overlay -->
  <div class="sidebar-overlay" id="sidebarOverlay" onclick="document.getElementById('adminSidebar').classList.remove('open')"></div>
  <div class="sb-brand">
    <div class="sb-logo">RNSP</div>
    <div>
      <div class="sb-title">Admin Panel</div>
      <div class="sb-role"><?= $is_sa ? '<i data-lucide="star" class="w-4 h-4 inline text-yellow-400"></i> Super Admin' : '<i data-lucide="trophy" class="w-4 h-4 inline"></i> League Admin' ?></div>
    </div>
  </div>

  <nav class="sb-nav">
    <div class="sb-section">// Main</div>
    <a class="sb-link <?= $pg==='dashboard'?'active':'' ?>" href="<?= e(url('admin/dashboard')) ?>"><span class="sb-icon"></span><?= t('dashboard', 'Dashboard') ?></a>

    <div class="sb-section">// Competitions</div>
    <?php if ($is_sa): ?>
    <a class="sb-link <?= in_array($pg,['sports','add_sport'])?'active':'' ?>" href="<?= e(url('admin/sports')) ?>"><span class="sb-icon"><i data-lucide="medal" class="w-4 h-4 inline"></i></span>Sports</a>
    <?php endif; ?>
    <a class="sb-link <?= in_array($pg,['leagues','add_league','edit_league'])?'active':'' ?>" href="<?= e(url('admin/leagues')) ?>"><span class="sb-icon"><i data-lucide="trophy" class="w-4 h-4 inline"></i></span>Leagues</a>
    <a class="sb-link <?= in_array($pg,['fixtures','add_fixture','edit_fixture'])?'active':'' ?>" href="<?= e(url('admin/fixtures')) ?>"><span class="sb-icon"><i data-lucide="calendar" class="w-4 h-4 inline"></i></span>Fixtures</a>
    <a class="sb-link <?= $pg==='enter_result'?'active':'' ?>" href="<?= e(url('admin/enter_result')) ?>">
      <span class="sb-icon"><i data-lucide="shield" class="w-4 h-4 inline"></i></span>Enter Results
      <?php if ($cnt_live): ?><span class="sb-badge"><?= $cnt_live ?> Live</span><?php endif; ?>
    </a>
    <a class="sb-link <?= $pg==='live_match'?'active':'' ?>" href="<?= e(url('admin/live_match')) ?>">
      <span class="sb-icon"><i data-lucide="radio" class="w-4 h-4 inline text-red-500"></i></span>Live Match
      <?php if ($cnt_live): ?><span class="sb-badge"><?= $cnt_live ?></span><?php endif; ?>
    </a>
    <a class="sb-link <?= $pg==='lineups'?'active':'' ?>" href="<?= e(url('admin/lineups')) ?>"><span class="sb-icon"><i data-lucide="clipboard-list" class="w-4 h-4 inline"></i></span>Lineups</a>
    <a class="sb-link <?= $pg==='standings'?'active':'' ?>" href="<?= e(url('admin/standings')) ?>"><span class="sb-icon"></span>Standings</a>

    <div class="sb-section">// Teams &amp; Players</div>
    <a class="sb-link <?= in_array($pg,['teams','view_team'])?'active':'' ?>" href="<?= e(url('admin/teams')) ?>">
      <span class="sb-icon"><i data-lucide="shield" class="w-4 h-4 inline"></i></span>Teams
      <?php if ($cnt_teams): ?><span class="sb-badge"><?= $cnt_teams ?></span><?php endif; ?>
    </a>
    <a class="sb-link <?= $pg==='players'?'active':'' ?>" href="<?= e(url('admin/players')) ?>"><span class="sb-icon"></span>Players</a>
    <a class="sb-link <?= in_array($pg,['documents','view_document'])?'active':'' ?>" href="<?= e(url('admin/documents')) ?>">
      <span class="sb-icon"><i data-lucide="file-text" class="w-4 h-4 inline"></i></span>Documents
      <?php if ($cnt_docs): ?><span class="sb-badge"><?= $cnt_docs ?></span><?php endif; ?>
    </a>
    <a class="sb-link <?= $pg==='team_registrations'?'active':'' ?>" href="<?= e(url('admin/team_registrations')) ?>">
      <span class="sb-icon"><i data-lucide="edit-3" class="w-4 h-4 inline"></i></span>Registrations
      <?php if ($cnt_regs): ?><span class="sb-badge"><?= $cnt_regs ?></span><?php endif; ?>
    </a>
    <a class="sb-link <?= $pg==='transfers'?'active':'' ?>" href="<?= e(url('admin/transfers')) ?>"><span class="sb-icon"><i data-lucide="refresh-cw" class="w-4 h-4 inline"></i></span>Transfers</a>

    <div class="sb-section">// Content</div>
    <a class="sb-link <?= in_array($pg,['news','add_news','edit_news'])?'active':'' ?>" href="<?= e(url('admin/news')) ?>"><span class="sb-icon"><i data-lucide="newspaper" class="w-4 h-4 inline"></i></span>News</a>
    <a class="sb-link <?= $pg==='contacts'?'active':'' ?>" href="<?= e(url('admin/contacts')) ?>">
      <span class="sb-icon"><i data-lucide="mail" class="w-4 h-4 inline"></i></span>Messages
      <?php if ($cnt_msgs): ?><span class="sb-badge"><?= $cnt_msgs ?></span><?php endif; ?>
    </a>
    <a class="sb-link <?= in_array($pg,['pages','edit_page'])?'active':'' ?>" href="<?= e(url('admin/pages')) ?>"><span class="sb-icon"><i data-lucide="file-text" class="w-4 h-4 inline"></i></span>Pages</a>

    <?php if ($is_sa): ?>
    <div class="sb-section">// System</div>
    <a class="sb-link <?= $pg==='users'?'active':'' ?>" href="<?= e(url('admin/users')) ?>"><span class="sb-icon"><i data-lucide="users" class="w-4 h-4 inline"></i></span>Users</a>
    <a class="sb-link <?= $pg==='federations'?'active':'' ?>" href="<?= e(url('admin/federations')) ?>"><span class="sb-icon"><i data-lucide="landmark" class="w-4 h-4 inline"></i></span>Federations</a>
    <a class="sb-link <?= $pg==='venues'?'active':'' ?>" href="<?= e(url('admin/venues')) ?>"><span class="sb-icon"><i data-lucide="map" class="w-4 h-4 inline"></i></span>Venues</a>
    <a class="sb-link <?= $pg==='settings'?'active':'' ?>" href="<?= e(url('admin/settings')) ?>"><span class="sb-icon"><i data-lucide="settings" class="w-4 h-4 inline"></i></span>Settings</a>
    <a class="sb-link <?= $pg==='activity'?'active':'' ?>" href="<?= e(url('admin/activity')) ?>"><span class="sb-icon"><i data-lucide="clipboard-list" class="w-4 h-4 inline"></i></span>Activity Log</a>
    <?php endif; ?>

    <div class="sb-section">// Kagame Cup</div>
    <a class="sb-link <?= $pg==='akc3_dashboard'?'active':'' ?>" href="<?= e(url('admin/akc3_dashboard')) ?>"><span class="sb-icon"><i data-lucide="school" class="w-4 h-4 inline"></i></span>AKC3 Kagame Cup</a>

    <div class="sb-section">// Account</div>
    <a class="sb-link <?= $pg==='change_password'?'active':'' ?>" href="<?= e(url('admin/change_password')) ?>"><span class="sb-icon"><i data-lucide="key" class="w-4 h-4 inline"></i></span>Password</a>
    <a class="sb-link" href="<?= e(url('logout')) ?>"><span class="sb-icon"><i data-lucide="power" class="w-4 h-4 inline"></i></span>Logout</a>
  </nav>

  <div class="sb-foot">
    <div class="sb-user">
      
      <div>
        <div class="sb-user-name"><?= e($me['full_name'] ?? 'Admin') ?></div>
        <div class="sb-user-role"><?= e($me['role'] ?? '') ?></div>
      </div>
    </div>
    <a href="<?= e(url('logout')) ?>" class="btn btn-ghost btn-sm btn-block"><i data-lucide="power" class="w-4 h-4 inline"></i> Sign Out</a>
  </div>
</aside>

<header class="topbar">
  <div class="tb-left">
    <button id="sideToggle" onclick="document.getElementById('adminSidebar').classList.toggle('open')"
            style="background:none;border:1.5px solid var(--border);border-radius:6px;padding:6px 10px;cursor:pointer;color:var(--text);font-size:.9rem;line-height:1"><i data-lucide="menu" class="w-4 h-4 inline"></i></button>
    <span class="tb-breadcrumb">RNSP Admin / <span><?= e($admin_title) ?></span></span>
  </div>
  <div class="tb-right">
    <?php
    $cur_lang   = current_lang();
    $lang_names = ['en' => 'EN', 'fr' => 'FR', 'rw' => 'RW', 'sw' => 'SW'];
    ?>
    <select onchange="if(this.value) window.location.href='?setlang='+this.value;" style="background:var(--surface);color:var(--text);border:1px solid var(--border);border-radius:4px;padding:4px 8px;font-size:12px;font-weight:bold;outline:none;cursor:pointer;">
      <?php foreach ($lang_names as $code => $label): ?>
        <option value="<?= $code ?>" <?= $cur_lang === $code ? 'selected' : '' ?>><?= $label ?></option>
      <?php endforeach; ?>
    </select>

    <?php if ($cnt_live): ?>
      <a href="<?= e(url('admin/live_match')) ?>" class="tb-btn" style="color:var(--red)"><i data-lucide="radio" class="w-4 h-4 inline text-red-500"></i> <?= $cnt_live ?> Live</a>
    <?php endif; ?>
    <?php if ($cnt_teams): ?>
      <a href="<?= e(url('admin/teams')) ?>?status=pending" class="tb-btn"><i data-lucide="hourglass" class="w-4 h-4 inline"></i> <?= $cnt_teams ?> Teams</a>
    <?php endif; ?>
    <a href="<?= e(url('index')) ?>" target="_blank" class="tb-btn"><i data-lucide="globe" class="w-4 h-4 inline"></i> Site</a>
    <button id="themeBtn" class="theme-btn" title="Toggle light/dark"><i data-lucide="moon" class="w-4 h-4 inline"></i></button>
  </div>
</header>

<main class="admin-main">
