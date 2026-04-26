<?php
require_once __DIR__ . '/../config.php';
require_admin();
$id  = (int)($_GET['id'] ?? 0);
if (!$id) go(BASE_URL . '/admin/documents.php');
$doc = db_row("SELECT pd.*,p.full_name pname FROM player_documents pd JOIN players p ON p.id=pd.player_id WHERE pd.id=$id");
if (!$doc) go(BASE_URL . '/admin/documents.php');
$file = DOC_PATH . $doc['filename'];
if (!file_exists($file)) $file = UPLOAD_PATH . 'documents/' . $doc['filename'];
if (!file_exists($file)) { go(BASE_URL . '/admin/documents.php?err=file_not_found'); }
$safe = slugify($doc['pname']) . '-' . $doc['doc_type'] . '.' . strtolower(pathinfo($file, PATHINFO_EXTENSION));
log_act('Download Document', "doc {$doc['id']}", 'documents');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $safe . '"');
header('Content-Length: ' . filesize($file));
readfile($file);
exit;
