<?php
require_once 'includes/auth.php';
Auth::checkLogin();

require_once 'includes/functions.php';
$system = new MahasiswaSystem();

$user = Auth::getUserData();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Jika ada aksi update profil
    if (isset($_POST['update_profile'])) {
        // Proses update profil (contoh sederhana)
        $success = "Profil berhasil diperbarui!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna - Sistem Data Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .profile-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .profile-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: white;
            color: #667eea;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: bold;
            margin: 0 auto 20px;
        }
        
        .profile-body {
            padding: 30px;
        }
        
        .profile-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .info-label {
            font-weight: 600;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1.1rem;
            color: #333;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            border: 1px solid #e0e0e0;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        .activity-log {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .activity-item {
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            background: #e3f2fd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2196F3;
        }
        
        @media (max-width: 768px) {
            .profile-container {
                padding: 10px;
            }
            
            .profile-header {
                padding: 20px;
            }
            
            .profile-body {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="profile-container">
        <?php if ($success): ?>
            <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #155724;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #721c24;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($user['nama'], 0, 1)); ?>
                </div>
                <h2><?php echo htmlspecialchars($user['nama']); ?></h2>
                <p><?php echo htmlspecialchars($user['role']); ?></p>
            </div>
            
            <div class="profile-body">
                <h3>Informasi Profil</h3>
                <div class="profile-info">
                    <div class="info-item">
                        <div class="info-label">Username</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['username']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Role</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['role']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Status Login</div>
                        <div class="info-value">Online</div>
                    </div>
                </div>
                
                <?php if ($user['role'] == 'admin'): ?>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value">
                            <?php
                            $total_mahasiswa = $system->getTotalMahasiswa();
                            echo $total_mahasiswa;
                            ?>
                        </div>
                        <div class="stat-label">Total Mahasiswa</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-value">
                            <?php
                            $total_aktif = $system->getTotalAktif();
                            echo $total_aktif;
                            ?>
                        </div>
                        <div class="stat-label">Mahasiswa Aktif</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-value">
                            <?php
                            $avg_ipk = $system->getAverageIPK();
                            echo number_format($avg_ipk, 2);
                            ?>
                        </div>
                        <div class="stat-label">Rata-rata IPK</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-value">
                            <?php
                            $total_jurusan = $system->getTotalJurusan();
                            echo $total_jurusan;
                            ?>
                        </div>
                        <div class="stat-label">Program Studi</div>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="activity-log">
                    <h4>Aktivitas Terbaru</h4>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <div>
                            <strong>Login terakhir</strong>
                            <p>Anda login ke sistem pada <?php echo date('d/m/Y H:i'); ?></p>
                        </div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-user-clock"></i>
                        </div>
                        <div>
                            <strong>Durasi sesi</strong>
                            <p>Sesi aktif selama 30 menit</p>
                        </div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <div>
                            <strong>Akses terakhir</strong>
                            <p>Halaman: <?php echo basename($_SERVER['PHP_SELF']); ?></p>
                        </div>
                    </div>
                </div>
                
                <div style="margin-top: 30px; text-align: center;">
                    <a href="dashboard.php" class="btn" style="background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">
                        <i class="fas fa-home"></i> Kembali ke Dashboard
                    </a>
                    <a href="logout.php" class="btn" style="background: #F44336; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-left: 10px;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>