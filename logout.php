<?php
require_once __DIR__ . '/config.php';
log_act('Logout','','auth');
session_destroy();
go(BASE_URL.'/index.php');
