-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Sep 30, 2025 at 07:26 AM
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
-- Database: `app_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `exp`
--

CREATE TABLE `exp` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `mode` varchar(50) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `is_income` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exp`
--

INSERT INTO `exp` (`id`, `user_id`, `amount`, `category`, `mode`, `note`, `is_income`, `created_at`) VALUES
(1, 1, 350.00, 'Entertainment', 'Bank', 'movies', 0, '2025-09-11 14:05:30'),
(2, 3, 1200.00, 'Bills', 'Bank', 'wifi', 0, '2025-09-25 04:54:16');

-- --------------------------------------------------------

--
-- Table structure for table `profile_images`
--

CREATE TABLE `profile_images` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profile_images`
--

INSERT INTO `profile_images` (`id`, `user_id`, `image_path`, `created_at`) VALUES
(1, 1, 'uploads/profile_images/1_1757695692_upload_1757695690584_img.jpg', '2025-09-12 16:48:12'),
(2, 2, 'uploads/profile_images/2_1757683303_upload_1757683301453_img.jpg', '2025-09-12 13:21:43'),
(3, 3, '', '2025-09-25 04:48:57');

-- --------------------------------------------------------

--
-- Table structure for table `savings`
--

CREATE TABLE `savings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL DEFAULT 0,
  `amount` decimal(12,2) NOT NULL,
  `date_time` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `savings`
--

INSERT INTO `savings` (`id`, `user_id`, `plan_id`, `amount`, `date_time`, `created_at`) VALUES
(4, 1, 1, 2563.00, '2025-09-11 16:29:02', '2025-09-11 14:29:02'),
(5, 1, 1, 635.00, '2025-09-11 16:29:05', '2025-09-11 14:29:05'),
(6, 1, 1, 359.00, '2025-09-11 16:32:07', '2025-09-11 14:32:07'),
(7, 1, 1, 24.00, '2025-09-11 16:32:12', '2025-09-11 14:32:12'),
(8, 1, 1, 10.00, '2025-09-11 16:57:45', '2025-09-11 14:57:45'),
(9, 1, 1, 250.00, '2025-09-11 16:58:31', '2025-09-11 14:58:31'),
(10, 1, 2, 3400.00, '2025-09-11 19:44:40', '2025-09-11 17:44:40'),
(11, 1, 2, 250.00, '2025-09-11 19:44:50', '2025-09-11 17:44:50'),
(12, 1, 2, 120.00, '2025-09-11 19:44:58', '2025-09-11 17:44:58'),
(13, 1, 2, 500.00, '2025-09-11 19:45:34', '2025-09-11 17:45:34'),
(14, 1, 2, 3600.00, '2025-09-12 07:27:45', '2025-09-12 05:27:45'),
(15, 1, 1, 480.00, '2025-09-12 08:19:23', '2025-09-12 06:19:23'),
(16, 1, 1, 3600.00, '2025-09-12 18:38:28', '2025-09-12 16:38:28'),
(17, 3, 4, 6000.00, '2025-09-25 06:49:07', '2025-09-25 04:49:07');

-- --------------------------------------------------------

--
-- Table structure for table `sign_up`
--

CREATE TABLE `sign_up` (
  `id` int(11) NOT NULL,
  `fullName` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sign_up`
--

INSERT INTO `sign_up` (`id`, `fullName`, `email`, `password`, `mobile`, `user_id`) VALUES
(1, 'Yuvanika Natarajan', 'yuvanikagn@gmail.com', 'yuni', '8122852121', 1),
(2, 'Lakshman G N', 'lakshman@gmail.com', 'laks', '7200969727', 2),
(3, 'Lekha L', 'lekha@gmail.com', 'leki', '7305423022', 3);

--
-- Triggers `sign_up`
--
DELIMITER $$
CREATE TRIGGER `before_sign_up_insert` BEFORE INSERT ON `sign_up` FOR EACH ROW BEGIN
    SET NEW.user_id = NEW.id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `category` varchar(50) NOT NULL,
  `mode` varchar(20) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `is_income` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `amount`, `category`, `mode`, `note`, `is_income`, `created_at`) VALUES
(1, 1, 360.00, 'Salary', 'Bank', 'office', 1, '2025-09-11 13:42:13'),
(2, 1, 6900.00, 'Freelance', 'Bank', 'office', 1, '2025-09-11 13:51:10'),
(3, 3, 2500.00, 'Freelance', 'Bank', 'choreography', 1, '2025-09-25 04:53:31'),
(4, 3, 3600.00, 'Others', 'Bank', '', 1, '2025-09-25 04:53:51');

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `goal` varchar(255) DEFAULT NULL,
  `target_amount` decimal(10,2) DEFAULT NULL,
  `income` decimal(10,2) DEFAULT NULL,
  `duration` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `approx_money` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`goal`, `target_amount`, `income`, `duration`, `created_at`, `id`, `user_id`, `approx_money`) VALUES
('Home Savings', 25000.00, 63000.00, '2026-09-30', '2025-09-11 13:36:04', 1, 1, 2083.33),
('For vacation', 27000.00, 30000.00, '2026-10-31', '2025-09-11 14:14:20', 2, 1, 2076.92),
('Education Fund', 36000.00, 25000.00, '2026-09-30', '2025-09-12 12:09:59', 3, 2, 3000.00),
('Education Fund (Higher studies)', 30000.00, 25000.00, '2026-11-30', '2025-09-25 04:47:25', 4, 3, 2142.86);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `exp`
--
ALTER TABLE `exp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profile_images`
--
ALTER TABLE `profile_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `savings`
--
ALTER TABLE `savings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_savings_user` (`user_id`);

--
-- Indexes for table `sign_up`
--
ALTER TABLE `sign_up`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `exp`
--
ALTER TABLE `exp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `profile_images`
--
ALTER TABLE `profile_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `savings`
--
ALTER TABLE `savings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `sign_up`
--
ALTER TABLE `sign_up`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `profile_images`
--
ALTER TABLE `profile_images`
  ADD CONSTRAINT `profile_images_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `sign_up` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
