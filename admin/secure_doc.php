<?php
require_once __DIR__ . '/../config.php';
require_admin();
$id  = (int)($_GET['id'] ?? 0);
if (!$id) { http_response_code(404); exit; }
$doc = db_row("SELECT filename FROM player_documents WHERE id=$id");
if (!$doc) { http_response_code(404); exit; }
$file = DOC_PATH . $doc['filename'];
if (!file_exists($file)) $file = UPLOAD_PATH . 'documents/' . $doc['filename'];
if (!file_exists($file)) { http_response_code(404); exit; }
$ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
$mime_map = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','gif'=>'image/gif','webp'=>'image/webp','pdf'=>'application/pdf'];
$mime = isset($mime_map[$ext]) ? $mime_map[$ext] : 'application/octet-stream';
header('Content-Type: ' . $mime);
header('Cache-Control: no-store, no-cache, must-revalidate');
header('X-Content-Type-Options: nosniff');
readfile($file);
exit;
