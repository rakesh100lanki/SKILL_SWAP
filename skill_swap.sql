-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 13, 2025 at 07:24 PM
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

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Web Developement', '2025-07-26 01:49:00'),
(2, 'Data Science', '2025-07-26 01:49:00');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message_text` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(8, 16, 'Your request has been accepted and scheduled by Hitesh Nandola', 'info', 1, '2025-09-13 04:50:03');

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
  `meeting_link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `sender_id`, `receiver_id`, `requested_skill`, `message`, `status`, `created_at`, `scheduled_date`, `meeting_link`) VALUES
(1, 1, 5, '', 'hrgr', 'completed', '2025-08-23 12:26:05', NULL, NULL),
(2, 1, 10, 'helo', 'gdfvxvd', 'pending', '2025-08-23 12:29:18', NULL, NULL),
(3, 1, 6, 'helo', 'gfdgdfg', 'pending', '2025-08-23 12:57:10', NULL, NULL),
(4, 1, 6, 'hello', 'hello', 'pending', '2025-08-23 13:21:02', NULL, NULL),
(5, 1, 11, 'helo', 'hello', 'pending', '2025-08-23 13:43:14', NULL, NULL),
(6, 1, 10, 'Gaming', 'Im interested', 'pending', '2025-08-25 01:48:44', NULL, NULL),
(7, 1, 12, 'Gaming', 'hello', 'completed', '2025-08-25 03:19:07', NULL, NULL),
(8, 12, 11, 'hello', 'hellllo', 'pending', '2025-08-25 09:59:57', NULL, NULL),
(9, 12, 5, 'Gaming', 'Testing ', 'rejected', '2025-08-27 16:37:39', NULL, NULL),
(10, 12, 5, 'Gaming', 'Testing ', 'completed', '2025-08-27 16:53:16', NULL, NULL),
(18, 2, 1, 'python', 'can I teach me', 'completed', '2025-09-12 06:03:17', NULL, NULL),
(19, 17, 16, 'hello', 'im interested', 'completed', '2025-09-12 13:51:11', NULL, NULL),
(20, 2, 1, 'Gaming', 'data science\r\n\r\n', 'completed', '2025-09-12 17:52:13', NULL, NULL),
(21, 16, 1, 'AI ML', 'Im interested', 'completed', '2025-09-12 18:26:44', NULL, NULL),
(22, 16, 1, 'java', 'Im interested', 'completed', '2025-09-13 02:11:13', NULL, NULL),
(23, 16, 1, 'python', 'Im interested', 'completed', '2025-09-13 02:30:08', '2025-09-24 08:01:00', 'https://app.zoom.us/wc'),
(24, 16, 1, 'python', 'im interested', 'completed', '2025-09-13 04:02:48', '2025-09-25 01:33:00', 'https://app.zoom.us/wc'),
(25, 16, 1, 'C#', 'Im insterested', 'completed', '2025-09-13 04:08:22', '2025-09-17 00:38:00', 'https://app.zoom.us/wc'),
(26, 16, 1, 'JAVA ', 'Im interested', 'completed', '2025-09-13 04:21:00', '2025-09-30 09:53:00', 'https://app.zoom.us/wc'),
(27, 16, 16, 'javascrit', 'yes', 'completed', '2025-09-13 04:40:59', '2025-09-13 10:11:00', 'https://app.zoom.us/wc'),
(28, 16, 15, 'react', 'hi i learn react', 'completed', '2025-09-13 04:42:50', '2025-09-13 10:17:00', 'https://app.zoom.us/wc'),
(29, 16, 15, 'java', 'test', 'completed', '2025-09-13 04:49:42', '2025-09-13 10:20:00', 'https://app.zoom.us/wc');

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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `name`, `category_id`, `description`, `keywords`, `status`, `created_at`, `updated_at`) VALUES
(9, 'Web Development', 1, 'Building and maintaining websites.', NULL, 'Active', '2025-07-26 01:56:27', '2025-07-26 01:56:27'),
(10, 'Data Science', 2, 'work with data', NULL, 'Active', '2025-07-26 01:56:27', '2025-07-26 01:56:27'),
(11, 'AI ML', NULL, NULL, NULL, 'Pending Review', '2025-09-12 07:01:03', '2025-09-12 07:01:03'),
(12, 'JAVA', NULL, NULL, NULL, 'Pending Review', '2025-09-12 09:56:13', '2025-09-12 09:56:13'),
(13, 'Photography', NULL, NULL, NULL, 'Pending Review', '2025-09-12 10:50:13', '2025-09-12 10:50:13'),
(14, '', NULL, NULL, NULL, 'Pending Review', '2025-09-12 13:20:46', '2025-09-12 13:20:46');

