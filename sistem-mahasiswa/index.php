<?php
session_start();

// Redirect berdasarkan status login
if (isset($_SESSION['user_id'])) {
    // Sudah login, redirect ke dashboard
    header("Location: dashboard.php");
    exit();
} else {
    // Belum login, redirect ke login
    header("Location: login.php");
    exit();
}
?>