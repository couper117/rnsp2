<?php
require_once __DIR__ . '/../config.php';
$admin_title = 'Add / Edit Fixture';
require_admin();

$edit_id = (int)($_GET['edit'] ?? 0);
$fx      = null;
if ($edit_id) {
    $fx = db_row("SELECT * FROM fixtures WHERE id=$edit_id");
    if (!$fx) { go(BASE_URL.'/admin/fixtures.php'); }
    $admin_title = 'Edit Fixture';
}

$my_leagues = get_my_leagues();
$teams      = db_rows("SELECT id,name FROM teams WHERE active=1 ORDER BY name");
$venues_db  = db_rows("SELECT name FROM venues ORDER BY name");

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $lid    = (int)$_POST['league_id'];
    $htid   = (int)$_POST['home_team_id'];
    $atid   = (int)$_POST['away_team_id'];
    $date   = trim($_POST['match_date'] ?? '');
    $venue  = trim($_POST['venue'] ?? '');
    $md     = (int)($_POST['matchday'] ?? 1);
    $ref    = trim($_POST['referee'] ?? '');
    $stream = trim($_POST['stream_url'] ?? '');
    $status = trim($_POST['status'] ?? 'scheduled');

    if (!$lid || !$htid || !$atid) {
        $err = 'Please select league, home team and away team.';
    } elseif ($htid === $atid) {
        $err = 'Home and away teams cannot be the same.';
    } else {
        if ($edit_id) {
            mysqli_query($conn, "UPDATE fixtures SET league_id=$lid,home_team_id=$htid,away_team_id=$atid,
                match_date='".esc($date)."',venue='".esc($venue)."',matchday=$md,
                referee='".esc($ref)."',stream_url='".esc($stream)."',status='".esc($status)."'
                WHERE id=$edit_id");
            log_act('Edit Fixture', "ID $edit_id", 'fixtures');
        } else {
            mysqli_query($conn, "INSERT INTO fixtures (league_id,home_team_id,away_team_id,match_date,venue,matchday,referee,stream_url,status)
                VALUES($lid,$htid,$atid,'".esc($date)."','".esc($venue)."',$md,'".esc($ref)."','".esc($stream)."','".esc($status)."')");
            log_act('Add Fixture', "League $lid: $htid vs $atid", 'fixtures');
        }
        go(BASE_URL.'/admin/fixtures.php?ok=saved');
    }
}
include __DIR__ . '/includes/ah.php';
?>
<div class="page-hd">
  <div><h1><?= $edit_id ? 'Edit' : 'Add' ?> <span>Fixture</span></h1></div>
  <div class="hd-acts"><a href="fixtures.php" class="btn btn-ghost btn-sm"><i data-lucide="arrow-left" class="w-4 h-4 inline"></i> Back</a></div>
</div>
<?php if ($err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start">
<div class="card">
  <div class="card-header"><h3>Match Details</h3></div>
  <div class="card-body">
  <form method="POST"><?= csrf_field() ?>
    <div class="fg"><label class="fl">League <span style="color:var(--red)">*</span></label>
      <select name="league_id" class="fi" required>
        <option value="">— Select League —</option>
        <?php foreach ($my_leagues as $l): ?>
        <option value="<?= $l['id'] ?>" <?= ($fx && $fx['league_id']==$l['id']) ? 'selected' : '' ?>>
          <?= e($l['sport_icon'] ?? '') ?> <?= e($l['name']) ?>
        </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
      <div class="fg"><label class="fl">Home Team <span style="color:var(--red)">*</span></label>
        <select name="home_team_id" class="fi" required>
          <option value="">— Home Team —</option>
          <?php foreach ($teams as $t): ?>
          <option value="<?= $t['id'] ?>" <?= ($fx && $fx['home_team_id']==$t['id']) ? 'selected' : '' ?>><?= e($t['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="fg"><label class="fl">Away Team <span style="color:var(--red)">*</span></label>
        <select name="away_team_id" class="fi" required>
          <option value="">— Away Team —</option>
          <?php foreach ($teams as $t): ?>
          <option value="<?= $t['id'] ?>" <?= ($fx && $fx['away_team_id']==$t['id']) ? 'selected' : '' ?>><?= e($t['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
      <div class="fg"><label class="fl">Date &amp; Time</label>
        <input type="datetime-local" name="match_date" class="fi" value="<?= $fx ? e(date('Y-m-d\TH:i',strtotime($fx['match_date']))) : '' ?>">
      </div>
      <div class="fg"><label class="fl">Matchday / Round</label>
        <input type="number" name="matchday" class="fi" min="1" value="<?= $fx ? (int)$fx['matchday'] : 1 ?>">
      </div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
      <div class="fg"><label class="fl">Venue / Stadium</label>
        <input type="text" name="venue" class="fi" list="venues-list" placeholder="e.g. Amahoro Stadium" value="<?= e($fx['venue'] ?? '') ?>">
        <datalist id="venues-list">
          <?php foreach ($venues_db as $v): ?><option value="<?= e($v['name']) ?>"><?php endforeach; ?>
        </datalist>
      </div>
      <div class="fg"><label class="fl">Referee</label>
        <input type="text" name="referee" class="fi" placeholder="Referee name" value="<?= e($fx['referee'] ?? '') ?>">
      </div>
    </div>
    <div class="fg"><label class="fl">Live Stream URL <span style="color:var(--muted);font-weight:400;font-size:.68rem">(YouTube, direct stream, etc. — optional)</span></label>
      <input type="url" name="stream_url" class="fi" placeholder="https://youtube.com/watch?v=..." value="<?= e($fx['stream_url'] ?? '') ?>">
    </div>
    <div class="fg"><label class="fl">Status</label>
      <select name="status" class="fi">
        <?php foreach (['scheduled','live','completed','postponed','cancelled'] as $s): ?>
        <option value="<?= $s ?>" <?= ($fx && $fx['status']===$s) ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="display:flex;gap:10px;margin-top:8px">
      <button type="submit" class="btn btn-red btn-lg"><?= $edit_id ? ' Update Fixture' : '+ Add Fixture' ?></button>
      <a href="fixtures.php" class="btn btn-ghost btn-lg">Cancel</a>
    </div>
  </form>
  </div>
</div>
<!-- Help panel -->
<div class="card">
  <div class="card-header"><h3>Tips</h3></div>
  <div class="card-body" style="font-size:.82rem;color:var(--muted);line-height:1.8">
    <p>• Both teams must be registered and active.</p>
    <p style="margin-top:8px">• Set <strong>Stream URL</strong> to show a Watch Live button on the public match page.</p>
    <p style="margin-top:8px">• Change status to <strong>Live</strong> before entering real-time events.</p>
    <p style="margin-top:8px">• Standings are <strong>auto-recalculated</strong> when you enter a result.</p>
    <?php if ($edit_id && $fx): ?>
    <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border)">
      <strong>Actions:</strong>
      <div style="display:flex;flex-direction:column;gap:6px;margin-top:8px">
        <a href="<?= BASE_URL ?>/admin/enter_result.php?id=<?= $edit_id ?>" class="btn btn-green btn-sm"><i data-lucide="shield" class="w-4 h-4 inline"></i> Enter Result</a>
        <a href="<?= BASE_URL ?>/admin/live_match.php?id=<?= $edit_id ?>" class="btn btn-red btn-sm"><i data-lucide="radio" class="w-4 h-4 inline text-red-500"></i> Live Match</a>
        <a href="<?= BASE_URL ?>/admin/lineups.php?fixture=<?= $edit_id ?>" class="btn btn-outline btn-sm"><i data-lucide="clipboard-list" class="w-4 h-4 inline"></i> Set Lineups</a>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
</div>
<?php include __DIR__ . '/includes/af.php'; ?>
