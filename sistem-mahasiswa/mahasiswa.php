<?php
/**
 * Halaman Data Mahasiswa
 * Menampilkan list mahasiswa dengan fitur search, filter, sort, dan pagination
 * 
 * @author Admin
 * @version 2.0
 */

// ============================================
// INITIALIZATION & SECURITY
// ============================================

require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Validasi login
Auth::checkLogin();

// Validasi akses - hanya admin dan dosen
if (!Auth::isAdmin() && !Auth::isDosen()) {
    header("Location: profil.php");
    exit();
}

// ============================================
// GET PARAMETERS & SETUP
// ============================================

$system = new MahasiswaSystem();
$user = Auth::getUserData();

// Sanitize dan validasi parameters
$params = [
    'search' => isset($_GET['search']) ? trim($_GET['search']) : '',
    'sort' => isset($_GET['sort']) ? $_GET['sort'] : 'nim',
    'order' => isset($_GET['order']) ? strtoupper($_GET['order']) : 'ASC',
    'jurusan' => isset($_GET['jurusan']) ? $_GET['jurusan'] : '',
    'status' => isset($_GET['status']) ? $_GET['status'] : '',
    'semester' => isset($_GET['semester']) ? $_GET['semester'] : '',
    'page' => isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1,
    'limit' => isset($_GET['limit']) ? (int)$_GET['limit'] : 10
];

// Validasi limit
$valid_limits = [10, 25, 50, 100];
if (!in_array($params['limit'], $valid_limits, true)) {
    $params['limit'] = 10;
}

// Hitung offset
$offset = ($params['page'] - 1) * $params['limit'];

// ============================================
// GET DATA FROM DATABASE
// ============================================

try {
    // Get mahasiswa data
    $mahasiswa = $system->getMahasiswa(
        search: $params['search'],
        sort: $params['sort'],
        order: $params['order'],
        jurusan: $params['jurusan'],
        status: $params['status'],
        semester: $params['semester'],
        limit: $params['limit'],
        offset: $offset
    );
    
    // Get total count
    $total_count = $system->countMahasiswa($params['status']);
    
    // Get statistics
    $stats = [
        'total' => $system->getTotalMahasiswa(),
        'aktif' => $system->countMahasiswa('aktif'),
        'cuti' => $system->countMahasiswa('cuti'),
        'non-aktif' => $system->countMahasiswa('non-aktif'),
        'lulus' => $system->countMahasiswa('lulus'),
        'avg_ipk' => $system->getAverageIPK()
    ];
    
} catch (Exception $e) {
    error_log("Data Mahasiswa Error: " . $e->getMessage());
    $mahasiswa = [];
    $total_count = 0;
    $stats = [];
}

// ============================================
// PAGINATION CALCULATION
// ============================================

$total_pages = ceil($total_count / $params['limit']);
$current_page = min($params['page'], max(1, $total_pages));

// Re-calculate offset jika page invalid
if ($current_page != $params['page']) {
    $offset = ($current_page - 1) * $params['limit'];
    $params['page'] = $current_page;
}

// ============================================
// GET FILTER OPTIONS
// ============================================

$jurusan_options = $system->jurusan_data;
$status_options = $system->status_data;
$semester_options = $system->semester_data;

// Generate order untuk sorting
$next_order = $params['order'] === 'ASC' ? 'DESC' : 'ASC';

// Helper function untuk build URL dengan parameters
function buildUrl($params, $overwrites = []) {
    $merged = array_merge($params, $overwrites);
    return '?' . http_build_query($merged);
}

// Helper function untuk format status badge
function getStatusBadge($status, $status_options) {
    $info = $status_options[$status] ?? [];
    $color = $info['warna'] ?? '#666';
    $icon = $info['icon'] ?? '●';
    return [
        'color' => $color,
        'icon' => $icon,
        'name' => ucfirst($status)
    ];
}

// Helper function untuk format IPK
function formatIPK($ipk) {
    if (!$ipk) return '-';
    
    $ipk_float = (float)$ipk;
    $color = '#333';
    
    if ($ipk_float >= 3.5) {
        $color = '#4CAF50'; // Green - Excellent
    } elseif ($ipk_float >= 3.0) {
        $color = '#2196F3'; // Blue - Good
    } elseif ($ipk_float >= 2.5) {
        $color = '#FF9800'; // Orange - Fair
    } else {
        $color = '#F44336'; // Red - Poor
    }
    
    return [
        'value' => number_format($ipk_float, 2),
        'color' => $color
    ];
}

