<?php
/**
 * RNSP — Rwanda National Sports Platform
 * config.php — Central configuration and helper functions
 *
 * DEFAULT LOGIN:  admin / Manager@123
 * DATABASE:       rnsp_db
 * CHANGE BASE_URL to your actual server path before running
 */

// ── Database ───────────────────────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_NAME',    'rnsp_db');

// ── Application ────────────────────────────────────────────────────
define('BASE_URL',   'http://localhost/rnsp2');   // <i data-lucide="arrow-left" class="w-4 h-4 inline"></i> CHANGE THIS
define('SITE_NAME',  'Rwanda National Sports Platform');
define('SITE_SHORT', 'RNSP');

// ── Clean URLs ───────────────────────────────────────────────────────
define('USE_CLEAN_URLS', true);

/** Build a clean URL path (strips .php if clean URLs enabled) */
function url($path) {
    $path = trim($path, '/');
    if (!USE_CLEAN_URLS || empty($path)) return BASE_URL . '/' . $path;
    // Remove .php extension for clean URLs
    return BASE_URL . '/' . preg_replace('/\.php$/i', '', $path);
}

// ── Upload paths ───────────────────────────────────────────────────
define('UPLOAD_PATH', __DIR__ . '/uploads/');
define('UPLOAD_URL',  BASE_URL . '/uploads/');
define('DOC_PATH',    __DIR__ . '/uploads/documents/');
define('MAX_UPLOAD',  8 * 1024 * 1024);   // 8 MB

// ── Session ────────────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict',
        'use_strict_mode' => true,
    ]);
}

// ── Database Connection ────────────────────────────────────────────
mysqli_report(MYSQLI_REPORT_OFF);
$conn     = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$DB_ERROR = null;
if (!$conn) {
    $DB_ERROR = 'Database connection failed. Check DB_HOST, DB_USER, DB_PASS, DB_NAME in config.php';
} else {
    mysqli_set_charset($conn, 'utf8mb4');
}

// ── Ensure upload directories exist ───────────────────────────────
foreach (['logos','players','documents','gallery','news','videos'] as $d) {
    $p = UPLOAD_PATH . $d;
    if (!is_dir($p)) @mkdir($p, 0755, true);
}
// Protect documents directory from direct access
$htacc = DOC_PATH . '.htaccess';
if (!file_exists($htacc)) {
    @file_put_contents($htacc, "Order Deny,Allow\nDeny from all\n");
}

// ══════════════════════════════════════════════════════════════════
// HELPER FUNCTIONS
// ══════════════════════════════════════════════════════════════════

/** Get a setting value from DB */
function cfg($key, $default = '') {
    global $conn;
    if (!$conn) return $default;
    $k = mysqli_real_escape_string($conn, $key);
    $r = mysqli_query($conn, "SELECT sval FROM settings WHERE skey='$k' LIMIT 1");
    if ($r && $row = mysqli_fetch_assoc($r)) return (string)($row['sval'] ?? $default);
    return $default;
}

