<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Enter Result';
require_admin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) go(BASE_URL.'/admin/fixtures.php');
$fixture = db_row("SELECT f.*,ht.name hname,ht.logo hl,at.name aname,at.logo al,l.name lname,sp.name spname FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id JOIN sports sp ON sp.id=l.sport_id WHERE f.id=$id");
if (!$fixture) go(BASE_URL.'/admin/fixtures.php');

// Get players for events
$players_h = db_rows("SELECT p.id,p.full_name,p.jersey_number FROM players p WHERE p.team_id=".(int)$fixture['home_team_id']." AND p.active=1 ORDER BY p.jersey_number");
$players_a = db_rows("SELECT p.id,p.full_name,p.jersey_number FROM players p WHERE p.team_id=".(int)$fixture['away_team_id']." AND p.active=1 ORDER BY p.jersey_number");
$events    = db_rows("SELECT me.*,p.full_name pname,p2.full_name pname2 FROM match_events me LEFT JOIN players p ON p.id=me.player_id LEFT JOIN players p2 ON p2.id=me.player2_id WHERE me.fixture_id=$id ORDER BY me.minute ASC");

// Handle form
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';

    if ($action === 'save_result') {
        $hs     = (int)$_POST['home_score'];
        $as2    = (int)$_POST['away_score'];
        $hs_ht  = isset($_POST['home_score_ht']) ? (int)$_POST['home_score_ht'] : 'NULL';
        $as_ht  = isset($_POST['away_score_ht']) ? (int)$_POST['away_score_ht'] : 'NULL';
        $att    = (int)($_POST['attendance'] ?? 0);
        $status = trim($_POST['status'] ?? 'completed');
        mysqli_query($conn, "UPDATE fixtures SET home_score=$hs,away_score=$as2,
            home_score_ht=$hs_ht,away_score_ht=$as_ht,
            attendance=".($att?:0).",status='".esc($status)."' WHERE id=$id");
        // Auto-recalculate standings
        if ($status === 'completed') {
            recalc_standings((int)$fixture['league_id']);
            // Update top scorers from events
            $goals = db_rows("SELECT player_id,team_id,COUNT(*) goals FROM match_events WHERE fixture_id=$id AND event_type IN('goal','penalty') AND player_id IS NOT NULL GROUP BY player_id,team_id");
            foreach ($goals as $g) {
                $pid = (int)$g['player_id']; $tid = (int)$g['team_id']; $gc = (int)$g['goals']; $lid = (int)$fixture['league_id'];
                mysqli_query($conn, "INSERT INTO top_scorers (league_id,player_id,team_id,goals) VALUES($lid,$pid,$tid,$gc) ON DUPLICATE KEY UPDATE goals=goals+$gc");
            }
        }
        log_act('Enter Result', "Fixture $id: $hs-$as2 ($status)", 'results');
        $msg = 'ok';
    } elseif ($action === 'add_event') {
        $etype  = trim($_POST['event_type'] ?? '');
        $pid    = (int)($_POST['player_id'] ?? 0) ?: 'NULL';
        $pid2   = (int)($_POST['player2_id'] ?? 0) ?: 'NULL';
        $tid    = (int)($_POST['team_id'] ?? 0) ?: 'NULL';
        $min    = (int)($_POST['minute'] ?? 0);
        $desc   = trim($_POST['description'] ?? '');
        $allowed_types = ['goal','own_goal','penalty','red_card','yellow_card','substitution','injury','var','kickoff','halftime','fulltime'];
        if ($etype && in_array($etype, $allowed_types)) {
            mysqli_query($conn, "INSERT INTO match_events (fixture_id,player_id,player2_id,team_id,event_type,minute,description) VALUES($id,$pid,$pid2,$tid,'".esc($etype)."',$min,'".esc($desc)."')");
            // Auto-update score for goals
            if (in_array($etype, ['goal','penalty'])) {
                if ($tid == $fixture['home_team_id']) mysqli_query($conn, "UPDATE fixtures SET home_score=IFNULL(home_score,0)+1 WHERE id=$id");
                else mysqli_query($conn, "UPDATE fixtures SET away_score=IFNULL(away_score,0)+1 WHERE id=$id");
                $fixture = db_row("SELECT f.*,ht.name hname,ht.logo hl,at.name aname,at.logo al,l.name lname,sp.name spname FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id JOIN sports sp ON sp.id=l.sport_id WHERE f.id=$id");
            } elseif ($etype === 'own_goal') {
                if ($tid == $fixture['home_team_id']) mysqli_query($conn, "UPDATE fixtures SET away_score=IFNULL(away_score,0)+1 WHERE id=$id");
                else mysqli_query($conn, "UPDATE fixtures SET home_score=IFNULL(home_score,0)+1 WHERE id=$id");
                $fixture = db_row("SELECT f.*,ht.name hname,ht.logo hl,at.name aname,at.logo al,l.name lname,sp.name spname FROM fixtures f JOIN teams ht ON ht.id=f.home_team_id JOIN teams at ON at.id=f.away_team_id JOIN leagues l ON l.id=f.league_id JOIN sports sp ON sp.id=l.sport_id WHERE f.id=$id");
            }
        }
        $events = db_rows("SELECT me.*,p.full_name pname,p2.full_name pname2 FROM match_events me LEFT JOIN players p ON p.id=me.player_id LEFT JOIN players p2 ON p2.id=me.player2_id WHERE me.fixture_id=$id ORDER BY me.minute ASC");
        $msg = 'event_added';
    } elseif ($action === 'del_event') {
        $eid = (int)$_POST['event_id'];
        mysqli_query($conn, "DELETE FROM match_events WHERE id=$eid AND fixture_id=$id");
        $events = db_rows("SELECT me.*,p.full_name pname FROM match_events me LEFT JOIN players p ON p.id=me.player_id WHERE me.fixture_id=$id ORDER BY me.minute ASC");
    }
}

