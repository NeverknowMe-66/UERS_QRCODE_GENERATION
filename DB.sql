-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2025 at 11:31 AM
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
-- Database: `vdb`
--
CREATE DATABASE IF NOT EXISTS `vdb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `vdb`;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userID` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Phone_Number` varchar(10) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `otp` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userID`, `Username`, `Email`, `Phone_Number`, `Password`, `otp`, `status`) VALUES
(1, 'ruth', 'ruthuwizeyimanan@gmail.com', '0784048816', '$2y$10$iEovd8u4gDzMZbuQv2ncGO4NXlWvWQ21AT17XPVREGnKmsQzrBMNS', '555174', 'pending'),
(2, 'ruth', 'ruthuwizeyimanan@gmail.com', '0784048816', '$2y$10$fyG5XfRpUnyRNNmlekovR.8gUPLbxx.MIugE5cE78nf49PaM3PSoq', '628019', 'pending'),
(3, 'ruth', 'ruthuwizeyimanan@gmail.com', '0784048816', '$2y$10$dZvGAFugAkoSstytGwk/w.iur.jnt5YgrRyBNQupBYQfcnrjWPBVm', '194356', 'pending'),
(4, 'ruth', 'ruthuwizeyimanan@gmail.com', '0784048816', '$2y$10$U.Bfbi.5B.KUs8zok5lNxODp8OskhHAyvJNkOSadr8b9JMyKJ87gK', '150576', 'pending'),
(5, 'ruth', 'ruthuwizeyimanan@gmail.com', '0784048816', '$2y$10$A7hzQ/JnEDqQMSLPSPt3Pe1wnAE4qz/LacQqD8WGtuzmeXRRXNAri', '813998', 'pending'),
(6, 'ruth', 'ruthuwizeyimanan@gmail.com', '0784048816', '$2y$10$KfgkBpPFEJ.42XY9jGATa.k.cl74qO7Uagcaf/MPEpbCZbxodFQqy', '195108', 'pending'),
(7, 'ruth', 'ruthuwizeyimanan@gmail.com', '0784048816', '$2y$10$/On/9RSv.t0qhltY3eXL0uFnNZzZMv1BUbhE7BuJhEzuecd5VCxsm', '652101', 'pending'),
(8, 'ruth', 'ruthuwizeyimanan@gmail.com', '0784048816', '$2y$10$z6oujlwPo4oVYEm8ckyU..MSRZQkQ1RGChm0ASq0QKE7qH3cxbdbC', '543462', 'pending'),
(9, 'ruth', 'ruthuwizeyimanan@gmail.com', '0784048816', '$2y$10$RvYNQ.RHOkXeZLuecZWAL..CZkmAT1SIRZ4eQ9kw3KAGYwOxOYwyy', '581602', 'pending'),
(16, 'carine', 'ruthuwizeyimanan@gmail.com', '0784048816', '0', '980167', 'verified'),
(17, 'cally', 'carine@gmail.com', '0784048823', '0', '446442', 'verified');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
