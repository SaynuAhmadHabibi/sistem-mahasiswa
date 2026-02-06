<?php
require_once 'includes/auth.php';
Auth::checkLogin();

// Hanya admin yang bisa tambah mahasiswa
if (!Auth::isAdmin()) {
    header("Location: mahasiswa.php");
    exit();
}

require_once 'includes/functions.php';
$system = new MahasiswaSystem();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $data = [
            'nim' => $system->validateInput($_POST['nim']),
            'nama' => $system->validateInput($_POST['nama']),
            'jenis_kelamin' => $system->validateInput($_POST['jenis_kelamin']),
            'tempat_lahir' => $system->validateInput($_POST['tempat_lahir']),
            'tanggal_lahir' => $system->validateInput($_POST['tanggal_lahir']),
            'jurusan' => $system->validateInput($_POST['jurusan']),
            'semester' => $system->validateInput($_POST['semester']),
            'alamat' => $system->validateInput($_POST['alamat']),
            'email' => $system->validateInput($_POST['email']),
            'no_hp' => $system->validateInput($_POST['no_hp']),
            'ipk' => $system->validateInput($_POST['ipk']),
            'status' => $system->validateInput($_POST['status'])
        ];
        
        if ($system->tambahMahasiswa($data)) {
            $success = "Data mahasiswa berhasil ditambahkan!";
            // Reset form
            $_POST = [];
        } else {
            throw new Exception("Gagal menambahkan data mahasiswa");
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
    <title>Tambah Mahasiswa - Sistem Data Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-submit {
            background: #4CAF50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
        }
        
        .btn-submit:hover {
            background: #45a049;
        }
        
        .btn-cancel {
            background: #757575;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <h1>Tambah Mahasiswa Baru</h1>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="form-container">
            <form method="POST" action="" onsubmit="return validateForm()">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nim">NIM *</label>
                        <input type="text" id="nim" name="nim" required 
                               value="<?php echo isset($_POST['nim']) ? htmlspecialchars($_POST['nim']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="nama">Nama Lengkap *</label>
                        <input type="text" id="nama" name="nama" required 
                               value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin *</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" <?php echo (isset($_POST['jenis_kelamin']) && $_POST['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="P" <?php echo (isset($_POST['jenis_kelamin']) && $_POST['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="tempat_lahir">Tempat Lahir</label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir" 
                               value="<?php echo isset($_POST['tempat_lahir']) ? htmlspecialchars($_POST['tempat_lahir']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" 
                               value="<?php echo isset($_POST['tanggal_lahir']) ? htmlspecialchars($_POST['tanggal_lahir']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="jurusan">Jurusan *</label>
                        <select id="jurusan" name="jurusan" required>
                            <option value="">Pilih Jurusan</option>
                            <?php foreach ($system->jurusan_data as $code => $jurusan): ?>
                                <option value="<?php echo $code; ?>" 
                                    <?php echo (isset($_POST['jurusan']) && $_POST['jurusan'] == $code) ? 'selected' : ''; ?>>
                                    <?php echo $jurusan['nama']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="semester">Semester *</label>
                        <select id="semester" name="semester" required>
                            <option value="">Pilih Semester</option>
                            <?php for ($i = 1; $i <= 8; $i++): ?>
                                <option value="<?php echo $i; ?>" 
                                    <?php echo (isset($_POST['semester']) && $_POST['semester'] == $i) ? 'selected' : ''; ?>>
                                    Semester <?php echo $i; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status *</label>
                        <select id="status" name="status" required>
                            <option value="">Pilih Status</option>
                            <option value="aktif" <?php echo (isset($_POST['status']) && $_POST['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                            <option value="non-aktif" <?php echo (isset($_POST['status']) && $_POST['status'] == 'non-aktif') ? 'selected' : ''; ?>>Non-Aktif</option>
                            <option value="cuti" <?php echo (isset($_POST['status']) && $_POST['status'] == 'cuti') ? 'selected' : ''; ?>>Cuti</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3"><?php echo isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : ''; ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="no_hp">No. HP</label>
                        <input type="text" id="no_hp" name="no_hp" 
                               value="<?php echo isset($_POST['no_hp']) ? htmlspecialchars($_POST['no_hp']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="ipk">IPK</label>
                    <input type="number" id="ipk" name="ipk" step="0.01" min="0" max="4" 
                           value="<?php echo isset($_POST['ipk']) ? htmlspecialchars($_POST['ipk']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn-submit">Simpan Data</button>
                    <a href="mahasiswa.php" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
    function validateForm() {
        const nim = document.getElementById('nim').value.trim();
        const nama = document.getElementById('nama').value.trim();
        const jenisKelamin = document.getElementById('jenis_kelamin').value;
        const jurusan = document.getElementById('jurusan').value;
        const semester = document.getElementById('semester').value;
        const status = document.getElementById('status').value;
        
        // Validasi NIM
        if (!/^\d{9,20}$/.test(nim)) {
            alert('NIM harus 9-20 digit angka');
            return false;
        }
        
        if (!nama) {
            alert('Nama harus diisi');
            return false;
        }
        
        if (!jenisKelamin) {
            alert('Jenis kelamin harus dipilih');
            return false;
        }
        
        if (!jurusan) {
            alert('Jurusan harus dipilih');
            return false;
        }
        
        if (!semester) {
            alert('Semester harus dipilih');
            return false;
        }
        
        if (!status) {
            alert('Status harus dipilih');
            return false;
        }
        
        // Validasi email jika diisi
        const email = document.getElementById('email').value;
        if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert('Format email tidak valid');
            return false;
        }
        
        // Validasi IPK jika diisi
        const ipk = document.getElementById('ipk').value;
        if (ipk && (ipk < 0 || ipk > 4)) {
            alert('IPK harus antara 0.00 - 4.00');
            return false;
        }
        
        return true;
    }
    </script>
</body>
</html>