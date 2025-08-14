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
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `countrySelect` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `finalPassword` varchar(255) NOT NULL,
  `registrationdate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstName`, `lastName`, `username`, `countrySelect`, `email`, `finalPassword`, `registrationdate`) VALUES
(62, 'EMMANUEL', 'WERANGAI', 'blessedemmanuel254', 'South Africa', 'emmanueltindi23@gmail.com', '$2y$10$Q9.4ObDkmK21fZwdRf4Ra.6/GAq7e96vrPSMqLVYGpS3yplusjoWm', '2024-09-02 08:33:44'),
(2, 'Ian', 'Ndwiga ', 'Ianno', 'Kenya', 'ianndwiga90@gmail.com', '$2y$10$Ocs3fZ6zeB3Gn6v4pF7PPeQrcN9K5qGDZurpBI0fGLLbuN244gK7S', '2024-08-05 13:35:35'),
(3, 'James ', 'Obunga ', 'Jamesfx', 'Kenya', 'jamesfx383@gmail.com', '$2y$10$oxzW/W3dm5MFxuUZWVFqXumD92QCDNjmRd56OrX2o1BTOtOjmIM6a', '2024-08-06 15:10:11'),
(4, 'Nixon', 'Mwangi', 'Elpromotor ', 'Kenya', 'nickymwas770@gmail.com', '$2y$10$n9MDyFE/RkafNe2Gc9FmwOQwf2ijuLYyRcpm9crstUIjENyBnHlre', '2024-08-06 15:18:55'),
(65, 'Tyrell', 'Otis', 'Tyrell', 'Barbados', 'dtaxknown@gmail.com', '$2y$10$wPmILWeAcH1Gx4NteP46pOy7sNTXa2UGGkwrbJpoIRwVo0MlATs/y', '2024-09-05 08:40:45'),
(6, 'Aspen ', 'Gie', 'AspenGie254', 'Kenya', 'aspengiddy@gmail.com', '$2y$10$pkbdWQeyFFhGYeu9pxy2SOjedzgkaHXGNOs/WvlIJGrvTURJG1uqa', '2024-08-06 20:14:27'),
(106, 'Gad', 'Akoto', 'ManzaMusa ', 'Kenya', 'gadakoto19@gmail.com', '$2y$10$RWz.k6J2QtnZ6ETWjgwJ6OsHzFvluJhdQaTNYbOSqeWiQNYwdZUrC', '2024-12-07 12:38:28'),
(8, 'Emmanuel', 'Mwangangi', 'Emmauzishakes', 'Kenya', 'muuoe72@gmail.com', '$2y$10$FegBRkaVPDjrhosCnRxEgOXnSQUHaj6zWrJIzVKTmh6rBzRYVxGou', '2024-08-07 09:00:45'),
(9, 'Lex', 'Lee', 'Lex', 'Uganda', 'alexaine999@gmail.com', '$2y$10$Z9wutPTFHyl3qYl8Wevlle8TyuvjvlZNmcPwC.eAYrLK/Zrp5nlK2', '2024-08-07 09:29:11'),
(10, 'Antony', 'Masese', 'Livinliketonny ', 'Kenya', 'maseseantony10520@gmail.com', '$2y$10$as2vuWOig3JYsAbt43cx9.aSvGnTLc3eCl.NfC5rB9gwovaHn/RNK', '2024-08-07 14:10:55'),
(11, 'Daniel', 'Nyariki', 'Ny', 'Kenya', 'nyarikidaniel56@gmail.com', '$2y$10$JAZyThjrNjaAN013JWE3wO/TBrtDvvxVUVPhAkK5AXfYkvCA7D326', '2024-08-07 15:07:25'),
(109, 'ADEGO', 'MESHACK', 'ADEX MESA', 'Kenya', 'adegomeshack28@gmail.com', '$2y$10$HH7fAv6p8p3iEkMkaYBNKeu5cdM9LCCdkk.om2LHfzduk703l5K22', '2024-12-07 13:21:14'),
(13, 'Ivan', 'Mwangi', 'MentorIvan07', 'Kenya', 'mentorivan87@gmail.com', '$2y$10$bGWh9kIW63Pv.rhujykebueyuiJT/00IB2JpfXD7L4Mtd0fejIKEe', '2024-08-07 16:02:35'),
(14, 'Mercy', 'Njeri', 'Mwangi', 'Kenya', 'mnmwangi2009@gmail.com', '$2y$10$rOJCkHnXeDjB2Mtk2D9Tq.FUY7EM4rlvQoSaZtmzr5Jxwtz2Q7AEi', '2024-08-07 22:48:10'),
(15, 'Dennis ', 'Kariuki ', 'Karis254 ', 'Kenya', 'denniskariuki681@gmail.com', '$2y$10$hyBudmvK.L4MJPP3dL.i5e2RtOPfjX9W4a9VYCtp87Oiw.1ZEZZH6', '2024-08-08 00:59:14'),
(16, 'Ramson', 'Amakanga ', 'RamCharan', 'Kenya', 'ramsonamakanga202@gmail.com', '$2y$10$.k72NKr04K1ZLa7eQeOhZeD6cI1cqgPBMEj4v2TTylnOjxB29RHw2', '2024-08-08 06:40:12'),
(17, 'Simon ', 'Njeri', 'Sychmiano', 'Kenya', 'simonnjeri86@gmail.com', '$2y$10$kkDczBxazDRqhaXhkZkxOe0ZtAnHjkOZh9b1qjVJ3N1MSRpJMKzli', '2024-08-08 07:12:00'),
(18, 'Erick ', 'Edward', 'luodollar', 'Kenya', 'tokyokid2042@gmail.com', '$2y$10$g7I2EQ1VNyXbKHsYmw6.GO4DmAsMpV4xXdR6XV7rPmm.1evYcPPnW', '2024-08-08 15:07:58'),
(19, 'FREDRICK ', 'SIMIYU ', 'fredricksimiyuogongo', 'Kenya', 'fredricksimiyuogongo@gmail.com', '$2y$10$xFecZKjSsV4R/EBp38O7YOFLrh5myLbZS0ijxdHKb/sIF5tprzNK2', '2024-08-09 03:55:51'),
(20, 'Jeddy', 'Malish', 'Jeddymalish', 'Kenya', 'mwaumalinda@gmail.com', '$2y$10$73Ju49lIsbzJ8ydNAEGrL.iUS8K1vwXReDuSwQHccReKkF8dMdJ7G', '2024-08-10 07:45:29'),
(21, 'David', 'Njenga', 'Baby', 'Kenya', 'iamalwaysunderscore@gmail.com', '$2y$10$n6NZ0wjh4ckDDhMJy.4Dy.Wr8aK41ve3AUDd0cgPIqpKKpHK36QMe', '2024-08-10 15:36:02'),
(22, 'Maurice', 'Osoro', '@maurice24', 'Kenya', 'mauriceosoro700@gmail.com', '$2y$10$j8HQzthTxQ/.CXq7iQiLjO/PBIkjIUepcsAF.9qJlRKHjIRnZU9N6', '2024-08-11 00:08:33'),
(23, 'Julius', 'Kilungya', 'Jay', 'Kenya', 'juliusmuoki674@gmail.com', '$2y$10$VZZE41Fx25zWyRnaxRNzzePPtA.UuUGLF17eeGGfFE/6778EqHs2K', '2024-08-12 03:25:52'),
(24, 'Ruth ', 'Murunga ', 'Holijah Ruth', 'Kenya', 'holijahruth1773@gmail.com', '$2y$10$pV6/s.O9JdIp6v4iBLJmC.f5JqAfX3.nQgGfncLT99XHuY7xUkK8i', '2024-08-12 04:01:00'),
(25, 'Job', 'Kariuki ', 'Ngari', 'Kenya', 'kariukijob117@gmail.com', '$2y$10$.FKQKgpbpVLl/AM06wXeG.Tw9O4E8GS4YGGxTm1t.5fgI76NxYqZe', '2024-08-12 05:37:09'),
(26, 'Wafula', 'Wanjala', 'Wanjala', 'Kenya', 'walukhuwafula@gmail.com', '$2y$10$ka.OtzmSpnpPBC3cmRQPIuf0uaHVWTXvp.C2YCfjRQYmcyhqrRVFC', '2024-08-12 07:48:34'),
(27, 'Peter', 'Mbugua', 'Mbugua', 'Kenya', 'Njihia931@gmail.com', '$2y$10$KHEq8SQMxw7NtUDE/EPtN.ovgEysWrd.oY1UQlkIrvK0A37eZosqi', '2024-08-12 20:50:08'),
(28, 'Kennedy ', 'Macharia ', 'Ken', 'Kenya', 'kennedymacharia4@gmail.com', '$2y$10$qk2WCPLypUPGFaeTXZLEt.6MRNRGEB3i9uS6cX0g3GvaYhZsIG9ii', '2024-08-12 22:42:07'),
(29, 'Nicholas', 'Musyoki', 'Kartels', 'Kenya', 'musyokinicholas997@gmail.com', '$2y$10$Z7HZdaB0ccG.seoNIJSpQeBDZe8O0ZN3LHkWrUTCetnsxVN7lkcoa', '2024-08-13 07:17:54'),
(30, 'Mr ', 'Sniper ', 'EURUSD', 'Kenya', 'paymentsniperlord@gmail.com', '$2y$10$OTJysOK8wV5K12vORNBCduuB3MQSDQ6W8bDeTxTneNvT5DMPZkiYi', '2024-08-13 07:31:43'),
(31, ' ALLATONE ', 'Tarrants', 'Tarrants', 'Kenya', 'tarrantscrypto@gmail.com', '$2y$10$wFgf5jQ0J5.cwXh38sTFS.ReThtjd0zX53zvCAc1z6q0g.Xe0OGzG', '2024-08-13 11:42:58'),
(32, 'John', 'Mutua', 'JoniiM', 'Kenya', 'mutuakilo.com@gmail.com', '$2y$10$PDmY3dtVtTackICevlWnnOc/sNrCoi.LTkt8PDXSHhtEMhCLTmyXq', '2024-08-13 23:04:02'),
(33, 'Stephen ', 'Onyango ', 'Onyangoraj ', 'Kenya', 'onyangoraj19@gmail.com', '$2y$10$tZ4WSLtqnJrowXEN034nf.WpoxspkLzDJdfD8P8QU3uf1r8evw1xS', '2024-08-14 01:24:11'),
(34, 'ALICE', 'Kyra', 'Alyssakyra', 'Kenya', 'alyssakyra9@gmail.com', '$2y$10$T1pVp1zTgt3YTpMpHkBD1.0J/hTnSsddfl7Zu9RxpLwTmzSffoQ6y', '2024-08-14 03:29:43'),
(35, 'King', 'Ngl', 'king.ngl', 'Kenya', 'kingrobato391@gmail.com', '$2y$10$LEijqXNkKPdsWxVaeIDWC.l5syWdOc6ubU7ro4B1GSMegP0o/eKeW', '2024-08-14 11:43:07'),
(36, 'Braton ', 'Madegwa ', 'mbraton2021@gmail.com', 'Kenya', 'mbraton2021@gmail.com', '$2y$10$Cb/0qZJFG..Tf1JaIMkGMunwGWkx9N/jGiuuaxFREJGWkjN1UP67i', '2024-08-15 05:17:57'),
(37, 'Rymond ', 'Dennoh ', 'Ryvalm', 'Kenya', 'rymonddennoh@gmail.com', '$2y$10$rQcotxGf3wA.Z/.fPWpY6eFc49Bg1QFEwVeAbhnAa0RMngJZL4P9S', '2024-08-16 00:39:51'),
(38, 'Mulusa ', 'Praise', 'Mup', 'Kenya', 'mulusapraise62@gmail.com', '$2y$10$lHUOGRe2L9JrZph9H/9YFOZR5yRjshcQ1iBnW.RXT2dT.sVNAtive', '2024-08-16 03:29:43'),
(39, 'Leilah', 'Janeh', 'Leilahbesh', 'Kenya', 'jirehhasbeenmyprovider@gmail.com', '$2y$10$d37ELFeyNb3mcjCCFgdbne/bX47W1LgU2d5QVWe4S9.Xx8y7rAVJa', '2024-08-16 05:57:21'),
(40, 'Ian', 'Mwangi', 'mrbean', 'Kenya', 'mwangiian329@gmail.com', '$2y$10$Papy7I8x6aqfpnaXHi8oSOO8ZJRrutfBXUUHXrvt41uwuyZWxPog.', '2024-08-17 10:14:05'),
(41, 'Praisegod', 'Chibaya ', 'pcpraise750', 'South Africa', 'Pcpraise750@gmail.com', '$2y$10$nxoagQXImYHuU68e0PEexuhVDpeOdsWZ66dICWlDLZUgpMUtg3ANC', '2024-08-18 03:34:42'),
(42, 'TRADER ', 'ACCOUNT', 'Trader_Account', 'Kenya', '254traderfx@gmail.com', '$2y$10$bJhsMyQprqncU2AwnTwMQeF7QokSQiPoMhuyZOqyz0YCuZ8orDcaC', '2024-08-20 13:06:12'),
(43, 'bumble', 'bee', 'bumblebee', 'Kenya', 'bumblebee@gmail.com', '$2y$10$yh0wO8nHeDr/1t9PsCfene2g/Ulb/Ozjs1fMHwW.bpoG/0CR7jVTi', '2024-08-21 01:11:09'),
(44, 'Jackline', 'Onyango', 'Jackie', 'Kenya', 'bellajackie3@gmail.com', '$2y$10$tBBx4twB1t3UhQ2pYPxpH.KophXyVTaNpcc639ACoRQB.L3ARUDQa', '2024-08-21 20:37:07'),
(45, 'Ace', 'Nimz', 'Nimz', 'Kenya', 'nyambu070@gmail.com', '$2y$10$7nx6aqk408b/WErBxQFv3eCkqZIouk6Mcf6FGZXVvqW9XBos7NZHa', '2024-08-23 11:48:48'),
(46, 'Geoffry', 'Bii', 'Salgate', 'Kenya', 'kiprotichhillary572@gmail.com', '$2y$10$7m1MFFCMualQVC3ZS0dntuHWRlKTdIMRzO40gaQQC4VJfHmcoTZp2', '2024-08-23 19:48:17'),
(47, 'Brian', 'Nyahutha', 'tsutsiboy', 'Kenya', 'tsutsiboy999@gmail.com', '$2y$10$hEIRUGF0/UJCiweEp6nPEO8Ge2EJ3WkklCNCwlWs.QyuK91m8bPjm', '2024-08-24 15:48:39'),
(48, 'Eddy', 'Ochieng ', 'teddie', 'Kenya', 'eddyochieng299@gmail.com', '$2y$10$vLidK3aAWGG/4jIPYuJ5R.1gEpuwmtTANTG.hziaLk5bTGSOIGzB.', '2024-08-25 06:12:45'),
(49, 'Ephantus', 'Maingi ', 'Ephantus @24', 'Kenya', 'maingiephantus2001@gmail.com', '$2y$10$PXUBP7MOXy2vIC1iEeakzeiMo3a7u3vwR/615zIwtU8S6PxF4.rPS', '2024-08-25 06:35:30'),
(50, 'Roba', 'Werangai', 'roba', 'Kenya', 'robertsoneugene23@gmail.com', '$2y$10$mJP7JWGz6ebndpxs/lxgSO.Bu8u0ZETAkmdZe07KfoEeTdaDoyiOi', '2024-08-26 02:24:57'),
(51, 'Kevin', 'Njagi', 'forlan77', 'Kenya', 'njagikevin679@gmail.com', '$2y$10$fvd2hoAin0omapvVky0sluI2K3FXheIcaQgw1JZfXFeoPece692QC', '2024-08-26 12:09:40'),
(52, 'Andrew ', 'Mwai ', 'Akibo', 'Kenya', 'mwaiandrey015@gmail.com', '$2y$10$C7otktg.mtqA7.0OvcVv9OAlYk1JOYS.gDqoxkkuSizv8l4AsN6a2', '2024-08-28 03:43:04'),
(53, 'Ed', 'Kim', 'Ed', 'Kenya', 'eddielewisk@gmail.com', '$2y$10$e8Y4VnXok1Yctf12v2tiQu7UUqQimHYCPYLkUgLe80Ui.Yrxm628G', '2024-08-28 04:44:48'),
(54, 'Rodgers ', 'Mawira ', 'Jasonthe11', 'Kenya', 'mavelarj@gmail.com', '$2y$10$/SKY6SPLQ9z907ws.20ufO8dyexfNiyQJfQTZsvUCUJZTPlBDSRZC', '2024-08-28 04:47:04'),
(55, 'Purty', 'Simiyu', 'Zahrah', 'Kenya', 'purieezahra@gmail.com', '$2y$10$6xfZ7h.LuGAqQeC7JYAUaeAL3fE4d0vEYJ/l0Y7ihFoti9Cv.xXg.', '2024-08-29 09:27:30'),
(56, 'Bynum ', 'Nyakinyua ', 'Moon', 'Kenya', 'nyakinyuabynum@gmail.com', '$2y$10$diu3pnOAdZujeLlUQ7tyDOtn1tO96y.Qttf.gQZfL1/rk5xM.zB.S', '2024-08-30 02:27:54'),
(57, 'Rashid', 'Chiti', 'Rashidchiti', 'Kenya', 'rashidchiti2018@gmail.com', '$2y$10$90qB5Rj9KAt3bX3RL1.hEu/fBhjhcZyjGs4yUq6yOi8XQOsVxocQO', '2024-08-30 04:06:10'),
(58, 'Tumaini', 'Priston', 'tumainipristonuk', 'Kenya', 'tumainipristonuk@gmail.com', '$2y$10$hZZvDb5xL2iSYit9nPNxO.mUYrXdEPORBJTevLlL22s7IZwdD3Bw6', '2024-08-30 10:29:14'),
(59, 'Salim ', 'Said ', 'alumnicfx', 'Kenya', 'salimbinsaid2001@gmail.com', '$2y$10$4zb8ZBA1JAGdrws7k4NW1uTNyOANsitQsWfYNXGaUgGBndFcx.3dy', '2024-08-31 03:19:37'),
(60, 'Anthony', 'Ogeto', 'Omosayansi ', 'Kenya', 'ogetoanthony483@gmail.com', '$2y$10$0dgDghf5ScffT649hIqgnuiPfRyS9J700ZoS9T28qRZkwSI7OQaOu', '2024-08-31 07:11:27'),
(61, 'Malliffe', '22', 'Maliffe22', 'Kenya', 'ochiengwycliffe330@gmail.com', '$2y$10$guSUXwoSQEUrqzkpTkW0ruwWSXnP6GNEpZgUWYA39NKqJ.MFmgHoi', '2024-08-31 09:09:05'),
(63, 'Brian', 'Kiprotich', 'Lang\'at', 'Kenya', 'kiprotichb272@gmail.com', '$2y$10$MhJGSwaxYZK9TUR2T4eWhucja1dEoLofJdek.pJK54630YSfPZURm', '2024-09-02 11:36:16'),
(64, 'Adison', 'Cheruiyot', 'Adison8097', 'Kenya', 'adisoncheruiyot55@gmail.com', '$2y$10$M9q7Kwj7Aq4SSoRTK0K06eXWsy5ZW29w5FuCQBDeYzwXZl5b7epmi', '2024-09-02 14:42:51'),
(66, 'Nyamweya ', 'Ogarte ', 'Orgartenyamwes', 'Japan', 'nyamweyacartoon@gmail.com', '$2y$10$YMpwdC2jttgzLfZkE.X3ruwfctJ10zW6L9FeDd.1TbzwQO3yWDsSy', '2024-09-05 08:43:45'),
(67, 'Mercyline', 'Mirundu', 'Masi', 'Kenya', 'mercylinemirundu@gmail.com', '$2y$10$NdjrYe23bidafIpd/Xz5Le2Ewxc1iWMOoC3nHhPViZJihvsDbm5mG', '2024-09-05 15:10:10'),
(68, 'Bonface', 'Kwara', 'Boni', 'South Africa', 'bonik34@gmail.com', '$2y$10$0XzAtOR1Iwbrq2PqctZIWOom9tJ.R8LqU8/UXRRDtq7IPBE0AZdvm', '2024-09-05 15:12:21'),
(69, 'CHARITY', 'WAWIRA', 'Charityngari', 'Kenya', 'charitywawira4040@gmail.com', '$2y$10$rjuaY9/UkHjtappYkFsbc.FpLJtrH4SAsNZINi.v.BhDQw84R7e6W', '2024-09-05 23:12:41'),
(70, 'Godwin', 'Ngeno', 'Gavrino ', 'Kenya', 'godwinkngeno@gmail.com', '$2y$10$aGkeKPN7fAjw6Z8T8gwk8.M35zpjHqVzjhNyZSkh6NqwkpGEoFveq', '2024-09-08 10:27:56'),
(71, 'Christine', 'mshila', 'Jason07', 'Kenya', 'mshizopeter@gmail.com', '$2y$10$FH40RBa3Z0tc8OSy4oLVWOu2VMP1C.m6/H37tlxCX35SG0alCdJ82', '2024-09-08 10:30:10'),
(72, 'Noah', 'Kipchumba ', 'Kipchumba ', 'Kenya', 'noahkipchumba79@gmail.com', '$2y$10$5Qs0hEtwvyOFBDoWx6irLu2OruIY9Gz2AInQEefA8kpVfNKPSpIKu', '2024-09-09 16:53:36'),
(73, 'Joseph ', 'Kiarie ', 'Kenzzo', 'Kenya', 'kenzzojoseph@gmail.com', '$2y$10$pHQtDnyE9WEWuRGWu6oGK.u.LvnajEEO/irYZr/q9Rapad4OVomhu', '2024-09-10 08:29:24'),
(74, 'Cantofx', '254', 'Cantofx', 'Kenya', 'cantofx254@gmail.com', '$2y$10$751CD2vf3CUyas/B9c0HQ.sl2Y1mhILRYehjx1Du4YXkwEMQvtDnm', '2024-09-16 04:26:07'),
(75, 'JACOB', 'ABULWA', 'JacShakespear', 'Kenya', 'jacobabulwa7@gmail.com', '$2y$10$desawkdsnf3nA.hqiHCKte3Pca0MZwAwiqIHluiNbgfZTUQSuvgwa', '2024-09-20 01:23:36'),
(77, 'Emmanuel', 'Kiptoo', 'Koech', 'Kenya', 'emmanuelkiptoo9266@gmail.com', '$2y$10$6XxA8R50woQ5BhIb7i1JhubSgzWO/Gusyk60pCAoINOc6fHSjyIym', '2024-09-27 11:52:19'),
(76, 'Bonface', 'Nyabuto', 'nyabutobony002@gmail.com', 'Kenya', 'nyabutobony002@gmail.com', '$2y$10$qzYZRzG0UwiVDbwf3f.PHOywU52vtKCUOkma.Yx0qo6FHXWrSbQu2', '2024-09-25 04:47:43'),
(78, 'Clinton', 'M', 'Itsclint', 'Kenya', 'onyangoclinton205@gmail.com', '$2y$10$ysvsYU/1Az7F5AtnSsROR.DPBnSg6smDy60VUiULEhX4Qu/6Nz2CS', '2024-10-03 02:35:31'),
(79, 'Arnold', 'Otieno', 'Mkuuhillary', 'Kenya', 'arnoldhillary19@gmail.com', '$2y$10$5gmxfhEtV7AXbbh/WsBGeuraO.K5MNTNFRPFIcAlo16AHWvaN6Xh2', '2024-10-03 23:28:24'),
(80, 'perplexin ', 'Pegasus ', 'perp', 'Kenya', 'perplexin.photostudio@gmail.com', '$2y$10$eT2p87mkzC.7qTVCLaKgc.iLYrJ3iMnPGHaHEF.vXhCV6BwTYGnDK', '2024-10-04 00:32:10'),
(81, 'Zadok ', 'Edioch ', 'ediochizadok', 'Kenya', 'ediochizadok03@gmail.com', '$2y$10$asgyVsQITDCSb0mtL0Ja3.zoWn2FLBv3ZTkpgrFNGtL/95z3NL5UW', '2024-10-04 04:13:03'),
(82, 'Gerald', 'Ochieng\'', 'Gerald', 'Kenya', 'gerryochieng463@gmail.com', '$2y$10$AxIg8QdYpiuvjXkGMMliruTSJz3HFAEtBbyk9p.5utxucNTgmaAVG', '2024-10-04 07:24:31'),
(83, 'Phine', 'Akoto', 'spinning', 'Kenya', 'phinemsengeri@gmail.com', '$2y$10$3mzVXxlIFMK5RAtSHV4d5Oyl.akUWCX7Q8B4zKwSva6iWI4n.OtR2', '2024-10-05 05:48:24'),
(84, 'Augustine', 'Kyalo', 'AG', 'Kenya', 'augustinekyalo22@gmail.com', '$2y$10$vHe0A7/ZMv4ZKMMkGnV0Gehde8bjqavCHpYluWRJh3I8UGqYBnYrS', '2024-10-05 06:14:04'),
(85, 'Daniel', 'Kyalo', 'Villan ', 'Kenya', 'villanmaingi996@gmail.com', '$2y$10$50Dd3Xwr9NSKNF6YcfTiBO7V3DOKGdkg7iKJZYPkiNhuETkgqLjPy', '2024-10-05 07:12:54'),
(86, 'Brian', 'Kinyua ', 'Yobby', 'Kenya', 'brian1937munene@gmail.com', '$2y$10$Rx3XwRnxVH8iY3gu.AU5HetyFFjtVTS.DKaNPZNt5Odr4eVUnP7fS', '2024-10-06 02:04:00'),
(87, 'OLAL', 'IVAN', 'Bunkz32', 'Uganda', 'olalivan23@gmail.com', '$2y$10$ztYo3pGcnm2kSmlVYS.2TuxBnyYeCJGzszJsITtp.Z8J0l7BDoW3y', '2024-10-06 02:20:42'),
(88, 'JOSEPHAT', 'KERETO', 'Josekosen', 'Kenya', 'josekosen@gmail.com', '$2y$10$kjh4tfi7VB/WHSyrlAQFKOTfRzac9L9wvdcoxzq7gjXDHeMNn27oG', '2024-10-07 00:42:53'),
(89, 'Noel', 'Lusire', '0791899610', 'Kenya', 'noellucyre@gmail.com', '$2y$10$tAdUvo9mYLAVRryfPfWqYuxkSFUrG5foFGwaodtxNy/FU96WLoEJi', '2024-10-07 03:03:21'),
(90, 'Reuben', 'Agbeva ', 'Æenson ', 'Nigeria', 'reubenagbeva4@gmail.com', '$2y$10$ijMRS4P0ZiITfS607LNXuOP32sPLU6q9G3AO4saT.yC02gOysV5ru', '2024-10-08 03:33:19'),
(91, 'Trohan ', 'Kevin ', 'Trohan ', 'Kenya', 'theegamer21@gmail.com', '$2y$10$2WZnjIVsUWScvS93SCk9.uleB5K67x.Vfk/pmoLnyTdS3Vh3Z514S', '2024-10-09 22:41:13'),
(92, 'Cecilia ', 'Wakesho ', 'Ceciliawakeshonzeki@gmail.com ', 'Kenya', 'ceciliawakeshonzeki@gmail.com', '$2y$10$aNpxKzIP2Y5zVqU9KICEZ.UEdhb7swssarS370TSXcUg61TiPyEOq', '2024-10-09 23:00:22'),
(93, 'Jj', 'Mm', 'Jm', 'Kenya', 'chrisnkunku345@gmail.com', '$2y$10$.EaIapA5aeDyYD9qYqTrU.DpxrV0bR2KmreUs8Z2aeozPPySnDU3m', '2024-10-11 03:29:27'),
(94, 'Pascal', 'Salat', 'Pascal', 'Kenya', 'pascalsalat19@gmail.com', '$2y$10$IN8MC/Ea01f34bOaO.rbieCuIt4AWkFMBI9s0cd.CQAb7RB1v8XHO', '2024-10-11 23:15:01'),
(95, 'Faith ', 'Jepkemboi ', 'Lemmy', 'Kenya', 'faithlemmy1@gmail.com', '$2y$10$kR1g0h2Ps42uvUgRnkN9QeD/yrx8.Fc4oFIGEskjt6iH1Nu7mZQ/K', '2024-10-12 07:18:25'),
(96, 'Derrick ', 'Mwavali ', 'The African Journalist ', 'Kenya', 'derrickmwavali369@gmail.com', '$2y$10$FAFxNM8bFyry.TuFz0SxzORQ9z3ec8x7KRJaSgBZ8x25z7n9AY2By', '2024-10-13 21:10:15'),
(97, 'Paul', 'Emmanuel', 'manumpole', 'Kenya', 'manumpole36@gmail.com', '$2y$10$8WRII6R010qnuKGSKoEE7eyk3fD9SBEYS8x6WRXO/ak7QAvI.d7VG', '2024-11-21 22:36:14'),
(98, 'Shelton', 'Otwere', 'SHELTON ', 'Kenya', 'sheltonotwere1@gmail.com', '$2y$10$dErhiyrEeUtuzMHIZycA7eF2J0NtLVMD2VrY/TT9VY2XPoEs42dP2', '2024-11-23 21:42:11'),
(99, 'Felix', 'Njoroge', 'prince', 'Kenya', 'felixsimon877@gmail.com', '$2y$10$X0X5itKU9rs1qZf7rTZQleenF5TEUYUC2HBacIbRO4fZ2LvdrDwii', '2024-11-23 23:18:20'),
(100, 'Greig', 'Ndiruka', 'Malik', 'Kenya', 'obinary003@gmail.com', '$2y$10$DEHjOi1JPER8TkxP66nv6.NzViKK/cZzuOlAUqplkUzSdJaMgONza', '2024-11-28 06:26:49'),
(101, 'Arnold', 'Hillary', 'Mkuuhillaryke', 'Kenya', 'arnoldhillary55@gmail.com', '$2y$10$2xnGl3tiE2FedRZq6bqZ7uGOcTUiUO1GvDvOpnav0MfApjRb1VsbK', '2024-12-06 16:12:09'),
(102, 'Harry', 'Wanjiru', 'Harryb', 'Kenya', 'mkuuhillarybusinesses@gmail.com', '$2y$10$Eqmx1Hxjeo8zA/0yBlZ4buGcrVi7HEeERvHugP5wv352Op1n4dTLm', '2024-12-07 08:05:43'),
(103, 'Peter', 'Kilonzo ', 'MrRitch', 'Kenya', 'mutukup216@gmail.com', '$2y$10$7vGjNcc/029.NsJZyg5dqeCx4GhzblO/HBlMcsFXWe09DX.CyVvs.', '2024-12-07 11:37:26'),
(104, 'Caroline ', 'Kilonzo', 'Karoom', 'Kenya', 'c56344662@gmail.com', '$2y$10$Mtda7DvYjGki7ji5UC6m.u7xfgkU.yqREXIGWbw06Xx0HbgRTTFsi', '2024-12-07 12:19:56'),
(105, 'Magdalene', 'Ndegwa', 'Magdalene22 ', 'Kenya', 'ndegwamagdelene@gmail.com', '$2y$10$iXUQI68DfQyshjrAxMgyhu8zVCvef4m59m8xa1FZ2B4p6WWlWCF4u', '2024-12-07 12:37:02'),
(107, 'Branice', 'Imbumbuyeka ', 'Branice22 ', 'Kenya', 'brannybranice@gmail.com', '$2y$10$z0h/rJmJRnCpHX0GpzX0HuWplldAdY/q5I91FTH7d8Pg9xtEydixO', '2024-12-07 12:53:34'),
(108, 'Grace', 'Tush', 'GracyK', 'Kenya', 'gkash039@gmail.com', '$2y$10$pJjZnQy8iSgVekyN1/8etuSib4YxnTIEpgr7Prkho38qA0teDwnvO', '2024-12-07 12:58:50'),
(110, 'SHOWANA', 'BAHATI', 'Melvin44', 'Kenya', 'melvinwerangai44@gmail.com', '$2y$10$Ajd5u5RsDBG4uRTLJVpxUO15kZC6Us1SldP1oNEqZSU3V/feaOfOS', '2024-12-07 13:41:27'),
(111, 'Ayub', 'kilonzo', 'joekhimdadx', 'Kenya', 'kimanzijoel447@gmail.com', '$2y$10$YfrX02NOgYKXklxhLck1hO7k4ofC.7UoXrrg5h/sXI.SFzz3NErD6', '2024-12-07 13:55:33'),
(112, 'Lydia ', 'Mutanu ', 'Liatanu ', 'Kenya', 'liatanu04@gmail.com', '$2y$10$0D3a4AjzgzXbPcVIkgvJR.CXb9i1KjVKticrV9tGa94hMlCLO0avq', '2024-12-07 15:09:23'),
(113, 'kelvin', 'mwendwa', 'mumbi', 'Kenya', 'dhaleader@gmail.com', '$2y$10$rhrmSkPhREXf06ZjK50u6OT9d.DtS204IrZZBYvLHrykeDt14.ACm', '2024-12-07 16:08:29'),
(114, 'Anthony', 'Mwanzia', 'Anthony Mwanzia', 'Kenya', 'antonymwanzia159@gmail.com', '$2y$10$UeGczl1qPACRuEgkeupRievqUI/f/Fmg.v1nPp6kQyFRQsoBKtETq', '2024-12-07 16:09:40'),
(115, 'Phillip ', 'Sankale ', 'Nkurrunah ', 'Kenya', 'jamessadera774@gmail.com', '$2y$10$AE4jiFbAEcTNYQ3Tg9Kl5.4KrbTuqdK.vOHYMXtC/YwwKdy.4sO3u', '2024-12-07 19:15:36'),
(116, 'Periz', 'Jow', 'VERIFIEDLINK', 'Zambia', 'flossinforextrader@gmail.com', '$2y$10$Lh2qQAz59Dt/jpaBFN0aJuJtvUOzY380oysvyFWr8dqqngvjanQuG', '2024-12-07 20:38:06'),
(117, 'Paul', 'Mwangi', 'Jaali', 'Kenya', 'paulomtaalam386@gmail.com', '$2y$10$PFGnaRd7ighB6HCD9dYxp.CKVz//MjkqDPUueOc/Lcl.GQJF8sDoq', '2024-12-08 08:06:25'),
(118, 'omonya', 'billy', 'nangiro', 'Kenya', 'omonyabilly@gmail.com', '$2y$10$.pQlxrtSaBCGzEeosoxPI.V7CZNjHzQ5GjpDHbECQj7mOATEUsmWO', '2024-12-08 09:03:21'),
(119, 'Peter', 'Kituna', 'Einstein', 'Kenya', 'peterkituna3@gmail.com', '$2y$10$sbFFpNWvzy7CzeCN6kERzuAxgBJ9doNO8uBQVg9LDh0A1v/VXhFo2', '2024-12-09 12:06:09'),
(120, 'Paul', 'Wambua ', 'Ulopa', 'Kenya', 'paulwilliamp35@gmail.com', '$2y$10$AkQB8wUw6deWxAixbWq98.RU5HJmcQfBc0FbkGWELumQ0DCf0NbKu', '2024-12-09 16:17:14'),
(121, 'Salome ', 'Kitawa', 'Sally254', 'Kenya', 'salomekitawa27@gmail.com', '$2y$10$90gHkkmH1q9AaisUQDV4ze/Ek.N/Y3zOYKmn00Nb.XBgPA1m8Tgge', '2024-12-11 04:57:48'),
(122, 'Fred', 'Khamete', 'Carlymax', 'Kenya', 'iamcarl44@gmail.com', '$2y$10$pdjnYnAx3Q0H6LDpERzXR.3vwz9Hes8c4019wYHzOeptTbOvdMqaG', '2024-12-11 09:58:53'),
(123, 'Silvia', 'Silo', 'Silvia', 'Kenya', 'silosilvia87@gmail.com', '$2y$10$iXjYzH9SuOPsJcQqBDgHx.XBVmHLMUH.6vTjmo1LcLNsbMZt//I.y', '2024-12-11 10:17:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
