<?php
/**
 * MahasiswaSystem Class
 * 
 * Mengelola semua operasi sistem data mahasiswa
 * termasuk CRUD, search, filter, export, dan statistik
 * 
 * @author Admin
 * @version 1.0
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

class MahasiswaSystem {
    /**
     * Database connection
     * @var PDO
     */
    private $conn;
    
    /**
     * Data referensi jurusan
     * @var array
     */
    public $jurusan_data = [
        'TI' => [
            'nama' => 'Teknik Informatika',
            'akreditasi' => 'A',
            'jenjang' => 'S1'
        ],
        'SI' => [
            'nama' => 'Sistem Informasi',
            'akreditasi' => 'A',
            'jenjang' => 'S1'
        ],
        'TK' => [
            'nama' => 'Teknik Komputer',
            'akreditasi' => 'B',
            'jenjang' => 'S1'
        ],
        'MI' => [
            'nama' => 'Manajemen Informatika',
            'akreditasi' => 'B',
            'jenjang' => 'D3'
        ]
    ];
    
    /**
     * Data referensi status mahasiswa
     * @var array
     */
    public $status_data = [
        'aktif' => [
            'warna' => '#4CAF50',
            'icon' => '✓',
            'deskripsi' => 'Mahasiswa aktif kuliah'
        ],
        'non-aktif' => [
            'warna' => '#F44336',
            'icon' => '✗',
            'deskripsi' => 'Mahasiswa tidak aktif'
        ],
        'cuti' => [
            'warna' => '#FF9800',
            'icon' => '⏸',
            'deskripsi' => 'Mahasiswa sedang cuti'
        ],
        'lulus' => [
            'warna' => '#2196F3',
            'icon' => '✔',
            'deskripsi' => 'Mahasiswa sudah lulus'
        ]
    ];
    
    /**
     * Data referensi semester
     * @var array
     */
    public $semester_data = [
        1 => ['tahun' => 'Tahun 1', 'nama' => 'Semester 1'],
        2 => ['tahun' => 'Tahun 1', 'nama' => 'Semester 2'],
        3 => ['tahun' => 'Tahun 2', 'nama' => 'Semester 3'],
        4 => ['tahun' => 'Tahun 2', 'nama' => 'Semester 4'],
        5 => ['tahun' => 'Tahun 3', 'nama' => 'Semester 5'],
        6 => ['tahun' => 'Tahun 3', 'nama' => 'Semester 6'],
        7 => ['tahun' => 'Tahun 4', 'nama' => 'Semester 7'],
        8 => ['tahun' => 'Tahun 4', 'nama' => 'Semester 8']
    ];
    
    /**
     * Constructor - Initialize database connection
     * 
     * @throws Exception
     */
    public function __construct() {
        try {
            $database = new Database();
            $this->conn = $database->getConnection();
            
            if (!$this->conn) {
                throw new Exception("Gagal koneksi ke database");
            }
        } catch (Exception $e) {
            error_log("MahasiswaSystem Constructor Error: " . $e->getMessage());
            die("Error: Sistem tidak dapat terhubung ke database");
        }
    }
    
    // ============================================
    // VALIDATION FUNCTIONS
    // ============================================
    
    /**
     * Validasi dan sanitasi input string
     * 
     * @param string|mixed $data Input data
     * @return string Cleaned data
     */
    public function validateInput($data) {
        if (is_null($data) || $data === '') {
            return '';
        }
        
        return htmlspecialchars(
            stripslashes(trim((string)$data)),
            ENT_QUOTES,
            'UTF-8'
        );
    }
    
    /**
     * Validasi format email
     * 
     * @param string $email Email untuk divalidasi
     * @return bool True jika valid
     */
    public function validateEmail($email) {
        $email = trim((string)$email);
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Validasi format NIM (9 digit: YYXXNNN)
     * 
     * @param string $nim NIM untuk divalidasi
     * @return bool True jika valid
     */
    public function validateNIM($nim) {
        return preg_match('/^\d{9}$/', trim((string)$nim)) === 1;
    }
    
    /**
     * Validasi jenis kelamin
     * 
     * @param string $jk Jenis kelamin (L/P)
     * @return bool True jika valid
     */
    private function validateJenisKelamin($jk) {
        return in_array($jk, ['L', 'P'], true);
    }
    
    /**
     * Validasi jurusan
     * 
     * @param string $jurusan Kode jurusan
     * @return bool True jika valid
     */
    private function validateJurusan($jurusan) {
        return isset($this->jurusan_data[$jurusan]);
    }
    
    /**
     * Validasi status
     * 
     * @param string $status Status mahasiswa
     * @return bool True jika valid
     */
    private function validateStatus($status) {
        return isset($this->status_data[$status]);
    }
    
    /**
     * Validasi semester
     * 
     * @param int $semester Semester (1-8)
     * @return bool True jika valid
     */
    private function validateSemester($semester) {
        $sem = (int)$semester;
        return $sem >= 1 && $sem <= 8;
    }
    
    // ============================================
    // AUTHENTICATION FUNCTIONS
    // ============================================
    
    /**
     * Login user dengan username/email dan password
     * 
     * @param string $username Username atau email
     * @param string $password Password
     * @param bool $remember Remember me option
     * @return bool True jika login berhasil
     */
    public function login($username, $password, $remember = false) {
        try {
            // Validasi input
            $username = trim((string)$username);
            $password = trim((string)$password);
            
            if (empty($username) || empty($password)) {
                throw new Exception("Username dan password harus diisi");
            }
            
            // Query untuk mencari user
            $query = "SELECT id, username, email, nama_lengkap, password, role, status 
                     FROM users 
                     WHERE (username = :username OR email = :username) 
                     LIMIT 1";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->execute();
            
            if ($stmt->rowCount() === 0) {
                error_log("Login failed: User not found - $username");
                throw new Exception("Username atau email tidak ditemukan");
            }
            
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Cek status user
            if ($user['status'] !== 'aktif') {
                error_log("Login failed: User not active - {$user['username']}");
                throw new Exception("Akun Anda tidak aktif. Hubungi administrator.");
            }
            
            // Verifikasi password dengan password_verify()
            if (!password_verify($password, $user['password'])) {
                error_log("Login failed: Invalid password - {$user['username']}");
                throw new Exception("Password salah");
            }
            
            // Set session
            $this->setUserSession($user);
            
            // Update last login
            $this->updateLastLogin($user['id']);
            
            // Set remember me cookie
            if ($remember) {
                $this->setRememberMeCookie($user['id']);
            }
            
            error_log("Login successful - {$user['username']} ({$user['role']})");
            return true;
        } catch (Exception $e) {
            error_log("Login Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Set user session data
     * 
     * @param array $user User data
     * @return void
     */
    private function setUserSession($user) {
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama_lengkap'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['login_time'] = time();
    }
    
    /**
     * Update last login timestamp
     * 
     * @param int $userId User ID
     * @return void
     */
    private function updateLastLogin($userId) {
        try {
            $query = "UPDATE users SET last_login = NOW() WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([(int)$userId]);
        } catch (Exception $e) {
            error_log("updateLastLogin Error: " . $e->getMessage());
        }
    }
    
    /**
     * Set remember me cookie
     * 
     * @param int $userId User ID
     * @return void
     */
    private function setRememberMeCookie($userId) {
        try {
            $cookie_token = bin2hex(random_bytes(32));
            $cookie_expiry = time() + (86400 * 30); // 30 hari
            
            setcookie('remember_token', $cookie_token, $cookie_expiry, '/', '', true, true);
            setcookie('remember_user', $userId, $cookie_expiry, '/', '', true, true);
        } catch (Exception $e) {
            error_log("setRememberMeCookie Error: " . $e->getMessage());
        }
    }
    
    // ============================================
    // READ FUNCTIONS (GET)
    // ============================================
    
    /**
     * Ambil data mahasiswa dengan filter, search, dan sorting
     * 
     * @param string $search Pencarian (nama/nim/email)
     * @param string $sort Kolom untuk sorting
     * @param string $order ASC atau DESC
     * @param string $jurusan Filter jurusan
     * @param string $status Filter status
     * @param string $semester Filter semester
     * @param int $limit Limit hasil
     * @param int $offset Offset hasil
     * @return array Array mahasiswa
     */
    public function getMahasiswa(
        $search = '',
        $sort = 'nim',
        $order = 'ASC',
        $jurusan = '',
        $status = '',
        $semester = '',
        $limit = 0,
        $offset = 0
    ) {
        try {
            // Validasi sort column
            $validSortColumns = ['id', 'nim', 'nama', 'jurusan', 'semester', 'ipk', 'status', 'created_at'];
            $sort = in_array($sort, $validSortColumns, true) ? $sort : 'nim';
            
            // Validasi order
            $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';
            
            // Build query
            $query = "SELECT id, nim, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, 
                            jurusan, semester, alamat, email, no_hp, ipk, status, 
                            foto, created_at, updated_at
                     FROM mahasiswa 
                     WHERE 1=1";
            
            $params = [];
            
            // Filter search
            if (!empty($search)) {
                $search = $this->validateInput($search);
                $query .= " AND (nama LIKE ? OR nim LIKE ? OR email LIKE ?)";
                $search_term = "%{$search}%";
                array_push($params, $search_term, $search_term, $search_term);
            }
            
            // Filter jurusan
            if (!empty($jurusan) && $this->validateJurusan($jurusan)) {
                $query .= " AND jurusan = ?";
                $params[] = $jurusan;
            }
            
            // Filter status
            if (!empty($status) && $this->validateStatus($status)) {
                $query .= " AND status = ?";
                $params[] = $status;
            }
            
            // Filter semester
            if (!empty($semester) && $this->validateSemester($semester)) {
                $query .= " AND semester = ?";
                $params[] = (int)$semester;
            }
            
            // Sorting dan pagination
            $query .= " ORDER BY {$sort} {$order}";
            
            if ($limit > 0) {
                $limit = (int)$limit;
                $offset = (int)$offset;
                $query .= " LIMIT {$limit} OFFSET {$offset}";
            }
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?? [];
        } catch (Exception $e) {
            error_log("getMahasiswa Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Ambil data mahasiswa berdasarkan ID
     * 
     * @param int $id ID mahasiswa
     * @return array|null Data mahasiswa atau null
     */
    public function getMahasiswaById($id) {
        try {
            if (!is_numeric($id)) {
                return null;
            }
            
            $query = "SELECT * FROM mahasiswa WHERE id = ? LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([(int)$id]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Exception $e) {
            error_log("getMahasiswaById Error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Hitung total mahasiswa dengan filter status
     * 
     * @param string $status Filter status (opsional)
     * @return int Total mahasiswa
     */
    public function countMahasiswa($status = '') {
        try {
            $query = "SELECT COUNT(*) as total FROM mahasiswa";
            $params = [];
            
            if (!empty($status) && $this->validateStatus($status)) {
                $query .= " WHERE status = ?";
                $params[] = $status;
            }
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)($result['total'] ?? 0);
        } catch (Exception $e) {
            error_log("countMahasiswa Error: " . $e->getMessage());
            return 0;
        }
    }
    
    // ============================================
    // CREATE FUNCTION
    // ============================================
    
    /**
     * Tambahkan mahasiswa baru
     * 
     * @param array $data Data mahasiswa
     * @return int ID mahasiswa yang ditambahkan
     * @throws Exception
     */
    public function tambahMahasiswa($data) {
        try {
            // Validasi required fields
            $this->validateRequiredFields($data, ['nim', 'nama', 'jenis_kelamin', 'jurusan', 'semester', 'status']);
            
            // Validasi format
            $this->validateMahasiswaData($data);
            
            // Cek NIM unik
            $this->checkNIMUnique($data['nim']);
            
            // Prepare insert query
            $query = "INSERT INTO mahasiswa 
                     (nim, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, 
                      jurusan, semester, alamat, email, no_hp, ipk, status, foto, created_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            
            $stmt = $this->conn->prepare($query);
            
            $success = $stmt->execute([
                $this->validateInput($data['nim']),
                $this->validateInput($data['nama']),
                $data['jenis_kelamin'],
                $this->validateInput($data['tempat_lahir'] ?? ''),
                $data['tanggal_lahir'] ?? null,
                $data['jurusan'],
                (int)$data['semester'],
                $this->validateInput($data['alamat'] ?? ''),
                $this->validateInput($data['email'] ?? ''),
                $this->validateInput($data['no_hp'] ?? ''),
                isset($data['ipk']) && is_numeric($data['ipk']) ? (float)$data['ipk'] : null,
                $data['status'],
                $data['foto'] ?? null
            ]);
            
            if (!$success) {
                throw new Exception("Gagal menambahkan data mahasiswa");
            }
            
            return (int)$this->conn->lastInsertId();
        } catch (Exception $e) {
            error_log("tambahMahasiswa Error: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Validasi field yang wajib diisi
     * 
     * @param array $data Data input
     * @param array $required Field yang wajib
     * @return void
     * @throws Exception
     */
    private function validateRequiredFields($data, $required) {
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new Exception("{$field} tidak boleh kosong");
            }
        }
    }
    
    /**
     * Validasi data mahasiswa
     * 
     * @param array $data Data mahasiswa
     * @return void
     * @throws Exception
     */
    private function validateMahasiswaData($data) {
        // Validasi NIM
        if (!$this->validateNIM($data['nim'])) {
            throw new Exception("Format NIM tidak valid (harus 9 digit)");
        }
        
        // Validasi email jika ada
        if (!empty($data['email']) && !$this->validateEmail($data['email'])) {
            throw new Exception("Format email tidak valid");
        }
        
        // Validasi jenis kelamin
        if (!$this->validateJenisKelamin($data['jenis_kelamin'])) {
            throw new Exception("Jenis kelamin harus L atau P");
        }
        
        // Validasi jurusan
        if (!$this->validateJurusan($data['jurusan'])) {
            throw new Exception("Jurusan tidak valid");
        }
        
        // Validasi semester
        if (!$this->validateSemester($data['semester'])) {
            throw new Exception("Semester harus 1-8");
        }
        
        // Validasi status
        if (!$this->validateStatus($data['status'])) {
            throw new Exception("Status tidak valid");
        }
    }
    
    /**
     * Cek NIM unik
     * 
     * @param string $nim NIM
     * @return void
     * @throws Exception
     */
    private function checkNIMUnique($nim) {
        $query = "SELECT id FROM mahasiswa WHERE nim = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$nim]);
        
        if ($stmt->rowCount() > 0) {
            throw new Exception("NIM sudah terdaftar");
        }
    }
    
    // ============================================
    // UPDATE FUNCTION
    // ============================================
    
    /**
     * Update data mahasiswa
     * 
     * @param int $id ID mahasiswa
     * @param array $data Data yang diupdate
     * @return bool True jika berhasil
     * @throws Exception
     */
    public function updateMahasiswa($id, $data) {
        try {
            if (!is_numeric($id)) {
                throw new Exception("ID harus berupa angka");
            }
            
            // Cek mahasiswa exists
            if (!$this->getMahasiswaById($id)) {
                throw new Exception("Mahasiswa tidak ditemukan");
            }
            
            // Validasi data jika ada
            if (!empty($data['email']) && !$this->validateEmail($data['email'])) {
                throw new Exception("Format email tidak valid");
            }
            
            if (!empty($data['jenis_kelamin']) && !$this->validateJenisKelamin($data['jenis_kelamin'])) {
                throw new Exception("Jenis kelamin harus L atau P");
            }
            
            if (!empty($data['jurusan']) && !$this->validateJurusan($data['jurusan'])) {
                throw new Exception("Jurusan tidak valid");
            }
            
            if (!empty($data['semester']) && !$this->validateSemester($data['semester'])) {
                throw new Exception("Semester harus 1-8");
            }
            
            if (!empty($data['status']) && !$this->validateStatus($data['status'])) {
                throw new Exception("Status tidak valid");
            }
            
            // Build update query
            $fields = [];
            $values = [];
            $allowed_fields = ['nim', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
                             'jurusan', 'semester', 'alamat', 'email', 'no_hp', 'ipk', 'status', 'foto'];
            
            foreach ($allowed_fields as $field) {
                if (isset($data[$field])) {
                    $fields[] = "{$field} = ?";
                    
                    if ($field === 'jenis_kelamin') {
                        $values[] = $data[$field];
                    } elseif (in_array($field, ['semester', 'ipk'], true)) {
                        $values[] = is_numeric($data[$field]) ? $data[$field] : null;
                    } else {
                        $values[] = $this->validateInput($data[$field]);
                    }
                }
            }
            
            if (empty($fields)) {
                throw new Exception("Tidak ada data yang diupdate");
            }
            
            $fields[] = "updated_at = NOW()";
            $query = "UPDATE mahasiswa SET " . implode(', ', $fields) . " WHERE id = ?";
            $values[] = (int)$id;
            
            $stmt = $this->conn->prepare($query);
            $success = $stmt->execute($values);
            
            if (!$success) {
                throw new Exception("Gagal mengupdate data mahasiswa");
            }
            
            return true;
        } catch (Exception $e) {
            error_log("updateMahasiswa Error: " . $e->getMessage());
            throw $e;
        }
    }
    
    // ============================================
    // DELETE FUNCTION
    // ============================================
    
    /**
     * Hapus data mahasiswa
     * 
     * @param int $id ID mahasiswa
     * @return bool True jika berhasil
     * @throws Exception
     */
    public function hapusMahasiswa($id) {
        try {
            if (!is_numeric($id)) {
                throw new Exception("ID harus berupa angka");
            }
            
            // Cek mahasiswa exists
            if (!$this->getMahasiswaById($id)) {
                throw new Exception("Mahasiswa tidak ditemukan");
            }
            
            $query = "DELETE FROM mahasiswa WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $success = $stmt->execute([(int)$id]);
            
            if (!$success) {
                throw new Exception("Gagal menghapus data mahasiswa");
            }
            
            return true;
        } catch (Exception $e) {
            error_log("hapusMahasiswa Error: " . $e->getMessage());
            throw $e;
        }
    }
    
    // ============================================
    // STATISTICS FUNCTIONS
    // ============================================
    
    /**
     * Get total mahasiswa
     * 
     * @return int Total mahasiswa
     */
    public function getTotalMahasiswa() {
        return $this->countMahasiswa();
    }
    
    /**
     * Get total mahasiswa aktif
     * 
     * @return int Total mahasiswa aktif
     */
    public function getTotalAktif() {
        return $this->countMahasiswa('aktif');
    }
    
    /**
     * Get average IPK
     * 
     * @return float Rata-rata IPK
     */
    public function getAverageIPK() {
        try {
            $query = "SELECT AVG(ipk) as avg_ipk FROM mahasiswa WHERE ipk IS NOT NULL AND ipk > 0";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return round((float)($result['avg_ipk'] ?? 0), 2);
        } catch (Exception $e) {
            error_log("getAverageIPK Error: " . $e->getMessage());
            return 0.00;
        }
    }
    
    /**
     * Get total distinct jurusan
     * 
     * @return int Total jurusan
     */
    public function getTotalJurusan() {
        try {
            $query = "SELECT COUNT(DISTINCT jurusan) as total FROM mahasiswa";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)($result['total'] ?? 0);
        } catch (Exception $e) {
            error_log("getTotalJurusan Error: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get statistik mahasiswa per status
     * 
     * @return array Array statistik per status
     */
    public function getStatisticByStatus() {
        try {
            $query = "SELECT status, COUNT(*) as total FROM mahasiswa GROUP BY status";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $stats = [];
            
            foreach ($results as $row) {
                $stats[$row['status']] = (int)$row['total'];
            }
            
            return $stats;
        } catch (Exception $e) {
            error_log("getStatisticByStatus Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get statistik mahasiswa per jurusan
     * 
     * @return array Array jurusan dengan jumlah mahasiswa
     */
    public function getStatisticByJurusan() {
        try {
            $query = "SELECT jurusan, COUNT(*) as total FROM mahasiswa 
                     GROUP BY jurusan 
                     ORDER BY total DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $stats = [];
            
            foreach ($results as $row) {
                $stats[$row['jurusan']] = (int)$row['total'];
            }
            
            return $stats;
        } catch (Exception $e) {
            error_log("getStatisticByJurusan Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get statistik mahasiswa per semester
     * 
     * @return array Array semester dengan jumlah mahasiswa
     */
    public function getStatisticBySemester() {
        try {
            $query = "SELECT semester, COUNT(*) as total FROM mahasiswa 
                     GROUP BY semester 
                     ORDER BY semester ASC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $stats = [];
            
            foreach ($results as $row) {
                $stats[(int)$row['semester']] = (int)$row['total'];
            }
            
            return $stats;
        } catch (Exception $e) {
            error_log("getStatisticBySemester Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get comprehensive statistics
     * 
     * @return array Array berisi semua statistik
     */
    public function getStatistics() {
        try {
            return [
                'total' => $this->getTotalMahasiswa(),
                'aktif' => $this->countMahasiswa('aktif'),
                'cuti' => $this->countMahasiswa('cuti'),
                'non-aktif' => $this->countMahasiswa('non-aktif'),
                'lulus' => $this->countMahasiswa('lulus'),
                'avg_ipk' => $this->getAverageIPK(),
                'per_jurusan' => $this->getStatisticByJurusan(),
                'per_semester' => $this->getStatisticBySemester()
            ];
        } catch (Exception $e) {
            error_log("getStatistics Error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Generate comprehensive report data
     *
     * @param array $params Optional filters (status, jurusan, semester, search)
     * @return array Report data ready for view/export
     */
    public function generateReport($params = []) {
        try {
            // Basic metadata
            $generated_at = date('d/m/Y H:i:s');

            // Use overall statistics by default
            $stats = $this->getStatistics();

            $total = (int)($stats['total'] ?? $this->getTotalMahasiswa());

            // Calculate percentage aktif if available
            $aktif_count = (int)($stats['aktif'] ?? $this->countMahasiswa('aktif'));
            $persentase_aktif = $total > 0 ? round(($aktif_count / $total) * 100, 2) : 0.00;

            // Prepare jurusan info from reference data
            $jurusan_info = $this->jurusan_data;

            return [
                'generated_at' => $generated_at,
                'total_mahasiswa' => $total,
                'statistics' => array_merge($stats, [
                    'persentase_aktif' => $persentase_aktif
                ]),
                'jurusan_info' => $jurusan_info
            ];
        } catch (Exception $e) {
            error_log("generateReport Error: " . $e->getMessage());
            return [
                'generated_at' => date('d/m/Y H:i:s'),
                'total_mahasiswa' => 0,
                'statistics' => [],
                'jurusan_info' => $this->jurusan_data
            ];
        }
    }
    
    /**
     * Get recent activities
     * 
     * @param int $limit Jumlah aktivitas
     * @return array Array aktivitas terbaru
     */
    public function getRecentActivities($limit = 10) {
        try {
            $limit = max(1, (int)$limit);
            
            $query = "SELECT id, nim, nama, jurusan, status, updated_at 
                     FROM mahasiswa 
                     ORDER BY updated_at DESC, created_at DESC 
                     LIMIT ?";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$limit]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?? [];
        } catch (Exception $e) {
            error_log("getRecentActivities Error: " . $e->getMessage());
            return [];
        }
    }
    
    // ============================================
    // EXPORT FUNCTIONS
    // ============================================
    
    /**
     * Export mahasiswa ke CSV
     * 
     * @param string $status Filter status (opsional)
     * @return string CSV data
     */
    public function exportToCSV($status = '') {
        try {
            // Menggunakan positional arguments untuk kompatibilitas versi PHP < 8
            // Parameter: search, sort, order, jurusan, status, semester, limit, offset
            $mahasiswa = $this->getMahasiswa(
                '',        // search
                'nim',     // sort
                'ASC',     // order
                '',        // jurusan
                $status,   // status
                '',        // semester
                0,         // limit
                0          // offset
            );
            
            if (empty($mahasiswa)) {
                throw new Exception("Tidak ada data untuk di-export");
            }
            
            // Header CSV
            $csv = "NIM,Nama,Jenis Kelamin,Tempat Lahir,Tanggal Lahir,Jurusan,Semester,";
            $csv .= "Alamat,Email,No HP,IPK,Status,Dibuat Pada\n";
            
            // Data rows
            foreach ($mahasiswa as $mhs) {
                $csv .= $this->escapeCSV($mhs['nim'] ?? '') . ',';
                $csv .= $this->escapeCSV($mhs['nama'] ?? '') . ',';
                $csv .= $this->escapeCSV($mhs['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan') . ',';
                $csv .= $this->escapeCSV($mhs['tempat_lahir'] ?? '') . ',';
                $csv .= $this->escapeCSV($mhs['tanggal_lahir'] ?? '') . ',';
                
                $jurusan_nama = $this->jurusan_data[$mhs['jurusan']]['nama'] ?? $mhs['jurusan'];
                $csv .= $this->escapeCSV($jurusan_nama) . ',';
                
                $csv .= $this->escapeCSV($mhs['semester'] ?? '') . ',';
                $csv .= $this->escapeCSV($mhs['alamat'] ?? '') . ',';
                $csv .= $this->escapeCSV($mhs['email'] ?? '') . ',';
                $csv .= $this->escapeCSV($mhs['no_hp'] ?? '') . ',';
                $csv .= $this->escapeCSV($mhs['ipk'] ?? '0.00') . ',';
                $csv .= $this->escapeCSV($mhs['status'] ?? '') . ',';
                $csv .= $this->escapeCSV($mhs['created_at'] ?? '') . "\n";
            }
            
            return $csv;
        } catch (Exception $e) {
            error_log("exportToCSV Error: " . $e->getMessage());
            return '';
        }
    }
    
    /**
     * Helper: Escape CSV field
     * 
     * @param string $field Field data
     * @return string Escaped field
     */
    private function escapeCSV($field) {
        $field = (string)$field;
        
        if (strpos($field, ',') !== false || 
            strpos($field, '"') !== false || 
            strpos($field, "\n") !== false) {
            return '"' . str_replace('"', '""', $field) . '"';
        }
        
        return $field;
    }
    
    // ============================================
    // HELPER FUNCTIONS
    // ============================================
    
    /**
     * Convert nilai huruf to bobot (0-4 scale)
     * 
     * @param string $nilai_huruf Nilai huruf (A, B, C, dll)
     * @return float Bobot nilai
     */
    public function convertNilaiToBobot($nilai_huruf) {
        $bobot_map = [
            'A' => 4.0,
            'A-' => 3.7,
            'B+' => 3.3,
            'B' => 3.0,
            'B-' => 2.7,
            'C+' => 2.3,
            'C' => 2.0,
            'C-' => 1.7,
            'D' => 1.0,
            'E' => 0.0
        ];
        
        $nilai = strtoupper(trim((string)$nilai_huruf));
        return $bobot_map[$nilai] ?? 0.0;
    }
    
    /**
     * Get IPK grade/kategori
     * 
     * @param float $ipk IPK value
     * @return string Grade description
     */
    public function getIPKGrade($ipk) {
        $ipk = (float)$ipk;
        
        if ($ipk >= 3.5) {
            return 'Sangat Baik';
        } elseif ($ipk >= 3.0) {
            return 'Baik';
        } elseif ($ipk >= 2.5) {
            return 'Cukup';
        }
        
        return 'Perlu Perbaikan';
    }
    
    /**
     * Format tanggal ke format Indonesia
     * 
     * @param string $date Tanggal (format: YYYY-MM-DD)
     * @return string Tanggal terformat (format: dd/mm/yyyy)
     */
    public function formatDate($date) {
        if (empty($date)) {
            return '-';
        }
        
        try {
            $timestamp = strtotime((string)$date);
            return $timestamp ? date('d/m/Y', $timestamp) : '-';
        } catch (Exception $e) {
            return '-';
        }
    }
    
    /**
     * Format tanggal dan waktu ke format Indonesia
     * 
     * @param string $datetime Tanggal dan waktu
     * @return string Terformat
     */
    public function formatDateTime($datetime) {
        if (empty($datetime)) {
            return '-';
        }
        
        try {
            $timestamp = strtotime((string)$datetime);
            return $timestamp ? date('d/m/Y H:i:s', $timestamp) : '-';
        } catch (Exception $e) {
            return '-';
        }
    }
    
    /**
     * Get nama jurusan dari kode
     * 
     * @param string $kode Kode jurusan
     * @return string Nama jurusan atau kode jika tidak ditemukan
     */
    public function getNamaJurusan($kode) {
        return $this->jurusan_data[$kode]['nama'] ?? $kode;
    }
    
    /**
     * Get deskripsi status
     * 
     * @param string $status Status
     * @return string Deskripsi status
     */
    public function getDeskripsiStatus($status) {
        return $this->status_data[$status]['deskripsi'] ?? $status;
    }
}
?>