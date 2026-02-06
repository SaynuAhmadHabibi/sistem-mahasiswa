<?php
require_once 'includes/auth.php';
Auth::checkLogin();

// Hanya admin yang bisa export data
if (!Auth::isAdmin()) {
    header("Location: mahasiswa.php");
    exit();
}

require_once 'includes/functions.php';
$system = new MahasiswaSystem();

// Handle export request
if (isset($_GET['export'])) {
    $csv_content = $system->exportToCSV();
    
    // Set headers for download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=mahasiswa_' . date('Y-m-d') . '.csv');
    
    // Output CSV content
    echo $csv_content;
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Data - Sistem Data Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .export-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .export-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 30px;
            text-align: center;
        }
        
        .export-icon {
            font-size: 60px;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        
        .export-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .export-option {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border: 2px solid transparent;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: #333;
        }
        
        .export-option:hover {
            border-color: #4CAF50;
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .option-icon {
            font-size: 40px;
            margin-bottom: 10px;
            color: #667eea;
        }
        
        .option-title {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .option-desc {
            font-size: 0.9rem;
            color: #666;
        }
        
        .export-info {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            text-align: left;
        }
        
        .export-info h4 {
            margin-top: 0;
            color: #1976d2;
        }
        
        .btn-export {
            background: #4CAF50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
        }
        
        .btn-export:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="export-container">
        <div class="export-card">
            <div class="export-icon">📊</div>
            <h2>Export Data Mahasiswa</h2>
            <p>Export data mahasiswa ke dalam format file yang diinginkan.</p>
            
            <div class="export-options">
                <a href="?export=csv" class="export-option" onclick="return confirm('Export data ke CSV?')">
                    <div class="option-icon">📄</div>
                    <div class="option-title">CSV File</div>
                    <div class="option-desc">Format spreadsheet yang bisa dibuka di Excel</div>
                </a>
                
                <a href="javascript:void(0)" class="export-option" onclick="alert('Fitur export PDF akan segera hadir!')">
                    <div class="option-icon">📑</div>
                    <div class="option-title">PDF Report</div>
                    <div class="option-desc">Laporan dalam format PDF</div>
                </a>
                
                <a href="javascript:void(0)" class="export-option" onclick="alert('Fitur export Excel akan segera hadir!')">
                    <div class="option-icon">📊</div>
                    <div class="option-title">Excel File</div>
                    <div class="option-desc">File Excel lengkap dengan format</div>
                </a>
            </div>
            
            <div class="export-info">
                <h4>Informasi Export:</h4>
                <ul>
                    <li>Data yang diexport adalah semua data mahasiswa yang terdaftar</li>
                    <li>Format CSV cocok untuk dibuka di Microsoft Excel, Google Sheets, atau aplikasi spreadsheet lainnya</li>
                    <li>Pastikan data sudah benar sebelum melakukan export</li>
                    <li>Export dapat memakan waktu beberapa saat tergantung jumlah data</li>
                </ul>
            </div>
            
            <div style="margin-top: 30px;">
                <a href="?export=csv" class="btn-export" onclick="return confirm('Export data mahasiswa ke CSV?')">
                    <i class="fas fa-download"></i> Export ke CSV
                </a>
                <a href="mahasiswa.php" class="btn-export" style="background: #757575;">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>