/** HTML-safe output */
function e($s) {
    return htmlspecialchars((string)($s ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/** DB escape */
function esc($s) {
    global $conn;
    $str = (string)($s ?? '');
    return $conn ? mysqli_real_escape_string($conn, $str) : addslashes($str);
}

/** Generate / return CSRF token */
function csrf_token() {
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

/** Validate CSRF token from POST – dies on failure */
function csrf_check() {
    $token = $_POST['_csrf'] ?? '';
    if (!hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        http_response_code(403);
        die('Security error: invalid token. Go back and try again.');
    }
}

/** Output hidden CSRF field */
function csrf_field() {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

// ── Authentication helpers ─────────────────────────────────────────
function logged_in() { return !empty($_SESSION['rnsp_uid']); }
function current_role() { return $_SESSION['rnsp_role'] ?? 'guest'; }
function is_superadmin() { return current_role() === 'superadmin'; }
function is_any_admin() { return in_array(current_role(), ['superadmin','league_admin']); }
function is_team_mgr() { return in_array(current_role(), ['superadmin','league_admin','team_manager']); }

function require_login($redirect = '') {
    if (!logged_in()) {
        $back = urlencode($_SERVER['REQUEST_URI'] ?? '');
        $url  = $redirect ?: (BASE_URL . '/login.php');
        go($url . '?back=' . $back);
    }
}
function require_admin() {
    if (!logged_in())    { go(BASE_URL . '/admin/login.php'); }
    if (!is_any_admin()) { go(BASE_URL . '/index.php'); }
}
function require_superadmin() {
    if (!logged_in())     { go(BASE_URL . '/admin/login.php'); }
    if (!is_superadmin()) { go(BASE_URL . '/admin/dashboard.php?err=access'); }
}
function require_team() {
    if (!logged_in())   { go(BASE_URL . '/team/login.php'); }
    if (!is_team_mgr()) { go(BASE_URL . '/index.php'); }
}

function get_me() {
    global $conn;
    if (!logged_in() || !$conn) return null;
    $id = (int)$_SESSION['rnsp_uid'];
    $r  = mysqli_query($conn, "SELECT * FROM users WHERE id=$id AND active=1 LIMIT 1");
    return ($r && ($row = mysqli_fetch_assoc($r))) ? $row : null;
}

function get_my_team() {
    global $conn;
    if (!logged_in() || !$conn) return null;
    $id = (int)$_SESSION['rnsp_uid'];
    $r  = mysqli_query($conn, "SELECT t.*,sp.name sport_name,sp.icon sport_icon FROM teams t LEFT JOIN sports sp ON sp.id=t.sport_id WHERE t.manager_user_id=$id LIMIT 1");
    return ($r && ($row = mysqli_fetch_assoc($r))) ? $row : null;
}

function get_my_leagues() {
    global $conn;
    if (!$conn) return [];
    if (is_superadmin()) {
        $r = mysqli_query($conn, "SELECT l.*,s.name sport_name,s.icon sport_icon FROM leagues l LEFT JOIN sports s ON s.id=l.sport_id WHERE l.active=1 ORDER BY l.id DESC");
    } else {
        $uid = (int)($_SESSION['rnsp_uid'] ?? 0);
        $r   = mysqli_query($conn, "SELECT l.*,s.name sport_name,s.icon sport_icon FROM league_admins la JOIN leagues l ON l.id=la.league_id LEFT JOIN sports s ON s.id=l.sport_id WHERE la.user_id=$uid AND l.active=1");
    }
    $out = [];
    if ($r) while ($row = mysqli_fetch_assoc($r)) $out[] = $row;
    return $out;
}

// ── Utility helpers ────────────────────────────────────────────────
function go($url) { header("Location: $url"); exit; }

function slugify($t) {
    $t = mb_strtolower(trim($t));
    $t = preg_replace('/[^a-z0-9\s\-]/u', '', $t);
    $t = preg_replace('/[\s\-]+/', '-', $t);
    return trim($t, '-');
}

function upload_file($field, $subdir = 'logos', $allowed = ['jpg','jpeg','png','gif','webp','mp4','mov','webm']) {
    if (empty($_FILES[$field]['name'])) return false;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > MAX_UPLOAD) return false;
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return false;
    // Image validation (skip for video)
    $img_exts = ['jpg','jpeg','png','gif','webp'];
    if (in_array($ext, $img_exts)) {
        $info = @getimagesize($f['tmp_name']);
        if (!$info) return false;
    }
    $fn   = 'rnsp_' . uniqid() . '.' . $ext;
    $dest = UPLOAD_PATH . $subdir . '/' . $fn;
    return move_uploaded_file($f['tmp_name'], $dest) ? $fn : false;
}

/** Upload video file */
function upload_video($field, $subdir = 'videos') {
    $allowed = ['mp4','mov','webm'];
    if (empty($_FILES[$field]['name'])) return false;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > (MAX_UPLOAD * 10)) return false; // 80MB max for video
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return false;
    // Validate MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $f['tmp_name']);
    finfo_close($finfo);
    $video_mimes = ['video/mp4','video/quicktime','video/webm'];
    if (!in_array($mime, $video_mimes)) return false;
    $fn   = 'vid_' . uniqid() . '.' . $ext;
    $dest = UPLOAD_PATH . $subdir . '/' . $fn;
    if (!is_dir(UPLOAD_PATH . $subdir)) @mkdir(UPLOAD_PATH . $subdir, 0755, true);
    return move_uploaded_file($f['tmp_name'], $dest) ? $fn : false;
}

function upload_document($field, $player_id) {
    if (empty($_FILES[$field]['name'])) return false;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > MAX_UPLOAD) return false;
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['pdf','jpg','jpeg','png'])) return false;
    $fn   = 'doc_' . $player_id . '_' . uniqid() . '.' . $ext;
    $dest = DOC_PATH . $fn;
    return move_uploaded_file($f['tmp_name'], $dest) ? $fn : false;
}

