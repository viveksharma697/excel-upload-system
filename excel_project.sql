-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 18, 2025 at 01:44 PM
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
-- Database: `excel_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(11) NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  `executed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`, `executed_at`) VALUES
(1, '2025_09_18_123000_CreateUserDetailsTableSimple', 1, '2025-09-18 10:29:28');

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `dateOfBirth` date NOT NULL,
  `bloodGroup` varchar(5) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`id`, `name`, `department`, `dateOfBirth`, `bloodGroup`, `created_at`, `updated_at`) VALUES
(1, 'Aarav Sharma', 'IT', '1992-05-12', 'B+', '2025-09-18 11:44:04', '2025-09-18 11:44:04'),
(2, 'Priya Mehta', 'HR', '1990-08-25', 'O+', '2025-09-18 11:44:04', '2025-09-18 11:44:04'),
(3, 'Rohan Verma', 'Finance', '1988-03-10', 'A+', '2025-09-18 11:44:04', '2025-09-18 11:44:04'),
(4, 'Sneha Iyer', 'Marketing', '1995-11-14', 'B-', '2025-09-18 11:44:04', '2025-09-18 11:44:04'),
(5, 'Arjun Reddy', 'Operations', '1991-07-30', 'O-', '2025-09-18 11:44:04', '2025-09-18 11:44:04'),
(6, 'Neha Kapoor', 'Admin', '1993-01-19', 'AB+', '2025-09-18 11:44:04', '2025-09-18 11:44:04'),
(7, 'Karan Malhotra', 'Sales', '1989-09-08', 'A-', '2025-09-18 11:44:04', '2025-09-18 11:44:04'),
(8, 'Divya Nair', 'IT', '1996-06-22', 'B+', '2025-09-18 11:44:04', '2025-09-18 11:44:04'),
(9, 'Manish Gupta', 'Finance', '1992-12-05', 'O+', '2025-09-18 11:44:04', '2025-09-18 11:44:04'),
(10, 'Anjali Deshmukh', 'HR', '1994-04-18', 'AB-', '2025-09-18 11:44:04', '2025-09-18 11:44:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `migration_unique` (`migration`);

--
-- Indexes for table `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_user_details_unique` (`name`,`department`,`dateOfBirth`,`bloodGroup`),
  ADD KEY `idx_user_details_name` (`name`),
  ADD KEY `idx_user_details_department` (`department`),
  ADD KEY `idx_user_details_blood_group` (`bloodGroup`),
  ADD KEY `idx_user_details_created_at` (`created_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
