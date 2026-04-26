<?php
/**
 * admin/dashboard.php — Main Admin Dashboard
 * ─────────────────────────────────────────────
 * Shows:
 *   • 4 stat cards: total schools, teams, players, fixtures
 *   • Quick action buttons (add school, import CSV, add fixture, etc.)
 *   • Recent fixtures table
 *   • Recent activity log (last 10 actions)
 * ─────────────────────────────────────────────
 */

$admin_title = 'Dashboard';
require_once __DIR__ . '/../config.php';
require_login();
include __DIR__ . '/includes/ah.php';

function sc($conn, $table, $where = '') {
    if (!$conn) return 0;
    $r = mysqli_query($conn, "SELECT COUNT(*) c FROM `$table`" . ($where ? " WHERE $where" : ''));
    return $r ? (int)mysqli_fetch_assoc($r)['c'] : 0;
}
$s = [
    'schools'       => sc($conn,'schools','active=1'),
    'teams'         => sc($conn,'teams','active=1'),
    'players'       => sc($conn,'players','active=1'),
    'fixtures'      => sc($conn,'fixtures'),
    'results'       => sc($conn,'results'),
    'competitions'  => sc($conn,'competitions'),
    'announcements' => sc($conn,'announcements','published=1'),
    'users'         => sc($conn,'users','active=1'),
];
$recent_schools = [];
if ($conn) {
    $r = mysqli_query($conn,"SELECT s.*,p.name pn FROM schools s LEFT JOIN provinces p ON s.province_id=p.id WHERE s.active=1 ORDER BY s.created_at DESC LIMIT 7");
    while ($r && $row = mysqli_fetch_assoc($r)) $recent_schools[] = $row;
}
$logs = [];
if ($conn) {
    $r = mysqli_query($conn,"SELECT l.*,u.full_name uname FROM activity_log l LEFT JOIN users u ON l.user_id=u.id ORDER BY l.created_at DESC LIMIT 9");
    while ($r && $row = mysqli_fetch_assoc($r)) $logs[] = $row;
}
?>

<!-- STAT CARDS -->
<div class="stat-row">
  <div class="sc"><div><div class="sc-n"><?= $s['schools'] ?></div><div class="sc-l"><?= t('schools', 'Schools') ?></div></div><div class="sc-i"><i data-lucide="school" class="w-4 h-4 inline"></i></div></div>
  <div class="sc gd"><div><div class="sc-n"><?= $s['teams'] ?></div><div class="sc-l"><?= t('teams', 'Teams') ?></div></div><div class="sc-i"><i data-lucide="trophy" class="w-4 h-4 inline"></i></div></div>
  <div class="sc gr"><div><div class="sc-n"><?= $s['players'] ?></div><div class="sc-l"><?= t('players', 'Players') ?></div></div><div class="sc-i"><i data-lucide="footprints" class="w-4 h-4 inline"></i></div></div>
  <div class="sc rd"><div><div class="sc-n"><?= $s['fixtures'] ?></div><div class="sc-l"><?= t('fixtures', 'Fixtures') ?></div></div><div class="sc-i"><i data-lucide="calendar" class="w-4 h-4 inline"></i></div></div>
  <div class="sc"><div><div class="sc-n"><?= $s['results'] ?></div><div class="sc-l"><?= t('results', 'Results') ?></div></div><div class="sc-i"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i></div></div>
  <div class="sc gd"><div><div class="sc-n"><?= $s['competitions'] ?></div><div class="sc-l"><?= t('competitions', 'Competitions') ?></div></div><div class="sc-i"><i data-lucide="medal" class="w-4 h-4 inline"></i></div></div>
  <div class="sc gr"><div><div class="sc-n"><?= $s['announcements'] ?></div><div class="sc-l"><?= t('news_posts', 'News Posts') ?></div></div><div class="sc-i"><i data-lucide="megaphone" class="w-4 h-4 inline"></i></div></div>
  <div class="sc rd"><div><div class="sc-n"><?= $s['users'] ?></div><div class="sc-l"><?= t('admin_users', 'Admin Users') ?></div></div><div class="sc-i"><i data-lucide="users"></i></div></div>
</div>

