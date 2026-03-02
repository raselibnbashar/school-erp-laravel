-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 26, 2025 at 05:04 AM
-- Server version: 10.6.22-MariaDB-cll-lve-log
-- PHP Version: 8.3.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `chilflms_cchs`
--

-- --------------------------------------------------------

--
-- Table structure for table `academysessions`
--

CREATE TABLE `academysessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `year` varchar(4) NOT NULL,
  `is_running` varchar(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academysessions`
--

INSERT INTO `academysessions` (`id`, `year`, `is_running`, `created_at`, `updated_at`) VALUES
(1, '2023', '2', '2023-08-26 03:43:57', '2025-01-04 15:29:10'),
(2, '2024', '2', '2023-12-30 14:56:31', '2025-01-04 15:29:03'),
(3, '2025', '1', '2025-01-04 15:28:55', '2025-01-04 15:28:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academysessions`
--
ALTER TABLE `academysessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `academysessions_year_unique` (`year`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academysessions`
--
ALTER TABLE `academysessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