function log_act($action, $detail = '', $module = '') {
    global $conn; if (!$conn) return;
    $uid = !empty($_SESSION['rnsp_uid']) ? (int)$_SESSION['rnsp_uid'] : 'NULL';
    $ip  = esc(substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45));
    $ua  = esc(substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255));
    mysqli_query($conn, "INSERT INTO activity_log (user_id,action,module,detail,ip,user_agent) VALUES($uid,'".esc($action)."','".esc($module)."','".esc(substr($detail,0,500))."','$ip','$ua')");
}

function status_badge($status) {
    $map = [
        'live'        => ['LIVE',   '#DC2626','#fff'],
        'scheduled'   => [t('scheduled','Scheduled'), '#2563EB','#fff'],
        'completed'   => [t('completed','Full Time'), '#16A34A','#fff'],
        'postponed'   => [t('postponed','Postponed'), '#D97706','#fff'],
        'cancelled'   => [t('cancelled','Cancelled'), '#6B7280','#fff'],
        'pending'     => [t('pending','Pending'), '#D97706','#fff'],
        'verified'    => [t('verified','Verified'), '#16A34A','#fff'],
        'approved'    => [t('approved','Approved'), '#16A34A','#fff'],
        'rejected'    => [t('rejected','Rejected'), '#DC2626','#fff'],
        'suspended'   => [t('suspended','Suspended'), '#6B7280','#fff'],
        'active'      => [t('active','Active'), '#16A34A','#fff'],
        'upcoming'    => [t('upcoming','Upcoming'), '#2563EB','#fff'],
        'inactive'    => [t('inactive','Inactive'), '#6B7280','#fff'],
        'new'         => [t('new','New'), '#7C3AED','#fff'],
        'read'        => [t('read','Read'), '#16A34A','#fff'],
        'replied'     => [t('replied','Replied'), '#2563EB','#fff'],
        'ongoing'     => [t('ongoing','In Progress'), '#2563EB','#fff'],
    ];
    $b = $map[$status] ?? [ucfirst(t($status, $status)), '#6B7280', '#fff'];
    $live_icon = $status === 'live' ? '<i data-lucide="radio" class="w-3 h-3 inline mr-1"></i>' : '';
    return '<span style="display:inline-flex;align-items:center;background:'.$b[1].';color:'.$b[2].';padding:2px 10px;border-radius:20px;font-size:.65rem;font-weight:700;letter-spacing:.5px;white-space:nowrap">' . $live_icon . $b[0] . '</span>';
}

function score_display($h, $a) {
    if ($h === null && $a === null) return '—';
    return (int)$h . ' – ' . (int)$a;
}

function paginate($total, $per, $cur, $base) {
    $pages = (int)ceil($total / $per);
    if ($pages <= 1) return '';
    $sep  = str_contains($base, '?') ? '&' : '?';
    $html = '<div class="pagination">';
    if ($cur > 1) $html .= '<a href="'.$base.$sep.'page='.($cur-1).'" class="page-btn"><i data-lucide="chevron-left" class="w-4 h-4 inline"></i> Prev</a>';
    for ($i = 1; $i <= $pages; $i++) {
        $active = ($i === $cur) ? ' active' : '';
        $html  .= '<a href="'.$base.$sep.'page='.$i.'" class="page-btn'.$active.'">'.$i.'</a>';
    }
    if ($cur < $pages) $html .= '<a href="'.$base.$sep.'page='.($cur+1).'" class="page-btn">Next <i data-lucide="chevron-right" class="w-4 h-4 inline"></i></a>';
    return $html . '</div>';
}

function db_row($sql) {
    global $conn;
    if (!$conn) return null;
    $r = mysqli_query($conn, $sql);
    return ($r && ($row = mysqli_fetch_assoc($r))) ? $row : null;
}

function db_rows($sql) {
    global $conn;
    $out = [];
    if (!$conn) return $out;
    $r = mysqli_query($conn, $sql);
    if ($r) while ($row = mysqli_fetch_assoc($r)) $out[] = $row;
    return $out;
}

