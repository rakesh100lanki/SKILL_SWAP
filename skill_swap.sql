-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 14, 2025 at 02:28 PM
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
-- Database: `skill_swap`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `email` text NOT NULL,
  `pwd` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `name`, `email`, `pwd`, `created_at`, `updated_at`) VALUES
(1, 'Rakesh', 'rakeshsolanki@gmail.com', 'Project123', '2025-07-17 09:12:47', '2025-07-17 09:12:47');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `conversations`
--

CREATE TABLE `conversations` (
  `id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `user1_id` int(11) NOT NULL,
  `user2_id` int(11) NOT NULL,
  `min_user_id` int(11) NOT NULL,
  `max_user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('active','closed','archived') DEFAULT 'active'
) ;

--
-- Dumping data for table `conversations`
--

INSERT INTO `conversations` (`id`, `request_id`, `user1_id`, `user2_id`, `min_user_id`, `max_user_id`, `created_at`, `updated_at`, `status`) VALUES
(8, 54, 25, 1, 1, 25, '2025-10-01 06:59:45', '2025-10-10 17:10:57', 'closed'),
(11, 57, 21, 1, 1, 21, '2025-10-03 17:30:47', '2025-10-10 17:11:08', 'closed'),
(13, 60, 25, 1, 1, 25, '2025-10-10 17:12:51', '2025-10-10 17:12:51', 'active'),
(26, 69, 22, 1, 1, 22, '2025-11-09 03:23:02', '2025-11-10 03:23:25', 'closed'),
(27, 72, 26, 1, 1, 26, '2025-11-09 07:05:58', '2025-11-10 03:21:06', 'closed'),
(28, 86, 29, 28, 28, 29, '2025-11-14 11:59:02', '2025-11-14 11:59:02', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `conversation_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `conversation_id`, `sender_id`, `receiver_id`, `message`, `is_read`, `created_at`) VALUES
(1, 8, 1, 25, 'Hello! I\'ve accepted your skill swap request. Let\'s coordinate our session!', 1, '2025-10-01 06:59:45'),
(2, 8, 1, 25, 'hy', 1, '2025-10-01 07:14:58'),
(3, 8, 25, 1, 'bol', 1, '2025-10-01 07:15:30'),
(4, 8, 1, 25, 'kai ni', 1, '2025-10-01 07:17:47'),
(15, 11, 1, 21, 'Hello! I\'ve accepted your skill swap request. Let\'s coordinate our session!', 1, '2025-10-03 17:30:47'),
(16, 11, 1, 21, 'helo', 1, '2025-10-03 17:31:06'),
(17, 11, 1, 21, 'hy', 1, '2025-10-03 17:44:24'),
(18, 11, 21, 1, 'bolne', 1, '2025-10-03 17:44:43'),
(19, 8, 25, 1, 'hey', 1, '2025-10-10 16:04:06'),
(20, 8, 1, 25, 'Bol', 1, '2025-10-10 16:04:20'),
(21, 8, 25, 1, 'su kre', 1, '2025-10-10 16:04:30'),
(22, 12, 25, 25, 'Hello! I\'ve accepted your skill swap request. Let\'s coordinate our session!', 0, '2025-10-10 16:04:52'),
(23, 13, 1, 25, 'Hello! I\'ve accepted your skill swap request. Let\'s coordinate our session!', 1, '2025-10-10 16:26:53'),
(24, 14, 1, 25, 'Hello! I\'ve accepted your skill swap request. Let\'s coordinate our session!', 1, '2025-10-10 16:27:02'),
(25, 13, 1, 25, 'Hello! I\'ve accepted your skill swap request. Let\'s coordinate our session!', 1, '2025-10-10 17:12:51'),
(26, 13, 1, 25, 'hy', 1, '2025-10-10 17:13:12'),
(27, 13, 1, 25, 'helo', 1, '2025-10-10 17:14:33'),
(28, 13, 25, 1, 'bol', 1, '2025-10-10 17:14:42'),
(29, 13, 1, 25, 'su kre', 1, '2025-10-10 17:14:50'),
(30, 14, 1, 22, 'Hello! I\'ve accepted your skill swap request. Let\'s coordinate our session!', 1, '2025-10-10 17:16:36'),
(31, 14, 1, 22, 'hy', 1, '2025-10-29 05:01:46'),
(32, 14, 22, 1, 'BOL', 1, '2025-10-29 05:02:39'),
(35, 26, 1, 22, 'Hello! I\'ve accepted your skill swap request. Let\'s coordinate our session!', 0, '2025-11-09 03:23:02'),
(36, 27, 1, 26, 'Hello! I\'ve accepted your skill swap request. Let\'s coordinate our session!', 0, '2025-11-09 07:05:58'),
(37, 28, 28, 29, 'Hello! I\'ve accepted your skill swap request. Let\'s coordinate our session!', 1, '2025-11-14 11:59:02');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(50) DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `type`, `is_read`, `created_at`) VALUES
(1, 16, 'Your request has been accepted by ', 'info', 1, '2025-09-13 02:11:19'),
(2, 16, 'Your request has been accepted and scheduled by ', 'info', 1, '2025-09-13 02:30:31'),
(3, 16, 'Your request has been accepted and scheduled by ', 'info', 1, '2025-09-13 04:03:31'),
(4, 16, 'Your request has been accepted and scheduled by ', 'info', 1, '2025-09-13 04:08:37'),
(5, 16, 'Your request has been accepted and scheduled by ', 'info', 1, '2025-09-13 04:21:25'),
(6, 16, 'Your request has been accepted and scheduled by rajesh bhai', 'info', 1, '2025-09-13 04:41:47'),
(7, 16, 'Your request has been accepted and scheduled by Hitesh Nandola', 'info', 1, '2025-09-13 04:46:22'),
(8, 16, 'Your request has been accepted and scheduled by Hitesh Nandola', 'info', 1, '2025-09-13 04:50:03'),
(9, 1, 'Your request has been accepted and scheduled by token t', 'info', 1, '2025-09-16 03:35:30'),
(10, 1, 'Your request has been accepted and scheduled by img image ', 'info', 1, '2025-09-16 05:49:21'),
(11, 1, 'Your request has been accepted and scheduled by sagar  solanki', 'info', 1, '2025-09-18 03:25:17'),
(12, 1, 'Your request has been accepted and scheduled by sagar  solanki', 'info', 1, '2025-09-18 03:38:47'),
(13, 1, 'Your request has been accepted and scheduled by sagar  solanki', 'info', 1, '2025-09-18 03:49:40'),
(14, 1, 'Your request has been accepted and scheduled by sagar  solanki', 'info', 1, '2025-09-18 03:52:04'),
(15, 1, 'Your request has been accepted and scheduled by sagar  solanki', 'info', 1, '2025-09-18 04:06:18'),
(16, 1, 'Your request has been accepted and scheduled by sagar  solanki', 'info', 1, '2025-09-18 04:10:48'),
(17, 16, 'Your request was rejected by rajesh bhai', 'info', 1, '2025-09-19 12:44:09'),
(18, 16, 'Your request has been accepted and scheduled by raj raj', 'info', 1, '2025-09-19 12:45:46'),
(19, 13, 'Your request has been accepted and scheduled by rakesh', 'info', 0, '2025-09-19 12:57:19'),
(20, 16, 'Your request has been accepted and scheduled by rakesh', 'info', 1, '2025-09-19 12:59:11'),
(21, 1, 'Your request has been accepted and scheduled by vishal solanki', 'info', 1, '2025-09-19 13:11:01'),
(22, 1, 'Your request has been accepted and scheduled by vishal solanki', 'info', 1, '2025-09-19 13:50:52'),
(25, 22, 'Your request has been accepted and scheduled by demo 3', 'info', 0, '2025-09-20 07:04:20');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `rater_id` int(11) NOT NULL,
  `rated_user_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `feedback` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `request_id`, `rater_id`, `rated_user_id`, `rating`, `feedback`, `created_at`) VALUES
