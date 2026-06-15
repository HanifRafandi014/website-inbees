-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 15, 2026 at 04:16 AM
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
-- Database: `inbees`
--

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
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `max_participants` int(11) DEFAULT NULL,
  `is_registration_open` tinyint(1) NOT NULL DEFAULT 1,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `slug`, `description`, `thumbnail`, `location`, `start_date`, `end_date`, `max_participants`, `is_registration_open`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 'Webinar \"From Passion To Cuan\" Belajar Bangun Bisnis Dari Nol', 'webinar-from-passion-to-cuan-belajar-bangun-bisnis-dari-nol', 'Webinar “From Passion to Cuan: Belajar Bangun Bisnis dari Hobi” hadir untuk kamu yang ingin memulai bisnis dari passion dan mengembangkannya secara nyata 🚀\r\n\r\nBelajar langsung dari praktisi yang membangun usaha dari hobi hingga mencapai omzet ratusan juta per bulan. Insight aplikatif, relevan, dan bisa langsung kamu terapkan.\r\n\r\n🎙️ Narasumber:\r\n• Yanuar Harry, S.Psi — CEO & Founder Hunay Overland\r\n• Vynno Premana, SE., MM — Ketua Tim Inbees BDI Surabaya\r\n\r\n📅 Jum’at, 13 Februari 2026\r\n⏰ 14.30 WIB – selesai\r\n💻 Via Zoom\r\n🎟️ GRATIS + E-Certificate\r\n⚠️ Kuota terbatas!\r\n\r\n🔗 Daftar sekarang:\r\nhttps://intip.in/WebinarInbees2026\r\n\r\nJangan tunda, ubah passion-mu jadi peluang bisnis mulai hari ini ✨', 'events/LngCxkIGQ4Hgz1sbMyentzmW69xpkqA6Ss1ncjE7.png', 'INBEES Hub, Surabaya', '2026-02-04 14:30:00', '2026-02-04 17:00:00', 1000, 1, 1, '2025-12-05 00:46:43', '2026-06-14 19:00:40'),
(4, 'Webinar \"Tools Sederhana dan Powerful\" Tips Startup Pemula dalam Mengantisipasi Kegagalan Bisnis', 'webinar-tools-sederhana-dan-powerful-tips-startup-pemula-dalam-mengantisipasi-kegagalan-bisnis', '🔥 Udah mulai bangun bisnis dari passion, tapi masih takut gagal?\r\nSetelah webinar “From Passion to Cuan”, sekarang saatnya kamu naik level 🚀\r\nWebinar lanjutan ini akan bahas “Tools Sederhana tapi Powerful” yang bisa bantu kamu mengantisipasi kegagalan bisnis sejak awal karena membangun bisnis itu bukan cuma soal semangat tapi juga strategi 💡\r\n\r\nMelalui Webinar INBEES Vol. 2, kita akan belajar mengenai tools sederhana namun powerful untuk membantu startup pemula mengantisipasi kegagalan bisnis dan memahami langkah awal membangun usaha langsung dari praktisi.\r\n\r\n🎤 Narasumber:\r\nVynno Premana Kusuma, SE, MM — Ketua Tim Inbees BDI Surabaya\r\n\r\n📅 Kamis, 31 Maret 2026\r\n⏰ 13.30 WIB\r\n📍 Zoom Meeting\r\n\r\n✨ Benefit:\r\n✔ E-Certificate\r\n✔ Komunitas & jaringan wirausaha\r\n✔ Insight langsung dari praktisi bisnis\r\n\r\n📲 Daftar sekarang:\r\nhttps://intip.in/WebinarInbees', 'events/mdzcKYpYsoGEaVifn5EyQZOJ76517bQzIOAaNicK.png', 'INBEES Hub, Surabaya', '2026-03-31 13:30:00', '2026-03-31 17:00:00', 1000, 1, 1, '2026-06-14 19:04:15', '2026-06-14 19:07:01'),
(5, 'Webinar Scraping Data \"Market Riset Hack\" Riset dan Inovasi Bisnis Berbasis Data', 'webinar-scraping-data-market-riset-hack-riset-dan-inovasi-bisnis-berbasis-data', 'Tunggu bisnis kamu jalan, tapi… riset dulu 😏🔥\r\n\r\nMasih bingung nentuin produk yang tepat di pasar? Atau takut ide bisnis kamu nggak sesuai kebutuhan market? 🤔\r\nYuk, jangan asal mulai! Saatnya kamu belajar riset pasar biar bisnis kamu lebih terarah 🚀\r\n\r\nLewat webinar “Market Research Hack: Riset dan Inovasi Bisnis Berbasis Data”, kamu bakal dapet insight gimana cara riset pasar yang efektif dan ngolah data jadi peluang bisnis yang tepat sasaran✨\r\n\r\n🎤 Narasumber:\r\nHanif Naufal Rafandi, S.Tr.Kom\r\n\r\n📅 Jumat, 24 April 2026\r\n💻 Online via Zoom\r\n🎟️ GRATIS\r\n⚠️ Kuota terbatas!\r\n\r\n🔗 Daftar sekarang:\r\nhttps://intip.in/WebinarInbeesVol3', 'events/ZztWiGOn7dAMyeDEYt9kazUN1DRvOwZOfjgsNULS.png', 'INBEES Hub, Surabaya', '2026-04-24 14:30:00', '2026-04-24 17:00:00', 1000, 1, 1, '2026-06-14 19:06:36', '2026-06-14 19:06:36');

