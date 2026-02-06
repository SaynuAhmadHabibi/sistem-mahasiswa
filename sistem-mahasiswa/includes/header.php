<?php
// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Data IPK Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Tambahan style untuk header */
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: white;
            color: #667eea;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
        }
        
        .user-details {
            text-align: right;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 16px;
        }
        
        .user-role {
            font-size: 12px;
            opacity: 0.9;
        }
        
        .logout-link {
            color: white;
            font-size: 12px;
            text-decoration: none;
            display: block;
            margin-top: 2px;
        }
        
        .logout-link:hover {
            text-decoration: underline;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
        }
        
        .logo {
            display: flex;
            flex-direction: column;
        }
        
        .logo h1 {
            font-size: 24px;
            margin: 0;
        }
        
        .logo-subtitle {
            font-size: 14px;
            opacity: 0.9;
        }
        
        /* Navigation */
        .nav-container {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .nav-menu li a {
            display: block;
            padding: 15px 20px;
            color: #333;
            text-decoration: none;
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
        }
        
        .nav-menu li a:hover {
            background: #f8f9fa;
            border-bottom-color: #667eea;
        }
        
        .nav-menu li a.active {
            background: #f8f9fa;
            border-bottom-color: #4CAF50;
            color: #4CAF50;
        }
        
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .user-info {
                flex-direction: column;
                text-align: center;
            }
            
            .nav-menu {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <header style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <div class="header-container">
            <div class="logo">
                <h1><i class="fas fa-graduation-cap"></i> Sistem Data IPK Mahasiswa</h1>
                <span class="logo-subtitle">Universitas Pamulang</span>
            </div>
            
            <div class="user-info">
                <div class="user-avatar">
                    <?php 
                    if (isset($_SESSION['nama'])) {
                        echo strtoupper(substr($_SESSION['nama'], 0, 1)); 
                    } else {
                        echo 'G';
                    }
                    ?>
                </div>
                <div class="user-details">
                    <div class="user-name">
                        <?php echo isset($_SESSION['nama']) ? htmlspecialchars($_SESSION['nama']) : 'Guest'; ?>
                    </div>
                    <div class="user-role">
                        <?php echo isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : 'Guest'; ?>
                    </div>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
    
    <?php if (isset($_SESSION['user_id'])): ?>
    <nav class="nav-container">
        <ul class="nav-menu">
            <li><a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="mahasiswa.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'mahasiswa.php' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Data Mahasiswa</a></li>
            
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <li><a href="tambah-mahasiswa.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'tambah-mahasiswa.php' ? 'active' : ''; ?>"><i class="fas fa-user-plus"></i> Tambah Mahasiswa</a></li>
            <li><a href="export.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'export.php' ? 'active' : ''; ?>"><i class="fas fa-file-export"></i> Export Data</a></li>
            <?php endif; ?>
            
            <li><a href="profil.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'profil.php' ? 'active' : ''; ?>"><i class="fas fa-user"></i> Profil</a></li>
        </ul>
    </nav>
    <?php endif; ?>
    
    <main class="container">