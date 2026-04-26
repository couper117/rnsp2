<?php
/**
 * admin/players.php — Players List Page
 * ────────────────────────────────────────
 * Lists all players with school, team, sport, age category and verification status.
 * Admin can verify player documents by clicking the verify button.
 * Verified players are eligible to participate in competitions.
 * ────────────────────────────────────────
 */

$admin_title = 'Players';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

// Verify toggle
if (isset($_GET['verify']) && is_numeric($_GET['verify'])) {
    $pid = (int)$_GET['verify'];
    $r = mysqli_query($conn, "SELECT doc_verified FROM players WHERE id=$pid LIMIT 1");
    $cur = $r ? (int)mysqli_fetch_assoc($r)['doc_verified'] : 0;
    mysqli_query($conn, "UPDATE players SET doc_verified=" . (1 - $cur) . " WHERE id=$pid");
    log_act('verify_player', $pid);
    go('players.php?' . http_build_query(array_diff_key($_GET, ['verify' => ''])) . '&ok=1');
}

// Delete
if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    mysqli_query($conn, "UPDATE players SET active=0 WHERE id=" . (int)$_GET['del']);
    log_act('delete_player', $_GET['del']);
    go('players.php?ok=1');
}

// Filters
$search  = trim($_GET['q']    ?? '');
$team_f  = (int)($_GET['team'] ?? 0);
$school_f = (int)($_GET['school'] ?? 0);
$sport_f  = (int)($_GET['sport'] ?? 0);

$where = "p.active=1";
if ($search)   $where .= " AND p.full_name LIKE '%" . esc($search) . "%'";
if ($team_f)   $where .= " AND p.team_id=$team_f";
if ($school_f) $where .= " AND p.school_id=$school_f";

$players = [];
if ($conn) {
    $r = mysqli_query($conn, "SELECT p.*, s.name sn, t.age_category ac, t.gender tg, sp.name spn
        FROM players p
        JOIN schools s ON p.school_id=s.id
        JOIN teams t ON p.team_id=t.id
        JOIN sports sp ON t.sport_id=sp.id
        WHERE $where ORDER BY p.created_at DESC LIMIT 300");
    while ($r && $row = mysqli_fetch_assoc($r)) $players[] = $row;
}

// Schools for filter
$schools = [];
if ($conn) { $r = mysqli_query($conn,"SELECT id,name FROM schools WHERE active=1 ORDER BY name"); while($r && $row=mysqli_fetch_assoc($r)) $schools[]=$row; }
?>
<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Players</div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-ok auto-dismiss"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Done!</div><?php endif; ?>

<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;align-items:flex-end">
  <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;flex:1">
    <input type="text" name="q" class="fi" style="max-width:220px" placeholder="Search player name…" value="<?= e($search) ?>">
    <select name="school" class="fi" style="max-width:220px">
      <option value="">All Schools</option>
      <?php foreach ($schools as $sc): ?><option value="<?= $sc['id'] ?>" <?= $school_f == $sc['id'] ? 'selected' : '' ?>><?= e($sc['name']) ?></option><?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-p btn-sm">Filter</button>
    <?php if ($search || $school_f): ?><a href="players.php" class="btn btn-o btn-sm">Clear</a><?php endif; ?>
  </form>
  <a href="add_player.php" class="btn btn-p btn-sm">+ Add Player</a>
</div>

<div class="tw">
  <div class="tw-head">
    <span class="tw-title">Players (<?= count($players) ?>)</span>
  </div>
  <div style="overflow-x:auto">
    <table class="at">
      <thead><tr><th>Name</th><th>School</th><th>Sport</th><th>Age</th><th>DOB</th><th>Position</th><th>ID Doc</th><th>Verified</th><th>Actions</th></tr></thead>
      <tbody>
      <?php if (empty($players)): ?>
        <tr><td colspan="9" style="text-align:center;padding:22px;color:var(--g500);font-size:.84rem">No players found.</td></tr>
      <?php else: foreach ($players as $pl): ?>
        <tr>
          <td><strong style="font-size:.86rem"><?= e($pl['full_name']) ?></strong></td>
          <td style="font-size:.8rem"><?= e($pl['sn']) ?></td>
          <td><span class="badge b-nv"><?= e($pl['spn']) ?></span></td>
          <td style="font-size:.8rem"><?= e($pl['ac']) ?></td>
          <td style="font-size:.78rem;color:var(--g500)"><?= $pl['dob'] ? date('d M Y', strtotime($pl['dob'])) : '—' ?></td>
          <td style="font-size:.8rem"><?= e($pl['position'] ?? '—') ?></td>
          <td style="font-size:.78rem"><?= e(str_replace('_', ' ', $pl['id_type'] ?? '—')) ?></td>
          <td>
            <a href="players.php?verify=<?= $pl['id'] ?>&q=<?= urlencode($search) ?>&school=<?= $school_f ?>"
               class="badge <?= $pl['doc_verified'] ? 'b-ok' : 'b-rd' ?>" style="cursor:pointer;text-decoration:none"
               title="Click to toggle verification">
              <?= $pl['doc_verified'] ? ' Verified' : ' Verify' ?>
            </a>
          </td>
          <td class="act">
            <a href="edit_player.php?id=<?= $pl['id'] ?>" class="ab ae" title="Edit"><i data-lucide="edit" class="w-4 h-4 inline"></i></a>
            <a href="players.php?del=<?= $pl['id'] ?>" class="ab ad" data-confirm="Remove this player?" title="Delete"></a>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
