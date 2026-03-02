

CREATE TABLE `academicsubjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `academicyear` varchar(255) NOT NULL,
  `classname` varchar(255) NOT NULL,
  `groupname` varchar(255) NOT NULL,
  `subjectname` varchar(255) NOT NULL,
  `subjectcode` varchar(255) NOT NULL,
  `subjectnative` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



INSERT INTO `academicsubjects` (`id`, `academicyear`, `classname`, `groupname`, `subjectname`, `subjectcode`, `subjectnative`, `created_at`, `updated_at`) VALUES
(396, '2025', 'Ten', 'Science', 'Bangla 1st Paper', '101', NULL, '2025-05-17 14:40:35', '2025-05-17 14:40:35'),
(397, '2025', 'Ten', 'Science', 'Bangla 2nd Paper', '102', NULL, '2025-05-17 14:40:56', '2025-05-17 14:40:56'),
(398, '2025', 'Ten', 'Science', 'English 1st Paper', '107', NULL, '2025-05-17 14:41:22', '2025-05-17 14:41:22'),
(399, '2025', 'Ten', 'Science', 'English 2nd Paper', '108', NULL, '2025-05-17 14:41:52', '2025-05-17 14:41:52'),
(400, '2025', 'Ten', 'Science', 'Mathematics', '109', NULL, '2025-05-17 14:42:15', '2025-05-17 14:42:15'),
(401, '2025', 'Ten', 'Science', 'Physics', '136', NULL, '2025-05-17 14:43:09', '2025-05-17 14:43:09'),
(402, '2025', 'Ten', 'Science', 'Chemistry', '137', NULL, '2025-05-17 14:43:52', '2025-05-17 14:43:52'),
(403, '2025', 'Ten', 'Science', 'Biology', '138', NULL, '2025-05-17 14:44:19', '2025-05-17 14:44:19'),
(404, '2025', 'Ten', 'Science', 'Social Science', '150', NULL, '2025-05-17 14:44:54', '2025-05-17 14:44:54'),
(405, '2025', 'Ten', 'Science', 'Islam', '111', NULL, '2025-05-17 14:45:16', '2025-05-17 14:45:16'),
(406, '2025', 'Ten', 'Science', 'ICT', '154', NULL, '2025-05-17 14:45:43', '2025-05-17 14:45:43'),
(407, '2025', 'Ten', 'Science', 'Higher Math/Agricultrual Studies', '176', NULL, '2025-05-17 14:47:06', '2025-05-17 14:47:06'),
(408, '2025', 'Ten', 'Science', 'Cleanliness', '142', NULL, '2025-05-17 14:47:28', '2025-05-17 14:47:28');

