-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Nov 2025 pada 09.35
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `akademik_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `mahasiswas`
--

CREATE TABLE `mahasiswas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nim` varchar(255) NOT NULL,
  `id_pri` int(11) NOT NULL,
  `id_pro` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `mahasiswas`
--

INSERT INTO `mahasiswas` (`id`, `nim`, `id_pri`, `id_pro`, `created_at`, `updated_at`) VALUES
(1, 'G.231.24.0097', 1, 1, NULL, NULL),
(2, 'G.232.24.0100', 2, 3, NULL, NULL),
(3, 'G.232.24.0101', 3, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_11_21_122704_create_progdis_table', 1),
(6, '2025_11_21_124150_create_pribadis_table', 1),
(7, '2025_11_21_133544_update_table_progdis', 1),
(8, '2025_11_21_133938_update_table_pribadis', 1),
(9, '2025_11_22_044508_create_mahasiswas_table', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pribadis`
--

CREATE TABLE `pribadis` (
  `id_pribadi` bigint(20) UNSIGNED NOT NULL,
  `nik` varchar(255) NOT NULL,
  `nama_mahasiswa` varchar(255) NOT NULL,
  `tempat_lahir` varchar(255) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pribadis`
--

INSERT INTO `pribadis` (`id_pribadi`, `nik`, `nama_mahasiswa`, `tempat_lahir`, `tanggal_lahir`, `created_at`, `updated_at`) VALUES
(1, '3275011204020002', 'Aulia Pasha', 'Jakarta', '2002-04-13', '2025-11-22 20:31:25', '2025-11-22 20:31:53'),
(2, '3374012308990002', 'Fajar Ardiansyah', 'Semarang', '2005-06-06', '2025-11-22 20:32:30', '2025-11-22 20:32:30'),
(3, '3674031505010003', 'Rani Setyawati', 'Demak', '2007-02-12', '2025-11-22 20:33:18', '2025-11-22 20:33:18'),
(4, '3273021103000004', 'Ilham Prasetyo', 'Batang', '2006-09-13', '2025-11-22 20:33:57', '2025-11-22 20:33:57'),
(5, '3578020912010005', 'Dea Permatasari', 'Ungaran', '2004-10-23', '2025-11-22 20:34:29', '2025-11-22 20:34:29'),
(6, '3276022207000006', 'Rizal Septian', 'Bekasi', '2007-05-07', '2025-11-22 20:35:10', '2025-11-22 20:35:10'),
(7, '3379030404980007', 'Melani Putri', 'Bogor', '2006-05-17', '2025-11-22 20:35:49', '2025-11-22 20:35:49'),
(8, '3471022508010008', 'Yoga Pratama', 'Yogyakarta', '2006-08-11', '2025-11-22 20:36:30', '2025-11-22 20:36:30'),
(9, '3672053103000009', 'Sarah Ramadhani', 'Kudus', '2006-09-12', '2025-11-22 20:37:15', '2025-11-22 20:37:15'),
(10, '3375011005990010', 'Andika Firmansyah', 'Solo', '2006-06-08', '2025-11-22 20:37:53', '2025-11-22 20:37:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `progdis`
--

CREATE TABLE `progdis` (
  `id_progdi` bigint(20) UNSIGNED NOT NULL,
  `nm_fakultas` varchar(255) NOT NULL,
  `nm_progdi` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `progdis`
--

INSERT INTO `progdis` (`id_progdi`, `nm_fakultas`, `nm_progdi`, `created_at`, `updated_at`) VALUES
(1, 'Fakultas Teknologi Informasi dan Komunikasi', 'S1 Sistem Informasi', '2025-11-22 20:18:12', '2025-11-22 20:18:20'),
(2, 'Fakultas Teknologi Informasi dan Komunikasi', 'S1 Teknik Informatika', '2025-11-22 20:18:28', '2025-11-22 20:18:28'),
(3, 'Fakultas Hukum', 'S1 Ilmu Hukum', '2025-11-22 20:18:41', '2025-11-22 20:18:41'),
(4, 'Fakultas Ekonomi', 'D3 Manajemen Perusahaan', '2025-11-22 20:19:46', '2025-11-22 20:19:46'),
(5, 'Fakultas Ekonomi', 'S1 Manajemen', '2025-11-22 20:20:01', '2025-11-22 20:20:01'),
(6, 'Fakultas Ekonomi', 'S1 Akuntansi', '2025-11-22 20:20:15', '2025-11-22 20:20:15'),
(7, 'Fakultas Teknik', 'S1 Teknik Sipil', '2025-11-22 20:20:38', '2025-11-22 20:20:38'),
(8, 'Fakultas Teknik', 'S1 Teknik Elektro', '2025-11-22 20:20:54', '2025-11-22 20:20:54'),
(9, 'Fakultas Teknik', 'S1 Perencanaan Wilayah dan Kota', '2025-11-22 20:21:07', '2025-11-22 20:21:07'),
(10, 'Fakultas Teknologi Pertanian', 'Teknologi Hasil Pertanian', '2025-11-22 20:21:31', '2025-11-22 20:21:31'),
(11, 'Fakultas Psikologi', 'S1 Psikologi', '2025-11-22 20:21:48', '2025-11-22 20:21:48'),
(12, 'Fakultas Teknologi Informasi dan Komunikasi', 'S1 Ilmu Komunikasi', '2025-11-22 20:22:04', '2025-11-22 20:22:04'),
(13, 'Fakultas Teknologi Informasi dan Komunikasi', 'S1 Pariwisata', '2025-11-22 20:22:17', '2025-11-22 20:22:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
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
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `mahasiswas`
--
ALTER TABLE `mahasiswas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `pribadis`
--
ALTER TABLE `pribadis`
  ADD PRIMARY KEY (`id_pribadi`);

--
-- Indeks untuk tabel `progdis`
--
ALTER TABLE `progdis`
  ADD PRIMARY KEY (`id_progdi`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `mahasiswas`
--
ALTER TABLE `mahasiswas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pribadis`
--
ALTER TABLE `pribadis`
  MODIFY `id_pribadi` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `progdis`
--
ALTER TABLE `progdis`
  MODIFY `id_progdi` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
