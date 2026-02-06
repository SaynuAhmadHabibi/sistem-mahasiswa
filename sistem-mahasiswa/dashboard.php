<?php
/**
 * Dashboard Admin
 * Menampilkan overview statistik dan aktivitas sistem
 */

require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Validasi login
Auth::checkLogin();

// Validasi hanya admin yang bisa akses
if (!Auth::isAdmin()) {
    header("Location: mahasiswa.php");
    exit();
}

$system = new MahasiswaSystem();

// Get all statistics
try {
    $stats = $system->getStatistics();
} catch (Exception $e) {
    error_log("Dashboard Error: " . $e->getMessage());
    $stats = [];
}

// Get recent activities
try {
    $recent_activities = $system->getRecentActivities(5);
} catch (Exception $e) {
    error_log("Dashboard Activities Error: " . $e->getMessage());
    $recent_activities = [];
}

// Get user data
$user = Auth::getUserData();
$current_time = date('d/m/Y H:i:s');
$user_name = htmlspecialchars($user['nama'] ?? 'Admin');
$user_role = htmlspecialchars(ucfirst($user['role'] ?? 'admin'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Data IPK Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="dashboard">
            <!-- Welcome Section -->
            <div class="welcome-section">
                <h1>
                    <i class="fas fa-wave-hand"></i> Selamat Datang, <?php echo $user_name; ?>!
                </h1>
                <p>Anda login sebagai <strong><?php echo $user_role; ?></strong></p>
                <p>
                    <i class="fas fa-clock"></i> Terakhir login: <?php echo $current_time; ?>
                </p>
            </div>
            
            <!-- Statistics Grid -->
            <div class="stats-grid">
                <!-- Total Mahasiswa -->
                <div class="stat-card">
                    <div class="stat-icon">👨‍🎓</div>
                    <div class="stat-value"><?php echo isset($stats['total']) ? number_format($stats['total']) : 0; ?></div>
                    <div class="stat-label">Total Mahasiswa</div>
                    <div class="stat-breakdown">
                        <span class="status-aktif">
                            <i class="fas fa-check-circle"></i> <?php echo isset($stats['aktif']) ? $stats['aktif'] : 0; ?> Aktif
                        </span>
                        <span class="status-cuti">
                            <i class="fas fa-pause-circle"></i> <?php echo isset($stats['cuti']) ? $stats['cuti'] : 0; ?> Cuti
                        </span>
                        <span class="status-nonaktif">
                            <i class="fas fa-times-circle"></i> <?php echo isset($stats['non-aktif']) ? $stats['non-aktif'] : 0; ?> Non-aktif
                        </span>
                    </div>
                </div>
                
                <!-- Average IPK -->
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-value"><?php echo isset($stats['avg_ipk']) ? number_format($stats['avg_ipk'], 2) : '0.00'; ?></div>
                    <div class="stat-label">Rata-rata IPK</div>
                    <div class="stat-breakdown">
                        <?php
                        $ipk = isset($stats['avg_ipk']) ? $stats['avg_ipk'] : 0;
                        if ($ipk >= 3.5) {
                            echo '<span class="grade-excellent">Kategori: Sangat Baik</span>';
                        } elseif ($ipk >= 3.0) {
                            echo '<span class="grade-good">Kategori: Baik</span>';
                        } elseif ($ipk >= 2.5) {
                            echo '<span class="grade-fair">Kategori: Cukup</span>';
                        } else {
                            echo '<span class="grade-poor">Kategori: Perlu Perhatian</span>';
                        }
                        ?>
                    </div>
                </div>
                
                <!-- Program Studi -->
                <div class="stat-card">
                    <div class="stat-icon">🏛️</div>
                    <div class="stat-value"><?php echo isset($stats['per_jurusan']) ? count($stats['per_jurusan']) : 0; ?></div>
                    <div class="stat-label">Program Studi</div>
                    <div class="stat-breakdown">
                        <?php
                        if (isset($stats['per_jurusan']) && !empty($stats['per_jurusan'])) {
                            foreach(array_slice($stats['per_jurusan'], 0, 3) as $jurusan => $count) {
                                echo "<div><strong>$jurusan:</strong> $count mahasiswa</div>";
                            }
                            if (count($stats['per_jurusan']) > 3) {
                                echo "<div><em>...dan " . (count($stats['per_jurusan']) - 3) . " program studi lainnya</em></div>";
                            }
                        }
                        ?>
                    </div>
                </div>
                
                <!-- Semester Distribution -->
                <div class="stat-card">
                    <div class="stat-icon">📈</div>
                    <div class="stat-value"><?php echo isset($stats['per_semester']) ? count($stats['per_semester']) : 0; ?></div>
                    <div class="stat-label">Tingkat Semester</div>
                    <div class="stat-breakdown">
                        <?php
                        if (isset($stats['per_semester']) && !empty($stats['per_semester'])) {
                            $semester_labels = [];
                            foreach($stats['per_semester'] as $sem => $count) {
                                $semester_labels[] = "Sem $sem: $count";
                            }
                            echo '<small>' . implode(', ', $semester_labels) . '</small>';
                        }
                        ?>
                    </div>
                </div>
            </div>
            
            <!-- Charts Section -->
            <div class="chart-container">
                <h2>
                    <i class="fas fa-chart-bar"></i> Distribusi Mahasiswa per Jurusan
                </h2>
                
                <div class="chart-grid">
                    <!-- Chart Bar -->
                    <div class="chart-wrapper">
                        <div class="chart">
                            <?php
                            if (isset($stats['per_jurusan']) && !empty($stats['per_jurusan'])) {
                                $max_value = max($stats['per_jurusan']);
                                foreach($stats['per_jurusan'] as $jurusan => $count) {
                                    $percentage = ($count / $max_value) * 100;
                                    $height = ($percentage * 2) + 50; // Min height 50px
                                    ?>
                                    <div class="chart-bar-container" title="<?php echo "$jurusan: $count mahasiswa"; ?>">
                                        <div class="chart-bar" style="height: <?php echo $height; ?>px;" data-value="<?php echo $count; ?>"></div>
                                        <div class="chart-bar-label"><?php echo htmlspecialchars($jurusan); ?></div>
                                        <div class="chart-bar-value"><?php echo $count; ?></div>
                                    </div>
                                    <?php
                                }
                            } else {
                                echo '<p class="text-center">Tidak ada data</p>';
                            }
                            ?>
                        </div>
                    </div>
                    
                    <!-- Statistics Table -->
                    <div class="stats-table-wrapper">
                        <h3>Statistik Detail</h3>
                        <table class="stats-table">
                            <thead>
                                <tr>
                                    <th>Program Studi</th>
                                    <th>Jumlah</th>
                                    <th>Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (isset($stats['per_jurusan']) && !empty($stats['per_jurusan'])) {
                                    $total = isset($stats['total']) ? $stats['total'] : 1;
                                    $counter = 0;
                                    foreach($stats['per_jurusan'] as $jurusan => $count) {
                                        $counter++;
                                        $percentage = $total > 0 ? round(($count / $total) * 100, 2) : 0;
                                        $bg_color = $counter % 2 == 0 ? 'even' : 'odd';
                                        ?>
                                        <tr class="<?php echo $bg_color; ?>">
                                            <td><?php echo htmlspecialchars($jurusan); ?></td>
                                            <td><?php echo $count; ?></td>
                                            <td>
                                                <div class="progress-bar">
                                                    <div class="progress-fill" style="width: <?php echo $percentage; ?>%;"></div>
                                                    <span class="progress-text"><?php echo $percentage; ?>%</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo '<tr><td colspan="3" class="text-center">Tidak ada data</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <section class="quick-actions-section">
                <h2>
                    <i class="fas fa-lightning-bolt"></i> Aksi Cepat
                </h2>
                <div class="quick-actions">
                    <a href="tambah-mahasiswa.php" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h3>Tambah Mahasiswa</h3>
                        <p>Tambah data mahasiswa baru</p>
                    </a>
                    
                    <a href="mahasiswa.php" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Data Mahasiswa</h3>
                        <p>Lihat semua data mahasiswa</p>
                    </a>
                    
                    <a href="export.php" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-download"></i>
                        </div>
                        <h3>Export Data</h3>
                        <p>Export data ke CSV/Excel</p>
                    </a>
                    
                    <a href="report.php" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <h3>Laporan</h3>
                        <p>Lihat laporan statistik</p>
                    </a>
                </div>
            </section>
            
            <!-- Recent Activities -->
            <section class="activity-section">
                <h2>
                    <i class="fas fa-history"></i> Aktivitas Terbaru
                </h2>
                <div class="activity-log">
                    <?php if (empty($recent_activities)): ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>Tidak ada aktivitas terbaru.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($recent_activities as $activity): ?>
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <?php 
                                    $status = htmlspecialchars($activity['status'] ?? 'aktif');
                                    switch($status) {
                                        case 'aktif':
                                            echo '<i class="fas fa-check-circle"></i>';
                                            break;
                                        case 'cuti':
                                            echo '<i class="fas fa-pause-circle"></i>';
                                            break;
                                        case 'non-aktif':
                                            echo '<i class="fas fa-times-circle"></i>';
                                            break;
                                        case 'lulus':
                                            echo '<i class="fas fa-graduation-cap"></i>';
                                            break;
                                        default:
                                            echo '<i class="fas fa-user"></i>';
                                    }
                                    ?>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">
                                        <strong><?php echo htmlspecialchars($activity['nama']); ?></strong>
                                        <span class="activity-nim">(NIM: <?php echo htmlspecialchars($activity['nim']); ?>)</span>
                                    </div>
                                    <div class="activity-meta">
                                        <span class="activity-jurusan">
                                            <i class="fas fa-book"></i> <?php echo htmlspecialchars($activity['jurusan'] ?? '-'); ?>
                                        </span>
                                        <span class="activity-time">
                                            <i class="fas fa-clock"></i> 
                                            <?php echo date('d/m/Y H:i', strtotime($activity['updated_at'] ?? 'now')); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="assets/js/dashboard.js"></script>
</body>
</html>