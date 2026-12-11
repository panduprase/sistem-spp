CREATE DATABASE IF NOT EXISTS db_spp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_spp;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE kelas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(30) NOT NULL UNIQUE,
  spp DECIMAL(12,0) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nis VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  kelas_id INT NOT NULL,
  telepon_ortu VARCHAR(20) NULL,
  status ENUM('Aktif','Lulus','Pindah') NOT NULL DEFAULT 'Aktif',
  FOREIGN KEY (kelas_id) REFERENCES kelas(id)
) ENGINE=InnoDB;

CREATE TABLE pembayaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_kwitansi VARCHAR(30) NOT NULL,
  siswa_id INT NOT NULL,
  tahun_ajaran VARCHAR(9) NOT NULL,
  bulan TINYINT NOT NULL,
  nominal DECIMAL(12,0) NOT NULL,
  tgl_bayar DATE NOT NULL,
  metode ENUM('Tunai','Transfer') NOT NULL DEFAULT 'Tunai',
  user_id INT NOT NULL,
  UNIQUE KEY uq_bayar (siswa_id, tahun_ajaran, bulan),
  KEY idx_kwitansi (no_kwitansi),
  FOREIGN KEY (siswa_id) REFERENCES siswa(id)
) ENGINE=InnoDB;

INSERT INTO users (username, nama, password) VALUES ('admin', 'Administrator', '$2y$12$K3fseJRORIbCmvkGsPugkeajWo2z97LnDRSee6jMM6/g7TYmyspba');
INSERT INTO kelas (nama, spp) VALUES ('X RPL', 350000), ('XI RPL', 375000), ('XII RPL', 400000);
INSERT INTO siswa (nis, nama, kelas_id, telepon_ortu, status) VALUES
('242510081', 'Pandu Prasetyo', 2, '081200000001', 'Aktif'),
('242510082', 'Aulia Rahma', 2, '081200000002', 'Aktif'),
('242510083', 'Bagas Saputra', 1, '081200000003', 'Aktif'),
('242510084', 'Citra Dewi', 3, '081200000004', 'Aktif');
