<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Dashboard';
require_admin();
$me = get_me();

// Stats
$stats = [
    'sports'    => db_val("SELECT COUNT(*) c FROM sports WHERE active=1"),
    'leagues'   => db_val("SELECT COUNT(*) c FROM leagues WHERE active=1"),
    'teams'     => db_val("SELECT COUNT(*) c FROM teams WHERE active=1"),
    'players'   => db_val("SELECT COUNT(*) c FROM players WHERE active=1"),
    'fixtures'  => db_val("SELECT COUNT(*) c FROM fixtures"),
    'live'      => db_val("SELECT COUNT(*) c FROM fixtures WHERE status='live'"),
    'pending_teams' => db_val("SELECT COUNT(*) c FROM teams WHERE status='pending'"),
    'pending_docs'  => db_val("SELECT COUNT(*) c FROM player_documents WHERE status='pending'"),
    'new_msgs'      => db_val("SELECT COUNT(*) c FROM contacts WHERE status='new'"),
    'new_regs'      => db_val("SELECT COUNT(*) c FROM team_registrations WHERE status='pending'"),
];

// Recent applications
$recent_apps = db_rows("SELECT tr.*,t.name tname,l.name lname,sp.name spname FROM team_registrations tr JOIN teams t ON t.id=tr.team_id JOIN leagues l ON l.id=tr.league_id JOIN sports sp ON sp.id=l.sport_id ORDER BY tr.submitted_at DESC LIMIT 6");

// Recent results
$recent_results = db_rows("SELECT f.*,ht.name hn,at.name an,l.name ln FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id WHERE f.status='completed' ORDER BY f.match_date DESC LIMIT 6");

// Live matches
$live_matches = db_rows("SELECT f.*,ht.name hn,at.name an,l.name ln FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id WHERE f.status='live' ORDER BY f.match_date DESC");

include __DIR__ . '/includes/ah.php';
?>

<div class="page-hd">
  <div>
    <h1><?= t('welcome_back', 'Welcome back') ?>, <span><?= e(explode(' ',$me['full_name']??'Admin')[0]) ?></span></h1>
    <div class="page-hd-sub"><?= date('l, d F Y') ?> — <?= t('admin_panel', 'RNSP Admin Panel') ?></div>
  </div>
  <div class="hd-acts">
    <a href="<?= BASE_URL ?>/admin/add_fixture.php" class="btn btn-red btn-sm">+ <?= t('add_fixture', 'Add Fixture') ?></a>
    <a href="<?= BASE_URL ?>/admin/add_news.php"    class="btn btn-outline btn-sm">+ <?= t('news_post', 'News Post') ?></a>
  </div>
</div>

<?php if ($stats['live']): ?>
<div class="alert alert-error" style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
  <span style="font-size:1.2rem"><i data-lucide="radio" class="w-4 h-4 inline text-red-500"></i></span>
  <div><strong><?= $stats['live'] ?> <?= t('matches_live_alert', 'match(es) are LIVE right now!') ?></strong></div>
  <a href="<?= BASE_URL ?>/admin/live_match.php" class="btn btn-red btn-sm" style="margin-left:auto"><?= t('manage_live', 'Manage Live') ?> <i data-lucide="arrow-right" class="w-4 h-4 inline"></i></a>
</div>
<?php endif; ?>

<!-- Stat Cards -->
<div class="stat-cards">
  <div class="sc"><div class="sc-n"><?= $stats['teams'] ?></div><div class="sc-l"><?= t('total_teams', 'Total Teams') ?></div><div class="sc-ico"><i data-lucide="shield"></i></div></div>
  <div class="sc g"><div class="sc-n"><?= $stats['players'] ?></div><div class="sc-l"><?= t('players_registered', 'Players Registered') ?></div><div class="sc-ico"><i data-lucide="users"></i></div></div>
  <div class="sc b"><div class="sc-n"><?= $stats['leagues'] ?></div><div class="sc-l"><?= t('active_leagues', 'Active Leagues') ?></div><div class="sc-ico"><i data-lucide="trophy"></i></div></div>
  <div class="sc y"><div class="sc-n"><?= $stats['fixtures'] ?></div><div class="sc-l"><?= t('total_fixtures', 'Total Fixtures') ?></div><div class="sc-ico"><i data-lucide="calendar"></i></div></div>
