<?php
/**
 * admin/import.php — CSV Bulk Import Engine
 * ───────────────────────────────────────────
 * The crown feature of the system.
 * Schools fill a CSV template and email it to the admin.
 * Admin uploads the CSV here and the system:
 *   1. Parses section markers: [SCHOOL] / [TEAM] / [PLAYERS]
 *   2. Upserts the school (creates if new, updates if exists)
 *   3. Auto-creates provinces/districts/sports if missing
 *   4. Creates teams linked to the school
 *   5. Creates players with:
 *       - DOB parsed in 5 date formats
 *       - Age category auto-calculated (U13/U15/U17/U20/Open)
 *       - ID type shortcuts (N/B/P)
 *       - Duplicate detection (skips exact name+team matches)
 *   6. Logs import history
 * Also provides CSV template download.
 * ───────────────────────────────────────────
 */

$admin_title = 'Import CSV';
require_once __DIR__ . '/../config.php';
include __DIR__ . '/includes/ah.php';

/* ── Download template ─────────────────────────────── */
if (isset($_GET['tpl'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="kagame_cup_template.csv"');
    echo "# AMASHURI KAGAME CUP — School Registration Import Template\n";
    echo "# Lines starting with # are ignored.\n";
    echo "# One school per file. Add as many [TEAM] + [PLAYERS] blocks as needed.\n\n";
    echo "[SCHOOL]\n";
    echo "school_name,code,category,province,district,sector,cell,head_teacher,coordinator,coord_phone,coord_email,phone,email\n";
    echo "GS Remera,SC001,secondary,Kigali City,Gasabo,Remera,Nyabisindu,Jean Bosco,Alice Uwimana,0788000001,alice@gsremera.rw,0788000010,info@gsremera.rw\n\n";
    echo "[TEAM]\n";
    echo "sport,gender,age_category,level,coach,coach_phone,inclusive\n";
    echo "Football,Male,U17,district,Eric Habimana,0788000002,No\n\n";
    echo "[PLAYERS]\n";
    echo "full_name,dob,gender,position,id_number,id_type,disability\n";
    echo "Claude Ndayisaba,2009-03-12,Male,Goalkeeper,1200900000001,N,No\n";
    echo "Jean Pierre Hakizimana,2008-11-05,Male,Defender,1200800000002,N,No\n";
    echo "Eric Nshimiyimana,2009-07-22,Male,Midfielder,1200900000003,N,No\n\n";
    echo "[TEAM]\n";
    echo "sport,gender,age_category,level,coach,coach_phone,inclusive\n";
    echo "Basketball,Female,U15,district,Marie Uwase,0788000003,No\n\n";
    echo "[PLAYERS]\n";
    echo "full_name,dob,gender,position,id_number,id_type,disability\n";
    echo "Aline Uwimana,2011-01-15,Female,Guard,1201100000004,N,No\n";
    echo "Diane Mukamana,2011-06-30,Female,Forward,1201100000005,N,No\n";
    exit;
}

/* ── Process upload ────────────────────────────────── */
$result = null; $upload_err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv'])) {
    csrf_check();
    $f = $_FILES['csv'];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        $upload_err = 'Upload failed (error code ' . $f['error'] . '). Check PHP upload settings.';
    } elseif (!in_array(strtolower(pathinfo($f['name'], PATHINFO_EXTENSION)), ['csv','txt'])) {
        $upload_err = 'Only .csv files are accepted.';
    } elseif (!$conn) {
        $upload_err = 'No database connection. Edit config.php first.';
    } else {
        $dest = UPLOAD_PATH . 'imports/' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $f['name']);
        move_uploaded_file($f['tmp_name'], $dest);

        $sc_count = 0; $tc_count = 0; $pc_count = 0;
        $errors = [];
        $section = '';
        $headers = [];
        $school_id = null;
        $team_id = null;
        $lno = 0;

        $handle = fopen($dest, 'r');
        if (!$handle) {
            $upload_err = 'Cannot read uploaded file.';
        } else {
            while (($row = fgetcsv($handle)) !== false) {
                $lno++;
                if (empty($row) || (count($row) === 1 && trim($row[0]) === '')) continue;
                $cell0 = strtolower(trim($row[0] ?? ''));
                // Skip comment lines
                if (substr($cell0, 0, 1) === '#') continue;

                // Section markers
                if (strpos($cell0, '[school]') !== false)  { $section = 'school';  $headers = []; continue; }
                if (strpos($cell0, '[team]') !== false)    { $section = 'team';    $headers = []; continue; }
                if (strpos($cell0, '[players]') !== false) { $section = 'players'; $headers = []; continue; }

                // Detect header row by first column name
                $known = ['school_name','name','sport','team_sport','full_name','player_name'];
                if (in_array($cell0, $known)) {
                    $headers = array_map('strtolower', array_map('trim', $row));
                    continue;
                }
                if (empty($headers) || empty($section)) continue;

                $cells = array_pad(array_map('trim', $row), count($headers), '');
                $data = array_combine($headers, $cells);
                if (!$data) continue;

                /* ── SCHOOL ── */
                if ($section === 'school') {
                    $name = trim($data['school_name'] ?? $data['name'] ?? '');
                    if (!$name) { $errors[] = "Line $lno: school_name missing"; continue; }

                    // Province lookup/create
                    $pid = 'NULL'; $pname = trim($data['province'] ?? '');
                    if ($pname) {
                        $pe = esc($pname);
                        $pr = mysqli_query($conn, "SELECT id FROM provinces WHERE name LIKE '%$pe%' LIMIT 1");
                        if ($pr && $prow = mysqli_fetch_assoc($pr)) {
                            $pid = (int)$prow['id'];
                        } else {
                            mysqli_query($conn, "INSERT IGNORE INTO provinces(name) VALUES('$pe')");
                            $pid = (int)mysqli_insert_id($conn);
                        }
                    }
                    // District lookup
                    $did = 'NULL'; $dname = trim($data['district'] ?? '');
                    if ($dname) {
                        $de = esc($dname);
                        $dr = mysqli_query($conn, "SELECT id FROM districts WHERE name LIKE '%$de%' LIMIT 1");
                        if ($dr && $drow = mysqli_fetch_assoc($dr)) $did = (int)$drow['id'];
                    }
                    // Category
                    $cat_raw = strtolower(trim($data['category'] ?? 'secondary'));
                    $cat = in_array($cat_raw, ['secondary','tvet','primary']) ? $cat_raw : 'secondary';

                    $ne = esc($name);
                    // Upsert school
                    $er = mysqli_query($conn, "SELECT id FROM schools WHERE name='$ne' AND active=1 LIMIT 1");
                    if ($er && $ex = mysqli_fetch_assoc($er)) {
                        $school_id = (int)$ex['id'];
                        mysqli_query($conn, "UPDATE schools SET code='".esc($data['code']??'')."',category='$cat',province_id=$pid,district_id=$did,sector='".esc($data['sector']??'')."',cell='".esc($data['cell']??'')."',head_teacher='".esc($data['head_teacher']??'')."',coordinator='".esc($data['coordinator']??'')."',coord_phone='".esc($data['coord_phone']??'')."',coord_email='".esc($data['coord_email']??'')."',phone='".esc($data['phone']??'')."',email='".esc($data['email']??'')."' WHERE id=$school_id");
                    } else {
                        mysqli_query($conn, "INSERT INTO schools(name,code,category,province_id,district_id,sector,cell,head_teacher,coordinator,coord_phone,coord_email,phone,email) VALUES('$ne','".esc($data['code']??'')."','$cat',$pid,$did,'".esc($data['sector']??'')."','".esc($data['cell']??'')."','".esc($data['head_teacher']??'')."','".esc($data['coordinator']??'')."','".esc($data['coord_phone']??'')."','".esc($data['coord_email']??'')."','".esc($data['phone']??'')."','".esc($data['email']??'')."')");
                        $school_id = (int)mysqli_insert_id($conn);
                        $sc_count++;
                    }
                }

                /* ── TEAM ── */
                elseif ($section === 'team') {
                    if (!$school_id) { $errors[] = "Line $lno: no school context for team"; continue; }
                    $sname = trim($data['sport'] ?? $data['team_sport'] ?? '');
                    if (!$sname) { $errors[] = "Line $lno: sport missing"; continue; }
                    $spe = esc($sname);
                    $sr = mysqli_query($conn, "SELECT id FROM sports WHERE name LIKE '%$spe%' LIMIT 1");
                    $sport_id = null;
                    if ($sr && $srow = mysqli_fetch_assoc($sr)) {
                        $sport_id = (int)$srow['id'];
                    } else {
                        $stype = (stripos($sname,'athlet')!==false||stripos($sname,'runn')!==false||stripos($sname,'jump')!==false) ? 'individual' : 'team';
                        mysqli_query($conn, "INSERT INTO sports(name,type) VALUES('$spe','$stype')");
                        $sport_id = (int)mysqli_insert_id($conn);
                    }
                    $g_raw = strtolower(trim($data['gender'] ?? 'male'));
                    if ($g_raw === 'f' || strpos($g_raw,'fem')!==false) $gender = 'female';
                    elseif (strpos($g_raw,'incl')!==false) $gender = 'inclusive';
                    elseif (strpos($g_raw,'mix')!==false) $gender = 'mixed';
                    else $gender = 'male';
                    $ac = strtoupper(trim($data['age_category'] ?? 'U17'));
                    if (!in_array($ac,['U13','U15','U17','U20','OPEN'])) $ac = 'U17';
                    $lv = strtolower(trim($data['level'] ?? 'district'));
                    if (!in_array($lv,['cell','sector','district','province','national'])) $lv = 'district';
                    $coach = esc(trim($data['coach'] ?? $data['coach_name'] ?? ''));
                    $cphone = esc(trim($data['coach_phone'] ?? ''));
                    $incl = (strtolower(trim($data['inclusive'] ?? 'no')) === 'yes') ? 1 : 0;
                    mysqli_query($conn, "INSERT INTO teams(school_id,sport_id,gender,age_category,level,coach_name,coach_phone,is_inclusive) VALUES($school_id,$sport_id,'$gender','$ac','$lv','$coach','$cphone',$incl)");
                    $team_id = (int)mysqli_insert_id($conn);
                    $tc_count++;
                }

                /* ── PLAYERS ── */
                elseif ($section === 'players') {
                    if (!$team_id || !$school_id) { $errors[] = "Line $lno: no team context for player"; continue; }
                    $fn = trim($data['full_name'] ?? $data['player_name'] ?? $data['name'] ?? '');
                    if (!$fn) { $errors[] = "Line $lno: full_name missing"; continue; }
                    // Parse DOB
                    $dob_raw = trim($data['dob'] ?? $data['date_of_birth'] ?? '');
                    $dob_parsed = '2000-01-01';
                    if ($dob_raw) {
                        foreach (['Y-m-d','d/m/Y','d-m-Y','m/d/Y','d.m.Y'] as $fmt) {
                            $dt = DateTime::createFromFormat($fmt, $dob_raw);
                            if ($dt && !array_sum($dt->getLastErrors())) { $dob_parsed = $dt->format('Y-m-d'); break; }
                        }
                    }
                    $gp_raw = strtolower(trim($data['gender'] ?? 'male'));
                    $gp = ($gp_raw === 'f' || strpos($gp_raw,'fem')!==false) ? 'female' : 'male';
                    $ac_p = strtoupper(trim($data['age_category'] ?? $data['age_cat'] ?? ''));
                    if (!in_array($ac_p,['U13','U15','U17','U20','OPEN'])) {
                        $age = (int)date('Y') - (int)substr($dob_parsed,0,4);
                        $ac_p = $age<=13 ? 'U13' : ($age<=15 ? 'U15' : ($age<=17 ? 'U17' : 'U20'));
                    }
                    $pos = esc(trim($data['position'] ?? ''));
                    $idn = esc(trim($data['id_number'] ?? $data['national_id'] ?? $data['id_no'] ?? ''));
                    $it_raw = strtolower(trim($data['id_type'] ?? $data['doc_type'] ?? 'n'));
                    if ($it_raw === 'b' || strpos($it_raw,'birth')!==false) $idt = 'birth_cert';
                    elseif ($it_raw === 'p' || strpos($it_raw,'pass')!==false) $idt = 'passport';
                    else $idt = 'national_id';
                    $dis = (strtolower(trim($data['disability'] ?? 'no')) === 'yes') ? 1 : 0;
                    $fne = esc($fn);
                    // Skip exact duplicate in same team
                    $dx = mysqli_query($conn, "SELECT id FROM players WHERE full_name='$fne' AND team_id=$team_id LIMIT 1");
                    if ($dx && mysqli_fetch_assoc($dx)) continue;
                    mysqli_query($conn, "INSERT INTO players(team_id,school_id,full_name,dob,gender,age_category,position,id_number,id_type,has_disability) VALUES($team_id,$school_id,'$fne','$dob_parsed','$gp','$ac_p','$pos','$idn','$idt',$dis)");
                    $pc_count++;
                }
            }
            fclose($handle);

            // Log import
            $ef = esc(implode('; ', array_slice($errors,0,5)));
            $uid = (int)($_SESSION['uid']??0);
            mysqli_query($conn, "INSERT INTO import_logs(filename,schools_created,teams_created,players_created,errors_count,error_detail,imported_by) VALUES('".esc(basename($dest))."',$sc_count,$tc_count,$pc_count,".count($errors).",'$ef',$uid)");
            log_act('import_csv', "$sc_count schools, $tc_count teams, $pc_count players");
            $result = ['sc'=>$sc_count,'tc'=>$tc_count,'pc'=>$pc_count,'errors'=>$errors];
        }
    }
}

