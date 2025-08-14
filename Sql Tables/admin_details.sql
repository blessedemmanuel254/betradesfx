-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2024 at 03:06 PM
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
-- Table structure for table `admin_details`
--

CREATE TABLE `admin_details` (
  `id` int(11) NOT NULL,
  `admin_firstName` varchar(255) NOT NULL,
  `admin_lastName` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `admin_phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `finalPassword` varchar(255) NOT NULL,
  `registrationdate` datetime DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin_details`
--

INSERT INTO `admin_details` (`id`, `admin_firstName`, `admin_lastName`, `username`, `admin_phone`, `email`, `finalPassword`, `registrationdate`) VALUES
(1, 'EMMANUEL', 'WERANGAI', 'blessedemmanuel', '0759578630', 'emmanueltindi23@gmail.com', '$2y$10$JlhZ96JzpwKF9qNBY3a4xuyKMcS0VCZ5PQmDjTvm3cNQm/7oIW.7G', '2024-08-29 20:08:46'),
(2, 'IAN', 'NDIGWA', 'Ianno', '+254790889108', 'ianndwiga90@gmail.com', '$2y$10$K9WaKYCEPG6mLP8CFh7xa.Q87YIDXc9tLEtgDqrEpfbpzsYmn69dm', '2024-09-04 01:54:32'),
(3, 'gad', 'akoto', 'GadAkoto', '0743792583', 'gadakoto@gmail.com', '$2y$10$eASPCSUe9o9hZu0blVAqCe0Xy6Zo1hSJCpt.WeuwrlULoLePizUoG', '2024-10-02 07:44:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_details`
--
ALTER TABLE `admin_details`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_details`
--
ALTER TABLE `admin_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
