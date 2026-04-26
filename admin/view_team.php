<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'View Team';
require_admin();

$id   = (int)($_GET['id'] ?? 0);
if (!$id) go(BASE_URL.'/admin/teams.php');
$team = db_row("SELECT t.*,s.name sport_name,s.icon sport_icon,u.full_name mgr_name,u.email mgr_email FROM teams t LEFT JOIN sports s ON s.id=t.sport_id LEFT JOIN users u ON u.id=t.manager_user_id WHERE t.id=$id");
if (!$team) go(BASE_URL.'/admin/teams.php');

// Handle team status change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_team'])) {
    csrf_check();
    $status = trim($_POST['status'] ?? '');
    $note   = trim($_POST['admin_note'] ?? '');
    $allowed = ['pending','verified','suspended','rejected'];
    if (in_array($status, $allowed)) {
        $uid = (int)$_SESSION['rnsp_uid'];
        mysqli_query($conn, "UPDATE teams SET status='".esc($status)."',verified_at=".($status==='verified'?'NOW()':'NULL').",verified_by=".($status==='verified'?$uid:'NULL')." WHERE id=$id");
        log_act('Update Team Status', "Team $id <i data-lucide="arrow-right" class="w-4 h-4 inline"></i> $status", 'teams');
        go(BASE_URL.'/admin/view_team.php?id='.$id.'&ok=1');
    }
}

$players  = db_rows("SELECT p.*,COUNT(pd.id) doc_count, SUM(pd.status='approved') approved_docs FROM players p LEFT JOIN player_documents pd ON pd.player_id=p.id WHERE p.team_id=$id AND p.active=1 GROUP BY p.id ORDER BY p.jersey_number,p.full_name");
$leagues  = db_rows("SELECT l.*,s.name sname,s.icon sicon,lt.joined_at FROM league_teams lt JOIN leagues l ON l.id=lt.league_id JOIN sports s ON s.id=l.sport_id WHERE lt.team_id=$id");
$fixtures = db_rows("SELECT f.*,ht.name hname,at.name aname,l.name lname FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id WHERE (f.home_team_id=$id OR f.away_team_id=$id) ORDER BY f.match_date DESC LIMIT 10");

include __DIR__ . '/includes/ah.php';
?>
<div class="page-hd">
  <div>
    <h1><?= e($team['name']) ?> <span><?= e($team['sport_icon']??'') ?></span></h1>
    <div class="page-hd-sub"><?= e($team['sport_name']??'') ?> · <?= status_badge($team['status']) ?></div>
  </div>
  <div class="hd-acts">
    <a href="teams.php" class="btn btn-ghost btn-sm"><i data-lucide="arrow-left" class="w-4 h-4 inline"></i> All Teams</a>
  </div>
