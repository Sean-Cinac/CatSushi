-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: mysql-db
-- Erstellungszeit: 12. Jun 2025 um 14:06
-- Server-Version: 9.2.0
-- PHP-Version: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Datenbank: `CatSushi`
--

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `cat`
--

CREATE TABLE `cat` (
  `catID` int NOT NULL,
  `name` varchar(32) NOT NULL,
  `catImage` varchar(32) NOT NULL,
  `baseMultiplicator` int NOT NULL,
  `multiplicator` int NOT NULL,
  `base_price` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Daten für Tabelle `cat`
--

INSERT INTO `cat` (`catID`, `name`, `catImage`, `baseMultiplicator`, `multiplicator`, `base_price`) VALUES
(1, 'Worker Cat', '', 1, 2, 100),
(2, 'Warrior Cat', '', 10, 5, 500),
(3, 'Big Cat', '', 50, 20, 10000),
(4, 'Royal Cat', '', 100, 25, 500000),
(5, 'Cat King', '', 10000, 25, 1000000);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `ownedCats`
--

CREATE TABLE `ownedCats` (
  `ownedCatID` int NOT NULL,
  `userID` int NOT NULL,
  `catID` int NOT NULL,
  `cat_level` int NOT NULL,
  `toolID` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Daten für Tabelle `ownedCats`
--

INSERT INTO `ownedCats` (`ownedCatID`, `userID`, `catID`, `cat_level`, `toolID`) VALUES
(1, 14, 1, 1, NULL),
(2, 14, 5, 1, NULL),
(3, 14, 4, 1, NULL),
(4, 14, 3, 1, NULL),
(5, 14, 4, 1, NULL),
(6, 14, 4, 1, NULL),
(7, 14, 4, 1, NULL),
(8, 14, 4, 1, NULL),
(9, 14, 4, 1, NULL),
(10, 14, 4, 1, NULL),
(11, 17, 1, 1, NULL),
(12, 17, 1, 1, NULL),
(13, 17, 1, 1, NULL),
(14, 17, 1, 1, NULL),
(15, 17, 1, 1, NULL),
(16, 17, 1, 1, NULL),
(17, 17, 1, 1, NULL),
(18, 17, 1, 1, NULL),
(19, 18, 1, 1, NULL),
(20, 17, 4, 1, NULL),
(21, 17, 3, 1, NULL),
(22, 19, 1, 1, NULL),
(23, 21, 1, 1, NULL),
(24, 21, 3, 1, NULL),
(25, 21, 4, 1, NULL),
(26, 21, 4, 1, NULL),
(27, 21, 3, 1, NULL),
(28, 23, 1, 30, NULL),
(29, 23, 4, 1, NULL),
(30, 23, 3, 1, NULL),
(31, 23, 2, 1, NULL),
(32, 24, 1, 4, 40),
(33, 24, 2, 5, 40),
(34, 24, 2, 1, 41),
(35, 24, 3, 19, 42),
(36, 25, 1, 1, NULL),
(37, 26, 1, 27, 1),
(38, 26, 2, 23, 2),
(39, 28, 1, 1, 1),
(40, 29, 1, 1, 2),
(41, 30, 1, 1, 1),
(42, 30, 2, 1, 1),
(43, 30, 3, 18, 49),
(44, 31, 1, 2, 51),
(45, 31, 2, 3, 52),
(46, 32, 1, 2, 53),
(47, 32, 1, 2, 53),
(48, 32, 1, 5, 54),
(49, 32, 4, 11, 55),
(50, 32, 3, 1, 57),
(51, 32, 3, 1, 59),
(52, 32, 3, 1, 60),
(53, 32, 3, 1, 56),
(54, 32, 1, 1, NULL),
(55, 32, 5, 15, 62),
(56, 24, 5, 8, 63),
(57, 24, 5, 1, 65),
(58, 24, 5, 1, 66),
(59, 24, 5, 1, 67),
(60, 24, 5, 1, 68),
(61, 24, 5, 15, 64),
(62, 33, 1, 2, 70),
(63, 33, 1, 1, NULL),
(64, 33, 2, 1, NULL),
(65, 33, 3, 1, 71),
(66, 37, 1, 4, NULL),
(67, 37, 2, 20, 74),
(68, 37, 3, 33, 75),
(69, 38, 1, 1, NULL),
(70, 38, 1, 1, NULL);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `ownedTools`
--

CREATE TABLE `ownedTools` (
  `ownedToolID` int NOT NULL,
  `userID` int NOT NULL,
  `toolID` int NOT NULL,
  `level` int NOT NULL,
  `catID` int DEFAULT NULL,
  `activeProduction` int DEFAULT '0',
  `ownedCatID` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Daten für Tabelle `ownedTools`
--

INSERT INTO `ownedTools` (`ownedToolID`, `userID`, `toolID`, `level`, `catID`, `activeProduction`, `ownedCatID`) VALUES
(1, 3, 2, 2, 2, 0, NULL),
(2, 7, 1, 2, 1, 0, NULL),
(3, 13, 1, 1, NULL, 0, NULL),
(4, 14, 1, 1, 5, 0, NULL),
(5, 14, 2, 1, 1, 0, NULL),
(6, 15, 1, 1, NULL, 0, NULL),
(7, 17, 1, 2, 1, 0, NULL),
(8, 18, 1, 1, 1, 0, NULL),
(9, 17, 2, 5, 1, 0, NULL),
(10, 17, 3, 1, 1, 0, NULL),
(11, 17, 4, 1, NULL, 0, NULL),
(12, 19, 1, 1, 1, 0, NULL),
(13, 21, 1, 35, 1, 0, NULL),
(14, 21, 2, 11, 3, 0, NULL),
(15, 21, 3, 7, 4, 0, NULL),
(16, 21, 4, 1, 4, 0, NULL),
(17, 21, 4, 1, 4, 0, NULL),
(18, 21, 4, 1, 4, 0, NULL),
(19, 21, 4, 1, 4, 0, NULL),
(20, 21, 4, 1, 4, 0, NULL),
(21, 21, 4, 1, 4, 0, NULL),
(22, 21, 4, 1, 4, 0, NULL),
(23, 21, 4, 1, 4, 0, NULL),
(24, 21, 4, 1, 4, 0, NULL),
(25, 21, 4, 1, 4, 0, NULL),
(26, 21, 4, 1, 4, 0, NULL),
(27, 21, 4, 1, 4, 0, NULL),
(28, 21, 4, 1, 4, 0, NULL),
(29, 21, 4, 1, 4, 0, NULL),
(30, 21, 4, 1, 4, 0, NULL),
(31, 21, 4, 1, 4, 0, NULL),
(32, 21, 4, 1, 4, 0, NULL),
(33, 21, 4, 1, 4, 0, NULL),
(34, 21, 4, 1, 4, 0, NULL),
(35, 21, 4, 1, 4, 0, NULL),
(36, 21, 4, 1, 4, 0, NULL),
(37, 21, 4, 1, 4, 0, NULL),
(38, 23, 1, 30, 1, 0, NULL),
(39, 23, 2, 1, NULL, 0, NULL),
(40, 24, 1, 5, 2, 1, 33),
(41, 24, 2, 2, 2, 1, 34),
(42, 24, 4, 3, 3, 1, 35),
(43, 25, 1, 1, 1, 0, NULL),
(44, 26, 1, 75, 1, 1, NULL),
(45, 26, 2, 29, 2, 1, NULL),
(46, 28, 1, 8, 1, 1, NULL),
(47, 28, 1, 1, NULL, 0, NULL),
(48, 29, 1, 1, NULL, 0, NULL),
(49, 30, 1, 13, 3, 0, NULL),
(50, 30, 1, 1, NULL, 0, NULL),
(51, 31, 1, 4, 1, 0, NULL),
(52, 31, 1, 5, 2, 0, NULL),
(53, 32, 1, 2, 2, 1, 47),
(54, 32, 1, 8, 1, 1, 48),
(55, 32, 5, 15, 4, 1, 49),
(56, 32, 4, 1, 3, 1, 53),
(57, 32, 4, 1, 3, 1, 50),
(58, 32, 4, 7, NULL, 0, NULL),
(59, 32, 4, 1, 3, 1, 51),
(60, 32, 4, 1, 3, 1, 52),
(61, 32, 2, 1, NULL, 0, NULL),
(62, 32, 5, 42, 5, 1, 55),
(63, 24, 5, 5, 5, 1, 56),
(64, 24, 5, 1, 5, 1, 61),
(65, 24, 5, 1, 5, 1, 57),
(66, 24, 5, 1, 5, 1, 58),
(67, 24, 5, 1, 5, 1, 59),
(68, 24, 5, 1, 5, 1, 60),
(69, 32, 2, 1, NULL, 0, NULL),
(70, 33, 1, 10, 1, 1, 62),
(71, 33, 2, 3, 3, 1, 65),
(72, 33, 1, 1, NULL, 0, NULL),
(73, 37, 1, 10, 1, 1, 66),
(74, 37, 2, 3, 2, 1, 67),
(75, 37, 3, 26, 3, 1, 68);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `sushi`
--

CREATE TABLE `sushi` (
  `sushiID` int NOT NULL,
  `name` varchar(32) NOT NULL,
  `sellingPrice` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Daten für Tabelle `sushi`
--

INSERT INTO `sushi` (`sushiID`, `name`, `sellingPrice`) VALUES
(1, 'salmon sushi', 10),
(2, 'Maki Sushi', 100),
(3, 'Temaki Sushi', 500),
(4, 'Funa Sushi', 1000),
(5, 'Inari Sushi', 5000);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `tool`
--

CREATE TABLE `tool` (
  `toolID` int NOT NULL,
  `name` varchar(32) NOT NULL,
  `sushiProduct` int NOT NULL,
  `basePrice` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Daten für Tabelle `tool`
--

INSERT INTO `tool` (`toolID`, `name`, `sushiProduct`, `basePrice`) VALUES
(1, 'Sushi Table', 1, 100),
(2, 'Maki Kit', 2, 2000),
(3, 'Cutting Board', 3, 10000),
(4, 'Sushi Kit', 4, 100000),
(5, 'Kings Kitchen', 5, 500000);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `user`
--

CREATE TABLE `user` (
  `userID` int NOT NULL,
  `username` varchar(32) NOT NULL,
  `password` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `money` int NOT NULL DEFAULT '200',
  `level` int NOT NULL DEFAULT '1',
  `sushiSold` int NOT NULL DEFAULT '0',
  `moneyMade` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Daten für Tabelle `user`
--

INSERT INTO `user` (`userID`, `username`, `password`, `money`, `level`, `sushiSold`, `moneyMade`) VALUES
(1, 'admin', '$2a$12$qf8Ajt4/TL.dWAli6VyrN.b9K9qLsMBBAwmqXVj3Q5HWCV7UNR8nO', 0, 0, 0, 0),
(2, 'sss', '$2y$10$w.SJP8CibnhZCnjRqWqCieIEdN/XhcDZEV9LO1lkYJ1hOtG4ZsRfG', 0, 0, 0, 0),
(3, 'sean', '$2y$10$FJjc1wH6vUt32Lqfb1Z0UuwcKNnjYY25Watt2/AfQzE2N06YnWN.i', 0, 0, 0, 0),
(5, 'laser', '$2y$10$d99k0pP4YZTi7/zJf.UtYORd.tlN2QnHC8.qNSxQkZaT6u0ck2eOG', 0, 0, 0, 0),
(6, 'fortnite', '$2y$10$BluAz1NiOWowFCElvCKNY.oVWOu1lO5xiSOH4/jNxvZSiImNVWWYq', 100, 1, 0, 0),
(7, 'fort', '$2y$10$m5AjYwmvg/Q5D4zTRGKj..QOCqfOntFFIcf64OarpjwXl2accTYkq', 0, 1, 0, 0),
(13, 'max', '$2y$10$d56zsrQmsKB0IVMnAivAheJf7W.23hrvqrppNIo8.srxIxdtZJ8sm', 0, 1, 0, 0),
(14, 'maxi', '$2y$10$gvpKGFzuH/cL.cmhuiPS..Z/Yx48KE/wFsEo9ZPkcmYBBw9Qz1N8y', -4395030, 1, 0, 0),
(15, 'lol', '$2y$10$SBplXodJMSV4Fx7vl80wqOqfbi7T8PWyBlSenXvVNIUztCRAJcqHy', 0, 1, 0, 0),
(16, 'test3', '$2y$10$kXefSbfRDvXLaOZ0EGOBgeSQJp6vLe70Dc49oqhZFKr6BlTIg2psi', 10000, 1, 0, 0),
(17, 'corn', '$2y$10$fmNps8BgZyvovRR8v7nqY.oIuzuoG.mAvxifeISQvLsUpL1vn7Pdu', 9396599, 1, 0, 0),
(18, 'gk', '$2y$10$.QTTBOb5EZYvnG6j2bxgPOuCXKzyrLakqlSnOfgAwgqpEKawt./pS', 260, 1, 0, 0),
(19, 'ellacatsushi', '$2y$10$hhsqxfzpICK5B16NivMNDO3/EIZZqHlOwzOxVjX4TcZ/qy4fFCdHa', 80, 1, 0, 0),
(20, 'hihhihihih', '$2y$10$S3ASvoCKSJmLTXHv.A6uz.DkwAUFN1wnX34i/f7WbtxVeJA6lK93.', 200, 1, 0, 0),
(21, 'lolLOL', '$2y$10$oae7wsNyNDeYOWNgnZIYz.5XPy03j/9SQiRwdSBZzpwlaWTv4EFP.', 8949160, 1, 671, 12514220),
(23, 'HIHI', '$2y$10$tAIpR/zVLXkf7F/ssPCrEud3X2xJi1S2HMtASxGOCm8YYARDg5xAO', 3596680, 1, 764, 4195880),
(24, 'gledi23', '$2y$10$blsSyYraBvLeTsMvwFtxD.Ch4Zw0zt0moSMPgQ415Q2qAJsvJM0fi', 297394110, 1, 658, 446525710),
(25, 'test32', '$2y$10$V9LsG.qj/o0YhHuLOhG2BO9dQs1VTa2a0iRR2fnFM6UI3XPxB5wtK', 1280, 1, 64, 1280),
(26, 'newtest', '$2y$10$rQfZtgIRGLz5ZicrPgt27OHM1lkVgm.8dyl3lho.MR2PfJM5zeIJW', 41764940, 1, 789, 43018540),
(28, 'ellaSushi', '$2y$10$kiZdkU6UcWD/LdsLrdqTMedQ5pNcy1ihMr1OifczX2s/.P/lfZIPW', 100320, 1, 677, 103220),
(29, 'test5', '$2y$10$2AHxed3OdiySFfxxZT/RFuMMHTFMSOI7ujQz9/EmiysJzznsb7hz6', 0, 1, 0, 0),
(30, 'test6', '$2y$10$xlHnfFKUbU1bpQ/oAl15huIdi.asw7oCUNUYVUk4sgdwgQor6ksia', 88828198, 1, 20, 478800),
(31, 'test7', '$2y$10$FTOtHIG7i4oepKT30LUDbuvDSk/5g/jjuau09dxIs3VLFmKg1IGdu', 243230, 1, 583, 247030),
(32, 'test8', '$2y$10$pHoV4qcZhE4fxTW7JHAmiecNNA8JixfcDMbrdlOgSA/CjIQ.EACDa', 1527728438, 1, 3186, 2147477940),
(33, 'HI', '$2y$10$88YQSg3jf0NWDl00dZ/uSui8LcFwQsNPgB3vRui/nfDRPYeWZepea', 1975970, 279, 965, 2024470),
(37, 'wert', '$2y$10$QA/4efmCjs6Ktn6B6Fes1.2phN5V73uKgt7eB9DXNmLnGUcO6wQw2', 10880968, 7, 385, 29321068),
(38, 'rich', '$2y$10$5w4yxN3d2fW/hwbixdqI.OJ6vqQR.Zx3ggh5mFE.TLmdnNoLBR0sK', 0, 1, 0, 0);

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `cat`
--
ALTER TABLE `cat`
  ADD PRIMARY KEY (`catID`);

--
-- Indizes für die Tabelle `ownedCats`
--
ALTER TABLE `ownedCats`
  ADD PRIMARY KEY (`ownedCatID`);

--
-- Indizes für die Tabelle `ownedTools`
--
ALTER TABLE `ownedTools`
  ADD PRIMARY KEY (`ownedToolID`);

--
-- Indizes für die Tabelle `sushi`
--
ALTER TABLE `sushi`
  ADD PRIMARY KEY (`sushiID`);

--
-- Indizes für die Tabelle `tool`
--
ALTER TABLE `tool`
  ADD PRIMARY KEY (`toolID`);

--
-- Indizes für die Tabelle `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userID`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `ownedCats`
--
ALTER TABLE `ownedCats`
  MODIFY `ownedCatID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT für Tabelle `ownedTools`
--
ALTER TABLE `ownedTools`
  MODIFY `ownedToolID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT für Tabelle `user`
--
ALTER TABLE `user`
  MODIFY `userID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