/* Import history */
$history = [];
if ($conn) {
    $r = mysqli_query($conn,"SELECT il.*,u.full_name uname FROM import_logs il LEFT JOIN users u ON il.imported_by=u.id ORDER BY il.imported_at DESC LIMIT 6");
    while ($r && $row = mysqli_fetch_assoc($r)) $history[] = $row;
}
?>

<div class="bc"><a href="dashboard.php">Dashboard</a><span>/</span>Import CSV</div>

<?php if ($upload_err): ?><div class="alert alert-err"><?=e($upload_err)?></div><?php endif; ?>
<?php if ($result !== null): ?>
<div class="alert alert-ok auto-dismiss">
  <strong> Import Successful!</strong> &nbsp;
  <i data-lucide="school" class="w-4 h-4 inline"></i> <?=$result['sc']?> school(s) &nbsp; <i data-lucide="trophy" class="w-4 h-4 inline"></i> <?=$result['tc']?> team(s) &nbsp; <i data-lucide="footprints" class="w-4 h-4 inline"></i> <?=$result['pc']?> player(s) created.
  <?php if (!empty($result['errors'])): ?>
  <br><span style="color:#7A5A10"><i data-lucide="alert-triangle" class="w-4 h-4 inline text-yellow-500"></i> <?=count($result['errors'])?> warning(s): <?=e(implode('; ',array_slice($result['errors'],0,3)))?></span>
  <?php endif; ?>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 1.2fr;gap:22px;align-items:start">

