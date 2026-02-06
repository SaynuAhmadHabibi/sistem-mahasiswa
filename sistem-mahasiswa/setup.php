<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Sistem Data Mahasiswa</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f7fa; }
        .container { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .success { color: #4CAF50; background: #e8f5e9; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .error { color: #F44336; background: #ffebee; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .warning { color: #FF9800; background: #fff3e0; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .info { color: #2196F3; background: #e3f2fd; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .step { margin: 30px 0; padding: 20px; border-left: 4px solid #667eea; background: #f8f9fa; }
        .btn { background: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn:hover { background: #45a049; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Setup Sistem Data Mahasiswa</h1>
        <p>Setup database dan data awal untuk sistem data mahasiswa.</p>';
        
try {
    // Step 1: Connect to MySQL server
    echo '<div class="step"><h2>Step 1: Koneksi Database</h2>';
    
    $host = "localhost";
    $username = "root";
    $password = "";
    
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo '<div class="success">✓ Berhasil terkoneksi ke MySQL Server</div>';
    
    // Step 2: Create database
    echo '</div><div class="step"><h2>Step 2: Membuat Database</h2>';
    
    $dbname = "sistem_mahasiswa";
    $sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    $conn->exec($sql);
    
    echo '<div class="success">✓ Database "sistem_mahasiswa" berhasil dibuat</div>';
    
    // Use the database
    $conn->exec("USE $dbname");
    
    // Step 3: Create tables
    echo '</div><div class="step"><h2>Step 3: Membuat Tabel</h2>';
    
    // Users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        nama_lengkap VARCHAR(100),
        email VARCHAR(100),
        role ENUM('admin', 'dosen', 'mahasiswa') DEFAULT 'mahasiswa',
        status ENUM('aktif', 'non-aktif') DEFAULT 'aktif',
        remember_token VARCHAR(100),
        last_login DATETIME,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $conn->exec($sql);
    echo '<div class="success">✓ Tabel "users" berhasil dibuat</div>';
    
    // Mahasiswa table
    $sql = "CREATE TABLE IF NOT EXISTS mahasiswa (
        id INT PRIMARY KEY AUTO_INCREMENT,
        nim VARCHAR(20) UNIQUE NOT NULL,
        nama VARCHAR(100) NOT NULL,
        jenis_kelamin ENUM('L', 'P') NOT NULL,
        tempat_lahir VARCHAR(50),
        tanggal_lahir DATE,
        jurusan VARCHAR(50) NOT NULL,
        semester INT(2) NOT NULL,
        alamat TEXT,
        email VARCHAR(100),
        no_hp VARCHAR(15),
        foto VARCHAR(255),
        status ENUM('aktif', 'non-aktif', 'cuti') DEFAULT 'aktif',
        ipk DECIMAL(3,2),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $conn->exec($sql);
    echo '<div class="success">✓ Tabel "mahasiswa" berhasil dibuat</div>';
    
    // Nilai table
    $sql = "CREATE TABLE IF NOT EXISTS nilai_mahasiswa (
        id INT PRIMARY KEY AUTO_INCREMENT,
        mahasiswa_id INT,
        mata_kuliah VARCHAR(100),
        semester INT(2),
        nilai_huruf ENUM('A', 'B', 'C', 'D', 'E'),
        nilai_angka DECIMAL(5,2),
        sks INT(2),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $conn->exec($sql);
    echo '<div class="success">✓ Tabel "nilai_mahasiswa" berhasil dibuat</div>';
    
    // Step 4: Insert default data
    echo '</div><div class="step"><h2>Step 4: Data Awal</h2>';
    
    // Default users dengan password yang berbeda
    $users = [
        [
            'username' => 'admin',
            'password' => password_hash('Admin@123', PASSWORD_BCRYPT, ['cost' => 12]),
            'nama_lengkap' => 'Administrator Sistem',
            'email' => 'admin@sistem.com',
            'role' => 'admin'
        ],
        [
            'username' => 'dosen1',
            'password' => password_hash('Dosen@2024', PASSWORD_BCRYPT, ['cost' => 12]),
            'nama_lengkap' => 'Prof. Dr. Ahmad S.T., M.T.',
            'email' => 'dosen1@kampus.ac.id',
            'role' => 'dosen'
        ],
        [
            'username' => 'dosen2',
            'password' => password_hash('DsenKampus99', PASSWORD_BCRYPT, ['cost' => 12]),
            'nama_lengkap' => 'Dr. Siti Nurhaliza, M.Sc.',
            'email' => 'dosen2@kampus.ac.id',
            'role' => 'dosen'
        ],
        [
            'username' => 'mahasiswa1',
            'password' => password_hash('Mhs2024Budi', PASSWORD_BCRYPT, ['cost' => 12]),
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'budi@student.ac.id',
            'role' => 'mahasiswa'
        ],
        [
            'username' => 'mahasiswa2',
            'password' => password_hash('SitiRahayu21', PASSWORD_BCRYPT, ['cost' => 12]),
            'nama_lengkap' => 'Siti Rahayu',
            'email' => 'siti@student.ac.id',
            'role' => 'mahasiswa'
        ],
        [
            'username' => 'mahasiswa3',
            'password' => password_hash('FauziAhmad88', PASSWORD_BCRYPT, ['cost' => 12]),
            'nama_lengkap' => 'Ahmad Fauzi',
            'email' => 'ahmad@student.ac.id',
            'role' => 'mahasiswa'
        ]
    ];
    
    $user_count = 0;
    foreach ($users as $user) {
        $sql = "INSERT IGNORE INTO users (username, password, nama_lengkap, email, role, status) 
                VALUES (?, ?, ?, ?, ?, 'aktif')";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute([
            $user['username'],
            $user['password'],
            $user['nama_lengkap'],
            $user['email'],
            $user['role']
        ])) {
            $user_count++;
            echo "<div class='success'>✓ User '{$user['username']}' ({$user['role']}) berhasil ditambahkan</div>";
        }
    }
    echo "<div class='success'><strong>Total: $user_count user berhasil dibuat</strong></div>";
    
    // Sample mahasiswa data
    $mahasiswa_data = [
        ['202201001', 'Budi Santoso', 'L', 'Jakarta', '2000-05-15', 'TI', 5, 'Jl. Merdeka No. 123', 'budi@student.ac.id', '081234567890', 3.45, 'aktif'],
        ['202201002', 'Siti Rahayu', 'P', 'Bandung', '2001-03-22', 'SI', 3, 'Jl. Asia Afrika No. 45', 'siti@student.ac.id', '081234567891', 3.78, 'aktif'],
        ['202201003', 'Ahmad Fauzi', 'L', 'Surabaya', '2000-11-30', 'TK', 7, 'Jl. Diponegoro No. 67', 'ahmad@student.ac.id', '081234567892', 3.12, 'aktif'],
        ['202201004', 'Dewi Anggraini', 'P', 'Yogyakarta', '2001-07-18', 'MI', 1, 'Jl. Malioboro No. 89', 'dewi@student.ac.id', '081234567893', 3.90, 'aktif'],
        ['202201005', 'Rizki Ramadhan', 'L', 'Medan', '2000-12-25', 'TI', 5, 'Jl. Gatot Subroto No. 12', 'rizki@student.ac.id', '081234567894', 2.85, 'non-aktif'],
        ['202201006', 'Maya Sari', 'P', 'Semarang', '2001-02-14', 'SI', 3, 'Jl. Pemuda No. 34', 'maya@student.ac.id', '081234567895', 3.65, 'cuti']
    ];
    
    $mahasiswa_count = 0;
    foreach ($mahasiswa_data as $data) {
        $sql = "INSERT IGNORE INTO mahasiswa (nim, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, jurusan, semester, alamat, email, no_hp, ipk, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt->execute($data)) {
            $mahasiswa_count++;
        }
    }
    echo "<div class='success'>✓ $mahasiswa_count data mahasiswa berhasil ditambahkan</div>";
    
    // Step 5: Create uploads directory
    echo '</div><div class="step"><h2>Step 5: Setup Folder</h2>';
    
    $folders = ['uploads', 'uploads/foto_mahasiswa', 'backup'];
    foreach ($folders as $folder) {
        if (!file_exists($folder)) {
            if (mkdir($folder, 0755, true)) {
                echo "<div class='success'>✓ Folder '$folder' berhasil dibuat</div>";
            } else {
                echo "<div class='warning'>⚠ Gagal membuat folder '$folder'</div>";
            }
        } else {
            echo "<div class='info'>✓ Folder '$folder' sudah ada</div>";
        }
    }
    
    // Step 6: Test configuration
    echo '</div><div class="step"><h2>Step 6: Testing Sistem</h2>';
    
    // Test database connection from config
    require_once 'config/database.php';
    $db = new Database();
    $test_conn = $db->getConnection();
    
    if ($test_conn) {
        echo '<div class="success">✓ Konfigurasi database berhasil di-test</div>';
    }
    
    // Test session
    session_start();
    $_SESSION['test'] = 'ok';
    if (isset($_SESSION['test'])) {
        echo '<div class="success">✓ Konfigurasi session berhasil</div>';
    }
    
    // Final step
    echo '</div><div class="step"><h2>Setup Selesai!</h2>';
    
    echo '<div class="info">
        <h3>📝 Informasi Login:</h3>
        <table>
            <tr><th>Username</th><th>Password</th><th>Role</th><th>Email</th></tr>
            <tr><td><strong>admin</strong></td><td>Admin@123</td><td>Admin</td><td>admin@sistem.com</td></tr>
            <tr><td><strong>dosen1</strong></td><td>Dosen@2024</td><td>Dosen</td><td>dosen1@kampus.ac.id</td></tr>
            <tr><td><strong>dosen2</strong></td><td>DsenKampus99</td><td>Dosen</td><td>dosen2@kampus.ac.id</td></tr>
            <tr><td><strong>mahasiswa1</strong></td><td>Mhs2024Budi</td><td>Mahasiswa</td><td>budi@student.ac.id</td></tr>
            <tr><td><strong>mahasiswa2</strong></td><td>SitiRahayu21</td><td>Mahasiswa</td><td>siti@student.ac.id</td></tr>
            <tr><td><strong>mahasiswa3</strong></td><td>FauziAhmad88</td><td>Mahasiswa</td><td>ahmad@student.ac.id</td></tr>
        </table>
        <p style="color: #F44336;"><strong>⚠️ Catatan:</strong> Ganti password ini setelah login pertama kali!</p>
    </div>';
    
    echo '<div style="margin-top: 30px; text-align: center;">
        <a href="login.php" class="btn" style="font-size: 18px; padding: 15px 30px;">🚀 Lanjut ke Halaman Login</a>
    </div>';
    
} catch(PDOException $e) {
    echo '<div class="error">❌ Error: ' . $e->getMessage() . '</div>';
    echo '<p>Pastikan MySQL server berjalan dan kredensial database benar.</p>';
}

echo '</div></body></html>';
?>