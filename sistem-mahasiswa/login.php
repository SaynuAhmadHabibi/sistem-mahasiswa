<?php
require_once 'includes/functions.php';

$system = new MahasiswaSystem();
$error = '';
$success = '';

// Redirect jika sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $system->validateInput($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']) ? true : false;
    
    if (empty($username) && empty($password)) {
        $error = "Username dan password harus diisi.";
    } elseif (empty($username)) {
        $error = "Username harus diisi.";
    } elseif (empty($password)) {
        $error = "Password harus diisi.";
    } else {
        if ($system->login($username, $password, $remember)) {
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "❌ Username atau password salah. Silakan coba lagi.";
            // Log failed attempt
            error_log("Failed login attempt: $username at " . date('Y-m-d H:i:s'));
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Data Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        
        .login-container h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-login {
            width: 100%;
            padding: 14px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            background: #5a67d8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .error-message {
            background: #ffebee;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            border-left: 4px solid #F44336;
        }
        
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .remember-me input[type="checkbox"] {
            cursor: pointer;
        }
        
        .demo-info {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 13px;
            border-left: 4px solid #2196F3;
        }
        
        .demo-info h4 {
            margin: 0 0 10px 0;
            color: #1976d2;
        }
        
        .demo-info ul {
            margin: 0;
            padding-left: 20px;
            color: #555;
            list-style: none;
        }
        
        .demo-info li {
            margin: 5px 0;
            padding-left: 20px;
            position: relative;
        }
        
        .demo-info li:before {
            content: "→";
            position: absolute;
            left: 0;
            color: #2196F3;
            font-weight: bold;
        }
        
        .setup-required {
            background: #fff3e0;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            border-left: 4px solid #FF9800;
            color: #e65100;
        }
        
        .setup-required strong {
            display: block;
            margin-bottom: 8px;
        }
        
        .setup-btn {
            display: inline-block;
            background: #FF9800;
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .setup-btn:hover {
            background: #F57C00;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>🎓 Sistem Data Mahasiswa</h2>
        
        <?php if ($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username atau Email</label>
                <input type="text" id="username" name="username" required 
                       placeholder="Masukkan username atau email"
                       autocomplete="username">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required 
                       placeholder="Masukkan password"
                       autocomplete="current-password">
            </div>
            
            <div class="remember-forgot">
                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember" value="1">
                    <label for="remember" style="margin: 0; cursor: pointer;">Ingat saya</label>
                </div>
            </div>
            
            <button type="submit" class="btn-login">Login</button>
        </form>
        
        <!-- Demo Credentials -->
        <div class="demo-info">
            <h4>📝 Demo Credentials:</h4>
            <ul>
                <li><strong>Admin:</strong> admin / Admin@123</li>
                <li><strong>Dosen:</strong> dosen1 / Dosen@2024</li>
                <li><strong>Mahasiswa:</strong> mahasiswa1 / Mhs2024Budi</li>
            </ul>
            <p style="margin: 10px 0 0 0; color: #999;">
                ℹ️ Jalankan setup.php terlebih dahulu jika database belum diinisialisasi.
            </p>
        </div>
        
        <!-- Setup Check -->
        <?php
        // Check if setup is needed
        try {
            require_once 'config/database.php';
            $db = new Database();
            $conn = $db->getConnection();
            $result = $conn->query("SELECT COUNT(*) FROM users");
            $user_count = $result->fetchColumn();
            
            if ($user_count == 0) {
                echo '<div class="setup-required">
                    <strong>⚠️ Database belum diinisialisasi!</strong>
                    Database ditemukan tetapi belum berisi data user. Silakan jalankan setup untuk melanjutkan.
                    <a href="setup.php" class="setup-btn">Jalankan Setup</a>
                </div>';
            }
        } catch (Exception $e) {
            // Database might not exist, suggest setup
            echo '<div class="setup-required">
                <strong>⚠️ Sistem belum dikonfigurasi!</strong>
                Silakan jalankan setup terlebih dahulu untuk menginisialisasi database.
                <a href="setup.php" class="setup-btn">Jalankan Setup Sekarang</a>
            </div>';
        }
        ?>
    </div>
    
    <script>
    function validateLogin() {
        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value;
        
        if (!username) {
            alert('Username harus diisi');
            return false;
        }
        
        if (!password) {
            alert('Password harus diisi');
            return false;
        }
        
        return true;
    }
    
    document.querySelector('form').addEventListener('submit', function(e) {
        if (!validateLogin()) {
            e.preventDefault();
        }
    });
    
    // Focus on first input
    document.getElementById('username').focus();
    </script>
</body>
</html>