<!-- LEFT: Upload zone -->
<div>
  <div class="fc">
    <div class="fc-title"><i data-lucide="download" class="w-4 h-4 inline"></i> Upload School CSV</div>
    <p style="font-size:.85rem;color:var(--g500);line-height:1.65;margin-bottom:16px">
      Schools fill the <strong>Registration Package</strong> (Word document), export it as CSV, and email it to you. 
      Download the CSV from your email, then upload it here — the system creates the school, all teams, and all players automatically.
    </p>
    <form method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
      <div class="uz" id="uz" onclick="document.getElementById('fi').click()">
        <input type="file" name="csv" id="fi" accept=".csv,.txt" style="display:none"
               onchange="document.getElementById('ulbl').textContent=this.files[0]?.name||'Click or drag to upload'">
        <div class="uz-ico"></div>
        <div class="uz-lbl" id="ulbl">Click or drag CSV file here</div>
        <div class="uz-hint">.csv files only &mdash; max 10 MB</div>
      </div>
      <button type="submit" class="btn btn-g btn-lg" style="width:100%;justify-content:center;margin-top:14px"> Import Now</button>
    </form>
  </div>

  <?php if (!empty($history)): ?>
  <div class="tw" style="margin-top:18px">
    <div class="tw-head"><span class="tw-title">Import History</span></div>
    <table class="at">
      <thead><tr><th>File</th><th>Schools</th><th>Teams</th><th>Players</th><th>Date</th></tr></thead>
      <tbody>
      <?php foreach ($history as $h): ?>
      <tr>
        <td style="font-size:.76rem;max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?=e($h['filename'])?></td>
        <td><?=$h['schools_created']?></td><td><?=$h['teams_created']?></td><td><?=$h['players_created']?></td>
        <td style="font-size:.74rem;color:var(--g500)"><?=date('d M Y',strtotime($h['imported_at']))?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<!-- RIGHT: Guide -->