<!-- QUICK ACTIONS -->
<div class="quick-actions" style="margin-bottom:18px">
  <a href="import.php"           class="btn btn-g btn-sm"><i data-lucide="download" class="w-4 h-4 inline"></i> <?= t('import_csv', 'Import CSV') ?></a>
  <a href="add_school.php"       class="btn btn-p btn-sm"><i data-lucide="school" class="w-4 h-4 inline"></i> <?= t('add_school', 'Add School') ?></a>
  <a href="add_team.php"         class="btn btn-p btn-sm"><i data-lucide="trophy" class="w-4 h-4 inline"></i> <?= t('add_team', 'Add Team') ?></a>
  <a href="add_player.php"       class="btn btn-p btn-sm"><i data-lucide="footprints" class="w-4 h-4 inline"></i> <?= t('add_player', 'Add Player') ?></a>
  <a href="add_fixture.php"      class="btn btn-p btn-sm"><i data-lucide="calendar" class="w-4 h-4 inline"></i> <?= t('add_fixture', 'Add Fixture') ?></a>
  <a href="enter_result.php"     class="btn btn-ok btn-sm"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> <?= t('enter_result', 'Enter Result') ?></a>
  <a href="add_announcement.php" class="btn btn-p btn-sm"><i data-lucide="megaphone" class="w-4 h-4 inline"></i> <?= t('post_news', 'Post News') ?></a>
  <a href="settings.php"         class="btn btn-o btn-sm"><i data-lucide="settings" class="w-4 h-4 inline"></i> <?= t('settings', 'Settings') ?></a>
</div>

<!-- TABLES -->
<div class="dash-grid">
  <div class="tw">
    <div class="tw-head">
      <span class="tw-title"><?= t('recent_schools', 'Recent Schools') ?></span>
      <a href="schools.php" class="btn btn-o btn-sm"><?= t('view_all', 'View All') ?></a>
    </div>
    <div style="overflow-x:auto">
    <table class="at">
      <thead><tr><th><?= t('school', 'School') ?></th><th><?= t('province', 'Province') ?></th><th><?= t('registered', 'Registered') ?></th><th><?= t('actions', 'Actions') ?></th></tr></thead>
      <tbody>
      <?php if (empty($recent_schools)): ?>
        <tr><td colspan="4" style="text-align:center;padding:18px;color:var(--g500)"><?= t('no_schools_yet', 'No schools yet.') ?> — <a href="import.php" style="color:var(--gold)"><?= t('import_csv', 'Import CSV') ?></a></td></tr>
      <?php else: foreach ($recent_schools as $sc2): ?>
        <tr>
          <td><strong style="font-size:.84rem"><?= e($sc2['name']) ?></strong></td>
          <td><span class="badge b-nv"><?= e($sc2['pn'] ?? '—') ?></span></td>
          <td style="font-size:.76rem;color:var(--g500)"><?= date('d M Y', strtotime($sc2['created_at'])) ?></td>
          <td class="act">
            <a href="edit_school.php?id=<?= $sc2['id'] ?>" class="ab ae" title="<?= t('edit', 'Edit') ?>"><i data-lucide="edit" class="w-4 h-4 inline"></i></a>
            <a href="view_school.php?id=<?= $sc2['id'] ?>" class="ab av2" title="<?= t('view', 'View') ?>"><i data-lucide="eye" class="w-4 h-4 inline"></i></a>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
    </div>
  </div>

  <div class="tw">
    <div class="tw-head">
      <span class="tw-title"><?= t('activity_log', 'Activity Log') ?></span>
      <a href="activity.php" class="btn btn-o btn-sm"><?= t('all', 'All') ?></a>
    </div>
    <div style="overflow-x:auto">
    <table class="at">
      <thead><tr><th><?= t('action', 'Action') ?></th><th><?= t('user', 'User') ?></th><th><?= t('time', 'Time') ?></th></tr></thead>
      <tbody>
      <?php if (empty($logs)): ?>
        <tr><td colspan="3" style="text-align:center;padding:18px;color:var(--g500)"><?= t('no_activity_yet', 'No activity yet.') ?></td></tr>
      <?php else: foreach ($logs as $l): ?>
        <tr>
          <td><span class="badge b-nv" style="font-size:.6rem"><?= e($l['action']) ?></span></td>
          <td style="font-size:.8rem"><?= e($l['uname'] ?? '—') ?></td>
          <td style="font-size:.74rem;color:var(--g500)"><?= date('d M H:i', strtotime($l['created_at'])) ?></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/af.php'; ?>
