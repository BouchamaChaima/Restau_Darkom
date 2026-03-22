-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 22, 2026 at 11:04 AM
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
-- Database: `restau_darkom`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2023_06_10_061826_create_tables_table', 1),
(6, '2023_06_10_061844_create_reservations_table', 1),
(7, '2023_06_10_061855_create_repas_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `repas`
--

CREATE TABLE `repas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(80) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `decription` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `category` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `repas`
--

INSERT INTO `repas` (`id`, `nom`, `photo`, `decription`, `price`, `category`, `created_at`, `updated_at`) VALUES
(1, 'Tajine', '1686523200_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 169, 'main course', '2023-06-10 12:28:11', '2023-06-11 21:40:00'),
(2, 'Pasta', '1686403773_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 89, 'main course', '2023-06-10 12:29:33', '2023-06-10 12:29:33'),
(3, 'Grilled meat', '1686404886_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 198, 'main course', '2023-06-10 12:48:06', '2023-06-10 12:48:06'),
(5, 'Lasagna', '1686406311_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 120, 'main course', '2023-06-10 13:11:51', '2023-06-10 13:11:51'),
(6, 'Fried fish', '1686406376_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 99, 'main course', '2023-06-10 13:12:56', '2023-06-10 13:12:56'),
(7, 'American salad', '1686523514_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 59, 'Appetizer', '2023-06-10 13:16:44', '2023-06-11 21:45:14'),
(8, 'Spring rolls', '1686406730_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 69, 'Appetizer', '2023-06-10 13:18:50', '2023-06-10 13:18:50'),
(9, 'Salad', '1686406832_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 45, 'Appetizer', '2023-06-10 13:20:32', '2023-06-10 13:20:32'),
(10, 'Salmon sof', '1686406895_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 85, 'Appetizer', '2023-06-10 13:21:35', '2023-06-10 13:21:35'),
(11, 'Vegetable skewer', '1686406982_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 35, 'Appetizer', '2023-06-10 13:23:02', '2023-06-10 13:23:02'),
(12, 'Apple juice', '1686407170_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 29, 'cold beverages', '2023-06-10 13:26:10', '2023-06-10 13:26:10'),
(13, 'Blueberry milkshake', '1686681208_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 69, 'cold beverages', '2023-06-10 13:27:12', '2023-06-13 17:33:28'),
(14, 'Cocktail', '1686407422_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 30, 'cold beverages', '2023-06-10 13:30:22', '2023-06-10 13:30:22'),
(15, 'Melon juice', '1686407520_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 25, 'cold beverages', '2023-06-10 13:32:00', '2023-06-10 13:32:00'),
(16, 'Smoothie berry', '1686407583_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 35, 'cold beverages', '2023-06-10 13:33:03', '2023-06-10 13:33:03'),
(17, 'Chamomile tea', '1686407738_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 49, 'hot beverages', '2023-06-10 13:35:38', '2023-06-10 13:35:38'),
(18, 'Coffee', '1686407792_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 39, 'hot beverages', '2023-06-10 13:36:32', '2023-06-10 13:36:32'),
(19, 'Latte', '1686407858_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 59, 'hot beverages', '2023-06-10 13:37:38', '2023-06-10 13:37:38'),
(20, 'Mint tea', '1686407916_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 29, 'hot beverages', '2023-06-10 13:38:36', '2023-06-10 13:38:36'),
(21, 'Verbena tea', '1686407989_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 39, 'hot beverages', '2023-06-10 13:39:49', '2023-06-10 13:39:49'),
(22, 'Bowl ice', '1686408225_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 45, 'Dessert', '2023-06-10 13:43:45', '2023-06-10 13:43:45'),
(23, 'Nougat', '1686408286_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 45, 'Dessert', '2023-06-10 13:44:46', '2023-06-10 13:44:46'),
(24, 'Orange cake', '1686408338_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 29, 'Dessert', '2023-06-10 13:45:38', '2023-06-10 13:45:38'),
(25, 'Rasberries tart', '1686408378_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 49, 'Dessert', '2023-06-10 13:46:18', '2023-06-10 13:46:18'),
(26, 'Strawberry cake', '1686408425_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 59, 'Dessert', '2023-06-10 13:47:05', '2023-06-10 13:47:05'),
(27, 'Brocoli soup', '1686408500_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 59, 'soups', '2023-06-10 13:48:20', '2023-06-10 13:48:20'),
(28, 'Moroccan Harira', '1686408526_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 79, 'soups', '2023-06-10 13:48:46', '2023-06-10 13:48:46'),
(29, 'Fish soup', '1686408611_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 89, 'soups', '2023-06-10 13:50:11', '2023-06-10 13:50:11'),
(30, 'Pumpkin soup', '1686427396_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 56, 'soups', '2023-06-10 19:03:16', '2023-06-10 19:03:16'),
(31, 'Potato soup', '1686427430_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 55, 'soups', '2023-06-10 19:03:50', '2023-06-10 19:03:50'),
(32, 'Moroccan Couscous', '1686679773_png', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 85, 'main course', '2023-06-13 17:09:33', '2023-06-13 17:09:33'),
(33, 'Choco-Cake', '1686680026_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 25, 'Dessert', '2023-06-13 17:13:46', '2023-06-13 17:13:46'),
(34, 'Pasta salad', '1686680237_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 19, 'Appetizer', '2023-06-13 17:17:17', '2023-06-13 17:17:17'),
(35, 'Mohito', '1686680611_png', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 39, 'cold beverages', '2023-06-13 17:23:31', '2023-06-13 17:23:31'),
(36, 'Hot chocolate', '1686681497_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 75, 'hot beverages', '2023-06-13 17:38:17', '2023-06-13 17:38:17'),
(37, 'Morocca Paysa', '1686681762_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 45, 'soups', '2023-06-13 17:42:42', '2023-06-13 17:42:42'),
(38, 'Moroccan Pastila', '1686908163_jpg', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Et natus illo corrupti suscipit.', 199, 'main course', '2023-06-16 08:36:03', '2023-06-16 08:36:03');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `table_id` bigint(20) UNSIGNED NOT NULL,
  `time_reservation` time NOT NULL,
  `date_reservation` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tables`
--

CREATE TABLE `tables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `num_table` int(11) NOT NULL,
  `seating_capacity` int(11) NOT NULL,
  `prix` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tables`
--

INSERT INTO `tables` (`id`, `num_table`, `seating_capacity`, `prix`, `created_at`, `updated_at`) VALUES
(1, 127, 8, 170, '2023-06-15 09:14:00', '2023-06-15 09:14:00'),
(2, 128, 8, 170, '2023-06-15 09:14:00', '2023-06-15 09:14:00'),
(3, 139, 8, 170, '2023-06-15 09:14:00', '2023-06-15 09:14:00'),
(4, 137, 2, 50, '2023-06-15 09:14:00', '2023-06-15 09:14:00'),
(5, 123, 4, 90, '2023-06-15 09:14:00', '2023-06-15 09:14:00'),
(6, 129, 2, 50, '2023-06-15 09:14:00', '2023-06-15 09:14:00'),
(7, 12, 4, 90, '2023-06-15 09:14:01', '2023-06-15 09:14:01'),
(8, 30, 6, 13, '2023-06-15 09:14:01', '2023-06-15 09:14:01'),
(9, 126, 6, 130, '2023-06-15 09:14:01', '2023-06-15 09:14:01'),
(10, 21, 4, 90, '2023-06-15 09:14:01', '2023-06-15 09:14:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `type` enum('admin','client') NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `repas`
--
ALTER TABLE `repas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservations_user_id_foreign` (`user_id`),
  ADD KEY `reservations_table_id_foreign` (`table_id`);

--
-- Indexes for table `tables`
--
ALTER TABLE `tables`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `repas`
--
ALTER TABLE `repas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tables`
--
ALTER TABLE `tables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_table_id_foreign` FOREIGN KEY (`table_id`) REFERENCES `tables` (`id`),
  ADD CONSTRAINT `reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
