-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 25, 2022 at 05:56 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bkkmobile`
--

-- --------------------------------------------------------

--
-- Table structure for table `familydetail`
--

CREATE TABLE `familydetail` (
  `familyNo` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `ic` varchar(14) NOT NULL,
  `phoneNo` varchar(14) NOT NULL,
  `username` varchar(100) NOT NULL,
  `idrelation` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `membersdetail`
--

CREATE TABLE `membersdetail` (
  `username` varchar(100) NOT NULL,
  `memberName` varchar(100) NOT NULL,
  `memberIC` varchar(14) NOT NULL,
  `phoneNum` varchar(14) NOT NULL,
  `email` varchar(45) NOT NULL,
  `password` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `membersdetail`
--

INSERT INTO `membersdetail` (`username`, `memberName`, `memberIC`, `phoneNum`, `email`, `password`) VALUES
('', '', '', '', '', ''),
('may', '', '', '', '', '1234'),
('nasha', '', '', '', '', '123');

-- --------------------------------------------------------

--
-- Table structure for table `relationship`
--

CREATE TABLE `relationship` (
  `idrelation` int(11) NOT NULL,
  `relationType` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userno` int(11) NOT NULL,
  `password` varchar(45) NOT NULL,
  `username` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `familydetail`
--
ALTER TABLE `familydetail`
  ADD PRIMARY KEY (`familyNo`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `idrelation` (`idrelation`);

--
-- Indexes for table `membersdetail`
--
ALTER TABLE `membersdetail`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userno`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `familydetail`
--
ALTER TABLE `familydetail`
  MODIFY `familyNo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
