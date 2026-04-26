<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json');
header('Cache-Control: no-cache');
$fid = (int)($_GET['fixture'] ?? 0);
if (!$fid || !$conn) { echo json_encode(['error'=>'invalid']); exit; }

// Get basic score from results table (joined with fixtures)
$r = mysqli_query($conn,"SELECT f.status, r.home_score, r.away_score 
    FROM fixtures f 
    LEFT JOIN results r ON r.fixture_id=f.id 
    WHERE f.id=$fid LIMIT 1");

$match = $r ? mysqli_fetch_assoc($r) : null;
if (!$match) { echo json_encode(['error'=>'not_found']); exit; }

echo json_encode([
    'home_score' => (int)($match['home_score'] ?? 0),
    'away_score' => (int)($match['away_score'] ?? 0),
    'status'     => $match['status'],
    'events'     => [] 
]);