-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 26, 2026 at 06:32 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sematujaya`
--

-- --------------------------------------------------------

--
-- Table structure for table `desa`
--

CREATE TABLE `desa` (
  `id` int(11) UNSIGNED NOT NULL,
  `kode_desa` varchar(20) NOT NULL,
  `nama_desa` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `nama_kades` varchar(100) NOT NULL,
  `nip_desa` varchar(30) NOT NULL,
  `alamat_kantor` text NOT NULL,
  `no_wa_admin` varchar(13) NOT NULL,
  `deskripsi_seo` text NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `desa`
--

INSERT INTO `desa` (`id`, `kode_desa`, `nama_desa`, `slug`, `nama_kades`, `nip_desa`, `alamat_kantor`, `no_wa_admin`, `deskripsi_seo`, `created_at`, `updated_at`) VALUES
(1, '62.09.06.2005', 'Purwareja', 'purwareja', 'Kepala Desa Purwareja', '', 'Jl. Ahmad Yani, Purwareja, Kec. Sematu Jaya', '081234567890', 'Portal Layanan Administrasi Desa Purwareja, Kecamatan Sematu Jaya', '2026-12-13 19:07:24', '2026-12-13 19:07:24'),
(2, '62.09.06.2003', 'Jangkar Prima', 'jangkar-prima', 'Kepala Desa Jangkar Prima', '', 'Jl. Poros Desa Jangkar Prima, Kec. Sematu Jaya', '081234567891', 'Portal Layanan Administrasi Desa Jangkar Prima, Kecamatan Sematu Jaya', '2026-12-13 19:16:26', '2026-12-13 19:16:26');

-- --------------------------------------------------------

--
-- Table structure for table `jenis_surat`
--

CREATE TABLE `jenis_surat` (
  `id` int(11) UNSIGNED NOT NULL,
  `kode_klasifikasi` varchar(20) NOT NULL,
  `nama_surat` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `level_pengesahan` enum('desa_saja','kecamatan') NOT NULL,
  `syarat_dokumen` text NOT NULL,
  `template_file` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jenis_surat`
--

INSERT INTO `jenis_surat` (`id`, `kode_klasifikasi`, `nama_surat`, `slug`, `level_pengesahan`, `syarat_dokumen`, `template_file`, `is_active`) VALUES
(1, '503', 'Surat Keterangan Usaha (SKU)', 'surat-keterangan-usaha', 'desa_saja', 'KTP Pemohon, Kartu Keluarga (KK)', 'surat_sku', 1),
(2, '474.2', 'Surat Numpang Nikah', 'surat-numpang-nikah', 'kecamatan', 'KTP, KK, Pengantar Nikah Desa (N1-N4)', 'surat_nikah', 1),
(3, '588', 'Surat Keterangan Tidak Mampu', 'surat-keterangan-tidak-mampu', 'desa_saja', 'KK, KTP', 'surat_sktm', 1);

-- --------------------------------------------------------

--
-- Table structure for table `log_status`
--

CREATE TABLE `log_status` (
  `id` int(11) UNSIGNED NOT NULL,
  `pengajuan_id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `status_baru` varchar(50) NOT NULL,
  `keterangan` text NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan`
--

CREATE TABLE `pengajuan` (
  `id` int(11) UNSIGNED NOT NULL,
  `nomor_tiket` varchar(25) NOT NULL,
  `desa_id` int(11) UNSIGNED NOT NULL,
  `jenis_surat_id` int(11) UNSIGNED NOT NULL,
  `nik_pemohon` varchar(16) NOT NULL,
  `nama_pemohon` varchar(100) NOT NULL,
  `tempat_lahir` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `alamat_ktp` text NOT NULL,
  `no_wa_pemohon` varchar(20) NOT NULL,
  `data_tambahan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data_tambahan`)),
  `file_ktp` varchar(255) DEFAULT NULL,
  `file_kk` varchar(255) DEFAULT NULL,
  `file_pendukung` varchar(255) DEFAULT NULL,
  `nomor_surat_desa` varchar(50) DEFAULT NULL,
  `nomor_surat_kecamatan` varchar(50) DEFAULT NULL,
  `status` enum('menunggu_desa','revisi_desa','selesai_desa','diteruskan_kecamatan','revisi_kecamatan','selesai_kecamatan') NOT NULL,
  `catatan_revisi` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `desa_id` int(11) UNSIGNED DEFAULT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('operator_desa','admin_kecamatan','superadmin') NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `desa_id`, `nama_lengkap`, `username`, `password`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Operatir Desa Purwareja', 'op_purwareja', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'operator_desa', 1, '2026-12-13 19:16:26', '2026-12-13 19:16:26'),
(2, 2, 'Operator Desa Jangkar Prima', 'op_jangkar_prima', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'operator_desa', 1, '2026-12-13 19:16:26', '2026-12-13 19:16:26'),
(3, NULL, 'Admin Pelayanan Kecamatan', 'admin_kecamatan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin_kecamatan', 1, '2026-12-13 19:16:26', '2026-12-13 19:16:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `desa`
--
ALTER TABLE `desa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `kode_desa` (`kode_desa`);

--
-- Indexes for table `jenis_surat`
--
ALTER TABLE `jenis_surat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `log_status`
--
ALTER TABLE `log_status`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengajuan_id` (`pengajuan_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `desa_id` (`desa_id`,`jenis_surat_id`),
  ADD KEY `jenis_surat_id` (`jenis_surat_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `desa_id` (`desa_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `desa`
--
ALTER TABLE `desa`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jenis_surat`
--
ALTER TABLE `jenis_surat`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `log_status`
--
ALTER TABLE `log_status`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pengajuan`
--
ALTER TABLE `pengajuan`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `log_status`
--
ALTER TABLE `log_status`
  ADD CONSTRAINT `log_status_ibfk_1` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `log_status_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD CONSTRAINT `pengajuan_ibfk_1` FOREIGN KEY (`jenis_surat_id`) REFERENCES `jenis_surat` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pengajuan_ibfk_2` FOREIGN KEY (`desa_id`) REFERENCES `desa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`desa_id`) REFERENCES `desa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
