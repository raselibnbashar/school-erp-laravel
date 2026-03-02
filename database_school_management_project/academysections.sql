-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 26, 2025 at 05:03 AM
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
-- Table structure for table `academysections`
--

CREATE TABLE `academysections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sectionnameeng` varchar(255) NOT NULL,
  `sectionnamenative` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academysections`
--

INSERT INTO `academysections` (`id`, `sectionnameeng`, `sectionnamenative`, `created_at`, `updated_at`) VALUES
(1, 'N/A', 'নেই', '2022-08-01 02:22:05', '2022-08-01 02:22:05'),
(2, 'Shimul', 'শিমুল', '2022-07-31 22:12:49', '2022-08-01 02:20:52'),
(3, 'Polash', 'পলাশ', '2022-08-01 02:21:10', '2022-08-01 02:21:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academysections`
--
ALTER TABLE `academysections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `academysections_sectionnameeng_unique` (`sectionnameeng`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academysections`
--
ALTER TABLE `academysections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
