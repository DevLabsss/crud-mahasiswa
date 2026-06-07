-- ============================================
-- DATABASE SETUP: SIAKAD UNIVERSITAS
-- Jalankan file ini di phpMyAdmin atau MySQL CLI
-- ============================================

CREATE DATABASE IF NOT EXISTS db_mahasiswa;
USE db_mahasiswa;

-- ============================================
-- TABEL USERS (Login)
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- ============================================
-- TABEL MAHASISWA
-- ============================================
CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
);

-- ============================================
-- TABEL DOSEN
-- ============================================
CREATE TABLE IF NOT EXISTS dosen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL
);

-- ============================================
-- TABEL MATA KULIAH
-- ============================================
CREATE TABLE IF NOT EXISTS matkul (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matkul VARCHAR(100) NOT NULL,
    sks INT NOT NULL
);

-- ============================================
-- TABEL JADWAL
-- ============================================
CREATE TABLE IF NOT EXISTS jadwal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_dosen INT NOT NULL,
    id_matkul INT NOT NULL,
    waktu VARCHAR(100) NOT NULL,
    ruang VARCHAR(50) NOT NULL,
    FOREIGN KEY (id_dosen) REFERENCES dosen(id) ON DELETE CASCADE,
    FOREIGN KEY (id_matkul) REFERENCES matkul(id) ON DELETE CASCADE
);

-- ============================================
-- AKUN ADMIN DEFAULT
-- Username: admin | Password: admin123
-- ============================================
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Catatan: Hash di atas adalah untuk password "password"
-- Gunakan script PHP berikut untuk generate hash "admin123":
-- echo password_hash('admin123', PASSWORD_DEFAULT);

-- Jika ingin langsung pakai, jalankan ini di PHP:
-- UPDATE users SET password = '$2y$10$' ... (sesuaikan)

-- Data sample dosen
INSERT INTO dosen (nama, alamat) VALUES 
('Dr. Budi Santoso, M.Kom', 'Jl. Merdeka No. 10, Jakarta'),
('Prof. Siti Rahayu, Ph.D', 'Jl. Sudirman No. 25, Bandung'),
('Ir. Ahmad Fauzi, M.T', 'Jl. Gatot Subroto No. 5, Surabaya');

-- Data sample mata kuliah
INSERT INTO matkul (matkul, sks) VALUES 
('Pemrograman Web', 3),
('Basis Data', 3),
('Algoritma dan Pemrograman', 4),
('Jaringan Komputer', 3),
('Kecerdasan Buatan', 3);

-- Data sample jadwal
INSERT INTO jadwal (id_dosen, id_matkul, waktu, ruang) VALUES 
(1, 1, 'Senin, 08:00 - 10:30', 'Lab Komputer A'),
(2, 2, 'Selasa, 13:00 - 15:30', 'Ruang 201'),
(3, 3, 'Rabu, 10:00 - 12:30', 'Ruang 301');
