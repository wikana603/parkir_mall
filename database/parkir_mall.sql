-- Database: parkir_mall
-- Aplikasi Parkir Mall dengan Native PHP MVC

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS parkir_mall 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE parkir_mall;

-- ========================================
-- Tabel: tb_user
-- Menyimpan data user (Admin, Petugas, Owner)
-- ========================================
CREATE TABLE IF NOT EXISTS tb_user (
    id_user INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama_lengkap VARCHAR(50) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    role ENUM('admin', 'petugas', 'owner') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- Tabel: tb_tarif
-- Menyimpan tarif parkir
-- ========================================
CREATE TABLE IF NOT EXISTS tb_tarif (
    id_tarif INT(11) PRIMARY KEY AUTO_INCREMENT,
    jenis_kendaraan ENUM('motor', 'mobil') NOT NULL,
    tarif_perjam DECIMAL(10,0) NOT NULL,
    deskripsi VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- Tabel: tb_area_parkir
-- Menyimpan informasi area parkir
-- ========================================
CREATE TABLE IF NOT EXISTS tb_area_parkir (
    id_area INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama_area VARCHAR(50) NOT NULL,
    kapasitas INT(5) NOT NULL,
    terisi INT(5) DEFAULT 0,
    jenis_kendaraan ENUM('motor', 'mobil') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- Tabel: tb_kendaraan
-- Menyimpan data kendaraan
-- ========================================
CREATE TABLE IF NOT EXISTS tb_kendaraan (
    id_kendaraan INT(11) PRIMARY KEY AUTO_INCREMENT,
    plat_nomor VARCHAR(15) NOT NULL UNIQUE,
    jenis_kendaraan ENUM('motor', 'mobil') NOT NULL,
    warna VARCHAR(20),
    pemilik VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- Tabel: tb_transaksi
-- Menyimpan transaksi parkir
-- ========================================
CREATE TABLE IF NOT EXISTS tb_transaksi (
    id_transaksi INT(11) PRIMARY KEY AUTO_INCREMENT,
    no_tiket VARCHAR(20) NULL,
    id_kendaraan INT(11) NOT NULL,
    id_area INT(11) NOT NULL,
    id_user INT(11) NOT NULL,
    waktu_masuk DATETIME NOT NULL,
    waktu_keluar DATETIME DEFAULT NULL,
    durasi_jam DECIMAL(5,2) DEFAULT NULL,
    biaya_total DECIMAL(10,0) DEFAULT NULL,
    status ENUM('masuk', 'keluar') DEFAULT 'masuk',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kendaraan) REFERENCES tb_kendaraan(id_kendaraan) ON DELETE CASCADE,
    FOREIGN KEY (id_area) REFERENCES tb_area_parkir(id_area) ON DELETE CASCADE,
    FOREIGN KEY (id_user) REFERENCES tb_user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- Tabel: tb_log_aktivitas
-- Menyimpan log aktivitas user
-- ========================================
CREATE TABLE IF NOT EXISTS tb_log_aktivitas (
    id_log INT(11) PRIMARY KEY AUTO_INCREMENT,
    id_user INT(11) NOT NULL,
    aktivitas VARCHAR(100) NOT NULL,
    waktu_aktivitas DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES tb_user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- Insert Data Default
-- ========================================

-- Insert default users
INSERT INTO tb_user (nama_lengkap, username, password, role) VALUES
('Administrator', 'admin', 'admin123', 'admin'),
('Petugas 1', 'petugas', 'admin123', 'petugas'),
('Owner', 'owner', 'admin123', 'owner');

-- Insert default tarif
INSERT INTO tb_tarif (jenis_kendaraan, tarif_perjam, deskripsi) VALUES
('motor', 2000, 'Tarif parkir motor per jam'),
('mobil', 5000, 'Tarif parkir mobil per jam');

-- Insert default area parkir
INSERT INTO tb_area_parkir (nama_area, kapasitas, terisi, jenis_kendaraan) VALUES
('Area A - Motor', 50, 0, 'motor'),
('Area B - Motor', 50, 0, 'motor'),
('Area C - Mobil', 30, 0, 'mobil'),
('Area D - Mobil', 30, 0, 'mobil');

-- Insert sample kendaraan
INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik) VALUES
('B1234XYZ', 'mobil', 'Hitam', 'John Doe'),
('B5678ABC', 'motor', 'Merah', 'Jane Smith');