<div class="fc">
  <div class="fc-title"><i data-lucide="clipboard-list" class="w-4 h-4 inline"></i> CSV Format Guide</div>

  <div data-tabs>
    <div class="tabs">
      <button class="tab-btn on" data-tab="t1">Template</button>
      <button class="tab-btn" data-tab="t2">Columns</button>
      <button class="tab-btn" data-tab="t3">Workflow</button>
    </div>

    <div id="t1" class="tab-pane on">
      <pre style="background:var(--g50);border:1px solid var(--g200);border-radius:var(--r);padding:14px;font-size:.73rem;line-height:1.9;overflow-x:auto;white-space:pre-wrap"># AMASHURI KAGAME CUP Import File

[SCHOOL]
school_name,code,category,province,district,sector,cell
GS Remera,SC001,secondary,Kigali City,Gasabo,Remera,Nyabisindu

[TEAM]
sport,gender,age_category,level,coach,coach_phone
Football,Male,U17,district,Eric Habimana,0788000002

[PLAYERS]
full_name,dob,gender,position,id_number,id_type
Claude Ndayisaba,2009-03-12,Male,Goalkeeper,1200900000001,N
Jean Pierre,2008-11-05,Male,Defender,1200800000002,N

[TEAM]
sport,gender,age_category,level,coach,coach_phone
Basketball,Female,U15,district,Marie Uwase,0788000003

