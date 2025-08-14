-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2024 at 03:05 PM
-- Server version: 10.11.10-MariaDB
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `scoayybi_betradesfxserver`
--

-- --------------------------------------------------------

--
-- Table structure for table `withdrawal`
--

CREATE TABLE `withdrawal` (
  `withdrawal_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `account_currency` char(3) NOT NULL,
  `wallet` varchar(255) DEFAULT NULL,
  `balance_before` decimal(10,2) NOT NULL,
  `balance_after` decimal(10,2) NOT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `requested_date` datetime DEFAULT current_timestamp(),
  `processed_date` datetime DEFAULT NULL,
  `transaction_reference` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `withdrawal`
--

INSERT INTO `withdrawal` (`withdrawal_id`, `user_id`, `amount`, `account_currency`, `wallet`, `balance_before`, `balance_after`, `status`, `requested_date`, `processed_date`, `transaction_reference`) VALUES
(4, 71, 260.00, 'KES', 'M-PESA', 340.00, 40.00, 'Approved', '2024-12-07 19:32:45', '2024-12-08 07:21:00', 'SRV6754A2DD7D991'),
(8, 69, 400.00, 'KES', 'M-PESA', 440.00, 0.00, 'Approved', '2024-12-10 09:39:13', '2024-12-10 09:44:44', 'SRV67580C4180674'),
(9, 83, 320.00, 'KES', 'M-PESA', 360.00, 0.00, 'Approved', '2024-12-10 13:25:16', '2024-12-10 15:47:35', 'SRV6758413C8D93E'),
(10, 100, 660.00, 'KES', 'M-PESA', 700.00, 0.00, 'Approved', '2024-12-10 14:56:38', '2024-12-10 15:53:08', 'SRV675856A659DAF');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `withdrawal`
--
ALTER TABLE `withdrawal`
  ADD PRIMARY KEY (`withdrawal_id`),
  ADD KEY `requested_date` (`requested_date`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `withdrawal`
--
ALTER TABLE `withdrawal`
  MODIFY `withdrawal_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
