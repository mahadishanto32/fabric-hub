-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 12:46 PM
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
-- Database: `pc_fabric_hub`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(20) NOT NULL,
  `subject_type` varchar(100) NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `subject_label` varchar(255) DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `subject_type`, `subject_id`, `subject_label`, `properties`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 1, 'created', 'App\\Models\\Category', 1, 'Polyester', NULL, '127.0.0.1', '2026-12-06 22:34:14', '2026-12-06 22:34:14'),
(2, 1, 'created', 'App\\Models\\Category', 2, 'Cotton', NULL, '127.0.0.1', '2026-12-06 22:35:37', '2026-12-06 22:35:37'),
(3, 1, 'created', 'App\\Models\\Category', 3, 'Mesh', NULL, '127.0.0.1', '2026-12-06 22:36:35', '2026-12-06 22:36:35'),
(4, 1, 'created', 'App\\Models\\Category', 4, 'Jacquard', NULL, '127.0.0.1', '2026-12-06 22:40:16', '2026-12-06 22:40:16');

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` enum('select','text','number') NOT NULL DEFAULT 'select',
  `is_variant` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attributes`
--

INSERT INTO `attributes` (`id`, `name`, `slug`, `type`, `is_variant`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Colour', 'colour', 'text', 1, 1, '2026-12-06 22:49:58', '2026-12-06 22:50:52'),
(2, 'GSM', 'gsm', 'text', 1, 2, '2026-12-06 22:50:45', '2026-12-06 22:50:45'),
(3, 'LOT', 'lot', 'text', 1, 3, '2026-12-06 22:51:05', '2026-12-06 22:51:05');

-- --------------------------------------------------------

--
-- Table structure for table `attribute_options`
--

CREATE TABLE `attribute_options` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attribute_id` bigint(20) UNSIGNED NOT NULL,
  `value` varchar(255) NOT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attribute_options`
--

INSERT INTO `attribute_options` (`id`, `attribute_id`, `value`, `meta`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Red', '{\"hex\":\"#ff0000\"}', 1, '2026-12-06 22:54:24', '2026-12-06 22:54:24'),
(2, 1, 'Black', '{\"hex\":\"#000000\"}', 2, '2026-12-06 23:06:07', '2026-12-06 23:06:29'),
(3, 1, 'White', '{\"hex\":\"#ffffff\"}', 3, '2026-12-06 23:06:58', '2026-12-06 23:06:58'),
(4, 1, 'Blue', '{\"hex\":\"#0011ff\"}', 4, '2026-12-06 23:08:42', '2026-12-06 23:08:42'),
(5, 2, '120 (±5%)', NULL, 101, '2026-12-06 23:10:03', '2026-12-06 23:10:09'),
(6, 2, '140 (±5%)', NULL, 102, '2026-12-06 23:10:19', '2026-12-06 23:10:53'),
(7, 2, '150 (±5%)', NULL, 103, '2026-12-06 23:10:32', '2026-12-06 23:10:32'),
(8, 2, '160 (±5%)', NULL, 104, '2026-12-06 23:11:44', '2026-12-06 23:11:44'),
(9, 2, '170 (±5%)', NULL, 105, '2026-12-06 23:12:09', '2026-12-06 23:12:09'),
(10, 2, '180 (±5%)', NULL, 106, '2026-12-06 23:13:55', '2026-12-06 23:13:55'),
(11, 2, '200 (±5%)', NULL, 107, '2026-12-06 23:14:17', '2026-12-06 23:14:17'),
(12, 2, '220 (±5%)', NULL, 108, '2026-12-06 23:14:31', '2026-12-06 23:14:31'),
(13, 2, '240 (±5%)', NULL, 109, '2026-12-06 23:15:26', '2026-12-06 23:24:49'),
(14, 2, '260 (±5%)', NULL, 110, '2026-12-06 23:15:39', '2026-12-06 23:24:57'),
(15, 2, '280 (±5%)', NULL, 111, '2026-12-06 23:15:49', '2026-12-06 23:25:04'),
(16, 2, '300 (±5%)', NULL, 112, '2026-12-06 23:17:08', '2026-12-06 23:25:09'),
(17, 2, '320 (±5%)', NULL, 113, '2026-12-06 23:24:28', '2026-12-06 23:25:15'),
(18, 2, '340 (±5%)', NULL, 114, '2026-12-06 23:25:26', '2026-12-06 23:25:26'),
(19, 2, '350 (±5%)', NULL, 115, '2026-12-06 23:25:44', '2026-12-06 23:25:44');

-- --------------------------------------------------------

--
-- Table structure for table `attribute_option_product_variants`
--

CREATE TABLE `attribute_option_product_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_variant_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_option_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attribute_option_product_variants`
--

INSERT INTO `attribute_option_product_variants` (`id`, `product_variant_id`, `attribute_option_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(2, 1, 8, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(3, 2, 1, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(4, 2, 9, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(5, 3, 1, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(6, 3, 10, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(7, 4, 2, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(8, 4, 8, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(9, 5, 2, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(10, 5, 9, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(11, 6, 2, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(12, 6, 10, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(13, 7, 1, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(14, 7, 8, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(15, 8, 1, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(16, 8, 9, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(17, 9, 1, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(18, 9, 10, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(19, 10, 2, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(20, 10, 8, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(21, 11, 2, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(22, 11, 9, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(23, 12, 2, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(24, 12, 10, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(25, 13, 1, '2026-12-07 03:04:17', '2026-12-07 03:04:17'),
(26, 13, 8, '2026-12-07 03:04:17', '2026-12-07 03:04:17'),
(27, 14, 1, '2026-12-07 03:04:17', '2026-12-07 03:04:17'),
(28, 14, 9, '2026-12-07 03:04:17', '2026-12-07 03:04:17'),
(29, 15, 1, '2026-12-07 03:04:17', '2026-12-07 03:04:17'),
(30, 15, 10, '2026-12-07 03:04:17', '2026-12-07 03:04:17'),
(31, 16, 1, '2026-12-07 03:07:28', '2026-12-07 03:07:28'),
(32, 16, 8, '2026-12-07 03:07:28', '2026-12-07 03:07:28'),
(33, 17, 1, '2026-12-07 03:07:28', '2026-12-07 03:07:28'),
(34, 17, 9, '2026-12-07 03:07:28', '2026-12-07 03:07:28'),
(35, 18, 1, '2026-12-07 03:07:28', '2026-12-07 03:07:28'),
(36, 18, 10, '2026-12-07 03:07:28', '2026-12-07 03:07:28'),
(37, 19, 2, '2026-12-07 03:07:28', '2026-12-07 03:07:28'),
(38, 19, 8, '2026-12-07 03:07:28', '2026-12-07 03:07:28'),
(39, 20, 2, '2026-12-07 03:07:28', '2026-12-07 03:07:28'),
(40, 20, 9, '2026-12-07 03:07:28', '2026-12-07 03:07:28'),
(41, 21, 2, '2026-12-07 03:07:28', '2026-12-07 03:07:28'),
(42, 21, 10, '2026-12-07 03:07:28', '2026-12-07 03:07:28');

-- --------------------------------------------------------

--
-- Table structure for table `attribute_products`
--

CREATE TABLE `attribute_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attribute_products`
--

INSERT INTO `attribute_products` (`id`, `product_id`, `attribute_id`, `created_at`, `updated_at`) VALUES
(7, 4, 1, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(8, 4, 2, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(9, 5, 1, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(10, 5, 2, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(11, 6, 1, '2026-12-07 03:04:17', '2026-12-07 03:04:17'),
(12, 6, 2, '2026-12-07 03:04:17', '2026-12-07 03:04:17'),
(13, 7, 1, '2026-12-07 03:07:28', '2026-12-07 03:07:28'),
(14, 7, 2, '2026-12-07 03:07:28', '2026-12-07 03:07:28');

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
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_variant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `line_total` decimal(10,2) NOT NULL,
  `item_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`item_details`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `image` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `active`, `created_at`, `updated_at`, `image`) VALUES
(1, 'Polyester', 'polyester', NULL, 1, '2026-12-06 22:34:14', '2026-12-06 22:34:14', 1),
(2, 'Cotton', 'cotton', NULL, 1, '2026-12-06 22:35:37', '2026-12-06 22:35:37', 2),
(3, 'Mesh', 'mesh', NULL, 1, '2026-12-06 22:36:35', '2026-12-06 22:36:35', 3),
(4, 'Jacquard', 'jacquard', NULL, 1, '2026-12-06 22:40:16', '2026-12-06 22:40:16', 4);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `file_managers`
--

CREATE TABLE `file_managers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `file_original_name` varchar(255) NOT NULL,
  `media_path` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `file_size` bigint(20) UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Size in bytes',
  `file_extension` varchar(20) NOT NULL,
  `type` enum('image','video','document') NOT NULL,
  `storage_type` enum('local','server') NOT NULL DEFAULT 'local',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `last_updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `file_managers`
--

INSERT INTO `file_managers` (`id`, `file_original_name`, `media_path`, `alt_text`, `file_size`, `file_extension`, `type`, `storage_type`, `created_by`, `last_updated_by`, `created_at`, `updated_at`) VALUES
(1, 'polyester-fabric-3-1024x683.jpg', 'uploads/file-managers/QF7WqZ6mrF8l3FvPv0H0.jpg', NULL, 131822, 'jpg', 'image', 'local', 1, 1, '2026-12-06 22:34:14', '2026-12-06 22:34:14'),
(2, 'cotton.webp', 'uploads/file-managers/4htCJS68sFSYqHV3RJ2G.webp', NULL, 104574, 'webp', 'image', 'local', 1, 1, '2026-12-06 22:35:37', '2026-12-06 22:35:37'),
(3, '2023-03-13-640ecfba873f8.jpeg', 'uploads/file-managers/L1Myp10x2zr77Uf7LRXn.jpeg', NULL, 58497, 'jpeg', 'image', 'local', 1, 1, '2026-12-06 22:36:35', '2026-12-06 22:36:35'),
(4, 'leaf-jequard-1784031745-0.webp', 'uploads/file-managers/af077f3d-1526-4893-8f1a-13b7f4f796d5.webp', 'leaf-jequard-1784031745-0.webp', 110906, 'webp', 'image', 'local', 1, 1, '2026-12-06 22:40:12', '2026-12-06 22:40:12'),
(9, '4108Mk8jp-L.jpg', 'uploads/file-managers/4108mk8jp-l-HhJ3AuxP.jpg', 'Plain Polyester', 22237, 'jpg', 'image', 'local', 1, 1, '2026-12-07 00:11:01', '2026-12-07 00:11:01'),
(10, 'maxresdefault.jpg', 'uploads/file-managers/maxresdefault-B1MJcjCR.jpg', 'Pk Polyester', 126799, 'jpg', 'image', 'local', 1, 1, '2026-12-07 03:00:18', '2026-12-07 03:00:18'),
(11, 'images.jpeg', 'uploads/file-managers/images-FdXkB76q.jpg', 'Mesh (Chinigura)', 25700, 'jpg', 'image', 'local', 1, 1, '2026-12-07 03:04:17', '2026-12-07 03:04:17'),
(12, 'Screenshot_1.png', 'uploads/file-managers/screenshot-1-iM0yIx7n.png', 'Leaf Jacquard', 75127, 'png', 'image', 'local', 1, 1, '2026-12-07 03:07:28', '2026-12-07 03:07:28'),
(13, '1.png', 'uploads/file-managers/4030e59c-d948-4844-bf1e-76bb9a8f5406.png', '1.png', 1668643, 'png', 'image', 'local', 1, 1, '2026-12-09 05:14:26', '2026-12-09 05:14:26'),
(14, '2.png', 'uploads/file-managers/905fc001-286e-457f-a090-e8156c0f114b.png', '2.png', 1687776, 'png', 'image', 'local', 1, 1, '2026-12-09 05:15:34', '2026-12-09 05:15:34'),
(15, '3.png', 'uploads/file-managers/43055c0a-faa1-4f80-8983-50d6cce006ac.png', '3.png', 3691811, 'png', 'image', 'local', 1, 1, '2026-12-09 05:16:08', '2026-12-09 05:16:08'),
(16, '1.png', 'uploads/file-managers/1-FfMwUce1.png', NULL, 1749677, 'png', 'image', 'local', 1, 1, '2026-12-09 22:44:35', '2026-12-09 22:44:35'),
(17, '2.png', 'uploads/file-managers/2-3QMggeoF.png', NULL, 2095478, 'png', 'image', 'local', 1, 1, '2026-12-09 22:44:47', '2026-12-09 22:44:47'),
(18, '3.png', 'uploads/file-managers/3-6lhJCKkh.png', NULL, 2518168, 'png', 'image', 'local', 1, 1, '2026-12-09 22:44:58', '2026-12-09 22:44:58');

-- --------------------------------------------------------

--
-- Table structure for table `home_sliders`
--

CREATE TABLE `home_sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `serial` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_sliders`
--

INSERT INTO `home_sliders` (`id`, `name`, `slug`, `description`, `serial`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Home Slider', 'home-slider', 'Home Slider', 1, 'active', '2026-12-09 04:33:54', '2026-12-09 04:33:54');

-- --------------------------------------------------------

--
-- Table structure for table `home_slider_items`
--

CREATE TABLE `home_slider_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `home_slider_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('image','video') NOT NULL DEFAULT 'image',
  `media_file` bigint(20) UNSIGNED DEFAULT NULL,
  `file_link` varchar(255) DEFAULT NULL,
  `file_serial` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_slider_items`
--

INSERT INTO `home_slider_items` (`id`, `home_slider_id`, `type`, `media_file`, `file_link`, `file_serial`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'image', 16, NULL, 1, 'active', '2026-12-09 05:14:36', '2026-12-09 22:44:35'),
(2, 1, 'image', 17, NULL, 2, 'active', '2026-12-09 05:15:35', '2026-12-09 22:44:47'),
(3, 1, 'image', 18, NULL, 3, 'active', '2026-12-09 05:16:09', '2026-12-09 22:44:58');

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
-- Table structure for table `marquees`
--

CREATE TABLE `marquees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `text_color` varchar(255) NOT NULL DEFAULT '#000000',
  `speed` int(10) UNSIGNED NOT NULL DEFAULT 5,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `marquee_items`
--

CREATE TABLE `marquee_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `marquee_id` bigint(20) UNSIGNED NOT NULL,
  `text` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `materials`
--

CREATE TABLE `materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(4, '2026_08_18_024613_create_categories_table', 2),
(5, '2026_08_25_000002_create_activity_logs_table', 2),
(6, '2026_09_10_093317_create_attributes_table', 2),
(7, '2026_09_10_093346_create_attribute_options_table', 2),
(8, '2026_10_07_112118_create_products_table', 3),
(9, '2026_10_18_081443_add_slug_to_categories_table', 3),
(10, '2026_10_19_031819_create_subcategories_table', 3),
(11, '2026_10_19_052824_create_materials_table', 3),
(12, '2026_10_24_101956_create_customers_table', 3),
(13, '2026_10_25_091341_create_home_sliders_table', 3),
(14, '2026_09_10_094052_create_attribute_products_table', 4),
(15, '2026_09_10_094052_create_product_variants_table', 4),
(16, '2026_09_10_094053_create_attribute_option_product_variants_table', 4),
(17, '2026_10_05_115525_create_product_attribute_option_images_table', 4),
(18, '2026_10_06_105537_create_personal_access_tokens_table', 4),
(19, '2026_10_07_060223_create_roles_table', 4),
(20, '2026_10_07_060953_add_role_id_and_phone_to_users_table', 4),
(21, '2026_10_07_110120_create_file_managers_table', 4),
(22, '2026_10_25_091415_create_home_slider_items_table', 5),
(23, '2026_10_26_104041_add_image_to_the_categories_table', 5),
(24, '2026_11_01_112229_create_customer_designs_table', 5),
(25, '2026_11_03_103719_create_orders_table', 5),
(26, '2026_11_03_103745_create_order_items_table', 5),
(27, '2026_11_03_105723_add_shipping_fields_to_orders_table', 5),
(28, '2026_11_04_055342_add_order_id_to_customer_designs_table', 5),
(29, '2026_11_04_091106_create_customer_uploads_table', 5),
(30, '2026_11_04_091116_create_wishlists_table', 5),
(31, '2026_11_04_110256_create_marquees_table', 5),
(32, '2026_11_04_110304_create_marquee_items_table', 5),
(33, '2026_11_08_111100_create_carts_table', 6),
(34, '2026_11_08_111114_create_cart_items_table', 6),
(35, '2026_11_08_120026_drop_unique_from_cart_items_table', 6),
(36, '2026_11_21_101433_create_pages_table', 7),
(37, '2026_12_07_060511_add_material_id_to_products_table', 8),
(38, '2026_12_07_060705_make_quantity_nullable_in_products_table', 9),
(39, '2026_12_07_061042_add_quantity_to_product_variants_table', 10),
(43, '2026_12_10_105037_add_image_to_materials_table', 11);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `shipping_address` text NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(12,2) DEFAULT NULL,
  `vat_amount` decimal(12,2) DEFAULT NULL,
  `net_amount` decimal(12,2) DEFAULT NULL,
  `payment_method` enum('cod','bkash','card') NOT NULL DEFAULT 'cod',
  `payment_holder_name` varchar(255) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `payment_status` enum('paid','partial','pending') NOT NULL DEFAULT 'paid',
  `status` enum('pending','delivered','processing','shipped','partial','returned','completed','incomplete','cancelled','revoke') NOT NULL DEFAULT 'pending',
  `order_log_note` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_variant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `variant_label` varchar(255) DEFAULT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `unit_price` decimal(12,2) NOT NULL,
  `line_total` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `content` longtext NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `product_code` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `sale_price` decimal(10,2) NOT NULL,
  `previous_price` decimal(10,2) DEFAULT NULL,
  `purchase_price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `minimum_order_quantity` int(11) DEFAULT NULL,
  `maxium_order_quantity` int(11) DEFAULT NULL,
  `featured_image` varchar(255) NOT NULL,
  `gallery_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery_images`)),
  `is_featured` tinyint(1) NOT NULL DEFAULT 1,
  `stock_type` enum('In Stock','Out of Stock','Pre Order') NOT NULL DEFAULT 'In Stock',
  `size_chart` longtext DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `serial` varchar(255) DEFAULT NULL,
  `delivery_type` enum('paid','free') NOT NULL DEFAULT 'paid',
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `last_updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `material_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `sku`, `product_code`, `category_id`, `sale_price`, `previous_price`, `purchase_price`, `quantity`, `minimum_order_quantity`, `maxium_order_quantity`, `featured_image`, `gallery_images`, `is_featured`, `stock_type`, `size_chart`, `short_description`, `description`, `serial`, `delivery_type`, `created_by`, `last_updated_by`, `created_at`, `updated_at`, `material_id`) VALUES
(4, 'Plain Polyester', 'plain-polyester-Aigl5', 'PP-01', NULL, 1, 200.00, NULL, NULL, 60, NULL, NULL, 'uploads/file-managers/4108mk8jp-l-HhJ3AuxP.jpg', NULL, 1, 'In Stock', '<p>wefff</p>', 'wdqdwq', '<p>efwfwe</p>', '1', 'paid', 1, 1, '2026-12-07 00:11:01', '2026-12-07 00:11:01', NULL),
(5, 'Pk Polyester', 'pk-polyester-FfP3v', 'PP-02', NULL, 1, 250.00, NULL, NULL, 90, NULL, NULL, 'uploads/file-managers/maxresdefault-B1MJcjCR.jpg', NULL, 1, 'In Stock', '<p>wdsdswd</p>', 'sdc', '<p>dwsdwsd</p>', '2', 'paid', 1, 1, '2026-12-07 03:00:18', '2026-12-07 03:00:18', NULL),
(6, 'Mesh (Chinigura)', 'mesh-chinigura-WUuMi', 'MC-01', NULL, 3, 300.00, NULL, NULL, 50, NULL, NULL, 'uploads/file-managers/images-FdXkB76q.jpg', NULL, 1, 'In Stock', '<p>34tsdcsd</p>', 'ewcdwef', '<p>wefewf</p>', '3', 'paid', 1, 1, '2026-12-07 03:04:17', '2026-12-07 03:04:17', NULL),
(7, 'Leaf Jacquard', 'leaf-jacquard-8aS1d', 'LJ-01', NULL, 3, 320.00, NULL, NULL, 120, NULL, NULL, 'uploads/file-managers/screenshot-1-iM0yIx7n.png', NULL, 1, 'In Stock', '<p>thrgngtryh</p>', 'wedwe', '<p>ytjnhy</p>', '4', 'paid', 1, 1, '2026-12-07 03:07:28', '2026-12-07 03:07:28', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_attribute_option_images`
--

CREATE TABLE `product_attribute_option_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_option_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `sku` varchar(100) NOT NULL,
  `barcode` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `sku`, `barcode`, `price`, `image`, `active`, `created_at`, `updated_at`, `quantity`) VALUES
(1, 4, 'SKU-RED-1605', NULL, 200.00, NULL, 1, '2026-12-07 00:11:01', '2026-12-07 00:11:01', 10),
(2, 4, 'SKU-RED-1705', NULL, 200.00, NULL, 1, '2026-12-07 00:11:01', '2026-12-07 00:11:01', 10),
(3, 4, 'SKU-RED-1805', NULL, 200.00, NULL, 1, '2026-12-07 00:11:01', '2026-12-07 00:11:01', 10),
(4, 4, 'SKU-BLACK-1605', NULL, 200.00, NULL, 1, '2026-12-07 00:11:01', '2026-12-07 00:11:01', 10),
(5, 4, 'SKU-BLACK-1705', NULL, 200.00, NULL, 1, '2026-12-07 00:11:01', '2026-12-07 00:11:01', 10),
(6, 4, 'SKU-BLACK-1805', NULL, 200.00, NULL, 1, '2026-12-07 00:11:01', '2026-12-07 00:11:01', 10),
(7, 5, 'PP-02-RED-1605', NULL, 250.00, NULL, 1, '2026-12-07 03:00:18', '2026-12-07 03:00:18', 15),
(8, 5, 'PP-02-RED-1705', NULL, 250.00, NULL, 1, '2026-12-07 03:00:18', '2026-12-07 03:00:18', 15),
(9, 5, 'PP-02-RED-1805', NULL, 250.00, NULL, 1, '2026-12-07 03:00:18', '2026-12-07 03:00:18', 15),
(10, 5, 'PP-02-BLACK-1605', NULL, 250.00, NULL, 1, '2026-12-07 03:00:18', '2026-12-07 03:00:18', 15),
(11, 5, 'PP-02-BLACK-1705', NULL, 250.00, NULL, 1, '2026-12-07 03:00:18', '2026-12-07 03:00:18', 15),
(12, 5, 'PP-02-BLACK-1805', NULL, 250.00, NULL, 1, '2026-12-07 03:00:18', '2026-12-07 03:00:18', 15),
(13, 6, 'MC-01-RED-1605', NULL, 300.00, NULL, 1, '2026-12-07 03:04:17', '2026-12-07 03:04:17', 20),
(14, 6, 'MC-01-RED-1705', NULL, 300.00, NULL, 1, '2026-12-07 03:04:17', '2026-12-07 03:04:17', 20),
(15, 6, 'MC-01-RED-1805', NULL, 300.00, NULL, 1, '2026-12-07 03:04:17', '2026-12-07 03:04:17', 10),
(16, 7, 'LJ-01-RED-1605', NULL, 320.00, NULL, 1, '2026-12-07 03:07:28', '2026-12-07 03:07:28', 20),
(17, 7, 'LJ-01-RED-1705', NULL, 320.00, NULL, 1, '2026-12-07 03:07:28', '2026-12-07 03:07:28', 20),
(18, 7, 'LJ-01-RED-1805', NULL, 320.00, NULL, 1, '2026-12-07 03:07:28', '2026-12-07 03:07:28', 20),
(19, 7, 'LJ-01-BLACK-1605', NULL, 320.00, NULL, 1, '2026-12-07 03:07:28', '2026-12-07 03:07:28', 20),
(20, 7, 'LJ-01-BLACK-1705', NULL, 320.00, NULL, 1, '2026-12-07 03:07:28', '2026-12-07 03:07:28', 20),
(21, 7, 'LJ-01-BLACK-1805', NULL, 320.00, NULL, 1, '2026-12-07 03:07:28', '2026-12-07 03:07:28', 20);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', '2026-12-04 11:53:36', '2026-12-04 11:53:36');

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
('2QXPMUHXuezEJ8ZfCYhGvgtAKl8xBHITl4dxyBRd', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiaEhjTVlXSnJieWZzd1pJZEFDaE1QV3EwbXBVdTlYMnJCZmRWZEtGTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9maWxlLW1hbmFnZXJzIjtzOjU6InJvdXRlIjtzOjI1OiJhZG1pbi5maWxlLW1hbmFnZXJzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiYzg1NmNjMjNkZWEwOTMyOGQzMTRiZDc3NDlmM2Q1NDBjM2QzZTdiYjYwZTI1YmU0NTQ0Mzk4MWMzYTEzZTYwNyI7fQ==', 1796902500);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL DEFAULT 2,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 'Admin', 'admin@gmail.com', NULL, NULL, '$2y$12$aKQXMbGKzZjgBAjt4hlwoeNNGu1l8jD98NXnEnFscrfBs36YDj7hG', NULL, '2026-12-04 05:57:40', '2026-12-04 05:57:40');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_created_at_index` (`created_at`),
  ADD KEY `activity_logs_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `activity_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  ADD KEY `activity_logs_action_index` (`action`);

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `attributes_slug_unique` (`slug`),
  ADD KEY `attributes_is_variant_index` (`is_variant`),
  ADD KEY `attributes_sort_order_index` (`sort_order`);

--
-- Indexes for table `attribute_options`
--
ALTER TABLE `attribute_options`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_attribute_value` (`attribute_id`,`value`),
  ADD KEY `attribute_options_sort_order_index` (`sort_order`);

--
-- Indexes for table `attribute_option_product_variants`
--
ALTER TABLE `attribute_option_product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_variant_option` (`product_variant_id`,`attribute_option_id`),
  ADD KEY `idx_option` (`attribute_option_id`);

--
-- Indexes for table `attribute_products`
--
ALTER TABLE `attribute_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_product_attribute` (`product_id`,`attribute_id`),
  ADD KEY `attribute_products_attribute_id_foreign` (`attribute_id`);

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
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_customer_id_foreign` (`customer_id`),
  ADD KEY `carts_session_id_index` (`session_id`),
  ADD KEY `carts_status_index` (`status`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`),
  ADD KEY `cart_items_product_variant_id_foreign` (`product_variant_id`),
  ADD KEY `cart_items_cart_id_index` (`cart_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_image_foreign` (`image`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_email_unique` (`email`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `file_managers`
--
ALTER TABLE `file_managers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `file_managers_created_by_foreign` (`created_by`),
  ADD KEY `file_managers_last_updated_by_foreign` (`last_updated_by`),
  ADD KEY `file_managers_type_index` (`type`);

--
-- Indexes for table `home_sliders`
--
ALTER TABLE `home_sliders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `home_sliders_slug_unique` (`slug`);

--
-- Indexes for table `home_slider_items`
--
ALTER TABLE `home_slider_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `home_slider_items_home_slider_id_foreign` (`home_slider_id`),
  ADD KEY `home_slider_items_media_file_foreign` (`media_file`);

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
-- Indexes for table `marquees`
--
ALTER TABLE `marquees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `marquee_items`
--
ALTER TABLE `marquee_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `marquee_items_marquee_id_foreign` (`marquee_id`);

--
-- Indexes for table `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `materials_slug_unique` (`slug`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`),
  ADD KEY `orders_status_index` (`status`),
  ADD KEY `orders_payment_status_index` (`payment_status`),
  ADD KEY `orders_transaction_id_index` (`transaction_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`),
  ADD KEY `order_items_product_variant_id_foreign` (`product_variant_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_created_by_foreign` (`created_by`),
  ADD KEY `products_last_updated_by_foreign` (`last_updated_by`),
  ADD KEY `products_material_id_foreign` (`material_id`);

--
-- Indexes for table `product_attribute_option_images`
--
ALTER TABLE `product_attribute_option_images`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_attr_option_unique` (`product_id`,`attribute_option_id`),
  ADD KEY `product_attribute_option_images_attribute_id_foreign` (`attribute_id`),
  ADD KEY `product_attribute_option_images_attribute_option_id_foreign` (`attribute_option_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_variants_sku_unique` (`sku`),
  ADD KEY `product_variants_product_id_index` (`product_id`),
  ADD KEY `product_variants_active_index` (`active`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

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
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wishlists_product_id_foreign` (`product_id`),
  ADD KEY `wishlists_customer_id_foreign` (`customer_id`),
  ADD KEY `wishlists_session_id_index` (`session_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `attribute_options`
--
ALTER TABLE `attribute_options`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `attribute_option_product_variants`
--
ALTER TABLE `attribute_option_product_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `attribute_products`
--
ALTER TABLE `attribute_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `file_managers`
--
ALTER TABLE `file_managers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `home_sliders`
--
ALTER TABLE `home_sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_slider_items`
--
ALTER TABLE `home_slider_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `marquees`
--
ALTER TABLE `marquees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `marquee_items`
--
ALTER TABLE `marquee_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `product_attribute_option_images`
--
ALTER TABLE `product_attribute_option_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `attribute_options`
--
ALTER TABLE `attribute_options`
  ADD CONSTRAINT `attribute_options_attribute_id_foreign` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attribute_option_product_variants`
--
ALTER TABLE `attribute_option_product_variants`
  ADD CONSTRAINT `attribute_option_product_variants_attribute_option_id_foreign` FOREIGN KEY (`attribute_option_id`) REFERENCES `attribute_options` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attribute_option_product_variants_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attribute_products`
--
ALTER TABLE `attribute_products`
  ADD CONSTRAINT `attribute_products_attribute_id_foreign` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attribute_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_image_foreign` FOREIGN KEY (`image`) REFERENCES `file_managers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `file_managers`
--
ALTER TABLE `file_managers`
  ADD CONSTRAINT `file_managers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `file_managers_last_updated_by_foreign` FOREIGN KEY (`last_updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `home_slider_items`
--
ALTER TABLE `home_slider_items`
  ADD CONSTRAINT `home_slider_items_home_slider_id_foreign` FOREIGN KEY (`home_slider_id`) REFERENCES `home_sliders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `home_slider_items_media_file_foreign` FOREIGN KEY (`media_file`) REFERENCES `file_managers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `marquee_items`
--
ALTER TABLE `marquee_items`
  ADD CONSTRAINT `marquee_items_marquee_id_foreign` FOREIGN KEY (`marquee_id`) REFERENCES `marquees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_items_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_last_updated_by_foreign` FOREIGN KEY (`last_updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_attribute_option_images`
--
ALTER TABLE `product_attribute_option_images`
  ADD CONSTRAINT `product_attribute_option_images_attribute_id_foreign` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_attribute_option_images_attribute_option_id_foreign` FOREIGN KEY (`attribute_option_id`) REFERENCES `attribute_options` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_attribute_option_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
