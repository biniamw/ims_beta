-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 17, 2026 at 10:50 AM
-- Server version: 10.11.14-MariaDB
-- PHP Version: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `erpeth_wimstest`
--

-- --------------------------------------------------------

--
-- Table structure for table `itemimages`
--

CREATE TABLE `itemimages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `regitem_id` bigint(20) UNSIGNED NOT NULL,
  `imagename` varchar(191) DEFAULT NULL,
  `imagepath` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `itemimages`
--

INSERT INTO `itemimages` (`id`, `regitem_id`, `imagename`, `imagepath`, `created_at`, `updated_at`) VALUES
(4, 2660, 'curetaje-dental.jpg', '/home/erpeth/public_html/itemimage', '2024-03-02 21:01:30', '2024-03-04 13:28:30'),
(5, 2660, 'dental-implant.png', '/home/erpeth/public_html/itemimage', '2024-03-02 21:01:30', '2024-03-04 13:28:31'),
(11, 2660, 'Image-1-9.jpg', '/home/erpeth/public_html/itemimage', '2024-03-07 03:03:53', '2024-03-07 03:03:53'),
(23, 2677, 'artc.png', '/home/erpeth/public_html/itemimage', '2025-06-14 21:03:41', '2025-06-14 21:03:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `itemimages`
--
ALTER TABLE `itemimages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `itemimages_regitem_id_foreign` (`regitem_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `itemimages`
--
ALTER TABLE `itemimages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
