-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 10, 2026 at 11:34 AM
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
-- Database: `khushdil_travels`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$fCEkbXxDH7ZeNzOIkBx1MO8KrBMWpEWh/oXAU6l5ExD8Ucp5F49lC');

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `route` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL,
  `driver` varchar(100) NOT NULL,
  `reg_number` varchar(50) NOT NULL,
  `image` varchar(255) NOT NULL,
  `driver_pic` varchar(255) NOT NULL,
  `front_price` int(11) NOT NULL DEFAULT 0,
  `back_price` int(11) NOT NULL DEFAULT 0,
  `middle_price` int(11) NOT NULL DEFAULT 0,
  `whole_price` int(11) NOT NULL DEFAULT 0,
  `front_seat` enum('free','pending','booked') DEFAULT 'free',
  `backL_seat` enum('free','pending','booked') DEFAULT 'free',
  `backM_seat` enum('free','pending','booked') DEFAULT 'free',
  `backR_seat` enum('free','pending','booked') DEFAULT 'free',
  `whole_seat` enum('free','pending','booked') DEFAULT 'free',
  `front_name` varchar(100) DEFAULT NULL,
  `front_phone` varchar(100) DEFAULT NULL,
  `front_img` varchar(255) DEFAULT NULL,
  `backL_name` varchar(100) DEFAULT NULL,
  `backL_phone` varchar(100) DEFAULT NULL,
  `backL_img` varchar(255) DEFAULT NULL,
  `backM_name` varchar(100) DEFAULT NULL,
  `backM_phone` varchar(100) DEFAULT NULL,
  `backM_img` varchar(255) DEFAULT NULL,
  `backR_name` varchar(100) DEFAULT NULL,
  `backR_phone` varchar(100) DEFAULT NULL,
  `backR_img` varchar(255) DEFAULT NULL,
  `whole_name` varchar(100) DEFAULT NULL,
  `whole_phone` varchar(100) DEFAULT NULL,
  `whole_img` varchar(255) DEFAULT NULL,
  `departure` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `route`, `model`, `driver`, `reg_number`, `image`, `driver_pic`, `front_price`, `back_price`, `middle_price`, `whole_price`, `front_seat`, `backL_seat`, `backM_seat`, `backR_seat`, `whole_seat`, `front_name`, `front_phone`, `front_img`, `backL_name`, `backL_phone`, `backL_img`, `backM_name`, `backM_phone`, `backM_img`, `backR_name`, `backR_phone`, `backR_img`, `whole_name`, `whole_phone`, `whole_img`, `departure`) VALUES
(1, 'quettakarachi', 'HONDA CIVIC', 'SAROSH', 'ALM-556', 'istockphoto-1437459394-612x612.jpg', '10407256_653271418085756_4691705240331511949_n.jpg', 7000, 6000, 5000, 18000, 'booked', 'booked', 'booked', 'free', 'free', 'aurangzaib', '03366770497 (Alt: 03013749635)', 'payments/1775710586_Screenshot 2025-11-24 004137.jpg', 'jahanzaib', '03157676283 (Alt: 03366770497)', 'payments/1775710946_185 syllabus.jpg', 'samreen', '03013723437', 'payments/1775711132_Screenshot 2025-11-24 004137.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 'today ,11:45pm'),
(2, 'quettakarachi', 'HONDA CITY', 'AZEEM KHAN', 'CAQ-776', 'honda city.jpg', '10641115_723572117722352_74674237079787728_n.jpg', 7000, 6000, 5000, 18000, 'free', 'free', 'free', 'free', 'free', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tommorrow'),
(3, 'quettakarachi', 'TOYOTA INNOVA', 'SAROSH', 'CAQ-776', 'toyota innova.jpg', 'Image0777.jpg', 7000, 6000, 5000, 18000, 'free', 'free', 'free', 'free', 'free', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '10/4/2026,10:00Am'),
(4, 'quettakillasaifullah', 'TOYOTA INNOVA', 'SAROSH', 'CAQ-776', 'toyota innova.jpg', 'Image0777.jpg', 1000, 900, 800, 3500, 'free', 'free', 'free', 'free', 'free', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tommorrow '),
(6, 'quettakillasaifullah', 'kia sportage', 'basheer', 'CAZ-2345', 'istockphoto-1437459394-612x612.jpg', '_20170310_181029.JPG', 1000, 900, 800, 3500, 'free', 'free', 'free', 'free', 'booked', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'jahanzaib', '03157676283 (Alt: 03366770497)', 'payments/1775759875_css result.JPG', '10/4/2026,10:00Am');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` varchar(20) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `mobile`, `gender`, `password`, `status`, `created_at`) VALUES
(1, 'aurangzaib', '03366770497', 'Male', '$2y$10$zYGCfh6CQ8U0.ybJi0vusecCtXY57l27InktfCru9iXsWYd6s0SpO', 'active', '2026-04-08 18:27:39'),
(2, 'jahanzaib', '03157676283', 'Male', '$2y$10$SiTDnFfGDlEPmJXb62KzbO7dR6ls2YnUNglBNkUUXbcjvmfqNOmGu', 'active', '2026-04-08 18:32:38'),
(3, 'samreen', '03013723437', 'Female', '$2y$10$7h/.M/24q74Czsne7Isb1.QJsA2K96WAMPZ81xTBLULL.jZybLCmG', 'active', '2026-04-08 18:33:35'),
(4, 'abdul karim', '03013749635', 'Male', '$2y$10$.XvPgJX9S2G960/qlBCkhOg.tbS.qv8uI0vQxBbI5obqd5q43fIH.', 'blocked', '2026-04-09 05:10:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mobile` (`mobile`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
