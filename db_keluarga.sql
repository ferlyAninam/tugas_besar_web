-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 03:38 PM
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
-- Database: `db_keluarga`
--

-- --------------------------------------------------------

--
-- Table structure for table `keluarga`
--

CREATE TABLE `keluarga` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `hubungan` varchar(50) NOT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(1) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `created_by` int(11) UNSIGNED DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keluarga`
--

INSERT INTO `keluarga` (`id`, `nama`, `hubungan`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `created_by`, `foto`, `created_at`, `updated_at`) VALUES
(10, 'Alm. Dance Aninam', 'Ayah', 'Anotorei', '1977-09-10', 'L', 'TMP', 1, '1792157860_6fdf1618fddc65f4d770.jpeg', '2026-10-16 13:37:40', '2026-10-18 09:58:21'),
(11, 'Deisi Kabiay', 'Ibu', 'Jayapura', '1980-12-31', 'P', 'graha youtefa waena', 1, '1792157937_6a59ff1a3305f2350a14.jpeg', '2026-10-16 13:38:57', '2026-10-18 06:52:21'),
(12, 'Daud Aninam', 'kakak', 'Jayapura', '2002-09-23', 'L', 'graha youtefa waena', 1, '1792158152_43bba6968b00fe7726e5.jpeg', '2026-10-16 13:42:32', '2026-10-18 06:53:24'),
(13, 'Ferly Aninam', 'Adik', 'Abepura', '2007-07-08', 'P', 'graha youtefa waena', 1, '1792158457_7dfa4998f53c776609c9.jpeg', '2026-10-16 13:47:37', '2026-10-18 06:54:01'),
(15, 'Musa Devar', 'Keponakan', 'Sentani', '2024-06-18', 'L', 'hamadi ', 1, '1792158598_e1f8a1d6c231d101796c.jpeg', '2026-10-16 13:49:58', '2026-10-18 06:55:53'),
(16, 'Kalesya Ferlinda', 'Keponakan', 'Jayapura', '2025-09-25', 'P', 'hamadi ', 1, '1792158695_e874cbc2af84fb006de6.jpeg', '2026-10-16 13:51:35', '2026-10-18 06:56:39');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-10-15-051828', 'App\\Database\\Migrations\\CreateKeluarga', 'default', 'App', 1792042949, 1),
(2, '2026-10-16-104455', 'App\\Database\\Migrations\\CreateUsers', 'default', 'App', 1792147586, 2),
(3, '2026-10-16-111558', 'App\\Database\\Migrations\\AddCreatedByToKeluarga', 'default', 'App', 1792149464, 3),
(4, '2026-10-16-113917', 'App\\Database\\Migrations\\AddFotoToKeluarga', 'default', 'App', 1792150834, 4),
(5, '2026-10-18-055301', 'App\\Database\\Migrations\\AddTtlToKeluarga', 'default', 'App', 1792302932, 5),
(6, '2026-10-18-063456', 'App\\Database\\Migrations\\DropNoHpFromKeluarga', 'default', 'App', 1792305351, 6);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'ferly aninam', 'ferly@gmail.com', '$2y$10$b/LRCh3quDnYIcq3ICmSxu30wyoWcElNSoUEGMle0lIhDikdWOOQW', 'admin', '2026-10-16 10:59:52', '2026-10-16 10:59:52'),
(2, 'Deisi Kabiay', 'deisi@gmail.com', '$2y$10$rNmoKRvtjc7Fuc3iaBtdmOo/a.12B93Cfvsb3nbTPBwWqt2WfA00K', 'user', '2026-10-16 11:28:56', '2026-10-16 11:28:56'),
(4, 'daud', 'daud@gmail.com', '$2y$10$nUr6w40BFfyrg6/kKnKlKutgZZzlNFUdZx73kkxITo6VJjwzNwgBG', 'user', '2026-10-27 23:36:13', '2026-10-27 23:36:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `keluarga`
--
ALTER TABLE `keluarga`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `keluarga`
--
ALTER TABLE `keluarga`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
