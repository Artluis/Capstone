USE group3db;
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 12, 2024 at 06:07 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `group3db`
--

-- --------------------------------------------------------


--
-- Table structure for table `adminpost`
--

CREATE TABLE `adminpost` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `post_type` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adminpost`
--

INSERT INTO `adminpost` (`id`, `name`, `post_type`, `description`, `image_path`, `timestamp`) VALUES
(1, 'Officer Ernest Jan', 'Acknowledgement', 'sample admin post', 'uploads/Screenshot 2024-06-20 230119.png', '2024-07-16 05:17:30'),
(2, 'Officer Ernest Jan', 'Acknowledgement', 'image sample', 'uploads/Screenshot 2024-04-03 221137.png', '2024-07-16 06:16:53'),
(3, 'Officer Ernest Jan', 'Barangay Activities', 'feeding programm', 'uploads/Screenshot 2024-04-04 081047.png', '2024-07-16 06:59:13'),
(4, ' User', 'Barangay Activities', 'asdasdasdasdasd', 'uploads/1341235.png', '2024-07-27 15:08:23'),
(5, 'Art luis', 'Barangay Activities', 'sample post', 'uploads/lol.jpg', '2024-08-28 02:15:12');

-- --------------------------------------------------------

--
-- Table structure for table `audit_log`
--

CREATE TABLE `audit_log` (
  `id` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `usertype` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` varchar(255) NOT NULL,
  `timeDate` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_log`
--

INSERT INTO `audit_log` (`id`, `users_id`, `usertype`, `username`, `action`, `details`, `timeDate`) VALUES
(837, 77, 'user', 'group3bsit3h', 'DELETE', 'Account has been deleted', '2023-12-15 10:35:25'),
(838, 79, 'user', 'userski', 'INSERT', 'Account has been registered', '2023-12-15 10:37:39'),
(839, 79, 'user', 'userski', 'UPDATE', 'Account has been updated', '2023-12-15 10:38:00'),
(840, 79, 'user', 'userski', 'LOGIN', 'User logged in successfully', '2023-12-15 10:38:10'),
(841, 79, 'user', 'userski', 'UPDATE', 'Account has been updated', '2023-12-15 10:38:59'),
(842, 79, 'user', 'userski', 'UPDATE', 'Account has been updated', '2023-12-15 10:39:11'),
(843, 79, 'user', 'userski', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 10:41:12'),
(844, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 10:41:24'),
(845, 80, 'user', 'group3bsit3h1', 'INSERT', 'Account has been registered', '2023-12-15 10:44:26'),
(846, 80, 'user', 'group3bsit3h1', 'DELETE', 'Account has been deleted', '2023-12-15 10:44:55'),
(847, 81, 'user', 'group3bsit3h', 'INSERT', 'Account has been registered', '2023-12-15 10:45:39'),
(848, 81, 'admin', 'group3bsit3heyy', 'UPDATE', 'Account has been updated', '2023-12-15 10:46:01'),
(849, 76, 'admin', 'adminskie', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 10:46:09'),
(850, 81, 'admin', 'group3bsit3heyy', 'LOGIN', 'User logged in successfully', '2023-12-15 10:46:18'),
(851, 81, 'admin', 'group3bsit3heyy', 'DELETE', 'Account has been deleted', '2023-12-15 10:46:30'),
(852, 79, 'user', 'userski', 'LOGIN', 'User logged in successfully', '2023-12-15 11:37:28'),
(853, 79, 'user', 'userski', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 11:47:09'),
(854, 79, 'user', 'userski', 'UPDATE', 'Account has been updated', '2023-12-15 11:47:21'),
(855, 79, 'user', 'userski', 'UPDATE', 'Account has been updated', '2023-12-15 11:47:37'),
(856, 79, 'user', 'userski', 'UPDATE', 'Account has been updated', '2023-12-15 11:47:44'),
(857, 79, 'user', 'userski', 'LOGIN', 'User logged in successfully', '2023-12-15 11:47:47'),
(858, 79, 'user', 'userski', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 11:47:49'),
(859, 76, 'admin', 'adminskie', 'FAILED_LOGIN', 'Login failed for user rernestjan@gmail.com', '2023-12-15 11:57:24'),
(860, 76, 'admin', 'adminskie', 'FAILED_LOGIN', 'Login failed for user rernestjan@gmail.com', '2023-12-15 11:57:30'),
(861, 76, 'admin', 'adminskie', 'FAILED_LOGIN', 'Login failed for user rernestjan@gmail.com', '2023-12-15 11:57:36'),
(862, 76, 'admin', 'adminskie', 'UPDATE', 'Account has been updated', '2023-12-15 11:57:42'),
(863, 76, 'admin', 'adminskie', 'UPDATE', 'Account has been updated', '2023-12-15 11:58:00'),
(864, 76, 'admin', 'adminskie', 'UPDATE', 'Account has been updated', '2023-12-15 11:58:05'),
(865, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 11:58:09'),
(866, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 14:41:54'),
(867, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 14:42:04'),
(868, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 14:55:18'),
(869, 76, 'admin', 'adminskie', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:00:09'),
(870, 79, 'user', 'userski', 'LOGIN', 'User logged in successfully', '2023-12-15 15:00:19'),
(871, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 15:03:32'),
(872, 76, 'admin', 'adminskie', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:03:44'),
(873, 79, 'user', 'userski', 'LOGIN', 'User logged in successfully', '2023-12-15 15:03:52'),
(874, 79, 'user', 'userski', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:12:40'),
(875, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 15:12:48'),
(876, 76, 'admin', 'adminskie', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:16:37'),
(877, 79, 'user', 'userski', 'LOGIN', 'User logged in successfully', '2023-12-15 15:16:50'),
(878, 79, 'user', 'userski', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:19:59'),
(879, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 15:20:07'),
(880, 76, 'admin', 'adminskie', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:21:42'),
(881, 79, 'user', 'userski', 'LOGIN', 'User logged in successfully', '2023-12-15 15:21:50'),
(882, 79, 'user', 'userski', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:26:34'),
(883, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 15:26:45'),
(884, 76, 'admin', 'adminskie', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:33:16'),
(885, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 15:33:24'),
(886, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 15:36:41'),
(887, 76, 'admin', 'adminskie', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:36:49'),
(888, 79, 'user', 'userski', 'LOGIN', 'User logged in successfully', '2023-12-15 15:36:57'),
(889, 79, 'user', 'userski', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:37:24'),
(890, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 15:37:33'),
(891, 76, 'admin', 'adminskie', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:37:50'),
(892, 79, 'user', 'userski', 'LOGIN', 'User logged in successfully', '2023-12-15 15:37:59'),
(893, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 15:38:34'),
(894, 76, 'admin', 'adminskie', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:40:21'),
(895, 79, 'user', 'userski', 'LOGIN', 'User logged in successfully', '2023-12-15 15:40:29'),
(896, 79, 'user', 'userski', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:41:09'),
(897, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 15:41:21'),
(898, 82, 'user', 'sooo', 'INSERT', 'Account has been registered', '2023-12-15 15:41:45'),
(899, 76, 'admin', 'adminskie', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:41:47'),
(900, 82, 'user', 'sooo', 'LOGIN', 'User logged in successfully', '2023-12-15 15:41:54'),
(901, 82, 'user', 'sooo', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:42:30'),
(902, 79, 'user', 'userski', 'LOGIN', 'User logged in successfully', '2023-12-15 15:42:36'),
(903, 82, 'user', 'sooo', 'LOGIN', 'User logged in successfully', '2023-12-15 15:51:32'),
(904, 82, 'user', 'sooo', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:51:43'),
(905, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 15:52:01'),
(906, 76, 'admin', 'adminskie', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:53:43'),
(907, 82, 'user', 'sooo', 'FAILED_LOGIN', 'Login failed for user sooo@gmail.com', '2023-12-15 15:53:51'),
(908, 79, 'user', 'userski', 'LOGIN', 'User logged in successfully', '2023-12-15 15:54:06'),
(909, 79, 'user', 'userski', 'LOGOUT', 'User Logged Out Successfully', '2023-12-15 15:57:03'),
(910, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 15:57:10'),
(911, 76, 'admin', 'adminskie', 'FAILED_LOGIN', 'Login failed for user rernestjan@gmail.com', '2023-12-15 16:18:23'),
(912, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2023-12-15 16:18:28'),
(913, 83, 'user', 'SMEAGOL', 'INSERT', 'Account has been registered', '2024-07-03 12:13:54'),
(914, 83, 'user', 'SMEAGOL', 'UPDATE', 'Account has been updated', '2024-07-03 12:14:28'),
(915, 83, 'user', 'SMEAGOL', 'LOGIN', 'User logged in successfully', '2024-07-03 12:14:47'),
(916, 83, 'user', 'SMEAGOL', 'LOGOUT', 'User Logged Out Successfully', '2024-07-03 12:22:07'),
(917, 83, 'user', 'SMEAGOL', 'LOGIN', 'User logged in successfully', '2024-07-04 14:28:50'),
(918, 83, 'user', 'SMEAGOL', 'LOGIN', 'User logged in successfully', '2024-07-04 15:26:15'),
(919, 83, 'user', 'SMEAGOL', 'LOGIN', 'User logged in successfully', '2024-07-04 15:30:03'),
(920, 83, 'user', 'SMEAGOL', 'LOGIN', 'User logged in successfully', '2024-07-04 15:54:49'),
(921, 83, 'user', 'SMEAGOL', 'LOGIN', 'User logged in successfully', '2024-07-04 16:45:41'),
(922, 83, 'user', 'SMEAGOL', 'FAILED_LOGIN', 'Login failed for user regalaart312@gmail.com', '2024-07-04 16:50:46'),
(923, 83, 'user', 'SMEAGOL', 'LOGIN', 'User logged in successfully', '2024-07-04 16:50:56'),
(924, 83, 'user', 'SMEAGOL', 'LOGIN', 'User logged in successfully', '2024-07-07 21:15:40'),
(925, 83, 'user', 'SMEAGOL', 'UPDATE', 'Account has been updated', '2024-07-08 12:10:51'),
(926, 83, 'user', 'SMEAGOL', 'LOGIN', 'User logged in successfully', '2024-07-09 22:25:45'),
(927, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2024-07-16 12:17:30'),
(928, 83, 'user', 'SMEAGOL', 'LOGIN', 'User logged in successfully', '2024-07-16 12:20:03'),
(929, 83, 'user', 'SMEAGOL', 'LOGIN', 'User logged in successfully', '2024-07-18 10:32:52'),
(930, 83, 'user', 'SMEAGOL', 'UPDATE', 'Account has been updated', '2024-07-19 15:05:33'),
(931, 76, 'admin', 'adminskie', 'LOGIN', 'User logged in successfully', '2024-07-21 21:17:46'),
(932, 9, 'user', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-22 09:55:35'),
(933, 9, 'user', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-22 10:02:55'),
(934, 9, 'user', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-22 10:03:14'),
(935, 9, 'user', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-22 10:04:10'),
(936, 9, 'admin', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-22 10:05:02'),
(937, 10, 'user', 'art luis', 'LOGIN', 'User logged in successfully', '2024-07-22 10:40:20'),
(938, 10, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-22 11:21:51'),
(939, 10, 'user', 'art luis', 'DELETE', 'Account has been deleted', '2024-07-22 11:23:49'),
(940, 11, 'user', 'art luis', 'INSERT', 'Account has been registered', '2024-07-22 11:25:16'),
(941, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-22 11:25:38'),
(942, 11, 'user', 'art luis', 'LOGIN', 'User logged in successfully', '2024-07-22 11:25:53'),
(943, 11, 'user', 'art luis', 'LOGIN', 'User logged in successfully', '2024-07-22 19:06:26'),
(944, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-23 14:14:08'),
(945, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-23 14:49:44'),
(946, 9, 'admin', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-23 15:20:40'),
(947, 9, 'admin', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-24 00:27:59'),
(948, 9, 'admin', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-24 14:27:19'),
(949, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-24 23:18:57'),
(950, 3, 'user', 'ernestjan', 'INSERT', 'Account has been registered', '2024-07-24 23:58:26'),
(951, 3, 'user', 'ernestjan', 'DELETE', 'Account has been deleted', '2024-07-24 23:58:47'),
(952, 13, 'user', 'kokokok', 'INSERT', 'Account has been registered', '2024-07-25 00:03:57'),
(953, 13, 'user', 'kokokok', 'UPDATE', 'Account has been updated', '2024-07-25 00:04:40'),
(954, 13, 'user', 'kokokok', 'LOGIN', 'User logged in successfully', '2024-07-25 00:04:56'),
(955, 11, 'user', 'art luis', 'LOGIN', 'User logged in successfully', '2024-07-25 23:23:40'),
(956, 11, 'user', 'art luis', 'LOGIN', 'User logged in successfully', '2024-07-26 00:34:56'),
(957, 11, 'user', 'art luis', 'LOGOUT', 'User Logged Out Successfully', '2024-07-26 00:39:14'),
(958, 11, 'user', 'art luis', 'LOGIN', 'User logged in successfully', '2024-07-26 00:39:42'),
(959, 11, 'user', 'art luis', 'LOGIN', 'User logged in successfully', '2024-07-26 00:45:57'),
(960, 11, 'user', 'art luis', 'LOGIN', 'User logged in successfully', '2024-07-26 16:22:49'),
(961, 9, 'admin', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-26 16:30:42'),
(962, 13, 'user', 'kokokok', 'LOGOUT', 'User Logged Out Successfully', '2024-07-26 18:57:14'),
(963, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-26 19:16:33'),
(964, 11, 'user', 'art luis', 'LOGIN', 'User logged in successfully', '2024-07-26 19:37:50'),
(965, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-26 20:34:00'),
(966, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-26 20:34:26'),
(967, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-26 20:34:39'),
(968, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-26 20:43:06'),
(969, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-26 20:44:22'),
(970, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-26 20:45:49'),
(971, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-26 21:04:59'),
(972, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-26 21:09:12'),
(973, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-26 21:09:35'),
(974, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-26 21:26:43'),
(975, 9, 'admin', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-26 23:26:54'),
(976, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-27 01:55:24'),
(977, 11, 'user', 'art luis', 'LOGOUT', 'User Logged Out Successfully', '2024-07-27 02:05:40'),
(978, 9, 'admin', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-27 02:05:53'),
(979, 11, 'user', 'art luis', 'LOGIN', 'User logged in successfully', '2024-07-27 17:08:16'),
(980, 9, 'admin', 'ernestjan', 'FAILED_LOGIN', 'Login failed for user razonn2133@gmail.com', '2024-07-27 17:36:10'),
(981, 9, 'admin', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-27 17:36:34'),
(982, 11, 'user', 'art luis', 'LOGIN', 'User logged in successfully', '2024-07-27 19:36:56'),
(983, 13, 'user', 'kokokok', 'FAILED_LOGIN', 'Login failed for user 2021305585@dhvsu.edu.ph', '2024-07-27 23:24:56'),
(984, 13, 'user', 'kokokok', 'UPDATE', 'Account has been updated', '2024-07-27 23:25:23'),
(985, 13, 'user', 'kokokok', 'UPDATE', 'Account has been updated', '2024-07-27 23:25:41'),
(986, 13, 'user', 'kokokok', 'UPDATE', 'Account has been updated', '2024-07-27 23:26:37'),
(987, 13, 'user', 'kokokok', 'LOGIN', 'User logged in successfully', '2024-07-27 23:26:45'),
(988, 13, 'user', 'kokokok', 'UPDATE', 'Account has been updated', '2024-07-27 23:48:21'),
(989, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-27 23:54:51'),
(990, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-27 23:55:50'),
(991, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-27 23:56:09'),
(992, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-27 23:56:13'),
(993, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-28 00:05:19'),
(994, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-28 00:08:16'),
(995, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-28 00:11:17'),
(996, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-28 00:11:32'),
(997, 11, 'user', 'art luis', 'LOGOUT', 'User Logged Out Successfully', '2024-07-28 00:12:44'),
(998, 13, 'user', 'kokokok', 'LOGIN', 'User logged in successfully', '2024-07-28 00:12:53'),
(999, 13, 'user', 'kokokok', 'UPDATE', 'Account has been updated', '2024-07-28 00:25:25'),
(1000, 13, 'user', 'kokokok', 'UPDATE', 'Account has been updated', '2024-07-28 00:26:21'),
(1001, 13, 'user', 'kokokok', 'LOGOUT', 'User Logged Out Successfully', '2024-07-28 00:26:27'),
(1002, 11, 'user', 'art luis', 'LOGIN', 'User logged in successfully', '2024-07-28 00:26:34'),
(1003, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-28 00:27:44'),
(1004, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-28 00:27:50'),
(1005, 9, 'admin', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-28 00:30:55'),
(1006, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 00:31:05'),
(1007, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-28 00:32:53'),
(1008, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 00:36:01'),
(1009, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 00:36:57'),
(1010, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-28 00:37:58'),
(1011, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 00:42:25'),
(1012, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 00:43:40'),
(1013, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 00:45:09'),
(1014, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 00:45:25'),
(1015, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 00:49:01'),
(1016, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 00:51:26'),
(1017, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 00:51:36'),
(1018, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 00:53:18'),
(1019, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 00:55:23'),
(1020, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 00:57:03'),
(1021, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:17:42'),
(1022, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:17:51'),
(1023, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:19:03'),
(1024, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:24:24'),
(1025, 9, 'admin', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-28 01:27:38'),
(1026, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-28 01:29:41'),
(1027, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:30:39'),
(1028, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:30:56'),
(1029, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:35:01'),
(1030, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:35:25'),
(1031, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:35:40'),
(1032, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:37:15'),
(1033, 11, 'user', 'art luis', 'LOGOUT', 'User Logged Out Successfully', '2024-07-28 01:37:38'),
(1034, 9, 'admin', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-28 01:37:52'),
(1035, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:38:00'),
(1036, 9, 'admin', 'ernestjan', 'LOGOUT', 'User Logged Out Successfully', '2024-07-28 01:38:04'),
(1037, 11, 'user', 'art luis', 'LOGIN', 'User logged in successfully', '2024-07-28 01:38:42'),
(1038, 11, 'user', 'art luis', 'UPDATE', 'Account has been updated', '2024-07-28 01:39:03'),
(1039, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:47:38'),
(1040, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:48:36'),
(1041, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:49:57'),
(1042, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 01:50:59'),
(1043, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 02:03:44'),
(1044, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 02:06:45'),
(1045, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 02:09:40'),
(1046, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 02:12:03'),
(1047, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 02:15:34'),
(1048, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 02:17:09'),
(1049, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 02:17:57'),
(1050, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 02:18:02'),
(1051, 9, 'admin', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-07-28 02:21:01'),
(1052, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 02:21:34'),
(1053, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 02:21:42'),
(1054, 9, 'admin', 'ernestjan', 'UPDATE', 'Account has been updated', '2024-07-28 02:22:41'),
(1055, 11, 'user', 'art luis', 'LOGOUT', 'User Logged Out Successfully', '2024-07-28 02:24:19'),
(1056, 11, 'user', 'art luis', 'DELETE', 'Account has been deleted', '2024-07-28 02:25:09'),
(1057, 14, '', 'Art Luis', 'INSERT', 'Account has been registered', '2024-07-28 02:32:21'),
(1058, 14, '', 'Art Luis', 'UPDATE', 'Account has been updated', '2024-07-28 02:32:57'),
(1059, 14, '', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-07-28 02:33:08'),
(1060, 14, 'user', 'Art Luis', 'UPDATE', 'Account has been updated', '2024-07-28 02:33:51'),
(1061, 14, 'user', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-07-28 02:34:01'),
(1062, 14, 'user', 'Art Luis', 'UPDATE', 'Account has been updated', '2024-07-28 02:34:20'),
(1063, 14, 'admin', 'Art Luis', 'UPDATE', 'Account has been updated', '2024-07-28 02:35:05'),
(1064, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-07-28 02:35:39'),
(1065, 14, 'admin', 'Art Luis', 'UPDATE', 'Account has been updated', '2024-07-28 02:36:03'),
(1066, 14, 'admin', 'Art Luis', 'UPDATE', 'Account has been updated', '2024-07-28 02:36:26'),
(1067, 14, 'admin', 'Art Luis', 'UPDATE', 'Account has been updated', '2024-07-28 02:37:45'),
(1068, 13, 'user', 'kokokok', 'DELETE', 'Account has been deleted', '2024-07-28 02:39:15'),
(1069, 14, 'admin', 'Art Luis', 'LOGOUT', 'User Logged Out Successfully', '2024-07-28 02:39:29'),
(1070, 15, '', 'kokomartens', 'INSERT', 'Account has been registered', '2024-07-28 02:40:47'),
(1071, 15, '', 'kokomartens', 'UPDATE', 'Account has been updated', '2024-07-28 02:41:15'),
(1072, 15, 'admin', 'kokomartens', 'UPDATE', 'Account has been updated', '2024-07-28 02:41:44'),
(1073, 15, 'admin', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-07-28 02:42:38'),
(1074, 15, 'admin', 'kokomartens', 'UPDATE', 'Account has been updated', '2024-07-28 02:43:05'),
(1075, 15, 'user', 'kokomartens', 'UPDATE', 'Account has been updated', '2024-07-28 09:45:09'),
(1076, 15, 'user', 'kokomartens', 'FAILED_LOGIN', 'Login failed for user 2021305585@dhvsu.edu.ph', '2024-07-28 09:45:50'),
(1077, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-07-28 09:46:00'),
(1078, 14, 'admin', 'Art Luis', 'FAILED_LOGIN', 'Login failed for user regalaart312@gmail.com', '2024-07-28 10:18:51'),
(1079, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-07-28 10:19:00'),
(1080, 15, 'user', 'kokomartens', 'UPDATE', 'Account has been updated', '2024-07-28 22:52:56'),
(1081, 15, 'user', 'kokomartens', 'LOGOUT', 'User Logged Out Successfully', '2024-07-29 14:29:29'),
(1082, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-07-29 14:29:53'),
(1083, 14, 'admin', 'Art Luis', 'LOGOUT', 'User Logged Out Successfully', '2024-07-29 14:30:23'),
(1084, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-07-29 14:30:31'),
(1085, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-07-30 13:27:27'),
(1086, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-07-31 15:29:46'),
(1087, 15, 'user', 'kokomartens', 'LOGOUT', 'User Logged Out Successfully', '2024-07-31 15:29:55'),
(1088, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-07-31 15:31:25'),
(1089, 15, 'user', 'kokomartens', 'LOGOUT', 'User Logged Out Successfully', '2024-07-31 15:31:31'),
(1090, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-07-31 15:31:42'),
(1091, 15, 'user', 'kokomartens', 'LOGOUT', 'User Logged Out Successfully', '2024-07-31 15:31:44'),
(1092, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-07-31 15:32:06'),
(1093, 15, 'user', 'kokomartens', 'LOGOUT', 'User Logged Out Successfully', '2024-07-31 15:32:09'),
(1094, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-07-31 15:32:33'),
(1095, 14, 'admin', 'Art Luis', 'LOGOUT', 'User Logged Out Successfully', '2024-07-31 15:32:36'),
(1096, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-07-31 15:32:41'),
(1097, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-07-31 19:30:12'),
(1098, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-07-31 19:38:56'),
(1099, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-07-31 19:40:34'),
(1100, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-07-31 23:55:24'),
(1101, 15, 'user', 'kokomartens', 'LOGOUT', 'User Logged Out Successfully', '2024-08-01 01:07:03'),
(1102, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-08-01 13:45:08'),
(1103, 15, 'user', 'kokomartens', 'LOGOUT', 'User Logged Out Successfully', '2024-08-01 13:45:40'),
(1104, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-08-01 13:45:56'),
(1105, 14, 'admin', 'Art Luis', 'UPDATE', 'Account has been updated', '2024-08-04 21:18:22'),
(1106, 14, 'admin', 'Art Luis', 'UPDATE', 'Account has been updated', '2024-08-04 21:18:34'),
(1107, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-08-04 21:35:36'),
(1108, 14, 'admin', 'Art Luis', 'LOGOUT', 'User Logged Out Successfully', '2024-08-16 10:43:24'),
(1109, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-08-16 10:43:38'),
(1110, 15, 'user', 'kokomartens', 'LOGOUT', 'User Logged Out Successfully', '2024-08-16 12:01:44'),
(1111, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-08-16 12:01:58'),
(1112, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-08-16 14:12:18'),
(1113, 15, 'user', 'kokomartens', 'LOGOUT', 'User Logged Out Successfully', '2024-08-16 16:02:54'),
(1114, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-08-16 16:03:02'),
(1115, 14, 'admin', 'Art Luis', 'LOGOUT', 'User Logged Out Successfully', '2024-08-26 20:15:25'),
(1116, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-08-26 20:22:59'),
(1117, 14, 'admin', 'Art Luis', 'LOGOUT', 'User Logged Out Successfully', '2024-08-26 20:30:40'),
(1118, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-08-26 20:30:52'),
(1119, 15, 'user', 'kokomartens', 'LOGOUT', 'User Logged Out Successfully', '2024-08-27 20:00:33'),
(1120, 14, 'admin', 'Art Luis', 'FAILED_LOGIN', 'Login failed for user regalaart312@gmail.com', '2024-08-27 21:55:19'),
(1121, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-08-27 21:55:26'),
(1122, 14, 'admin', 'Art Luis', 'LOGOUT', 'User Logged Out Successfully', '2024-08-27 21:55:53'),
(1123, 15, 'user', 'kokomartens', 'FAILED_LOGIN', 'Login failed for user 2021305585@dhvsu.edu.ph', '2024-08-27 21:56:02'),
(1124, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-08-27 21:56:12'),
(1125, 15, 'user', 'kokomartens', 'UPDATE', 'Account has been updated', '2024-08-27 22:02:01'),
(1126, 15, 'user', 'kokomartens', 'LOGOUT', 'User Logged Out Successfully', '2024-08-27 22:02:20'),
(1127, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-08-27 22:02:29'),
(1128, 14, 'admin', 'Art Luis', 'UPDATE', 'Account has been updated', '2024-08-27 22:06:45'),
(1129, 14, 'admin', 'Art Luis', 'LOGOUT', 'User Logged Out Successfully', '2024-08-27 22:20:08'),
(1130, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-08-27 22:20:19'),
(1131, 15, 'user', 'kokomartens', 'LOGOUT', 'User Logged Out Successfully', '2024-08-27 23:56:44'),
(1132, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-08-27 23:56:52'),
(1133, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-08-28 00:02:58'),
(1134, 14, 'admin', 'Art Luis', 'LOGOUT', 'User Logged Out Successfully', '2024-08-28 10:16:37'),
(1135, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-08-28 10:16:46'),
(1136, 15, 'user', 'kokomartens', 'LOGOUT', 'User Logged Out Successfully', '2024-08-28 10:29:34'),
(1137, 15, 'user', 'kokomartens', 'FAILED_LOGIN', 'Login failed for user 2021305585@dhvsu.edu.ph', '2024-08-28 10:30:03'),
(1138, 15, 'user', 'kokomartens', 'FAILED_LOGIN', 'Login failed for user 2021305585@dhvsu.edu.ph', '2024-08-28 10:30:11'),
(1139, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-08-28 10:30:23'),
(1140, 15, 'user', 'kokomartens', 'LOGOUT', 'User Logged Out Successfully', '2024-08-28 14:04:06'),
(1141, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-08-28 14:04:30'),
(1142, 14, 'admin', 'Art Luis', 'LOGOUT', 'User Logged Out Successfully', '2024-08-28 14:08:21'),
(1143, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-08-28 14:08:48'),
(1144, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-08-28 14:29:00'),
(1145, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-08-29 11:48:59'),
(1146, 14, 'admin', 'Art Luis', 'LOGOUT', 'User Logged Out Successfully', '2024-08-29 11:50:08'),
(1147, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-08-29 11:50:16'),
(1148, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-08-29 15:22:29'),
(1149, 14, 'admin', 'Art Luis', 'LOGOUT', 'User Logged Out Successfully', '2024-08-29 15:30:33'),
(1150, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-09-09 13:16:26'),
(1151, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-09-10 22:48:39'),
(1152, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-09-10 23:04:30'),
(1153, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-09-11 14:33:17'),
(1154, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-09-11 16:19:29'),
(1155, 14, 'admin', 'Art Luis', 'LOGIN', 'User logged in successfully', '2024-09-11 22:42:28'),
(1156, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-09-11 22:55:57'),
(1157, 15, 'user', 'kokomartens', 'LOGIN', 'User logged in successfully', '2024-09-11 23:34:47'),
(1158, 16, 'user', 'Max', 'INSERT', 'Account has been registered', '2024-09-12 10:18:13'),
(1159, 16, 'user', 'Max', 'FAILED_LOGIN', 'Login failed for user nonielrvr@gmail.com', '2024-09-12 10:21:59'),
(1160, 16, 'user', 'Max', 'LOGIN', 'User logged in successfully', '2024-09-12 10:22:27'),
(1161, 16, 'user', 'Max', 'FAILED_LOGIN', 'Email is not yet verified nonielrvr@gmail.com', '2024-09-12 10:22:27'),
(1162, 16, 'user', 'Max', 'DELETE', 'Account has been deleted', '2024-09-12 10:23:01'),
(1163, 18, 'user', 'Max', 'INSERT', 'Account has been registered', '2024-09-12 10:23:40'),
(1164, 18, 'user', 'Max', 'LOGIN', 'User logged in successfully', '2024-09-12 10:25:04'),
(1165, 18, 'user', 'Max', 'FAILED_LOGIN', 'Email is not yet verified nonielrvr18@gmail.com', '2024-09-12 10:25:04'),
(1166, 18, 'user', 'Max', 'UPDATE', 'Account has been updated', '2024-09-12 10:26:12'),
(1167, 18, 'user', 'Max', 'DELETE', 'Account has been deleted', '2024-09-12 10:32:56'),
(1168, 19, 'user', 'Max', 'INSERT', 'Account has been registered', '2024-09-12 10:33:31'),
(1169, 19, 'user', 'Max', 'UPDATE', 'Account has been updated', '2024-09-12 10:35:16'),
(1170, 19, 'user', 'Max', 'LOGIN', 'User logged in successfully', '2024-09-12 10:36:21'),
(1171, 19, 'user', 'Max', 'UPDATE', 'Account has been updated', '2024-09-12 10:36:57'),
(1172, 19, 'user', 'Max', 'UPDATE', 'Account has been updated', '2024-09-12 10:37:27'),
(1173, 9, 'admin', 'ernestjan', 'LOGIN', 'User logged in successfully', '2024-09-12 10:44:46'),
(1174, 9, 'admin', 'ernestjan', 'DELETE', 'Account has been deleted', '2024-09-12 10:48:27'),
(1175, 19, 'user', 'Max', 'LOGIN', 'User logged in successfully', '2024-09-12 10:49:43');

-- --------------------------------------------------------

--
-- Table structure for table `document_requests`
--

CREATE TABLE `document_requests` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `document_type` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `request_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `pickup_date` date DEFAULT NULL,
  `reqstatus` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `document_requests`