$event_icons = ['goal'=>'<i data-lucide="shield" class="w-4 h-4 inline"></i>','own_goal'=>'<i data-lucide="shield" class="w-4 h-4 inline"></i>(OG)','penalty'=>'<i data-lucide="shield" class="w-4 h-4 inline"></i>(P)','red_card'=>'<div class="w-3 h-4 bg-red-500 rounded-sm inline-block"></div>','yellow_card'=>'<div class="w-3 h-4 bg-yellow-400 rounded-sm inline-block"></div>','substitution'=>'<i data-lucide="refresh-cw" class="w-4 h-4 inline"></i>','injury'=>'<i data-lucide="bandage" class="w-4 h-4 inline"></i>','var'=>'<i data-lucide="monitor" class="w-4 h-4 inline"></i>','kickoff'=>'<i data-lucide="play" class="w-4 h-4 inline"></i>','halftime'=>'<i data-lucide="pause" class="w-4 h-4 inline"></i>','fulltime'=>'<i data-lucide="flag" class="w-4 h-4 inline"></i>'];

include __DIR__ . '/includes/ah.php';
?>
<div class="page-hd">
  <div><h1>Enter <span>Result</span></h1><div class="page-hd-sub"><?= e($fixture['spname']) ?> · <?= e($fixture['lname']) ?></div></div>
  <div class="hd-acts">
    <a href="fixtures.php" class="btn btn-ghost btn-sm"><i data-lucide="arrow-left" class="w-4 h-4 inline"></i> Fixtures</a>
    <a href="<?= BASE_URL ?>/admin/lineups.php?fixture=<?= $id ?>" class="btn btn-outline btn-sm"><i data-lucide="clipboard-list" class="w-4 h-4 inline"></i> Lineups</a>
    <a href="<?= BASE_URL ?>/admin/live_match.php?id=<?= $id ?>" class="btn btn-red btn-sm"><i data-lucide="radio" class="w-4 h-4 inline text-red-500"></i> Live Mode</a>
  </div>
</div>
<?php if ($msg==='ok'): ?><div class="alert alert-success" data-auto-dismiss="4000"><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i> Result saved and standings recalculated!</div><?php endif; ?>

