-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 05:14 PM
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
-- Database: `filtergana`
--

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `username` varchar(999) NOT NULL,
  `hashedpassword` varchar(999) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `hashedpassword`) VALUES
(1, 'admin', '$2y$10$QNEzTAnx8QkGX/jGJVmOt.BpDretORVvzcsqf6wnKRBr36CqXE.8S'),
(2, 'test', '$2y$10$4w8P87kmHogY4Njm1QX8PuIlMryrE.UeiM9hpmSmMLPbzgAzVsJ52'),
(3, '1234', '$2y$10$R9OFfjuppqJoWJpwvMrS6enwTtQRRm91/UfoGLsBxGUcli/s7MCEO'),
(4, '12345', '$2y$10$s.aiRTxnYYkjdpqt2VrjyOnMolbierSFb0kTd68f4tqXowiuRQOqK'),
(5, '123456', '$2y$10$btknrnSwS7EHv105WcXwRuMFcFUV3OZ9k/pbWbHRBuq47A7p4ZbeW');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
