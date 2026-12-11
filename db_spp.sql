-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 11:08 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_spp`
--

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` int NOT NULL,
  `nama` varchar(30) NOT NULL,
  `spp` decimal(12,0) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama`, `spp`) VALUES
(1, 'X RPL', 350000),
(2, 'XI RPL', 375000),
(3, 'XII RPL', 400000),
(4, 'X TKR', 350000),
(5, 'XI TKR', 375000),
(6, 'XII TKR', 400000),
(7, 'X TSM', 350000),
(8, 'XI TSM', 375000),
(9, 'XII TSM', 400000),
(10, 'X DKV', 350000),
(11, 'XI DKV', 375000),
(12, 'XII DKV', 400000);

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int NOT NULL,
  `no_kwitansi` varchar(30) NOT NULL,
  `siswa_id` int NOT NULL,
  `tahun_ajaran` varchar(9) NOT NULL,
  `bulan` tinyint NOT NULL,
  `nominal` decimal(12,0) NOT NULL,
  `tgl_bayar` date NOT NULL,
  `metode` enum('Tunai','Transfer') NOT NULL DEFAULT 'Tunai',
  `user_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `no_kwitansi`, `siswa_id`, `tahun_ajaran`, `bulan`, `nominal`, `tgl_bayar`, `metode`, `user_id`) VALUES
(1, 'KW-202612-0001', 1, '2026/2027', 7, 400000, '2026-12-07', 'Transfer', 1),
(2, 'KW-202612-0001', 1, '2026/2027', 8, 400000, '2026-12-07', 'Transfer', 1),
(3, 'KW-202612-0001', 1, '2026/2027', 9, 400000, '2026-12-07', 'Transfer', 1),
(4, 'KW-202612-0001', 1, '2026/2027', 10, 400000, '2026-12-07', 'Transfer', 1),
(5, 'KW-202612-0001', 1, '2026/2027', 11, 400000, '2026-12-07', 'Transfer', 1),
(6, 'KW-202612-0001', 1, '2026/2027', 12, 400000, '2026-12-07', 'Transfer', 1),
(7, 'KW-202612-0001', 1, '2026/2027', 1, 400000, '2026-12-07', 'Transfer', 1),
(8, 'KW-202612-0001', 1, '2026/2027', 2, 400000, '2026-12-07', 'Transfer', 1),
(9, 'KW-202612-0001', 1, '2026/2027', 3, 400000, '2026-12-07', 'Transfer', 1),
(10, 'KW-202612-0001', 1, '2026/2027', 4, 400000, '2026-12-07', 'Transfer', 1),
(11, 'KW-202612-0001', 1, '2026/2027', 5, 400000, '2026-12-07', 'Transfer', 1),
(12, 'KW-202612-0001', 1, '2026/2027', 6, 400000, '2026-12-07', 'Transfer', 1);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int NOT NULL,
  `nis` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas_id` int NOT NULL,
  `telepon_ortu` varchar(20) DEFAULT NULL,
  `status` enum('Aktif','Lulus','Pindah') NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nis`, `nama`, `kelas_id`, `telepon_ortu`, `status`) VALUES
(1, '242510081', 'Pandu Prasetyo', 3, '081200000001', 'Aktif'),
(2, '252610082', 'Aulia Rahma', 2, '081200000002', 'Aktif'),
(3, '262710083', 'Bagas Saputra', 1, '081200000003', 'Aktif'),
(4, '242510084', 'Citra Dewi', 3, '081200000004', 'Aktif'),
(5, '262710098', 'Rahmad', 4, '081200000009', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `nama`, `password`) VALUES
(1, 'admin', 'Administrator', '$2y$12$K3fseJRORIbCmvkGsPugkeajWo2z97LnDRSee6jMM6/g7TYmyspba');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_bayar` (`siswa_id`,`tahun_ajaran`,`bulan`),
  ADD KEY `idx_kwitansi` (`no_kwitansi`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nis` (`nis`),
  ADD KEY `kelas_id` (`kelas_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`);

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
