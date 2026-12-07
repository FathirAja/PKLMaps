-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 07, 2026 at 01:16 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.35

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pklmaps`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(7, 'Dinas & Badan Pemerintah', 'Dinas', 'Merupakan instansi pemerintah daerah yang bertugas melaksanakan urusan pemerintahan dan pelayanan publik sesuai kewenangannya. Selama melaksanakan Praktik Kerja Lapangan (PKL)', 1, '2026-11-24 01:00:25', '2026-11-24 01:11:50'),
(8, 'Perusahaan', 'PT', NULL, 1, '2026-11-24 01:01:27', '2026-11-24 01:01:27');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `majors`
--

CREATE TABLE `majors` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `majors`
--

INSERT INTO `majors` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Rekayasa Perangkat Lunak', 'RPL', 'Rekayasa Perangkat Lunak (RPL) adalah bidang studi atau jurusan (umumnya di SMK, dan juga tersedia di jenjang perguruan tinggi) yang mempelajari cara merancang, membangun, menguji, dan memelihara perangkat lunak (software) secara sistematis. Fokus utamanya adalah membuat aplikasi atau sistem yang rapi, fungsional, dan sesuai kebutuhan pengguna.', 1, '2026-11-23 21:00:50', '2026-11-24 00:46:41'),
(2, 'Teknik Komputer dan Jaringan', 'TKJ', 'Teknik Komputer dan Jaringan (TKJ) adalah jurusan Sekolah Menengah Kejuruan (SMK) di bidang Teknologi Informasi dan Komunikasi (TIK) yang fokus pada perakitan perangkat keras, instalasi sistem operasi, serta perancangan dan pengelolaan jaringan komputer. Dalam Kurikulum Merdeka, program ini juga dikenal dengan nama Teknik Jaringan Komputer dan Telekomunikasi (TJKT).', 1, '2026-11-23 21:00:50', '2026-11-24 00:47:14'),
(9, 'Agribisnis Tanaman Pangan dan Hortikultura', 'ATPH', 'ATPH (Agribisnis Tanaman Pangan dan Hortikultura) adalah jurusan di SMK yang berfokus pada penguasaan teknik budidaya tanaman sekaligus pengelolaan bisnis pertanian modern dari hulu ke hilir. Jurusan ini tidak hanya mengajarkan cara bertani secara konvensional, tetapi juga menyiapkan siswa menjadi pelaku agribisnis yang mampu mengelola rantai pasok pangan secara efisien dan menguntungkan.', 1, '2026-11-24 00:46:12', '2026-11-24 00:46:12'),
(10, 'Teknik Audio Video', 'TAV', 'Teknik Audio Video (TAV) adalah program keahlian di Sekolah Menengah Kejuruan (SMK) yang mempelajari teknologi elektronika, sistem suara, dan sistem gambar untuk menangkap, mengolah, mengirim, serta menampilkan sinyal audio dan video. Jurusan ini menekankan praktik langsung dalam merakit, mengoperasikan, merawat, dan memperbaiki perangkat elektronik serta multimedia.', 1, '2026-11-24 00:47:47', '2026-11-24 00:47:47');

-- --------------------------------------------------------

--
-- Table structure for table `major_partner`
--

CREATE TABLE `major_partner` (
  `major_id` bigint UNSIGNED NOT NULL,
  `partner_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `major_partner`
--

