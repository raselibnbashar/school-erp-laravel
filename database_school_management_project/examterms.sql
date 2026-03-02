

CREATE TABLE `examterms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `examname` varchar(255) NOT NULL,
  `examnamenative` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



INSERT INTO `examterms` (`id`, `examname`, `examnamenative`, `created_at`, `updated_at`) VALUES
(1, '1st Terminal Exam', NULL, NULL, NULL),
(2, '2nd Terminal Exam', NULL, NULL, NULL),
(3, 'Final Terminal Exam', NULL, NULL, NULL),
(4, '1st Class Test', NULL, NULL, NULL),
(5, '1st Tutorial Exam', NULL, NULL, NULL),
(6, '2nd Class Test', NULL, NULL, NULL),
(7, '2nd Tutorial Exam', NULL, NULL, NULL),
(8, '3rd Class Test', NULL, NULL, NULL),
(9, '3rd Tutorial Exam', NULL, NULL, NULL),
(10, 'Pre Test Exam', NULL, '2024-08-14 14:59:57', '2024-08-14 15:21:21'),
(11, 'Test Exam', NULL, '2024-10-07 16:44:40', '2024-10-07 16:45:28');

