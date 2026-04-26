<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json');
header('Cache-Control: no-cache');
$fid = (int)($_GET['fixture'] ?? 0);

// CSRF validation for AJAX
$csrf_token = $_GET['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!hash_equals($_SESSION['_csrf'] ?? '', $csrf_token)) {
    echo json_encode(['error'=>'csrf_invalid','message'=>'Security token invalid. Please refresh and try again.']);
    exit;
}

if (!$fid || !$conn) { echo json_encode(['error'=>'invalid']); exit; }

// Get basic score
$r = mysqli_query($conn,"SELECT home_score, away_score, status FROM fixtures WHERE id=$fid LIMIT 1");
$match = $r ? mysqli_fetch_assoc($r) : null;
if (!$match) { echo json_encode(['error'=>'not_found']); exit; }

// Get events
$events = [];
$er = mysqli_query($conn,"SELECT minute, event_type, description, p.full_name as pname 
    FROM match_events me 
    LEFT JOIN players p ON p.id=me.player_id 
    WHERE me.fixture_id=$fid 
    ORDER BY me.minute ASC, me.id ASC");
while ($er && $row = mysqli_fetch_assoc($er)) {
    $events[] = $row;
}

echo json_encode([
    'home_score' => (int)$match['home_score'],
    'away_score' => (int)$match['away_score'],
    'status'     => $match['status'],
    'events'     => $events
]);