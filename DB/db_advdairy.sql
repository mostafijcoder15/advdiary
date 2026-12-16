-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               5.7.39 - MySQL Community Server (GPL)
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for lawsuit_newabv
CREATE DATABASE IF NOT EXISTS `lawsuit_newabv` /*!40100 DEFAULT CHARACTER SET utf8 */;
USE `lawsuit_newabv`;

-- Dumping structure for table lawsuit_newabv.case_categories
CREATE TABLE IF NOT EXISTS `case_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `case_category` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` tinyint(4) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;

-- Dumping data for table lawsuit_newabv.case_categories: ~5 rows (approximately)
INSERT INTO `case_categories` (`id`, `case_category`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
	(3, 'Arbitration Misc. Case', NULL, 1, '2023-10-26 11:29:40', '2024-02-11 21:18:22'),
	(4, 'Artha Rin Execution Case', NULL, 1, '2023-10-26 11:29:56', '2024-02-11 21:18:32'),
	(5, 'C.R.Case', NULL, 1, '2023-10-27 05:00:14', '2024-02-11 21:18:44'),
	(6, 'Criminal Appeal', NULL, 1, '2024-02-11 21:19:02', '2024-02-11 21:19:02'),
	(7, 'Civil case -M1', 3, 1, '2024-02-12 11:58:47', '2024-02-13 11:07:50'),
	(9, 'mmmmm', 6, 1, '2024-02-12 21:16:21', '2024-02-12 21:16:21'),
	(10, 'M2', 3, 1, '2024-02-13 11:08:02', '2024-02-13 11:08:02');

-- Dumping structure for table lawsuit_newabv.case_next_schedules
CREATE TABLE IF NOT EXISTS `case_next_schedules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `case_registration_id` int(11) NOT NULL,
  `next_date_old` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `next_date` datetime DEFAULT NULL,
  `case_rejon` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remark` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `case_document` text COLLATE utf8mb4_unicode_ci,
  `file_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_extention` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table lawsuit_newabv.case_next_schedules: ~58 rows (approximately)
INSERT INTO `case_next_schedules` (`id`, `case_registration_id`, `next_date_old`, `next_date`, `case_rejon`, `payment`, `remark`, `status`, `case_document`, `file_name`, `file_extention`, `created_at`, `updated_at`) VALUES
	(1, 1, '10-08-2023', NULL, 'Hearing', '500', NULL, 1, 'uploads/casedocument/1691315977-Case-list.png', '1691315977-Case-list.png', 'png', '2023-08-06 09:59:37', '2023-08-06 10:00:22'),
	(2, 1, '15-08-2023', NULL, 'Hearing', NULL, NULL, 1, '', '', '', '2023-08-06 10:01:26', '2023-08-06 10:01:26'),
	(3, 7, '15-08-2023', NULL, 'Hearing', '500', NULL, 4, '', '', '', '2023-08-06 10:17:53', '2023-10-27 20:46:35'),
	(4, 2, '20-08-2023', NULL, 'Hearing', NULL, NULL, 4, '', '', '', '2023-08-06 10:26:13', '2023-10-27 20:58:29'),
	(5, 3, '25-08-2023', NULL, 'Hearing', NULL, NULL, 1, '', '', '', '2023-08-06 10:59:35', '2023-08-06 10:59:35'),
	(6, 3, '30-08-2023', NULL, 'Hearing', NULL, NULL, 1, '', '', '', '2023-08-06 11:01:10', '2023-08-06 11:01:10'),
	(7, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:01', '2023-08-09 10:20:01'),
	(8, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:03', '2023-08-09 10:20:03'),
	(9, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:04', '2023-08-09 10:20:04'),
	(10, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:04', '2023-08-09 10:20:04'),
	(11, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:05', '2023-08-09 10:20:05'),
	(12, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:06', '2023-08-09 10:20:06'),
	(13, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:07', '2023-08-09 10:20:07'),
	(14, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:08', '2023-08-09 10:20:08'),
	(15, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:08', '2023-08-09 10:20:08'),
	(16, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:08', '2023-08-09 10:20:08'),
	(17, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:08', '2023-08-09 10:20:08'),
	(18, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:08', '2023-08-09 10:20:08'),
	(19, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:09', '2023-08-09 10:20:09'),
	(20, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:10', '2023-08-09 10:20:10'),
	(21, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:10', '2023-08-09 10:20:10'),
	(22, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:10', '2023-08-09 10:20:10'),
	(23, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:10', '2023-08-09 10:20:10'),
	(24, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:10', '2023-08-09 10:20:10'),
	(25, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:11', '2023-08-09 10:20:11'),
	(26, 14, '13-08-2023', NULL, 'যুক্তিতর্ক', NULL, NULL, 1, '', '', '', '2023-08-09 10:20:12', '2023-08-09 10:20:12'),
	(27, 7, '30-08-2023', NULL, 'none', NULL, NULL, 1, '', '', '', '2023-09-29 17:09:02', '2023-09-29 17:09:02'),
	(28, 7, '30-09-2023', NULL, 'None', NULL, NULL, 1, '', '', '', '2023-09-29 17:09:21', '2023-09-29 17:09:21'),
	(29, 7, '02-10-2023', NULL, 'none', NULL, NULL, 1, '', '', '', '2023-09-29 17:10:58', '2023-09-29 17:10:58'),
	(30, 7, '06-10-2023', NULL, 'hearing', NULL, NULL, 1, '', '', '', '2023-10-05 09:35:16', '2023-10-05 09:35:16'),
	(31, 7, '07-10-2023', NULL, 'hearing', NULL, NULL, 1, '', '', '', '2023-10-05 11:11:13', '2023-10-05 11:11:13'),
	(32, 7, '09-10-2023', NULL, 'none', NULL, NULL, 1, '', '', '', '2023-10-09 15:57:31', '2023-10-09 15:57:31'),
	(33, 7, '10-10-2023', NULL, 'none', NULL, NULL, 1, '', '', '', '2023-10-09 15:58:08', '2023-10-09 15:58:08'),
	(34, 7, '11-10-2023', NULL, 'none', NULL, NULL, 1, '', '', '', '2023-10-09 15:58:57', '2023-10-09 15:58:57'),
	(35, 7, '12-10-2023', NULL, 'none', NULL, NULL, 1, '', '', '', '2023-10-09 15:59:29', '2023-10-09 15:59:29'),
	(36, 19, '16-10-2023', NULL, 'fsadf', 'refdsa', NULL, 1, '', '', '', '2023-10-15 12:56:55', '2023-10-15 12:56:55'),
	(37, 19, '17-10-2023', NULL, 'ddd', '44', NULL, 1, '', '', '', '2023-10-15 17:59:19', '2023-10-15 17:59:19'),
	(38, 19, '19-10-2023', NULL, 'fds', '44', NULL, 1, '', '', '', '2023-10-15 18:00:28', '2023-10-15 18:00:28'),
	(39, 20, '17-10-2023', NULL, 'fds', '44', NULL, 1, '', '', '', '2023-10-15 18:00:47', '2023-10-15 18:00:47'),
	(40, 19, '16-10-2023', NULL, 'dsdf', NULL, NULL, 1, '', '', '', '2023-10-15 18:03:16', '2023-10-15 18:03:16'),
	(41, 7, '16-10-2023', NULL, 'hhh', NULL, NULL, 1, '', '', '', '2023-10-15 18:06:27', '2023-10-15 18:06:27'),
	(42, 2, '18-10-2023', NULL, 'sss', NULL, NULL, 6, '', '', '', '2023-10-15 18:06:55', '2023-10-27 21:00:41'),
	(43, 20, '18-10-2023', NULL, '55', NULL, NULL, 1, '', '', '', '2023-10-15 18:07:01', '2023-10-15 18:07:01'),
	(44, 7, '18-10-2023', NULL, 'ddd', NULL, NULL, 1, '', '', '', '2023-10-17 06:17:36', '2023-10-17 06:17:36'),
	(45, 20, '20-10-2023', NULL, 'Ggg', '677', NULL, 1, '', '', '', '2023-10-19 01:35:40', '2023-10-19 01:35:40'),
	(46, 19, '19-10-2023', NULL, 'Dff', '890', NULL, 1, '', '', '', '2023-10-19 01:36:10', '2023-10-19 01:36:10'),
	(47, 7, '20-10-2023', NULL, 'aaa', NULL, NULL, 1, '', '', '', '2023-10-19 17:12:20', '2023-10-23 15:52:56'),
	(48, 2, '23-10-2023', NULL, 'ddd', NULL, NULL, 2, '', '', '', '2023-10-19 17:13:07', '2023-10-27 21:00:48'),
	(49, 20, '21-10-2023', NULL, 'Vv', '6', NULL, 1, '', '', '', '2023-10-20 08:17:29', '2023-10-20 08:17:29'),
	(50, 19, '20-10-2023', NULL, 'Vb', NULL, NULL, 1, '', '', '', '2023-10-20 08:17:44', '2023-10-20 08:17:44'),
	(51, 7, '04-11-2023', NULL, 'test', NULL, NULL, 2, '', '', '', '2023-10-27 20:19:10', '2023-10-27 20:19:10'),
	(52, 2, '03-11-2023', NULL, 't2', '10', 'test', 4, '', '', '', '2023-10-27 20:20:12', '2023-10-28 00:49:59'),
	(53, 5, '03-11-2023', NULL, 'Status Test', NULL, 'S', 5, '', '', '', '2023-10-27 21:38:13', '2023-10-27 21:38:13'),
	(54, 2, '31-10-2023', NULL, 'teeeeee', NULL, 'errer', 5, '', '', '', '2023-10-28 00:52:47', '2023-10-28 00:52:47'),
	(55, 24, '15-11-2023', '2023-11-24 00:00:00', 'judgement test', '3000', NULL, 4, 'uploads/casedocument/1699033243-6.jpg', '1699033243-6.jpg', 'jpg', '2023-11-03 11:40:43', '2023-11-22 09:44:44'),
	(56, 22, '30-11-2023', NULL, 'test', NULL, NULL, 7, '', '', '', '2023-11-19 20:24:21', '2023-11-19 20:24:21'),
	(57, 9, '23-11-2023', NULL, 'test', '500', NULL, 1, '', '', '', '2023-11-20 21:49:15', '2023-11-20 21:49:15'),
	(58, 9, '30-11-2023', NULL, 't2', '700', NULL, 1, '', '', '', '2023-11-20 21:49:53', '2023-11-20 21:49:53'),
	(59, 21, NULL, '2023-11-27 00:00:00', 'test', NULL, NULL, 1, '', '', '', '2023-11-21 19:57:25', '2023-11-21 19:59:47'),
	(60, 24, NULL, '2023-11-24 00:00:00', 'sms', '100', NULL, 4, '', '', '', '2023-11-22 21:19:09', '2023-11-22 21:19:09'),
	(61, 24, NULL, '2023-11-25 00:00:00', 'test', NULL, NULL, 4, '', '', '', '2023-11-24 05:07:49', '2023-11-24 05:07:49'),
	(62, 25, NULL, '2024-02-25 00:00:00', 'Testing next date 12', '340', 'r1 22', 2, 'uploads/casedocument/1716655876-5.jpg', '1708309262-3.jpg', 'jpg', '2024-02-18 20:21:02', '2024-05-25 10:51:16'),
	(63, 28, NULL, '2024-06-10 00:00:00', 'Jomi Demand Case', '2000', 'Tset Next Case', 1, '', '', '', '2024-05-31 23:15:02', '2024-05-31 23:15:02'),
	(64, 28, NULL, '2024-06-17 00:00:00', 'Update next case successfully', '2000', 'Tset Next Case', 1, '', '', '', '2024-06-01 00:02:27', '2024-06-01 00:31:02'),
	(65, 28, NULL, '2024-06-10 00:00:00', 'Adalot obomanona', '2000', 'Tset Next Case', 1, '', '', '', '2024-06-01 04:02:58', '2024-06-01 04:02:58');

-- Dumping structure for table lawsuit_newabv.case_registrations
CREATE TABLE IF NOT EXISTS `case_registrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `case_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `client_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `other_side` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cort_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment` int(11) DEFAULT NULL,
  `mobile_no` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `case_date` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `next_date_old` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `next_date` datetime DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table lawsuit_newabv.case_registrations: ~19 rows (approximately)
INSERT INTO `case_registrations` (`id`, `user_id`, `case_number`, `category_id`, `client_name`, `other_side`, `cort_name`, `payment`, `mobile_no`, `case_date`, `next_date_old`, `next_date`, `status`, `created_at`, `updated_at`) VALUES
	(2, 3, '102/23', 5, 'Rased', 'kader', 'Chittagong Judge Court', 0, '01813672677', '02-08-2023', '28-11-2023', NULL, 1, '2023-08-06 10:02:50', '2023-11-18 09:32:08'),
	(5, 3, '105/23', NULL, 'Halim', 'Jamal Uddin', 'CMM, Dhaka', 0, '01813672677', '04-08-2023', '06-10-2023', NULL, 1, '2023-08-06 10:05:30', '2023-10-27 21:38:13'),
	(6, 3, '215/23', NULL, 'Harun', 'Masud', 'Chittagong Judge Court', 0, '01813672677', '04-08-2023', NULL, NULL, 1, '2023-08-06 10:06:37', '2023-08-06 10:06:37'),
	(7, 3, '100/23', 3, 'Rakib', 'Belal', 'CMM, Dhaka', 0, '01813672677', '05-08-2023', '30-10-2023', NULL, 1, '2023-08-06 10:08:03', '2023-10-27 20:46:35'),
	(8, 3, '115/23', NULL, 'Latif', 'Jamal', 'CMM, Dhaka', 0, '01813672677', '05-08-2023', NULL, NULL, 1, '2023-08-06 10:11:40', '2023-08-06 10:11:40'),
	(9, 3, '109/23', 3, 'Rakib', 'Sakil', 'Chittagong Judge Court', 1000, '01813672677', '06-08-2023', '30-11-2023', NULL, 1, '2023-08-06 10:13:33', '2023-11-20 21:50:30'),
	(10, 3, '111/23', NULL, 'Barek', 'Hakim', 'Chittagong Judge Court', 0, '01813672677', '05-08-2023', NULL, NULL, 1, '2023-08-06 10:16:14', '2023-08-06 10:16:14'),
	(11, 3, '112/23', NULL, 'Rahim', 'Badol', 'CMM, Dhaka', 0, '01813672677', '06-08-2023', NULL, NULL, 1, '2023-08-06 10:17:14', '2023-08-06 10:17:14'),
	(12, 6, '02', NULL, 'Salahuddin', 'Government', 'Cmc', 200, '07277912866', '11-08-2023', NULL, NULL, 1, '2023-08-08 16:04:27', '2023-08-08 16:04:27'),
	(13, 8, '101/23', NULL, 'Rased', 'Kaled', 'Dhaka Judge Court', 0, '01813672677', '05-08-2023', NULL, NULL, 1, '2023-08-09 09:30:35', '2023-08-09 09:30:35'),
	(16, 7, 'CR-556/18', NULL, 'Rina Akter Nayan', 'The other side  name here', 'CMM-3, Ctg', 0, '01816809097', '30-07-2023', NULL, NULL, 1, '2023-08-17 05:38:06', '2023-08-17 05:44:13'),
	(17, 7, 'ST-2569/17', NULL, 'Azizul Hoque, Abul Bashar', 'The other side  name here', 'SJM-1, Ctg', 0, '01816809097', '30-07-2023', NULL, NULL, 1, '2023-08-17 05:47:19', '2023-08-17 05:47:19'),
	(18, 3, 'mamla 120', NULL, 'Manik', 'Kalam', 'CMM-3, Ctg', 0, '01813672677', '17-08-2023', NULL, NULL, 1, '2023-08-17 17:19:42', '2023-08-17 17:19:42'),
	(19, 9, 'fda', NULL, 'ffdafd', 'fdsafds01728926770', 'jodge court', 44, '01728926770', '10-10-2023', '25-10-2023', '2023-11-25 09:48:48', 1, '2023-10-15 12:56:42', '2023-10-20 08:17:44'),
	(20, 9, '432', NULL, 'efsfdsf', 'fdsfds', 'fdsfs', 44, '01728926770', '11-10-2023', '18-11-2023', '2023-11-26 09:43:51', 2, '2023-10-15 18:00:03', '2023-12-05 20:39:13'),
	(21, 3, '202/2023', NULL, 'Mostafijur Rahman', 'Kamal', 'CMM', 10000, '098765432111', '19-10-2023', NULL, '2023-11-26 00:00:00', 1, '2023-10-26 20:58:35', '2023-11-21 19:59:47'),
	(22, 3, '203/23', NULL, 'Dulal', 'Khokon', 'Test', 5000, '019191919191', '31-10-2023', '30-11-2023', NULL, 7, '2023-10-26 21:08:37', '2023-11-19 20:24:21'),
	(23, 3, '204/23', 4, 'Mozi', 'jamal', 'HG', 6000, '09876543234', '31-10-2023', NULL, NULL, 4, '2023-10-26 21:33:47', '2023-11-18 09:28:46'),
	(24, 3, '205/23', 4, 'Hela Mahmud', 'Tutul', 'CMSS', 100, '01716543089, 01710363223', '29-10-2023', '15-11-2023', '2023-11-26 00:00:00', 4, '2023-10-26 22:14:37', '2023-11-25 21:17:53'),
	(25, 3, '202/555', 5, 'gggg', 'kkkk', 'CMSS', 0, '01716543089', '09-02-2024', NULL, '2024-02-25 00:00:00', 2, '2024-02-18 08:44:41', '2024-05-25 10:05:00'),
	(26, 3, '369/2024', 7, 'Mizanur Rahman', 'Test case2', 'Dhaka JC2', 100, '017171717171,018181665443,01818181818', '23-02-2024', NULL, NULL, NULL, '2024-02-23 09:14:56', '2024-02-23 09:30:26'),
	(27, 3, '404/420', 2, 'Api Case', 'Dhaka', 'Juditial Coart', 0, '09876554433', '31-05-2024', NULL, NULL, NULL, '2024-05-30 23:32:50', '2024-05-30 23:32:50'),
	(28, 3, '500/525', 3, 'Api Case 2', 'Dhaka', 'Juditial Coart', 200, '08765432223', '01-06-2024', NULL, '2024-06-10 00:00:00', 1, '2024-05-31 23:06:22', '2024-06-01 04:02:58');

-- Dumping structure for table lawsuit_newabv.client_categories
CREATE TABLE IF NOT EXISTS `client_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_category` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;

-- Dumping data for table lawsuit_newabv.client_categories: ~5 rows (approximately)
INSERT INTO `client_categories` (`id`, `client_category`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'Advocate', 1, '2023-10-27 09:14:51', '2023-10-27 09:14:51'),
	(2, 'Criminal Misc Petition', 1, '2023-10-26 11:02:01', '2023-10-26 11:04:13'),
	(3, 'Civil Petition', 1, '2023-10-26 11:04:28', '2023-10-26 11:04:28'),
	(4, 'Civil Misc Petition 2', 1, '2023-10-26 11:04:40', '2023-10-26 11:06:13'),
	(5, 'Writ case', 1, '2023-10-26 11:05:51', '2023-10-26 11:05:51');

-- Dumping structure for table lawsuit_newabv.cronjob_logs
CREATE TABLE IF NOT EXISTS `cronjob_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `time` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table lawsuit_newabv.cronjob_logs: ~0 rows (approximately)

-- Dumping structure for table lawsuit_newabv.email_validation_otps
CREATE TABLE IF NOT EXISTS `email_validation_otps` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `expiry` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Dumping data for table lawsuit_newabv.email_validation_otps: ~0 rows (approximately)

-- Dumping structure for table lawsuit_newabv.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table lawsuit_newabv.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table lawsuit_newabv.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table lawsuit_newabv.jobs: ~0 rows (approximately)

-- Dumping structure for table lawsuit_newabv.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table lawsuit_newabv.migrations: ~6 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_resets_table', 1),
	(3, '2019_08_19_000000_create_failed_jobs_table', 1),
	(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(5, '2023_03_17_031016_create_case_registrations', 1),
	(6, '2023_03_24_031907_create_case_next_schedules_table', 1);

-- Dumping structure for table lawsuit_newabv.password_resets
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table lawsuit_newabv.password_resets: ~0 rows (approximately)

-- Dumping structure for table lawsuit_newabv.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table lawsuit_newabv.personal_access_tokens: ~7 rows (approximately)
INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
	(1, 'App\\Models\\User', 3, 'advdairy-login', 'i3NschoGZlE82OgtqbFocUdT71g0PNGXt40PoiwkAnHeFkpw7K2Eq8jtsEsUCgmm', '["*"]', NULL, NULL, '2024-05-23 21:53:25', NULL),
	(2, 'App\\Models\\User', 3, 'advdairy-login', '1lkPf0n6Qq5np06ZTwTYSCJ1VkLDcMAYQcuRS0sEVUjY43Ce7wZ2wbTDqVpcfLi1', '["*"]', NULL, NULL, '2024-05-23 22:50:53', NULL),
	(5, 'App\\Models\\User', 3, 'app-login-portal', 'o210EyyG2GAmsAFGwAFgtwDRYBNWBIU9jMutb9I05u2Gcl9uGHLtjFWIm5HzoXiP', '["*"]', NULL, NULL, '2024-05-24 06:28:31', NULL),
	(6, 'App\\Models\\User', 22, 'app-login-portal', 'FH0sVcMfD6XIJx7Hj8qjwuYWC7iHOj16HkI55iGcAHhpNlw2QE1gRhwUouq0wjxe', '["*"]', NULL, NULL, '2024-05-24 06:33:10', NULL),
	(7, 'App\\Models\\User', 23, 'app-login-portal', 'baWhIVMyMfvPQDKo5jickpHv2DzVTBgp1rPrD1AyblmJBe9a6Xaa3mjf2EJ2yvUu', '["*"]', NULL, NULL, '2024-05-24 06:45:13', NULL),
	(8, 'App\\Models\\User', 3, 'app-login-portal', 'nW0NSJaatwoAzE33tB4fAYHaBCBgDfDwxa7wjNhC5IvwLUASPP6LP5svo358Rqmg', '["*"]', NULL, NULL, '2024-05-30 17:55:24', NULL),
	(9, 'App\\Models\\User', 3, 'app-login-portal', 'tGybgMqEL6phHmeS46gevLfMSsWj6PU6rUOq8dcLB6q6dEINNWeijeOMy4KsyyzT', '["*"]', '2024-06-01 20:40:39', NULL, '2024-05-30 20:55:27', NULL);

-- Dumping structure for table lawsuit_newabv.status_settings
CREATE TABLE IF NOT EXISTS `status_settings` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Dumping data for table lawsuit_newabv.status_settings: ~9 rows (approximately)
INSERT INTO `status_settings` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'Pending', 1, '2023-10-30 21:56:40', '2023-10-30 21:56:40'),
	(2, 'Stay', 1, '2023-11-01 11:52:45', '2023-11-01 11:52:45'),
	(3, 'Injunction', 1, '2023-11-02 10:01:26', '2023-11-02 10:01:26'),
	(4, 'Status quo', 1, '2023-11-02 10:02:03', '2023-11-02 10:02:03'),
	(5, 'Dismiss', 1, '2023-11-02 10:02:30', '2023-11-18 10:33:03'),
	(6, 'Compromise', 1, '2023-11-02 10:02:55', '2023-11-02 10:02:55'),
	(7, 'Judgment and Order', 1, '2023-11-02 10:04:15', '2023-11-02 10:04:15'),
	(8, 'P.H (Premtory Hearing)', 1, '2023-11-02 10:08:28', '2023-11-02 10:08:28'),
	(9, 'F.H (Further Hearing)', 1, '2023-11-02 10:09:11', '2023-11-02 10:09:11');

-- Dumping structure for table lawsuit_newabv.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ref_id` bigint(20) DEFAULT NULL,
  `category_id` bigint(20) DEFAULT NULL,
  `ref_user` bigint(20) DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT '0',
  `reg_date_old` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reg_date` datetime DEFAULT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `pass_reset_code` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table lawsuit_newabv.users: ~17 rows (approximately)
INSERT INTO `users` (`id`, `ref_id`, `category_id`, `ref_user`, `name`, `email`, `status`, `reg_date_old`, `reg_date`, `phone`, `user_type`, `user_image`, `address`, `pass_reset_code`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, NULL, NULL, NULL, 'Web Solution', 'websolutioninfo24@gmail.com', 1, NULL, '2023-11-18 15:50:33', '01813672677', '2', 'uploads/users/1699031873-3.jpg', 'Dhaka', NULL, NULL, '$2y$10$j6Q35o65Qh/pxEYHkvblEOLVs6e/C09HPziMA0V1l3IFllq6iFrh6', NULL, NULL, '2023-11-03 11:17:54'),
	(3, NULL, NULL, 5, 'Masud Rana', 'mmgbd21@gmail.com', 1, '06-08-2023', '2023-08-06 15:50:37', '01911253475', '1', NULL, 'Chittagong', NULL, NULL, '$2y$10$ARQIHRdFzcVUfljEyYTW4OAwb2OMSoQ.BirJzCKPuI/zl5xuOoliW', NULL, '2023-08-06 09:46:24', '2024-05-30 18:09:59'),
	(4, 1, NULL, NULL, 'Korim', 'korim@gmail.com', 1, '06-08-2023', '2023-08-06 15:50:37', '01911253475', '4', NULL, 'Dhaka', NULL, NULL, '$2y$10$s7inQ1PcsRsbxY4V05tFj.vcKye2zLAK3satn3CfqT1EhBLT.i6TG', NULL, '2023-08-06 10:29:48', '2023-08-06 10:29:48'),
	(5, 1, NULL, NULL, 'Masud Rana', 'mashudctg76@gmail.com', 1, '06-08-2023', '2023-08-06 15:50:37', '01911253475', '4', NULL, 'Chittagong', NULL, NULL, '$2y$10$N69B85pyxj952y4ALOGyjefZxrn5Gp8HD5bY7rkRjhk5nj5dq.ONS', NULL, '2023-08-06 10:35:21', '2023-08-06 10:35:21'),
	(6, NULL, NULL, 5, 'Mostafijur Rahman', 'm@gmail.com', 1, '08-08-2023', '2023-08-06 15:50:37', '01870616262', '1', NULL, 'Chittagong', NULL, NULL, '$2y$10$CxHPkmCDdELOAPWXztUA5.9JjLlarBbnFoOcwWD4KbQWNbNozl6zO', NULL, '2023-08-08 11:35:01', '2023-08-08 11:35:13'),
	(7, NULL, NULL, 5, 'Adv Abdul Aziz', 'adv.azizctg@gmail.com', 1, '09-08-2023', '2023-08-09 15:50:37', '01816809097', '1', NULL, 'Chittagong', NULL, NULL, '$2y$10$nBSym9tuNiufZKFv9GuIZuuhNH55IQRHbz0Vcnh.SECcFwk6KEMpO', NULL, '2023-08-09 09:14:07', '2023-08-09 09:14:16'),
	(8, NULL, NULL, 1, 'Adv Mazharul Quddus', 'mazharulquddus@gmail.com', 1, '05-08-2023', '2023-08-05 15:50:37', '01675799347', '1', NULL, 'Suite: W-503 (Level-5), Dr. Nawab Ali Tower,\r\n24, Purana Paltan, Dhaka-1000', NULL, NULL, '$2y$10$Mgdc2Y7jnBvrWZBJJLX5Z.uYxAtE0kgZ.a45iKMgHSZur7fhqCe8K', NULL, '2023-08-09 09:26:24', '2023-08-09 09:26:47'),
	(9, NULL, NULL, 1, 'Omar Faruk', 'omarfaruk1.bd@gmail.com', 1, '13-08-2023', '2023-08-18 15:52:03', '01728926770', '1', 'uploads/users/1683128726-a.jpg', NULL, '', NULL, '$2y$10$n5vLLjaDJChn1ZSSYCgswew3NbamJupMVI6GCQcPEw2Oxx73ThwP2', NULL, '2023-08-13 14:03:42', '2023-08-13 14:20:17'),
	(10, NULL, NULL, 1, 'Demo User', 'rumbd71@gmail.com', 1, '14-08-2023', '2023-08-14 15:51:07', '01813672677', '1', NULL, 'Dhaka', '', NULL, '$2y$10$WT.I.B3q8w2HVGVaTjGZz.TgoC03A5PxZ7xxjSLp7xoMrE67NXMkW', NULL, '2023-08-14 10:10:00', '2023-08-23 16:44:25'),
	(11, NULL, NULL, 1, 'Demo User2', 'hostsolutionbd24@gmail.com', 1, '14-08-2023', '2023-08-14 15:52:27', '01813672677', '1', NULL, NULL, NULL, NULL, '$2y$10$VlxfQz4qpqeHYYIgI/xwVemfRGNUajqpbMYsrGb.Rl/fG4TFTrj/S', NULL, '2023-08-14 10:59:33', '2023-08-14 11:01:16'),
	(12, NULL, NULL, NULL, 'carlkeir741777', 'carl-keir98@hotmail.com', 0, 'NW', '2023-09-16 15:52:34', '0676 201 74 45', '1', NULL, NULL, NULL, NULL, '$2y$10$S0yFur/o1R1t2SszeQVB8.AfhxF53J3JbY.Ce8kke2rCsFXKPFCQG', NULL, '2023-09-30 12:33:26', '2023-09-30 12:33:26'),
	(13, NULL, NULL, 1, 'fredricksanches', 'catherineshelly4241@1secmail.org', 0, 'UW', '2023-09-18 15:52:36', '03.24.03.63.50', '2', NULL, NULL, NULL, NULL, '$2y$10$vkH78bsOEeeramXlaS1gd.uw77gu51lzCk.csscqjSlzbRamMy9hC', NULL, '2023-10-10 13:41:32', '2023-10-27 10:14:11'),
	(14, NULL, NULL, 5, 'Mostafijur', 'mr@gmail.com', 0, '23-10-2023', '2023-10-18 15:52:38', '01716543222', '3', NULL, 'Dhaka', NULL, NULL, '$2y$10$rEVWN54cZxrsMU7uQ.MhQ.xawCIdAv73A9wXPnyxrygDYSsGjbgZC', NULL, '2023-10-27 09:36:24', '2023-10-27 09:36:24'),
	(15, NULL, NULL, 4, 'nnnn', 'info@studypress.org', 1, '23-10-2023', '2023-10-28 15:52:55', '01716543666', '5', NULL, 'Dhaka', NULL, NULL, '$2y$10$piTJHuAblgayrLpzAloYAOsf1eXhM3YM6j0jvBDR.7MfKhkKhaiNW', NULL, '2023-10-27 09:48:12', '2023-10-27 09:51:24'),
	(16, NULL, 1, 1, 'Ksmsl', 'k@gmail.com', 1, NULL, '2023-11-18 10:40:36', '01716543089', '1', NULL, NULL, NULL, NULL, '$2y$10$BfITmRUSkDja52DX2sQaOuFPTX0bhR2sKZfdqeVWRcf1KWvjCoa6O', NULL, '2023-11-18 04:40:36', '2023-11-18 04:41:48'),
	(17, NULL, NULL, 5, 'Saddam', 's@gmail.com', 0, NULL, '2023-11-18 11:01:12', '01670442173', '1', NULL, 'Dhaka', NULL, NULL, '$2y$10$ij/YfhrB8xYwGp1ATe0RwujOhgv/JxKDy7E8JvZNmBojetzUpxLWm', NULL, '2023-11-18 05:01:12', '2023-11-18 05:01:12'),
	(18, NULL, NULL, 5, 'Ershad', 'e@studypress.org', 0, NULL, '2023-11-18 11:02:40', '01712333344', '1', NULL, 'Dhaka', NULL, NULL, '$2y$10$IzRmNydmpRq5PM56otbSSOCHtm5Jl5Q7RBGnVKE7CK0Rd.gZ4jKG2', NULL, '2023-11-18 05:02:40', '2023-11-18 05:02:40'),
	(19, NULL, 1, 5, 'Gony', 'g@studypress.org', 0, NULL, '2023-11-18 11:07:44', '01716543222', '1', NULL, 'Dhak', NULL, NULL, '$2y$10$3Iw1ucrgvBZbpEF8sfjdiuESW/CR6K97fEL/xe3fclltlZdoN5j6O', NULL, '2023-11-18 05:07:44', '2023-11-18 05:07:44'),
	(20, NULL, NULL, NULL, 'Anis', 'nahid@eduaid.net', 0, NULL, '2023-11-25 11:09:21', '01713456789', '1', NULL, NULL, NULL, NULL, '$2y$10$j9rNQgd/.Bf2wZfF8TGrDeHDxyXuZRq3Bdo0ORR38QbDOxKKUh42G', NULL, '2023-11-25 05:09:21', '2023-11-25 05:09:21'),
	(21, NULL, NULL, NULL, 'ddadad', 'admin@mail.com', 0, NULL, '2023-11-25 11:11:34', '01654321234', '1', NULL, NULL, NULL, NULL, '$2y$10$sRiJr5ms5ugYkU.AmlH3bua.CS2HF3HH9BbtdTC6ynwA3jZ3/rR/a', NULL, '2023-11-25 05:11:34', '2023-11-25 05:11:34'),
	(22, NULL, NULL, NULL, 'Mostafijur', 'test2@gmail.com', 0, NULL, '2024-05-24 00:00:00', '09876543236', '1', NULL, NULL, NULL, NULL, '$2y$10$2a1qUg7Ulk.w4BeAv.zc2OSxyGwphz7Y30idDBimmAnJVZ4.c2sf.', NULL, '2024-05-24 06:33:09', '2024-05-24 06:33:09'),
	(23, NULL, NULL, NULL, 'Mostafijur Rahman', 'test3@gmail.com', 0, NULL, '2024-05-24 00:00:00', '09876543236', '1', NULL, NULL, NULL, NULL, '$2y$10$UyRJGVLQICZ8g5s69/08O.fymSpkF14Ph8/GjnmnTUwqznvbaxAs.', NULL, '2024-05-24 06:45:13', '2024-05-24 06:45:13');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
