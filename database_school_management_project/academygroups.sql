

CREATE TABLE `academygroups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `groupname` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



INSERT INTO `academygroups` (`id`, `groupname`, `created_at`, `updated_at`) VALUES
(1, 'N/A', '2022-07-31 09:42:21', '2022-07-31 09:42:21'),
(2, 'Humanities', '2022-07-31 10:03:18', '2022-07-31 10:04:04'),
(3, 'Science', '2022-08-01 02:13:43', '2022-08-01 02:13:43'),
(4, 'Business Studies', '2022-08-01 02:13:56', '2022-08-01 02:13:56');