</div>

<!-- Alerts -->
<?php if ($stats['pending_teams'] || $stats['pending_docs'] || $stats['new_msgs'] || $stats['new_regs']): ?>
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px">
  <?php if ($stats['pending_teams']): ?>
  <a href="<?= BASE_URL ?>/admin/teams.php?status=pending" style="text-decoration:none;background:var(--gold-glow,rgba(217,119,6,.1));border:1.5px solid rgba(217,119,6,.3);border-radius:var(--r2);padding:14px;display:block">
    <div style="font-size:1.4rem;margin-bottom:4px"><i data-lucide="hourglass" class="w-4 h-4 inline"></i></div>
    <div style="font-family:var(--fh);font-size:1.5rem;font-weight:800;color:var(--gold)"><?= $stats['pending_teams'] ?></div>
    <div style="font-size:.68rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px"><?= t('teams_pending', 'Teams Pending') ?></div>
  </a>
  <?php endif; ?>
  <?php if ($stats['pending_docs']): ?>
  <a href="<?= BASE_URL ?>/admin/documents.php?status=pending" style="text-decoration:none;background:rgba(220,38,38,.08);border:1.5px solid rgba(220,38,38,.25);border-radius:var(--r2);padding:14px;display:block">
    <div style="font-size:1.4rem;margin-bottom:4px"><i data-lucide="file-text" class="w-4 h-4 inline"></i></div>
    <div style="font-family:var(--fh);font-size:1.5rem;font-weight:800;color:var(--red)"><?= $stats['pending_docs'] ?></div>
    <div style="font-size:.68rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px"><?= t('docs_to_review', 'Docs to Review') ?></div>
  </a>
  <?php endif; ?>
  <?php if ($stats['new_regs']): ?>
  <a href="<?= BASE_URL ?>/admin/team_registrations.php" style="text-decoration:none;background:rgba(37,99,235,.08);border:1.5px solid rgba(37,99,235,.25);border-radius:var(--r2);padding:14px;display:block">
    <div style="font-size:1.4rem;margin-bottom:4px"><i data-lucide="edit-3" class="w-4 h-4 inline"></i></div>
    <div style="font-family:var(--fh);font-size:1.5rem;font-weight:800;color:var(--blue)"><?= $stats['new_regs'] ?></div>
    <div style="font-size:.68rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px"><?= t('league_requests', 'League Requests') ?></div>
  </a>
  <?php endif; ?>
  <?php if ($stats['new_msgs']): ?>
  <a href="<?= BASE_URL ?>/admin/contacts.php" style="text-decoration:none;background:rgba(22,163,74,.08);border:1.5px solid rgba(22,163,74,.25);border-radius:var(--r2);padding:14px;display:block">
    <div style="font-size:1.4rem;margin-bottom:4px"><i data-lucide="mail" class="w-4 h-4 inline"></i></div>
    <div style="font-family:var(--fh);font-size:1.5rem;font-weight:800;color:var(--green)"><?= $stats['new_msgs'] ?></div>
    <div style="font-size:.68rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px"><?= t('new_messages', 'New Messages') ?></div>
  </a>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- Quick Actions -->
