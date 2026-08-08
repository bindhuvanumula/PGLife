-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 08, 2026 at 06:49 PM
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
-- Database: `pglife`
--

-- --------------------------------------------------------

--
-- Table structure for table `amenities`
--

CREATE TABLE `amenities` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` varchar(50) NOT NULL,
  `icon` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `amenities`
--

INSERT INTO `amenities` (`id`, `name`, `type`, `icon`) VALUES
(1, 'WiFi', 'Common Area', 'wifi'),
(2, 'Power Backup', 'Building', 'powerbackup'),
(3, 'CCTV', 'Building', 'cctv'),
(4, 'Lift', 'Building', 'lift'),
(5, 'AC', 'Bedroom', 'ac'),
(6, 'Bed', 'Bedroom', 'bed'),
(7, 'TV', 'Common Area', 'tv'),
(8, 'Washing Machine', 'Common Area', 'washingmachine'),
(9, 'Geyser', 'Washroom', 'geyser'),
(10, 'RO Water', 'Common Area', 'rowater'),
(11, 'Parking', 'Building', 'parking'),
(12, 'Dining', 'Common Area', 'dining'),
(13, 'Geyser', 'Washroom', 'geyser');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `property_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `move_in_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `property_id`, `name`, `phone`, `move_in_date`, `created_at`) VALUES
(1, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 09:52:10'),
(2, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 09:56:35'),
(3, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:01:57'),
(4, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:05:41'),
(5, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:07:03'),
(6, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:07:03'),
(7, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:07:31'),
(8, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:07:31'),
(9, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:11:43'),
(10, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:11:43'),
(11, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:14:14'),
(12, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:14:14'),
(13, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:16:21'),
(14, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:16:21'),
(15, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:20:39'),
(16, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:20:39'),
(17, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:26:49'),
(18, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:27:06'),
(19, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:27:27'),
(20, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:46:55'),
(21, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 10:55:40'),
(22, NULL, 5, 'Bindhu Vanumula', '9876543210', '2026-09-22', '2026-08-08 10:56:06'),
(23, NULL, 1, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 11:07:47'),
(24, 6, 2, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 11:27:40'),
(25, 6, 1, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 11:38:59'),
(26, 6, 4, 'Bindhu Vanumula', '9876543210', '2026-12-12', '2026-08-08 13:42:22');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`) VALUES
(1, 'Delhi'),
(2, 'Mumbai'),
(3, 'Bengaluru'),
(4, 'Hyderabad');

-- --------------------------------------------------------

--
-- Table structure for table `interested_users_properties`
--

CREATE TABLE `interested_users_properties` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `interested_users_properties`
--