-- --------------------------------------------------------

--
-- Table structure for table `event_registrations`
--

CREATE TABLE `event_registrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_registrations`
--

INSERT INTO `event_registrations` (`id`, `event_id`, `name`, `email`, `phone`, `institution`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(4, 1, 'Yanuar Hadi Pratama', 'hunay@gmail.com', '083678901267', 'Hunay Overland', 'pending', '', '2026-01-13 18:00:32', '2026-01-13 18:00:32');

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
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `gallery_category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `year` year(4) NOT NULL,
  `event_date` date DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `gallery_category_id`, `title`, `description`, `image`, `year`, `event_date`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 1, 'Workshop Event 1', 'Memorable moments from our Workshop event.', 'galleries/WqZH4Mx3yKMiUx2QXguh8mZ9OOiwHi8Sp7jG6Qi4.jpg', '2025', '2025-12-01', 1, '2025-12-05 00:46:43', '2026-01-13 01:48:13'),
(2, 1, 'Workshop Event 2', 'Memorable moments from our Workshop event.', 'galleries/J1AezFDqGGtQsxzPi87RLsxegin7xFOLF75SLets.jpg', '2025', '2025-12-02', 1, '2025-12-05 00:46:43', '2026-01-13 01:48:47'),
(3, 1, 'Workshop Event 3', 'Memorable moments from our Workshop event.', 'galleries/fB2yzjgzgqRPcRGLkMLh9v1EnBP5cqAGNVXJgqf0.jpg', '2025', '2025-12-03', 1, '2025-12-05 00:46:43', '2026-01-13 01:51:42'),
(4, 1, 'Workshop Event 4', 'Memorable moments from our Workshop event.', 'galleries/ok6KqnSEo0CyY9BhDdzMItDWmNKFGHjlmVEykyKF.jpg', '2025', '2025-12-04', 1, '2025-12-05 00:46:43', '2026-01-13 01:50:31'),
(18, 1, 'Workshop Event 5', 'Memorable moments from our Workshop event.', 'galleries/soWTg5P59XhIqpWU395ormvehp3ZSBtcS3o2larj.jpg', '2025', '2025-12-05', 1, '2026-01-13 01:51:21', '2026-01-13 01:51:21'),
(19, 1, 'Workshop Event 6', 'Memorable moments from our Workshop event.', 'galleries/xdoRBX6c3mNpraSVhBuPXhDJAad8yBQYImC4W0vH.jpg', '2025', '2025-12-06', 1, '2026-01-13 01:52:32', '2026-01-13 01:52:32');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_categories`
--

CREATE TABLE `gallery_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `color` varchar(255) NOT NULL DEFAULT '#FF8C00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery_categories`
--

INSERT INTO `gallery_categories` (`id`, `name`, `slug`, `color`, `created_at`, `updated_at`) VALUES
(1, 'Workshop', 'workshop', '#FF8C00', '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(2, 'Seminar', 'seminar', '#FFD700', '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(3, 'Competition', 'competition', '#1A1A1A', '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(4, 'Networking', 'networking', '#6B6B6B', '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(5, 'Exhibition', 'exhibition', '#FF6B35', '2025-12-05 00:46:43', '2025-12-05 00:46:43');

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
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_05_064352_create_teams_table', 1),
(5, '2025_12_05_064353_create_events_table', 1),
(6, '2025_12_05_064353_create_tenants_table', 1),
(7, '2025_12_05_064354_create_products_table', 1),
(8, '2025_12_05_064356_create_gallery_categories_table', 1),
(9, '2025_12_05_065216_create_event_registrations_table', 1),
(10, '2025_12_05_065322_create_galleries_table', 1),
(11, '2026_01_14_010710_create_testimonials_table', 2);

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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `tenant_id`, `name`, `slug`, `description`, `image`, `price`, `category`, `link`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'TechFlow Solutions Product 1', 'techflow-solutions-product-1', 'High-quality product from TechFlow Solutions designed to meet your needs.', NULL, 383454.00, 'Tech', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(2, 1, 'TechFlow Solutions Product 2', 'techflow-solutions-product-2', 'High-quality product from TechFlow Solutions designed to meet your needs.', NULL, 296723.00, 'Education', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(3, 1, 'TechFlow Solutions Product 3', 'techflow-solutions-product-3', 'High-quality product from TechFlow Solutions designed to meet your needs.', NULL, 83801.00, 'F&B', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(4, 1, 'TechFlow Solutions Product 4', 'techflow-solutions-product-4', 'High-quality product from TechFlow Solutions designed to meet your needs.', NULL, 86591.00, 'Lifestyle', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(5, 2, 'GreenEco Products Product 1', 'greeneco-products-product-1', 'High-quality product from GreenEco Products designed to meet your needs.', NULL, 361396.00, 'Education', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(6, 2, 'GreenEco Products Product 2', 'greeneco-products-product-2', 'High-quality product from GreenEco Products designed to meet your needs.', NULL, 286252.00, 'Tech', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(7, 2, 'GreenEco Products Product 3', 'greeneco-products-product-3', 'High-quality product from GreenEco Products designed to meet your needs.', NULL, 170224.00, 'Lifestyle', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(8, 3, 'EduTech Hub Product 1', 'edutech-hub-product-1', 'High-quality product from EduTech Hub designed to meet your needs.', NULL, 329541.00, 'F&B', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(9, 3, 'EduTech Hub Product 2', 'edutech-hub-product-2', 'High-quality product from EduTech Hub designed to meet your needs.', NULL, 80445.00, 'Tech', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(10, 4, 'FoodieBox Product 1', 'foodiebox-product-1', 'High-quality product from FoodieBox designed to meet your needs.', NULL, 251215.00, 'F&B', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(11, 4, 'FoodieBox Product 2', 'foodiebox-product-2', 'High-quality product from FoodieBox designed to meet your needs.', NULL, 59137.00, 'Tech', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(12, 4, 'FoodieBox Product 3', 'foodiebox-product-3', 'High-quality product from FoodieBox designed to meet your needs.', NULL, 417458.00, 'F&B', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(13, 5, 'FitLife App Product 1', 'fitlife-app-product-1', 'High-quality product from FitLife App designed to meet your needs.', NULL, 209068.00, 'Education', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(14, 5, 'FitLife App Product 2', 'fitlife-app-product-2', 'High-quality product from FitLife App designed to meet your needs.', NULL, 413231.00, 'Lifestyle', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(15, 5, 'FitLife App Product 3', 'fitlife-app-product-3', 'High-quality product from FitLife App designed to meet your needs.', NULL, 449272.00, 'Education', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(16, 5, 'FitLife App Product 4', 'fitlife-app-product-4', 'High-quality product from FitLife App designed to meet your needs.', NULL, 432267.00, 'Lifestyle', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(17, 6, 'ArtisanCraft Marketplace Product 1', 'artisancraft-marketplace-product-1', 'High-quality product from ArtisanCraft Marketplace designed to meet your needs.', NULL, 252542.00, 'Lifestyle', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(18, 6, 'ArtisanCraft Marketplace Product 2', 'artisancraft-marketplace-product-2', 'High-quality product from ArtisanCraft Marketplace designed to meet your needs.', NULL, 279476.00, 'Tech', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(19, 6, 'ArtisanCraft Marketplace Product 3', 'artisancraft-marketplace-product-3', 'High-quality product from ArtisanCraft Marketplace designed to meet your needs.', NULL, 414110.00, 'Education', NULL, 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43');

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
('8ZIGLzfno1DfAlzjaWc4XPug7O9w73zaIuPj18Zc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.122.1 Chrome/142.0.7444.265 Electron/39.8.8 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUERxa3A4QkhqdnA0bEdoNWF6NWdab0psd0EzNnh4UTJhUFZLWDMwWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1781487866),
('RTiC1Gw9wNyMzhG0KDgewwdNJQN92w0kckJ33WlI', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZ3k3S29HNHZGMjhDRFVwR2dGWlhnT3AxTHF2VnJNOW9lUXlkdGJTMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zdG9yYWdlL3RlbmFudHMvUlF6djdwb3NJVnNzTU5GakNRbXlEekgzSVV6NEJ3RDF3U1JBd1Yxai5qcGciO3M6NToicm91dGUiO3M6MTI6InRlbmFudHMuc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1781489701);

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`id`, `name`, `position`, `photo`, `bio`, `email`, `linkedin`, `instagram`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Vynno Premana', 'Team Leader', 'teams/NM4NoxbKC6K1yarX4oyUFFnCpdrFjjMhCbxyMzXQ.jpg', 'Passionate about fostering innovation and supporting startups to achieve their full potential.', 'vynno@inbees.id', NULL, NULL, 1, 1, '2025-12-05 00:46:43', '2026-01-13 00:59:41'),
(2, 'Ina Oktaviani', 'Staff', 'teams/22woBsrsf6IV9VhdjQ5v5oHViUnftK2LCHgnUgX6.jpg', 'Passionate about fostering innovation and supporting startups to achieve their full potential.', 'jane.smith@inbees.id', NULL, NULL, 2, 1, '2025-12-05 00:46:43', '2026-01-13 00:35:35'),
(3, 'Muhamad Muafif', 'Staff', 'teams/yu55cXOBJAsECmispauF8YGH2GKLT1wcjEWbhgMa.jpg', 'Passionate about fostering innovation and supporting startups to achieve their full potential.', 'muafif.almufdi@gmail.com', NULL, NULL, 3, 1, '2025-12-05 00:46:43', '2026-01-13 00:35:54'),
(4, 'Kurnia Dwi', 'Staff', 'teams/E4AJuZXlKyRTRIikxpsoirWKMJt7JnIYxB37KCdk.jpg', 'Passionate about fostering innovation and supporting startups to achieve their full potential.', 'Kurnia@inbees.id', NULL, NULL, 4, 1, '2025-12-05 00:46:43', '2026-01-13 00:40:33'),
(5, 'Mutiara', 'Staff', NULL, 'Passionate about fostering innovation and supporting startups to achieve their full potential.', '-', NULL, NULL, 5, 1, '2026-01-13 07:39:41', '2026-01-13 07:39:41');

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

CREATE TABLE `tenants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `founder_name` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `joined_year` year(4) DEFAULT NULL,
  `status` enum('active','graduated','inactive') NOT NULL DEFAULT 'active',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tenants`
--

INSERT INTO `tenants` (`id`, `name`, `slug`, `description`, `logo`, `founder_name`, `website`, `email`, `phone`, `instagram`, `joined_year`, `status`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 'TechFlow Solutions', 'techflow-solutions', 'Innovative SaaS platform for business automation and workflow management.', NULL, NULL, NULL, NULL, NULL, NULL, '2023', 'active', 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(2, 'GreenEco Products', 'greeneco-products', 'Sustainable and eco-friendly products for everyday use.', NULL, NULL, NULL, NULL, NULL, NULL, '2023', 'active', 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(3, 'EduTech Hub', 'edutech-hub', 'E-learning platform revolutionizing education through technology.', NULL, NULL, NULL, NULL, NULL, NULL, '2024', 'active', 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(4, 'FoodieBox', 'foodiebox', 'Healthy meal subscription service with locally sourced ingredients.', NULL, NULL, NULL, NULL, NULL, NULL, '2024', 'active', 0, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(5, 'FitLife App', 'fitlife-app', 'Personal fitness and wellness tracking application.', NULL, NULL, NULL, NULL, NULL, NULL, '2024', 'graduated', 1, '2025-12-05 00:46:43', '2025-12-12 00:32:34'),
(6, 'ArtisanCraft Marketplace', 'artisancraft-marketplace', 'Online marketplace connecting local artisans with customers worldwide.', NULL, NULL, NULL, NULL, NULL, NULL, '2023', 'active', 1, '2025-12-05 00:46:43', '2025-12-05 00:46:43'),
(7, 'Pop Studio', 'pop-studio', '3D Print and 3D Design', 'tenants/RQzv7posIVssMNFjCQmyDzH3IUz4BwD1wSRAwV1j.jpg', 'Muhammad Raka Wibowo', 'https://www.instagram.com/popstudio.lab/', 'muhammadrakawibowo@gmail.com', '0895403874361', 'popstudio.lab', '2026', 'active', 1, '2026-06-14 19:14:40', '2026-06-14 19:14:40');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_registrations_id` bigint(20) UNSIGNED NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `testimoni` varchar(255) NOT NULL,
  `bintang` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `event_registrations_id`, `photo`, `testimoni`, `bintang`, `created_at`, `updated_at`) VALUES
(2, 4, NULL, 'Selama dibimbing oleh BDI Surabaya, wawasan kami menjadi lebih terbuka dan keterampilan kami juga meningkat. Kami banyak memperoleh manfaat dari BDI Surabaya.', 5, '2026-01-14 01:17:04', '2026-01-14 01:17:04');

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
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin INBEES', 'admin@inbees.id', NULL, '$2y$12$ZAy1WcZBIQe95Tf.ywbEgulv3WjkvkMAhtUr6LMtpJIyxB20tRN6G', NULL, '2025-12-05 00:46:43', '2025-12-05 00:46:43');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `events_slug_unique` (`slug`);

--
-- Indexes for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_registrations_event_id_foreign` (`event_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `galleries_gallery_category_id_foreign` (`gallery_category_id`);

--
-- Indexes for table `gallery_categories`
--
ALTER TABLE `gallery_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gallery_categories_slug_unique` (`slug`);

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
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_tenant_id_foreign` (`tenant_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tenants_slug_unique` (`slug`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `testimonials_event_registrations_id_foreign` (`event_registrations_id`);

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
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `event_registrations`
--
ALTER TABLE `event_registrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `gallery_categories`
--
ALTER TABLE `gallery_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tenants`
--
ALTER TABLE `tenants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD CONSTRAINT `event_registrations_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `galleries`
--
ALTER TABLE `galleries`
  ADD CONSTRAINT `galleries_gallery_category_id_foreign` FOREIGN KEY (`gallery_category_id`) REFERENCES `gallery_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `testimonials_event_registrations_id_foreign` FOREIGN KEY (`event_registrations_id`) REFERENCES `event_registrations` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
