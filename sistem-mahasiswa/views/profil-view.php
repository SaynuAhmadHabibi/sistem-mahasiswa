<?php
/**
 * View untuk halaman profil
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna - Sistem Data Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/profil.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="profile-container">
        <!-- Alert Messages -->
        <?php if (!empty($success)): ?>
            <div class="alert alert-success" role="alert">
                <i class="fas fa-check-circle"></i>
                <span><?php echo htmlspecialchars($success); ?></span>
                <button class="alert-close" onclick="this.parentElement.style.display='none';">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-error" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
                <button class="alert-close" onclick="this.parentElement.style.display='none';">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>
        
        <!-- Profile Card -->
        <div class="profile-card">
            <!-- Profile Header -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php echo $avatar_initial; ?>
                </div>
                <h1 class="profile-name"><?php echo htmlspecialchars($user['nama']); ?></h1>
                <p class="profile-role">
                    <i class="fas fa-briefcase"></i>
                    <?php echo $role_display; ?>
                </p>
            </div>
            
            <!-- Profile Body -->
            <div class="profile-body">
                <!-- Section: Informasi Profil -->
                <section class="profile-section">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="fas fa-user"></i> Informasi Profil
                        </h2>
                    </div>
                    
                    <div class="profile-info">
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-user-circle"></i> Username
                            </div>
                            <div class="info-value">
                                <?php echo htmlspecialchars($user['username']); ?>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-envelope"></i> Email
                            </div>
                            <div class="info-value">
                                <a href="mailto:<?php echo htmlspecialchars($user['email']); ?>">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                </a>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-shield-alt"></i> Akses Level
                            </div>
                            <div class="info-value">
                                <span class="badge badge-<?php echo htmlspecialchars($user['role']); ?>">
                                    <?php echo strtoupper($user['role']); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-circle"></i> Status
                            </div>
                            <div class="info-value">
                                <span class="status-badge status-online">
                                    <span class="status-dot"></span> Online
                                </span>
                            </div>
                        </div>
                    </div>
                </section>
                
                <!-- Section: Statistik (Admin Only) -->
                <?php if ($user['role'] == 'admin'): ?>
                <section class="profile-section">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="fas fa-chart-bar"></i> Statistik Sistem
                        </h2>
                    </div>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-value">
                                <?php echo number_format($stats['total_mahasiswa']); ?>
                            </div>
                            <div class="stat-label">Total Mahasiswa</div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="stat-value">
                                <?php echo number_format($stats['total_aktif']); ?>
                            </div>
                            <div class="stat-label">Mahasiswa Aktif</div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div class="stat-value">
                                <?php echo number_format($stats['avg_ipk'], 2); ?>
                            </div>
                            <div class="stat-label">Rata-rata IPK</div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="stat-value">
                                <?php echo number_format($stats['total_jurusan']); ?>
                            </div>
                            <div class="stat-label">Program Studi</div>
                        </div>
                    </div>
                </section>
                <?php endif; ?>
                
                <!-- Section: Aktivitas Terbaru -->
                <section class="profile-section">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="fas fa-history"></i> Aktivitas Terbaru
                        </h2>
                    </div>
                    
                    <div class="activity-log">
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-sign-in-alt"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">Login terakhir</div>
                                <div class="activity-time">
                                    <?php echo $current_time; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-user-clock"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">Durasi sesi</div>
                                <div class="activity-time">Sesi aktif</div>
                            </div>
                        </div>
                        
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-file"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">Akses terakhir</div>
                                <div class="activity-time">
                                    <code><?php echo htmlspecialchars($current_page); ?></code>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                
                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="dashboard.php" class="btn btn-primary">
                        <i class="fas fa-home"></i> Kembali ke Dashboard
                    </a>
                    <a href="logout.php" class="btn btn-danger" 
                       onclick="return confirm('Apakah Anda yakin ingin logout?');">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 5000);
            });
        });
    </script>
</body>
</html>