-- ============================================
-- Database: sistem_mahasiswa
-- Sistem Pendataan Mahasiswa - UAS PWEB
-- ============================================

CREATE DATABASE IF NOT EXISTS sistem_mahasiswa 
  CHARACTER SET utf8mb4 
  COLLATE utf8mb4_unicode_ci;

USE sistem_mahasiswa;

-- Tabel mahasiswa
CREATE TABLE IF NOT EXISTS mahasiswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  jurusan VARCHAR(100) NOT NULL,
  semester INT NOT NULL,
  email VARCHAR(100),
  no_hp VARCHAR(20),
  status ENUM('Aktif', 'Cuti', 'Lulus', 'DO') DEFAULT 'Aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Data awal (minimal 5 record)
INSERT INTO mahasiswa (nim, nama, jurusan, semester, email, no_hp, status) VALUES
('230411100001', 'Ahmad Fauzi',     'Teknik Informatika', 6, 'ahmad.fauzi@mahasiswa.ac.id',     '081234567890', 'Aktif'),
('230411100002', 'Siti Rahayu',     'Sistem Informasi',   4, 'siti.rahayu@mahasiswa.ac.id',     '081234567891', 'Aktif'),
('230411100003', 'Budi Santoso',    'Teknik Komputer',    8, 'budi.santoso@mahasiswa.ac.id',    '081234567892', 'Aktif'),
('230411100004', 'Dewi Lestari',    'Teknik Informatika', 2, 'dewi.lestari@mahasiswa.ac.id',    '081234567893', 'Aktif'),
('230411100005', 'Eko Prasetyo',    'Sistem Informasi',   6, 'eko.prasetyo@mahasiswa.ac.id',    '081234567894', 'Cuti'),
('230411100006', 'Fitriani Nur',    'Teknik Komputer',    4, 'fitriani.nur@mahasiswa.ac.id',    '081234567895', 'Aktif'),
('230411100007', 'Gunawan Hadi',    'Teknik Informatika', 8, 'gunawan.hadi@mahasiswa.ac.id',    '081234567896', 'Lulus'),
('230411100008', 'Hesti Wulandari', 'Sistem Informasi',   2, 'hesti.wulandari@mahasiswa.ac.id', '081234567897', 'Aktif');