[PLAYERS]
full_name,dob,gender,position,id_number,id_type
Aline Uwimana,2011-01-15,Female,Guard,1201100000004,N</pre>
      <a href="?tpl=1" class="btn btn-g btn-sm" style="margin-top:11px">⬇ Download Template</a>
    </div>

    <div id="t2" class="tab-pane">
      <table class="at" style="font-size:.8rem">
        <thead><tr><th>Column</th><th>Required</th><th>Accepted Values</th></tr></thead>
        <tbody>
          <tr><td colspan="3" style="background:var(--g50);font-family:var(--fd);font-size:.65rem;color:var(--navy);letter-spacing:1px">[SCHOOL]</td></tr>
          <tr><td>school_name</td><td><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i></td><td>Official school name</td></tr>
          <tr><td>province</td><td>Optional</td><td>Kigali City, Eastern Province…</td></tr>
          <tr><td>district</td><td>Optional</td><td>Gasabo, Huye, Musanze…</td></tr>
          <tr><td>category</td><td>Optional</td><td>secondary / tvet / primary</td></tr>
          <tr><td colspan="3" style="background:var(--g50);font-family:var(--fd);font-size:.65rem;color:var(--navy);letter-spacing:1px">[TEAM]</td></tr>
          <tr><td>sport</td><td><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i></td><td>Football, Basketball, Volleyball…</td></tr>
          <tr><td>gender</td><td><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i></td><td>Male / Female / Mixed / Inclusive</td></tr>
          <tr><td>age_category</td><td><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i></td><td>U13 / U15 / U17 / U20 / Open</td></tr>
          <tr><td>level</td><td>Optional</td><td>cell / sector / district / province / national</td></tr>
          <tr><td colspan="3" style="background:var(--g50);font-family:var(--fd);font-size:.65rem;color:var(--navy);letter-spacing:1px">[PLAYERS]</td></tr>
          <tr><td>full_name</td><td><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i></td><td>Name as on ID document</td></tr>
          <tr><td>dob</td><td><i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i></td><td>YYYY-MM-DD or DD/MM/YYYY</td></tr>
          <tr><td>id_type</td><td>Optional</td><td>N = National ID, B = Birth Cert, P = Passport</td></tr>
          <tr><td>disability</td><td>Optional</td><td>Yes / No</td></tr>
        </tbody>
      </table>
    </div>

    <div id="t3" class="tab-pane">
      <div class="alert alert-info" style="font-size:.85rem;line-height:1.8">
        <strong>How the workflow works:</strong><br><br>
        <strong>1.</strong> School downloads the <em>Registration Package</em> (Word document)<br>
        <strong>2.</strong> School fills it: school details, teams, players<br>
        <strong>3.</strong> School saves data as CSV (using the template format) and emails it to you<br>
        <strong>4.</strong> You save the CSV attachment from your email<br>
        <strong>5.</strong> You upload it here<br>
        <strong>6.</strong> System automatically creates: school record, all teams, all players<br>
        <strong>7.</strong> You can edit any record from Schools / Teams / Players menus<br>
        <strong>8.</strong> You verify player documents, add competitions, enter results<br><br>
        <strong>Multiple schools:</strong> Upload one file per school, or stack multiple <code>[SCHOOL]</code> blocks in one file.
      </div>
    </div>
  </div>
</div>

</div>

<script>
const uz = document.getElementById('uz');
if (uz) {
  uz.addEventListener('dragover', e => { e.preventDefault(); uz.classList.add('dv'); });
  uz.addEventListener('dragleave', () => uz.classList.remove('dv'));
  uz.addEventListener('drop', e => {
    e.preventDefault(); uz.classList.remove('dv');
    const f = e.dataTransfer.files[0];
    if (f) { document.getElementById('fi').files = e.dataTransfer.files; document.getElementById('ulbl').textContent = f.name; }
  });
}
</script>

<?php include __DIR__ . '/includes/af.php'; ?>
