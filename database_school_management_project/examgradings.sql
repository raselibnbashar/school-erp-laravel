

CREATE TABLE `examgradings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `grade` varchar(255) NOT NULL,
  `gpa` varchar(255) NOT NULL,
  `markbegin` varchar(255) NOT NULL,
  `markend` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



INSERT INTO `examgradings` (`id`, `grade`, `gpa`, `markbegin`, `markend`, `created_at`, `updated_at`) VALUES
(1, 'A+', '5.00', '80', '100', '2022-09-23 00:09:12', '2022-09-23 00:09:12'),
(2, 'A', '4.00', '70', '79', '2022-09-23 00:11:17', '2022-09-23 00:12:15'),
(3, 'A-', '3.50', '60', '69', '2022-09-23 00:11:42', '2022-09-23 00:12:37'),
(4, 'B', '3.00', '50', '59', '2022-09-23 00:12:06', '2022-09-23 00:12:23'),
(5, 'C', '2.00', '40', '49', '2022-09-23 00:13:57', '2022-09-23 00:13:57'),
(6, 'D', '1.00', '33', '39', '2022-09-23 00:14:18', '2022-09-23 00:19:23'),
(7, 'F', '0.00', '0', '32', '2022-09-23 00:14:47', '2022-09-23 00:14:47');
