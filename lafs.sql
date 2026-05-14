-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 14, 2026 at 11:38 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lafs`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `notify_all_students` (IN `p_actor` VARCHAR(100), IN `p_message` TEXT, IN `p_type` VARCHAR(50), IN `p_ref_id` INT)   BEGIN
    INSERT INTO notifications (user_id, actor, message, type, ref_id)
    SELECT id, p_actor, p_message, p_type, p_ref_id
    FROM   users
    WHERE  role = 'student';
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lost_items`
--

CREATE TABLE `lost_items` (
  `id` int(11) NOT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `location_lost` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'lost'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lost_items`
--

INSERT INTO `lost_items` (`id`, `item_name`, `description`, `location_lost`, `image`, `date_created`, `status`) VALUES
(18, 'certificate', 'gold cert', 'room 218', '1776420235_Ethical and Responsible Use of Artificial Intelligence cert.jpg', '2026-04-17 10:03:55', 'claimed'),
(19, 'ss', 'ss', 'ss', '1778140009_980e4d2c-aa84-4866-a626-21130a3db9bf.jpg', '2026-05-07 07:46:49', 'lost');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `actor` varchar(100) NOT NULL DEFAULT 'Admin',
  `message` text DEFAULT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'general',
  `ref_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `actor`, `message`, `type`, `ref_id`, `is_read`, `created_at`) VALUES