// Helper function untuk format jenis kelamin
function formatJenisKelamin($jk) {
    switch ($jk) {
        case 'L':
            return ['nama' => 'Laki-laki', 'warna' => '#2196F3'];
        case 'P':
            return ['nama' => 'Perempuan', 'warna' => '#E91E63'];
        default:
            return ['nama' => '-', 'warna' => '#666'];
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Mahasiswa - Sistem Data Mahasiswa</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ============================================
           PAGE SPECIFIC STYLES
           ============================================ */
        
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
        }
        
        .page-header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .page-title {
            margin: 0;
            font-size: 2rem;
        }
        
        .page-subtitle {
            margin: 8px 0 0 0;
            opacity: 0.9;
        }
        
        .page-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        /* ============================================
           FILTER SECTION
           ============================================ */
        
        .filter-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        
        .filter-section h3 {
            margin: 0 0 20px 0;
            font-size: 1.2rem;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        
        .filter-group label {
            font-weight: 600;
            color: #444;
            font-size: 0.95rem;
        }
        
        .filter-group select,
        .filter-group input {
            padding: 10px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }
        
        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .filter-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: white;
            color: #333;
            border: 2px solid #e0e0e0;
        }
        
        .btn-secondary:hover {
            border-color: #667eea;
            color: #667eea;
        }
        
        .btn-success {
            background: #4CAF50;
            color: white;
        }
        
        .btn-success:hover {
            background: #45a049;
            transform: translateY(-2px);
        }
        
        /* ============================================
           TABLE SECTION
           ============================================ */
        
        .table-responsive {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .data-table th {
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 0.95rem;
            white-space: nowrap;
            letter-spacing: 0.5px;
        }
        
        .data-table th a {
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 8px;
            border-radius: 4px;
            transition: background 0.3s ease;
        }
        
        .data-table th a:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .sort-icon {
            font-size: 0.8rem;
            opacity: 0.7;
        }
        
        .data-table td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }
        
        .data-table tbody tr {
            transition: background 0.3s ease;
        }
        
        .data-table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .data-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .table-no {
            font-weight: 600;
            color: #667eea;
            width: 50px;
        }
        
        .table-nim {
            font-weight: 600;
            color: #333;
            font-family: 'Courier New', monospace;
        }
        
        .student-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .student-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            flex-shrink: 0;
            font-size: 1.2rem;
        }
        
        .student-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }
        
        .student-details h4 {
            margin: 0 0 4px 0;
            font-size: 0.95rem;
        }
        
        .student-details p {
            margin: 0;
            font-size: 0.85rem;
            color: #666;
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            white-space: nowrap;
        }
        
        .badge-aktif {
            background: #e8f5e9;
            color: #2e7d32;
        }
        
        .badge-cuti {
            background: #fff3e0;
            color: #ef6c00;
        }
        
        .badge-nonaktif {
            background: #ffebee;
            color: #c62828;
        }
        
        .badge-lulus {
            background: #e3f2fd;
            color: #1565c0;
        }
        
        .action-buttons {
            display: flex;
            gap: 6px;
        }
        
        .btn-sm {
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        
        .btn-view {
            background: #2196F3;
            color: white;
        }
        
        .btn-view:hover {
            background: #1976D2;
            transform: scale(1.05);
        }
        
        .btn-edit {
            background: #FF9800;
            color: white;
        }
        
        .btn-edit:hover {
            background: #F57C00;
            transform: scale(1.05);
        }
        
        .btn-delete {
            background: #F44336;
            color: white;
        }
        
        .btn-delete:hover {
            background: #D32F2F;
            transform: scale(1.05);
        }
        
        /* ============================================
           PAGINATION
           ============================================ */
        
        .pagination-section {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin: 30px 0;
            flex-wrap: wrap;
        }
        
        .page-link {
            padding: 8px 12px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            text-decoration: none;
            color: #333;
            font-size: 14px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .page-link:hover {
            border-color: #667eea;
            color: #667eea;
            background: #f8f9fa;
        }
        
        .page-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
        }
        
        .page-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .page-info {
            color: #666;
            font-size: 14px;
            padding: 0 10px;
        }
        
        /* ============================================
           EMPTY STATE
           ============================================ */
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        .empty-state-text {
            font-size: 1.1rem;
            margin-bottom: 20px;
        }
        
        .empty-state-subtext {
            font-size: 0.95rem;
            color: #999;
        }
        
        /* ============================================
           STATISTICS SECTION
           ============================================ */
        
        .stats-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #f0f2f5 100%);
            padding: 25px;
            border-radius: 12px;
            margin-top: 30px;
        }
        
        .stats-section h3 {
            margin: 0 0 20px 0;
            font-size: 1.2rem;
            color: #333;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
        }
        
        .stat-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #666;
            margin: 0 0 8px 0;
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: bold;
            color: #667eea;
            margin: 0;
        }
        
        .stat-percent {
            font-size: 0.85rem;
            color: #999;
            margin-top: 4px;
        }
        
        /* ============================================
           RESPONSIVE DESIGN
           ============================================ */
        
        @media (max-width: 1024px) {
            .filter-grid {
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            }
            
            .data-table th,
            .data-table td {
                padding: 12px 10px;
                font-size: 13px;
            }
        }
        
        @media (max-width: 768px) {
            .page-header-content {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .page-actions {
                width: 100%;
            }
            
            .filter-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-sm {
                width: 100%;
                justify-content: center;
            }
            
            .data-table th,
            .data-table td {
                padding: 10px 8px;
                font-size: 12px;
            }
            
            .student-avatar {
                width: 35px;
                height: 35px;
                font-size: 1rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 480px) {
            .page-title {
                font-size: 1.3rem;
            }
            
            .filter-section,
            .stats-section {
                padding: 15px;
            }
            
            .data-table {
                font-size: 12px;
            }
            
            .data-table th,
            .data-table td {
                padding: 8px 6px;
            }
            
            .student-info {
                gap: 8px;
            }
            
            .student-details h4 {
                font-size: 0.85rem;
            }
            
            .student-details p {
                font-size: 0.75rem;
            }
            
            .pagination-section {
                margin: 20px 0;
            }
            
            .page-info {
                font-size: 12px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="page-header-content">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-users"></i> Data Mahasiswa
                    </h1>
                    <p class="page-subtitle">
                        Total: <strong><?php echo number_format($stats['total']); ?></strong> mahasiswa
                    </p>
                </div>
                
                <?php if (Auth::isAdmin()): ?>
                    <div class="page-actions">
                        <a href="tambah-mahasiswa.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Mahasiswa
                        </a>
                        <a href="export.php?<?php echo http_build_query($params); ?>" class="btn btn-success">
                            <i class="fas fa-download"></i> Export CSV
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="container">
        <!-- Filter Section -->
        <div class="filter-section">
            <h3>
                <i class="fas fa-filter"></i> Filter Data
            </h3>
            
            <form method="GET" action="" id="filterForm">
                <div class="filter-grid">
                    <!-- Search Box -->
                    <div class="filter-group">
                        <label for="search">Cari (NIM/Nama/Email)</label>
                        <input type="text" 
                               id="search" 
                               name="search" 
                               placeholder="Masukkan NIM, nama, atau email..." 
                               value="<?php echo htmlspecialchars($params['search']); ?>"
                               autocomplete="off">
                    </div>
                    
                    <!-- Jurusan Filter -->
                    <div class="filter-group">
                        <label for="jurusan">Jurusan</label>
                        <select id="jurusan" name="jurusan">
                            <option value="">Semua Jurusan</option>
                            <?php foreach ($jurusan_options as $code => $jurusan): ?>
                                <option value="<?php echo htmlspecialchars($code); ?>" 
                                    <?php echo $params['jurusan'] === $code ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($jurusan['nama']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Status Filter -->
                    <div class="filter-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="">Semua Status</option>
                            <?php foreach ($status_options as $code => $status_item): ?>
                                <option value="<?php echo htmlspecialchars($code); ?>" 
                                    <?php echo $params['status'] === $code ? 'selected' : ''; ?>>
                                    <?php echo ucfirst(str_replace('-', ' ', $code)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Semester Filter -->
                    <div class="filter-group">
                        <label for="semester">Semester</label>
                        <select id="semester" name="semester">
                            <option value="">Semua Semester</option>
                            <?php for ($i = 1; $i <= 8; $i++): ?>
                                <option value="<?php echo $i; ?>" 
                                    <?php echo $params['semester'] == $i ? 'selected' : ''; ?>>
                                    Semester <?php echo $i; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <!-- Limit -->
                    <div class="filter-group">
                        <label for="limit">Data per Halaman</label>
                        <select id="limit" name="limit">
                            <?php foreach ($valid_limits as $limit_val): ?>
                                <option value="<?php echo $limit_val; ?>" 
                                    <?php echo $params['limit'] == $limit_val ? 'selected' : ''; ?>>
                                    <?php echo $limit_val; ?> Data
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <!-- Hidden Fields -->
                <input type="hidden" name="sort" value="<?php echo htmlspecialchars($params['sort']); ?>">
                <input type="hidden" name="order" value="<?php echo htmlspecialchars($params['order']); ?>">
                <input type="hidden" name="page" value="1">
                
                <!-- Filter Actions -->
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Terapkan Filter
                    </button>
                    <a href="mahasiswa.php" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset Filter
                    </a>
                </div>
            </form>
        </div>
        
        <!-- Data Table -->
        <div class="table-responsive">
            <?php if (empty($mahasiswa)): ?>
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <p class="empty-state-text">Tidak ada data mahasiswa yang ditemukan</p>
                    <p class="empty-state-subtext">
                        Coba ubah kriteria filter atau 
                        <?php if (Auth::isAdmin()): ?>
                            <a href="tambah-mahasiswa.php" style="color: #667eea; text-decoration: none;">tambah mahasiswa baru</a>
                        <?php endif; ?>
                    </p>
                </div>
            <?php else: ?>
                <!-- Table -->
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="table-no">No</th>
                            <th>
                                <a href="<?php echo buildUrl($params, ['sort' => 'nim', 'order' => $params['sort'] === 'nim' ? $next_order : 'ASC', 'page' => 1]); ?>">
                                    NIM
                                    <?php if ($params['sort'] === 'nim'): ?>
                                        <span class="sort-icon">
                                            <i class="fas fa-arrow-<?php echo $params['order'] === 'ASC' ? 'up' : 'down'; ?>"></i>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            </th>
                            <th>
                                <a href="<?php echo buildUrl($params, ['sort' => 'nama', 'order' => $params['sort'] === 'nama' ? $next_order : 'ASC', 'page' => 1]); ?>">
                                    Nama
                                    <?php if ($params['sort'] === 'nama'): ?>
                                        <span class="sort-icon">
                                            <i class="fas fa-arrow-<?php echo $params['order'] === 'ASC' ? 'up' : 'down'; ?>"></i>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            </th>
                            <th>Jenis Kelamin</th>
                            <th>Jurusan</th>
                            <th>Semester</th>
                            <th>
                                <a href="<?php echo buildUrl($params, ['sort' => 'ipk', 'order' => $params['sort'] === 'ipk' ? $next_order : 'DESC', 'page' => 1]); ?>">
                                    IPK
                                    <?php if ($params['sort'] === 'ipk'): ?>
                                        <span class="sort-icon">
                                            <i class="fas fa-arrow-<?php echo $params['order'] === 'ASC' ? 'up' : 'down'; ?>"></i>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            </th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $start_number = $offset + 1;
                        foreach ($mahasiswa as $index => $mhs): 
                            $jk_info = formatJenisKelamin($mhs['jenis_kelamin']);
                            $ipk_info = formatIPK($mhs['ipk']);
                            $status_badge = getStatusBadge($mhs['status'], $status_options);
                            $jurusan_nama = $jurusan_options[$mhs['jurusan']]['nama'] ?? $mhs['jurusan'];
                        ?>
                            <tr>
                                <!-- No -->
                                <td class="table-no"><?php echo $start_number + $index; ?></td>
                                
                                <!-- NIM -->
                                <td class="table-nim"><?php echo htmlspecialchars($mhs['nim']); ?></td>
                                
                                <!-- Nama -->
                                <td>
                                    <div class="student-info">
                                        <div class="student-avatar">
                                            <?php 
                                            // Ambil inisial dari nama
                                            $name_parts = explode(' ', trim($mhs['nama']));
                                            echo strtoupper(substr($name_parts[0], 0, 1));
                                            if (count($name_parts) > 1) {
                                                echo strtoupper(substr($name_parts[1], 0, 1));
                                            }
                                            ?>
                                        </div>
                                        <div class="student-details">
                                            <h4><?php echo htmlspecialchars($mhs['nama']); ?></h4>
                                            <p><?php echo htmlspecialchars($mhs['email'] ?? '-'); ?></p>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Jenis Kelamin -->
                                <td>
                                    <span style="color: <?php echo $jk_info['warna']; ?>;">
                                        <?php echo $jk_info['nama']; ?>
                                    </span>
                                </td>
                                
                                <!-- Jurusan -->
                                <td><?php echo htmlspecialchars($jurusan_nama); ?></td>
                                
                                <!-- Semester -->
                                <td>
                                    <?php 
                                    if (isset($semester_options[$mhs['semester']])) {
                                        echo 'Sem ' . $mhs['semester'] . ' (' . $semester_options[$mhs['semester']]['tahun'] . ')';
                                    } else {
                                        echo 'Sem ' . $mhs['semester'];
                                    }
                                    ?>
                                </td>
                                
                                <!-- IPK -->
                                <td>
                                    <div style="font-weight: 600; color: <?php echo $ipk_info['color']; ?>;">
                                        <?php echo $ipk_info['value']; ?>
                                    </div>
                                </td>
                                
                                <!-- Status -->
                                <td>
                                    <span class="badge badge-<?php echo str_replace('-', '', $mhs['status']); ?>" 
                                          style="background: <?php echo $status_badge['color']; ?>20; color: <?php echo $status_badge['color']; ?>;">
                                        <?php echo $status_badge['icon']; ?> <?php echo $status_badge['name']; ?>
                                    </span>
                                </td>
                                
                                <!-- Actions -->
                                <td>
                                    <div class="action-buttons">
                                        <a href="view-mahasiswa.php?id=<?php echo (int)$mhs['id']; ?>" 
                                           class="btn-sm btn-view" 
                                           title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <?php if (Auth::isAdmin()): ?>
                                            <a href="edit-mahasiswa.php?id=<?php echo (int)$mhs['id']; ?>" 
                                               class="btn-sm btn-edit" 
                                               title="Edit Data">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn-sm btn-delete" 
                                                    type="button"
                                                    onclick="confirmDelete(<?php echo (int)$mhs['id']; ?>, '<?php echo addslashes(htmlspecialchars($mhs['nama'])); ?>');"
                                                    title="Hapus Data">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="pagination-section">
                <?php if ($current_page > 1): ?>
                    <a href="<?php echo buildUrl($params, ['page' => 1]); ?>" 
                       class="page-link" 
                       title="Halaman Pertama">
                        <i class="fas fa-angle-double-left"></i>
                    </a>
                    <a href="<?php echo buildUrl($params, ['page' => $current_page - 1]); ?>" 
                       class="page-link"
                       title="Halaman Sebelumnya">
                        <i class="fas fa-angle-left"></i>
                    </a>
                <?php endif; ?>
                
                <span class="page-info">
                    Halaman <strong><?php echo $current_page; ?></strong> dari <strong><?php echo $total_pages; ?></strong>
                </span>
                
                <?php 
                // Calculate page range
                $page_range = 2;
                $start_page = max(1, $current_page - $page_range);
                $end_page = min($total_pages, $current_page + $page_range);
                
                // Show first page if not in range
                if ($start_page > 1): ?>
                    <a href="<?php echo buildUrl($params, ['page' => 1]); ?>" class="page-link">1</a>
                    <?php if ($start_page > 2): ?>
                        <span class="page-info">...</span>
                    <?php endif; ?>
                <?php endif; ?>
                
                <?php 
                // Show page numbers
                for ($i = $start_page; $i <= $end_page; $i++): 
                    $is_active = $i == $current_page;
                ?>
                    <a href="<?php echo buildUrl($params, ['page' => $i]); ?>" 
                       class="page-link <?php echo $is_active ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php 
                // Show last page if not in range
                if ($end_page < $total_pages): ?>
                    <?php if ($end_page < $total_pages - 1): ?>
                        <span class="page-info">...</span>
                    <?php endif; ?>
                    <a href="<?php echo buildUrl($params, ['page' => $total_pages]); ?>" class="page-link"><?php echo $total_pages; ?></a>
                <?php endif; ?>
                
                <?php if ($current_page < $total_pages): ?>
                    <a href="<?php echo buildUrl($params, ['page' => $current_page + 1]); ?>" 
                       class="page-link"
                       title="Halaman Berikutnya">
                        <i class="fas fa-angle-right"></i>
                    </a>
                    <a href="<?php echo buildUrl($params, ['page' => $total_pages]); ?>" 
                       class="page-link"
                       title="Halaman Terakhir">
                        <i class="fas fa-angle-double-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <!-- Statistics Section -->
        <div class="stats-section">
            <h3>
                <i class="fas fa-chart-bar"></i> Ringkasan Data
            </h3>
            
            <div class="stats-grid">
                <div class="stat-item">
                    <p class="stat-label">Total Mahasiswa</p>
                    <p class="stat-value"><?php echo number_format($stats['total']); ?></p>
                </div>
                
                <div class="stat-item">
                    <p class="stat-label">Mahasiswa Aktif</p>
                    <p class="stat-value"><?php echo number_format($stats['aktif']); ?></p>
                    <p class="stat-percent">
                        <?php 
                        $pct = $stats['total'] > 0 ? round(($stats['aktif'] / $stats['total']) * 100, 1) : 0;
                        echo $pct . '%';
                        ?>
                    </p>
                </div>
                
                <div class="stat-item">
                    <p class="stat-label">Cuti</p>
                    <p class="stat-value"><?php echo number_format($stats['cuti']); ?></p>
                    <p class="stat-percent">
                        <?php 
                        $pct = $stats['total'] > 0 ? round(($stats['cuti'] / $stats['total']) * 100, 1) : 0;
                        echo $pct . '%';
                        ?>
                    </p>
                </div>
                
                <div class="stat-item">
                    <p class="stat-label">Non-Aktif</p>
                    <p class="stat-value"><?php echo number_format($stats['non-aktif']); ?></p>
                    <p class="stat-percent">
                        <?php 
                        $pct = $stats['total'] > 0 ? round(($stats['non-aktif'] / $stats['total']) * 100, 1) : 0;
                        echo $pct . '%';
                        ?>
                    </p>
                </div>
                
                <div class="stat-item">
                    <p class="stat-label">Lulus</p>
                    <p class="stat-value"><?php echo number_format($stats['lulus']); ?></p>
                    <p class="stat-percent">
                        <?php 
                        $pct = $stats['total'] > 0 ? round(($stats['lulus'] / $stats['total']) * 100, 1) : 0;
                        echo $pct . '%';
                        ?>
                    </p>
                </div>
                
                <div class="stat-item">
                    <p class="stat-label">Rata-rata IPK</p>
                    <p class="stat-value"><?php echo number_format($stats['avg_ipk'], 2); ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <!-- JavaScript -->
    <script>
    /**
     * Confirm delete action
     */
    function confirmDelete(id, name) {
        if (confirm(`Apakah Anda yakin ingin menghapus data mahasiswa "${name}"?`)) {
            window.location.href = `hapus-mahasiswa.php?id=${id}`;
        }
    }
    
    /**
     * Auto-submit search with debounce
     */
    let searchTimeout;
    const searchInput = document.getElementById('search');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            
            // Update search param on URL
            const url = new URL(window.location.href);
            const searchValue = this.value.trim();
            
            if (searchValue) {
                url.searchParams.set('search', searchValue);
            } else {
                url.searchParams.delete('search');
            }
            url.searchParams.set('page', '1');
            
            // Delay search to allow user to type
            searchTimeout = setTimeout(() => {
                window.location.href = url.toString();
            }, 500);
        });
        
        // Submit immediately on Enter
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                clearTimeout(searchTimeout);
                document.getElementById('filterForm').submit();
            }
        });
    }
    
    /**
     * Form auto-submit on filter change
     */
    document.getElementById('filterForm').addEventListener('change', function(e) {
        if (['jurusan', 'status', 'semester', 'limit'].includes(e.target.id)) {
            this.submit();
        }
    });
    </script>
</body>
</html>