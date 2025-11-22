-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 17, 2025 at 04:01 PM
-- Server version: 8.2.0
-- PHP Version: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mptravels`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `destination` varchar(100) DEFAULT NULL,
  `travel_date` date DEFAULT NULL,
  `people` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `name`, `email`, `destination`, `travel_date`, `people`, `created_at`) VALUES
(1, 'KEERTHIYA S', 'keerthiyakeerthi03@gmail.com', 'Maldives', '2025-10-31', 2, '2025-10-21 14:31:18'),
(2, 'KEERTHIYA S', 'keerthiyakeerthi03@gmail.com', 'Paris', '2025-10-31', 2, '2025-10-21 14:36:14'),
(3, 'Ammu', 'keerthiyakeerthi03@gmail.com', 'Paris', '2025-10-27', 2, '2025-10-21 14:40:10'),
(4, 'KEERTHIYA S', 'keerthiyakeerthi03@gmail.com', 'Dubai', '2025-11-08', 2, '2025-10-21 14:44:33'),
(5, 'Pandeeswari', 'pandeeswari247@gmail.com', 'Paris', '2025-11-01', 5, '2025-10-26 06:04:12'),
(6, 'KEERTHIYA S', 'keerthiyakeerthi03@gmail.com', 'Paris', '2025-11-26', 2, '2025-11-17 15:38:11');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text,
  `submitted_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `full_name`, `email`, `subject`, `message`, `submitted_at`) VALUES
(1, 'KEERTHIYA S', 'keerthiyakeerthi03@gmail.com', 'practice', 'Testing', '2025-10-21 14:14:05');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

DROP TABLE IF EXISTS `gallery`;
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` int NOT NULL AUTO_INCREMENT,
  `image_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `image_name`, `created_at`) VALUES
(2, '1763127286_gal1.jpeg', '2025-11-14 13:34:46'),
(3, '1763127296_gal2.jpeg', '2025-11-14 13:34:56'),
(4, '1763127307_gal3.jpeg', '2025-11-14 13:35:07'),
(5, '1763127328_gal4.jpeg', '2025-11-14 13:35:28'),
(6, '1763127340_gal5.jpeg', '2025-11-14 13:35:40'),
(7, '1763127353_gal6.jpeg', '2025-11-14 13:35:53'),
(8, '1763127362_gal7.jpeg', '2025-11-14 13:36:02'),
(9, '1763127374_gal8.jpeg', '2025-11-14 13:36:14'),
(10, '1763127389_gal9.jpeg', '2025-11-14 13:36:29'),
(12, '1763303624_agra.jpg', '2025-11-16 14:33:44');

-- --------------------------------------------------------

--
-- Table structure for table `packages_popup`
--

DROP TABLE IF EXISTS `packages_popup`;
CREATE TABLE IF NOT EXISTS `packages_popup` (
  `id` int NOT NULL AUTO_INCREMENT,
  `image` varchar(255) DEFAULT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `packages_popup`
--

INSERT INTO `packages_popup` (`id`, `image`, `description`, `created_at`) VALUES
(2, 'meenakshi.jpg', 'Madurai Trip -  ₹10,000', '2025-11-17 15:15:25');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
