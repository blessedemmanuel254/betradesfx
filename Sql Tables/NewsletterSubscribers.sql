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
-- Table structure for table `NewsletterSubscribers`
--

CREATE TABLE `NewsletterSubscribers` (
  `subscriber_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscription_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `NewsletterSubscribers`
--

INSERT INTO `NewsletterSubscribers` (`subscriber_id`, `email`, `subscription_date`) VALUES
(1, 'emmanueltindi23@gmail.com', '2024-08-04 20:21:07'),
(2, 'hello@gmail', '2024-08-04 20:36:06'),
(3, 'betrades23@gmail.com', '2024-08-04 21:04:09'),
(4, 'emmanueltindi23@gmail.co', '2024-08-04 21:13:02'),
(5, 'emmanueltindi23@gmail.cok', '2024-08-04 21:13:53'),
(6, 'hellogang@gmail.com', '2024-08-04 21:23:40'),
(7, 'betrades23@gmail.comy', '2024-08-06 11:12:26'),
(8, 'emmanueltindi23@gmaitl.co', '2024-08-06 11:46:34'),
(9, 'nickymwas770@gmail.com', '2024-08-06 19:19:38'),
(10, 'vicjason296@gmail.com', '2024-08-06 19:29:27'),
(11, 'emmanueltinyudi23@gmail.co', '2024-08-06 22:50:33'),
(12, 'emmanw4ueltindi23@gmail.co', '2024-08-06 22:50:54'),
(13, 'aspengiddy@gmail.com', '2024-08-07 00:11:24'),
(14, 'gadakoto19@gmail.com', '2024-08-07 08:38:27'),
(15, 'maseseantony10520@gmail.com', '2024-08-07 18:06:40'),
(16, 'nyarikidaniel56@gmail.com', '2024-08-07 19:02:35'),
(17, 'simonnjeri86@gmail.com', '2024-08-08 11:12:45'),
(18, 'tokyokid2042@gmail.com', '2024-08-08 19:08:48'),
(19, 'emmanueltindi23@gmail.cou', '2024-08-08 23:47:15'),
(20, 'emmanueltindi23@gm5ail.cok', '2024-08-08 23:47:28'),
(21, 'emmanueltindi23@gmail.tco', '2024-08-10 19:34:59'),
(22, 'mauriceosoro700@gmail.com', '2024-08-11 04:09:05'),
(23, 'kiprotichhillary572@gmail.com', '2024-08-12 10:09:11'),
(24, 'holijahrut1773@gmail.com', '2024-08-12 11:04:32'),
(25, 'Njihia931@gmail.com', '2024-08-13 03:51:15'),
(26, 'Musyokinicholas997@gmail.com', '2024-08-13 14:19:11'),
(27, 'ochiengwycliffe330@gmail.com', '2024-08-13 14:29:38'),
(28, 'alyssakyra9@gmail.com', '2024-08-14 10:30:39'),
(29, 'rymonddennoh@gmail.com', '2024-08-14 21:21:54'),
(30, 'mbraton2021@gmail.com', '2024-08-15 12:18:41'),
(31, 'pcpraise750@gmail.com', '2024-08-18 10:35:19'),
(32, 'bellajackie3@gmail.com', '2024-08-22 03:33:53'),
(33, 'UQDNGiuQWMXCh4TEXMDttKG2C6ngxXKlKWCEUPkfNY9e084A@gh', '2024-08-22 10:49:45'),
(34, 'eddyochieng299@gmail.com', '2024-08-25 13:13:42'),
(35, 'robertsoneugene23@gmail.com', '2024-08-26 09:26:13'),
(36, 'mwaiandrey015@gmail.com', '2024-08-28 10:43:42'),
(37, 'mavelarj@gmail.com', '2024-08-28 11:47:37'),
(38, 'purieezahrah@gmail.com', '2024-08-29 16:25:41'),
(39, 'ogetoanthony483@gmail.com', '2024-08-31 14:12:27'),
(40, 'kiprotichb272@gmail.com', '2024-09-02 18:37:36'),
(41, 'melvinwerangai44@gmail.com', '2024-09-03 04:39:55'),
(42, 'charitywawira4040@gmail.com', '2024-09-06 06:13:31'),
(43, 'nyabutobony002@gmail.com', '2024-09-25 11:49:19'),
(44, 'emmanuelkiptoo9266@gmail.com', '2024-09-27 18:52:59'),
(45, 'ediochizadok03@gmail.com', '2024-10-04 11:13:27'),
(46, 'jacobabulwa7@gmail.com', '2024-10-05 11:26:33'),
(47, 'brian1937munene@gmail.com', '2024-10-06 09:05:42'),
(48, 'olalivan23@gmail.com', '2024-10-06 09:21:31'),
(49, 'emmanuelkuria40@gmail.com', '2024-10-06 09:45:46'),
(50, 'noellucyre@gmail.com', '2024-10-07 10:04:14'),
(51, 'fredricksimiyuogongo@gmail.com', '2024-10-08 11:37:59'),
(52, 'kimanzijoel447@gmail.com', '2024-12-07 13:56:07'),
(53, 'liatanu04@gmail.com', '2024-12-07 15:11:05'),
(54, 'antonymwanzia159@gmail.com', '2024-12-07 16:20:24'),
(55, 'mutukup216@gmail.com', '2024-12-07 17:20:42'),
(56, 'peterkituna3@gmail.com', '2024-12-09 12:07:03'),
(57, 'gkash039@gmail.com', '2024-12-09 13:02:47'),
(58, 'paulwilliamp35@gmail.com9', '2024-12-09 16:18:03'),
(59, 'salomekitawa27@gmail.com', '2024-12-11 04:58:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `NewsletterSubscribers`
--
ALTER TABLE `NewsletterSubscribers`
  ADD PRIMARY KEY (`subscriber_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `NewsletterSubscribers`
--
ALTER TABLE `NewsletterSubscribers`
  MODIFY `subscriber_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
