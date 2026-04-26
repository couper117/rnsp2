<?php
$_base2 = realpath(__DIR__ . '/../../');
if (!$_base2) $_base2 = dirname(dirname(__DIR__));
if (!defined('DB_HOST')) require_once $_base2 . '/config.php';
require_team();
$me     = get_me();
$myteam = get_my_team();
$pg     = basename($_SERVER['PHP_SELF'], '.php');
$admin_title = isset($admin_title) ? $admin_title : 'Team Portal';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= e($admin_title) ?> — RNSP Team Portal</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/team/css/team.css">
<script src="https://unpkg.com/lucide@latest"></script>
<script>(function(){var s=localStorage.getItem('rnsp-theme'),p=window.matchMedia('(prefers-color-scheme:dark)').matches,t=s||(p?'dark':'light');if(t==='dark')document.documentElement.classList.add('dark');})();</script>
</head>
<body>
<aside class="sidebar" id="teamSidebar">
  <div class="sb-brand">
    <div class="sb-logo-img">
      <?php if ($myteam && $myteam['logo']): ?>
        <img src="<?= UPLOAD_URL ?>logos/<?= e($myteam['logo']) ?>" alt="" style="width:100%;height:100%;object-fit:cover">
      <?php else: ?>
        <div class="sb-logo-ph" style="display:flex;align-items:center;justify-content:center;height:100%;"><i data-lucide="shield" style="width:24px;height:24px;color:var(--gold);"></i></div>
      <?php endif; ?>
    </div>
    <div>
      <div class="sb-team-name"><?= e($myteam['name'] ?? 'My Team') ?></div>
      <?php if ($myteam): ?><div style="font-size:.6rem;margin-top:2px"><?= status_badge($myteam['status']) ?></div><?php endif; ?>
    </div>
  </div>
  <nav class="sb-nav">
    <a class="sb-link <?= $pg==='dashboard'?'active':'' ?>" href="<?= BASE_URL ?>/team/dashboard.php"><span class="sb-icon"></span>Dashboard</a>
    <a class="sb-link <?= $pg==='profile'?'active':'' ?>" href="<?= BASE_URL ?>/team/profile.php"><span class="sb-icon"><i data-lucide="trophy" class="w-4 h-4 inline"></i></span>Team Profile</a>
    <a class="sb-link <?= in_array($pg,['players','upload_doc'])?'active':'' ?>" href="<?= BASE_URL ?>/team/players.php"><span class="sb-icon"><i data-lucide="users" class="w-4 h-4 inline"></i></span>Players &amp; Docs</a>
    <a class="sb-link <?= $pg==='leagues'?'active':'' ?>" href="<?= BASE_URL ?>/team/leagues.php"><span class="sb-icon"><i data-lucide="medal" class="w-4 h-4 inline"></i></span>Join a League</a>
    <a class="sb-link <?= $pg==='fixtures'?'active':'' ?>" href="<?= BASE_URL ?>/team/fixtures.php"><span class="sb-icon"><i data-lucide="calendar" class="w-4 h-4 inline"></i></span>Our Fixtures</a>
    <a class="sb-link <?= $pg==='change_password'?'active':'' ?>" href="<?= BASE_URL ?>/team/change_password.php"><span class="sb-icon"><i data-lucide="key" class="w-4 h-4 inline"></i></span>Password</a>
    <a class="sb-link" href="<?= BASE_URL ?>/logout.php"><span class="sb-icon"><i data-lucide="power" class="w-4 h-4 inline"></i></span>Logout</a>
  </nav>
  <div class="sb-foot" style="font-size:.72rem;color:var(--muted);padding:14px"><?= e($me['full_name'] ?? '') ?></div>
</aside>
<header class="topbar">
  <div style="display:flex;align-items:center;gap:10px">
    <button id="mobToggle" onclick="document.getElementById('teamSidebar').classList.toggle('open')"
            style="display:none;background:none;border:1.5px solid var(--border);border-radius:6px;padding:5px 8px;cursor:pointer;color:var(--text);font-size:.9rem"><i data-lucide="menu" class="w-4 h-4 inline"></i></button>
    <span class="tb-title">Team Portal / <span><?= e($admin_title) ?></span></span>
  </div>
  <div class="tb-right">
    <a href="<?= BASE_URL ?>/index.php" target="_blank" style="font-size:.72rem;color:var(--muted);text-decoration:none"><i data-lucide="globe" class="w-4 h-4 inline"></i> Public Site</a>
    <button id="themeBtn" class="theme-btn" title="Toggle theme"><i data-lucide="moon" class="w-4 h-4 inline"></i></button>
  </div>
</header>
<main class="team-main">
