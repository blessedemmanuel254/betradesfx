-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2024 at 03:04 PM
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
-- Table structure for table `s_users`
--

CREATE TABLE `s_users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(255) NOT NULL,
  `country` varchar(100) DEFAULT NULL,
  `activation_status` tinyint(1) DEFAULT 0,
  `referral_count` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '{"level_1":0,"level_2":0,"level_3":0}' CHECK (json_valid(`referral_count`)),
  `additionals_balance` decimal(10,2) DEFAULT 0.00,
  `spin_balance` decimal(10,2) DEFAULT 0.00,
  `trivia_balance` decimal(10,2) DEFAULT 0.00,
  `youtube_balance` decimal(10,2) DEFAULT 0.00,
  `tiktok_balance` decimal(10,2) DEFAULT 0.00,
  `memes_balance` decimal(10,2) DEFAULT 0.00,
  `ads_balance` decimal(10,2) DEFAULT 0.00,
  `referrer_id` int(11) DEFAULT NULL,
  `referral_code` varchar(50) DEFAULT NULL,
  `spin_status` int(11) DEFAULT 1,
  `trivia_status` int(11) DEFAULT 1,
  `youtube_status` tinyint(1) DEFAULT 1,
  `tiktok_status` tinyint(1) DEFAULT 1,
  `memes_status` tinyint(1) DEFAULT 1,
  `ads_status` tinyint(1) DEFAULT 1,
  `user_password` varchar(255) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `activation_date` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `s_users`
--

INSERT INTO `s_users` (`user_id`, `username`, `phone`, `email`, `country`, `activation_status`, `referral_count`, `additionals_balance`, `spin_balance`, `trivia_balance`, `youtube_balance`, `tiktok_balance`, `memes_balance`, `ads_balance`, `referrer_id`, `referral_code`, `spin_status`, `trivia_status`, `youtube_status`, `tiktok_status`, `memes_status`, `ads_status`, `user_password`, `registration_date`, `activation_date`) VALUES
(65, 'ViDollar', '0759578630', 'ZW1tYW51ZWx0aW5kaTIzQGdtYWlsLmNvbQ==', NULL, 1, '{\"level_1\":6,\"level_2\":2,\"level_3\":4}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, '8DFE0985', 0, 0, 1, 1, 1, 1, '$2y$10$G5MqXUure06ckvt5tWJvzOL6AMg0F9309A79gkYMntgqHBHGMQEt2', '2024-12-07 08:42:35', NULL),
(66, 'test1', '0173746474', 'dGVzdDFAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, '3C40D94F', 0, 0, 1, 1, 1, 1, '$2y$10$UAInrbNO.wioGkSlJxUdH.6erI3tEuXyI.DIndlG/QX7P5iiO7d46', '2024-12-07 08:49:37', '2024-12-07 14:22:00'),
(67, 'test2', '087363637366', 'dGVzdDJAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 66, 'C44E07BF', 0, 0, 1, 1, 1, 1, '$2y$10$h7JMoTmRT.kwzYcpd8llsuKrcNq6YtOTYTp/urJxJL0VAmwqOidTS', '2024-12-07 09:13:28', '2024-12-07 14:22:03'),
(68, 'Dormmy', '0113493749', 'cnltb25kZGVubm9oQGdtYWlsLmNvbQ==', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, '5E43C2B7', 0, 0, 1, 1, 1, 1, '$2y$10$bdBMD7PB5xga9iBunSg8IuDWxWblQuYyP0UkGg94Oz0waNMim/LuG', '2024-12-07 09:14:10', '2024-12-07 11:09:06'),
(69, 'Mkuuhillary', '0798844291', 'YXJub2xkaGlsbGFyeTE5QGdtYWlsLmNvbQ==', NULL, 1, '{\"level_1\":2,\"level_2\":1,\"level_3\":1}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, '13B09E17', 0, 0, 1, 1, 1, 1, '$2y$10$BzBEYN9ndBU/Eq79e8GazuboLCyuIQGqItcaco9glnhnAzgrahJay', '2024-12-07 10:29:02', '2024-12-07 10:47:02'),
(70, 'Jackie', '+254711926894', 'YmVsbGFqYWNraWUzQGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, 'CE3AB02E', 0, 0, 1, 1, 1, 1, '$2y$10$w3jxz4KBNhp9ymgznCJwmuLxgH1uW4POh1sabVQc4Uwb.G2tHWi.2', '2024-12-07 10:50:22', NULL),
(71, 'MrRitch', '0758133579', 'bXV0dWt1cDIxNkBnbWFpbC5jb20=', NULL, 1, '{\"level_1\":6,\"level_2\":2,\"level_3\":10}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 69, '33EDC636', 0, 0, 1, 1, 1, 1, '$2y$10$kQx/2PKF/wN8hpksebEoQ.yrMXWXHNKYgq1/MZGx5fL2hT5PhGS8G', '2024-12-07 10:53:56', '2024-12-07 11:14:01'),
(72, 'JackieS', '0757126809', 'amFja2xpbmVzeWVuZ281N0BnbWFpbC5jb20=', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, '1000D45A', 0, 0, 1, 1, 1, 1, '$2y$10$BDNCIvjUzmB7l91yVNXWMe94hyR/HqBKeRv7iOoCMuKaYruZoGvCS', '2024-12-07 10:54:29', NULL),
(73, 'Magdalene22', '0757240386', 'bmRlZ3dhbWFnZGFsZW5lQGdtYWlsLmNvbQ==', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 69, 'C288D480', 0, 0, 1, 1, 1, 1, '$2y$10$g7kvXUZNfgOb1UmVH1MqA.nXDWmXhFOJWNBHyvlFqW/h3wEJadXFe', '2024-12-07 10:55:08', '2024-12-07 12:45:39'),
(74, 'Carlymax', '0793629249', 'aWFtY2FybDQ0QGdtYWlsLmNvbQ==', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 69, 'AECEABCE', 0, 0, 1, 1, 1, 1, '$2y$10$zdo8IUi/7rgbP33M51JfhuW7g78rf8s/UudCzNmf3mHaAPth88In6', '2024-12-07 10:55:09', NULL),
(75, 'Senior', '+26658954491', 'bnRoYWJpc2VuZ2JvaGxva29AZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, '6A40F08F', 0, 0, 1, 1, 1, 1, '$2y$10$3FIjO8MAhA8kePj0S7aXH.Z.CSr4woM5DZh3y8NPfZpJn67SJ0HLa', '2024-12-07 10:56:06', NULL),
(76, 'melvin44', '0112653178', 'bWVsdmlud2VyYW5nYWk0NEBnbWFpbC5jb20=', NULL, 1, '{\"level_1\":2,\"level_2\":1,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, '846EE6D3', 0, 0, 1, 1, 1, 1, '$2y$10$25D0.8UmcCik/4iSbU1L6..Vlys801t63ECInG3zSpQL//J46n8mm', '2024-12-07 10:57:23', '2024-12-07 11:21:33'),
(77, 'VERIFIEDLINK', '0796295556', 'Zmxvc3NpbmZvcmV4dHJhZGVyQGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, 'BEA9600D', 0, 0, 1, 1, 1, 1, '$2y$10$XmAS/gRzcnwYWoFqJIwbvOpNFwEt5ncckI7EPnD.rHq.MKPZWEhya', '2024-12-07 11:05:06', NULL),
(78, 'ManzaMusa', '0772395734', 'Z2FkYWtvdG8xOUBnbWFpbC5jb20=', NULL, 1, '{\"level_1\":2,\"level_2\":1,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, '89702C0C', 0, 0, 1, 1, 1, 1, '$2y$10$fF7x1.PNqyDhiJG17eas.ehFd9Xz.2EH7a6XufqhSW/pZvSWP2tsS', '2024-12-07 11:28:30', '2024-12-07 12:03:38'),
(79, 'Kipsang kirui', '0797192855', 'bXVyZ29uZ25vYWhAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, 'ED7FFAA4', 0, 0, 1, 1, 1, 1, '$2y$10$IWGO2X8x0KT3t7t05xu0p.3A/DT5kteGw72QXpLlwSYmHU4r3c0NS', '2024-12-07 11:42:33', NULL),
(80, 'Doshine', '0706724421', 'bWthZGVzaGlqMDFAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 73, '8F68E581', 0, 0, 1, 1, 1, 1, '$2y$10$XYum8eNuGRft08e.ZWrDreDlXQKex8pAb14PVTvuSDTinl0vtFdtu', '2024-12-07 12:00:04', NULL),
(81, 'Karoom', '0741769276', 'YzU2MzQ0NjYyQGdtYWlsLmNvbQ==', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 71, '8F50BFC3', 0, 0, 1, 1, 1, 1, '$2y$10$dL3wNqwKnJckw19M1iaL.uaSa/q47q.1Urr1OTQ54zF4DI9BOsTO.', '2024-12-07 12:01:20', '2024-12-07 12:43:54'),
(82, 'M.maketer', '0794278702', 'ZGF0dXJhZGFudGV6QGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 73, 'D30F0EC4', 0, 0, 1, 1, 1, 1, '$2y$10$X15HbnDv1TlvVccENMTtE.rT1qPIph7/Djjuv/egxtNBIHG6kLq9C', '2024-12-07 12:08:27', NULL),
(83, 'Joekhimdadx', '0790291673', 'a2ltYW56aWpvZWw0NDdAZ21haWwuY29t', NULL, 1, '{\"level_1\":3,\"level_2\":10,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 71, '7415576C', 0, 0, 1, 1, 1, 1, '$2y$10$ALM6WKOmVLeKhIuorA/q2OOnqaMHnNmxIf8zqSBAKwy8ait9xobYW', '2024-12-07 12:24:33', '2024-12-07 14:17:33'),
(84, 'Dreyy', '0741875277', 'bmluZ2FuaW5nYW5nYW5nYUBnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 69, '0A8C658D', 0, 0, 1, 1, 1, 1, '$2y$10$bBI8z7JVyQRF.MBOdcPQ8eUidG9Y3qii6mhHelCdSlaRLnx/Rh8Qm', '2024-12-07 12:25:56', NULL),
(85, 'pcpraise750', '0839633691', 'UGNwcmFpc2U3NTBAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, '5B94AC7F', 0, 0, 1, 1, 1, 1, '$2y$10$7.4Wsh/eV7O69eRuLLlrU.l99gb2JGDYdqMU2LFEjjAUHNTRHzzSu', '2024-12-07 12:33:51', NULL),
(86, 'Branice22', '0797667014', 'YnJhbm55YnJhbmljZUBnbWFpbC5jb20=', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 76, '9104C189', 0, 0, 1, 1, 1, 1, '$2y$10$lF4S0UpWtHi1szEjTuC5x.3O2EnznEsABvioLylQpnY9lzSiFihCe', '2024-12-07 12:39:24', '2024-12-07 13:33:42'),
(87, 'Trustg17', '+2762001968', 'UHJhaXNlZ29kY2hpYmF5YUBnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, '4DDAF1BE', 0, 0, 1, 1, 1, 1, '$2y$10$fiy8pWVNWFEyLlIaPDiZKeCen9i.3fFHxc/R1caQgS4d15aUrGMmu', '2024-12-07 12:40:29', NULL),
(88, 'GracyK', '0740955526', 'Z2thc2gwMzlAZ21haWwuY29t', NULL, 1, '{\"level_1\":1,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 76, '00E14E5D', 0, 0, 1, 1, 1, 1, '$2y$10$RSHM1dA/7ruPpufEwqKLVOZE9AwtAQmLuLk/Ne0Yz32t1E.epj8Fi', '2024-12-07 12:45:15', '2024-12-07 13:35:25'),
(89, 'Malik23', '0796000385', 'b2JpbmFyeTAwM0BnbWFpbC5jb20=', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, '4F3D17BC', 0, 0, 1, 1, 1, 1, '$2y$10$Ssp5V/Y6rjFprG0iaAxvz.scT.os78LgJaz8fvd8HNB19ETfepGwS', '2024-12-07 12:49:34', '2024-12-07 13:01:54'),
(90, 'Africana', '0722760912', 'amVsYWphbmV0QGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 73, '2A3134EE', 0, 0, 1, 1, 1, 1, '$2y$10$niEToxiw4vuDymgKq/YYyuKyXbSj/v6x015yO16lzGSOim4l2qB9S', '2024-12-07 12:54:46', NULL),
(91, 'Jaali', '0112399468', 'cGF1bG9tdGFhbGFtMzg2QGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 76, 'B5386EED', 0, 0, 1, 1, 1, 1, '$2y$10$vfilIvLGmjSS5y2eGe.Gn.QYYq6dw1vst2/AyYnYURiSoQOWbqxDW', '2024-12-07 13:11:26', NULL),
(92, 'ADEX MESA', '0792517062', 'YWRlZ29tZXNoYWNrMjhAZ21haWwuY29t', NULL, 1, '{\"level_1\":1,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 78, '7768D51B', 0, 0, 1, 1, 1, 1, '$2y$10$JG93Z3ANjdQfF8sN1xPeQe3ktFd8sh4sZ62PLfQbjrdAER/B5CwrW', '2024-12-07 13:11:50', '2024-12-07 13:35:14'),
(93, 'Ruach', '0787968589', 'cGhlYmlhbnJvbmFsZEBnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, '0239D600', 0, 0, 1, 1, 1, 1, '$2y$10$GHZZL14lSwXR/pSuZKLwauz7SJgkwHeU.kBYAEk2TfUS9U8Op.piy', '2024-12-07 13:27:36', NULL),
(94, 'Egaya', '0701014807', 'Y2hyaXN0bGlrZXBoZWJpYW4xQGdtYWlsLmNvbg==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, 'F8DE31A9', 0, 0, 1, 1, 1, 1, '$2y$10$r0yl.TgQX.cooMfxM816QOzOm9OAw/KuJOYFRGZFN1B.VNQaQ3Xp6', '2024-12-07 13:29:54', NULL),
(95, 'praisegod17', '+27839633691', 'cHJhaXNlYzE1MUBnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'CB7772CC', 0, 0, 1, 1, 1, 1, '$2y$10$nes.4EPFUPL8AHOWQGYj.eARD6mkq/0jM37wgTxArjvZtQ5OBB91K', '2024-12-07 13:39:23', NULL),
(96, 'kennmut', '0113379562', 'a2Vubm11dHVrdTY5QGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 73, '67E7B44E', 0, 0, 1, 1, 1, 1, '$2y$10$sbJreLlkSaxecIp6HW.Q1ur/biNqkqTEsh2jgSJjyUJ/Mao9MMjGG', '2024-12-07 13:54:46', NULL),
(97, 'Luckyking', '0112904943', 'bGs1MDQzOTAwQGdtYWlsLmNvbQ==', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 71, '1545CD89', 0, 0, 1, 1, 1, 1, '$2y$10$1PoZIHNthu2QuNWEWqO/E.fnGtofFyRyzmK6kOUeLKnUyywN19s92', '2024-12-07 14:10:54', '2024-12-08 07:08:38'),
(98, 'test4', '087363656379', 'dGVzdDRAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, 'D7F4BE29', 0, 0, 1, 1, 1, 1, '$2y$10$Q3kBoJZRPTizK2tjBnLl2eJZhB8S1oLZvsF8wOgpINzsf0XUKgdjC', '2024-12-07 14:23:52', '2024-12-07 14:24:30'),
(99, 'Joyce', '0702682513', 'am95Y2VuZ2lnZTM1QGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'D0194E1F', 0, 0, 1, 1, 1, 1, '$2y$10$ierUbmHaMbCK6uSGCgk48OQvMK3X9UnYOgemWJIJJdXv4qNk39M8W', '2024-12-07 14:28:37', NULL),
(100, 'Liatanu', '0712931327', 'bGlhdGFudTA0QGdtYWlsLmNvbQ==', NULL, 1, '{\"level_1\":10,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 83, '59B7FC52', 0, 0, 1, 1, 1, 1, '$2y$10$FKIvE9OnWmxiKbYZSRgdDe8MgPyJqlrkpuVlBNddgQkMCH9V9k2J.', '2024-12-07 14:47:34', '2024-12-07 14:59:33'),
(101, 'test5', '08737474896', 'dGVzdDVAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, '956CE118', 0, 0, 1, 1, 1, 1, '$2y$10$nPT8b.Ss1phl/qzw1fdo3u68Y2rv5mErkUYrWRMIyxohq06R7VF8m', '2024-12-07 14:52:45', NULL),
(102, 'Anthony mwanzia', '0745364618', 'YW50b255bXdhbnppYTE1OUBnbWFpbC5jb20=', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 71, '2274A23F', 0, 0, 1, 1, 1, 1, '$2y$10$op/P6yXjv8EG2F4MCjK8nu.yKjvE3Ev3sqm.dVjxCg.6q2I4m/Jue', '2024-12-07 15:33:32', '2024-12-07 18:05:24'),
(103, 'kelvin mumbi', '0748801221', 'ZGhhbGVhZGVyQDI3Z21haWwuY29t', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, '68D79BE8', 0, 0, 1, 1, 1, 1, '$2y$10$fBnS3MzniSxwbN5P0lJHDeKC5I1fSewmk61/WACvlZcG1QEHAPME6', '2024-12-07 15:42:30', '2024-12-08 06:59:20'),
(104, 'Brivo', '0798180203', 'c211cmZ5a2VlZEBnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 68, '4A15F16F', 0, 0, 1, 1, 1, 1, '$2y$10$HmKbYG9M2PY9ickhPe5/weZ97P1BRUVuLEpDkoygUTM/cSRmC9vqq', '2024-12-07 16:50:18', NULL),
(105, 'Keepkemoi', '0791046512', 'bmlja2JldHQ4MjRAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, '3A78206F', 0, 0, 1, 1, 1, 1, '$2y$10$oipA4afftokZILT3BxXLpOcwC/Ia82LwyitkGhl6sy2GTvptzHhES', '2024-12-07 18:35:57', NULL),
(107, 'Jaymo', '0740155197', 'amFtZXNzYWRlcmE3NzRAZ21haWwuY29t', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, '8362D1CA', 0, 0, 1, 1, 1, 1, '$2y$10$PUWX8FGLSBQ0AoAyJd6wou8Q/LJNZWCywE7pBddR0q4FEnXh4uxbe', '2024-12-07 19:11:30', '2024-12-07 19:17:34'),
(108, 'Timothy kioko', '0758285606', 'bnlhbWFpdGltb3RoeTI0QGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, '92DDA1E8', 0, 0, 1, 1, 1, 1, '$2y$10$S.sLTcM.dIDtp1swukwZn.wD9rNy0kbfarYlm2GAoxjFIQj8omhJq', '2024-12-07 19:12:58', NULL),
(109, 'Tarrants', '0714366440', 'dGFycmFudHNrZUBnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, '6B741D2C', 0, 0, 1, 1, 1, 1, '$2y$10$xtNDbjm7UGjzwCT.E8rPS.KufjQTjJoCDodvVUZ6iVcJsXEqCqAme', '2024-12-07 19:38:28', NULL),
(110, 'William', '0706108837', 'YnJhbm55d2lsbGlhbTFAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 92, '9456D031', 0, 0, 1, 1, 1, 1, '$2y$10$41SN21tZcAM2Lh5olrPayeFstQcDo24cgapxLpE1S9hpQN1whwHAm', '2024-12-07 19:57:40', NULL),
(111, 'omonya billy', '0742324824', 'b21vbnlhYmlsbHlAZ21haWwuY29t', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 92, '780E39E1', 0, 0, 1, 1, 1, 1, '$2y$10$u0uIi097qfalbB2SmYodtOVQhDD4T9MK70Fr65u6kQLw3uIxdUBoG', '2024-12-07 20:13:14', '2024-12-08 09:18:04'),
(112, 'Sharon bwari', '0745257787', 'c2hhcm9uYndhcmk3NEBnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 78, 'FE72A539', 0, 0, 1, 1, 1, 1, '$2y$10$5rgem9OytXJXHIzu6JXAieyew0sbSfCOSA./zMKzQbpAIC6iZwUkS', '2024-12-08 07:38:52', NULL),
(113, 'kiloko51', '0757391336', 'c2FtbXljaGFyaXR5NDU2QGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 102, 'AC19B8BF', 0, 0, 1, 1, 1, 1, '$2y$10$3mEa6g4eu3bCWD7til3xhe2SJzFoXmSc8vC25wSv5CjcUE43K16NC', '2024-12-08 08:46:12', NULL),
(114, 'Keranta', '0729732941', 'ZmFpdGhrZXJ1Ym83MjRAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 73, '5EEDD0C4', 0, 0, 1, 1, 1, 1, '$2y$10$9y3h3t4UWIWo4fWfbob3De4VPxDLhUmvQoap.l6iWODdNmkq58jXe', '2024-12-08 11:19:28', NULL),
(115, 'Kerubo12', '0729230451', 'c3RlbGxhaGt3YW1ib2thMDAzQGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 73, '9EB32D29', 0, 0, 1, 1, 1, 1, '$2y$10$ZyKHJ0BikfrYv6qT96TQROsChgJRW6YG08n5c2ij3RbqgROywqaO2', '2024-12-08 11:21:54', NULL),
(116, 'Tesskim', '0708442105', 'bXVtYmlraW1hbmk1NjlAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 78, '8418EACA', 0, 0, 1, 1, 1, 1, '$2y$10$wywS93gjqKcft1MTfEyynuovno3pjMdeQXEZGIO/HKvkbwuwcGzGy', '2024-12-08 11:44:37', NULL),
(117, 'Kim jeremy', '0769599517', 'amVyZW1pYWhtdW1vNjVAZ21haWwuY29t', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 83, '9BA2B24C', 0, 0, 1, 1, 1, 1, '$2y$10$/o27DFIugnl.C9Mmo.iE0OP/Q0yYAZOPdjM85t4q5HGmYgaTV0EfC', '2024-12-08 17:20:23', NULL),
(118, 'Atomic', '0793924102', 'bXVsd2FkYW5pZWw3M0BnbWFpbC5jb20=', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 71, 'B4A3306D', 0, 0, 1, 1, 1, 1, '$2y$10$eK8sMQXZlzGR/.RRB0FgVuh7WQAn6kxc7sSWQJhCT3m1SSYdndTZO', '2024-12-08 19:58:58', NULL),
(119, 'Fredrick', '0110844932', 'd2Fuam9oaWZyZWQ3QGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 73, '4969299B', 0, 0, 1, 1, 1, 1, '$2y$10$yKDB7vv9PdX2ZkAP6OqW/uS8CdkdBXo8AHTM6Jv8sGvaLiOKDc1UK', '2024-12-08 20:22:33', NULL),
(120, 'bontez', '0702991051', 'Ym9ubnltdWluZGVtdWluZGUyMUBnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 102, '0A44C7CD', 0, 0, 1, 1, 1, 1, '$2y$10$yYqbo591muKM2JdA6BhyyO7HjAtN92CrUwVJC/PcX6fElIvyzv16i', '2024-12-08 20:37:40', NULL),
(121, 'Einstein', '0740384966', 'cGV0ZXJraXR1bmEzQGdtYWlsLmNvbQ==', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 83, '093D8FAD', 0, 0, 1, 1, 1, 1, '$2y$10$Pxz8.msQR6uGquBOR8u6ruCpOYXTr6TvPgNhnStDfXlo/brZdzqo6', '2024-12-09 06:28:10', NULL),
(122, 'Peter Matingi', '0724342885', 'cGV0ZXJtYXRpbmdpOUBnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 88, 'F36C0025', 0, 0, 1, 1, 1, 1, '$2y$10$HuPCyPlRtVTYz3o/H6MEJeTelduzHXdwGrbkfm6VTifsBrqDflMF6', '2024-12-09 07:34:17', NULL),
(123, 'silosilvia87@gmail.com', '0718020995', 'c2lsb3NpbHZpYTg3QGdtYWlsLmNvbQ==', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 88, '87F59219', 0, 0, 1, 1, 1, 1, '$2y$10$U2u9b6DTIRHhp0hVEAzes.2kDeQp8CCLWQic4QxOsw5oDHDI7CPSO', '2024-12-09 07:35:13', NULL),
(124, 'Mutembei', '0799680825', 'bXV0ZW1iZWlsaW51czk5QGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 76, 'EEF46619', 0, 0, 1, 1, 1, 1, '$2y$10$V0MfgWdvyW6vyXdK7R4pIuAYOoVKNEVxrCMyxZCDYfXxsG2IJ6vN6', '2024-12-09 07:51:49', NULL),
(125, 'Mutheu cerella', '0723466510', 'amFuZW5kdWt1NzhAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, 'C99D51FE', 0, 0, 1, 1, 1, 1, '$2y$10$PHXlhBPdEVh0mS1PW0X6CuEkJrFlx24QLCjESTAcfbKmQ1h63IfDK', '2024-12-09 09:49:47', NULL),
(126, 'Bonny', '0715056510', 'bnlhYnV0b2JvbnkwMDJAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 65, 'CFAE7739', 0, 0, 1, 1, 1, 1, '$2y$10$fq7THm4x1PHIbDfRVEx.GuUV2TusDfpiV14tt1pn3X4AMFvrjulUG', '2024-12-09 09:56:18', NULL),
(127, 'juniorkyalo', '0793903370', 'a3lhbG9qdW5pb3IxMjA4QGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 103, '9351C86C', 0, 0, 1, 1, 1, 1, '$2y$10$j/xMTVo2tAdxKqtrk3Pl4uYRiQlREBqFitUktq/M8EqX1HAmn4vVW', '2024-12-09 09:57:01', NULL),
(128, 'Alii', '0794147409', 'c2FuYWxpemlhbm9AZ21haWwuY29t', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, '5A827C4A', 0, 0, 1, 1, 1, 1, '$2y$10$.momhaRX4j0lGiJR3tlJdu1/cBRLcquF/uuS4qV1ipQlH6BU05Mca', '2024-12-09 10:25:38', NULL),
(129, 'Daisy naville', '0705921283', 'bW1ib2dhZGFpc3k2NUBtYWlsLmNpbQ==', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, '326D21B3', 0, 0, 1, 1, 1, 1, '$2y$10$XaQ5ZWQZQq36uqQcSKFDVOJ6ZA002CY7n/483Zbaqp.PShX3n02pu', '2024-12-09 10:27:36', NULL),
(130, 'Alexees NZM', '0748608661', 'QWxleGVlc05aTUA2MTY5LmdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, '4F8A8F92', 0, 0, 1, 1, 1, 1, '$2y$10$CyGuUaAZMIfrvKH41GmL.uYA6yh9bUaC/OYtSoaG5qq9F4XWDcikq', '2024-12-09 15:55:56', NULL),
(131, 'Paul', '0795159813', 'cGF1bHdpbGxpYW1wMzVAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, '9FDB8AE2', 0, 0, 1, 1, 1, 1, '$2y$10$7UoQNFc1lFYgkpAdp1.coO8.IepCIshn4423PayLU19s8vwOXQM4C', '2024-12-09 16:20:24', NULL),
(132, 'Johnes', '0731919407', 'am9obmVzYmFidUBnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, '5D881BFF', 0, 0, 1, 1, 1, 1, '$2y$10$9Gdv96JHRmfVRYtoSO3WL.vJwJPWvPLYj3Wg.TLrw7Gf4iF416Opa', '2024-12-09 16:22:48', NULL),
(133, 'Edna Joseph', '0706903705', 'am9zZXBoZWRuYTQyOEBnbWFpbC5jb20=', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, '0501672C', 0, 0, 1, 1, 1, 1, '$2y$10$ATIMib9ldkSMah8l.nsBJebGbOuxxItPTjjpDs1DnS0yq6eepwWvK', '2024-12-09 16:41:49', NULL),
(134, 'Shylock Daniel', '0797609157', 'c2h5bG9ja290YW9kYW5pZWxAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 68, 'C6F5F09F', 0, 0, 1, 1, 1, 1, '$2y$10$HfXjg8fRQlJU1uunoHZXyOZ/.HRbABYzmtNIXVYtSbo5otTBcf3Ki', '2024-12-09 19:17:06', NULL),
(135, 'Evans mutio', '0798825002', 'ZXZhbnNkZWZsYXh5NUBnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, 'CA8193AA', 0, 0, 1, 1, 1, 1, '$2y$10$RriKHobKCzvba6Rap2y5SOuKQGUybVyZAUeeTzguF.uj06.VQ/iyW', '2024-12-09 19:33:38', NULL),
(136, 'Ogendi01', '0111373402', 'ZmFuY3lqb2FuMjJAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 69, '7EE54A68', 0, 0, 1, 1, 1, 1, '$2y$10$87EzFjTD/9No7rZEHBaFne7ZN.XADrOeicyhIwHGSNxsoeLA4yD1.', '2024-12-10 07:41:33', NULL),
(137, 'Lindi', '0708225783', 'bGluZGFod2VrZXNhMjBAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 69, 'C540525F', 0, 0, 1, 1, 1, 1, '$2y$10$QF/T2K3UsjMvGtLv7VZ8xuhQATfx28raJ6M1i34xkL1ynwYtvyYGK', '2024-12-10 07:41:37', NULL),
(138, 'Abongo Leakey', '0790558602', 'bGVha2V5b3RpZW5vQG91dGxvb2suY29t', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, 'E2B1D460', 0, 0, 1, 1, 1, 1, '$2y$10$AabEGLSVA8mG5hft3xWwv.TP0GSwc2gtAbdSCSv9inVwcOlqIEUBq', '2024-12-10 12:11:57', NULL),
(139, 'Hadassah', '0728316404', 'bXV0YW51ZXN0aGVyNDA3QGdtYWlsLmNvbQ==', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, '8C2F5E0E', 0, 0, 1, 1, 1, 1, '$2y$10$pTaZTn57FUdonM36BfqzdO8gpY9/4GiFAdMYUMgPQ1PgdE79s9Nme', '2024-12-10 12:46:10', NULL),
(140, 'Tindaa', '0112924283', 'am11dGluZGEzOTZAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, '38209337', 0, 0, 1, 1, 1, 1, '$2y$10$MhyQ/QBSgNKNPn0hc/YHO.CvbOX/5Mt7Vh71U9B68B2o3czNhifhK', '2024-12-10 13:02:34', NULL),
(141, 'Kanana', '0742021095', 'Zm11bmFuaWU0M0BnbWFpbC5jb20=', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, 'A260EEF3', 0, 0, 1, 1, 1, 1, '$2y$10$NsCXMaRO9mzHR.dRPLmUOOVSTCHZppyYulwYte72oWTJpXBMHFq5S', '2024-12-10 13:38:26', NULL),
(142, 'Edna', '0741182637', 'ZWRuYW1vc2VAMjJnbWFpbC5jb20=', NULL, 1, '{\"level_1\":1,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 78, '1430D44F', 0, 0, 1, 1, 1, 1, '$2y$10$lUmxMugP4yJ3i4swTdEQ8eByZr3Su8o8hCFHkW3Nq3REsXDfKenAu', '2024-12-10 14:31:27', NULL),
(143, 'Catezawadi', '0111886251', 'd2FuemFtYXJ5NDAyQGdtYWlsLmNvbQ==', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, '9B78F971', 0, 0, 1, 1, 1, 1, '$2y$10$c9y93kELtVA5UfoH2DGyoO7kXprRXbUIwGnPyYq7QLdj8dGVc2yZO', '2024-12-10 15:34:28', NULL),
(144, 'Sheiy1', '0700219559', 'Z2VuZXJhbGNoZWdnbHRkQGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 73, '0BD2955F', 0, 0, 1, 1, 1, 1, '$2y$10$iHu0Cc6WU7Az8q0WMlyu9eKnFJlAPcRUvBGWt7PqFfwuZNA908pdu', '2024-12-10 16:12:27', NULL),
(145, 'Mozcaz', '0729223343', 'bW96bGF6OTdAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 69, '6854884F', 0, 0, 1, 1, 1, 1, '$2y$10$VYGHU9N6ocD/W2R4.D0bIeJfb/kyTDPi1IPFu6e2K7a.toP4Gcabi', '2024-12-10 18:05:59', NULL),
(146, 'Alphax', '0799485350', 'YWxwaGF4bmljazBAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, '7BC7790C', 0, 0, 1, 1, 1, 1, '$2y$10$5kVfOljXdN6BafmaHL.n9eGwd63Aeoezt6UH70xBnGHZetrW/c6ha', '2024-12-10 18:16:01', NULL),
(147, 'Sally254', '0111203617', 'c2Fsb21la2l0YXdhMjdAZ21haWwuY29t', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, 'EDAC8A58', 0, 0, 1, 1, 1, 1, '$2y$10$JfD8nZFf1vFiiS.IJiJuSOSdv63C3r0Xqr9.seYCNIo6OYqjIrVnu', '2024-12-10 18:26:47', NULL),
(148, 'rgcarder', '08142879096', 'bW9zY2hpbm9wb3VuZHM5QGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, '1051883C', 0, 0, 1, 1, 1, 1, '$2y$10$rOIJJZMx.PB.U1kHhrq.WeLc1CwgEDoV8/W4VGU4pCwZ4Cse8J70u', '2024-12-10 18:53:10', NULL),
(149, 'ammyann', '0790639392', 'YW1pdGlyZWFubmlyaXRhQG1haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 83, 'F582C049', 0, 0, 1, 1, 1, 1, '$2y$10$wUkwktIw/FmNmPxvIX81TuAV/GdkU92GSoAogC5O2/gGaWY4vur5O', '2024-12-10 19:54:38', NULL),
(150, 'Derah', '09024609089', 'bmthYWNoaWRlcmFyYWNoZWFsQGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 69, 'B718C449', 0, 0, 1, 1, 1, 1, '$2y$10$yzlFYGnhBr6qB9ufP0HKW.tyVSOx0uwsP4/y977adNUMZ32j.HmzG', '2024-12-10 20:25:15', NULL),
(151, 'Rico254', '0799443670', 'am9zZXBodnVuZGkzNUBnbWFpbC5jb20=', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 71, 'E580E983', 1, 1, 1, 1, 1, 1, '$2y$10$mzvlTMzzun/XSlUO/WRbnezm36ikb.cPdVfjTW4eCsGoHfWvzIq06', '2024-12-11 04:06:41', NULL),
(152, 'Sharleen', '0791361155', 'c2hhenp5bXV0ZXNoMzlAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 141, 'BAE4D684', 1, 1, 1, 1, 1, 1, '$2y$10$rKlPAbDe4eER.1qUXpchqOzFoF1axFTrm1.gC/ruabZHONUkQktLy', '2024-12-11 05:46:10', NULL),
(153, 'Loreen', '0717440316', 'bGF1cmluZXdhbmppa3U0NkBnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, '284A92F4', 1, 1, 1, 1, 1, 1, '$2y$10$GuAWMbu94LnmiwKYB5SEdujdaOgzHYpfWROJxxP/zdF1BNz43wUHm', '2024-12-11 06:16:43', NULL),
(154, 'sky254', '0740809580', 'c2Fva2VzaGFyb245NUBnbWFpbC5jb20=', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, 'A45A602A', 1, 1, 1, 1, 1, 1, '$2y$10$J3iNDQGR0uNWBocwkkB8guD7XMW9pWp2/6ahSuwqxauA2ARCyDazC', '2024-12-11 07:06:17', NULL),
(155, 'Sam01', '0746592839', 'bHVjeW11dGhldTI4N0BnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, 'B2BD1985', 1, 1, 1, 1, 1, 1, '$2y$10$8yaU0RCBzzv9WIYiiFgGq.pGlauuzsiL83vnAcBOOR.6Tr5fjqdQm', '2024-12-11 08:29:50', NULL),
(156, 'joan wambui', '0794362871', 'am9hbndhbWJ1MDIzQGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 73, 'DC500A96', 1, 1, 1, 1, 1, 1, '$2y$10$7IZjn8BoktL6.3BTAJbS7eiV0D3.X1HkwSgbn7BrtTybTz/7OV.8.', '2024-12-11 08:47:45', NULL),
(157, 'sasha_45', '0797066971', 'ZXc5NDQ1MzQ5QGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, '47C4A2AF', 1, 1, 1, 1, 1, 1, '$2y$10$hI/fNt5wmh5yfhuPgIMDsuLQfueNVcC96kGGrvhQXRSDtW21OFimC', '2024-12-11 08:50:18', NULL),
(158, 'Kaleah26', '0746078778', 'b21hZWxlYWg5MEBnbWFpbC5jb20=', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 142, '3D3714F8', 1, 1, 1, 1, 1, 1, '$2y$10$bMlIlp0Wt33t8FGQXyRq3e13QuKrUE/vfU48HIHxReHDdF8wUv2gG', '2024-12-11 09:15:14', NULL),
(159, 'Dr. Alexcianer', '0768352391', 'cHJpbmNlc21lcmxpbmVAZ21haWwuY29t', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 73, '8E79AE6C', 1, 1, 1, 1, 1, 1, '$2y$10$xG0.05YTdhNxuC16lU4ipetY2Ujd/QRUm8pDs9DLdZp3sffFxQkUW', '2024-12-11 09:21:17', NULL),
(160, 'sameer', '0768267703', 'd2FuamlydXNhbWFudGhhNjNAZ21haWwuY29t', NULL, 1, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, '01B29BE3', 1, 1, 1, 1, 1, 1, '$2y$10$6MHtD1VEJ4GJo53yGQp4ku57NMLuBSlCgloGc99XdmgO601qUGp6O', '2024-12-11 10:02:21', NULL),
(161, 'Inetvony', '0727877952', 'aW5ldHZvbnk3QGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100, '2C24DE45', 1, 1, 1, 1, 1, 1, '$2y$10$7OwVnQG7HnhGR74l6URiL..s4xo2OSyhaWigUz4aG0d/k2jliOvnG', '2024-12-11 10:15:40', NULL),
(162, 'Cate', '0793685482', 'bmdhbmdhY2F0aHlseW5lQGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 69, '7EBA5B20', 1, 1, 1, 1, 1, 1, '$2y$10$wIZd9e2IXBq/PF8r2xJFiOVPZAmv7mHw2kdbFGZpATvj.n7Cn0G7.', '2024-12-11 10:47:05', NULL),
(163, 'Waren Asihila', '0757016457', 'd2FyZW5wZW1iZUBnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 74, '803ECF2E', 1, 1, 1, 1, 1, 1, '$2y$10$yGyaBVg3Gbe20g5FpQFe9.idbutyKISjXuVNa4ZZyif.5DUTSYs5.', '2024-12-11 10:47:59', NULL),
(164, 'Eugene', '0114960928', 'ZXVnZW5lb255YW5nbzA2MEBnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 88, '0C650EF8', 1, 1, 1, 1, 1, 1, '$2y$10$2sewTV39SX7SfFhejhw32u5GPyaUVAlhIaO9QY.5n9ELQ9.F/xSvC', '2024-12-11 11:24:47', NULL),
(165, 'Seth', '0746876930', 'c2V0aGJhY2t1cDE3QGdtYWlsLmNvbQ==', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, 'B99E3F35', 1, 1, 1, 1, 1, 1, '$2y$10$Toi0PSxz1F5UzZaydyjoxeJJYD/IKRcdkmqZ5jbQ14Q3ZV3Qw8RhG', '2024-12-11 13:32:39', NULL),
(166, 'Teekei', '0757057149', 'd3d3LmRqdG9uaXR3Y0BnbWFpbC5jb20=', NULL, 0, '{\"level_1\":0,\"level_2\":0,\"level_3\":0}', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 74, 'EFAA4264', 1, 1, 1, 1, 1, 1, '$2y$10$PNtPvjXz.goTgjIcdEfBw.ReDiQ8sCLm3W4GLr4fT63ArjE3yp.Ka', '2024-12-11 13:44:55', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `s_users`
--
ALTER TABLE `s_users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `referral_code` (`referral_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `s_users`
--
ALTER TABLE `s_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=167;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
