-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 06, 2026 at 03:51 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `garage`
--

-- --------------------------------------------------------

--
-- Table structure for table `car_makes`
--

DROP TABLE IF EXISTS `car_makes`;
CREATE TABLE IF NOT EXISTS `car_makes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `car_makes`
--

INSERT INTO `car_makes` (`id`, `name`) VALUES
(1, 'Toyota'),
(2, 'Kia'),
(3, 'Hyundai');

-- --------------------------------------------------------

--
-- Table structure for table `car_models`
--

DROP TABLE IF EXISTS `car_models`;
CREATE TABLE IF NOT EXISTS `car_models` (
  `id` int NOT NULL AUTO_INCREMENT,
  `make_id` int DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `car_models`
--

INSERT INTO `car_models` (`id`, `make_id`, `name`) VALUES
(1, 1, 'Prius'),
(2, 1, 'Prius Plus'),
(3, 2, 'Sorrento'),
(4, 3, 'Santa Fe');

-- --------------------------------------------------------

--
-- Table structure for table `parts`
--

DROP TABLE IF EXISTS `parts`;
CREATE TABLE IF NOT EXISTS `parts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `car_make` varchar(50) DEFAULT NULL,
  `car_model` varchar(50) DEFAULT NULL,
  `part_name` varchar(100) DEFAULT NULL,
  `qty` int DEFAULT NULL,
  `threshold` int DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `is_deleted` tinyint DEFAULT '0',
  `make_id` int DEFAULT NULL,
  `model_id` int DEFAULT NULL,
  `part_id` int DEFAULT NULL,
  `alert_sent` tinyint DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `parts`
--

INSERT INTO `parts` (`id`, `car_make`, `car_model`, `part_name`, `qty`, `threshold`, `cost`, `is_deleted`, `make_id`, `model_id`, `part_id`, `alert_sent`) VALUES
(1, 'Kia', 'Sorrento', 'Headlight', 4, 2, 50.00, 0, 2, 3, 2, 0),
(2, 'Kia', 'Sorrento', 'Headlight', 2, 2, 320.00, 0, 2, 3, 2, 0),
(3, 'Hyundai', 'Santa Fe', 'Brake Pad', 40, 8, 40.00, 0, 3, 4, 1, 0),
(4, 'Toyota', 'Prius', 'Brake Pad', 2, 4, 20.00, 0, 1, 1, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `parts_master`
--

DROP TABLE IF EXISTS `parts_master`;
CREATE TABLE IF NOT EXISTS `parts_master` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `parts_master`
--

INSERT INTO `parts_master` (`id`, `name`) VALUES
(1, 'Brake Pad'),
(2, 'Headlight');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
CREATE TABLE IF NOT EXISTS `transactions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `part_id` int NOT NULL,
  `part_name` varchar(100) DEFAULT NULL,
  `qty` int DEFAULT NULL,
  `note` text NOT NULL,
  `action_type` enum('IN','OUT','ADJUST') DEFAULT 'OUT',
  `old_qty` int DEFAULT NULL,
  `new_qty` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `user` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `part_id`, `part_name`, `qty`, `note`, `action_type`, `old_qty`, `new_qty`, `created_at`, `user`) VALUES
(24, 1, 'Headlight', -6, 'LA14EPN', 'OUT', 10, 4, '2026-03-19 00:00:00', 'Abhishek'),
(23, 4, 'Brake Pad', -4, 'EK18NZT', 'OUT', 6, 2, '2026-04-17 23:00:00', 'Abhishek'),
(22, 4, 'Brake Pad', -4, 'FL23HPP', 'OUT', 10, 6, '0000-00-00 00:00:00', 'Abhishek'),
(21, 2, 'Headlight', -2, 'FL23HPP', 'OUT', 4, 2, '2026-03-18 00:00:00', 'Abhishek'),
(20, 2, 'Headlight', -2, 'LA14EPN', 'OUT', 6, 4, '2026-03-19 00:00:00', 'Abhishek');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `date_time` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `date_time`) VALUES
(1, 'Admin', '$2y$10$htISDRq35LG3sA4/b/aNrefe.eMotlMZvPNj4uP889laRS97IjiQm', 'Abhishek', '2026-03-18 12:59:36');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