INSERT INTO `major_partner` (`major_id`, `partner_id`) VALUES
(1, 14),
(2, 14),
(1, 15),
(2, 15),
(1, 16),
(1, 17),
(2, 17),
(1, 18),
(2, 18),
(1, 19),
(1, 20),
(1, 21);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_24_000001_create_categories_table', 2),
(5, '2026_11_24_000002_create_majors_table', 2),
(6, '2026_11_24_000003_create_partners_table', 2),
(7, '2026_11_24_000004_create_major_partner_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `partners`
--

CREATE TABLE `partners` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `partners`
--

INSERT INTO `partners` (`id`, `category_id`, `name`, `slug`, `description`, `address`, `latitude`, `longitude`, `phone`, `email`, `website`, `logo`, `is_active`, `created_at`, `updated_at`) VALUES
(14, 7, 'DINAS PEMBERDAYAAN MASYARAKAT DESA KAB. MAJALENGKA', 'dinas-pemberdayaan-masyarakat-desa-kab-majalengka', 'Dinas ini membantu Bupati dalam menyusun dan melaksanakan kebijakan daerah di bidang pemerintahan desa serta pemberdayaan masyarakat desa, termasuk pembinaan BUMDes dan evaluasi perkembangan desa. Data publik seperti Alokasi Dana Desa (ADD), bagi hasil pajak/retribusi, dan rekapitulasi evaluasi desa dapat diakses melalui portal Open Data Kabupaten Majalengka.', 'Jl. Ahmad Kusuma No. 58, Cicurug, Kec. Majalengka, Kabupaten Majalengka, Jawa Barat 45411', '-6.8364000', '108.2274000', '+62 233 281608', 'dpmd@majalengkakab.go.id', 'http://dpmd.majalengkakab.go.id/', 'partners/iVbQlAo0HbiZewUfahH0q80XCXbaTp2Kj3MwPi0q.jpg', 1, '2026-11-24 01:17:22', '2026-11-24 01:17:22'),
(15, 7, 'DINAS PARIWISATA KAB. MAJALENGKA', 'dinas-pariwisata-kab-majalengka', 'Dinas Pariwisata dan Kebudayaan Kabupaten Majalengka (Disparbud Majalengka) adalah instansi pemerintah daerah yang mengelola sektor pariwisata, kebudayaan, serta ekonomi kreatif di Kabupaten Majalengka, Jawa Barat.', 'Jl. Raya K H Abdul Halim No.333, Majalengka Wetan, Kec. Majalengka, Kabupaten Majalengka, Jawa Barat 45411', '-6.8355000', '108.2345000', '(0233) 8286543', 'disparbud@majalengkakab.go.id', 'https://disparbud.majalengkakab.go.id/', 'partners/HsjKIT1yiUHlKq2MIjQVWA0ZNl8M6VmnPGW0q5rY.jpg', 1, '2026-11-24 01:35:48', '2026-11-24 01:35:48'),
(16, 7, 'DINAS KOMUNIKASI DAN INFORMASI KAB. MAJALENGKA', 'dinas-komunikasi-dan-informasi-kab-majalengka', 'Dinas Komunikasi dan Informatika Kabupaten Majalengka (Diskominfo) adalah perangkat daerah yang mengelola urusan komunikasi, informatika, dan statistik sektoral di Kabupaten Majalengka.', 'Jl. K.H.Abdul Halim No.97, Majalengka Kulon, Kec. Majalengka, Kabupaten Majalengka, Jawa Barat 45418', '-6.8345100', '108.2258700', '(0233) 8292292', 'diskominfo@majalengkakab.go.id', 'https://diskominfo.majalengkakab.go.id/', 'partners/T5a1tYMAtXDry7N3X1IujWW0sgVeYeYtH6kVMMZU.webp', 1, '2026-11-24 20:31:26', '2026-11-24 20:31:26'),
(17, 7, 'DINAS SOSIAL KAB. MAJALENGKA', 'dinas-sosial-kab-majalengka', 'Dinas Sosial Kabupaten Majalengka adalah perangkat daerah yang menangani urusan pemerintahan di bidang sosial dan kebencanaan di Kabupaten Majalengka.', 'Jl. Raya K.H. Abdul Halim No. 498, Tonjong, Kec. Majalengka, Kabupaten Majalengka, Jawa Barat 45414', '-6.8358000', '108.2163000', '+62 233 281122', 'dinsosmajalengka@gmail.com', 'https://dinsosmajalengka.id/', 'partners/cMoGHzYbxSevPdyU7Ga1oxV7vgimy0FO5RCyUA1x.png', 1, '2026-11-25 00:15:18', '2026-11-25 00:15:56'),
(18, 7, 'DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL KAB. MAJALENGKA', 'dinas-kependudukan-dan-pencatatan-sipil-kab-majalengka', 'Dinas Kependudukan dan Pencatatan Sipil (Disdukcapil) Kabupaten Majalengka adalah unsur pelaksana urusan pemerintahan daerah Tipe A yang bertugas membantu Bupati dalam menyelenggarakan layanan administrasi kependudukan dan pencatatan sipil bagi masyarakat Kabupaten Majalengka.', 'Jl. K.H. Abdul Halim No. 483, Tonjong, Kec. Majalengka, Kabupaten Majalengka, Jawa Barat 45414.', '-6.8351000', '108.2356000', '081111123372', 'disdukcapil@majalengkakab.go.id', 'https://disdukcapil.majalengkakab.go.id/', 'partners/yryozKh7debVC7RSmtygq66dDL9HBE5YYwxx2ktS.png', 1, '2026-11-25 00:23:10', '2026-11-25 00:23:10'),
(19, 7, 'DINAS LINGKUNGAN HIDUP KAB. MAJALENGKA', 'dinas-lingkungan-hidup-kab-majalengka', 'Melaksanakan urusan pemerintahan daerah di bidang lingkungan hidup sesuai kewenangan kabupaten (termasuk tata lingkungan, pengendalian pencemaran, pengelolaan sampah, dan kajian lingkungan).', 'Jl. Gerakan Koperasi No. 38, Majalengka Wetan, Kec. Majalengka, Kabupaten Majalengka, Jawa Barat 45411', '-6.8340000', '108.2276000', '+62 233 281671', 'dlh@majalengkakab.go.id', 'https://lh.majalengkakab.go.id/', 'partners/fj7JqkW3F6UXQyrITRcAocXNWiHAEICLOWROAHg6.png', 1, '2026-11-25 00:28:53', '2026-11-25 00:28:53'),
(20, 7, 'DINAS PEMBERDAYAAN PEREMPUAN, PA & KB MAJALENGKA', 'dinas-pemberdayaan-perempuan-pa-kb-majalengka', 'DP3AKB mempunyai tugas membantu Bupati melaksanakan urusan pemerintahan di bidang pemberdayaan perempuan dan perlindungan anak, serta urusan pemerintahan di bidang pengendalian penduduk dan keluarga berencana.', 'Jl. Jendral Ahmad Yani No. 37, Majalengka Wetan, Kec. Majalengka, Kabupaten Majalengka, Jawa Barat 45411.', '-6.8359900', '108.2323600', '(0233) 283663', 'dp3akbmajalengka17@gmail.com', 'https://dp3akb.majalengkakab.go.id/', 'partners/x0ECA4x16ALsyIMeSPqLf5SYM1AljqXR4oHbxHBb.png', 1, '2026-11-29 21:24:53', '2026-11-29 21:24:53'),
(21, 7, 'DINAS PENDIDIKAN KAB. MAJALENGKA', 'dinas-pendidikan-kab-majalengka', 'Dinas Pendidikan Kabupaten Majalengka adalah Organisasi Perangkat Daerah (OPD) yang menangani layanan dan urusan pendidikan di Kabupaten Majalengka', 'Jl. Raya K.H. Abdul Halim No. 233, Majalengka Kulon, Kec. Majalengka, Kabupaten Majalengka, Jawa Barat', '-6.8345000', '108.2272000', '0821-2932-0393', 'disdik@majalengkakab.go.id', 'https://disdik.majalengkakab.go.id/profile/pejabat', 'partners/Iw8vHUvrnoQd7oW4cTEfZw6rWWggzI6hAjY8FAkG.jpg', 1, '2026-11-29 21:31:54', '2026-11-29 21:31:54');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('61A5zMyKHwlCWzD50TJp8UDNUoIZLjH3tfThSWUd', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoidWVYaDE5N2liazRMZFZFY2dYck1TVDF5cXlhRUVtRzRYM0RNYWpKbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbiI7fX0=', 1795746777),
('Fzr2DGxzsNpIwXHAEpBZNiSO5NqKnLgHMkSdsBui', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.147.0 Chrome/150.0.7871.250 Electron/43.8.9 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMU1Wc21XMm40dmM3Y3BwVkpIVkh4U3ZESUZpVlYzQnRJNlFuUXlpTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795745654),
('Ho1IGAyHwE1nMgHB1JTxzyViFsZbDvcthrpwwM6D', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.148.0 Chrome/150.0.7871.250 Electron/43.8.10 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVDJ6U2VCT0dqREprRklIWUowc0pFMFBkMWtlYVUzdEpqaEVRNGhlMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796012162),
('oZCQwrargvIfaYZBtfbYwRwVDz3Up0NHPgpbD5nM', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoid2E5eVNCN01lVjF6a3hCMHJHSVV6Z0VFRnMzNWxRbVFkb2o3MzJBcSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9tYXAiO3M6NToicm91dGUiO3M6MzoibWFwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiZGM0M2FkOTM1ZGNjY2VhZjVmM2VkNjNiMTczMDE3ZTAwNGY5ZWIwZjJiMzUxZDYxMGE2ZDVlZTUwYzY5MGZjMCI7fQ==', 1796013128),
('q3itarPc10Ae4f0IoTGI7hlyIS3yKIGufpZfIbml', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOWRaV3gyQUhGcVZtY0lJcExpMUlLVUN4YmFVZVpTdUZkckpIWHBCbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTk6Imh0dHA6Ly9wa2xtYXBzLnRlc3QiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795744578),
('xqFxQeyygJY24yhXr2FhZgAo0DkOQUHfAwI9ZWeM', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNHh3QlFDTm1DNUd0ZFhuRjdlek1qeEFpMHdLUjdlVjFRZDJPbjE0ZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTk6Imh0dHA6Ly9wa2xtYXBzLnRlc3QiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1796107228);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@pklmaps.test', NULL, '$2y$12$K8.23dquJF.OFMwgNbRELutgMDWEfH1vvDvYw1OfzHqAIV0upAkZ.', NULL, '2026-11-23 21:00:50', '2026-11-23 21:00:50'),
(2, 'Administrator PKL', 'admin@pklmaps.com', NULL, '$2y$12$srXA5eq0hZgZMRsBzP3JiO/A3I1QOva6FeeRwy7svJmKdMyDIyPze', NULL, '2026-11-23 21:49:52', '2026-11-23 21:49:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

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
-- Indexes for table `majors`
--
ALTER TABLE `majors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `major_partner`
--
ALTER TABLE `major_partner`
  ADD PRIMARY KEY (`major_id`,`partner_id`),
  ADD KEY `major_partner_partner_id_index` (`partner_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `partners`
--
ALTER TABLE `partners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `partners_slug_unique` (`slug`),
  ADD KEY `partners_category_id_foreign` (`category_id`),
  ADD KEY `partners_is_active_index` (`is_active`),
  ADD KEY `partners_latitude_index` (`latitude`),
  ADD KEY `partners_longitude_index` (`longitude`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `majors`
--
ALTER TABLE `majors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `partners`
--
ALTER TABLE `partners`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `major_partner`
--
ALTER TABLE `major_partner`
  ADD CONSTRAINT `major_partner_major_id_foreign` FOREIGN KEY (`major_id`) REFERENCES `majors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `major_partner_partner_id_foreign` FOREIGN KEY (`partner_id`) REFERENCES `partners` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `partners`
--
ALTER TABLE `partners`
  ADD CONSTRAINT `partners_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