-- --------------------------------------------------------

--
-- Table structure for table `swaps`
--

CREATE TABLE `swaps` (
  `id` int(11) NOT NULL,
  `offerer_id` int(11) NOT NULL,
  `requester_id` int(11) NOT NULL,
  `skill_offered_id` int(11) NOT NULL,
  `skill_requested_id` int(11) NOT NULL,
  `status` enum('Pending','In Progress','Completed','Cancelled') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(5, 17, 10, '2025-09-12 13:20:46'),
(6, 16, -10, '2025-09-13 04:21:30'),
(7, 1, 10, '2025-09-13 04:21:30');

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
(1, 17, '', 10, 'Welcome Bonus - Beginner User', '2025-09-12 13:20:46'),
(2, 16, '', 0, 'Swap completed successfully', '2025-09-13 02:30:35'),
(3, 16, '', 0, 'Swap completed successfully', '2025-09-13 04:04:20'),
(4, 16, '', 0, 'Swap completed successfully', '2025-09-13 04:08:41'),
(5, 16, 'Spent', -10, 'Swap completed successfully', '2025-09-13 04:21:30'),
(6, 1, 'Earned', 10, 'Swap completed successfully', '2025-09-13 04:21:30');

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
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `pwd`, `bio`, `location`, `skills`, `interest`, `created_at`, `updated_at`, `status`, `token_balance`, `image`) VALUES
(1, '', 'rakesh@gmail.com', '123', 'student', 'surat', 'data science', 'AI ML', '2025-09-13 03:56:58', '2025-09-13 03:56:58', 'active', 0, '1757435857_134003227373486014.jpg'),
(2, 'raj singh', 'rajj@gmail.com', '321', 'collage student', 'surat', 'data science', 'PHP', '2025-09-13 03:57:05', '2025-09-13 03:57:05', 'active', 0, NULL),
(3, 'jay raj', 'jay@gmail.com', '456', 'collage student', 'surat', 'data science', 'AI ML', '2025-09-13 03:57:13', '2025-09-13 03:57:13', 'active', 0, NULL),
(4, 'chirag patel', 'chirag@gmail.com', '123', 'student', 'surat', '', 'c', '2025-09-13 03:57:20', '2025-09-13 03:57:20', 'active', 0, NULL),
(5, 'rakesh solanki', 'rakeshhh@gmail.com', '321', 'Student', 'surat', 'Flutter dev', 'Full stack', '2025-09-11 16:43:47', '2025-09-11 16:43:47', 'active', 0, NULL),
(6, 'new user', 'user@gmail.com', '123', 'Begginer', 'surat', '', '', '2025-07-26 08:01:16', '2025-07-26 08:01:16', 'active', 0, NULL),
(7, 'raj  sinh', 'raj123@gmail.com', '123', 'new user', 'surat', '', '', '2025-07-26 08:18:07', '2025-07-26 08:18:07', 'active', 0, NULL),
(8, 'demo demo', 'rakeshh@gmail.com', '123', 'collage student', 'surat', 'data science', 'data science', '2025-09-13 03:57:31', '2025-09-13 03:57:31', 'active', 0, ''),
(9, 'image image', 'rakeshh@gmail.com', '321', 'student', 'surat', 'data science', 'data science', '2025-09-13 03:57:38', '2025-09-13 03:57:38', 'active', 0, ''),
(10, 'img image ', 'img@gmail.com', '321', 'collage student', 'surat', 'data science', 'data science', '2025-09-13 03:57:46', '2025-09-13 03:57:46', 'active', 0, ''),
(11, 'new user', 'user@gmail.com', '321', 'student', 'surat', 'data science', 'data science', '2025-09-13 03:57:51', '2025-09-13 03:57:51', 'active', 0, 'WIN_20230621_09_26_43_Pro.jpg'),
(12, 'raj raj', 'raj@gmail.com', '321', '', 'surat', 'data science', 'data science', '2025-08-23 03:56:21', '2025-08-23 03:56:21', 'active', 0, 'WIN_20230621_09_26_43_Pro.jpg'),
(13, 'Hitesh Nandola', 'hiteshhh@gmail.com', '123', 'Im BCA student', 'surat', 'JAVA', 'python', '2025-09-13 04:45:33', '2025-09-13 04:45:33', 'active', 0, 'Screenshot 2024-03-21 215119.png'),
(14, 'Hitesh Nandola', 'hiteshh@gmail.com', '123', 'Im BCA student', 'surat', 'JAVA', 'python', '2025-09-12 10:46:28', '2025-09-12 10:46:28', 'active', 0, 'Screenshot 2024-03-21 215119.png'),
(15, 'Hitesh Nandola', 'hitesh@gmail.com', '123', 'Im BCA student', 'surat', 'JAVA', 'python', '2025-09-12 10:45:15', '2025-09-12 10:45:15', 'active', 0, 'Screenshot 2024-03-21 215119.png'),
(16, 'rajesh bhai', 'rajesh@gmail.com', '321', 'Im student', 'surat', 'Photography', 'python', '2025-09-12 10:50:13', '2025-09-12 10:50:13', 'active', 0, 'Screenshot 2024-04-10 072425.png'),
(17, 'token t', 'tokens@gmail.com', '456', 'student', 'surat', '', 'earns', '2025-09-13 03:58:04', '2025-09-13 03:58:04', 'active', 0, 'Screenshot 2024-03-21 215150.png');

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
(3, 1, 10, 'offered'),
(4, 1, 10, 'offered'),
(5, 1, 11, 'offered'),
(8, 13, 12, 'offered'),
(9, 14, 12, 'offered'),
(10, 15, 12, 'offered'),
(11, 16, 13, 'offered'),
(12, 17, 14, 'offered'),
(13, 5, 10, 'offered');

