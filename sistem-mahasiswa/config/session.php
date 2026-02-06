<?php
// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set session timeout (30 menit)
$timeout_duration = 1800;

// Regenerate session ID setiap 5 menit untuk keamanan
if (!isset($_SESSION['CREATED'])) {
    $_SESSION['CREATED'] = time();
} elseif (time() - $_SESSION['CREATED'] > 300) {
    session_regenerate_id(true);
    $_SESSION['CREATED'] = time();
}

// Check session expiration
if (isset($_SESSION['LAST_ACTIVITY'])) {
    if (time() - $_SESSION['LAST_ACTIVITY'] > $timeout_duration) {
        // Session expired
        session_unset();
        session_destroy();
        
        // Redirect to login
        header("Location: login.php?error=session_expired");
        exit();
    }
}

// Update last activity time
$_SESSION['LAST_ACTIVITY'] = time();
?>