<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$timeout_duration = 600; // 10 minutes in seconds

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

if (isset($_SESSION['last_activity'])) {
    $elapsed_time = time() - $_SESSION['last_activity'];
    if ($elapsed_time > $timeout_duration) {
        // Session expired
        session_unset();
        session_destroy();
        header("Location: login.php?expired=1");
        exit;
    }
}

// Update last activity timestamp
$_SESSION['last_activity'] = time();
?>
