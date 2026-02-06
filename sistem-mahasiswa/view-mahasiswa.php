<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

Auth::checkLogin();

$system = new MahasiswaSystem();

// Validasi dan ambil ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: mahasiswa.php");
    exit();
}

$id = (int)$_GET['id'];
$mahasiswa = $system->getMahasiswaById($id);

if (!$mahasiswa) {
    header("Location: mahasiswa.php");
    exit();
}

// Ambil data referensi
$jurusan_info = $system->jurusan_data[$mahasiswa['jurusan']] ?? [];
$status_info = $system->status_data[$mahasiswa['status']] ?? [];
$semester_info = $system->semester_data[$mahasiswa['semester']] ?? [];

// Hitung umur
$age = null;
if ($mahasiswa['tanggal_lahir']) {
    $birthDate = new DateTime($mahasiswa['tanggal_lahir']);
    $today = new DateTime();
    $age = $today->diff($birthDate)->y;
}

// Hitung IPK dari nilai
$total_sks = 0;
$total_bobot = 0;
if (!empty($mahasiswa['nilai'])) {
    foreach ($mahasiswa['nilai'] as $nilai) {
        $bobot = $system->convertNilaiToBobot($nilai['nilai_huruf']);
        $total_bobot += ($bobot * $nilai['sks']);
        $total_sks += $nilai['sks'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa - Sistem Data Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/view-mahasiswa.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <!-- Profile Header -->
        <div class="profile-header">
            <?php if ($mahasiswa['foto']): ?>
                <img src="<?php echo htmlspecialchars($mahasiswa['foto']); ?>" 
                     alt="Foto <?php echo htmlspecialchars($mahasiswa['nama']); ?>" 
                     class="profile-photo">
            <?php else: ?>
                <div class="profile-photo profile-photo-default">
                    👤
                </div>
            <?php endif; ?>
            
            <div class="profile-info">
                <h1><?php echo htmlspecialchars($mahasiswa['nama']); ?></h1>
                <p class="nim">NIM: <?php echo htmlspecialchars($mahasiswa['nim']); ?></p>
                <span class="badge badge-<?php echo htmlspecialchars($mahasiswa['status']); ?>">
                    <?php echo strtoupper($mahasiswa['status']); ?>
                </span>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="profile-stats">
            <div class="stat-card">
                <div class="stat-label">Semester</div>
                <div class="stat-value"><?php echo htmlspecialchars($mahasiswa['semester']); ?></div>
                <div class="stat-subtitle"><?php echo htmlspecialchars($semester_info['tahun'] ?? ''); ?></div>
            </div>
            
            <div class="stat-card">
                <div class="stat-label">IPK</div>
                <div class="stat-value">
                    <?php echo number_format($mahasiswa['ipk'] ?? 0, 2); ?>
                </div>
                <div class="stat-subtitle">
                    <?php echo $system->getIPKGrade($mahasiswa['ipk'] ?? 0); ?>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-label">Jurusan</div>
                <div class="stat-value" title="<?php echo htmlspecialchars($jurusan_info['nama'] ?? $mahasiswa['jurusan']); ?>">
                    <?php echo htmlspecialchars(substr($jurusan_info['nama'] ?? $mahasiswa['jurusan'], 0, 20)); ?>
                </div>
                <div class="stat-subtitle">
                    <?php echo htmlspecialchars($jurusan_info['akreditasi'] ?? '-'); ?>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-label">Usia</div>
                <div class="stat-value"><?php echo $age ?? '-'; ?></div>
                <div class="stat-subtitle">Tahun</div>
            </div>
        </div>
        
        <!-- Info Cards -->
        <div class="info-grid">
            <!-- Data Pribadi -->
            <div class="info-card">
                <h3>📋 Data Pribadi</h3>
                <div class="info-items">
                    <div class="info-item">
                        <span class="info-label">Nama Lengkap</span>
                        <span class="info-value"><?php echo htmlspecialchars($mahasiswa['nama']); ?></span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Jenis Kelamin</span>
                        <span class="info-value">
                            <?php echo ($mahasiswa['jenis_kelamin'] == 'L') ? 'Laki-laki' : 'Perempuan'; ?>
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Tempat Lahir</span>
                        <span class="info-value"><?php echo htmlspecialchars($mahasiswa['tempat_lahir'] ?? '-'); ?></span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Tanggal Lahir</span>
                        <span class="info-value">
                            <?php 
                            if ($mahasiswa['tanggal_lahir']) {
                                echo date('d/m/Y', strtotime($mahasiswa['tanggal_lahir']));
                            } else {
                                echo '-';
                            }
                            ?>
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Alamat</span>
                        <span class="info-value">
                            <?php echo nl2br(htmlspecialchars($mahasiswa['alamat'] ?? '-')); ?>
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Kontak & Akademik -->
            <div class="info-card">
                <h3>📚 Kontak & Akademik</h3>
                <div class="info-items">
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value">
                            <a href="mailto:<?php echo htmlspecialchars($mahasiswa['email'] ?? ''); ?>">
                                <?php echo htmlspecialchars($mahasiswa['email'] ?? '-'); ?>
                            </a>
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">No. HP</span>
                        <span class="info-value">
                            <a href="tel:<?php echo htmlspecialchars($mahasiswa['no_hp'] ?? ''); ?>">
                                <?php echo htmlspecialchars($mahasiswa['no_hp'] ?? '-'); ?>
                            </a>
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Jurusan</span>
                        <span class="info-value">
                            <?php 
                            echo htmlspecialchars($jurusan_info['nama'] ?? $mahasiswa['jurusan']);
                            if (!empty($jurusan_info['jenjang'])) {
                                echo ' (' . htmlspecialchars($jurusan_info['jenjang']) . ')';
                            }
                            ?>
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Status</span>
                        <span class="info-value">
                            <span class="badge badge-<?php echo htmlspecialchars($mahasiswa['status']); ?>">
                                <?php echo strtoupper($mahasiswa['status']); ?>
                            </span>
                            <?php if (!empty($status_info['deskripsi'])): ?>
                                <br><small class="text-muted"><?php echo htmlspecialchars($status_info['deskripsi']); ?></small>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Nilai Table -->
        <?php if (!empty($mahasiswa['nilai'])): ?>
        <div class="info-card">
            <h3>📊 Riwayat Nilai</h3>
            <div class="table-responsive">
                <table class="nilai-table">
                    <thead>
                        <tr>
                            <th>Mata Kuliah</th>
                            <th class="text-center">Semester</th>
                            <th class="text-center">Nilai</th>
                            <th class="text-center">Angka</th>
                            <th class="text-center">SKS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mahasiswa['nilai'] as $nilai): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($nilai['mata_kuliah']); ?></td>
                            <td class="text-center"><?php echo htmlspecialchars($nilai['semester']); ?></td>
                            <td class="text-center">
                                <span class="nilai-badge nilai-<?php echo strtolower($nilai['nilai_huruf']); ?>">
                                    <?php echo htmlspecialchars($nilai['nilai_huruf']); ?>
                                </span>
                            </td>
                            <td class="text-center"><?php echo number_format($nilai['nilai_angka'], 2); ?></td>
                            <td class="text-center"><?php echo htmlspecialchars($nilai['sks']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="nilai-summary">
                            <td colspan="3"><strong>Ringkasan</strong></td>
                            <td class="text-center"><strong><?php echo $total_sks; ?> SKS</strong></td>
                            <td class="text-center">
                                <strong>
                                    <?php 
                                    if ($total_sks > 0) {
                                        $ipk_calc = $total_bobot / $total_sks;
                                        echo number_format($ipk_calc, 2);
                                    } else {
                                        echo '0.00';
                                    }
                                    ?>
                                </strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="mahasiswa.php" class="btn btn-secondary">← Kembali</a>
            
            <?php if (Auth::isAdmin()): ?>
                <a href="edit-mahasiswa.php?id=<?php echo (int)$id; ?>" class="btn btn-primary">✏️ Edit Data</a>
                <a href="javascript:void(0);" onclick="confirmDelete(<?php echo (int)$id; ?>)" class="btn btn-danger">🗑️ Hapus Data</a>
            <?php endif; ?>
            
            <?php if (Auth::isAdmin() || Auth::isDosen()): ?>
                <a href="export.php?id=<?php echo (int)$id; ?>" class="btn btn-success">📥 Export Data</a>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        function confirmDelete(id) {
            if (confirm('Apakah Anda yakin ingin menghapus data mahasiswa ini?')) {
                window.location.href = 'hapus-mahasiswa.php?id=' + id;
            }
        }
    </script>
</body>
</html>

<?php
// Menggunakan kelas `MahasiswaSystem` dari `includes/functions.php`.
// Helper lokal dan deklarasi kelas duplikat dihapus untuk menghindari konflik.
?>