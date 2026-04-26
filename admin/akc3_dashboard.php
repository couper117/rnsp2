<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'AKC3 Kagame Cup';
require_admin();

// Try to connect to AKC database for stats
$akc_conn = @mysqli_connect('localhost', DB_USER, DB_PASS, 'akc_db');
$akc_stats = ['schools'=>0,'teams'=>0,'players'=>0,'fixtures'=>0,'completed'=>0];
if ($akc_conn) {
    mysqli_set_charset($akc_conn, 'utf8mb4');
    $tables = ['schools','teams','players'];
    foreach ($tables as $t) {
        $r = mysqli_query($akc_conn, "SELECT COUNT(*) c FROM $t WHERE active=1");
        if ($r) $akc_stats[$t] = (int)mysqli_fetch_assoc($r)['c'];
    }
    $r = mysqli_query($akc_conn, "SELECT COUNT(*) c FROM fixtures"); if ($r) $akc_stats['fixtures'] = (int)mysqli_fetch_assoc($r)['c'];
    $r = mysqli_query($akc_conn, "SELECT COUNT(*) c FROM fixtures WHERE status='completed'"); if ($r) $akc_stats['completed'] = (int)mysqli_fetch_assoc($r)['c'];
    
    $recent_results = [];
    $r = mysqli_query($akc_conn, "SELECT f.*, COALESCE(r.home_score,0) as home_score, COALESCE(r.away_score,0) as away_score, hs.name hn, as2.name an, sp.name spn FROM fixtures f 
        LEFT JOIN results r ON r.fixture_id=f.id
        JOIN teams ht ON ht.id=f.home_team_id JOIN schools hs ON hs.id=ht.school_id 
        JOIN teams at2 ON at2.id=f.away_team_id JOIN schools as2 ON as2.id=at2.school_id 
        LEFT JOIN sports sp ON sp.id=ht.sport_id WHERE f.status='completed' ORDER BY f.match_date DESC LIMIT 8");
    if ($r) while ($row = mysqli_fetch_assoc($r)) $recent_results[] = $row;
    
    $upcoming = [];
    $r = mysqli_query($akc_conn, "SELECT f.*, hs.name hn, as2.name an, sp.name spn FROM fixtures f 
        JOIN teams ht ON ht.id=f.home_team_id JOIN schools hs ON hs.id=ht.school_id 
        JOIN teams at2 ON at2.id=f.away_team_id JOIN schools as2 ON as2.id=at2.school_id 
        LEFT JOIN sports sp ON sp.id=ht.sport_id WHERE f.status='scheduled' AND f.match_date >= NOW() ORDER BY f.match_date ASC LIMIT 5");
    if ($r) while ($row = mysqli_fetch_assoc($r)) $upcoming[] = $row;
    
    $schools = [];
    $r = mysqli_query($akc_conn, "SELECT s.*, d.name as dname, p.name as pname, COUNT(t.id) tc 
        FROM schools s 
        LEFT JOIN districts d ON d.id=s.district_id
        LEFT JOIN provinces p ON p.id=s.province_id
        LEFT JOIN teams t ON t.school_id=s.id 
        WHERE s.active=1 GROUP BY s.id ORDER BY s.name LIMIT 20");
    if ($r) while ($row = mysqli_fetch_assoc($r)) $schools[] = $row;
}

include __DIR__ . '/includes/ah.php';
?>

<div class="page-hd">
  <div>
    <h1>AKC3 <span>Amashuri Kagame Cup</span></h1>
    <div class="page-hd-sub">Interschool sports competition — integrated module overview</div>
  </div>
  <div class="hd-acts">
    <a href="<?= BASE_URL ?>/akc3/" target="_blank" class="btn btn-outline btn-sm"><i data-lucide="globe" class="w-4 h-4 inline"></i> View AKC3 Site</a>
    <a href="<?= BASE_URL ?>/akc3/admin/dashboard.php" target="_blank" class="btn btn-red btn-sm"><i data-lucide="settings" class="w-4 h-4 inline"></i> AKC3 Admin Panel</a>
  </div>
</div>

<?php if (!$akc_conn): ?>
<div class="alert alert-warning" style="margin-bottom:20px">
  <strong><i data-lucide="alert-triangle" class="w-4 h-4 inline text-red-500"></i>️ AKC3 Database Not Connected</strong><br>
  The Kagame Cup module uses its own database <strong>akc_db</strong>.<br>
  To set it up: Create database <code>akc_db</code> in phpMyAdmin, then import <code>rnsp2/akc3/database.sql</code>.<br>
  <a href="<?= BASE_URL ?>/akc3/admin/login.php" class="btn btn-outline btn-sm mt-8" target="_blank"><i data-lucide="arrow-right" class="w-4 h-4 inline"></i> Go to AKC3 Admin Login</a>
</div>
<?php else: ?>

<!-- AKC Stats -->
<div class="stat-cards" style="margin-bottom:24px">
  <div class="sc"><div class="sc-n"><?= $akc_stats['schools'] ?></div><div class="sc-l">Schools</div><div class="sc-ico"><i data-lucide="school" class="w-4 h-4 inline"></i></div></div>
  <div class="sc g"><div class="sc-n"><?= $akc_stats['teams'] ?></div><div class="sc-l">Teams</div><div class="sc-ico"><i data-lucide="trophy" class="w-4 h-4 inline"></i></div></div>
  <div class="sc b"><div class="sc-n"><?= $akc_stats['players'] ?></div><div class="sc-l">Players</div><div class="sc-ico"></div></div>
  <div class="sc y"><div class="sc-n"><?= $akc_stats['completed'] ?>/<?= $akc_stats['fixtures'] ?></div><div class="sc-l">Matches Played</div><div class="sc-ico"><i data-lucide="shield" class="w-4 h-4 inline"></i></div></div>
</div>

<!-- Quick Links to AKC Admin -->
<div class="card" style="margin-bottom:20px">
  <div class="card-header"><h3>// Quick Access — AKC3 Admin</h3></div>
  <div class="card-body" style="display:flex;gap:10px;flex-wrap:wrap">
    <a href="<?= BASE_URL ?>/akc3/admin/schools.php" target="_blank" class="btn btn-outline btn-sm"><i data-lucide="school" class="w-4 h-4 inline"></i> Schools</a>
    <a href="<?= BASE_URL ?>/akc3/admin/teams.php" target="_blank" class="btn btn-outline btn-sm"><i data-lucide="trophy" class="w-4 h-4 inline"></i> Teams</a>
    <a href="<?= BASE_URL ?>/akc3/admin/players.php" target="_blank" class="btn btn-outline btn-sm"> Players</a>
    <a href="<?= BASE_URL ?>/akc3/admin/fixtures.php" target="_blank" class="btn btn-outline btn-sm"><i data-lucide="calendar" class="w-4 h-4 inline"></i> Fixtures</a>
    <a href="<?= BASE_URL ?>/akc3/admin/results.php" target="_blank" class="btn btn-outline btn-sm"><i data-lucide="shield" class="w-4 h-4 inline"></i> Results</a>
    <a href="<?= BASE_URL ?>/akc3/admin/standings.php" target="_blank" class="btn btn-outline btn-sm"> Standings</a>
    <a href="<?= BASE_URL ?>/akc3/admin/competitions.php" target="_blank" class="btn btn-outline btn-sm"> Competitions</a>
    <a href="<?= BASE_URL ?>/akc3/admin/announcements.php" target="_blank" class="btn btn-outline btn-sm"><i data-lucide="megaphone" class="w-4 h-4 inline"></i> Announcements</a>
    <a href="<?= BASE_URL ?>/akc3/admin/import.php" target="_blank" class="btn btn-gold btn-sm"><i data-lucide="download" class="w-4 h-4 inline"></i> CSV Import</a>
    <a href="<?= BASE_URL ?>/akc3/admin/settings.php" target="_blank" class="btn btn-ghost btn-sm"><i data-lucide="settings" class="w-4 h-4 inline"></i> AKC Settings</a>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

  <!-- Recent Results -->
  <div class="card">
    <div class="card-header">
      <h3>Recent Results</h3>
      <a href="<?= BASE_URL ?>/akc3/admin/results.php" target="_blank" class="btn btn-ghost btn-sm">All <i data-lucide="arrow-right" class="w-4 h-4 inline"></i></a>
    </div>
    <?php if (empty($recent_results)): ?>
    <div class="empty-state"><div class="empty-icon"><i data-lucide="inbox" class="w-4 h-4 inline"></i></div><p>No results yet.</p></div>
    <?php else: ?>
    <table class="tbl">
      <thead><tr><th>Match</th><th>Sport</th><th>Score</th><th>Date</th></tr></thead>
      <tbody>
      <?php foreach ($recent_results as $f): ?>
      <tr>
        <td><div style="font-size:.82rem;font-weight:600"><?= e($f['hn']) ?> vs <?= e($f['an']) ?></div></td>
        <td style="font-size:.74rem;color:var(--muted)"><?= e($f['spn'] ?? '—') ?></td>
        <td style="font-family:var(--fh);font-size:1.1rem;font-weight:700;color:var(--gold)"><?= (int)$f['home_score'] ?>–<?= (int)$f['away_score'] ?></td>
        <td style="font-size:.72rem;color:var(--muted)"><?= date('d M', strtotime($f['match_date'])) ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

  <!-- Upcoming Fixtures -->
  <div class="card">
    <div class="card-header">
      <h3>Upcoming Fixtures</h3>
      <a href="<?= BASE_URL ?>/akc3/admin/fixtures.php" target="_blank" class="btn btn-ghost btn-sm">All <i data-lucide="arrow-right" class="w-4 h-4 inline"></i></a>
    </div>
    <?php if (empty($upcoming)): ?>
    <div class="empty-state"><div class="empty-icon"><i data-lucide="calendar" class="w-4 h-4 inline"></i></div><p>No upcoming fixtures.</p></div>
    <?php else: ?>
    <table class="tbl">
      <thead><tr><th>Match</th><th>Sport</th><th>Date</th></tr></thead>
      <tbody>
      <?php foreach ($upcoming as $f): ?>
      <tr>
        <td><div style="font-size:.82rem;font-weight:600"><?= e($f['hn']) ?> vs <?= e($f['an']) ?></div></td>
        <td style="font-size:.74rem;color:var(--muted)"><?= e($f['spn'] ?? '—') ?></td>
        <td style="font-size:.74rem;color:var(--muted)"><?= date('d M Y H:i', strtotime($f['match_date'])) ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

<!-- Schools list -->
<?php if ($schools): ?>
<div class="card mt-16">
  <div class="card-header">
    <h3>Participating Schools (<?= count($schools) ?>)</h3>
    <a href="<?= BASE_URL ?>/akc3/admin/schools.php" target="_blank" class="btn btn-ghost btn-sm">Manage <i data-lucide="arrow-right" class="w-4 h-4 inline"></i></a>
  </div>
  <div style="overflow-x:auto">
  <table class="tbl">
    <thead><tr><th>School</th><th>District</th><th>Province</th><th>Teams</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($schools as $s): ?>
    <tr>
      <td>
        <div style="display:flex;align-items:center;gap:8px">
          <?php if ($s['logo']): ?>
          <img src="<?= BASE_URL ?>/akc3/uploads/logos/<?= e($s['logo']) ?>" style="width:30px;height:30px;border-radius:50%;object-fit:cover;background:var(--surface2)">
          <?php else: ?>
          <div style="width:30px;height:30px;border-radius:50%;background:var(--red-glow);display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;color:var(--red)"></div>
          <?php endif; ?>
          <span style="font-weight:600"><?= e($s['name']) ?></span>
        </div>
      </td>
      <td style="color:var(--muted);font-size:.8rem"><?= e($s['district'] ?? '—') ?></td>
      <td style="color:var(--muted);font-size:.8rem"><?= e($s['province'] ?? '—') ?></td>
      <td style="font-weight:600"><?= $s['tc'] ?></td>
      <td>
        <a href="<?= BASE_URL ?>/akc3/admin/view_school.php?id=<?= $s['id'] ?>" target="_blank" class="btn btn-outline btn-sm">View</a>
        <a href="<?= BASE_URL ?>/akc3/admin/edit_school.php?id=<?= $s['id'] ?>" target="_blank" class="btn btn-ghost btn-sm">Edit</a>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>
<?php endif; ?>

<?php endif; /* akc_conn */ ?>

<?php include __DIR__ . '/includes/af.php'; ?>
