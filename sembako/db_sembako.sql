-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 15, 2026 at 03:07 AM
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
-- Database: `db_sembako`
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
(1, 'admin', '482c811da5d5b4bc6d497ffa98491e38');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `kategori`, `harga`, `stok`) VALUES
(1, 'Beras Pandan Wangi 5kg', 'Beras', 65000, 50),
(2, 'Beras IR64 5kg', 'Beras', 58000, 40),
(3, 'Minyak Goreng Bimoli 2L', 'Minyak Goreng', 38000, 21),
(4, 'Minyak Goreng Curah 1L', 'Minyak Goreng', 16000, 80),
(5, 'Telur Ayam Ras 1kg', 'Telur', 28000, 77),
(6, 'Telur Ayam Kampung 1kg', 'Telur', 45000, 30),
(7, 'Mie Instan Indomie Goreng', 'Mie Instan', 3000, 200),
(8, 'Mie Instan Sedaap Kuah', 'Mie Instan', 2800, 180),
(9, 'Gula Pasir 1kg', 'Gula', 16000, 90),
(10, 'Gula Merah 500gr', 'Gula', 12000, 45),
(11, 'Teh Celup Sariwangi (isi 25)', 'Teh', 9000, 70),
(12, 'Teh Tubruk 250gr', 'Teh', 11000, 55),
(13, 'Roti Gabin Khong Guan 300gr', 'Roti Gabin', 15000, 65),
(14, 'Roti Gabin Regal 300gr', 'Roti Gabin', 14000, 60),
(15, 'beras pandan wangi 5kg', 'beras', 65, 54),
(16, 'beras pandan wangi 5kg', 'beras', 65, 45);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  `nama_pembeli` varchar(100) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `tanggal`, `nama_pembeli`, `id_produk`, `jumlah`, `total_harga`) VALUES
(1, '2026-09-14 01:18:18', 'Ibu Sari', 1, 2, 130000),
(2, '2026-09-14 01:18:18', 'Bapak Joko', 3, 1, 38000),
(3, '2026-09-14 01:18:18', 'Ibu Wati', 7, 10, 30000),
(4, '2026-09-14 01:18:18', 'Ibu Dewi', 9, 3, 48000),
(5, '2026-09-14 01:26:52', 'ibu wati', 3, 39, 1482000),
(6, '2026-09-14 04:18:06', 'ibu wati', 5, 23, 644000);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_produk` (`id_produk`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