-- --------------------------------------------------------

--
-- Table structure for table `user_tokens`
--

CREATE TABLE `user_tokens` (
  `user_id` int(11) NOT NULL,
  `balance` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `swaps`
--
ALTER TABLE `swaps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `offerer_id` (`offerer_id`),
  ADD KEY `requester_id` (`requester_id`),
  ADD KEY `skill_offered_id` (`skill_offered_id`),
  ADD KEY `skill_requested_id` (`skill_requested_id`);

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
-- Indexes for table `user_tokens`
--
ALTER TABLE `user_tokens`
  ADD PRIMARY KEY (`user_id`);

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
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `swaps`
--
ALTER TABLE `swaps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `swap_schedule`
--
ALTER TABLE `swap_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tokens`
--
ALTER TABLE `tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `token_transactions`
--
ALTER TABLE `token_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `user_skills`
--
ALTER TABLE `user_skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `swaps`
--
ALTER TABLE `swaps`
  ADD CONSTRAINT `swaps_ibfk_1` FOREIGN KEY (`offerer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `swaps_ibfk_2` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `swaps_ibfk_3` FOREIGN KEY (`skill_offered_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `swaps_ibfk_4` FOREIGN KEY (`skill_requested_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE;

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

--
-- Constraints for table `user_tokens`
--
ALTER TABLE `user_tokens`
  ADD CONSTRAINT `user_tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
