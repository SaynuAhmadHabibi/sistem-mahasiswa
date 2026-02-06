<?php
require_once 'includes/auth.php';
Auth::checkLogin();

// Hanya admin yang bisa hapus mahasiswa
if (!Auth::isAdmin()) {
    header("Location: mahasiswa.php");
    exit();
}

require_once 'includes/functions.php';
$system = new MahasiswaSystem();

$success = '';
$error = '';

// Get ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: mahasiswa.php");
    exit();
}

$id = (int)$_GET['id'];

// Get current data
$mahasiswa = $system->getMahasiswaById($id);
if (!$mahasiswa) {
    header("Location: mahasiswa.php");
    exit();
}

// Handle confirmation
if (isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
    try {
        if ($system->hapusMahasiswa($id)) {
            $success = "Data mahasiswa berhasil dihapus!";
            // Redirect after 2 seconds
            header("refresh:2;url=mahasiswa.php");
        } else {
            throw new Exception("Gagal menghapus data mahasiswa");
        }
    } catch(Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Mahasiswa - Sistem Data Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .confirmation-box {
            max-width: 600px;
            margin: 50px auto;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .warning-icon {
            font-size: 60px;
            margin-bottom: 20px;
            color: #F44336;
        }
        
        .student-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: left;
        }
        
        .btn-danger {
            background: #F44336;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            margin: 0 10px;
        }
        
        .btn-cancel {
            background: #757575;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            margin: 0 10px;
        }
        
        .warning-text {
            color: #F44336;
            font-weight: bold;
            margin: 20px 0;
            padding: 15px;
            background: #ffebee;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <?php if ($success): ?>
            <div class="confirmation-box">
                <div class="warning-icon" style="color: #4CAF50;">✓</div>
                <h2>Berhasil!</h2>
                <p><?php echo $success; ?></p>
                <p>Redirect ke halaman data mahasiswa...</p>
            </div>
        <?php elseif ($error): ?>
            <div class="confirmation-box">
                <div class="warning-icon">✗</div>
                <h2>Error!</h2>
                <p><?php echo $error; ?></p>
                <a href="mahasiswa.php" class="btn-cancel">Kembali</a>
            </div>
        <?php else: ?>
            <div class="confirmation-box">
                <div class="warning-icon">⚠️</div>
                <h2>Konfirmasi Penghapusan</h2>
                <p>Anda yakin ingin menghapus data mahasiswa ini?</p>
                
                <div class="student-info">
                    <h3>Detail Mahasiswa:</h3>
                    <p><strong>NIM:</strong> <?php echo htmlspecialchars($mahasiswa['nim']); ?></p>
                    <p><strong>Nama:</strong> <?php echo htmlspecialchars($mahasiswa['nama']); ?></p>
                    <p><strong>Jurusan:</strong> <?php echo htmlspecialchars($mahasiswa['jurusan']); ?></p>
                    <p><strong>Semester:</strong> <?php echo htmlspecialchars($mahasiswa['semester']); ?></p>
                    <p><strong>Status:</strong> <?php echo htmlspecialchars($mahasiswa['status']); ?></p>
                </div>
                
                <div class="warning-text">
                    ⚠️ PERINGATAN: Tindakan ini tidak dapat dibatalkan!
                </div>
                
                <div style="margin-top: 30px;">
                    <a href="?id=<?php echo $id; ?>&confirm=yes" class="btn-danger" 
                       onclick="return confirmFinal()">Ya, Hapus Data</a>
                    <a href="mahasiswa.php" class="btn-cancel">Batal</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
    function confirmFinal() {
        return confirm('Anda yakin 100% ingin menghapus data ini? Tindakan ini TIDAK DAPAT DIBATALKAN!');
    }
    </script>
</body>
</html>