</div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-success" data-auto-dismiss="3500"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Team status updated!</div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start">
<div>

  <!-- Team Profile -->
  <div class="card" style="margin-bottom:16px">
    <div class="card-header"><h3>Team Profile</h3></div>
    <div class="card-body">
      <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px">
        <?php if ($team['logo']): ?>
        <img src="<?= UPLOAD_URL ?>logos/<?= e($team['logo']) ?>" style="width:80px;height:80px;border-radius:var(--r2);object-fit:contain;background:var(--surface2);border:1.5px solid var(--border)">
        <?php else: ?>
        <div style="width:80px;height:80px;border-radius:var(--r2);background:var(--red-glow);display:flex;align-items:center;justify-content:center;font-family:var(--fh);font-size:2rem;font-weight:800;color:var(--red)"></div>
        <?php endif; ?>
        <div>
          <div style="font-family:var(--fh);font-size:1.4rem;font-weight:800"><?= e($team['name']) ?></div>
          <div style="font-size:.8rem;color:var(--muted);margin-top:3px"><?= e($team['sport_icon']??'') ?> <?= e($team['sport_name']??'') ?></div>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
        <?php
        $info = [
          ['City', $team['city']??'—'], ['Province', $team['province']??'—'],
          ['Venue', $team['home_venue']??'—'], ['Founded', $team['founded_year']??'—'],
          ['Email', $team['email']??'—'], ['Phone', $team['phone']??'—'],
          ['Manager', $team['mgr_name']??'—'], ['Mgr Email', $team['mgr_email']??'—'],
        ];
        foreach ($info as $i):
        ?>
        <div>
          <div style="font-size:.62rem;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:2px"><?= $i[0] ?></div>
          <div style="font-size:.85rem"><?= e($i[1]) ?></div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php if ($team['description']): ?>
      <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border)">
        <div style="font-size:.62rem;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px">About</div>
        <p style="font-size:.84rem;color:var(--muted);line-height:1.7"><?= e($team['description']) ?></p>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Players -->
  <div class="card" style="margin-bottom:16px">
    <div class="card-header">
      <h3>Players (<?= count($players) ?>)</h3>
      <a href="documents.php?team=<?= $id ?>" class="btn btn-ghost btn-sm">View Documents <i data-lucide="arrow-right" class="w-4 h-4 inline"></i></a>
    </div>
    <?php if (empty($players)): ?>
    <div class="empty-state"><div class="empty-icon"></div><p>No players added yet.</p></div>
    <?php else: ?>
    <div style="overflow-x:auto">
    <table class="tbl">
      <thead><tr><th>Photo</th><th>#</th><th>Name</th><th>Position</th><th>Nationality</th><th>Age</th><th>Docs</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($players as $p): ?>
      <tr>
        <td>
          <?php if ($p['photo']): ?>
          <img src="<?= UPLOAD_URL ?>players/<?= e($p['photo']) ?>" style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid var(--border)">
          <?php else: ?>
          <div style="width:36px;height:36px;border-radius:50%;background:var(--red-glow);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--red);font-size:.85rem"></div>
          <?php endif; ?>
        </td>
        <td style="font-family:var(--fh);font-weight:700;color:var(--red)"><?= $p['jersey_number'] ?: '—' ?></td>
        <td style="font-weight:600"><?= e($p['full_name']) ?></td>
        <td style="font-size:.78rem;color:var(--muted)"><?= e($p['position'] ?? '—') ?></td>
        <td style="font-size:.78rem;color:var(--muted)"><?= e($p['nationality'] ?? '—') ?></td>
        <td style="font-size:.78rem;color:var(--muted)">
          <?= $p['date_of_birth'] ? (date('Y') - (int)date('Y', strtotime($p['date_of_birth']))) . ' yrs' : '—' ?>
        </td>
        <td>
          <?php
          $dc = (int)$p['doc_count'];
          $ap = (int)$p['approved_docs'];
          $col = $ap >= 3 ? 'var(--green)' : ($ap > 0 ? 'var(--gold)' : 'var(--red)');
          ?>
          <span style="color:<?= $col ?>;font-weight:600;font-size:.8rem"><?= $ap ?>/<?= $dc ?></span>
          <a href="documents.php?player=<?= $p['id'] ?>" style="font-size:.68rem;color:var(--muted);display:block">view</a>
        </td>
        <td><?= status_badge($p['status']) ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    <?php endif; ?>
  </div>

  <!-- Fixtures -->
  <?php if ($fixtures): ?>
  <div class="card">
    <div class="card-header"><h3>Recent Fixtures</h3></div>
    <table class="tbl">
      <thead><tr><th>Match</th><th>League</th><th>Date</th><th>Score</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($fixtures as $f): ?>
      <tr>
        <td style="font-size:.82rem;font-weight:600"><?= e($f['hname']) ?> vs <?= e($f['aname']) ?></td>
        <td style="font-size:.75rem;color:var(--muted)"><?= e($f['lname']) ?></td>
        <td style="font-size:.74rem;color:var(--muted)"><?= $f['match_date'] ? date('d M Y', strtotime($f['match_date'])) : '—' ?></td>
        <td style="font-family:var(--fh);font-size:1.1rem;font-weight:700"><?= $f['status']==='scheduled' ? '—' : score_display($f['home_score'],$f['away_score']) ?></td>
        <td><?= status_badge($f['status']) ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<!-- Right sidebar: status + leagues -->
<div>
  <!-- Update Status -->
  <div class="card" style="margin-bottom:16px">
    <div class="card-header"><h3>Team Status</h3></div>
    <div class="card-body">
      <div style="margin-bottom:16px"><?= status_badge($team['status']) ?></div>
      <?php
      $player_count    = count($players);
      $verified_players= count(array_filter($players, function($p){ return $p['status']==='verified'; }));
      $pending_docs    = count(array_filter($players, function($p){ return (int)$p['doc_count'] < 3; }));
      ?>
      <div style="font-size:.8rem;color:var(--muted);margin-bottom:16px;line-height:1.8">
        <div>Players: <strong style="color:var(--text)"><?= $player_count ?></strong></div>
        <div>Verified: <strong style="color:var(--green)"><?= $verified_players ?></strong></div>
        <div>Need docs: <strong style="color:var(--red)"><?= $pending_docs ?></strong></div>
      </div>
      <form method="POST">
        <?= csrf_field() ?>
        <div class="fg"><label class="fl">Change Status To</label>
          <select name="status" class="fi">
            <?php foreach (['pending','verified','suspended','rejected'] as $s): ?>
            <option value="<?= $s ?>" <?= $team['status']===$s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" name="update_team" class="btn btn-red btn-sm" style="width:100%">Update Status</button>
      </form>
      <?php if ($team['status'] === 'pending' && $verified_players >= 11): ?>
      <div class="alert alert-success" style="margin-top:10px;font-size:.78rem"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Team has <?= $verified_players ?> verified players — ready to approve!</div>
      <?php elseif ($team['status'] === 'pending'): ?>
      <div class="alert alert-warning" style="margin-top:10px;font-size:.78rem"><i data-lucide="alert-triangle" class="w-4 h-4 inline text-red-500"></i>️ Team needs at least 11 verified players. Currently <?= $verified_players ?>/11.</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Leagues -->
  <div class="card">
    <div class="card-header"><h3>Leagues</h3></div>
    <div class="card-body">
      <?php if (empty($leagues)): ?>
      <p style="font-size:.8rem;color:var(--muted)">Not participating in any league yet.</p>
      <?php else: ?>
      <?php foreach ($leagues as $l): ?>
      <div style="display:flex;align-items:center;gap:8px;padding:8px 0;border-bottom:1px solid var(--border)">
        <span style="font-size:1.1rem"><?= e($l['sicon']) ?></span>
        <div style="flex:1">
          <div style="font-size:.82rem;font-weight:600"><?= e($l['name']) ?></div>
          <div style="font-size:.68rem;color:var(--muted)"><?= e($l['sname']) ?></div>
        </div>
        <?= status_badge($l['status']) ?>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
