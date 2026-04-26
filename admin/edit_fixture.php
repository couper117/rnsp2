<?php
require_once __DIR__ . '/../config.php';
require_admin();
$id = (int)($_GET['id'] ?? 0);
if (!$id) go(BASE_URL.'/admin/fixtures.php');
go(BASE_URL.'/admin/add_fixture.php?edit='.$id);
