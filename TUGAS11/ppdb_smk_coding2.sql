CREATE DATABASE IF NOT EXISTS ppdb_smk_coding2 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE ppdb_smk_coding2;

CREATE TABLE IF NOT EXISTS users (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(64) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','siswa') NOT NULL DEFAULT 'siswa',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS siswa (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL UNIQUE,
    nama_lengkap VARCHAR(64) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    alamat VARCHAR(255) NOT NULL,
    jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL,
    agama VARCHAR(16) NOT NULL,
    sekolah_asal VARCHAR(64) NOT NULL,
    CONSTRAINT fk_siswa_user FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS jurusan (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(8) NOT NULL UNIQUE,
    nama VARCHAR(64) NOT NULL,
    deskripsi TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pendaftaran (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT NOT NULL UNIQUE,
    id_jurusan INT NOT NULL,
    status ENUM('Menunggu','Diterima','Ditolak') NOT NULL DEFAULT 'Menunggu',
    catatan VARCHAR(255) DEFAULT NULL,
    tanggal_daftar TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pendaftaran_siswa FOREIGN KEY (id_siswa) REFERENCES siswa(id) ON DELETE CASCADE,
    CONSTRAINT fk_pendaftaran_jurusan FOREIGN KEY (id_jurusan) REFERENCES jurusan(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS riwayat_status (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_pendaftaran INT NOT NULL,
    id_admin INT DEFAULT NULL,
    status_lama ENUM('Menunggu','Diterima','Ditolak') DEFAULT NULL,
    status_baru ENUM('Menunggu','Diterima','Ditolak') NOT NULL,
    catatan VARCHAR(255) DEFAULT NULL,
    waktu TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_riwayat_pendaftaran FOREIGN KEY (id_pendaftaran) REFERENCES pendaftaran(id) ON DELETE CASCADE,
    CONSTRAINT fk_riwayat_admin FOREIGN KEY (id_admin) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO jurusan (kode, nama, deskripsi) VALUES
('IF',  'Informatika', 'Mempelajari dasar pemrograman, jaringan komputer, basis data, dan pengelolaan sistem informasi untuk menyiapkan lulusan yang paham fondasi teknologi komputer.'),
('RPL', 'Rekayasa Perangkat Lunak', 'Fokus pada perancangan, pembuatan, dan pengujian aplikasi web maupun mobile, mulai dari analisis kebutuhan sampai perangkat lunak siap dipakai.'),
('RKA', 'Rekayasa Kecerdasan Artifisial', 'Mempelajari machine learning, pengolahan data, dan pembuatan sistem cerdas seperti chatbot, pengenalan gambar, dan analitik prediktif.');
