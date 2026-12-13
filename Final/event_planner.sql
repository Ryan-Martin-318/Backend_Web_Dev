-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 07:43 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `event_planner`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`) VALUES
(1, 'admin', '$2y$10$Fsvfburg2RL/LVPczaH1Deb6auT8Z0fS6jLsHFOnh92zejQKwEgKC');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `event_date` datetime NOT NULL,
  `location` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `event_date`, `location`, `description`) VALUES
(1, 'Tech Conference 2024', '2024-03-15 09:00:00', 'San Francisco Convention Center', 'Annual technology conference featuring keynotes and workshops'),
(2, 'Summer Music Festival', '2024-06-22 18:00:00', 'Golden Gate Park', 'Outdoor music festival with multiple stages'),
(3, 'Startup Pitch Night', '2024-04-10 19:00:00', 'Downtown Tech Hub', 'Pitch competition for early-stage startups'),
(4, 'Wine Tasting Evening', '2024-05-05 17:00:00', 'Napa Valley Vineyard', 'Guided tasting of premium California wines'),
(5, 'Marathon 2024', '2024-09-08 07:00:00', 'City Hall Start Line', 'Annual city marathon with multiple race categories'),
(6, 'Photography Workshop', '2024-03-28 10:00:00', 'Art Museum Auditorium', 'Hands-on workshop for digital and film photography'),
(7, 'Food Truck Rally', '2024-07-14 11:00:00', 'Waterfront Plaza', 'Food trucks, live music, and family activities'),
(8, 'Yoga in the Park', '2024-08-03 08:00:00', 'Lakeside Park', 'Free community yoga session, all levels welcome'),
(9, 'AI Summit', '2024-10-18 09:00:00', 'Innovation Center', 'Two-day summit on artificial intelligence and machine learning'),
(10, 'Winter Charity Gala', '2024-12-07 19:30:00', 'Grand Hotel Ballroom', 'Black-tie fundraising dinner for local charities');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `registered_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `event_id`, `name`, `email`, `registered_at`) VALUES
(1, 1, 'Alice Johnson', 'alice.johnson@example.com', '2024-01-10 14:23:00'),
(2, 1, 'Bob Smith', 'bob.smith@example.com', '2024-01-12 09:45:00'),
(3, 1, 'Carol Danvers', 'carol.danvers@example.com', '2024-02-01 16:02:00'),
(4, 2, 'David Lee', 'david.lee@example.com', '2024-03-05 11:30:00'),
(5, 2, 'Emma Watson', 'emma.watson@example.com', '2024-03-06 13:15:00'),
(6, 2, 'Frank Ocean', 'frank.ocean@example.com', '2024-04-01 10:00:00'),
(7, 2, 'Grace Kim', 'grace.kim@example.com', '2024-04-15 08:20:00'),
(8, 3, 'Henry Ford', 'henry.ford@example.com', '2024-02-20 15:45:00'),
(9, 3, 'Isabel Martinez', 'isabel.martinez@example.com', '2024-02-22 12:10:00'),
(10, 4, 'Jack Wilson', 'jack.wilson@example.com', '2024-03-18 18:30:00'),
(11, 4, 'Karen White', 'karen.white@example.com', '2024-03-20 09:15:00'),
(12, 4, 'Liam Brown', 'liam.brown@example.com', '2024-03-25 14:50:00'),
(13, 5, 'Mia Anderson', 'mia.anderson@example.com', '2024-05-02 07:30:00'),
(14, 5, 'Noah Thomas', 'noah.thomas@example.com', '2024-05-04 16:45:00'),
(15, 5, 'Olivia Jackson', 'olivia.jackson@example.com', '2024-05-10 11:20:00'),
(16, 5, 'Peter Parker', 'peter.parker@example.com', '2024-05-15 13:05:00'),
(17, 5, 'Quinn Roberts', 'quinn.roberts@example.com', '2024-06-01 10:40:00'),
(18, 6, 'Rachel Green', 'rachel.green@example.com', '2024-02-15 09:00:00'),
(19, 6, 'Sam Smith', 'sam.smith@example.com', '2024-02-18 14:30:00'),
(20, 7, 'Tina Fey', 'tina.fey@example.com', '2024-05-20 12:00:00'),
(21, 7, 'Umar Khan', 'umar.khan@example.com', '2024-05-22 15:15:00'),
(22, 7, 'Victoria Beckham', 'victoria.beckham@example.com', '2024-06-05 10:30:00'),
(23, 8, 'Walter White', 'walter.white@example.com', '2024-06-10 08:45:00'),
(24, 8, 'Xena Warrior', 'xena.warrior@example.com', '2024-06-15 17:20:00'),
(25, 9, 'Yara Shahidi', 'yara.shahidi@example.com', '2024-07-01 09:30:00'),
(26, 9, 'Zane Grey', 'zane.grey@example.com', '2024-07-05 11:45:00'),
(27, 9, 'Amy Chen', 'amy.chen@example.com', '2024-07-10 14:10:00'),
(28, 9, 'Ben Carter', 'ben.carter@example.com', '2024-07-15 16:35:00'),
(29, 10, 'Chloe Davis', 'chloe.davis@example.com', '2024-10-01 10:20:00'),
(30, 10, 'Daniel Craig', 'daniel.craig@example.com', '2024-10-05 13:40:00'),
(31, 10, 'Ella Fitzgerald', 'ella.fitzgerald@example.com', '2024-10-12 18:05:00'),
--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
