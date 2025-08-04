-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 04, 2025 at 08:29 AM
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
-- Database: `dbpegawai`
--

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
(1, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(2, '2019_08_19_000000_create_failed_jobs_table', 1),
(3, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(4, '2025_08_03_143739_create_unit_kerjas_table', 1),
(5, '2025_08_03_143847_create_users_table', 1),
(6, '2025_08_03_150146_create_permission_tables', 1),
(7, '2025_08_03_152639_create_pegawais_table', 1),
(8, '2025_08_03_213909_add_latihan_jabatan_to_pegawais_table', 1),
(9, '2025_08_03_224010_add_ptk_fields_to_pegawais_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3),
(4, 'App\\Models\\User', 4);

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
-- Table structure for table `pegawais`
--

CREATE TABLE `pegawais` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `tempat_lahir` varchar(255) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `pendidikan_terakhir` varchar(255) DEFAULT NULL,
  `jabatan` varchar(255) NOT NULL,
  `unit_kerja_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('PNS','PPPK','PTK') NOT NULL,
  `nip` varchar(255) DEFAULT NULL,
  `pangkat` varchar(255) DEFAULT NULL,
  `gol_ruang` varchar(255) DEFAULT NULL,
  `tmt_pangkat` date DEFAULT NULL,
  `tmt_gaji_berkala` date DEFAULT NULL,
  `masa_kerja_tahun` int(11) DEFAULT NULL,
  `masa_kerja_bulan` int(11) DEFAULT NULL,
  `latihan_jabatan` varchar(255) DEFAULT NULL,
  `no_urut_sk` varchar(255) DEFAULT NULL,
  `no_hp` varchar(255) DEFAULT NULL,
  `lokasi_kerja` varchar(255) DEFAULT NULL,
  `nik` varchar(255) DEFAULT NULL,
  `npwp` varchar(255) DEFAULT NULL,
  `tmt_awal_bekerja` date DEFAULT NULL,
  `upah` int(11) DEFAULT NULL,
  `nomor_kontrak` varchar(255) DEFAULT NULL,
  `tmt_kontrak_mulai` date DEFAULT NULL,
  `tmt_kontrak_selesai` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pegawais`
--

INSERT INTO `pegawais` (`id`, `nama_lengkap`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `pendidikan_terakhir`, `jabatan`, `unit_kerja_id`, `status`, `nip`, `pangkat`, `gol_ruang`, `tmt_pangkat`, `tmt_gaji_berkala`, `masa_kerja_tahun`, `masa_kerja_bulan`, `latihan_jabatan`, `no_urut_sk`, `no_hp`, `lokasi_kerja`, `nik`, `npwp`, `tmt_awal_bekerja`, `upah`, `nomor_kontrak`, `tmt_kontrak_mulai`, `tmt_kontrak_selesai`, `created_at`, `updated_at`) VALUES
(1, 'AHMAD HUSNA S.STP., MH.', NULL, '1981-09-18', 'L', 'S2', 'KEPALA DINAS', 1, 'PNS', '198109182000121001', 'PEMBINA UTAMA MUDA', 'IV/c', '2024-04-01', '2024-10-01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(2, 'VENI DEVIALESTI S.P., M.M.', NULL, '1974-02-04', 'P', 'S2', 'SEKRETARIS', 1, 'PNS', '197402042000032005', 'PEMBINA TK. I', 'IV/b', '2022-04-01', '2024-03-01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(3, 'Drs. AHMAD SYAIKHON MM.', NULL, '1969-05-04', 'L', 'S2', 'KABID PENGENDALIAN', 1, 'PNS', '196905041990081001', 'PEMBINA', 'IV/a', '2023-04-01', '2023-01-01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(4, 'DENIS ADIWIJAYA S.E.,M.M.', NULL, '1972-04-04', 'L', 'S2', 'KABID PENATAAN', 1, 'PNS', '197204041997031005', 'PEMBINA', 'IV/a', '2024-04-01', '2024-01-01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(5, 'SISWADi S.Sos', NULL, '1972-04-12', 'L', 'S1', 'KABID PENGELOLAAN SAMPAH', 1, 'PNS', '197204121993031005', 'PENATA TK. I', 'III/d', '2021-04-01', '2025-02-01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(6, 'Drs. HENDRAWAN., M.M', NULL, '1967-05-13', 'L', 'S2', 'ANALIS KEBIJAKAN AHLI MUDA', 1, 'PNS', '196705131988011001', 'PEMBINA', 'IV/a', '2019-04-01', '2023-01-01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(7, 'Dra. RITA APRIANA', NULL, '1968-04-24', 'P', 'S1', 'KASUBBAG UMUM & KEPEGAWAIAN', 1, 'PNS', '196804241994032005', 'PENATA TK. I', 'III/d', '2022-04-01', '2023-03-01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(8, 'IIN MUTMAINAH. S.T', NULL, '1979-06-06', 'P', 'S1', 'KASUBBAG KEUANGAN', 1, 'PNS', '197906062006042023', 'PENATA', 'III/c', '2022-04-01', '2022-04-01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(9, 'SUMARDI', NULL, '1970-04-10', 'L', 'SD', 'PELAKSANA', 2, 'PNS', '197004102008011017', 'JURU TINGKAT I', 'I/d', '2022-04-01', '2023-05-01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(10, 'SUYATNO', NULL, '1976-07-11', 'L', 'SD', 'SOPIR TRUK SAMPAH', 2, 'PNS', '197607112009021003', 'JURU TINGKAT I', 'I/d', '2022-10-01', '2024-01-01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(11, 'PURWANTORO', NULL, '1978-09-29', 'L', 'D-1 KOMPUTER', 'Pengadministrasi Umum', 1, 'PTK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KEPEGAWAIAN', '1803174804980002', NULL, '2004-01-01', 2000000, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(12, 'META YULIANI', NULL, '1984-07-15', 'P', 'SMA', 'Pengadministrasi Kebersihan', 1, 'PTK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KEBERSIHAN', '1871055507850005', NULL, '2011-01-01', 2000000, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(13, 'FERDIYANTO', NULL, '1987-09-30', 'L', 'SMA', 'Kernet Truck Sampah', 2, 'PTK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LABUHAN RATU', '1801133009870002', NULL, '2011-09-01', 2000000, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(14, 'IBNU AFFAN', NULL, '1982-06-10', 'L', 'SMP', 'Kernet Truck Sampah', 2, 'PTK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'RAJABASA', '1871061006820012', NULL, '2011-01-01', 2000000, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(15, 'SOLEH', NULL, '1982-12-02', 'L', 'SD', 'Kernet Truck Sampah', 2, 'PTK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KEDATON', '1807020212820002', NULL, '2011-01-01', 2000000, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(16, 'SYAHRONI', NULL, '1990-08-07', 'L', 'TIDAK MEMILIKI IJAZAH', 'Driver Alat Berat', 2, 'PTK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'TPA BAKUNG', '180708900007', NULL, '2023-02-01', 2000000, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(17, 'KISWORO', NULL, '1971-05-16', 'L', 'TIDAK MEMILIKI IJAZAH', 'Driver Alat Berat', 2, 'PTK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'TKT', '1801130101930013', NULL, '2023-02-01', 2000000, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(18, 'MA\'RUF', NULL, '1991-05-03', 'L', 'SMP', 'Penyapu Jalan', 2, 'PTK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'KEDAMAIAN', '1871060305920009', NULL, '2023-09-01', 2000000, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(19, 'SUYATMI', NULL, '1972-04-04', 'P', 'SD', 'Penyapu Jalan', 2, 'PTK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'SUKABUMI', '1871064404720002', NULL, '2011-01-01', 2000000, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(20, 'SUKIRMAN', NULL, '1970-05-15', 'L', 'SD', 'Penyapu Jalan', 2, 'PTK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'SUKARAME', '1871061505700003', NULL, '2011-01-01', 2000000, NULL, NULL, NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(21, 'BUDI SANTOSO, S.Kom', NULL, '1995-01-01', 'L', 'S1', 'Pranata Komputer Ahli Pertama', 1, 'PPPK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1871010101950001', NULL, NULL, 4500000, NULL, '2024-03-01', '2029-02-28', '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(22, 'SITI AMINAH, S.E.', NULL, '1996-02-02', 'P', 'S1', 'Analis Keuangan', 1, 'PPPK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1871020202960002', NULL, NULL, 4500000, NULL, '2024-03-01', '2029-02-28', '2025-08-03 19:30:01', '2025-08-03 19:30:01');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'manage users', 'web', '2025-08-03 19:29:59', '2025-08-03 19:29:59'),
(2, 'manage unit kerja', 'web', '2025-08-03 19:29:59', '2025-08-03 19:29:59'),
(3, 'manage pegawai', 'web', '2025-08-03 19:29:59', '2025-08-03 19:29:59'),
(4, 'view data', 'web', '2025-08-03 19:29:59', '2025-08-03 19:29:59');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'web', '2025-08-03 19:29:59', '2025-08-03 19:29:59'),
(2, 'Admin Dinas', 'web', '2025-08-03 19:29:59', '2025-08-03 19:29:59'),
(3, 'Kepala Dinas', 'web', '2025-08-03 19:29:59', '2025-08-03 19:29:59'),
(4, 'Kabid Kepegawaian', 'web', '2025-08-03 19:29:59', '2025-08-03 19:29:59');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(3, 2),
(4, 1),
(4, 2),
(4, 3),
(4, 4);

-- --------------------------------------------------------

--
-- Table structure for table `unit_kerjas`
--

CREATE TABLE `unit_kerjas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_unit_kerja` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `unit_kerjas`
--

INSERT INTO `unit_kerjas` (`id`, `nama_unit_kerja`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Dinas Lingkungan Hidup Kota Bandar Lampung', 'Unit kerja induk.', '2025-08-03 19:29:59', '2025-08-03 19:29:59'),
(2, 'UPT Pengelolaan Sampah Kecamatan Panjang', 'Unit Pelaksana Teknis di Kecamatan Panjang.', '2025-08-03 19:29:59', '2025-08-03 19:29:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Administrator', 'superadmin', '$2y$12$Y4d/zd1ft6mE42hzGXdkMeO99Zjcb7740YLvZVoj9QAWFWxNNChyy', NULL, '2025-08-03 19:30:00', '2025-08-03 19:30:00'),
(2, 'Admin Dinas DLH', 'admindinas', '$2y$12$j8onnE3CskFhBwo17MgQqe9SQpYExrvWFZuNbeGVVcloTr6vNljwS', NULL, '2025-08-03 19:30:00', '2025-08-03 19:30:00'),
(3, 'Ahmad Husna', 'kepaladinas', '$2y$12$sPctKEmFmSmo7MrVNdu1Z.ibsgTpqNIo6BE4L/9UpPkMJyOxHgZqW', NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01'),
(4, 'Ahmad Syaikhon', 'kabid', '$2y$12$.2LPKEO.o5CZ2fTzquoOauAaovlcdGbnFWsfIhiDGJiLYaDTgliEG', NULL, '2025-08-03 19:30:01', '2025-08-03 19:30:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pegawais`
--
ALTER TABLE `pegawais`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pegawais_nip_unique` (`nip`),
  ADD UNIQUE KEY `pegawais_nik_unique` (`nik`),
  ADD KEY `pegawais_unit_kerja_id_foreign` (`unit_kerja_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `unit_kerjas`
--
ALTER TABLE `unit_kerjas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unit_kerjas_nama_unit_kerja_unique` (`nama_unit_kerja`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pegawais`
--
ALTER TABLE `pegawais`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `unit_kerjas`
--
ALTER TABLE `unit_kerjas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pegawais`
--
ALTER TABLE `pegawais`
  ADD CONSTRAINT `pegawais_unit_kerja_id_foreign` FOREIGN KEY (`unit_kerja_id`) REFERENCES `unit_kerjas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
