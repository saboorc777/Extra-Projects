-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 31, 2026 at 06:25 AM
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
-- Database: `velocity_motors`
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
(1, 'admin', '$2y$10$ncHf3eyZyZmcUGog9h8.UO9hVQJvcxiEOobWCeFAi/w2ikLS.VfL2'),
(2, 'admin1', '$2y$10$u8WqQ3p9g8n3Qw1sEw8r0eY0x1K2Yb2xJ6u8Qv0n1s2PZKp8b6pH2');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `car_id` int(11) DEFAULT NULL,
  `car_name` varchar(100) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `days` int(11) DEFAULT NULL,
  `rent_per_day` int(11) DEFAULT NULL,
  `total_amount` int(11) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT 'Unpaid',
  `booking_status` varchar(20) DEFAULT 'Pending',
  `payment_slip` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `car_id`, `car_name`, `customer_name`, `email`, `phone`, `message`, `booking_date`, `start_date`, `end_date`, `days`, `rent_per_day`, `total_amount`, `payment_method`, `payment_status`, `booking_status`, `payment_slip`) VALUES
(1, 4, 'Suzuki Mehran', 'saboor', 'saboorc.777@gmail.com', '03277099599', 'discount', '2026-01-14 13:21:13', NULL, NULL, NULL, NULL, NULL, NULL, 'Paid', 'Confirmed', NULL),
(2, 2, 'Apex LX', 'ali', 'saboorc.777@gmail.com', '03277099599', NULL, '2026-01-14 13:59:10', '2025-12-12', '2025-12-15', 4, 0, 0, 'Bank Transfer', 'Paid', 'Confirmed', NULL),
(3, 0, 'Suzuki Mehran', 'Abdul Saboor Channa', 'saborc.777@gmail.com', '03046985847', NULL, '2026-01-14 14:25:13', '2026-01-14', '2026-01-16', 3, 3000, 9000, 'Cash', 'Paid', 'Confirmed', NULL),
(4, 0, 'Suzuki alto ', 'Ali', 'ali123@gmail.com', '03012875315', NULL, '2026-01-14 17:20:41', '2026-01-16', '2026-01-18', 3, 5000, 15000, 'Bank Transfer', 'Paid', 'Confirmed', NULL),
(5, 5, 'Suzuki alto ', 'King Ali', 'saboorc.777@gmail.com', '03277099599', NULL, '2026-01-14 17:40:05', '2026-01-14', '2026-01-16', 3, 5000, 15000, 'JazzCash', 'Paid', 'Confirmed', '1768412405_program 2.png'),
(6, 5, 'Suzuki alto ', 'King Ali', 'saboorc.777@gmail.com', '03277099599', NULL, '2026-01-14 17:42:52', '2026-01-14', '2026-01-16', 3, 5000, 15000, 'JazzCash', 'Paid', 'Confirmed', '1768412572_program 2.png'),
(7, 5, 'Suzuki alto ', 'xyz', 'xyz@gmail.com', '03024783469', NULL, '2026-01-14 17:43:51', '2026-01-18', '2026-01-25', 8, 5000, 40000, 'JazzCash', 'Paid', 'Confirmed', '1768412631_program 3.png'),
(8, 3, 'Titan X', 'King Ali s', 'saboorc.777@gmail.com', '03277099599', NULL, '2026-01-15 05:37:00', '2035-11-12', '2035-11-14', 3, 8000, 24000, 'Cash', 'Paid', 'Confirmed', ''),
(9, 3, 'Titan X', 'asd', 'asd@gmail.com', '345678', NULL, '2026-01-15 06:07:02', '2025-12-14', '2025-12-16', 3, 8000, 24000, 'Cash', 'Paid', 'Confirmed', ''),
(10, 3, 'Titan X', 'Mehmood', 'meh@gmail.com', '02038366', NULL, '2026-01-15 06:58:10', '2026-01-15', '2026-01-20', 6, 8000, 48000, 'JazzCash', 'Paid', 'Confirmed', '1768460290_program 2.png'),
(11, 3, 'Titan X', 'QWE', 'qwe@gmail.com', '08643', NULL, '2026-01-15 07:24:00', '2025-01-15', '2025-01-20', 6, 8000, 48000, 'JazzCash', 'Paid', 'Confirmed', '1768461840_program 3.png');

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `engine` varchar(100) DEFAULT NULL,
  `power` varchar(50) DEFAULT NULL,
  `acceleration` varchar(50) DEFAULT NULL,
  `fuel` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `rent_per_day` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `name`, `type`, `engine`, `power`, `acceleration`, `fuel`, `image`, `rent_per_day`) VALUES
(2, 'Apex LX', 'Sedan', '2.0L Turbo', '250 HP', '0-100 in 6.5s', 'Petrol', 'https://images.unsplash.com/photo-1542362567-b07e54358753?auto=format&fit=crop&w=800&q=80', 0),
(3, 'Titan X', 'SUV', '3.0L Diesel', '280 HP', 'AWD Performance', 'Diesel', 'https://fleetworld.co.uk/wp-content/uploads/2023/09/Copy-of-9-Omada-5.jpg', 8000),
(4, 'Suzuki Mehran', 'Suzuki', 'Origional', '796cc', 'Good', 'Petrol', 'https://pakobserver.net/wp-content/uploads/2024/02/g43-1.jpg', 3000),
(5, 'Suzuki alto ', 'Suzuki', 'Origional', '660cc', 'Good', 'Petrol', 'https://carsguide.ikman.lk/wp-content/uploads/2024/08/alto-featured.jpg', 5000),
(6, 'Rolls Roice', 'Diesel', '12500cc', '2500cc', '18 kilometer in litre', 'diesel', 'https://cimg1.ibsrv.net/ibimg/hgm/1920x1080-1/100/721/2020-nissan-titan_100721025.jpg', 70000);

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquiries`
--

INSERT INTO `inquiries` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'abdul Saboor ', 'saborc.777@gmail.com', 'hello', '2026-01-08 11:49:10'),
(2, 'sakinder', 'saboohh@gmail.com', 'hellow', '2026-01-13 05:32:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(1, 'Saboor ', 'saborc.777@gmail.com', '$2y$10$RYEmNntuxuRu1vee.3O7eO.bXJzfJ5bAjdXimmnLZmjU6h7sD8Sra');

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
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