(1, 4, 'Administrator', 'Item <strong>crishalyn</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 3, 0, '2026-04-16 10:55:55'),
(2, 5, 'Administrator', 'Item <strong>crishalyn</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 3, 0, '2026-04-16 10:55:55'),
(3, 6, 'Administrator', 'Item <strong>crishalyn</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 3, 0, '2026-04-16 10:55:55'),
(4, 7, 'Administrator', 'Item <strong>crishalyn</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 3, 0, '2026-04-16 10:55:55'),
(5, 9, 'Administrator', 'Item <strong>crishalyn</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 3, 0, '2026-04-16 10:55:55'),
(6, 4, 'Administrator', 'A new lost item has been added: <strong>ad</strong>. Check the gallery!', 'lost', 15, 0, '2026-04-16 10:56:28'),
(7, 5, 'Administrator', 'A new lost item has been added: <strong>ad</strong>. Check the gallery!', 'lost', 15, 0, '2026-04-16 10:56:28'),
(8, 6, 'Administrator', 'A new lost item has been added: <strong>ad</strong>. Check the gallery!', 'lost', 15, 0, '2026-04-16 10:56:28'),
(9, 7, 'Administrator', 'A new lost item has been added: <strong>ad</strong>. Check the gallery!', 'lost', 15, 0, '2026-04-16 10:56:28'),
(10, 9, 'Administrator', 'A new lost item has been added: <strong>ad</strong>. Check the gallery!', 'lost', 15, 0, '2026-04-16 10:56:28'),
(11, 4, 'Administrator', 'A new lost item has been added: <strong>cert</strong>. Check the gallery!', 'lost', 16, 0, '2026-04-16 12:55:38'),
(12, 5, 'Administrator', 'A new lost item has been added: <strong>cert</strong>. Check the gallery!', 'lost', 16, 0, '2026-04-16 12:55:38'),
(13, 6, 'Administrator', 'A new lost item has been added: <strong>cert</strong>. Check the gallery!', 'lost', 16, 0, '2026-04-16 12:55:38'),
(14, 7, 'Administrator', 'A new lost item has been added: <strong>cert</strong>. Check the gallery!', 'lost', 16, 0, '2026-04-16 12:55:38'),
(15, 9, 'Administrator', 'A new lost item has been added: <strong>cert</strong>. Check the gallery!', 'lost', 16, 0, '2026-04-16 12:55:38'),
(16, 10, 'Administrator', 'A new lost item has been added: <strong>cert</strong>. Check the gallery!', 'lost', 16, 0, '2026-04-16 12:55:38'),
(17, 4, 'Administrator', 'Item <strong>cert</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 16, 0, '2026-04-16 12:55:56'),
(18, 5, 'Administrator', 'Item <strong>cert</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 16, 0, '2026-04-16 12:55:56'),
(19, 6, 'Administrator', 'Item <strong>cert</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 16, 0, '2026-04-16 12:55:56'),
(20, 7, 'Administrator', 'Item <strong>cert</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 16, 0, '2026-04-16 12:55:56'),
(21, 9, 'Administrator', 'Item <strong>cert</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 16, 0, '2026-04-16 12:55:56'),
(22, 10, 'Administrator', 'Item <strong>cert</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 16, 0, '2026-04-16 12:55:56'),
(23, 4, 'Administrator', 'A new lost item has been added: <strong>certificate</strong>. Check the gallery!', 'lost', 17, 0, '2026-04-17 09:07:14'),
(24, 5, 'Administrator', 'A new lost item has been added: <strong>certificate</strong>. Check the gallery!', 'lost', 17, 0, '2026-04-17 09:07:14'),
(25, 6, 'Administrator', 'A new lost item has been added: <strong>certificate</strong>. Check the gallery!', 'lost', 17, 0, '2026-04-17 09:07:14'),
(26, 7, 'Administrator', 'A new lost item has been added: <strong>certificate</strong>. Check the gallery!', 'lost', 17, 0, '2026-04-17 09:07:14'),
(27, 9, 'Administrator', 'A new lost item has been added: <strong>certificate</strong>. Check the gallery!', 'lost', 17, 0, '2026-04-17 09:07:14'),
(28, 10, 'Administrator', 'A new lost item has been added: <strong>certificate</strong>. Check the gallery!', 'lost', 17, 0, '2026-04-17 09:07:14'),
(29, 11, 'Administrator', 'A new lost item has been added: <strong>certificate</strong>. Check the gallery!', 'lost', 17, 0, '2026-04-17 09:07:14'),
(30, 4, 'Administrator', 'Item <strong>certificate</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 17, 0, '2026-04-17 09:07:35'),
(31, 5, 'Administrator', 'Item <strong>certificate</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 17, 0, '2026-04-17 09:07:35'),
(32, 6, 'Administrator', 'Item <strong>certificate</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 17, 0, '2026-04-17 09:07:35'),
(33, 7, 'Administrator', 'Item <strong>certificate</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 17, 0, '2026-04-17 09:07:35'),
(34, 9, 'Administrator', 'Item <strong>certificate</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 17, 0, '2026-04-17 09:07:35'),
(35, 10, 'Administrator', 'Item <strong>certificate</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 17, 0, '2026-04-17 09:07:35'),
(36, 11, 'Administrator', 'Item <strong>certificate</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 17, 0, '2026-04-17 09:07:35'),
(37, 12, 'Administrator', 'A new lost item has been added: <strong>certificate</strong>. Check the gallery!', 'lost', 18, 0, '2026-04-17 10:03:55'),
(38, 12, 'Administrator', 'Item <strong>certificate</strong> has been marked as <strong>Claimed</strong>.', 'claimed', 18, 0, '2026-04-17 10:04:17'),
(39, 12, 'Administrator', 'A new lost item has been added: <strong>ss</strong>. Check the gallery!', 'lost', 19, 0, '2026-05-07 07:46:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `student_number` varchar(50) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL,
  `role` enum('student','admin') DEFAULT 'student'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `student_number`, `fullname`, `email`, `password`, `reset_token`, `token_expiry`, `role`) VALUES
(8, 'admin', 'Administrator', 'admin@pup.edu.ph', '$2y$10$1r0cCgFdvKOxm2PC20BU1.u9GrhgRd5Z/s1sZhxEEKdtZTaT/uLbi', NULL, NULL, 'admin'),
(12, '2023-00538-BT-0', 'Terre, Crishalyn G.', 'crishalynterre@gmail.com', '$2y$10$oUn76IlwMRmvgz1wzfw/I.axwHCMeE3luvpp1ZlpiLzZMyrY8tKeC', '379924', '2026-05-07 12:07:53', 'student');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lost_items`
--
ALTER TABLE `lost_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_is_read` (`is_read`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_number` (`student_number`),
  ADD UNIQUE KEY `student_number_2` (`student_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lost_items`
--
ALTER TABLE `lost_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