function db_val($sql, $col = 'c') {
    $row = db_row($sql);
    return $row ? (int)($row[$col] ?? 0) : 0;
}

// ── Recalculate standings for a league ────────────────────────────
function recalc_standings($league_id) {
    global $conn; if (!$conn || !$league_id) return;
    $lid = (int)$league_id;
    $teams = db_rows("SELECT DISTINCT home_team_id tid FROM fixtures WHERE league_id=$lid AND status='completed' UNION SELECT DISTINCT away_team_id FROM fixtures WHERE league_id=$lid AND status='completed'");
    foreach ($teams as $t) {
        $tid = (int)$t['tid'];
        $h   = db_row("SELECT COUNT(*) gp, SUM(home_score>away_score) gw, SUM(home_score=away_score) gd, SUM(home_score<away_score) gl, SUM(home_score) gf, SUM(away_score) ga FROM fixtures WHERE league_id=$lid AND home_team_id=$tid AND status='completed'");
        $a   = db_row("SELECT COUNT(*) gp, SUM(away_score>home_score) gw, SUM(away_score=home_score) gd, SUM(away_score<home_score) gl, SUM(away_score) gf, SUM(home_score) ga FROM fixtures WHERE league_id=$lid AND away_team_id=$tid AND status='completed'");
        $gp = ($h['gp']??0) + ($a['gp']??0);
        $gw = ($h['gw']??0) + ($a['gw']??0);
        $gd = ($h['gd']??0) + ($a['gd']??0);
        $gl = ($h['gl']??0) + ($a['gl']??0);
        $gf = ($h['gf']??0) + ($a['gf']??0);
        $ga = ($h['ga']??0) + ($a['ga']??0);
        $pts = $gw*3 + $gd;
        // Form: last 5 results
        $results = db_rows("SELECT home_team_id,away_team_id,home_score,away_score FROM fixtures WHERE league_id=$lid AND (home_team_id=$tid OR away_team_id=$tid) AND status='completed' ORDER BY match_date DESC LIMIT 5");
        $form = '';
        foreach ($results as $res) {
            if ($res['home_team_id'] == $tid) $form .= ($res['home_score']>$res['away_score']?'W':($res['home_score']==$res['away_score']?'D':'L'));
            else $form .= ($res['away_score']>$res['home_score']?'W':($res['away_score']==$res['home_score']?'D':'L'));
        }
        mysqli_query($conn, "INSERT INTO standings (league_id,team_id,played,won,drawn,lost,goals_for,goals_against,points,form) VALUES($lid,$tid,$gp,$gw,$gd,$gl,$gf,$ga,$pts,'".esc($form)."') ON DUPLICATE KEY UPDATE played=$gp,won=$gw,drawn=$gd,lost=$gl,goals_for=$gf,goals_against=$ga,points=$pts,form='".esc($form)."'");
    }
}

// ── Language helpers ───────────────────────────────────────────────
$LANG_STRINGS = [];

function load_lang($lang = 'en') {
    global $LANG_STRINGS;
    $file = __DIR__ . '/lang/' . $lang . '.php';
    if (!file_exists($file)) $file = __DIR__ . '/lang/en.php';
    if (file_exists($file)) $LANG_STRINGS = require $file;
}

function t($key, $default = '') {
    global $LANG_STRINGS;
    return (string)($LANG_STRINGS[$key] ?? $default ?: $key);
}

function current_lang() {
    if (!empty($_SESSION['lang'])) return $_SESSION['lang'];
    if (!empty($_COOKIE['rnsp_lang'])) return $_COOKIE['rnsp_lang'];
    return 'en';
}

// Handle language switch
if (!empty($_GET['setlang'])) {
    $valid = ['en','fr','rw','sw'];
    $lang  = in_array($_GET['setlang'], $valid) ? $_GET['setlang'] : 'en';
    $_SESSION['lang'] = $lang;
    setcookie('rnsp_lang', $lang, time() + 86400 * 365, '/');
    $back = $_SERVER['HTTP_REFERER'] ?? BASE_URL . '/index.php';
    // Remove setlang param from referer
    $back = preg_replace('/[&?]setlang=[^&]*/', '', $back);
    go($back);
}

// Load current language
$lang_dir = __DIR__ . '/lang';
if (is_dir($lang_dir)) load_lang(current_lang());
