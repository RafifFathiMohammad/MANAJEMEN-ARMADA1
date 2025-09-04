-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 04, 2025 at 05:44 AM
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
-- Database: `db_manajemen`
--

-- --------------------------------------------------------

--
-- Table structure for table `1antrian`
--

CREATE TABLE `1antrian` (
  `id` int(11) NOT NULL,
  `id_p` int(11) NOT NULL,
  `id_k` int(11) NOT NULL,
  `id_jk` int(11) NOT NULL,
  `jma` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1antrian`
--

INSERT INTO `1antrian` (`id`, `id_p`, `id_k`, `id_jk`, `jma`) VALUES
(1, 1, 1, 1, '2025-08-06 08:37:05');

-- --------------------------------------------------------

--
-- Table structure for table `1bb`
--

CREATE TABLE `1bb` (
  `id` int(11) NOT NULL,
  `id_k` int(11) NOT NULL,
  `bbsebelum` varchar(200) NOT NULL,
  `pengisian` varchar(200) NOT NULL,
  `bbsesudah` varchar(200) NOT NULL,
  `id_tbb` int(11) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1bb`
--

INSERT INTO `1bb` (`id`, `id_k`, `bbsebelum`, `pengisian`, `bbsesudah`, `id_tbb`, `tanggal`) VALUES
(1, 1, '8.4l', '16.7l', '12.4l', 1, '2025-01-22');

-- --------------------------------------------------------

--
-- Table structure for table `1dealer`
--

CREATE TABLE `1dealer` (
  `id` int(11) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `area` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1dealer`
--

INSERT INTO `1dealer` (`id`, `nama`, `area`) VALUES
(1, 'Astra Motor Samarinda', '-');

-- --------------------------------------------------------

--
-- Table structure for table `1dkendaraan`
--

CREATE TABLE `1dkendaraan` (
  `id` int(11) NOT NULL,
  `id_p` int(11) NOT NULL,
  `plat_nomor` varchar(200) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `jenis` varchar(200) NOT NULL,
  `ramp` varchar(200) NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `dimensi_truck` varchar(200) NOT NULL,
  `status_ODOL` varchar(200) NOT NULL,
  `tahun_produksi` int(11) NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1dkendaraan`
--

INSERT INTO `1dkendaraan` (`id`, `id_p`, `plat_nomor`, `nama`, `jenis`, `ramp`, `kapasitas`, `dimensi_truck`, `status_ODOL`, `tahun_produksi`, `keterangan`) VALUES
(1, 1, 'W 5678 YZ', 'Built Up Palletize (BUM) - 43 CBM / 13000 KG', 'Mobil Besar', 'Tidak Ada', 10, '0X0X0X0', '0X0X0X0', 2019, '--');

-- --------------------------------------------------------

--
-- Table structure for table `1dlokasi`
--

CREATE TABLE `1dlokasi` (
  `id` int(11) NOT NULL,
  `id_k` int(11) NOT NULL,
  `lokasi_terakhir` varchar(200) NOT NULL,
  `lokasi_saat_ini` varchar(200) NOT NULL,
  `tanggal` date NOT NULL,
  `alamat` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1dlokasi`
--

INSERT INTO `1dlokasi` (`id`, `id_k`, `lokasi_terakhir`, `lokasi_saat_ini`, `tanggal`, `alamat`) VALUES
(1, 1, '34.05223, -118.24368', '52.52001, 13.40495', '2025-01-22', 'Jl. Bunga No. 321, Kel. Dahlia, Kec. Anggrek, 56789');

-- --------------------------------------------------------

--
-- Table structure for table `1dpersonel`
--

CREATE TABLE `1dpersonel` (
  `id` int(11) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `id_p` int(11) NOT NULL,
  `posisi` varchar(200) NOT NULL,
  `dealer` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1dpersonel`
--

INSERT INTO `1dpersonel` (`id`, `nama`, `id_p`, `posisi`, `dealer`, `email`) VALUES
(1, 'Christina Susanti', 1, 'Posisi', 'Dealer', 'vuhaithuongnute@gmail.com'),
(6, 'Alex', 1, 'Posisi', 'Dealer', 'Alex@gmai.com');

-- --------------------------------------------------------

--
-- Table structure for table `1dservice`
--

CREATE TABLE `1dservice` (
  `id` int(11) NOT NULL,
  `id_k` int(11) NOT NULL,
  `Sebelum_Perbaikan` varchar(200) NOT NULL,
  `Kerusakan` varchar(200) NOT NULL,
  `Sesudah_Perbaikan` varchar(200) NOT NULL,
  `id_tbb` int(11) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1dservice`
--

INSERT INTO `1dservice` (`id`, `id_k`, `Sebelum_Perbaikan`, `Kerusakan`, `Sesudah_Perbaikan`, `id_tbb`, `tanggal`) VALUES
(1, 1, 'kaca tidak rusak', 'kaca pecah', 'kaca di perbaiki', 1, '2025-02-25');

-- --------------------------------------------------------

--
-- Table structure for table `1jadwal`
--

CREATE TABLE `1jadwal` (
  `id` int(11) NOT NULL,
  `id_j` int(11) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1jadwal`
--

INSERT INTO `1jadwal` (`id`, `id_j`, `tanggal`) VALUES
(1, 1, '2025-08-21');

-- --------------------------------------------------------

--
-- Table structure for table `1jenis`
--

CREATE TABLE `1jenis` (
  `id` int(11) NOT NULL,
  `jenis_kendaraan` varchar(200) NOT NULL,
  `tipe_kendaraan` varchar(200) NOT NULL,
  `kode_motor` varchar(200) NOT NULL,
  `kode_warna` varchar(200) NOT NULL,
  `kode_mesin` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1jenis`
--

INSERT INTO `1jenis` (`id`, `jenis_kendaraan`, `tipe_kendaraan`, `kode_motor`, `kode_warna`, `kode_mesin`) VALUES
(1, 'Chevrolet', 'Truck', 'Beat Street', 'SV', 'JM892323232323');

-- --------------------------------------------------------

--
-- Table structure for table `1kesiapan`
--

CREATE TABLE `1kesiapan` (
  `id` int(11) NOT NULL,
  `id_k` int(11) NOT NULL,
  `id_jk` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1kesiapan`
--

INSERT INTO `1kesiapan` (`id`, `id_k`, `id_jk`) VALUES
(1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `1lbahan_bakar`
--

CREATE TABLE `1lbahan_bakar` (
  `id` int(11) NOT NULL,
  `id_bahan_bakar` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1lbahan_bakar`
--

INSERT INTO `1lbahan_bakar` (`id`, `id_bahan_bakar`) VALUES
(1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `1lkendaraan`
--

CREATE TABLE `1lkendaraan` (
  `id` int(11) NOT NULL,
  `id_kendaraan` int(11) NOT NULL,
  `id_dealer` int(11) NOT NULL,
  `id_perusahaan` int(11) NOT NULL,
  `id_jk` int(11) NOT NULL,
  `keluar_gudang` date NOT NULL,
  `sampai_dealer` date NOT NULL,
  `total_leadtime_per_hari` time NOT NULL,
  `total_leadtime_per_jam` time NOT NULL,
  `hari` varchar(200) NOT NULL,
  `jam` time NOT NULL,
  `defect` int(11) NOT NULL,
  `status_leadtime` varchar(200) NOT NULL,
  `status_defect` varchar(200) NOT NULL,
  `area_bagian_defect` varchar(200) NOT NULL,
  `penilaian` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1lkendaraan`
--

INSERT INTO `1lkendaraan` (`id`, `id_kendaraan`, `id_dealer`, `id_perusahaan`, `id_jk`, `keluar_gudang`, `sampai_dealer`, `total_leadtime_per_hari`, `total_leadtime_per_jam`, `hari`, `jam`, `defect`, `status_leadtime`, `status_defect`, `area_bagian_defect`, `penilaian`) VALUES
(1, 1, 1, 1, 1, '2024-12-12', '2024-12-20', '05:40:00', '05:40:00', '2 Hari', '05:40:00', 0, 'ok', 'ok', 'ok', 'ok');

-- --------------------------------------------------------

--
-- Table structure for table `1llokasi`
--

CREATE TABLE `1llokasi` (
  `id` int(11) NOT NULL,
  `id_lokasi` int(11) NOT NULL,
  `id_perusahaan` int(11) NOT NULL,
  `kode_area` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1llokasi`
--

INSERT INTO `1llokasi` (`id`, `id_lokasi`, `id_perusahaan`, `kode_area`) VALUES
(1, 1, 1, 'SMR-12');

-- --------------------------------------------------------

--
-- Table structure for table `1lpersonel`
--

CREATE TABLE `1lpersonel` (
  `id` int(11) NOT NULL,
  `id_s` int(11) NOT NULL,
  `total_unit_diangkut` int(11) NOT NULL,
  `jumlah_defect` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1lpersonel`
--

INSERT INTO `1lpersonel` (`id`, `id_s`, `total_unit_diangkut`, `jumlah_defect`) VALUES
(1, 1, 883, 1);

-- --------------------------------------------------------

--
-- Table structure for table `1lservice`
--

CREATE TABLE `1lservice` (
  `id` int(11) NOT NULL,
  `id_service` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1lservice`
--

INSERT INTO `1lservice` (`id`, `id_service`) VALUES
(1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `1perusahaan`
--

CREATE TABLE `1perusahaan` (
  `id` int(11) NOT NULL,
  `perusahaan` varchar(200) NOT NULL,
  `alamat` varchar(200) NOT NULL,
  `no_hp` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1perusahaan`
--

INSERT INTO `1perusahaan` (`id`, `perusahaan`, `alamat`, `no_hp`) VALUES
(1, 'CV Suartini Tbk', 'Kota Samarinda', '0890-5678-9808'),
(2, 'PD Yolanda Iswahyudi', 'Kota Jembayan', '0877-9087-6754');

-- --------------------------------------------------------

--
-- Table structure for table `1tbb`
--

CREATE TABLE `1tbb` (
  `id` int(11) NOT NULL,
  `tbb` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1tbb`
--

INSERT INTO `1tbb` (`id`, `tbb`) VALUES
(1, 'Diesel');

-- --------------------------------------------------------

--
-- Table structure for table `1user`
--

CREATE TABLE `1user` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `role` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `1user`
--

INSERT INTO `1user` (`id`, `name`, `role`, `password`, `email`) VALUES
(1, 'admin', 'admin', '$2y$12$vplpEa32Gq6JY10FKX9l8eVma3WY9ft78H1n0I75GJh8LxmNCYOba', 'admin@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('FmgfrjEV0E3q35Xt6NUt8P6KPu0TvCE8PaWL5jOd', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 OPR/120.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoickFuQ1h4Tm5acVc4cUNYdWRZTG96RmUwazdGSjlCdUk1QzVhZW5lZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sYXBvcmFuX2tlbmRhcmFhbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1756947489),
('MnZy6FeFLMiFeUhna9s1ymjkPitg81ve7yyAyoJr', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 OPR/120.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYVZCeHVLcWJpb2V2OU5JQjVhOUJtS21NUDBnaG5hZUhIb3BRMWRBUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zY2FuIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1756801872);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `1antrian`
--
ALTER TABLE `1antrian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_k` (`id_k`),
  ADD KEY `id_jk` (`id_jk`),
  ADD KEY `id_p` (`id_p`) USING BTREE;

--
-- Indexes for table `1bb`
--
ALTER TABLE `1bb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tbb` (`id_tbb`) USING BTREE,
  ADD KEY `id_k` (`id_k`);

--
-- Indexes for table `1dealer`
--
ALTER TABLE `1dealer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `1dkendaraan`
--
ALTER TABLE `1dkendaraan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_p` (`id_p`);

--
-- Indexes for table `1dlokasi`
--
ALTER TABLE `1dlokasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_a` (`id_k`);

--
-- Indexes for table `1dpersonel`
--
ALTER TABLE `1dpersonel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_p` (`id_p`);

--
-- Indexes for table `1dservice`
--
ALTER TABLE `1dservice`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tbb` (`id_tbb`),
  ADD KEY `id_k` (`id_k`);

--
-- Indexes for table `1jadwal`
--
ALTER TABLE `1jadwal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_j` (`id_j`);

--
-- Indexes for table `1jenis`
--
ALTER TABLE `1jenis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `1kesiapan`
--
ALTER TABLE `1kesiapan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_k` (`id_k`),
  ADD KEY `id_jk` (`id_jk`);

--
-- Indexes for table `1lbahan_bakar`
--
ALTER TABLE `1lbahan_bakar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_bahan_bakar` (`id_bahan_bakar`);

--
-- Indexes for table `1lkendaraan`
--
ALTER TABLE `1lkendaraan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_jk` (`id_jk`),
  ADD KEY `id_perusahaan` (`id_perusahaan`),
  ADD KEY `id_kendaraan` (`id_kendaraan`),
  ADD KEY `id_dealer` (`id_dealer`);

--
-- Indexes for table `1llokasi`
--
ALTER TABLE `1llokasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_lokasi` (`id_lokasi`),
  ADD KEY `id_perusahaan` (`id_perusahaan`) USING BTREE;

--
-- Indexes for table `1lpersonel`
--
ALTER TABLE `1lpersonel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_s` (`id_s`);

--
-- Indexes for table `1lservice`
--
ALTER TABLE `1lservice`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_service` (`id_service`);

--
-- Indexes for table `1perusahaan`
--
ALTER TABLE `1perusahaan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `1tbb`
--
ALTER TABLE `1tbb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `1user`
--
ALTER TABLE `1user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `1antrian`
--
ALTER TABLE `1antrian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `1bb`
--
ALTER TABLE `1bb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `1dealer`
--
ALTER TABLE `1dealer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `1dkendaraan`
--
ALTER TABLE `1dkendaraan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `1dlokasi`
--
ALTER TABLE `1dlokasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `1dpersonel`
--
ALTER TABLE `1dpersonel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `1dservice`
--
ALTER TABLE `1dservice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `1jadwal`
--
ALTER TABLE `1jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `1jenis`
--
ALTER TABLE `1jenis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `1kesiapan`
--
ALTER TABLE `1kesiapan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `1lbahan_bakar`
--
ALTER TABLE `1lbahan_bakar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `1llokasi`
--
ALTER TABLE `1llokasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `1lpersonel`
--
ALTER TABLE `1lpersonel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `1lservice`
--
ALTER TABLE `1lservice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `1tbb`
--
ALTER TABLE `1tbb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `1user`
--
ALTER TABLE `1user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `1antrian`
--
ALTER TABLE `1antrian`
  ADD CONSTRAINT `1antrian_ibfk_2` FOREIGN KEY (`id_k`) REFERENCES `1dkendaraan` (`id`),
  ADD CONSTRAINT `1antrian_ibfk_3` FOREIGN KEY (`id_jk`) REFERENCES `1jenis` (`id`),
  ADD CONSTRAINT `1antrian_ibfk_4` FOREIGN KEY (`id_p`) REFERENCES `1dpersonel` (`id`);

--
-- Constraints for table `1bb`
--
ALTER TABLE `1bb`
  ADD CONSTRAINT `1bb_ibfk_2` FOREIGN KEY (`id_tbb`) REFERENCES `1tbb` (`id`),
  ADD CONSTRAINT `1bb_ibfk_3` FOREIGN KEY (`id_k`) REFERENCES `1dkendaraan` (`id`);

--
-- Constraints for table `1dkendaraan`
--
ALTER TABLE `1dkendaraan`
  ADD CONSTRAINT `1dkendaraan_ibfk_1` FOREIGN KEY (`id_p`) REFERENCES `1perusahaan` (`id`);

--
-- Constraints for table `1dlokasi`
--
ALTER TABLE `1dlokasi`
  ADD CONSTRAINT `1dlokasi_ibfk_1` FOREIGN KEY (`id_k`) REFERENCES `1dkendaraan` (`id`);

--
-- Constraints for table `1dpersonel`
--
ALTER TABLE `1dpersonel`
  ADD CONSTRAINT `1dpersonel_ibfk_1` FOREIGN KEY (`id_p`) REFERENCES `1perusahaan` (`id`);

--
-- Constraints for table `1dservice`
--
ALTER TABLE `1dservice`
  ADD CONSTRAINT `1dservice_ibfk_1` FOREIGN KEY (`id_tbb`) REFERENCES `1tbb` (`id`),
  ADD CONSTRAINT `1dservice_ibfk_2` FOREIGN KEY (`id_k`) REFERENCES `1dkendaraan` (`id`);

--
-- Constraints for table `1jadwal`
--
ALTER TABLE `1jadwal`
  ADD CONSTRAINT `1jadwal_ibfk_1` FOREIGN KEY (`id_j`) REFERENCES `1dealer` (`id`);

--
-- Constraints for table `1kesiapan`
--
ALTER TABLE `1kesiapan`
  ADD CONSTRAINT `1kesiapan_ibfk_1` FOREIGN KEY (`id_jk`) REFERENCES `1jenis` (`id`),
  ADD CONSTRAINT `1kesiapan_ibfk_2` FOREIGN KEY (`id_k`) REFERENCES `1dkendaraan` (`id`);

--
-- Constraints for table `1lbahan_bakar`
--
ALTER TABLE `1lbahan_bakar`
  ADD CONSTRAINT `1lbahan_bakar_ibfk_1` FOREIGN KEY (`id_bahan_bakar`) REFERENCES `1bb` (`id`);

--
-- Constraints for table `1lkendaraan`
--
ALTER TABLE `1lkendaraan`
  ADD CONSTRAINT `1lkendaraan_ibfk_1` FOREIGN KEY (`id_kendaraan`) REFERENCES `1dkendaraan` (`id`),
  ADD CONSTRAINT `1lkendaraan_ibfk_2` FOREIGN KEY (`id_jk`) REFERENCES `1jenis` (`id`),
  ADD CONSTRAINT `1lkendaraan_ibfk_3` FOREIGN KEY (`id_jk`) REFERENCES `1jenis` (`id`),
  ADD CONSTRAINT `1lkendaraan_ibfk_4` FOREIGN KEY (`id_perusahaan`) REFERENCES `1perusahaan` (`id`),
  ADD CONSTRAINT `1lkendaraan_ibfk_5` FOREIGN KEY (`id_dealer`) REFERENCES `1dealer` (`id`);

--
-- Constraints for table `1llokasi`
--
ALTER TABLE `1llokasi`
  ADD CONSTRAINT `1llokasi_ibfk_1` FOREIGN KEY (`id_lokasi`) REFERENCES `1dlokasi` (`id`),
  ADD CONSTRAINT `1llokasi_ibfk_2` FOREIGN KEY (`id_perusahaan`) REFERENCES `1perusahaan` (`id`);

--
-- Constraints for table `1lpersonel`
--
ALTER TABLE `1lpersonel`
  ADD CONSTRAINT `1lpersonel_ibfk_1` FOREIGN KEY (`id_s`) REFERENCES `1antrian` (`id`);

--
-- Constraints for table `1lservice`
--
ALTER TABLE `1lservice`
  ADD CONSTRAINT `1lservice_ibfk_1` FOREIGN KEY (`id_service`) REFERENCES `1dservice` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