INSERT INTO `interested_users_properties` (`id`, `user_id`, `property_id`) VALUES
(1, 1, 1),
(2, 1, 3),
(3, 2, 2),
(4, 2, 1),
(5, 2, 5),
(6, 3, 1),
(7, 3, 2),
(8, 3, 5),
(9, 4, 2),
(10, 4, 3),
(11, 4, 4),
(13, 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `id` int(11) NOT NULL,
  `city_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `address` text NOT NULL,
  `description` text NOT NULL,
  `gender` enum('male','female','unisex') NOT NULL,
  `rent` int(11) NOT NULL,
  `rating_clean` float NOT NULL,
  `rating_food` float NOT NULL,
  `rating_safety` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `city_id`, `name`, `address`, `description`, `gender`, `rent`, `rating_clean`, `rating_food`, `rating_safety`) VALUES
(1, 1, 'Sunshine PG', 'Karol Bagh, Delhi', 'Comfortable PG with WiFi and Food', 'male', 8000, 4.2, 4.1, 4.5),
(2, 2, 'Green View PG', 'Andheri, Mumbai', 'Affordable PG near Metro Station', 'female', 9500, 4.5, 4.2, 4.4),
(3, 3, 'Royal Stay PG', 'BTM Layout, Bengaluru', 'Modern PG with AC and WiFi', 'unisex', 9000, 4.6, 4.4, 4.7),
(4, 4, 'City Comfort PG', 'Madhapur, Hyderabad', 'Best PG for students and professionals', 'unisex', 8500, 4.3, 4.2, 4.6),
(5, 2, 'Ganpati Paying Guest', 'Police Beat, Sainath Complex, Besides, SV Rd, Daulat Nagar, Mumbai - 400066', 'Furnished studio apartment - share it with close friends!', 'male', 8500, 4.2, 3.9, 4.6);

-- --------------------------------------------------------

--
-- Table structure for table `properties_amenities`
--

CREATE TABLE `properties_amenities` (
  `property_id` int(11) NOT NULL,
  `amenity_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties_amenities`
--

INSERT INTO `properties_amenities` (`property_id`, `amenity_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 6),
(1, 9),
(2, 1),
(2, 3),
(2, 5),
(2, 8),
(2, 9),
(3, 1),
(3, 2),
(3, 4),
(3, 5),
(3, 6),
(4, 1),
(4, 3),
(4, 7),
(4, 10),
(4, 11),
(1, 1),
(1, 2),
(1, 4),
(1, 5),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 13),
(2, 1),
(2, 2),
(2, 3),
(2, 4),
(2, 5),
(2, 7),
(2, 8),
(2, 9),
(2, 10),
(2, 11),
(2, 13),
(3, 1),
(3, 2),
(3, 3),
(3, 4),
(3, 5),
(3, 7),
(3, 8),
(3, 10),
(3, 11),
(3, 12),
(3, 13),
(4, 1),
(4, 3),
(4, 4),
(4, 5),
(4, 7),
(4, 8),
(4, 10),
(4, 11),
(4, 12),
(4, 13),
(5, 1),
(5, 3),
(5, 4),
(5, 5),
(5, 7),
(5, 8),
(5, 10),
(5, 11),
(5, 12),
(5, 13);

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `property_id`, `user_name`, `content`) VALUES
(1, 1, 'Amit', 'Good rooms and very comfortable stay.'),
(2, 1, 'Neha', 'Food quality is good and location is safe.'),
(3, 2, 'Ravi', 'Clean rooms and friendly environment.'),
(4, 3, 'Kiran', 'Best PG near my college.'),
(5, 4, 'Anjali', 'Affordable and well maintained PG.'),
(6, 3, 'Mira Nair', 'You just have to arrive at the place, it is fully furnished and stocked with all basic amenities and services and even your friends are welcome.'),
(7, 3, 'Meghna Gulzar', 'You just have to arrive at the place, it is fully furnished and stocked with all basic amenities and services and even your friends are welcome.'),
(8, 4, 'Farah Khan', 'You just have to arrive at the place, it is fully furnished and stocked with all basic amenities and services and even your friends are welcome.'),
(9, 5, 'Rajkumar Hirani', 'You just have to arrive at the place, it is fully furnished and stocked with all basic amenities and services and even your friends are welcome.'),
(10, 5, 'Sanjay Leela Bhansali', 'You just have to arrive at the place, it is fully furnished and stocked with all basic amenities and services and even your friends are welcome.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `college_name` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `phone`, `email`, `password`, `gender`, `college_name`) VALUES
(1, 'Rahul Sharma', '9876543210', 'rahul@gmail.com', '123456', 'Male', 'ABC College'),
(2, 'Priya Singh', '9876543211', 'priya@gmail.com', '123456', 'Female', 'XYZ College'),
(3, 'Aditya Sood', '9876543210', 'aditya@gmail.com', 'b1b3773a05c0ed0176787a4f1574ff0075f7521e', 'male', 'Chandigarh University'),
(4, 'Radhika Bhatia', '9876543210', 'radhika@gmail.com', 'b1b3773a05c0ed0176787a4f1574ff0075f7521e', 'female', 'Delhi University'),
(5, 'Bindhu Vanumula', '9876543210', 'bindhuvanumula@gmail.com', '$2y$10$9/4xNcVA2M3iTVgnbUO4YOqY/O16KtXzqd/vo0butYRP9//Ws77V6', 'female', 'swarnandhra'),
(6, 'Bindhu Vanumula', '9876543210', 'bindhuvanumula212@gmail.com', '$2y$10$SwWl2tamxEBntklxYNBxquJ1pVOWRS3XJ4yTtvmVvz.uS8FfdSnZ.', 'female', 'swarnandhra'),
(7, 'PG Life Test User', '9876543210', 'pglife.test.20260808@example.com', '$2y$10$z1f1w.U1sZLkUJzGWmiMn.ypdfAUeRVof0bUM09d2ji1TgmLq1wEe', 'female', 'Test College');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `amenities`
--
ALTER TABLE `amenities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_bookings_user_id` (`user_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interested_users_properties`
--
ALTER TABLE `interested_users_properties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `amenities`
--
ALTER TABLE `amenities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `interested_users_properties`
--
ALTER TABLE `interested_users_properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
