-- =======================================================
-- Database: db_posyandu
-- Aplikasi Posyandu Online
-- =======================================================

CREATE DATABASE IF NOT EXISTS db_posyandu;
USE db_posyandu;

-- Tabel User (Admin/Kader)
CREATE TABLE tb_user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    level ENUM('admin','kader') NOT NULL DEFAULT 'kader',
    remember_token VARCHAR(255) DEFAULT NULL,
    remember_expiry DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Data Balita
CREATE TABLE tb_balita (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(20) NOT NULL UNIQUE,
    nama_balita VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L','P') NOT NULL,
    tempat_lahir VARCHAR(100),
    tanggal_lahir DATE NOT NULL,
    nama_ortu VARCHAR(100) NOT NULL,
    nik_ortu VARCHAR(20),
    alamat TEXT,
    no_hp VARCHAR(20),
    berat_lahir DECIMAL(4,2),
    tinggi_lahir DECIMAL(5,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Penimbangan / Pemantauan Tumbuh Kembang
CREATE TABLE tb_penimbangan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_balita INT NOT NULL,
    tanggal_periksa DATE NOT NULL,
    usia_bulan INT,
    berat_badan DECIMAL(4,2) NOT NULL,
    tinggi_badan DECIMAL(5,2) NOT NULL,
    lingkar_kepala DECIMAL(4,2),
    lingkar_lengan DECIMAL(4,2),
    status_gizi ENUM('Gizi Baik','Gizi Kurang','Gizi Buruk','Gizi Lebih','Stunting','Normal') DEFAULT 'Normal',
    keterangan TEXT,
    petugas VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_balita) REFERENCES tb_balita(id) ON DELETE CASCADE
);

-- Tabel Imunisasi
CREATE TABLE tb_imunisasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_balita INT NOT NULL,
    jenis_imunisasi VARCHAR(100) NOT NULL,
    tanggal_imunisasi DATE NOT NULL,
    keterangan TEXT,
    petugas VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_balita) REFERENCES tb_balita(id) ON DELETE CASCADE
);

-- Data awal user admin (password: admin123)
INSERT INTO tb_user (username, password, nama_lengkap, level) VALUES
('admin', '$2b$12$.UK/sguvu.CtEolQohSlT.FvOipf.2WYZyx9y3EpMDYE8cowQZ.gO', 'Administrator', 'admin');
-- Login default -> username: admin | password: admin123
-- Jika ingin membuat akun baru / ganti password, gunakan file buat_hash.php yang disertakan.
