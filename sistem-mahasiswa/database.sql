CREATE DATABASE sistem_mahasiswa;

USE sistem_mahasiswa;

-- Tabel users untuk login (dengan status column)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    email VARCHAR(100),
    role ENUM('admin', 'dosen', 'mahasiswa') DEFAULT 'mahasiswa',
    status ENUM('aktif', 'non-aktif') DEFAULT 'aktif',
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel mahasiswa (master data)
CREATE TABLE mahasiswa (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nim VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    jurusan VARCHAR(50) NOT NULL,
    semester INT(2) NOT NULL,
    alamat TEXT,
    email VARCHAR(100),
    no_hp VARCHAR(15),
    foto VARCHAR(255),
    status ENUM('aktif', 'non-aktif', 'cuti') DEFAULT 'aktif',
    ipk DECIMAL(3,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel nilai (untuk array multidimensi)
CREATE TABLE nilai_mahasiswa (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mahasiswa_id INT,
    mata_kuliah VARCHAR(100),
    semester INT(2),
    nilai_huruf ENUM('A', 'B', 'C', 'D', 'E'),
    nilai_angka DECIMAL(5,2),
    sks INT(2),
    FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa(id) ON DELETE CASCADE
);


-- Insert sample mahasiswa data
INSERT INTO mahasiswa (nim, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, jurusan, semester, alamat, email, no_hp, ipk, status) VALUES
('202201001', 'Budi Santoso', 'L', 'Jakarta', '2000-05-15', 'Teknik Informatika', 5, 'Jl. Merdeka No. 123', 'budi@student.ac.id', '081234567890', 3.45, 'aktif'),
('202201002', 'Siti Rahayu', 'P', 'Bandung', '2001-03-22', 'Sistem Informasi', 3, 'Jl. Asia Afrika No. 45', 'siti@student.ac.id', '081234567891', 3.78, 'aktif'),
('202201003', 'Ahmad Fauzi', 'L', 'Surabaya', '2000-11-30', 'Teknik Komputer', 7, 'Jl. Diponegoro No. 67', 'ahmad@student.ac.id', '081234567892', 3.12, 'aktif'),
('202201004', 'Dewi Anggraini', 'P', 'Yogyakarta', '2001-07-18', 'Manajemen Informatika', 1, 'Jl. Malioboro No. 89', 'dewi@student.ac.id', '081234567893', 3.90, 'aktif'),
('202201005', 'Rizki Ramadhan', 'L', 'Medan', '2000-12-25', 'Teknik Informatika', 5, 'Jl. Gatot Subroto No. 12', 'rizki@student.ac.id', '081234567894', 2.85, 'non-aktif'),
('202201006', 'Maya Sari', 'P', 'Semarang', '2001-02-14', 'Sistem Informasi', 3, 'Jl. Pemuda No. 34', 'maya@student.ac.id', '081234567895', 3.65, 'cuti'),
('202201007', 'Joko Widodo', 'L', 'Solo', '2000-09-08', 'Teknik Komputer', 7, 'Jl. Slamet Riyadi No. 56', 'joko@student.ac.id', '081234567896', 3.20, 'aktif'),
('202201008', 'Ani Lestari', 'P', 'Malang', '2001-04-11', 'Manajemen Informatika', 1, 'Jl. Basuki Rahmat No. 78', 'ani@student.ac.id', '081234567897', 3.55, 'aktif'),
('202201009', 'Rudi Hartono', 'L', 'Bali', '2000-08-19', 'Teknik Informatika', 5, 'Jl. Raya Kuta No. 90', 'rudi@student.ac.id', '081234567898', 2.95, 'aktif'),
('202201010', 'Sri Wahyuni', 'P', 'Makassar', '2001-06-27', 'Sistem Informasi', 3, 'Jl. Urip Sumoharjo No. 112', 'sri@student.ac.id', '081234567899', 3.88, 'aktif');

-- Insert sample nilai
INSERT INTO nilai_mahasiswa (mahasiswa_id, mata_kuliah, semester, nilai_huruf, nilai_angka, sks) VALUES
(1, 'Pemrograman Web', 1, 'A', 85.5, 3),
(1, 'Basis Data', 1, 'B', 78.0, 3),
(1, 'Algoritma', 2, 'A', 90.0, 3),
(2, 'Pemrograman Web', 1, 'A', 92.0, 3),
(2, 'Jaringan Komputer', 3, 'B', 82.5, 2),
(3, 'Sistem Operasi', 4, 'C', 70.0, 3),
(4, 'Struktur Data', 1, 'A', 95.0, 3),
(5, 'Kalkulus', 2, 'D', 60.5, 4);

-- Insert users dengan hashed password yang berbeda untuk setiap user
INSERT INTO users (username, password, nama_lengkap, email, role, status) VALUES
('admin', '$2y$12$HASHED_ADMIN_PASSWORD_HERE', 'Administrator Sistem', 'admin@sistem.com', 'admin', 'aktif'),
('dosen1', '$2y$12$HASHED_DOSEN1_PASSWORD_HERE', 'Prof. Dr. Ahmad S.T., M.T.', 'dosen1@kampus.ac.id', 'dosen', 'aktif'),
('dosen2', '$2y$12$HASHED_DOSEN2_PASSWORD_HERE', 'Dr. Siti Nurhaliza, M.Sc.', 'dosen2@kampus.ac.id', 'dosen', 'aktif'),
('mahasiswa1', '$2y$12$HASHED_MHS1_PASSWORD_HERE', 'Budi Santoso', 'budi@student.ac.id', 'mahasiswa', 'aktif'),
('mahasiswa2', '$2y$12$HASHED_MHS2_PASSWORD_HERE', 'Siti Rahayu', 'siti@student.ac.id', 'mahasiswa', 'aktif'),
('mahasiswa3', '$2y$12$HASHED_MHS3_PASSWORD_HERE', 'Ahmad Fauzi', 'ahmad@student.ac.id', 'mahasiswa', 'aktif');