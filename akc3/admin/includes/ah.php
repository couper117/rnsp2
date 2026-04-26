<?php
/**
 * admin/includes/ah.php — Admin Header (included at top of every admin page)
 * ---------------------------------------------------------------------------
 * Renders:
 *   • HTML <head> with admin CSS
 *   • Mobile sidebar overlay (dark backdrop)
 *   • Sidebar navigation (logo, nav links, user info at bottom)
 *   • Topbar (page title, hamburger button, view-site link, avatar)
 *   • Opens the .page-content div
 *
 * Variables expected from parent:  $admin_title (string)
 * Auth: calls require_login() — redirects to login.php if not logged in
 * ---------------------------------------------------------------------------
 */

// Robust path — works regardless of how PHP resolves __DIR__
$_base = realpath(__DIR__ . '/../../');
if (!$_base) $_base = dirname(dirname(__DIR__));
if (!defined('AKC_DB_HOST')) require_once $_base . '/config.php';

if (!defined('PUBLIC_PAGE')) require_login();
$_me = get_me();
$_ini = '';
if ($_me) {
    $parts = explode(' ', $_me['full_name'] ?? 'A');
    $_ini = strtoupper(substr($parts[0],0,1) . (isset($parts[1]) ? substr($parts[1],0,1) : ''));
}
$_pt = $admin_title ?? 'Admin';

