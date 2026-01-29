-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 16, 2025 at 03:04 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kec_tabunganen`
--

-- --------------------------------------------------------

--
-- Table structure for table `gaji`
--

CREATE TABLE `gaji` (
  `gaji_id` bigint(20) NOT NULL,
  `periode_bulan` tinyint(4) NOT NULL,
  `periode_tahun` smallint(6) NOT NULL,
  `pegawai_id` int(11) NOT NULL,
  `gaji_pokok` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tunjangan_tetap` decimal(15,2) NOT NULL DEFAULT 0.00,
  `potongan` decimal(15,2) NOT NULL DEFAULT 0.00,
  `gaji_bersih` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('draft','final') DEFAULT 'final',
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jabatan`
--

CREATE TABLE `jabatan` (
  `jabatan_id` int(11) NOT NULL,
  `nama_jabatan` varchar(100) NOT NULL,
  `gaji_pokok` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tunjangan_tetap` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jabatan`
--

INSERT INTO `jabatan` (`jabatan_id`, `nama_jabatan`, `gaji_pokok`, `tunjangan_tetap`, `created_at`, `updated_at`) VALUES
(1, 'Camat', 10000000.00, 15000000.00, '2025-09-13 06:33:12', '2025-09-13 06:33:12'),
(2, 'Kabag Kepegawaian', 5000000.00, 5000000.00, '2025-09-13 06:40:40', '2025-09-13 06:40:40'),
(3, 'Sekretaris Camat', 8000000.00, 8000000.00, '2025-09-13 09:24:39', '2025-09-13 09:24:39'),
(4, 'Kasubag Perancangan & Aset', 6000000.00, 6000000.00, '2025-09-13 09:25:13', '2025-09-13 09:25:13');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `pegawai_id` int(11) NOT NULL,
  `nip` varchar(30) DEFAULT NULL,
  `nama` varchar(120) NOT NULL,
  `gelar_depan` varchar(20) DEFAULT NULL,
  `gelar_belakang` varchar(20) DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `agama` varchar(50) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `status_perkawinan` enum('Menikah','Belum Menikah','Cerai') DEFAULT 'Belum Menikah',
  `jumlah_anak` int(11) DEFAULT 0,
  `pendidikan_terakhir` varchar(100) DEFAULT NULL,
  `tmt_cpns` date DEFAULT NULL,
  `tmt_pns` date DEFAULT NULL,
  `golongan` varchar(10) DEFAULT NULL,
  `jabatan_id` int(11) DEFAULT NULL,
  `bank` varchar(50) DEFAULT NULL,
  `no_rekening` varchar(50) DEFAULT NULL,
  `npwp` varchar(30) DEFAULT NULL,
  `bpjs` varchar(30) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`pegawai_id`, `nip`, `nama`, `gelar_depan`, `gelar_belakang`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `agama`, `alamat`, `no_hp`, `email`, `status_perkawinan`, `jumlah_anak`, `pendidikan_terakhir`, `tmt_cpns`, `tmt_pns`, `golongan`, `jabatan_id`, `bank`, `no_rekening`, `npwp`, `bpjs`, `foto`, `aktif`, `created_at`, `updated_at`) VALUES
(1, '198501012010011001', 'Pegawai Satu', NULL, NULL, NULL, NULL, 'L', NULL, '', '', 'rifqi@gmail.com', 'Belum Menikah', 0, NULL, NULL, NULL, NULL, 2, NULL, NULL, NULL, NULL, NULL, 1, '2025-09-13 05:39:43', '2025-09-13 06:41:30'),
(2, '198502022010012002', 'Pegawai Dua', NULL, NULL, NULL, NULL, 'L', NULL, NULL, NULL, NULL, 'Belum Menikah', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-09-13 05:39:43', '2025-09-13 05:39:43'),
(3, '198503032010013003', 'Pegawai Tiga', NULL, NULL, NULL, NULL, 'L', NULL, NULL, NULL, NULL, 'Belum Menikah', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-09-13 05:39:43', '2025-09-13 05:39:43'),
(4, '6304041810990002', 'Udin', NULL, NULL, NULL, '1999-10-18', 'L', NULL, 'Jalan Trans Kalimantan', '', 'utdrs@gmail.com', 'Belum Menikah', 0, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, 'foto_6_1757749016.png', 1, '2025-09-13 06:33:48', '2025-09-13 07:36:56');

-- --------------------------------------------------------

--
-- Table structure for table `presensi`
--

CREATE TABLE `presensi` (
  `presensi_id` bigint(20) NOT NULL,
  `pegawai_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('HADIR','SAKIT','IZIN','ALFA') DEFAULT 'HADIR',
  `jam_masuk` time DEFAULT NULL,
  `jam_keluar` time DEFAULT NULL,
  `foto_masuk` varchar(255) DEFAULT NULL,
  `foto_keluar` varchar(255) DEFAULT NULL,
  `lat_masuk` decimal(10,8) DEFAULT NULL,
  `lng_masuk` decimal(11,8) DEFAULT NULL,
  `lat_keluar` decimal(10,8) DEFAULT NULL,
  `lng_keluar` decimal(11,8) DEFAULT NULL,
  `keterangan_masuk` text DEFAULT NULL,
  `keterangan_keluar` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `presensi`
