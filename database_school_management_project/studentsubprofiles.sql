-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 26, 2025 at 05:06 AM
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
-- Table structure for table `studentsubprofiles`
--

CREATE TABLE `studentsubprofiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sid` varchar(255) DEFAULT NULL,
  `session` year(4) DEFAULT NULL,
  `class` varchar(255) DEFAULT NULL,
  `group` varchar(255) DEFAULT NULL,
  `section` varchar(255) DEFAULT NULL,
  `shift` varchar(255) DEFAULT NULL,
  `roll` varchar(255) DEFAULT NULL,
  `active` tinyint(4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



INSERT INTO `studentsubprofiles` (`id`, `sid`, `session`, `class`, `group`, `section`, `shift`, `roll`, `active`, `created_at`, `updated_at`) VALUES
(9214, '350', '2025', 'Ten', '3', '1', 'Day', '12', 1, '2025-01-11 00:27:03', '2025-01-11 00:27:52'),
(9215, '381', '2025', 'Ten', '3', '1', 'Day', '22', 1, '2025-01-11 00:27:03', '2025-01-11 00:28:06'),

