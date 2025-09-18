-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 19, 2025 at 11:23 AM
-- Server version: 11.4.7-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `deteksi_gas`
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
-- Table structure for table `devices`
--

CREATE TABLE `devices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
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
-- Table structure for table `gas_readings`
--

CREATE TABLE `gas_readings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` varchar(255) NOT NULL,
  `value` int(11) NOT NULL,
  `status` enum('low','medium','high') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gas_readings`
--

INSERT INTO `gas_readings` (`id`, `device_id`, `value`, `status`, `created_at`, `updated_at`) VALUES
(264, 'ESP32-GasSensor-001', 1901, 'medium', '2025-06-19 01:43:40', '2025-06-19 01:43:40'),
(265, 'ESP32-GasSensor-001', 1891, 'medium', '2025-06-19 01:43:49', '2025-06-19 01:43:49'),
(266, 'ESP32-GasSensor-001', 1905, 'medium', '2025-06-19 01:43:56', '2025-06-19 01:43:56'),
(267, 'ESP32-GasSensor-001', 1893, 'medium', '2025-06-19 01:44:02', '2025-06-19 01:44:02'),
(268, 'ESP32-GasSensor-001', 1894, 'medium', '2025-06-19 01:44:09', '2025-06-19 01:44:09'),
(269, 'ESP32-GasSensor-001', 1887, 'medium', '2025-06-19 01:44:18', '2025-06-19 01:44:18'),
(270, 'ESP32-GasSensor-001', 1738, 'medium', '2025-06-19 01:44:30', '2025-06-19 01:44:30'),
(271, 'ESP32-GasSensor-001', 1902, 'medium', '2025-06-19 01:44:35', '2025-06-19 01:44:35'),
(272, 'ESP32-GasSensor-001', 1893, 'medium', '2025-06-19 01:44:41', '2025-06-19 01:44:41'),
(273, 'ESP32-GasSensor-001', 1901, 'medium', '2025-06-19 01:44:47', '2025-06-19 01:44:47'),
(274, 'ESP32-GasSensor-001', 1903, 'medium', '2025-06-19 01:44:53', '2025-06-19 01:44:53'),
(275, 'ESP32-GasSensor-001', 1680, 'low', '2025-06-19 01:51:54', '2025-06-19 01:51:54'),
(276, 'ESP32-GasSensor-001', 1712, 'low', '2025-06-19 01:52:00', '2025-06-19 01:52:00'),
(277, 'ESP32-GasSensor-001', 1703, 'low', '2025-06-19 01:52:07', '2025-06-19 01:52:07'),
(278, 'ESP32-GasSensor-001', 1701, 'low', '2025-06-19 01:52:13', '2025-06-19 01:52:13'),
(279, 'ESP32-GasSensor-001', 1680, 'low', '2025-06-19 01:52:21', '2025-06-19 01:52:21'),
(280, 'ESP32-GasSensor-001', 1682, 'low', '2025-06-19 01:52:27', '2025-06-19 01:52:27'),
(281, 'ESP32-GasSensor-001', 1712, 'low', '2025-06-19 01:52:33', '2025-06-19 01:52:33'),
(282, 'ESP32-GasSensor-001', 1679, 'low', '2025-06-19 01:52:39', '2025-06-19 01:52:39'),
(283, 'ESP32-GasSensor-001', 1716, 'low', '2025-06-19 01:52:46', '2025-06-19 01:52:46'),
(284, 'ESP32-GasSensor-001', 1712, 'low', '2025-06-19 01:52:52', '2025-06-19 01:52:52'),
(285, 'ESP32-GasSensor-001', 1703, 'low', '2025-06-19 01:52:59', '2025-06-19 01:52:59'),
(286, 'ESP32-GasSensor-001', 1733, 'low', '2025-06-19 01:53:05', '2025-06-19 01:53:05'),
(287, 'ESP32-GasSensor-001', 1709, 'low', '2025-06-19 01:53:11', '2025-06-19 01:53:11'),
(288, 'ESP32-GasSensor-001', 1720, 'low', '2025-06-19 01:53:17', '2025-06-19 01:53:17'),
(289, 'ESP32-GasSensor-001', 1717, 'low', '2025-06-19 01:53:23', '2025-06-19 01:53:23'),
(290, 'ESP32-GasSensor-001', 1723, 'low', '2025-06-19 01:53:29', '2025-06-19 01:53:29'),
(291, 'ESP32-GasSensor-001', 1744, 'low', '2025-06-19 01:53:35', '2025-06-19 01:53:35'),
(292, 'ESP32-GasSensor-001', 1754, 'low', '2025-06-19 01:53:41', '2025-06-19 01:53:41'),
(293, 'ESP32-GasSensor-001', 1755, 'low', '2025-06-19 01:53:47', '2025-06-19 01:53:47'),
(294, 'ESP32-GasSensor-001', 1761, 'low', '2025-06-19 01:53:53', '2025-06-19 01:53:53'),
(295, 'ESP32-GasSensor-001', 1760, 'low', '2025-06-19 01:53:59', '2025-06-19 01:53:59'),
(296, 'ESP32-GasSensor-001', 1732, 'low', '2025-06-19 01:54:05', '2025-06-19 01:54:05'),
(297, 'ESP32-GasSensor-001', 1714, 'low', '2025-06-19 01:54:11', '2025-06-19 01:54:11'),
(298, 'ESP32-GasSensor-001', 1766, 'low', '2025-06-19 01:54:17', '2025-06-19 01:54:17'),
(299, 'ESP32-GasSensor-001', 1725, 'low', '2025-06-19 01:54:23', '2025-06-19 01:54:23'),
(300, 'ESP32-GasSensor-001', 1744, 'low', '2025-06-19 01:54:31', '2025-06-19 01:54:31'),
(301, 'ESP32-GasSensor-001', 1756, 'low', '2025-06-19 01:54:42', '2025-06-19 01:54:42'),
(302, 'ESP32-GasSensor-001', 1755, 'low', '2025-06-19 01:54:50', '2025-06-19 01:54:50'),
(303, 'ESP32-GasSensor-001', 1750, 'low', '2025-06-19 01:54:59', '2025-06-19 01:54:59'),
(304, 'ESP32-GasSensor-001', 1773, 'low', '2025-06-19 01:55:08', '2025-06-19 01:55:08'),
(305, 'ESP32-GasSensor-001', 1770, 'low', '2025-06-19 01:55:14', '2025-06-19 01:55:14'),
(306, 'ESP32-GasSensor-001', 1778, 'low', '2025-06-19 01:55:20', '2025-06-19 01:55:20'),
(307, 'ESP32-GasSensor-001', 1763, 'low', '2025-06-19 01:55:26', '2025-06-19 01:55:26'),
(308, 'ESP32-GasSensor-001', 1781, 'low', '2025-06-19 01:55:32', '2025-06-19 01:55:32'),
(309, 'ESP32-GasSensor-001', 1776, 'low', '2025-06-19 01:55:38', '2025-06-19 01:55:38'),
(310, 'ESP32-GasSensor-001', 1709, 'low', '2025-06-19 01:55:44', '2025-06-19 01:55:44'),
(311, 'ESP32-GasSensor-001', 1741, 'low', '2025-06-19 01:55:50', '2025-06-19 01:55:50'),
(312, 'ESP32-GasSensor-001', 1770, 'low', '2025-06-19 01:55:58', '2025-06-19 01:55:58'),
(313, 'ESP32-GasSensor-001', 1761, 'low', '2025-06-19 01:56:08', '2025-06-19 01:56:08'),
(314, 'ESP32-GasSensor-001', 1794, 'low', '2025-06-19 01:56:15', '2025-06-19 01:56:15'),
(315, 'ESP32-GasSensor-001', 1787, 'low', '2025-06-19 01:56:23', '2025-06-19 01:56:23'),
(316, 'ESP32-GasSensor-001', 1666, 'low', '2025-06-19 01:56:29', '2025-06-19 01:56:29'),
(317, 'ESP32-GasSensor-001', 1648, 'low', '2025-06-19 01:56:35', '2025-06-19 01:56:35'),
(318, 'ESP32-GasSensor-001', 1641, 'low', '2025-06-19 01:56:41', '2025-06-19 01:56:41'),
(319, 'ESP32-GasSensor-001', 1617, 'low', '2025-06-19 01:56:47', '2025-06-19 01:56:47'),
(320, 'ESP32-GasSensor-001', 1535, 'low', '2025-06-19 01:56:53', '2025-06-19 01:56:53'),
(321, 'ESP32-GasSensor-001', 1674, 'low', '2025-06-19 01:56:58', '2025-06-19 01:56:58'),
(322, 'ESP32-GasSensor-001', 1699, 'low', '2025-06-19 01:57:04', '2025-06-19 01:57:04'),
(323, 'ESP32-GasSensor-001', 1725, 'low', '2025-06-19 01:57:10', '2025-06-19 01:57:10'),
(324, 'ESP32-GasSensor-001', 1698, 'low', '2025-06-19 01:57:28', '2025-06-19 01:57:28'),
(325, 'ESP32-GasSensor-001', 1703, 'low', '2025-06-19 01:57:33', '2025-06-19 01:57:33'),
(326, 'ESP32-GasSensor-001', 1696, 'low', '2025-06-19 01:57:39', '2025-06-19 01:57:39'),
(327, 'ESP32-GasSensor-001', 1667, 'low', '2025-06-19 01:57:51', '2025-06-19 01:57:51'),
(328, 'ESP32-GasSensor-001', 1663, 'low', '2025-06-19 01:57:56', '2025-06-19 01:57:56'),
(329, 'ESP32-GasSensor-001', 1634, 'low', '2025-06-19 01:58:02', '2025-06-19 01:58:02'),
(330, 'ESP32-GasSensor-001', 1648, 'low', '2025-06-19 01:58:08', '2025-06-19 01:58:08'),
(331, 'ESP32-GasSensor-001', 1637, 'low', '2025-06-19 01:58:14', '2025-06-19 01:58:14'),
(332, 'ESP32-GasSensor-001', 1639, 'low', '2025-06-19 01:58:20', '2025-06-19 01:58:20'),
(333, 'ESP32-GasSensor-001', 1621, 'low', '2025-06-19 01:58:25', '2025-06-19 01:58:25'),
(334, 'ESP32-GasSensor-001', 1637, 'low', '2025-06-19 01:58:33', '2025-06-19 01:58:33'),
(335, 'ESP32-GasSensor-001', 1622, 'low', '2025-06-19 01:58:39', '2025-06-19 01:58:39'),
(336, 'ESP32-GasSensor-001', 1612, 'low', '2025-06-19 01:58:45', '2025-06-19 01:58:45'),
(337, 'ESP32-GasSensor-001', 1606, 'low', '2025-06-19 01:58:52', '2025-06-19 01:58:52'),
(338, 'ESP32-GasSensor-001', 1593, 'low', '2025-06-19 01:58:58', '2025-06-19 01:58:58'),
(339, 'ESP32-GasSensor-001', 1609, 'low', '2025-06-19 01:59:04', '2025-06-19 01:59:04'),
(340, 'ESP32-GasSensor-001', 1613, 'low', '2025-06-19 01:59:10', '2025-06-19 01:59:10'),
(341, 'ESP32-GasSensor-001', 1580, 'low', '2025-06-19 01:59:16', '2025-06-19 01:59:16'),
(342, 'ESP32-GasSensor-001', 1599, 'low', '2025-06-19 01:59:22', '2025-06-19 01:59:22'),
(343, 'ESP32-GasSensor-001', 1597, 'low', '2025-06-19 01:59:27', '2025-06-19 01:59:27'),
(344, 'ESP32-GasSensor-001', 1590, 'low', '2025-06-19 01:59:35', '2025-06-19 01:59:35'),
(345, 'ESP32-GasSensor-001', 1559, 'low', '2025-06-19 01:59:41', '2025-06-19 01:59:41'),
(346, 'ESP32-GasSensor-001', 1559, 'low', '2025-06-19 01:59:47', '2025-06-19 01:59:47'),
(347, 'ESP32-GasSensor-001', 1574, 'low', '2025-06-19 02:00:13', '2025-06-19 02:00:13'),
(348, 'ESP32-GasSensor-001', 1584, 'low', '2025-06-19 02:00:20', '2025-06-19 02:00:20'),
(349, 'ESP32-GasSensor-001', 1567, 'low', '2025-06-19 02:00:25', '2025-06-19 02:00:25'),
(350, 'ESP32-GasSensor-001', 1579, 'low', '2025-06-19 02:00:32', '2025-06-19 02:00:32'),
(351, 'ESP32-GasSensor-001', 1584, 'low', '2025-06-19 02:00:38', '2025-06-19 02:00:38'),
(352, 'ESP32-GasSensor-001', 1566, 'low', '2025-06-19 02:00:46', '2025-06-19 02:00:46'),
(353, 'ESP32-GasSensor-001', 1558, 'low', '2025-06-19 02:00:52', '2025-06-19 02:00:52'),
(354, 'ESP32-GasSensor-001', 1523, 'low', '2025-06-19 02:00:59', '2025-06-19 02:00:59'),
(355, 'ESP32-GasSensor-001', 1535, 'low', '2025-06-19 02:01:05', '2025-06-19 02:01:05'),
(356, 'ESP32-GasSensor-001', 1579, 'low', '2025-06-19 02:01:11', '2025-06-19 02:01:11'),
(357, 'ESP32-GasSensor-001', 1535, 'low', '2025-06-19 02:01:18', '2025-06-19 02:01:18'),
(358, 'ESP32-GasSensor-001', 1558, 'low', '2025-06-19 02:01:25', '2025-06-19 02:01:25');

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
(4, '2025_05_29_082123_create_devices_table', 2),
(5, '2025_05_29_082149_create_gas_readings_table', 2),
(6, '2025_05_29_083157_create_personal_access_tokens_table', 2);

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
('hobM80JZn7dGiWPrW06t8lenb9j0jSefPHMQtYQd', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaUxEQVoxQkowb2g4emhKc3o0NmN0VTdYMlVtOXNKYmkzcmNCT0p4RSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1750323686),
('Ii97JkLGHIeYfMHp1TZ6Clae5NIMQSO6h4DGMNV5', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRTRTZE9qMDBvdlBCcHFEYVZlRHBEenk3NWQxQldUUzBEQ3JTOUFIbyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1750145437),
('rhrmud3QihKX98hbp9gpfA7p6cpWebF576RwsCdZ', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVUxuT2RtWjI4dXFRaTBnQUR1Vk5ITE4wdGhVUkdyeEluVkFzczgwdSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly9sb2NhbGhvc3QvZGV0ZWtzaV9nYXMvcHVibGljIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1750143951);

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
-- Indexes for table `devices`
--
ALTER TABLE `devices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `devices_device_id_unique` (`device_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `gas_readings`
--
ALTER TABLE `gas_readings`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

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
-- AUTO_INCREMENT for table `devices`
--
ALTER TABLE `devices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gas_readings`
--
ALTER TABLE `gas_readings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=359;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
