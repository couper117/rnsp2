<?php
require_once __DIR__ . '/../config.php';
require_admin();
$id = (int)($_GET['id'] ?? 0);
if (!$id) go(BASE_URL . '/admin/news.php');
go(BASE_URL . '/admin/add_news.php?edit=' . $id);
