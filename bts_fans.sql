-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 24, 2025 at 02:43 PM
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
-- Database: `bts_fans`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(10) NOT NULL,
  `name` text NOT NULL,
  `email` varchar(100) NOT NULL,
  `bias` text NOT NULL,
  `date` date NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `bias`, `date`, `message`) VALUES
(1, 'test', '', 'Jin', '0000-00-00', 'test'),
(2, 'Siya Ni', 'test@gamil.com', 'J-Hope', '2024-01-24', 'hays'),
(3, 'test2', 'test@gmail.com', 'J-Hope', '0000-00-00', 'test'),
(4, 'test2', 'test@gmail.com', 'J-Hope', '0000-00-00', 'test'),
(5, 'Maria Lonan', 'maria@gmail.com', 'J-Hope', '0000-00-00', 'test'),
(6, 'last nalang ka', 'last@gmail.cim', 'Jimin', '0000-00-00', 'test'),
(7, 'test', 'test@gmail.com', 'J-Hope', '2025-04-01', 'aahhhhhh'),
(8, 'test Again', 'test@gmail.com', 'V', '2022-01-26', 'shock'),
(9, 'Ako ni', 'ni@gmail.com', 'Jungkook', '2019-11-28', 'ey');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
