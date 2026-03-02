
CREATE TABLE `academyclasses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `classname` varchar(255) NOT NULL,
  `classnamenumeric` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `academyclasses` (`id`, `classname`, `classnamenumeric`, `created_at`, `updated_at`) VALUES
(1, 'Play', '', '2023-08-29 01:24:36', '2023-11-02 13:17:11'),
(2, 'Nursery', '', '2023-08-29 01:24:50', '2023-11-02 13:17:16'),
(3, 'One', '', '2023-11-01 19:47:44', '2023-11-02 13:17:27'),
(4, 'Two', NULL, '2023-08-29 01:25:17', '2023-08-29 01:25:17'),
(5, 'Three', NULL, '2023-08-29 01:25:57', '2023-08-29 01:25:57'),
(6, 'Four', NULL, '2023-08-29 01:26:18', '2023-08-29 01:26:18'),
(7, 'Five', NULL, '2023-08-29 01:26:45', '2023-08-29 01:26:45'),
(8, 'Six', NULL, '2023-08-29 01:26:55', '2023-08-29 01:26:55'),
(9, 'Seven', NULL, '2023-08-29 01:27:06', '2023-08-29 01:27:06'),
(10, 'Eight', NULL, '2023-08-29 01:27:27', '2023-08-29 01:27:27'),
(11, 'Nine', NULL, '2023-08-29 01:27:42', '2023-08-29 01:27:42'),
(12, 'Ten', NULL, '2023-08-29 01:28:02', '2023-08-29 01:28:02'),
(13, 'Ex-Ten', NULL, '2023-08-29 01:28:27', '2023-08-29 01:28:27');