<!-- Score Header -->
<div class="card" style="margin-bottom:20px;text-align:center;padding:28px">
  <div style="font-size:.75rem;color:var(--muted);margin-bottom:12px;letter-spacing:2px;text-transform:uppercase"><?= e($fixture['lname']) ?></div>
  <div style="display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:20px;max-width:600px;margin:0 auto">
    <div style="text-align:right">
      <?php if ($fixture['hl']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($fixture['hl']) ?>" style="width:60px;height:60px;object-fit:contain;margin:0 0 8px auto"><?php endif; ?>
      <div style="font-family:var(--fh);font-size:1.5rem;font-weight:800"><?= e($fixture['hname']) ?></div>
    </div>
    <div>
      <div style="font-family:var(--fh);font-size:4rem;font-weight:800;line-height:1;color:var(--text)"><?= score_display($fixture['home_score'],$fixture['away_score']) ?></div>
      <div style="margin-top:6px"><?= status_badge($fixture['status']) ?></div>
      <?php if ($fixture['match_date']): ?><div style="font-size:.72rem;color:var(--muted);margin-top:4px"><?= date('D d M Y · H:i',strtotime($fixture['match_date'])) ?></div><?php endif; ?>
    </div>
    <div style="text-align:left">
      <?php if ($fixture['al']): ?><img src="<?= UPLOAD_URL ?>logos/<?= e($fixture['al']) ?>" style="width:60px;height:60px;object-fit:contain;margin:0 auto 8px 0"><?php endif; ?>
      <div style="font-family:var(--fh);font-size:1.5rem;font-weight:800"><?= e($fixture['aname']) ?></div>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

<!-- Save Result Form -->
<div class="card">
  <div class="card-header"><h3> Save Final Result</h3></div>
  <div class="card-body">
    <form method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="save_result">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
        <div>
          <label class="fl"><?= e($fixture['hname']) ?> Score</label>
          <input type="number" name="home_score" class="fi" min="0" value="<?= (int)($fixture['home_score'] ?? 0) ?>" style="font-size:1.5rem;text-align:center;font-weight:700">
        </div>
        <div>
          <label class="fl"><?= e($fixture['aname']) ?> Score</label>
          <input type="number" name="away_score" class="fi" min="0" value="<?= (int)($fixture['away_score'] ?? 0) ?>" style="font-size:1.5rem;text-align:center;font-weight:700">
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:10px">
        <div><label class="fl">Half-time (Home)</label><input type="number" name="home_score_ht" class="fi" min="0" value="<?= $fixture['home_score_ht'] ?? '' ?>"></div>
        <div><label class="fl">Half-time (Away)</label><input type="number" name="away_score_ht" class="fi" min="0" value="<?= $fixture['away_score_ht'] ?? '' ?>"></div>
      </div>
      <div class="fg" style="margin-top:10px"><label class="fl">Attendance</label><input type="number" name="attendance" class="fi" min="0" value="<?= $fixture['attendance'] ?? 0 ?>"></div>
      <div class="fg"><label class="fl">Match Status</label>
        <select name="status" class="fi">
          <?php foreach (['scheduled','live','completed','postponed','cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= $fixture['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-green btn-lg" style="width:100%"> Save Result &amp; Recalculate Standings</button>
    </form>
  </div>
</div>

<!-- Add Match Event -->
<div class="card">
  <div class="card-header"><h3>+ Add Match Event</h3></div>
  <div class="card-body">
    <form method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="add_event">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
        <div class="fg"><label class="fl">Event Type</label>
          <select name="event_type" class="fi">
            <?php foreach ($event_icons as $type => $ico): ?>
            <option value="<?= $type ?>"><?= $ico ?> <?= ucfirst(str_replace('_',' ',$type)) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="fg"><label class="fl">Minute</label><input type="number" name="minute" class="fi" min="0" max="120" value="0"></div>
      </div>
      <div class="fg"><label class="fl">Team</label>
        <select name="team_id" class="fi">
          <option value="<?= $fixture['home_team_id'] ?>"><?= e($fixture['hname']) ?></option>
          <option value="<?= $fixture['away_team_id'] ?>"><?= e($fixture['aname']) ?></option>
        </select>
      </div>
      <div class="fg"><label class="fl">Player</label>
        <select name="player_id" class="fi">
          <option value="">— No specific player —</option>
          <optgroup label="<?= e($fixture['hname']) ?>">
            <?php foreach ($players_h as $p): ?><option value="<?= $p['id'] ?>"><?= ($p['jersey_number']?'#'.(int)$p['jersey_number'].' ':'') . e($p['full_name']) ?></option><?php endforeach; ?>
          </optgroup>
          <optgroup label="<?= e($fixture['aname']) ?>">
            <?php foreach ($players_a as $p): ?><option value="<?= $p['id'] ?>"><?= ($p['jersey_number']?'#'.(int)$p['jersey_number'].' ':'') . e($p['full_name']) ?></option><?php endforeach; ?>
          </optgroup>
        </select>
      </div>
      <div class="fg"><label class="fl">Description (optional)</label><input type="text" name="description" class="fi" placeholder="e.g. Header from corner..."></div>
      <button type="submit" class="btn btn-red" style="width:100%">+ Add Event</button>
    </form>
  </div>
</div>
</div>

<!-- Events Timeline -->
<div class="card" style="margin-top:20px">
  <div class="card-header"><h3>Match Events Timeline (<?= count($events) ?>)</h3></div>
  <?php if (empty($events)): ?>
  <div class="empty-state"><div class="empty-icon"><i data-lucide="clipboard-list" class="w-4 h-4 inline"></i></div><p>No events recorded yet.</p></div>
  <?php else: ?>
  <table class="tbl">
    <thead><tr><th>Min</th><th>Type</th><th>Player</th><th>Team</th><th>Description</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($events as $ev): ?>
    <tr>
      <td style="font-family:var(--fh);font-size:1rem;font-weight:700;color:var(--red)"><?= $ev['minute'] ?? '—' ?>'</td>
      <td style="font-size:1.1rem"><?= $event_icons[$ev['event_type']] ?? '•' ?> <span style="font-size:.75rem;color:var(--muted)"><?= ucfirst(str_replace('_',' ',$ev['event_type'])) ?></span></td>
      <td style="font-weight:600;font-size:.84rem"><?= e($ev['pname'] ?? '—') ?></td>
      <td style="font-size:.78rem;color:var(--muted)"><?= $ev['team_id'] == $fixture['home_team_id'] ? e($fixture['hname']) : e($fixture['aname']) ?></td>
      <td style="font-size:.78rem;color:var(--muted)"><?= e($ev['description'] ?? '') ?></td>
      <td>
        <form method="POST" style="display:inline">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="del_event">
          <input type="hidden" name="event_id" value="<?= $ev['id'] ?>">
          <button type="submit" class="btn btn-danger btn-sm" data-confirm="Delete this event?"></button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