--

INSERT INTO `presensi` (`presensi_id`, `pegawai_id`, `tanggal`, `status`, `jam_masuk`, `jam_keluar`, `foto_masuk`, `foto_keluar`, `lat_masuk`, `lng_masuk`, `lat_keluar`, `lng_keluar`, `keterangan_masuk`, `keterangan_keluar`, `foto`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES
(7, 4, '2025-09-16', 'HADIR', '08:49:00', '08:49:05', 'uploads/presensi/masuk_6_20250916_084900.png', 'uploads/presensi/keluar_6_20250916_084905.png', -2.98105360, 114.76104190, -2.98105360, 114.76104190, NULL, NULL, NULL, NULL, NULL, '2025-09-16 00:49:00', '2025-09-16 00:49:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `pegawai_id` int(11) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','pegawai') NOT NULL DEFAULT 'pegawai',
  `aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `pegawai_id`, `username`, `password`, `role`, `aktif`, `created_at`, `updated_at`) VALUES
(1, NULL, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, '2025-09-13 05:39:43', '2025-09-13 05:39:43'),
(2, 1, 'pegawai1', '$2y$10$yrLV.8JnX.MiM7DJy/vuP.1DxfXoqMctDOzCcGIr6aQfK4FjNfRdK', 'pegawai', 1, '2025-09-13 05:39:43', '2025-09-13 06:41:30'),
(3, 2, 'pegawai2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pegawai', 1, '2025-09-13 05:39:43', '2025-09-13 05:39:43'),
(4, 3, 'pegawai3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pegawai', 1, '2025-09-13 05:39:43', '2025-09-13 05:39:43'),
(5, NULL, 'supervisor', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, '2025-09-13 05:39:43', '2025-09-13 05:39:43'),
(6, 4, 'udin', '$2y$10$mVDS43z7ic895Ngv/wrDGO0aBxwWr3HC8EhxGHPPWRqc1VTWrNsbi', 'pegawai', 1, '2025-09-13 06:33:48', '2025-09-13 06:33:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gaji`
--
ALTER TABLE `gaji`
  ADD PRIMARY KEY (`gaji_id`),
  ADD UNIQUE KEY `uniq_periode` (`periode_bulan`,`periode_tahun`,`pegawai_id`),
  ADD KEY `pegawai_id` (`pegawai_id`);

--
-- Indexes for table `jabatan`
--
ALTER TABLE `jabatan`
  ADD PRIMARY KEY (`jabatan_id`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`pegawai_id`),
  ADD UNIQUE KEY `nip` (`nip`),
  ADD KEY `jabatan_id` (`jabatan_id`);

--
-- Indexes for table `presensi`
--
ALTER TABLE `presensi`
  ADD PRIMARY KEY (`presensi_id`),
  ADD UNIQUE KEY `uniq_presensi` (`pegawai_id`,`tanggal`),
  ADD KEY `idx_pegawai_tanggal` (`pegawai_id`,`tanggal`),
  ADD KEY `idx_tanggal` (`tanggal`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `pegawai_id` (`pegawai_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `gaji`
--
ALTER TABLE `gaji`
  MODIFY `gaji_id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jabatan`
--
ALTER TABLE `jabatan`
  MODIFY `jabatan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `pegawai_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `presensi`
--
ALTER TABLE `presensi`
  MODIFY `presensi_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `gaji`
--
ALTER TABLE `gaji`
  ADD CONSTRAINT `gaji_ibfk_1` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawai` (`pegawai_id`);

--
-- Constraints for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD CONSTRAINT `pegawai_ibfk_1` FOREIGN KEY (`jabatan_id`) REFERENCES `jabatan` (`jabatan_id`);

--
-- Constraints for table `presensi`
--
ALTER TABLE `presensi`
  ADD CONSTRAINT `presensi_ibfk_1` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawai` (`pegawai_id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawai` (`pegawai_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