(1, 30, 1, 17, 5, NULL, '2025-09-16 04:37:47'),
(2, 26, 1, 16, 4, NULL, '2025-09-16 04:43:59'),
(3, 25, 1, 16, 3, NULL, '2025-09-16 05:14:11'),
(4, 24, 1, 16, 3, NULL, '2025-09-16 05:15:36'),
(5, 23, 1, 16, 3, NULL, '2025-09-16 05:16:47'),
(6, 22, 1, 16, 3, NULL, '2025-09-16 05:20:55'),
(7, 21, 1, 16, 3, NULL, '2025-09-16 05:22:42'),
(8, 20, 1, 2, 3, NULL, '2025-09-16 05:28:42'),
(9, 6, 10, 1, 3, NULL, '2025-09-16 05:49:45'),
(10, 32, 19, 1, 4, NULL, '2025-09-18 03:48:48'),
(11, 6, 1, 10, 5, NULL, '2025-09-18 13:49:47'),
(12, 1, 1, 5, 4, NULL, '2025-09-18 14:20:21'),
(13, 42, 21, 1, 5, NULL, '2025-09-19 13:49:40'),
(14, 42, 1, 21, 3, NULL, '2025-09-19 13:49:56'),
(15, 46, 22, 25, 4, NULL, '2025-09-20 07:07:44'),
(16, 46, 25, 22, 4, NULL, '2025-09-20 07:08:17'),
(17, 45, 1, 21, 4, 'good', '2025-09-24 04:54:36'),
(18, 72, 1, 26, 4, 'good teaching\r\n', '2025-11-14 11:16:34');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `reported_by` int(11) NOT NULL,
  `reported_user` int(11) DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('pending','reviewed','resolved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `reported_by`, `reported_user`, `reason`, `description`, `status`, `created_at`) VALUES
(1, 1, 10, 'Fake Profile', 'this is an fake profile', 'pending', '2025-09-18 13:45:03'),
(2, 1, 10, 'Fake Profile', 'fake ', 'pending', '2025-09-18 13:50:32'),
(3, 1, 17, 'Fake Profile', 'this is fake', 'pending', '2025-09-19 04:32:16'),
(4, 1, 25, 'Other', 'Dont teach me.', 'pending', '2025-11-14 11:17:34'),
(5, 1, 12, 'Fake Profile', 'This is fake profile', 'pending', '2025-11-14 11:19:15');

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `requested_skill` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','active','rejected','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `scheduled_date` datetime DEFAULT NULL,
  `meeting_link` varchar(255) DEFAULT NULL,
  `conversation_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `sender_id`, `receiver_id`, `requested_skill`, `message`, `status`, `created_at`, `scheduled_date`, `meeting_link`, `conversation_id`) VALUES
(1, 1, 5, '', 'hrgr', 'completed', '2025-08-23 12:26:05', NULL, NULL, 13),
(2, 1, 10, 'helo', 'gdfvxvd', 'pending', '2025-08-23 12:29:18', NULL, NULL, 13),
(3, 1, 6, 'helo', 'gfdgdfg', 'pending', '2025-08-23 12:57:10', NULL, NULL, 13),
(4, 1, 6, 'hello', 'hello', 'pending', '2025-08-23 13:21:02', NULL, NULL, 13),
(5, 1, 11, 'helo', 'hello', 'pending', '2025-08-23 13:43:14', NULL, NULL, 13),
(6, 1, 10, 'Gaming', 'Im interested', 'completed', '2025-08-25 01:48:44', '2025-09-30 11:19:00', 'https://app.zoom.us/wc', 13),
(7, 1, 12, 'Gaming', 'hello', 'completed', '2025-08-25 03:19:07', NULL, NULL, 13),
(8, 12, 11, 'hello', 'hellllo', 'pending', '2025-08-25 09:59:57', NULL, NULL, 13),
(9, 12, 5, 'Gaming', 'Testing ', 'rejected', '2025-08-27 16:37:39', NULL, NULL, 13),
(10, 12, 5, 'Gaming', 'Testing ', 'completed', '2025-08-27 16:53:16', NULL, NULL, 13),
(18, 2, 1, 'python', 'can I teach me', 'completed', '2025-09-12 06:03:17', NULL, NULL, 13),
(19, 17, 16, 'hello', 'im interested', 'completed', '2025-09-12 13:51:11', NULL, NULL, 13),
(20, 2, 1, 'Gaming', 'data science\r\n\r\n', 'completed', '2025-09-12 17:52:13', NULL, NULL, 13),
(21, 16, 1, 'AI ML', 'Im interested', 'completed', '2025-09-12 18:26:44', NULL, NULL, 13),
(22, 16, 1, 'java', 'Im interested', 'completed', '2025-09-13 02:11:13', NULL, NULL, 13),
(23, 16, 1, 'python', 'Im interested', 'completed', '2025-09-13 02:30:08', '2025-09-24 08:01:00', 'https://app.zoom.us/wc', 13),
(24, 16, 1, 'python', 'im interested', 'completed', '2025-09-13 04:02:48', '2025-09-25 01:33:00', 'https://app.zoom.us/wc', 13),
(25, 16, 1, 'C#', 'Im insterested', 'completed', '2025-09-13 04:08:22', '2025-09-17 00:38:00', 'https://app.zoom.us/wc', 13),
(26, 16, 1, 'JAVA ', 'Im interested', 'completed', '2025-09-13 04:21:00', '2025-09-30 09:53:00', 'https://app.zoom.us/wc', 13),
(27, 16, 16, 'javascrit', 'yes', 'completed', '2025-09-13 04:40:59', '2025-09-13 10:11:00', 'https://app.zoom.us/wc', 13),
(28, 16, 15, 'react', 'hi i learn react', 'completed', '2025-09-13 04:42:50', '2025-09-13 10:17:00', 'https://app.zoom.us/wc', 13),
(29, 16, 15, 'java', 'test', 'completed', '2025-09-13 04:49:42', '2025-09-13 10:20:00', 'https://app.zoom.us/wc', 13),
(30, 1, 17, 'Gaming', 'im interested', 'completed', '2025-09-16 03:34:37', '2025-09-25 09:05:00', 'https://app.zoom.us/wc', 13),
(31, 1, 19, 'Data science', 'Im interested', 'completed', '2025-09-18 03:24:38', '2025-09-30 08:55:00', 'https://app.zoom.us/wc', 13),
(32, 1, 19, 'Data science', 'im exited\r\n', 'completed', '2025-09-18 03:29:09', '2025-09-26 09:08:00', 'https://app.zoom.us/wc', 13),
(33, 1, 19, 'Data science', 'im interested', 'completed', '2025-09-18 03:49:28', '2025-09-26 09:19:00', 'https://app.zoom.us/wc', 13),
(34, 1, 19, 'Data science', 'hey, I like that', 'completed', '2025-09-18 03:50:57', '2025-09-16 02:21:00', 'https://app.zoom.us/wc', 13),
(35, 1, 19, 'Data science', 'im interested', 'completed', '2025-09-18 04:06:00', '2025-09-27 09:36:00', 'https://app.zoom.us/wc', 13),
(36, 1, 19, 'Data science', 'hi', 'completed', '2025-09-18 04:10:21', '2025-09-27 09:40:00', 'https://app.zoom.us/wc', 13),
(37, 16, 19, 'Data science', 'im interested', 'pending', '2025-09-19 12:39:48', NULL, NULL, 13),
(38, 16, 16, 'Data science', 'im interested\r\n', 'rejected', '2025-09-19 12:42:50', NULL, NULL, 13),
(39, 16, 12, 'python', 'im interested', 'completed', '2025-09-19 12:45:33', '2025-09-17 18:15:00', 'https://app.zoom.us/wc', 13),
(40, 16, 1, 'Data science', 'im interested', 'completed', '2025-09-19 12:50:10', '2025-09-25 18:28:00', 'https://app.zoom.us/wc', 13),
(41, 13, 1, 'Data science', 'im interested', 'completed', '2025-09-19 12:56:43', '2025-09-12 18:27:00', 'https://app.zoom.us/wc', 13),
(42, 1, 21, 'Account', 'im interested', 'completed', '2025-09-19 13:10:04', '2025-09-10 18:40:00', 'https://app.zoom.us/wc', 13),
(43, 1, 21, 'Data science', 'interested', 'completed', '2025-09-19 13:50:39', '2025-09-30 19:22:00', 'https://app.zoom.us/wc', 13),
(44, 21, 1, 'Data science', 'interested', 'completed', '2025-09-19 16:08:01', '2025-09-24 21:53:00', 'https://app.zoom.us/wc', 13),
(45, 21, 1, 'Data science', 'interested', 'completed', '2025-09-19 16:10:08', '2025-09-04 21:45:00', 'https://app.zoom.us/wc', 13),
(46, 22, 25, 'photography', 'im interested', 'completed', '2025-09-20 07:03:44', '2025-09-22 12:34:00', 'https://app.zoom.us/wc', 13),
(47, 1, 25, 'photography', 'hey', 'completed', '2025-09-26 05:03:40', '2025-09-27 10:34:00', 'https://app.zoom.us/wc', 8),
(48, 25, 1, 'Data science', 'ewds', 'completed', '2025-10-01 06:42:51', '2025-10-31 12:12:00', 'https://app.zoom.us/wc', 8),
(49, 25, 25, 'hello', 'fdsd', 'rejected', '2025-10-01 06:50:58', NULL, NULL, 13),
(50, 25, 25, 'hello', 'fdsd', 'rejected', '2025-10-01 06:51:14', NULL, NULL, 13),
(51, 25, 1, 'photography', 'dsfdsf', 'completed', '2025-10-01 06:51:47', '2025-10-30 12:21:00', 'https://app.zoom.us/wc', 8),
(52, 25, 1, 'Gaming', 'dsdsd', 'completed', '2025-10-01 06:58:00', '2025-10-31 12:28:00', 'https://app.zoom.us/wc', 8),
(53, 25, 25, 'Gaming', 'dsferer', 'completed', '2025-10-01 06:59:15', '2025-10-24 21:34:00', 'https://app.zoom.us/wc', 12),
(54, 25, 1, 'hello', 'weew', 'completed', '2025-10-01 06:59:34', '2025-10-23 12:29:00', 'https://app.zoom.us/wc', 8),
(55, 1, 21, 'hello', 'desdsd', 'completed', '2025-10-03 15:56:44', '2025-10-23 21:27:00', 'https://app.zoom.us/wc', 11),
(56, 21, 1, 'python', 'sddsds', 'completed', '2025-10-03 16:01:54', '2025-10-23 21:32:00', 'https://app.zoom.us/wc', 11),
(57, 21, 1, 'data science', 'saa', 'completed', '2025-10-03 17:30:34', '2025-10-24 23:00:00', 'https://app.zoom.us/wc', 11),
(58, 25, 1, 'data science', 'dsdsd', 'completed', '2025-10-10 16:24:56', '2025-10-03 21:55:00', 'https://app.zoom.us/wc', 13),
(59, 25, 1, 'data science', 'dsdsd', 'completed', '2025-10-10 16:24:56', '2025-10-31 21:56:00', 'https://app.zoom.us/wc', 14),
(60, 25, 1, 'data science', 'helo', 'completed', '2025-10-10 17:11:52', '2025-10-24 22:42:00', 'https://app.zoom.us/wc', 13),
(61, 25, 1, 'data science', 'helo', 'completed', '2025-10-10 17:11:52', '2025-10-16 22:42:00', 'https://app.zoom.us/wc', 13),
(62, 25, 1, 'data science', 's', 'completed', '2025-10-10 17:13:55', '2025-10-15 22:44:00', 'https://app.zoom.us/wc', 13),
(63, 25, 1, 'data science', 's', 'active', '2025-10-10 17:13:55', '2025-11-21 09:31:00', 'https://app.zoom.us/wc', 13),
(64, 22, 1, 'data science', 'helo', 'completed', '2025-10-10 17:15:50', '2025-10-17 13:46:00', 'https://app.zoom.us/wc', 14),
(65, 22, 1, 'data science', 'helo', 'pending', '2025-10-10 17:15:50', NULL, NULL, 13),
(66, 22, 1, 'data science', 'hey', 'active', '2025-11-08 16:27:18', '2025-11-28 09:30:00', 'https://app.zoom.us/wc', 26),
(67, 22, 22, 'data science', 'ws', 'pending', '2025-11-08 16:27:36', NULL, NULL, 13),
(68, 22, 1, 'data science', 'dw', 'completed', '2025-11-08 16:27:58', '2025-11-07 08:53:00', 'https://app.zoom.us/wc', 26),
(69, 22, 1, 'data science', 'wd', 'completed', '2025-11-08 16:30:12', '2025-11-11 08:16:00', 'https://app.zoom.us/wc', 26),
(70, 1, 15, 'JAVA', 'sa', 'pending', '2025-11-09 06:27:30', NULL, NULL, NULL),
(71, 1, 15, 'JAVA', 'sa', 'pending', '2025-11-09 06:27:30', NULL, NULL, NULL),
(72, 26, 1, 'data science', 'im interested', 'completed', '2025-11-09 07:04:43', '2025-11-12 16:35:00', 'https://app.zoom.us/wc', 27),
(73, 26, 1, 'data science', 'im interested', 'pending', '2025-11-09 07:04:43', NULL, NULL, NULL),
(74, 1, 24, 'data science', 'im interested', 'pending', '2025-11-11 12:45:06', NULL, NULL, NULL),
(75, 1, 24, 'data science', 'im interested', 'pending', '2025-11-11 12:45:06', NULL, NULL, NULL),
(76, 1, 22, 'python', 'I am interested.', 'pending', '2025-11-11 12:52:41', NULL, NULL, NULL),
(77, 1, 22, 'python', 'I am interested.', 'pending', '2025-11-11 12:52:41', NULL, NULL, NULL),
(78, 1, 17, 'AI ML', 'Interested.', 'pending', '2025-11-11 12:54:28', NULL, NULL, NULL),
(79, 1, 17, 'AI ML', 'Interested.', 'pending', '2025-11-11 12:54:28', NULL, NULL, NULL),
(82, 29, 28, 'java', 'I im interested', 'rejected', '2025-11-14 10:57:12', NULL, NULL, NULL),
(83, 29, 28, 'java', 'I im interested', 'rejected', '2025-11-14 10:57:12', NULL, NULL, NULL),
(84, 29, 28, 'java', 'Im interested', 'rejected', '2025-11-14 11:29:52', NULL, NULL, NULL),
(85, 29, 28, 'java', 'Im interested', 'rejected', '2025-11-14 11:29:52', NULL, NULL, NULL),
(86, 29, 28, 'java', 'I am interested ', 'completed', '2025-11-14 11:58:45', '2025-11-27 17:28:00', 'https://app.zoom.us/wc', 28),
(87, 29, 28, 'java', 'i want to learn', 'completed', '2025-11-14 13:09:47', '2025-11-28 18:40:00', 'https://app.zoom.us/wc', 28),
(88, 28, 29, 'java', 'im interested', 'completed', '2025-11-14 13:15:22', '2025-11-25 18:45:00', 'https://app.zoom.us/wc', 28);

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `keywords` varchar(255) DEFAULT NULL,
  `status` enum('Active','Inactive','Pending Review') DEFAULT 'Pending Review',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `category` varchar(50) DEFAULT 'General'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `name`, `category_id`, `description`, `keywords`, `status`, `created_at`, `updated_at`, `category`) VALUES
(9, 'Web Development', NULL, 'Building and maintaining websites.', NULL, 'Active', '2025-07-26 01:56:27', '2025-11-08 15:42:54', 'Technology'),
(10, 'Data Science', NULL, 'work with data', NULL, 'Active', '2025-07-26 01:56:27', '2025-07-26 01:56:27', 'General'),
(11, 'AI ML', NULL, NULL, NULL, 'Pending Review', '2025-09-12 07:01:03', '2025-09-12 07:01:03', 'General'),
(12, 'JAVA', NULL, NULL, NULL, 'Pending Review', '2025-09-12 09:56:13', '2025-11-08 15:42:54', 'Technology'),
(13, 'Photography', NULL, NULL, NULL, 'Pending Review', '2025-09-12 10:50:13', '2025-11-08 15:42:54', 'Arts'),
(14, '', NULL, NULL, NULL, 'Pending Review', '2025-09-12 13:20:46', '2025-09-12 13:20:46', 'General'),
(15, 'Account', NULL, NULL, NULL, 'Pending Review', '2025-09-19 13:08:53', '2025-09-19 13:08:53', 'General'),
(16, 'Graphic Design', NULL, NULL, NULL, 'Active', '2025-09-20 05:39:39', '2025-11-08 15:42:54', 'Design'),
(17, 'editing', NULL, NULL, NULL, 'Active', '2025-09-20 05:47:41', '2025-09-20 05:47:41', 'General'),
(18, 'Film making', NULL, NULL, NULL, 'Active', '2025-09-20 06:44:51', '2025-09-20 06:44:51', 'General'),
(19, 'content creation', NULL, NULL, NULL, 'Active', '2025-09-24 06:32:36', '2025-09-24 06:32:36', 'General'),
(20, 'Maths', NULL, NULL, NULL, 'Active', '2025-09-24 06:50:36', '2025-09-24 06:50:36', 'General'),
(22, 'js', NULL, NULL, NULL, 'Active', '2025-09-24 06:58:55', '2025-09-24 06:58:55', 'General'),
(23, 'Test Skill', NULL, NULL, NULL, 'Active', '2025-09-24 07:06:32', '2025-09-24 07:06:32', 'General'),
(24, 'hello', NULL, NULL, NULL, 'Active', '2025-09-24 07:06:54', '2025-09-24 07:06:54', 'General'),
(25, 'Test Skills', NULL, NULL, NULL, 'Active', '2025-09-24 07:10:49', '2025-09-24 07:10:49', 'General'),
(26, 'Web Design      .', NULL, NULL, NULL, 'Pending Review', '2025-11-11 12:59:54', '2025-11-11 12:59:54', 'General');

-- --------------------------------------------------------

--
-- Stand-in structure for view `skill_matches`
-- (See below for the actual view)
--
CREATE TABLE `skill_matches` (
`seeker_id` int(11)
,`seeker_name` text
,`provider_id` int(11)
,`provider_name` text
,`skill_wanted` varchar(255)
,`skill_offered` varchar(255)
,`match_score` int(3)
);

-- --------------------------------------------------------

--
-- Table structure for table `swap_schedule`
--

CREATE TABLE `swap_schedule` (
  `id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `scheduled_date` datetime NOT NULL,
  `meeting_link` varchar(255) DEFAULT NULL,
  `status` enum('upcoming','done','canceled') DEFAULT 'upcoming'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `swap_schedule`
--

INSERT INTO `swap_schedule` (`id`, `request_id`, `scheduled_date`, `meeting_link`, `status`) VALUES
(1, 20, '2025-09-22 23:22:00', 'https://app.zoom.us/wc', 'upcoming'),
(2, 21, '2025-09-19 23:57:00', 'https://app.zoom.us/wc', 'upcoming'),
(3, 22, '2025-09-18 09:47:00', 'https://app.zoom.us/wc', 'upcoming');

-- --------------------------------------------------------

--
-- Table structure for table `tokens`
--

CREATE TABLE `tokens` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `balance` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tokens`
--

INSERT INTO `tokens` (`id`, `user_id`, `balance`, `updated_at`) VALUES
(5, 17, 20, '2025-09-16 03:36:16'),
(6, 16, -10, '2025-09-13 04:21:30'),
(7, 1, 60, '2025-10-03 16:03:58'),
(8, 10, 10, '2025-09-16 05:49:27'),
(9, 18, 10, '2025-09-17 07:08:55'),
(10, 20, 10, '2025-09-17 12:33:19'),
(11, 19, 20, '2025-09-18 03:48:40'),
(12, 21, 0, '2025-10-03 16:03:58'),
(13, 22, 0, '2025-09-20 07:04:50'),
(14, 23, 10, '2025-09-20 04:59:09'),
(15, 24, 10, '2025-09-20 05:33:20'),
(16, 25, 20, '2025-10-10 16:06:01'),
(17, 26, 10, '2025-11-09 06:57:14'),
(18, 29, 10, '2025-11-14 13:15:58'),
(19, 28, 10, '2025-11-14 13:15:58');

-- --------------------------------------------------------

--
-- Table structure for table `token_transactions`
--

CREATE TABLE `token_transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('Earned','Spent','Adjusted_Add','Adjusted_Remove','Adjusted_Set') NOT NULL,
  `amount` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `transaction_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `token_transactions`
--

INSERT INTO `token_transactions` (`id`, `user_id`, `type`, `amount`, `description`, `transaction_date`) VALUES
(1, 17, 'Earned', 10, 'Welcome Bonus - Beginner User', '2025-09-12 13:20:46'),
(2, 16, 'Earned', 0, 'Swap completed successfully', '2025-09-13 02:30:35'),
(3, 16, 'Spent', 0, 'Swap completed successfully', '2025-09-13 04:04:20'),
(4, 16, 'Earned', 0, 'Swap completed successfully', '2025-09-13 04:08:41'),
(5, 16, 'Spent', 10, 'Swap completed successfully', '2025-09-13 04:21:30'),
(6, 1, 'Earned', 10, 'Swap completed successfully', '2025-09-13 04:21:30'),
(7, 1, 'Spent', 10, 'Swap completed successfully', '2025-09-16 03:36:16'),
(8, 17, 'Earned', 10, 'Swap completed successfully', '2025-09-16 03:36:16'),
(9, 1, 'Spent', 10, 'Swap completed successfully', '2025-09-16 05:49:27'),
(10, 10, 'Earned', 10, 'Swap completed successfully', '2025-09-16 05:49:27'),
(11, 18, 'Earned', 10, 'Welcome Bonus - Beginner User', '2025-09-17 07:08:55'),
(12, 20, 'Earned', 10, 'Welcome Bonus - Beginner User', '2025-09-17 12:33:19'),
(13, 1, 'Spent', 10, 'Swap completed successfully', '2025-09-18 03:25:55'),
(14, 19, 'Earned', 10, 'Swap completed successfully', '2025-09-18 03:25:55'),
(15, 1, 'Spent', 10, 'Swap completed successfully', '2025-09-18 03:48:40'),
(16, 19, 'Earned', 10, 'Swap completed successfully', '2025-09-18 03:48:40'),
(17, 1, 'Earned', 10, 'Swap completed successfully', '2025-09-19 13:03:27'),
(18, 1, 'Spent', 10, 'Swap completed successfully', '2025-09-19 13:51:18'),
(19, 21, 'Earned', 10, 'Swap completed successfully', '2025-09-19 13:51:18'),
(20, 21, 'Spent', 10, 'Swap completed successfully', '2025-09-19 16:25:02'),
(21, 1, 'Earned', 10, 'Swap completed successfully', '2025-09-19 16:25:02'),
(22, 22, 'Earned', 10, 'Welcome Bonus - Beginner User', '2025-09-20 04:33:34'),
(23, 23, 'Earned', 10, 'Welcome Bonus - Beginner User', '2025-09-20 04:59:09'),
(24, 24, 'Earned', 10, 'Welcome Bonus - Beginner User', '2025-09-20 05:33:20'),
(25, 25, 'Earned', 10, 'Welcome Bonus - Beginner User', '2025-09-20 05:37:53'),
(26, 22, 'Spent', 10, 'Swap completed successfully', '2025-09-20 07:04:50'),
(27, 25, 'Earned', 10, 'Swap completed successfully', '2025-09-20 07:04:50'),
(28, 1, 'Spent', 10, 'Swap completed successfully', '2025-10-03 16:03:42'),
(29, 21, 'Earned', 10, 'Swap completed successfully', '2025-10-03 16:03:42'),
(30, 21, 'Spent', 10, 'Swap completed successfully', '2025-10-03 16:03:58'),
(31, 1, 'Earned', 10, 'Swap completed successfully', '2025-10-03 16:03:58'),
(32, 25, 'Spent', 10, 'Swap completed successfully', '2025-10-10 16:06:01'),
(33, 25, 'Earned', 10, 'Swap completed successfully', '2025-10-10 16:06:01'),
(34, 26, '', 10, 'Welcome Bonus - Beginner User', '2025-11-09 06:57:14'),
(35, 28, 'Earned', 10, 'Swap completed successfully', '2025-11-14 12:01:15'),
(36, 28, 'Earned', 10, 'Swap completed successfully', '2025-11-14 13:10:20'),
(37, 28, 'Spent', 10, 'Swap completed successfully', '2025-11-14 13:15:58'),
(38, 29, 'Earned', 10, 'Swap completed successfully', '2025-11-14 13:15:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `email` text NOT NULL,
  `pwd` text NOT NULL,
  `bio` text NOT NULL,
  `location` text NOT NULL,
  `skills` text NOT NULL,
  `interest` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('active','blocked','deleted') DEFAULT 'active',
  `token_balance` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `avg_rating` decimal(3,2) DEFAULT 0.00,
  `completed_swaps` int(11) DEFAULT 0,
  `response_rate` decimal(5,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `pwd`, `bio`, `location`, `skills`, `interest`, `created_at`, `updated_at`, `status`, `token_balance`, `image`, `avg_rating`, `completed_swaps`, `response_rate`) VALUES
(1, 'rakesh solanki', 'rakesh@gmail.com', '123', 'student', 'surat', 'data science', 'AI ML', '2025-11-14 12:14:15', '2025-11-14 12:14:15', 'active', 0, '1757435857_134003227373486014.jpg', 0.00, 0, 0.00),
(2, 'raj singh', 'rajj@gmail.com', '321', 'collage student', 'surat', 'data science', 'PHP', '2025-09-13 03:57:05', '2025-09-13 03:57:05', 'active', 0, NULL, 0.00, 0, 0.00),
(3, 'jay raj', 'jay@gmail.com', '456', 'collage student', 'surat', 'data science', 'AI ML', '2025-09-13 03:57:13', '2025-09-13 03:57:13', 'active', 0, NULL, 0.00, 0, 0.00),
(4, 'chirag patel', 'chirag@gmail.com', '123', 'student', 'surat', 'Flutter', 'c', '2025-11-08 16:57:52', '2025-11-08 16:57:52', 'active', 0, NULL, 0.00, 0, 0.00),
(5, 'ritesh solanki', 'ritesh@gmail.com', '321', 'student', 'surat', 'Flutter dev', 'Full stack', '2025-11-08 16:55:55', '2025-11-08 16:55:55', 'active', 0, NULL, 0.00, 0, 0.00),
(6, 'Rohit bhai', 'rohit@gmail.com', '123', 'Begginer', 'surat', 'UI UX', '', '2025-11-08 16:58:01', '2025-11-08 16:58:01', 'active', 0, NULL, 0.00, 0, 0.00),
(7, 'raj  sinh', 'raj123@gmail.com', '123', 'student', 'surat', 'python', '', '2025-11-08 16:58:25', '2025-11-08 16:58:25', 'active', 0, NULL, 0.00, 0, 0.00),
(8, 'Ayush singh', 'ayush@gmail.com', '123', 'Im collage student', 'surat', 'data science', 'data science', '2025-11-08 16:56:31', '2025-11-08 16:56:31', 'active', 0, '', 0.00, 0, 0.00),
(9, 'Milan Solanki', 'milan@gmail.com', '321', 'student', 'surat', 'data science', 'data science', '2025-11-08 16:53:05', '2025-11-08 16:53:05', 'active', 0, '', 0.00, 0, 0.00),
(10, 'miten bhai', 'miten@gmail.com', '321', 'collage student', 'surat', 'data science', 'data science', '2025-11-08 16:53:10', '2025-11-08 16:53:10', 'active', 0, '', 0.00, 0, 0.00),
(11, 'rahul bhai', 'rahul@gmail.com', '321', 'student', 'surat', 'data science', 'data science', '2025-11-08 16:53:19', '2025-11-08 16:53:19', 'active', 0, 'WIN_20230621_09_26_43_Pro.jpg', 0.00, 0, 0.00),
(12, 'raj raj', 'raj@gmail.com', '321', 'student', 'surat', 'data science', 'data science', '2025-11-08 16:56:41', '2025-11-08 16:56:41', 'active', 0, 'WIN_20230621_09_26_43_Pro.jpg', 0.00, 0, 0.00),
(13, 'Hitesh Nandola', 'hitesh@gmail.com', '123', 'Im BCA student', 'surat', 'JAVA', 'python', '2025-11-08 16:53:52', '2025-11-08 16:53:52', 'active', 0, 'Screenshot 2024-03-21 215119.png', 0.00, 0, 0.00),
(14, 'jitesh Nandola', 'jitesh@gmail.com', '123', 'Im BCA student', 'surat', 'JAVA', 'python', '2025-09-19 12:54:30', '2025-09-19 12:54:30', 'active', 0, 'Screenshot 2024-03-21 215119.png', 0.00, 0, 0.00),
(15, 'Nitesh Nandola', 'nitesh@gmail.com', '123', 'Im BCA student', 'surat', 'JAVA', 'python', '2025-09-19 12:54:37', '2025-09-19 12:54:37', 'active', 0, 'Screenshot 2024-03-21 215119.png', 0.00, 0, 0.00),
(16, 'rajesh bhai', 'rajesh@gmail.com', '321', 'Im student', 'surat', 'Photography', 'python', '2025-09-19 13:04:53', '2025-09-19 13:04:53', 'deleted', 0, 'Screenshot 2024-04-10 072425.png', 0.00, 0, 0.00),
(17, 'ravi solanki', 'ravi@gmail.com', '456', 'student', 'surat', 'AI ML', 'earns', '2025-11-08 16:58:39', '2025-11-08 16:58:39', 'active', 0, 'Screenshot 2024-03-21 215150.png', 0.00, 0, 0.00),
(18, 'Yogesh bhai', 'yogesh@gmail.com', '123', 'student', 'surat', 'python', 'data science', '2025-11-08 16:58:57', '2025-11-08 16:58:57', 'deleted', 0, '133982466384138410.jpg', 0.00, 0, 0.00),
(19, 'sagar  solanki', 'sagar@gmail.com', '123', 'im student', 'surat', 'data science', 'python', '2025-09-18 05:51:42', '2025-09-18 05:51:42', 'deleted', 0, '133982466384138410.jpg', 0.00, 0, 0.00),
(20, 'zenish', 'zenish@gmail.com', '123', 'student', 'surat', 'python', 'data science', '2025-11-08 16:59:23', '2025-11-08 16:59:23', 'deleted', 0, '134020837432258547.jpg', 0.00, 0, 0.00),
(21, 'vishal solanki', 'vishal@gmail.com', '123', 'im student', 'surat', '', 'Statastics', '2025-11-10 05:50:32', '2025-11-10 05:50:32', 'active', 0, '134008702028573401.jpg', 0.00, 0, 0.00),
(22, 'mohit bhai', 'mohit@gmail.com', '123', 'Im student', 'surat', 'python', 'DJango', '2025-11-08 17:00:20', '2025-11-08 17:00:20', 'active', 0, '133982466384138410.jpg', 0.00, 0, 0.00),
(23, 'sanjay dabhi', 'sanjay@gmail.com', '123', 'Im collage student', 'surat', 'Excel', 'ms word', '2025-11-08 17:01:11', '2025-11-08 17:01:11', 'active', 0, '', 0.00, 0, 0.00),
(24, 'Dharmesh', 'dharmesh@gmail.com', '123', 'BSC IT student', 'surat', 'data science', 'AI ML', '2025-11-08 17:01:31', '2025-11-08 17:01:31', 'active', 0, 'default-user.png', 0.00, 0, 0.00),
(25, 'Mahesh bhai', 'mahesh@gmail.com', '123', 'student', 'surat', 'Photography', 'Videography', '2025-11-08 17:01:56', '2025-11-08 17:01:56', 'active', 0, '1758346705_134020837432258547.jpg', 0.00, 0, 0.00),
(26, 'jayesh bhai', 'jayesh@gmail.com', '123', 'student', 'surat', '', 'python', '2025-11-09 06:57:14', '2025-11-09 06:57:14', 'active', 0, '1762671434_134020837432258547.jpg', 0.00, 0, 0.00),
(27, 'Sumit Jinjala', 'sumit@gmail.com', '123', 'I am good student.', 'Surat', 'Web Design      .', 'Wordress', '2025-11-11 13:06:30', '2025-11-11 13:06:30', 'deleted', 0, '1762865994_WIN_20230621_09_26_43_Pro.jpg', 0.00, 0, 0.00),
(28, 'Mitesh Bhai', 'mitesh@gmail.com', '123', 'student', 'surat', 'java', 'adv java', '2025-11-14 10:56:10', '2025-11-14 10:56:10', 'active', 0, '1763051420_133989375169601604.jpg', 0.00, 0, 0.00),
(29, 'jignesh bhai', 'jignesh@gmail.com', '123', 'student', 'surat', 'java', 'adv java', '2025-11-13 16:55:57', '2025-11-13 16:55:57', 'active', 0, '1763052956_133989375169601604.jpg', 0.00, 0, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `user_skills`
--

CREATE TABLE `user_skills` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL,
  `skill_type` enum('offered','wanted') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_skills`
--

INSERT INTO `user_skills` (`id`, `user_id`, `skill_id`, `skill_type`) VALUES
(1, 1, 10, 'wanted'),
(2, 1, 10, 'wanted'),
(5, 1, 11, 'offered'),
(8, 13, 12, 'offered'),
(9, 14, 12, 'offered'),
(10, 15, 12, 'offered'),
(11, 16, 13, 'offered'),
(12, 17, 14, 'offered'),
(13, 5, 10, 'offered'),
(14, 18, 14, 'offered'),
(15, 18, 10, 'wanted'),
(16, 19, 10, 'offered'),
(17, 19, 10, 'offered'),
(18, 19, 11, 'wanted'),
(19, 19, 11, 'offered'),
(20, 19, 11, 'offered'),
(21, 19, 11, 'offered'),
(22, 19, 11, 'offered'),
(23, 19, 11, 'offered'),
(24, 19, 11, 'offered'),
(25, 19, 11, 'offered'),
(26, 20, 14, 'offered'),
(29, 22, 14, 'offered'),
(30, 22, 10, 'wanted'),
(31, 22, 11, 'offered'),
(32, 22, 9, 'wanted'),
(33, 25, 16, 'offered'),
(34, 25, 10, 'wanted'),
(35, 25, 9, 'wanted'),
(36, 22, 17, 'offered'),
(37, 25, 17, 'offered'),
(38, 22, 18, 'offered'),
(43, 21, 9, 'offered'),
(44, 1, 19, 'offered'),
(45, 21, 19, 'offered'),
(51, 21, 23, 'wanted'),
(52, 21, 23, 'offered'),
(53, 21, 25, 'offered'),
(54, 27, 26, 'offered'),
(55, 28, 12, 'offered'),
(56, 29, 12, 'offered');

-- --------------------------------------------------------

--
-- Structure for view `skill_matches`
--
DROP TABLE IF EXISTS `skill_matches`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `skill_matches`  AS SELECT `u_seeker`.`id` AS `seeker_id`, `u_seeker`.`name` AS `seeker_name`, `u_provider`.`id` AS `provider_id`, `u_provider`.`name` AS `provider_name`, `s_wanted`.`name` AS `skill_wanted`, `s_offered`.`name` AS `skill_offered`, CASE WHEN `s_wanted`.`name` = `s_offered`.`name` THEN 100 WHEN `s_wanted`.`name` like concat('%',`s_offered`.`name`,'%') THEN 80 WHEN `s_offered`.`name` like concat('%',`s_wanted`.`name`,'%') THEN 80 ELSE 50 END AS `match_score` FROM (((((`users` `u_seeker` join `user_skills` `us_wanted` on(`u_seeker`.`id` = `us_wanted`.`user_id` and `us_wanted`.`skill_type` = 'wanted')) join `skills` `s_wanted` on(`us_wanted`.`skill_id` = `s_wanted`.`id`)) join `user_skills` `us_offered` on(`us_offered`.`skill_type` = 'offered')) join `skills` `s_offered` on(`us_offered`.`skill_id` = `s_offered`.`id`)) join `users` `u_provider` on(`us_offered`.`user_id` = `u_provider`.`id`)) WHERE `u_seeker`.`id` <> `u_provider`.`id` HAVING `match_score` > 60 ORDER BY CASE WHEN `s_wanted`.`name` = `s_offered`.`name` THEN 100 WHEN `s_wanted`.`name` like concat('%',`s_offered`.`name`,'%') THEN 80 WHEN `s_offered`.`name` like concat('%',`s_wanted`.`name`,'%') THEN 80 ELSE 50 END DESC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_active_conversation` (`min_user_id`,`max_user_id`,`status`),
  ADD KEY `request_id` (`request_id`),
  ADD KEY `user1_id` (`user1_id`),
  ADD KEY `user2_id` (`user2_id`),
  ADD KEY `idx_user_pair` (`min_user_id`,`max_user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_updated` (`updated_at`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `idx_conversation_created` (`conversation_id`,`created_at`),
  ADD KEY `idx_receiver_read` (`receiver_id`,`is_read`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `request_id` (`request_id`),
  ADD KEY `rater_id` (`rater_id`),
  ADD KEY `rated_user_id` (`rated_user_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reported_by` (`reported_by`),
  ADD KEY `reported_user` (`reported_user`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `conversation_id` (`conversation_id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD KEY `category_id` (`category_id`);
ALTER TABLE `skills` ADD FULLTEXT KEY `ft_skill_name` (`name`);

--
-- Indexes for table `swap_schedule`
--
ALTER TABLE `swap_schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `request_id` (`request_id`);

--
-- Indexes for table `tokens`
--
ALTER TABLE `tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `token_transactions`
--
ALTER TABLE `token_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_skills`
--
ALTER TABLE `user_skills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `skill_id` (`skill_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `swap_schedule`
--
ALTER TABLE `swap_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tokens`
--
ALTER TABLE `tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `token_transactions`
--
ALTER TABLE `token_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `user_skills`
--
ALTER TABLE `user_skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `conversations_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conversations_ibfk_2` FOREIGN KEY (`user1_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `conversations_ibfk_3` FOREIGN KEY (`user2_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `messages_ibfk_3` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`rater_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_ibfk_3` FOREIGN KEY (`rated_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reports_ibfk_2` FOREIGN KEY (`reported_user`) REFERENCES `users` (`id`);

--
-- Constraints for table `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `requests_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `requests_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `skills`
--
ALTER TABLE `skills`
  ADD CONSTRAINT `skills_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `swap_schedule`
--
ALTER TABLE `swap_schedule`
  ADD CONSTRAINT `swap_schedule_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tokens`
--
ALTER TABLE `tokens`
  ADD CONSTRAINT `tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `token_transactions`
--
ALTER TABLE `token_transactions`
  ADD CONSTRAINT `token_transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_skills`
--
ALTER TABLE `user_skills`
  ADD CONSTRAINT `user_skills_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `user_skills_ibfk_2` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
