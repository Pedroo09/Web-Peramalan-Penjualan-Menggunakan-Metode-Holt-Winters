-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 28, 2025 at 03:42 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `forecast_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '*00A51F3F48415C7D4E8908980D443C29C69B60C9'),
(2, 'adminn', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` int(11) NOT NULL,
  `nama_barang` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `nama_barang`) VALUES
(1, 'Gula'),
(2, 'Minyak');

-- --------------------------------------------------------

--
-- Table structure for table `penjualan`
--

CREATE TABLE `penjualan` (
  `id_penjualan` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `periode` date NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penjualan`
--

INSERT INTO `penjualan` (`id_penjualan`, `id_barang`, `periode`, `jumlah`) VALUES
(1, 1, '2023-01-01', 145),
(2, 1, '2023-02-01', 130),
(3, 1, '2023-03-01', 110),
(4, 1, '2023-04-01', 125),
(5, 1, '2023-05-01', 100),
(6, 1, '2023-06-01', 135),
(7, 1, '2023-07-01', 120),
(8, 1, '2023-08-01', 128),
(9, 1, '2023-09-01', 130),
(10, 1, '2023-10-01', 140),
(11, 1, '2023-11-01', 158),
(12, 1, '2023-12-01', 165),
(13, 1, '2024-01-01', 146),
(14, 1, '2024-02-01', 135),
(15, 1, '2024-03-01', 116),
(16, 1, '2024-04-01', 130),
(17, 1, '2024-05-01', 115),
(18, 1, '2024-06-01', 138),
(19, 1, '2024-07-01', 125),
(20, 1, '2024-08-01', 130),
(21, 1, '2024-09-01', 127),
(22, 1, '2024-10-01', 140),
(23, 1, '2024-11-01', 160),
(24, 1, '2024-12-01', 168),
(27, 2, '2023-01-01', 150),
(28, 2, '2023-02-01', 143),
(29, 2, '2023-03-01', 157),
(30, 2, '2023-04-01', 130),
(31, 2, '2023-05-01', 150),
(32, 2, '2023-06-01', 165),
(33, 2, '2023-07-01', 140),
(34, 2, '2023-08-01', 136),
(35, 2, '2023-09-01', 150),
(36, 2, '2023-10-01', 160),
(37, 2, '2023-11-01', 166),
(38, 2, '2023-12-01', 170),
(39, 2, '2024-01-01', 153),
(40, 2, '2024-02-01', 145),
(41, 2, '2024-03-01', 160),
(42, 2, '2024-04-01', 135),
(43, 2, '2024-05-01', 157),
(44, 2, '2024-06-01', 165),
(45, 2, '2024-07-01', 145),
(46, 2, '2024-08-01', 140),
(47, 2, '2024-09-01', 158),
(48, 2, '2024-10-01', 160),
(49, 2, '2024-11-01', 165),
(50, 2, '2024-12-01', 170);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id_penjualan`),
  ADD KEY `id_barang` (`id_barang`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id_penjualan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD CONSTRAINT `penjualan_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
