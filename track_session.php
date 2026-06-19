<?php
header('Content-Type: application/json');
session_start();

$db_file = 'database.json';

if (!file_exists($db_file)) {
    echo json_encode(['status' => 'error', 'message' => 'Database file missing.']);
    exit;
}

$db = json_decode(file_get_contents($db_file), true);
if (!$db) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid database structure.']);
    exit;
}

if (!isset($db['stats'])) {
    $db['stats'] = ['total_visits' => 0, 'total_duration_seconds' => 0, 'session_count' => 0];
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

if ($action === 'start') {
    // Only count new visit if we haven't already marked this PHP session as active
    if (!isset($_SESSION['tracked_this_session'])) {
        $_SESSION['tracked_this_session'] = true;
        $db['stats']['total_visits']++;
        $db['stats']['session_count']++;
        file_put_contents($db_file, json_encode($db, JSON_PRETTY_PRINT));
    }
    echo json_encode(['status' => 'success', 'message' => 'Session initialized.']);
    exit;
} elseif ($action === 'heartbeat') {
    // Each heartbeat adds 10 seconds of stay duration
    $db['stats']['total_duration_seconds'] += 10;
    file_put_contents($db_file, json_encode($db, JSON_PRETTY_PRINT));
    echo json_encode(['status' => 'success', 'message' => 'Heartbeat acknowledged.']);
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
exit;
?>