<div class="card" style="margin-bottom:20px">
  <div class="card-header"><h3>// <?= t('quick_actions', 'Quick Actions') ?></h3></div>
  <div class="card-body" style="display:flex;gap:10px;flex-wrap:wrap">
    <a href="add_fixture.php"          class="btn btn-outline btn-sm"><i data-lucide="calendar" class="w-4 h-4 inline"></i> <?= t('add_fixture', 'Add Fixture') ?></a>
    <a href="enter_result.php"         class="btn btn-outline btn-sm"><i data-lucide="shield" class="w-4 h-4 inline"></i> <?= t('enter_result', 'Enter Result') ?></a>
    <a href="live_match.php"           class="btn btn-outline btn-sm"><i data-lucide="radio" class="w-4 h-4 inline text-red-500"></i> <?= t('live_match', 'Live Match') ?></a>
    <a href="lineups.php"              class="btn btn-outline btn-sm"><i data-lucide="clipboard-list" class="w-4 h-4 inline"></i> <?= t('set_lineup', 'Set Lineup') ?></a>
    <a href="add_news.php"             class="btn btn-outline btn-sm"><i data-lucide="newspaper" class="w-4 h-4 inline"></i> <?= t('add_news', 'Add News') ?></a>
    <a href="teams.php?status=pending" class="btn btn-outline btn-sm"><i data-lucide="hourglass" class="w-4 h-4 inline"></i> <?= t('pending_teams', 'Pending Teams') ?></a>
    <a href="documents.php"            class="btn btn-outline btn-sm"><i data-lucide="file-text" class="w-4 h-4 inline"></i> <?= t('review_docs', 'Review Docs') ?></a>
    <a href="akc3_dashboard.php"       class="btn btn-outline btn-sm"><i data-lucide="school" class="w-4 h-4 inline"></i> <?= t('kagame_cup', 'Kagame Cup') ?></a>
    <?php if (is_superadmin()): ?>
    <a href="settings.php"             class="btn btn-outline btn-sm"><i data-lucide="settings" class="w-4 h-4 inline"></i> <?= t('settings', 'Settings') ?></a>
    <?php endif; ?>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

  <!-- Recent Results -->
  <div class="card">
    <div class="card-header">
      <h3><?= t('recent_results', 'Recent Results') ?></h3>
      <a href="results.php" class="btn btn-ghost btn-sm"><?= t('all', 'All') ?> <i data-lucide="arrow-right" class="w-4 h-4 inline"></i></a>
    </div>
    <?php if (empty($recent_results)): ?>
    <div class="empty-state"><div class="empty-icon"><i data-lucide="inbox" class="w-4 h-4 inline"></i></div><p><?= t('no_results_yet', 'No results yet.') ?></p></div>
    <?php else: ?>
    <table class="tbl">
      <thead><tr><th><?= t('match', 'Match') ?></th><th><?= t('league', 'League') ?></th><th><?= t('score', 'Score') ?></th></tr></thead>
      <tbody>
      <?php foreach ($recent_results as $r): ?>
      <tr>
        <td style="font-size:.82rem;font-weight:600"><?= e($r['hn']) ?> vs <?= e($r['an']) ?></td>
        <td style="font-size:.74rem;color:var(--muted)"><?= e($r['ln']) ?></td>
        <td style="font-family:var(--fh);font-size:1.1rem;font-weight:700;color:var(--gold)"><?= score_display($r['home_score'],$r['away_score']) ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

  <!-- Recent Team Applications -->
  <div class="card">
    <div class="card-header">
      <h3><?= t('league_applications', 'League Applications') ?></h3>
      <a href="team_registrations.php" class="btn btn-ghost btn-sm"><?= t('all', 'All') ?> <i data-lucide="arrow-right" class="w-4 h-4 inline"></i></a>
    </div>
    <?php if (empty($recent_apps)): ?>
    <div class="empty-state"><div class="empty-icon"><i data-lucide="inbox" class="w-4 h-4 inline"></i></div><p><?= t('no_applications_yet', 'No applications yet.') ?></p></div>
    <?php else: ?>
    <table class="tbl">
      <thead><tr><th><?= t('team', 'Team') ?></th><th><?= t('league', 'League') ?></th><th><?= t('status', 'Status') ?></th></tr></thead>
      <tbody>
      <?php foreach ($recent_apps as $a): ?>
      <tr>
        <td style="font-weight:600;font-size:.82rem"><?= e($a['tname']) ?></td>
        <td style="font-size:.74rem;color:var(--muted)"><?= e($a['lname']) ?></td>
        <td><?= status_badge($a['status']) ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/includes/af.php'; ?>