--

INSERT INTO `document_requests` (`id`, `name`, `email`, `document_type`, `details`, `request_date`, `pickup_date`, `reqstatus`) VALUES
(5, 'Art Regala', '2021305585@dhvsu.edu.ph', 'Barangay Clearance', 'sample muna', '2024-07-24 16:05:19', '2024-08-03', '1'),
(6, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Barangay Clearance', 'fdsdffsffs', '2024-07-29 08:31:27', NULL, '1'),
(7, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Barangay ID', 'fdsdffsffsdsdfdsf', '2024-07-29 08:31:42', NULL, '0'),
(8, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Certificate of Residency', 'fdsdffsffsdsdfdsfdf', '2024-07-29 08:31:51', NULL, '1'),
(9, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Certification Letters', 'fdsdffsffsdsdfdsfdf', '2024-07-29 08:31:58', NULL, '1'),
(10, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Barangay Business Clearance', 'fdsdffsffsdsdfdsfdf', '2023-07-01 08:32:07', NULL, '1'),
(11, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Barangay Health Certificate', 'fdsdffsffsdsdfdsfdf', '2024-07-29 08:32:15', NULL, '1'),
(12, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Barangay Blotter Report', 'fdsdffsffsdsdfdsfdf', '2024-07-29 08:32:22', NULL, '1'),
(13, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Certificate of Indigency', 'fdsdffsffsdsdfdsfdf', '2024-07-29 08:32:29', NULL, '1'),
(14, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Barangay Health Certificate', 'fdsdffsffsdsdfdsfdf', '2024-07-29 08:32:45', NULL, '1'),
(15, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Barangay Clearance', 'fdsdffsffsdsdfdsfdf', '2024-07-29 08:32:51', NULL, '1'),
(16, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Certification Letters', 'fdsdffsffsdsdfdsfdf', '2024-07-29 08:32:58', NULL, '1'),
(17, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Barangay ID', 'xccbvxvcvxcb', '2024-07-29 08:40:25', NULL, '1'),
(18, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Barangay Clearance', 'dfdfsfd', '2024-07-29 09:35:16', NULL, '1'),
(19, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Barangay Clearance', 'cvxcvxcvxcvxcv', '2024-07-29 09:36:02', NULL, '1'),
(20, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Certificate of Residency', 'xcvxvxcvxcvxcv', '2024-07-29 10:21:27', NULL, '1'),
(21, 'kokoko Regalaladooo', '2021305585@dhvsu.edu.ph', 'Barangay Blotter Report', '', '2024-08-28 06:01:35', NULL, ''),
(22, 'Max Riv', 'nonielrvr18@gmail.com', 'Barangay Clearance', 'my name is manggi', '2024-09-12 02:37:58', '2024-09-13', '1');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_email` varchar(255) NOT NULL,
  `receiver_email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_email`, `receiver_email`, `message`, `timestamp`) VALUES
(41, 'regalaart312@gmail.com', '2021305585@dhvsu.edu.ph', 'sample admin chat', '2024-09-12 02:51:26'),
(42, 'regalaart312@gmail.com', 'nonielrvr18@gmail.com', 'sample adin chat manggi', '2024-09-12 02:52:15'),
(43, 'nonielrvr18@gmail.com', 'admin@example.com', 'sample noniel chat', '2024-09-12 02:52:31'),
(44, 'regalaart312@gmail.com', 'nonielrvr18@gmail.com', 'manggi', '2024-09-12 02:52:46'),
(45, 'nonielrvr18@gmail.com', 'admin@example.com', 'noniel', '2024-09-12 02:52:57');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `report_type` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `name`, `report_type`, `content`, `image_path`, `timestamp`) VALUES
(148, 'NONIEL', 'Lost and Found', 'found this near the river', 'uploads/noniel.jpeg', '2023-07-01 15:04:54'),
(149, 'NONIEL', 'Concern', 'why re you geh', 'uploads/san geh ku.jpg', '2024-07-06 15:28:51'),
(150, 'NONIEL', 'Violations', 'pangit ng design', 'uploads/riz logo.jpg', '2024-07-06 15:29:25'),
(151, 'NONIEL', 'Environmental Problem', 'karakal kable', 'uploads/Screenshot 2024-07-03 114813.png', '2024-07-06 15:30:33'),
(152, 'NONIEL', 'Blotter', 'the blotter effect', 'uploads/Screenshot 2024-04-24 132215.png', '2024-07-06 15:31:00'),
(153, 'NONIEL', 'Concern', 'gago si noniel', 'uploads/Screenshot 2024-05-26 204141.png', '2024-07-06 15:31:21'),
(154, 'NONIEL', 'Concern', 'jhvhjvhjvjhvc ', 'uploads/Screenshot 2024-07-03 112754.png', '2024-07-08 02:45:44'),
(155, 'NONIEL', 'Blotter', 'sample bllotter report', 'uploads/Screenshot 2024-06-20 230041.png', '2024-07-19 05:48:53'),
(156, 'NONIEL', 'Concern', 'sample tonight', 'uploads/Screenshot 2024-04-04 081059.png', '2024-07-19 13:45:30'),
(157, 'NONIEL', 'Blotter', 'hkhgkhgkhgkhg', 'uploads/Screenshot 2024-06-20 230022.png', '2024-07-20 03:16:06'),
(158, 'art', 'Violations', 'ybybybybyby', 'uploads/riz_logo-removebg-preview.png', '2024-07-22 06:47:24'),
(159, 'kokoko Regalaladooo', 'Environmental Problem', 'pedopedopedo', 'uploads/Screenshot 2024-06-20 230041.png', '2024-07-28 07:02:37'),
(160, 'kokoko Regalaladooo', 'Lost and Found', 'fdgfdgfdgfdgf', 'uploads/Screenshot 2024-07-26 181638.png', '2024-07-28 07:03:37'),
(161, 'NONIEL', 'Blotter', 'Sample content for Blotter #1', 'uploads/sample1.jpg', '2024-01-05 02:15:00'),
(162, 'NONIEL', 'Concern', 'Sample content for Concern #2', 'uploads/sample2.jpg', '2024-01-15 04:20:00'),
(163, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #3', 'uploads/sample3.jpg', '2024-02-10 01:30:00'),
(164, 'NONIEL', 'Violations', 'Sample content for Violations #4', 'uploads/sample4.jpg', '2024-02-18 06:00:00'),
(165, 'NONIEL', 'Environmental Problem', 'Sample content for Environmental Problem #5', 'uploads/sample5.jpg', '2024-02-25 08:45:00'),
(166, 'art', 'Blotter', 'Sample content for Blotter #6', 'uploads/sample6.jpg', '2024-03-10 03:00:00'),
(167, 'kokoko Regalaladoo', 'Concern', 'Sample content for Concern #7', 'uploads/sample7.jpg', '2024-03-20 05:30:00'),
(168, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #8', 'uploads/sample8.jpg', '2024-04-05 00:45:00'),
(169, 'art', 'Violations', 'Sample content for Violations #9', 'uploads/sample9.jpg', '2024-04-18 07:15:00'),
(170, 'kokoko Regalaladoo', 'Environmental Problem', 'Sample content for Environmental Problem #10', 'uploads/sample10.jpg', '2024-04-25 09:30:00'),
(171, 'NONIEL', 'Blotter', 'Sample content for Blotter #11', 'uploads/sample11.jpg', '2024-05-10 02:15:00'),
(172, 'art', 'Concern', 'Sample content for Concern #12', 'uploads/sample12.jpg', '2024-05-20 04:20:00'),
(173, 'kokoko Regalaladoo', 'Lost and Found', 'Sample content for Lost and Found #13', 'uploads/sample13.jpg', '2024-06-10 01:30:00'),
(174, 'NONIEL', 'Violations', 'Sample content for Violations #14', 'uploads/sample14.jpg', '2024-06-18 06:00:00'),
(175, 'art', 'Environmental Problem', 'Sample content for Environmental Problem #15', 'uploads/sample15.jpg', '2024-06-25 08:45:00'),
(176, 'kokoko Regalaladoo', 'Blotter', 'Sample content for Blotter #16', 'uploads/sample16.jpg', '2024-07-10 03:00:00'),
(177, 'NONIEL', 'Concern', 'Sample content for Concern #17', 'uploads/sample17.jpg', '2024-01-07 02:15:00'),
(178, 'art', 'Lost and Found', 'Sample content for Lost and Found #18', 'uploads/sample18.jpg', '2024-01-17 04:20:00'),
(179, 'kokoko Regalaladoo', 'Violations', 'Sample content for Violations #19', 'uploads/sample19.jpg', '2024-02-12 01:30:00'),
(180, 'NONIEL', 'Environmental Problem', 'Sample content for Environmental Problem #20', 'uploads/sample20.jpg', '2024-02-20 06:00:00'),
(181, 'art', 'Blotter', 'Sample content for Blotter #21', 'uploads/sample21.jpg', '2024-02-27 08:45:00'),
(182, 'kokoko Regalaladoo', 'Concern', 'Sample content for Concern #22', 'uploads/sample22.jpg', '2024-03-12 03:00:00'),
(183, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #23', 'uploads/sample23.jpg', '2024-03-22 05:30:00'),
(184, 'art', 'Violations', 'Sample content for Violations #24', 'uploads/sample24.jpg', '2024-04-07 00:45:00'),
(185, 'kokoko Regalaladoo', 'Environmental Problem', 'Sample content for Environmental Problem #25', 'uploads/sample25.jpg', '2024-04-20 07:15:00'),
(186, 'NONIEL', 'Blotter', 'Sample content for Blotter #26', 'uploads/sample26.jpg', '2024-04-27 09:30:00'),
(187, 'art', 'Concern', 'Sample content for Concern #27', 'uploads/sample27.jpg', '2024-05-12 02:15:00'),
(188, 'kokoko Regalaladoo', 'Lost and Found', 'Sample content for Lost and Found #28', 'uploads/sample28.jpg', '2024-05-22 04:20:00'),
(189, 'NONIEL', 'Violations', 'Sample content for Violations #29', 'uploads/sample29.jpg', '2024-06-12 01:30:00'),
(190, 'art', 'Environmental Problem', 'Sample content for Environmental Problem #30', 'uploads/sample30.jpg', '2024-06-20 06:00:00'),
(191, 'kokoko Regalaladoo', 'Blotter', 'Sample content for Blotter #31', 'uploads/sample31.jpg', '2024-06-27 08:45:00'),
(192, 'NONIEL', 'Concern', 'Sample content for Concern #32', 'uploads/sample32.jpg', '2024-07-12 03:00:00'),
(193, 'art', 'Lost and Found', 'Sample content for Lost and Found #33', 'uploads/sample33.jpg', '2024-07-22 05:30:00'),
(194, 'kokoko Regalaladoo', 'Violations', 'Sample content for Violations #34', 'uploads/sample34.jpg', '2024-01-09 00:45:00'),
(195, 'NONIEL', 'Environmental Problem', 'Sample content for Environmental Problem #35', 'uploads/sample35.jpg', '2024-01-20 07:15:00'),
(196, 'art', 'Blotter', 'Sample content for Blotter #36', 'uploads/sample36.jpg', '2024-01-28 09:30:00'),
(197, 'kokoko Regalaladoo', 'Concern', 'Sample content for Concern #37', 'uploads/sample37.jpg', '2024-02-12 02:15:00'),
(198, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #38', 'uploads/sample38.jpg', '2024-02-22 04:20:00'),
(199, 'art', 'Violations', 'Sample content for Violations #39', 'uploads/sample39.jpg', '2024-03-12 01:30:00'),
(200, 'kokoko Regalaladoo', 'Environmental Problem', 'Sample content for Environmental Problem #40', 'uploads/sample40.jpg', '2024-03-20 06:00:00'),
(201, 'NONIEL', 'Blotter', 'Sample content for Blotter #41', 'uploads/sample41.jpg', '2024-03-27 08:45:00'),
(202, 'art', 'Concern', 'Sample content for Concern #42', 'uploads/sample42.jpg', '2024-04-12 03:00:00'),
(203, 'kokoko Regalaladoo', 'Lost and Found', 'Sample content for Lost and Found #43', 'uploads/sample43.jpg', '2024-04-22 05:30:00'),
(204, 'NONIEL', 'Violations', 'Sample content for Violations #44', 'uploads/sample44.jpg', '2024-05-07 00:45:00'),
(205, 'art', 'Environmental Problem', 'Sample content for Environmental Problem #45', 'uploads/sample45.jpg', '2024-05-20 07:15:00'),
(206, 'kokoko Regalaladoo', 'Blotter', 'Sample content for Blotter #46', 'uploads/sample46.jpg', '2024-05-27 09:30:00'),
(207, 'NONIEL', 'Concern', 'Sample content for Concern #47', 'uploads/sample47.jpg', '2024-06-12 02:15:00'),
(208, 'art', 'Lost and Found', 'Sample content for Lost and Found #48', 'uploads/sample48.jpg', '2024-06-22 04:20:00'),
(209, 'kokoko Regalaladoo', 'Violations', 'Sample content for Violations #49', 'uploads/sample49.jpg', '2024-07-12 01:30:00'),
(210, 'NONIEL', 'Environmental Problem', 'Sample content for Environmental Problem #50', 'uploads/sample50.jpg', '2024-07-20 06:00:00'),
(211, 'art', 'Blotter', 'Sample content for Blotter #51', 'uploads/sample51.jpg', '2024-01-10 02:15:00'),
(212, 'kokoko Regalaladoo', 'Concern', 'Sample content for Concern #52', 'uploads/sample52.jpg', '2024-01-20 04:20:00'),
(213, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #53', 'uploads/sample53.jpg', '2024-02-15 01:30:00'),
(214, 'art', 'Violations', 'Sample content for Violations #54', 'uploads/sample54.jpg', '2024-02-20 06:00:00'),
(215, 'kokoko Regalaladoo', 'Environmental Problem', 'Sample content for Environmental Problem #55', 'uploads/sample55.jpg', '2024-02-27 08:45:00'),
(216, 'NONIEL', 'Blotter', 'Sample content for Blotter #56', 'uploads/sample56.jpg', '2024-03-15 03:00:00'),
(217, 'art', 'Concern', 'Sample content for Concern #57', 'uploads/sample57.jpg', '2024-03-25 05:30:00'),
(218, 'kokoko Regalaladoo', 'Lost and Found', 'Sample content for Lost and Found #58', 'uploads/sample58.jpg', '2024-04-10 00:45:00'),
(219, 'NONIEL', 'Violations', 'Sample content for Violations #59', 'uploads/sample59.jpg', '2024-04-18 07:15:00'),
(220, 'art', 'Environmental Problem', 'Sample content for Environmental Problem #60', 'uploads/sample60.jpg', '2024-04-25 09:30:00'),
(221, 'kokoko Regalaladoo', 'Blotter', 'Sample content for Blotter #61', 'uploads/sample61.jpg', '2024-05-12 02:15:00'),
(222, 'NONIEL', 'Concern', 'Sample content for Concern #62', 'uploads/sample62.jpg', '2024-05-22 04:20:00'),
(223, 'art', 'Lost and Found', 'Sample content for Lost and Found #63', 'uploads/sample63.jpg', '2024-06-12 01:30:00'),
(224, 'kokoko Regalaladoo', 'Violations', 'Sample content for Violations #64', 'uploads/sample64.jpg', '2024-06-20 06:00:00'),
(225, 'NONIEL', 'Environmental Problem', 'Sample content for Environmental Problem #65', 'uploads/sample65.jpg', '2024-06-27 08:45:00'),
(226, 'art', 'Blotter', 'Sample content for Blotter #66', 'uploads/sample66.jpg', '2024-07-15 03:00:00'),
(227, 'kokoko Regalaladoo', 'Concern', 'Sample content for Concern #67', 'uploads/sample67.jpg', '2024-07-25 05:30:00'),
(228, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #68', 'uploads/sample68.jpg', '2024-01-12 00:45:00'),
(229, 'art', 'Violations', 'Sample content for Violations #69', 'uploads/sample69.jpg', '2024-01-22 07:15:00'),
(230, 'kokoko Regalaladoo', 'Environmental Problem', 'Sample content for Environmental Problem #70', 'uploads/sample70.jpg', '2024-01-29 09:30:00'),
(231, 'NONIEL', 'Blotter', 'Sample content for Blotter #71', 'uploads/sample71.jpg', '2024-02-15 02:15:00'),
(232, 'art', 'Concern', 'Sample content for Concern #72', 'uploads/sample72.jpg', '2024-02-25 04:20:00'),
(233, 'kokoko Regalaladoo', 'Lost and Found', 'Sample content for Lost and Found #73', 'uploads/sample73.jpg', '2024-03-12 01:30:00'),
(234, 'NONIEL', 'Violations', 'Sample content for Violations #74', 'uploads/sample74.jpg', '2024-03-22 06:00:00'),
(235, 'art', 'Environmental Problem', 'Sample content for Environmental Problem #75', 'uploads/sample75.jpg', '2024-03-29 08:45:00'),
(236, 'kokoko Regalaladoo', 'Blotter', 'Sample content for Blotter #76', 'uploads/sample76.jpg', '2024-04-15 03:00:00'),
(237, 'NONIEL', 'Concern', 'Sample content for Concern #77', 'uploads/sample77.jpg', '2024-04-25 05:30:00'),
(238, 'art', 'Lost and Found', 'Sample content for Lost and Found #78', 'uploads/sample78.jpg', '2024-05-10 00:45:00'),
(239, 'kokoko Regalaladoo', 'Violations', 'Sample content for Violations #79', 'uploads/sample79.jpg', '2024-05-18 07:15:00'),
(240, 'NONIEL', 'Environmental Problem', 'Sample content for Environmental Problem #80', 'uploads/sample80.jpg', '2024-05-25 09:30:00'),
(241, 'art', 'Blotter', 'Sample content for Blotter #81', 'uploads/sample81.jpg', '2024-06-15 02:15:00'),
(242, 'kokoko Regalaladoo', 'Concern', 'Sample content for Concern #82', 'uploads/sample82.jpg', '2024-06-25 04:20:00'),
(243, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #83', 'uploads/sample83.jpg', '2024-07-12 01:30:00'),
(244, 'art', 'Violations', 'Sample content for Violations #84', 'uploads/sample84.jpg', '2024-07-20 06:00:00'),
(245, 'kokoko Regalaladoo', 'Environmental Problem', 'Sample content for Environmental Problem #85', 'uploads/sample85.jpg', '2024-07-27 08:45:00'),
(246, 'NONIEL', 'Blotter', 'Sample content for Blotter #86', 'uploads/sample86.jpg', '2024-01-15 03:00:00'),
(247, 'art', 'Concern', 'Sample content for Concern #87', 'uploads/sample87.jpg', '2024-01-25 05:30:00'),
(248, 'kokoko Regalaladoo', 'Lost and Found', 'Sample content for Lost and Found #88', 'uploads/sample88.jpg', '2024-02-10 00:45:00'),
(249, 'NONIEL', 'Violations', 'Sample content for Violations #89', 'uploads/sample89.jpg', '2024-02-20 07:15:00'),
(250, 'art', 'Environmental Problem', 'Sample content for Environmental Problem #90', 'uploads/sample90.jpg', '2024-02-27 09:30:00'),
(251, 'kokoko Regalaladoo', 'Blotter', 'Sample content for Blotter #91', 'uploads/sample91.jpg', '2024-03-15 02:15:00'),
(252, 'NONIEL', 'Concern', 'Sample content for Concern #92', 'uploads/sample92.jpg', '2024-03-25 04:20:00'),
(253, 'art', 'Lost and Found', 'Sample content for Lost and Found #93', 'uploads/sample93.jpg', '2024-04-12 01:30:00'),
(254, 'kokoko Regalaladoo', 'Violations', 'Sample content for Violations #94', 'uploads/sample94.jpg', '2024-04-22 06:00:00'),
(255, 'NONIEL', 'Environmental Problem', 'Sample content for Environmental Problem #95', 'uploads/sample95.jpg', '2024-04-29 08:45:00'),
(256, 'art', 'Blotter', 'Sample content for Blotter #96', 'uploads/sample96.jpg', '2024-05-15 03:00:00'),
(257, 'kokoko Regalaladoo', 'Concern', 'Sample content for Concern #97', 'uploads/sample97.jpg', '2024-05-25 05:30:00'),
(258, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #98', 'uploads/sample98.jpg', '2024-06-10 00:45:00'),
(259, 'art', 'Violations', 'Sample content for Violations #99', 'uploads/sample99.jpg', '2024-06-18 07:15:00'),
(260, 'kokoko Regalaladoo', 'Environmental Problem', 'Sample content for Environmental Problem #100', 'uploads/sample100.jpg', '2024-06-25 09:30:00'),
(261, 'NONIEL', 'Blotter', 'Sample content for Blotter #1', 'uploads/sample1.jpg', '2024-01-05 02:15:00'),
(262, 'NONIEL', 'Concern', 'Sample content for Concern #2', 'uploads/sample2.jpg', '2024-01-15 04:20:00'),
(263, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #3', 'uploads/sample3.jpg', '2024-02-10 01:30:00'),
(264, 'NONIEL', 'Violations', 'Sample content for Violations #4', 'uploads/sample4.jpg', '2024-02-18 06:00:00'),
(265, 'NONIEL', 'Environmental Problem', 'Sample content for Environmental Problem #5', 'uploads/sample5.jpg', '2024-02-25 08:45:00'),
(266, 'art', 'Blotter', 'Sample content for Blotter #6', 'uploads/sample6.jpg', '2024-03-10 03:00:00'),
(267, 'kokoko Regalaladoo', 'Concern', 'Sample content for Concern #7', 'uploads/sample7.jpg', '2024-03-20 05:30:00'),
(268, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #8', 'uploads/sample8.jpg', '2024-04-05 00:45:00'),
(269, 'art', 'Violations', 'Sample content for Violations #9', 'uploads/sample9.jpg', '2024-04-18 07:15:00'),
(270, 'kokoko Regalaladoo', 'Environmental Problem', 'Sample content for Environmental Problem #10', 'uploads/sample10.jpg', '2024-04-25 09:30:00'),
(271, 'NONIEL', 'Blotter', 'Sample content for Blotter #11', 'uploads/sample11.jpg', '2024-05-10 02:15:00'),
(272, 'art', 'Concern', 'Sample content for Concern #12', 'uploads/sample12.jpg', '2024-05-20 04:20:00'),
(273, 'kokoko Regalaladoo', 'Lost and Found', 'Sample content for Lost and Found #13', 'uploads/sample13.jpg', '2024-06-10 01:30:00'),
(274, 'NONIEL', 'Violations', 'Sample content for Violations #14', 'uploads/sample14.jpg', '2024-06-18 06:00:00'),
(275, 'art', 'Environmental Problem', 'Sample content for Environmental Problem #15', 'uploads/sample15.jpg', '2024-06-25 08:45:00'),
(276, 'kokoko Regalaladoo', 'Blotter', 'Sample content for Blotter #16', 'uploads/sample16.jpg', '2024-07-10 03:00:00'),
(277, 'NONIEL', 'Concern', 'Sample content for Concern #17', 'uploads/sample17.jpg', '2024-01-07 02:15:00'),
(278, 'art', 'Lost and Found', 'Sample content for Lost and Found #18', 'uploads/sample18.jpg', '2024-01-17 04:20:00'),
(279, 'kokoko Regalaladoo', 'Violations', 'Sample content for Violations #19', 'uploads/sample19.jpg', '2024-02-12 01:30:00'),
(280, 'NONIEL', 'Environmental Problem', 'Sample content for Environmental Problem #20', 'uploads/sample20.jpg', '2024-02-20 06:00:00'),
(281, 'art', 'Blotter', 'Sample content for Blotter #21', 'uploads/sample21.jpg', '2024-02-27 08:45:00'),
(282, 'kokoko Regalaladoo', 'Concern', 'Sample content for Concern #22', 'uploads/sample22.jpg', '2024-03-12 03:00:00'),
(283, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #23', 'uploads/sample23.jpg', '2024-03-22 05:30:00'),
(284, 'art', 'Violations', 'Sample content for Violations #24', 'uploads/sample24.jpg', '2024-04-07 00:45:00'),
(285, 'kokoko Regalaladoo', 'Environmental Problem', 'Sample content for Environmental Problem #25', 'uploads/sample25.jpg', '2024-04-20 07:15:00'),
(286, 'NONIEL', 'Blotter', 'Sample content for Blotter #26', 'uploads/sample26.jpg', '2024-04-27 09:30:00'),
(287, 'art', 'Concern', 'Sample content for Concern #27', 'uploads/sample27.jpg', '2024-05-12 02:15:00'),
(288, 'kokoko Regalaladoo', 'Lost and Found', 'Sample content for Lost and Found #28', 'uploads/sample28.jpg', '2024-05-22 04:20:00'),
(289, 'NONIEL', 'Violations', 'Sample content for Violations #29', 'uploads/sample29.jpg', '2024-06-12 01:30:00'),
(290, 'art', 'Environmental Problem', 'Sample content for Environmental Problem #30', 'uploads/sample30.jpg', '2024-06-20 06:00:00'),
(291, 'kokoko Regalaladoo', 'Blotter', 'Sample content for Blotter #31', 'uploads/sample31.jpg', '2024-06-27 08:45:00'),
(292, 'NONIEL', 'Concern', 'Sample content for Concern #32', 'uploads/sample32.jpg', '2024-07-12 03:00:00'),
(293, 'art', 'Lost and Found', 'Sample content for Lost and Found #33', 'uploads/sample33.jpg', '2024-07-22 05:30:00'),
(294, 'kokoko Regalaladoo', 'Violations', 'Sample content for Violations #34', 'uploads/sample34.jpg', '2024-01-09 00:45:00'),
(295, 'NONIEL', 'Environmental Problem', 'Sample content for Environmental Problem #35', 'uploads/sample35.jpg', '2024-01-20 07:15:00'),
(296, 'art', 'Blotter', 'Sample content for Blotter #36', 'uploads/sample36.jpg', '2024-01-28 09:30:00'),
(297, 'kokoko Regalaladoo', 'Concern', 'Sample content for Concern #37', 'uploads/sample37.jpg', '2024-02-12 02:15:00'),
(298, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #38', 'uploads/sample38.jpg', '2024-02-22 04:20:00'),
(299, 'art', 'Violations', 'Sample content for Violations #39', 'uploads/sample39.jpg', '2024-03-12 01:30:00'),
(300, 'kokoko Regalaladoo', 'Environmental Problem', 'Sample content for Environmental Problem #40', 'uploads/sample40.jpg', '2024-03-20 06:00:00'),
(301, 'NONIEL', 'Blotter', 'Sample content for Blotter #41', 'uploads/sample41.jpg', '2024-03-27 08:45:00'),
(302, 'art', 'Concern', 'Sample content for Concern #42', 'uploads/sample42.jpg', '2024-04-12 03:00:00'),
(303, 'kokoko Regalaladoo', 'Lost and Found', 'Sample content for Lost and Found #43', 'uploads/sample43.jpg', '2024-04-22 05:30:00'),
(304, 'NONIEL', 'Violations', 'Sample content for Violations #44', 'uploads/sample44.jpg', '2024-05-07 00:45:00'),
(305, 'art', 'Environmental Problem', 'Sample content for Environmental Problem #45', 'uploads/sample45.jpg', '2024-05-20 07:15:00'),
(306, 'kokoko Regalaladoo', 'Blotter', 'Sample content for Blotter #46', 'uploads/sample46.jpg', '2024-05-27 09:30:00'),
(307, 'NONIEL', 'Concern', 'Sample content for Concern #47', 'uploads/sample47.jpg', '2024-06-12 02:15:00'),
(308, 'art', 'Lost and Found', 'Sample content for Lost and Found #48', 'uploads/sample48.jpg', '2024-06-22 04:20:00'),
(309, 'kokoko Regalaladoo', 'Violations', 'Sample content for Violations #49', 'uploads/sample49.jpg', '2024-07-12 01:30:00'),
(310, 'NONIEL', 'Environmental Problem', 'Sample content for Environmental Problem #50', 'uploads/sample50.jpg', '2024-07-20 06:00:00'),
(311, 'art', 'Blotter', 'Sample content for Blotter #51', 'uploads/sample51.jpg', '2024-01-10 02:15:00'),
(312, 'kokoko Regalaladoo', 'Concern', 'Sample content for Concern #52', 'uploads/sample52.jpg', '2024-01-20 04:20:00'),
(313, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #53', 'uploads/sample53.jpg', '2024-02-15 01:30:00'),
(314, 'art', 'Violations', 'Sample content for Violations #54', 'uploads/sample54.jpg', '2024-02-20 06:00:00'),
(315, 'kokoko Regalaladoo', 'Environmental Problem', 'Sample content for Environmental Problem #55', 'uploads/sample55.jpg', '2024-02-27 08:45:00'),
(316, 'NONIEL', 'Blotter', 'Sample content for Blotter #56', 'uploads/sample56.jpg', '2024-03-15 03:00:00'),
(317, 'art', 'Concern', 'Sample content for Concern #57', 'uploads/sample57.jpg', '2024-03-25 05:30:00'),
(318, 'kokoko Regalaladoo', 'Lost and Found', 'Sample content for Lost and Found #58', 'uploads/sample58.jpg', '2024-04-10 00:45:00'),
(319, 'NONIEL', 'Violations', 'Sample content for Violations #59', 'uploads/sample59.jpg', '2024-04-18 07:15:00'),
(320, 'art', 'Environmental Problem', 'Sample content for Environmental Problem #60', 'uploads/sample60.jpg', '2024-04-25 09:30:00'),
(321, 'kokoko Regalaladoo', 'Blotter', 'Sample content for Blotter #61', 'uploads/sample61.jpg', '2024-05-12 02:15:00'),
(322, 'NONIEL', 'Concern', 'Sample content for Concern #62', 'uploads/sample62.jpg', '2024-05-22 04:20:00'),
(323, 'art', 'Lost and Found', 'Sample content for Lost and Found #63', 'uploads/sample63.jpg', '2024-06-12 01:30:00'),
(324, 'kokoko Regalaladoo', 'Violations', 'Sample content for Violations #64', 'uploads/sample64.jpg', '2024-06-20 06:00:00'),
(325, 'NONIEL', 'Environmental Problem', 'Sample content for Environmental Problem #65', 'uploads/sample65.jpg', '2024-06-27 08:45:00'),
(326, 'art', 'Blotter', 'Sample content for Blotter #66', 'uploads/sample66.jpg', '2024-07-15 03:00:00'),
(327, 'kokoko Regalaladoo', 'Concern', 'Sample content for Concern #67', 'uploads/sample67.jpg', '2024-07-25 05:30:00'),
(328, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #68', 'uploads/sample68.jpg', '2024-01-12 00:45:00'),
(329, 'art', 'Violations', 'Sample content for Violations #69', 'uploads/sample69.jpg', '2024-01-22 07:15:00'),
(330, 'kokoko Regalaladoo', 'Environmental Problem', 'Sample content for Environmental Problem #70', 'uploads/sample70.jpg', '2024-01-29 09:30:00'),
(331, 'NONIEL', 'Blotter', 'Sample content for Blotter #71', 'uploads/sample71.jpg', '2024-02-15 02:15:00'),
(332, 'art', 'Concern', 'Sample content for Concern #72', 'uploads/sample72.jpg', '2024-02-25 04:20:00'),
(333, 'kokoko Regalaladoo', 'Lost and Found', 'Sample content for Lost and Found #73', 'uploads/sample73.jpg', '2024-03-12 01:30:00'),
(334, 'NONIEL', 'Violations', 'Sample content for Violations #74', 'uploads/sample74.jpg', '2024-03-22 06:00:00'),
(335, 'art', 'Environmental Problem', 'Sample content for Environmental Problem #75', 'uploads/sample75.jpg', '2024-03-29 08:45:00'),
(336, 'kokoko Regalaladoo', 'Blotter', 'Sample content for Blotter #76', 'uploads/sample76.jpg', '2024-04-15 03:00:00'),
(337, 'NONIEL', 'Concern', 'Sample content for Concern #77', 'uploads/sample77.jpg', '2024-04-25 05:30:00'),
(338, 'art', 'Lost and Found', 'Sample content for Lost and Found #78', 'uploads/sample78.jpg', '2024-05-10 00:45:00'),
(339, 'kokoko Regalaladoo', 'Violations', 'Sample content for Violations #79', 'uploads/sample79.jpg', '2024-05-18 07:15:00'),
(340, 'NONIEL', 'Environmental Problem', 'Sample content for Environmental Problem #80', 'uploads/sample80.jpg', '2024-05-25 09:30:00'),
(341, 'art', 'Blotter', 'Sample content for Blotter #81', 'uploads/sample81.jpg', '2024-06-15 02:15:00'),
(342, 'kokoko Regalaladoo', 'Concern', 'Sample content for Concern #82', 'uploads/sample82.jpg', '2024-06-25 04:20:00'),
(343, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #83', 'uploads/sample83.jpg', '2024-07-12 01:30:00'),
(344, 'art', 'Violations', 'Sample content for Violations #84', 'uploads/sample84.jpg', '2024-07-20 06:00:00'),
(345, 'kokoko Regalaladoo', 'Environmental Problem', 'Sample content for Environmental Problem #85', 'uploads/sample85.jpg', '2024-07-27 08:45:00'),
(346, 'NONIEL', 'Blotter', 'Sample content for Blotter #86', 'uploads/sample86.jpg', '2024-01-15 03:00:00'),
(347, 'art', 'Concern', 'Sample content for Concern #87', 'uploads/sample87.jpg', '2024-01-25 05:30:00'),
(348, 'kokoko Regalaladoo', 'Lost and Found', 'Sample content for Lost and Found #88', 'uploads/sample88.jpg', '2024-02-10 00:45:00'),
(349, 'NONIEL', 'Violations', 'Sample content for Violations #89', 'uploads/sample89.jpg', '2024-02-20 07:15:00'),
(350, 'art', 'Environmental Problem', 'Sample content for Environmental Problem #90', 'uploads/sample90.jpg', '2024-02-27 09:30:00'),
(351, 'kokoko Regalaladoo', 'Blotter', 'Sample content for Blotter #91', 'uploads/sample91.jpg', '2024-03-15 02:15:00'),
(352, 'NONIEL', 'Concern', 'Sample content for Concern #92', 'uploads/sample92.jpg', '2024-03-25 04:20:00'),
(353, 'art', 'Lost and Found', 'Sample content for Lost and Found #93', 'uploads/sample93.jpg', '2024-04-12 01:30:00'),
(354, 'kokoko Regalaladoo', 'Violations', 'Sample content for Violations #94', 'uploads/sample94.jpg', '2024-04-22 06:00:00'),
(355, 'NONIEL', 'Environmental Problem', 'Sample content for Environmental Problem #95', 'uploads/sample95.jpg', '2024-04-29 08:45:00'),
(356, 'art', 'Blotter', 'Sample content for Blotter #96', 'uploads/sample96.jpg', '2024-05-15 03:00:00'),
(357, 'kokoko Regalaladoo', 'Concern', 'Sample content for Concern #97', 'uploads/sample97.jpg', '2024-05-25 05:30:00'),
(358, 'NONIEL', 'Lost and Found', 'Sample content for Lost and Found #98', 'uploads/sample98.jpg', '2024-06-10 00:45:00'),
(359, 'art', 'Violations', 'Sample content for Violations #99', 'uploads/sample99.jpg', '2024-06-18 07:15:00'),
(360, 'kokoko Regalaladoo', 'Environmental Problem', 'Sample content for Environmental Problem #100', 'uploads/sample100.jpg', '2024-06-25 09:30:00'),
(361, 'Max Riv', 'Lost and Found', 'found 1 gram of chongkie', 'uploads/Screenshot 2024-02-21 133723.png', '2024-09-12 02:38:56');

-- --------------------------------------------------------

--
-- Table structure for table `profile`
--

CREATE TABLE `profile` (
  `users_id` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `usertype` varchar(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `mname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobileno` varchar(50) NOT NULL,
  `address` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `occupation` varchar(100) NOT NULL,
  `civilstatus` varchar(50) NOT NULL,
  `relegion` varchar(50) NOT NULL,
  `birthdate` date NOT NULL,
  `gender` varchar(10) NOT NULL,
  `role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profile`
--

INSERT INTO `profile` (`users_id`, `username`, `usertype`, `fname`, `mname`, `lname`, `email`, `mobileno`, `address`, `image`, `occupation`, `civilstatus`, `relegion`, `birthdate`, `gender`, `role`) VALUES
(14, 'Art Luis', 'admin', 'Art luis', '       baruelo', 'regala', 'regalaart312@gmail.com', '99598571', 'san pedro floridablanca pampanga', 'IMG-66a53dacbb4252.83542960.png', 'student', 'married', 'katol', '2002-03-02', 'male', ''),
(15, 'kokomartens', 'user', 'kokoko', '   luisitoooo', 'Regalaladooo', '2021305585@dhvsu.edu.ph', '99598571', 'san pedro floridablanca pampanga', 'IMG-66a53fb960f342.41692910.png', 'student', 'single', 'katol', '2002-03-01', 'sir', ''),
(19, 'Max', 'user', 'Max', '  Lim', 'Riv', 'nonielrvr18@gmail.com', '9669486345', 'Bancal, Guagua, Pampanga', 'IMG-66e253e7e3af14.33541112.png', 'student', 'single', 'muslim', '2002-10-18', 'male', ''),
(79, 'userski', 'admin', 'ern', 'jan', 'raz', 'razonn2133@gmail.com', '09523512341', 'Etivac', 'IMG-657bbc4fafd1d5.34282609.png', 'werker', 'married', 'catholic', '2014-07-01', 'male', 'head');

-- --------------------------------------------------------

--
-- Table structure for table `profile_pictures`
--

CREATE TABLE `profile_pictures` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `resident_list`
--

CREATE TABLE `resident_list` (
  `id` int(11) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `mname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobileno` varchar(255) NOT NULL,
  `Purok` varchar(255) NOT NULL,
  `occupation` varchar(255) NOT NULL,
  `civilstatus` varchar(255) NOT NULL,
  `relegion` varchar(255) NOT NULL,
  `birthdate` date NOT NULL,
  `gender` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resident_list`
--

INSERT INTO `resident_list` (`id`, `fname`, `mname`, `lname`, `email`, `mobileno`, `Purok`, `occupation`, `civilstatus`, `relegion`, `birthdate`, `gender`, `role`) VALUES
(5, 'FirstName33', 'MiddleName24', 'LastName19', 'user25@example.com', '+63965400739', '4', 'Nurse', 'Single', 'Catholic', '1964-07-27', 'Female', 'Head'),
(6, 'FirstName94', 'MiddleName85', 'LastName40', 'user43@example.com', '+63997331009', '4', 'Driver', 'Single', 'Iglesia ni Cristo', '1961-07-27', 'Other', 'Spouse'),
(8, 'FirstName85', 'MiddleName69', 'LastName88', 'user36@example.com', '+63911478630', '4', 'Engineer', 'Widowed', 'Catholic', '1989-07-27', 'Male', 'Spouse'),
(9, 'FirstName97', 'MiddleName4', 'LastName28', 'user27@example.com', '+63951828231', '5', 'Doctor', 'Widowed', 'Iglesia ni Cristo', '2006-07-27', 'Male', 'Head'),
(10, 'FirstName9', 'MiddleName1', 'LastName75', 'user74@example.com', '+63943901101', '6', 'Doctor', 'Single', 'Protestant', '2006-07-27', 'Other', 'Spouse'),
(12, 'FirstName9', 'MiddleName14', 'LastName39', 'user54@example.com', '+63951819320', '6', 'Engineer', 'Separated', 'Protestant', '1978-07-27', 'Female', 'Head'),
(13, 'FirstName15', 'MiddleName27', 'LastName90', 'user68@example.com', '+63968132508', '3', 'Driver', 'Married', 'Islam', '1996-07-27', 'Male', 'Spouse'),
(14, 'FirstName10', 'MiddleName10', 'LastName22', 'user77@example.com', '+63918150272', '4', 'Doctor', 'Separated', 'Islam', '1959-07-27', 'Female', 'Head'),
(15, 'FirstName94', 'MiddleName25', 'LastName43', 'user37@example.com', '+63955539819', '5', 'Nurse', 'Widowed', 'Islam', '1957-07-27', 'Other', 'Head'),
(16, 'FirstName70', 'MiddleName9', 'LastName32', 'user33@example.com', '+63967426435', '3', 'Driver', 'Widowed', 'Islam', '1983-07-27', 'Male', 'Head'),
(17, 'FirstName57', 'MiddleName57', 'LastName14', 'user98@example.com', '+63947284592', '3', 'Nurse', 'Widowed', 'Islam', '1967-07-27', 'Other', 'Head'),
(18, 'FirstName30', 'MiddleName57', 'LastName98', 'user16@example.com', '+63987206595', '6', 'Driver', 'Married', 'Islam', '1979-07-27', 'Male', 'Spouse'),
(20, 'FirstName91', 'MiddleName58', 'LastName17', 'user8@example.com', '+63988673248', '2', 'Engineer', 'Married', 'Islam', '1975-07-27', 'Female', 'Head'),
(21, 'FirstName42', 'MiddleName98', 'LastName65', 'user27@example.com', '+63942322924', '2', 'Engineer', 'Divorced', 'Catholic', '1959-07-27', 'Male', 'Head'),
(23, 'FirstName55', 'MiddleName80', 'LastName33', 'user25@example.com', '+63925054369', '4', 'Driver', 'Widowed', 'Iglesia ni Cristo', '1965-07-27', 'Other', 'Spouse'),
(24, 'FirstName55', 'MiddleName23', 'LastName52', 'user88@example.com', '+63983467258', '4', 'Engineer', 'Widowed', 'Islam', '1980-07-27', 'Male', 'Head'),
(25, 'FirstName87', 'MiddleName48', 'LastName80', 'user56@example.com', '+63937191132', '2', 'Driver', 'Separated', 'Islam', '1976-07-27', 'Male', 'Spouse'),
(26, 'FirstName67', 'MiddleName88', 'LastName42', 'user44@example.com', '+63992020454', '2', 'Nurse', 'Separated', 'Catholic', '1970-07-27', 'Female', 'Head'),
(27, 'FirstName95', 'MiddleName55', 'LastName91', 'user87@example.com', '+63963525446', '4', 'Driver', 'Single', 'Protestant', '1966-07-27', 'Other', 'Spouse'),
(28, 'FirstName13', 'MiddleName76', 'LastName42', 'user81@example.com', '+63980079924', '4', 'Doctor', 'Widowed', 'Iglesia ni Cristo', '1991-07-27', 'Other', 'Spouse'),
(29, 'FirstName29', 'MiddleName94', 'LastName83', 'user32@example.com', '+63911379183', '4', 'Nurse', 'Separated', 'Protestant', '1973-07-27', 'Female', 'Spouse'),
(30, 'FirstName70', 'MiddleName49', 'LastName33', 'user21@example.com', '+63902323301', '4', 'Doctor', 'Separated', 'Iglesia ni Cristo', '1974-07-27', 'Other', 'Spouse'),
(31, 'FirstName99', 'MiddleName6', 'LastName33', 'user45@example.com', '+63924007613', '6', 'Nurse', 'Widowed', 'Protestant', '2004-07-27', 'Male', 'Spouse'),
(32, 'FirstName27', 'MiddleName78', 'LastName10', 'user13@example.com', '+63933165780', '2', 'Doctor', 'Divorced', 'Iglesia ni Cristo', '1986-07-27', 'Male', 'Spouse'),
(33, 'FirstName46', 'MiddleName53', 'LastName23', 'user58@example.com', '+63921183184', '2', 'Driver', 'Separated', 'Protestant', '1981-07-27', 'Male', 'Spouse'),
(34, 'FirstName71', 'MiddleName78', 'LastName79', 'user59@example.com', '+63958934673', '2', 'Teacher', 'Single', 'Catholic', '1996-07-27', 'Other', 'Head'),
(35, 'FirstName74', 'MiddleName7', 'LastName10', 'user29@example.com', '+63914220246', '6', 'Driver', 'Widowed', 'Iglesia ni Cristo', '1972-07-27', 'Female', 'Spouse'),
(36, 'FirstName49', 'MiddleName89', 'LastName98', 'user24@example.com', '+63923206728', '3', 'Doctor', 'Divorced', 'Catholic', '1963-07-27', 'Male', 'Spouse'),
(37, 'FirstName46', 'MiddleName74', 'LastName30', 'user31@example.com', '+63964091688', '2', 'Doctor', 'Divorced', 'Protestant', '1959-07-27', 'Other', 'Head'),
(38, 'FirstName28', 'MiddleName96', 'LastName95', 'user89@example.com', '+63959576096', '2', 'Nurse', 'Separated', 'Protestant', '1982-07-27', 'Other', 'Spouse'),
(39, 'FirstName54', 'MiddleName18', 'LastName27', 'user83@example.com', '+63930248325', '1', 'Engineer', 'Divorced', 'Protestant', '1986-07-27', 'Other', 'Spouse'),
(40, 'FirstName92', 'MiddleName92', 'LastName82', 'user33@example.com', '+63919074607', '6', 'Engineer', 'Widowed', 'Catholic', '2002-07-27', 'Other', 'Head'),
(41, 'FirstName43', 'MiddleName43', 'LastName88', 'user10@example.com', '+63985859403', '1', 'Doctor', 'Single', 'Protestant', '1990-07-27', 'Female', 'Head'),
(42, 'FirstName50', 'MiddleName27', 'LastName88', 'user57@example.com', '+63919240968', '2', 'Nurse', 'Single', 'Catholic', '1977-07-27', 'Female', 'Head'),
(43, 'FirstName4', 'MiddleName45', 'LastName11', 'user20@example.com', '+63965851356', '5', 'Doctor', 'Widowed', 'Islam', '1984-07-27', 'Male', 'Head'),
(44, 'FirstName89', 'MiddleName2', 'LastName42', 'user3@example.com', '+63988364732', '3', 'Teacher', 'Married', 'Catholic', '1984-07-27', 'Male', 'Head'),
(45, 'FirstName17', 'MiddleName88', 'LastName92', 'user92@example.com', '+63985014466', '4', 'Driver', 'Married', 'Islam', '1968-07-27', 'Male', 'Head'),
(46, 'FirstName58', 'MiddleName62', 'LastName37', 'user98@example.com', '+63978505318', '6', 'Nurse', 'Single', 'Catholic', '1982-07-27', 'Female', 'Spouse'),
(47, 'FirstName44', 'MiddleName60', 'LastName67', 'user56@example.com', '+63979376178', '2', 'Teacher', 'Divorced', 'Catholic', '1969-07-27', 'Male', 'Spouse'),
(48, 'FirstName3', 'MiddleName69', 'LastName38', 'user79@example.com', '+63982963794', '5', 'Doctor', 'Widowed', 'Islam', '1994-07-27', 'Other', 'Head'),
(49, 'FirstName78', 'MiddleName87', 'LastName99', 'user34@example.com', '+63973529058', '4', 'Teacher', 'Divorced', 'Protestant', '1958-07-27', 'Other', 'Spouse'),
(50, 'FirstName46', 'MiddleName40', 'LastName59', 'user75@example.com', '+63997135782', '4', 'Teacher', 'Single', 'Iglesia ni Cristo', '1992-07-27', 'Other', 'Spouse'),
(51, 'FirstName10', 'MiddleName56', 'LastName51', 'user87@example.com', '+63977812124', '2', 'Engineer', 'Single', 'Catholic', '1959-07-27', 'Female', 'Spouse'),
(52, 'FirstName1', 'MiddleName89', 'LastName43', 'user46@example.com', '+63902319607', '5', 'Nurse', 'Separated', 'Iglesia ni Cristo', '1972-07-27', 'Female', 'Head'),
(53, 'FirstName37', 'MiddleName1', 'LastName94', 'user66@example.com', '+63947048367', '3', 'Doctor', 'Divorced', 'Iglesia ni Cristo', '1999-07-27', 'Other', 'Head'),
(54, 'FirstName81', 'MiddleName71', 'LastName12', 'user47@example.com', '+63997175204', '3', 'Doctor', 'Widowed', 'Catholic', '2000-07-27', 'Other', 'Head'),
(55, 'FirstName87', 'MiddleName98', 'LastName29', 'user50@example.com', '+63960791104', '4', 'Teacher', 'Married', 'Islam', '1981-07-27', 'Female', 'Spouse'),
(56, 'FirstName91', 'MiddleName58', 'LastName17', 'user13@example.com', '+63912615607', '2', 'Driver', 'Divorced', 'Protestant', '1957-07-27', 'Other', 'Head'),
(57, 'FirstName71', 'MiddleName11', 'LastName40', 'user66@example.com', '+63909329847', '4', 'Engineer', 'Widowed', 'Iglesia ni Cristo', '1983-07-27', 'Female', 'Head'),
(58, 'FirstName31', 'MiddleName4', 'LastName27', 'user20@example.com', '+63919577089', '3', 'Engineer', 'Widowed', 'Catholic', '1972-07-27', 'Male', 'Head'),
(59, 'FirstName93', 'MiddleName27', 'LastName56', 'user99@example.com', '+63923853637', '2', 'Doctor', 'Separated', 'Catholic', '1970-07-27', 'Male', 'Head'),
(60, 'FirstName63', 'MiddleName22', 'LastName19', 'user30@example.com', '+63993420665', '5', 'Teacher', 'Single', 'Iglesia ni Cristo', '1992-07-27', 'Other', 'Head'),
(61, 'FirstName18', 'MiddleName87', 'LastName78', 'user31@example.com', '+63920345088', '1', 'Driver', 'Single', 'Islam', '1975-07-27', 'Female', 'Spouse'),
(62, 'FirstName68', 'MiddleName77', 'LastName81', 'user72@example.com', '+63916389884', '5', 'Driver', 'Divorced', 'Islam', '1967-07-27', 'Other', 'Spouse'),
(63, 'FirstName20', 'MiddleName7', 'LastName73', 'user43@example.com', '+63994251503', '3', 'Doctor', 'Widowed', 'Islam', '1979-07-27', 'Male', 'Head'),
(64, 'FirstName32', 'MiddleName15', 'LastName79', 'user51@example.com', '+63913664733', '2', 'Doctor', 'Separated', 'Protestant', '1979-07-27', 'Other', 'Spouse'),
(65, 'FirstName66', 'MiddleName67', 'LastName35', 'user72@example.com', '+63954132860', '4', 'Engineer', 'Divorced', 'Protestant', '1970-07-27', 'Female', 'Head'),
(66, 'FirstName75', 'MiddleName99', 'LastName72', 'user59@example.com', '+63980433276', '2', 'Driver', 'Widowed', 'Islam', '1981-07-27', 'Female', 'Spouse'),
(67, 'FirstName4', 'MiddleName16', 'LastName66', 'user83@example.com', '+63914354502', '2', 'Driver', 'Married', 'Islam', '1991-07-27', 'Male', 'Head'),
(68, 'FirstName98', 'MiddleName55', 'LastName79', 'user32@example.com', '+63919548470', '1', 'Nurse', 'Single', 'Catholic', '1962-07-27', 'Other', 'Spouse'),
(69, 'FirstName36', 'MiddleName37', 'LastName76', 'user69@example.com', '+63914322236', '5', 'Driver', 'Divorced', 'Catholic', '1987-07-27', 'Other', 'Spouse'),
(70, 'FirstName86', 'MiddleName67', 'LastName74', 'user72@example.com', '+63936156610', '4', 'Engineer', 'Single', 'Iglesia ni Cristo', '1961-07-27', 'Other', 'Head'),
(71, 'FirstName36', 'MiddleName99', 'LastName87', 'user36@example.com', '+63917557808', '5', 'Doctor', 'Married', 'Catholic', '1974-07-27', 'Other', 'Head'),
(72, 'FirstName98', 'MiddleName65', 'LastName30', 'user55@example.com', '+63983783014', '4', 'Engineer', 'Divorced', 'Catholic', '1989-07-27', 'Male', 'Head'),
(73, 'FirstName68', 'MiddleName92', 'LastName54', 'user94@example.com', '+63906948613', '4', 'Doctor', 'Separated', 'Iglesia ni Cristo', '2001-07-27', 'Female', 'Spouse'),
(74, 'FirstName49', 'MiddleName78', 'LastName42', 'user78@example.com', '+63961570771', '5', 'Driver', 'Divorced', 'Catholic', '1967-07-27', 'Female', 'Spouse'),
(75, 'FirstName49', 'MiddleName84', 'LastName71', 'user6@example.com', '+63914933549', '4', 'Doctor', 'Divorced', 'Catholic', '1985-07-27', 'Female', 'Head'),
(76, 'FirstName49', 'MiddleName17', 'LastName39', 'user44@example.com', '+63900848039', '5', 'Nurse', 'Single', 'Islam', '1965-07-27', 'Male', 'Spouse'),
(77, 'FirstName2', 'MiddleName83', 'LastName5', 'user79@example.com', '+63976642716', '3', 'Teacher', 'Single', 'Protestant', '1971-07-27', 'Male', 'Head'),
(78, 'FirstName41', 'MiddleName96', 'LastName56', 'user94@example.com', '+63997844831', '1', 'Doctor', 'Divorced', 'Catholic', '1959-07-27', 'Female', 'Spouse'),
(79, 'FirstName51', 'MiddleName81', 'LastName49', 'user1@example.com', '+63958348423', '6', 'Nurse', 'Single', 'Iglesia ni Cristo', '1974-07-27', 'Female', 'Spouse'),
(80, 'FirstName46', 'MiddleName53', 'LastName28', 'user80@example.com', '+63915717331', '3', 'Doctor', 'Married', 'Catholic', '2001-07-27', 'Other', 'Spouse'),
(81, 'FirstName33', 'MiddleName69', 'LastName47', 'user24@example.com', '+63980776116', '2', 'Teacher', 'Single', 'Protestant', '1996-07-27', 'Other', 'Spouse'),
(82, 'FirstName4', 'MiddleName73', 'LastName52', 'user43@example.com', '+63954888126', '3', 'Nurse', 'Married', 'Protestant', '1978-07-27', 'Other', 'Head'),
(83, 'FirstName2', 'MiddleName51', 'LastName50', 'user93@example.com', '+63915498092', '6', 'Doctor', 'Widowed', 'Islam', '2001-07-27', 'Other', 'Head'),
(84, 'FirstName89', 'MiddleName82', 'LastName43', 'user71@example.com', '+63923514863', '1', 'Nurse', 'Separated', 'Protestant', '1996-07-27', 'Male', 'Spouse'),
(85, 'FirstName19', 'MiddleName91', 'LastName95', 'user3@example.com', '+63927507581', '2', 'Nurse', 'Widowed', 'Catholic', '1997-07-27', 'Male', 'Head'),
(86, 'FirstName37', 'MiddleName65', 'LastName16', 'user83@example.com', '+63966942150', '6', 'Engineer', 'Single', 'Protestant', '1967-07-27', 'Other', 'Head'),
(87, 'FirstName28', 'MiddleName51', 'LastName68', 'user87@example.com', '+63929171423', '6', 'Doctor', 'Widowed', 'Islam', '1997-07-27', 'Female', 'Head'),
(88, 'FirstName9', 'MiddleName4', 'LastName93', 'user52@example.com', '+63978842228', '3', 'Nurse', 'Single', 'Islam', '1992-07-27', 'Male', 'Spouse'),
(89, 'FirstName32', 'MiddleName71', 'LastName58', 'user76@example.com', '+63904808363', '6', 'Nurse', 'Separated', 'Iglesia ni Cristo', '1977-07-27', 'Female', 'Spouse'),
(90, 'FirstName81', 'MiddleName40', 'LastName58', 'user69@example.com', '+63968576478', '3', 'Driver', 'Single', 'Iglesia ni Cristo', '2005-07-27', 'Female', 'Spouse'),
(91, 'FirstName76', 'MiddleName2', 'LastName85', 'user16@example.com', '+63926062975', '5', 'Engineer', 'Married', 'Islam', '1999-07-27', 'Other', 'Spouse'),
(92, 'FirstName48', 'MiddleName64', 'LastName77', 'user91@example.com', '+63924190821', '3', 'Nurse', 'Single', 'Iglesia ni Cristo', '1997-07-27', 'Other', 'Spouse'),
(93, 'FirstName96', 'MiddleName42', 'LastName20', 'user74@example.com', '+63908421818', '2', 'Driver', 'Divorced', 'Catholic', '1985-07-27', 'Female', 'Head'),
(94, 'FirstName100', 'MiddleName2', 'LastName13', 'user56@example.com', '+63941032967', '3', 'Nurse', 'Married', 'Protestant', '1981-07-27', 'Male', 'Spouse'),
(95, 'FirstName51', 'MiddleName32', 'LastName9', 'user48@example.com', '+63912847596', '2', 'Nurse', 'Widowed', 'Islam', '1984-07-27', 'Other', 'Head'),
(96, 'FirstName74', 'MiddleName16', 'LastName58', 'user40@example.com', '+63928281560', '2', 'Engineer', 'Divorced', 'Iglesia ni Cristo', '1978-07-27', 'Female', 'Head'),
(97, 'FirstName9', 'MiddleName98', 'LastName64', 'user24@example.com', '+63927248978', '4', 'Doctor', 'Married', 'Islam', '1984-07-27', 'Other', 'Head'),
(98, 'FirstName22', 'MiddleName92', 'LastName92', 'user86@example.com', '+63952581438', '1', 'Nurse', 'Divorced', 'Catholic', '1990-07-27', 'Male', 'Head'),
(99, 'FirstName97', 'MiddleName43', 'LastName24', 'user90@example.com', '+63975769301', '1', 'Engineer', 'Single', 'Catholic', '1977-07-27', 'Other', 'Head'),
(100, 'FirstName11', 'MiddleName61', 'LastName73', 'user82@example.com', '+63990467930', '1', 'Nurse', 'Separated', 'Islam', '1966-07-27', 'Other', 'Head'),
(101, 'FirstName62', 'MiddleName19', 'LastName9', 'user88@example.com', '+63910312760', '6', 'Teacher', 'Married', 'Iglesia ni Cristo', '1999-07-27', 'Female', 'Head'),
(102, 'FirstName82', 'MiddleName91', 'LastName11', 'user80@example.com', '+63967234818', '6', 'Driver', 'Married', 'Iglesia ni Cristo', '1969-07-27', 'Other', 'Spouse'),
(103, 'FirstName2', 'MiddleName32', 'LastName53', 'user71@example.com', '+63994188640', '4', 'Teacher', 'Separated', 'Catholic', '1995-07-27', 'Female', 'Spouse'),
(104, 'FirstName87', 'MiddleName71', 'LastName91', 'user42@example.com', '+63938088014', '4', 'Teacher', 'Divorced', 'Protestant', '1989-07-27', 'Female', 'Spouse'),
(105, 'FirstName69', 'MiddleName75', 'LastName69', 'user18@example.com', '+63982798463', '4', 'Doctor', 'Single', 'Islam', '1967-07-27', 'Male', 'Head'),
(106, 'FirstName1', 'MiddleName20', 'LastName99', 'user31@example.com', '+63960322408', '1', 'Nurse', 'Separated', 'Protestant', '1979-07-27', 'Female', 'Spouse'),
(107, 'art', 'luisito', 'baruelo', 'regalaart312@gmail.com', '99598571', '1', 'student', 'Married', 'Jehovahs-Witness', '2006-06-15', 'Male', 'Head');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `mname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `user` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobileno` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `occupation` varchar(255) NOT NULL,
  `civilstatus` varchar(255) NOT NULL,
  `relegion` varchar(255) NOT NULL,
  `birthdate` date NOT NULL,
  `gender` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `usertype` varchar(255) NOT NULL DEFAULT 'user',
  `image` varchar(255) NOT NULL DEFAULT 'defaultimage.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fname`, `mname`, `lname`, `user`, `email`, `password`, `mobileno`, `address`, `occupation`, `civilstatus`, `relegion`, `birthdate`, `gender`, `role`, `code`, `status`, `usertype`, `image`) VALUES
(14, 'Art luis', '       baruelo', 'regala', 'Art Luis', 'regalaart312@gmail.com', '$2y$10$XJ2HkA/YMKooz5wkTtheYOlYmMyL5MNH6ufev5bH5GNNpQxb/myoq', '99598571', 'san pedro floridablanca pampanga', 'student', 'married', 'katol', '2002-03-02', 'male', '', '0', 'Verified', 'admin', 'IMG-66a53dacbb4252.83542960.png'),
(15, 'kokoko', '   luisitoooo', 'Regalaladooo', 'kokomartens', '2021305585@dhvsu.edu.ph', '$2y$10$XM0bc3NlDjOfZSPA45rbJuMUQVeKbLh5zt5KfBdxqMot1YS3XY1n2', '99598571', 'san pedro floridablanca pampanga', 'student', 'single', 'katol', '2002-03-01', 'sir', '', '0', 'Verified', 'user', 'IMG-66a53fb960f342.41692910.png'),
(19, 'Max', '  Lim', 'Riv', 'Max', 'nonielrvr18@gmail.com', '$2y$10$OZsOqP7P7ltKxSfcx53GOunvHOBCZeXlSTHqbOBV7goGg5QxnCDOq', '9669486345', 'Bancal, Guagua, Pampanga', 'student', 'single', 'muslim', '2002-10-18', 'male', '', '0', 'Verified', 'user', 'IMG-66e253e7e3af14.33541112.png');

--
-- Triggers `users`
--
DELIMITER $$
CREATE TRIGGER `DELETE` AFTER DELETE ON `users` FOR EACH ROW INSERT INTO audit_log (action, users_id, timeDate, username, usertype,details)
VALUES ('DELETE', OLD.id, NOW(), OLD.user, OLD.usertype, CONCAT('Account has been deleted'))
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `INSERT` AFTER INSERT ON `users` FOR EACH ROW INSERT INTO audit_log (action, users_id, timeDate, username,usertype, details)
VALUES ('INSERT', NEW.id, NOW(), NEW.user, NEW.usertype,CONCAT('Account has been registered'))
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `UPDATE` AFTER UPDATE ON `users` FOR EACH ROW INSERT INTO audit_log (action, users_id, timeDate, username,usertype, details)
VALUES ('UPDATE', NEW.id, NOW(), NEW.user, NEW.usertype, CONCAT('Account has been updated'))
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `after_update_on_profile` AFTER UPDATE ON `users` FOR EACH ROW UPDATE profile 
    SET
        usertype = NEW.usertype, 
        username = NEW.user, 
        fname = NEW.fname,
        mname = NEW.mname, 
        lname = NEW.lname, 
        email = NEW.email,  
        address = NEW.address, 
        mobileno = NEW.mobileno, 
        image = NEW.image,
        occupation = NEW.occupation,
        civilstatus = NEW.civilstatus,
        relegion = NEW.relegion,
        birthdate = NEW.birthdate,
        gender = NEW.gender,
        role = NEW.role
    WHERE users_id = NEW.id
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `delete profile` AFTER DELETE ON `users` FOR EACH ROW DELETE FROM profile WHERE users_id = OLD.id
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `insert to profile table` AFTER INSERT ON `users` FOR EACH ROW INSERT INTO profile (
        users_id, 
        usertype, 
        username, 
        fname,
    	mname,
        lname, 
        email, 
        mobileno, 
        address, 
        image,
        occupation,
        civilstatus,
        relegion,
        birthdate,
        gender,
        role
    ) 
    VALUES (
        NEW.id, 
        NEW.usertype, 
        NEW.user, 
        NEW.fname, 
        NEW.mname, 
        NEW.lname, 
        NEW.email, 
        NEW.mobileno, 
        NEW.address, 
        NEW.image,
        NEW.occupation,
        NEW.civilstatus,
        NEW.relegion,
        NEW.birthdate,
        NEW.gender,
        NEW.role
    )
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `user_feedback`
--

CREATE TABLE `user_feedback` (
  `id` int(11) NOT NULL,
  `user` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `information_star` int(1) DEFAULT NULL,
  `userinterface_star` int(1) DEFAULT NULL,
  `navigation_star` int(1) DEFAULT NULL,
  `content_star` int(1) DEFAULT NULL,
  `overallsatisfaction_star` int(1) DEFAULT NULL,
  `timestamp` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_feedback`
--

INSERT INTO `user_feedback` (`id`, `user`, `email`, `description`, `information_star`, `userinterface_star`, `navigation_star`, `content_star`, `overallsatisfaction_star`, `timestamp`) VALUES
(13, 'kokomartens', '2021305585@dhvsu.edu.ph', 'xczxxzcxzczxczxczxczxc', 5, 5, 5, 5, 5, '2024-07-31 13:42:53'),
(14, 'kokomartens', '2021305585@dhvsu.edu.ph', 'sszczxczxczxc', 1, 1, 1, 1, 1, '2024-07-31 13:43:29'),
(15, 'kokomartens', '2021305585@dhvsu.edu.ph', 'xczxczxczxczxczxc', 2, 2, 2, 2, 2, '2024-07-31 13:43:37'),
(16, 'kokomartens', '2021305585@dhvsu.edu.ph', 'zxczxczxczxczxczxczx', 3, 3, 3, 3, 3, '2024-07-31 13:43:44'),
(17, 'kokomartens', '2021305585@dhvsu.edu.ph', 'zxczxczxczxczxczx', 4, 4, 4, 4, 4, '2024-07-31 13:43:52'),
(18, 'kokomartens', '2021305585@dhvsu.edu.ph', 'saasda sdasdasdasd asasddddddddd ddddddddd dddddd ddddddddd', 1, 1, 2, 3, 1, '2024-07-31 13:50:58'),
(19, 'kokomartens', '2021305585@dhvsu.edu.ph', 'afffffffffffffffffffffffffff', 3, 3, 4, 5, 3, '2024-07-31 13:51:09'),
(20, 'kokomartens', '2021305585@dhvsu.edu.ph', 'sassdasdsdasdadasdasdasd', 5, 5, 5, 5, 5, '2024-07-31 13:51:21'),
(21, 'kokomartens', '2021305585@dhvsu.edu.ph', 'dasdadasdadadas', 5, 5, 5, 5, 5, '2024-07-31 13:51:31'),
(22, 'kokomartens', '2021305585@dhvsu.edu.ph', 'dasdadasdadadas', 5, 5, 5, 5, 5, '2024-07-31 16:46:33'),
(23, 'kokomartens', '2021305585@dhvsu.edu.ph', 'dasdadasdadadas', 5, 5, 5, 5, 5, '2024-07-31 16:46:58'),
(24, 'kokomartens', '2021305585@dhvsu.edu.ph', 'dasdadasdadadas', 5, 5, 5, 5, 5, '2024-07-31 16:47:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminpost`
--
ALTER TABLE `adminpost`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `document_requests`
--
ALTER TABLE `document_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profile`
--
ALTER TABLE `profile`
  ADD PRIMARY KEY (`users_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `profile_pictures`
--
ALTER TABLE `profile_pictures`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `resident_list`
--
ALTER TABLE `resident_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_feedback`
--
ALTER TABLE `user_feedback`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminpost`
--
ALTER TABLE `adminpost`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `audit_log`
--
ALTER TABLE `audit_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1176;

--
-- AUTO_INCREMENT for table `document_requests`
--
ALTER TABLE `document_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=362;

--
-- AUTO_INCREMENT for table `profile_pictures`
--
ALTER TABLE `profile_pictures`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `resident_list`
--
ALTER TABLE `resident_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `user_feedback`
--
ALTER TABLE `user_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `profile_pictures`
--
ALTER TABLE `profile_pictures`
  ADD CONSTRAINT `profile_pictures_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
