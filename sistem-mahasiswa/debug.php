<?php
// File untuk debugging sistem
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <title>Debug System - Sistem Data Mahasiswa</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f7fa; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .success { color: #4CAF50; background: #e8f5e9; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .error { color: #F44336; background: #ffebee; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .warning { color: #FF9800; background: #fff3e0; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .info { color: #2196F3; background: #e3f2fd; padding: 10px; border-radius: 5px; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #f0f0f0; }
        .section { margin: 30px 0; padding: 20px; border-left: 4px solid #667eea; background: #f8f9fa; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>Debug System - Sistem Data Mahasiswa</h1>
        <p>File ini untuk mengecek status sistem dan debugging.</p>";
        
try {
    // Section 1: PHP Info
    echo "<div class='section'><h2>1. Informasi PHP</h2>";
    echo "<div class='info'>PHP Version: " . phpversion() . "</div>";
    echo "<div class='info'>Server: " . $_SERVER['SERVER_SOFTWARE'] . "</div>";
    echo "<div class='info'>System: " . php_uname() . "</div>";
    
    // Check PHP extensions
    $required_extensions = ['pdo_mysql', 'session', 'gd', 'mbstring'];
    foreach ($required_extensions as $ext) {
        if (extension_loaded($ext)) {
            echo "<div class='success'>✓ Extension $ext: Loaded</div>";
        } else {
            echo "<div class='error'>✗ Extension $ext: Not loaded</div>";
        }
    }
    echo "</div>";
    
    // Section 2: Database Connection
    echo "<div class='section'><h2>2. Database Connection</h2>";
    try {
        require_once 'config/database.php';
        $database = new Database();
        $conn = $database->getConnection();
        
        echo "<div class='success'>✓ Database connection successful</div>";
        
        // Check tables
        $tables = ['users', 'mahasiswa', 'nilai_mahasiswa'];
        foreach ($tables as $table) {
            $stmt = $conn->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() > 0) {
                echo "<div class='success'>✓ Table $table: Exists</div>";
            } else {
                echo "<div class='error'>✗ Table $table: Missing</div>";
            }
        }
        
        // Count records
        echo "<h3>Record Count:</h3>";
        $counts = [
            'users' => 'SELECT COUNT(*) FROM users',
            'mahasiswa' => 'SELECT COUNT(*) FROM mahasiswa',
            'nilai_mahasiswa' => 'SELECT COUNT(*) FROM nilai_mahasiswa'
        ];
        
        foreach ($counts as $table => $query) {
            $count = $conn->query($query)->fetchColumn();
            echo "<div class='info'>$table: $count records</div>";
        }
        
    } catch(Exception $e) {
        echo "<div class='error'>✗ Database error: " . $e->getMessage() . "</div>";
    }
    echo "</div>";
    
    // Section 3: Session Info
    echo "<div class='section'><h2>3. Session Information</h2>";
    session_start();
    if (session_status() === PHP_SESSION_ACTIVE) {
        echo "<div class='success'>✓ Session is active</div>";
        echo "<div class='info'>Session ID: " . session_id() . "</div>";
        
        if (!empty($_SESSION)) {
            echo "<h3>Session Data:</h3>";
            echo "<table>";
            echo "<tr><th>Key</th><th>Value</th></tr>";
            foreach ($_SESSION as $key => $value) {
                echo "<tr><td>$key</td><td>" . htmlspecialchars(print_r($value, true)) . "</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<div class='warning'>Session is empty</div>";
        }
    } else {
        echo "<div class='error'>✗ Session is not active</div>";
    }
    echo "</div>";
    
    // Section 4: File Permissions
    echo "<div class='section'><h2>4. File Permissions</h2>";
    $folders = [
        'uploads' => 'For uploaded files',
        'uploads/foto_mahasiswa' => 'For student photos',
        'logs' => 'For error logs'
    ];
    
    foreach ($folders as $folder => $desc) {
        if (file_exists($folder)) {
            if (is_writable($folder)) {
                echo "<div class='success'>✓ Folder $folder: Exists and writable</div>";
            } else {
                echo "<div class='warning'>⚠ Folder $folder: Exists but not writable</div>";
            }
        } else {
            if (mkdir($folder, 0755, true)) {
                echo "<div class='success'>✓ Folder $folder: Created successfully</div>";
            } else {
                echo "<div class='error'>✗ Folder $folder: Cannot create</div>";
            }
        }
    }
    echo "</div>";
    
    // Section 5: System Check
    echo "<div class='section'><h2>5. System Check</h2>";
    
    // Check if required files exist
    $required_files = [
        'config/database.php',
        'config/session.php',
        'includes/functions.php',
        'includes/auth.php',
        'index.php',
        'login.php',
        'dashboard.php',
        'mahasiswa.php'
    ];
    
    foreach ($required_files as $file) {
        if (file_exists($file)) {
            echo "<div class='success'>✓ File $file: Exists</div>";
        } else {
            echo "<div class='error'>✗ File $file: Missing</div>";
        }
    }
    
    // Check .htaccess
    if (file_exists('.htaccess')) {
        echo "<div class='success'>✓ .htaccess: Exists</div>";
    } else {
        echo "<div class='warning'>⚠ .htaccess: Missing (optional for security)</div>";
    }
    
    echo "</div>";
    
    // Section 6: Quick Actions
    echo "<div class='section'><h2>6. Quick Actions</h2>";
    echo "<p><a href='setup.php' style='background: #4CAF50; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block;'>Run Setup Again</a></p>";
    echo "<p><a href='login.php' style='background: #2196F3; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block;'>Go to Login</a></p>";
    echo "<p><a href='dashboard.php' style='background: #FF9800; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block;'>Go to Dashboard</a></p>";
    echo "</div>";
    
} catch(Exception $e) {
    echo "<div class='error'>Error: " . $e->getMessage() . "</div>";
}

echo "</div></body></html>";
?>