<?php
/**
 * AKC3 — Amashuri Kagame Cup
 * config.php — Standalone config for the Kagame Cup module
 *
 * This module has its OWN database (akc_db) separate from RNSP.
 * It is accessed at: yoursite.com/rnsp2/akc3/
 *
 * ADMIN LOGIN: admin / manager123
 * SETUP: Import akc3/database.sql into a database named akc_db
 */

define('AKC_DB_HOST', 'localhost');
define('AKC_DB_USER', 'root');
define('AKC_DB_PASS', '');
define('AKC_DB_NAME', 'akc_db');

// Base URL for the AKC3 module
define('BASE_URL',    'http://localhost/rnsp2/akc3');
define('UPLOAD_PATH', __DIR__ . '/uploads/');
define('UPLOAD_URL',  BASE_URL . '/uploads/');
define('MAX_UPLOAD',  5 * 1024 * 1024);

// Shared RNSP link (for "Back to RNSP" navigation)
define('RNSP_URL',    'http://localhost/rnsp2');

if (session_status() === PHP_SESSION_NONE) session_start();

mysqli_report(MYSQLI_REPORT_OFF);
$conn     = @mysqli_connect(AKC_DB_HOST, AKC_DB_USER, AKC_DB_PASS, AKC_DB_NAME);
$DB_ERROR = null;
if (!$conn) {
    $DB_ERROR = 'AKC3 database connection failed. Create database "akc_db" and import akc3/database.sql';
} else {
    mysqli_set_charset($conn, 'utf8mb4');
}

foreach (['logos','players','gallery','docs'] as $d) {
    $p = UPLOAD_PATH . $d;
    if (!is_dir($p)) @mkdir($p, 0755, true);
}

// ── Helpers ──────────────────────────────────────────────────────
function cfg($key, $default = '') {
    global $conn;
    if (!$conn) return $default;
    $k = mysqli_real_escape_string($conn, $key);
    $r = mysqli_query($conn, "SELECT sval FROM settings WHERE skey='$k' LIMIT 1");
    if ($r && $row = mysqli_fetch_assoc($r)) return (string)($row['sval'] ?? $default);
    return $default;
}

function e($s)   { return htmlspecialchars((string)($s ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'); }
function esc($s) { global $conn; $str=(string)($s??''); return $conn ? mysqli_real_escape_string($conn,$str) : addslashes($str); }

function csrf_token() {
    if (empty($_SESSION['_akc_csrf'])) $_SESSION['_akc_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_akc_csrf'];
}
function csrf_check() {
    $t = $_POST['_csrf'] ?? '';
    if (!hash_equals($_SESSION['_akc_csrf'] ?? '', $t)) { http_response_code(403); die('Security error.'); }
}
function csrf_field() { return '<input type="hidden" name="_csrf" value="'.e(csrf_token()).'">'; }

function logged_in()     { return !empty($_SESSION['akc_uid']); }
function require_login() { if (!logged_in()) { header('Location: '.BASE_URL.'/admin/login.php'); exit; } }
function get_me() {
    global $conn; if (!logged_in()||!$conn) return null;
    $id=(int)$_SESSION['akc_uid'];
    $r=mysqli_query($conn,"SELECT * FROM users WHERE id=$id AND active=1 LIMIT 1");
    return ($r&&($row=mysqli_fetch_assoc($r))) ? $row : null;
}
function log_act($action, $detail='') {
    global $conn; if (!$conn) return;
    $uid=!empty($_SESSION['akc_uid'])?(int)$_SESSION['akc_uid']:'NULL';
    $ip=esc(substr($_SERVER['REMOTE_ADDR']??'',0,45));
    mysqli_query($conn,"INSERT INTO activity_log (user_id,action,detail,ip) VALUES($uid,'".esc($action)."','".esc(substr((string)$detail,0,500))."','$ip')");
}
function go($url)    { header("Location: $url"); exit; }
function slugify($t) { $t=strtolower(trim($t)); $t=preg_replace('/[^a-z0-9\s-]/','', $t); $t=preg_replace('/[\s-]+/','-',$t); return trim($t,'-'); }
function upload_file($field, $subdir='logos', $allowed=['jpg','jpeg','png','gif','webp']) {
    if (empty($_FILES[$field]['name'])) return false;
    $f=$_FILES[$field];
    if ($f['error']!==UPLOAD_ERR_OK||$f['size']>MAX_UPLOAD) return false;
    $ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
    if (!in_array($ext,$allowed)) return false;
    if (in_array($ext,['jpg','jpeg','png','gif','webp'])) { $info=@getimagesize($f['tmp_name']); if(!$info) return false; }
    $fn='akc_'.uniqid().'.'.$ext;
    return move_uploaded_file($f['tmp_name'],UPLOAD_PATH.$subdir.'/'.$fn) ? $fn : false;
}
function status_badge($status) {
    $map=['live'=>['LIVE','#DC2626','#fff'],'scheduled'=>['Scheduled','#2563EB','#fff'],'completed'=>['FT','#16A34A','#fff'],'postponed'=>['Postponed','#D97706','#fff'],'cancelled'=>['Cancelled','#6B7280','#fff']];
    $b=$map[$status]??[ucfirst($status),'#6B7280','#fff'];
    return '<span style="background:'.$b[1].';color:'.$b[2].';padding:2px 9px;border-radius:20px;font-size:.62rem;font-weight:700;text-transform:uppercase">'.$b[0].'</span>';
}
function score_display($h,$a) { if($h===null&&$a===null) return '—'; return (int)$h.' – '.(int)$a; }

function db_val($q) { global $conn; if(!$conn) return 0; $r=mysqli_query($conn,$q); $row=mysqli_fetch_row($r); return (int)($row[0]??0); }
function db_rows($q) { global $conn; $rows=[]; if(!$conn) return $rows; $r=mysqli_query($conn,$q); while($r&&$row=mysqli_fetch_assoc($r)) $rows[]=$row; return $rows; }
function db_row($q) { global $conn; if(!$conn) return null; $r=mysqli_query($conn,$q); return ($r&&($row=mysqli_fetch_assoc($r))) ? $row : null; }

// ── Language helpers ───────────────────────────────────────────────
$LANG_STRINGS = [];

function load_lang($lang = 'en') {
    global $LANG_STRINGS;
    $file = __DIR__ . '/../lang/' . $lang . '.php'; // Use main RNSP lang files
    if (!file_exists($file)) $file = __DIR__ . '/../lang/en.php';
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
    $back = preg_replace('/[&?]setlang=[^&]*/', '', $back);
    go($back);
}

// Load current language
$lang_dir = __DIR__ . '/../lang';
if (is_dir($lang_dir)) load_lang(current_lang());
