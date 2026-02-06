<?php
require_once 'includes/auth.php';
Auth::checkLogin();

// Hanya admin yang bisa akses laporan
if (!Auth::isAdmin()) {
    header("Location: dashboard.php");
    exit();
}

require_once 'includes/functions.php';
$system = new MahasiswaSystem();

// Get report data
$params = $_GET;
$report = $system->generateReport($params);
// Ambil data mahasiswa (tanpa mengirimkan array langsung): gunakan parameter GET bila ada
$search   = $params['search'] ?? '';
$sort     = $params['sort'] ?? 'nim';
$order    = $params['order'] ?? 'ASC';
$jurusan  = $params['jurusan'] ?? '';
$status   = $params['status'] ?? '';
$semester = $params['semester'] ?? '';
$limit    = isset($params['limit']) ? (int)$params['limit'] : 0;
$offset   = isset($params['offset']) ? (int)$params['offset'] : 0;

$data = $system->getMahasiswa($search, $sort, $order, $jurusan, $status, $semester, $limit, $offset);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Sistem Data Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .report-header {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            margin: 10px 0;
        }
        .chart-container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .chart {
            height: 300px;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-top: 20px;
        }
        .chart-bar {
            width: 50px;
            background: linear-gradient(to top, #4CAF50, #45a049);
            border-radius: 5px 5px 0 0;
            position: relative;
        }
        /* Container for each bar + its label */
        .chart-bar-container{
            display:flex;
            flex-direction:column;
            align-items:center;
            gap:8px;
            min-width:60px;
        }

        /* Bar label placed below the bar (static, not absolute) */
        .chart-bar-label {
            font-size:12px;
            color:#374151;
            text-align:center;
            line-height:1.2;
            word-break:break-word;
            max-width:80px;
        }
        .report-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        .table-container {
            overflow-x: auto;
            margin-top: 30px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th, .data-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        .data-table th {
            background: #f8f9fa;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="report-header">
            <h1>Laporan Data Mahasiswa</h1>
            <p>Dibuat pada: <?php echo $report['generated_at']; ?></p>
            <p>Total Mahasiswa: <?php echo $report['total_mahasiswa']; ?></p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div>Total Mahasiswa</div>
                <div class="stat-value"><?php echo $report['total_mahasiswa']; ?></div>
            </div>
            
            <div class="stat-card">
                <div>Rata-rata IPK</div>
                <div class="stat-value"><?php echo number_format($report['statistics']['avg_ipk'], 2); ?></div>
            </div>
            
            <div class="stat-card">
                <div>Persentase Aktif</div>
                <div class="stat-value"><?php echo $report['statistics']['persentase_aktif'] ?? '0.00'; ?>%</div>
            </div>
            
            <div class="stat-card">
                <div>Jumlah Jurusan</div>
                <div class="stat-value"><?php echo count($report['statistics']['per_jurusan']); ?></div>
            </div>
        </div>
        
        <div class="chart-container">
            <h2>Distribusi Mahasiswa per Jurusan</h2>
            <div class="chart">
                <?php
                $per_jurusan = $report['statistics']['per_jurusan'] ?? [];
                $max_count = !empty($per_jurusan) ? max($per_jurusan) : 1;
                foreach($per_jurusan as $jurusan => $count) {
                    $height = $max_count > 0 ? round(($count / $max_count) * 200) : 0;
                    $percentage = $report['total_mahasiswa'] > 0 ? ($count / $report['total_mahasiswa']) * 100 : 0;
                    $short_jurusan = strlen($jurusan) > 12 ? substr($jurusan, 0, 12) . '…' : $jurusan;
                    ?>
                    <div class="chart-bar-container">
                        <div class="chart-bar" style="height: <?php echo $height; ?>px; width:40px;"></div>
                        <div class="chart-bar-label">
                            <strong><?php echo htmlspecialchars($short_jurusan); ?></strong><br>
                            <small><?php echo (int)$count; ?> — <?php echo round($percentage, 1); ?>%</small>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
        
        <div class="chart-container">
            <h2>Distribusi Status Mahasiswa</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <?php
                $status_colors = [
                    'aktif' => '#4CAF50',
                    'cuti' => '#FF9800',
                    'non-aktif' => '#F44336'
                ];
                
                foreach($report['statistics'] as $key => $value) {
                    if (in_array($key, ['aktif', 'cuti', 'non-aktif'])) {
                        $percentage = ($value / $report['total_mahasiswa']) * 100;
                        ?>
                        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
                            <h3 style="color: <?php echo $status_colors[$key]; ?>;">
                                <?php echo ucfirst($key); ?>
                            </h3>
                            <div style="font-size: 2rem; font-weight: bold; margin: 10px 0;">
                                <?php echo $value; ?>
                            </div>
                            <div style="background: #f8f9fa; height: 20px; border-radius: 10px; overflow: hidden;">
                                <div style="background: <?php echo $status_colors[$key]; ?>; 
                                            height: 100%; 
                                            width: <?php echo $percentage; ?>%;"></div>
                            </div>
                            <div style="margin-top: 10px; color: #666;">
                                <?php echo round($percentage, 2); ?>%
                            </div>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
        </div>
        
        <div class="table-container">
            <h2>Detail per Jurusan</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Jurusan</th>
                        <th>Jumlah Mahasiswa</th>
                        <th>Persentase</th>
                        <th>Akreditasi</th>
                        <th>Jenjang</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach($report['statistics']['per_jurusan'] as $jurusan => $count) {
                        $percentage = ($count / $report['total_mahasiswa']) * 100;
                        $jurusan_info = $report['jurusan_info'][$jurusan] ?? [];
                        ?>
                        <tr>
                            <td><?php echo $jurusan; ?></td>
                            <td><?php echo $count; ?></td>
                            <td><?php echo round($percentage, 2); ?>%</td>
                            <td><?php echo $jurusan_info['akreditasi'] ?? '-'; ?></td>
                            <td><?php echo $jurusan_info['jenjang'] ?? '-'; ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <div class="report-actions">
            <a href="export.php?<?php echo http_build_query($params); ?>" class="btn btn-success">
                📥 Export Laporan ke CSV
            </a>
            <a href="dashboard.php" class="btn">Kembali ke Dashboard</a>
            <button onclick="window.print()" class="btn btn-primary">🖨️ Cetak Laporan</button>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
    // Print styles
    window.addEventListener('beforeprint', function() {
        document.querySelectorAll('.report-actions, .nav-menu').forEach(el => {
            el.style.display = 'none';
        });
    });
    
    window.addEventListener('afterprint', function() {
        document.querySelectorAll('.report-actions, .nav-menu').forEach(el => {
            el.style.display = '';
        });
    });
    </script>
</body>
</html>