function aon($files) {
    $cur = basename($_SERVER['PHP_SELF'] ?? '');
    return (is_array($files) ? in_array($cur,$files) : $cur===$files) ? 'on' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($_pt) ?> | KC Admin</title>
<link rel="stylesheet" href="css/admin.css">
<script src="https://unpkg.com/lucide@latest"></script>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='5' fill='%23C8952B'/><text x='16' y='22' text-anchor='middle' font-size='13' font-weight='900' font-family='sans-serif' fill='%2306122A'>KC</text></svg>">
<script>
(function(){
  var s=localStorage.getItem('rnsp-theme');
  var p=window.matchMedia('(prefers-color-scheme:dark)').matches;
  var t=s||(p?'dark':'light');
  if(t==='dark') document.documentElement.classList.add('dark');
})();
</script>
</head>
<body>

<!-- Mobile overlay -->
<div class="sb-overlay" id="sbOverlay"></div>

<div class="aw">

<!-- SIDEBAR -->
<aside class="sb" id="sb">
  <div class="sb-brand">
    <div class="sb-brand-icon">KC</div>
    <div class="sb-brand-text">
      <div class="sb-logo">KAGAME CUP</div>
      <div class="sb-sub">Admin Panel</div>
    </div>
  </div>
  <nav class="sb-nav">
    <div class="sb-group">Overview</div>
    <a href="dashboard.php" class="<?= aon('dashboard.php') ?>"><span class="sb-ico"><i data-lucide="layout-dashboard" class="w-4 h-4 inline"></i></span> Dashboard</a>

    <div class="sb-group">Registration</div>
    <a href="import.php" class="<?= aon('import.php') ?>"><span class="sb-ico"><i data-lucide="download" class="w-4 h-4 inline"></i></span> Import CSV</a>
    <a href="schools.php" class="<?= aon(['schools.php','add_school.php','edit_school.php','view_school.php']) ?>"><span class="sb-ico"><i data-lucide="school" class="w-4 h-4 inline"></i></span> Schools</a>
    <a href="teams.php" class="<?= aon(['teams.php','add_team.php','edit_team.php']) ?>"><span class="sb-ico"><i data-lucide="trophy" class="w-4 h-4 inline"></i></span> Teams</a>
    <a href="players.php" class="<?= aon(['players.php','add_player.php','edit_player.php']) ?>"><span class="sb-ico"><i data-lucide="footprints" class="w-4 h-4 inline"></i></span> Players</a>

    <div class="sb-group">Competition</div>
    <a href="competitions.php" class="<?= aon(['competitions.php','add_competition.php','edit_competition.php']) ?>"><span class="sb-ico"><i data-lucide="medal" class="w-4 h-4 inline"></i></span> Competitions</a>
    <a href="fixtures.php" class="<?= aon(['fixtures.php','add_fixture.php','edit_fixture.php']) ?>"><span class="sb-ico"><i data-lucide="calendar" class="w-4 h-4 inline"></i></span> Fixtures</a>
    <a href="results.php" class="<?= aon(['results.php','enter_result.php']) ?>"><span class="sb-ico"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i></span> Results</a>
    <a href="standings.php" class="<?= aon('standings.php') ?>"><span class="sb-ico"><i data-lucide="clipboard-list" class="w-4 h-4 inline"></i></span> Standings</a>

    <div class="sb-group">Content</div>
    <a href="announcements.php" class="<?= aon(['announcements.php','add_announcement.php','edit_announcement.php']) ?>"><span class="sb-ico"><i data-lucide="megaphone" class="w-4 h-4 inline"></i></span> Announcements</a>
    <a href="pages.php" class="<?= aon(['pages.php','edit_page.php']) ?>"><span class="sb-ico"><i data-lucide="file-text" class="w-4 h-4 inline"></i></span> Pages</a>
    <a href="sports_mgr.php" class="<?= aon('sports_mgr.php') ?>"><span class="sb-ico"><i data-lucide="shield" class="w-4 h-4 inline"></i></span> Sports</a>

    <div class="sb-group">System</div>
    <a href="settings.php" class="<?= aon('settings.php') ?>"><span class="sb-ico"></span> Site Settings</a>
    <a href="users.php" class="<?= aon('users.php') ?>"><span class="sb-ico"></span> Users</a>
    <a href="change_password.php" class="<?= aon('change_password.php') ?>"><span class="sb-ico"><i data-lucide="key" class="w-4 h-4 inline"></i></span> Password</a>
    <a href="activity.php" class="<?= aon('activity.php') ?>"><span class="sb-ico"></span> Activity Log</a>
  </nav>
  <div class="sb-foot">
    <div><?= e($_me['full_name'] ?? 'Admin') ?></div>
    <div>
      <span class="badge b-gd"><?= e(ucfirst($_me['role'] ?? 'admin')) ?></span>
      <a href="../logout.php">Logout</a>
    </div>
  </div>
</aside>

<!-- MAIN -->
<div class="main">
  <div class="topbar">
    <div style="display:flex;align-items:center;gap:10px;min-width:0">
      <button id="sbToggle" aria-label="Toggle menu"><i data-lucide="menu" class="w-4 h-4 inline"></i></button>
      <div class="topbar-title"><?= e($_pt) ?></div>
    </div>
    <div class="topbar-r">
      <?php
      $cur_lang   = current_lang();
      $lang_names = ['en' => 'EN', 'fr' => 'FR', 'rw' => 'RW', 'sw' => 'SW'];
      ?>
      <select onchange="if(this.value) window.location.href='?setlang='+this.value;" style="background:var(--surface);color:var(--navy);border:1px solid var(--border);border-radius:4px;padding:4px 8px;font-size:12px;font-weight:bold;outline:none;cursor:pointer;margin-right:12px;">
        <?php foreach ($lang_names as $code => $label): ?>
          <option value="<?= $code ?>" <?= $cur_lang === $code ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
      </select>

      <a href="../index.php" target="_blank" class="btn btn-o btn-sm"><i data-lucide="globe" class="w-4 h-4 inline"></i> Site</a>
      
      <span class="topbar-user"><?= e($_me['full_name'] ?? '') ?></span>
    </div>
  </div>
  <div class="page-content">
    <?php if (!empty($DB_ERROR)): ?>
      <div class="alert alert-err"><i data-lucide="alert-triangle" class="w-4 h-4 inline text-yellow-500"></i> <?= e($DB_ERROR) ?> — Please edit <code>config.php</code></div>
    <?php endif; ?>

