-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 07, 2026 at 05:22 AM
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
-- Database: `gudang`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` int(11) NOT NULL,
  `kode_barang` varchar(255) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `kategori` varchar(255) DEFAULT NULL,
  `stok` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `kode_barang`, `nama_barang`, `kategori`, `stok`) VALUES
(1, 'BRG001', 'Pulpen', 'ATK', '100'),
(2, 'BRG002', 'Buku Tulis', 'ATK', '80'),
(3, 'BRG003', 'Pensil', 'ATK', '150'),
(4, 'BRG004', 'Penghapus', 'ATK', '120'),
(5, 'BRG005', 'Spidol', 'ATK', '60'),
(6, 'BRG006', 'Kertas A4', 'ATK', '40'),
(7, 'BRG007', 'Map Folder', 'ATK', '70'),
(8, 'BRG008', 'Stapler', 'ATK', '30'),
(9, 'BRG009', 'Tinta Printer', 'ATK', '25'),
(10, 'BRG010', 'Amplop', 'ATK', '200'),
(11, 'BRG011', 'Map Folder Pack', 'ATK', '50');

-- --------------------------------------------------------

--
-- Table structure for table `barang_keluar`
--

CREATE TABLE `barang_keluar` (
  `id_keluar` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `tanggal_keluar` date DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_keluar`
--

INSERT INTO `barang_keluar` (`id_keluar`, `id_barang`, `tanggal_keluar`, `jumlah`, `keterangan`) VALUES
(1, 1, '2026-04-02', 10, 'Penjualan'),
(2, 2, '2026-04-02', 5, 'Penjualan'),
(3, 3, '2026-04-03', 20, 'Penjualan'),
(4, 4, '2026-04-03', 10, 'Pemakaian'),
(5, 5, '2026-04-04', 5, 'Penjualan'),
(6, 6, '2026-04-04', 2, 'Pemakaian'),
(7, 7, '2026-04-05', 10, 'Penjualan'),
(8, 8, '2026-04-05', 3, 'Pemakaian'),
(9, 9, '2026-04-06', 2, 'Penjualan'),
(10, 10, '2026-04-06', 15, 'Penjualan'),
(11, 2, '2026-04-07', 10, 'Pemakaian');

-- --------------------------------------------------------

--
-- Table structure for table `barang_masuk`
--

CREATE TABLE `barang_masuk` (
  `id_masuk` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `id_supplier` int(11) DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_beli` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_masuk`
--

INSERT INTO `barang_masuk` (`id_masuk`, `id_barang`, `id_supplier`, `tanggal_masuk`, `jumlah`, `harga_beli`) VALUES
(1, 1, 1, '2026-04-01', 50, 2000),
(2, 2, 2, '2026-04-01', 40, 3000),
(3, 3, 3, '2026-04-02', 60, 1500),
(4, 4, 4, '2026-04-02', 30, 1000),
(5, 5, 5, '2026-04-03', 20, 5000),
(6, 6, 6, '2026-04-03', 10, 50000),
(7, 7, 7, '2026-04-04', 25, 4000),
(8, 8, 8, '2026-04-04', 15, 15000),
(9, 9, 9, '2026-04-05', 10, 60000),
(10, 10, 10, '2026-04-05', 70, 500),
(11, 2, 9, '2026-04-07', 10, 3000);

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` int(11) NOT NULL,
  `nama_supplier` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id_supplier`, `nama_supplier`, `alamat`, `no_hp`) VALUES
(1, 'PT Sumber ATK', 'Jakarta', '081234567890'),
(2, 'CV Maju Jaya', 'Bandung', '082345678901'),
(3, 'PT Cahaya Abadi', 'Surabaya', '083456789012'),
(4, 'CV Sinar Baru', 'Medan', '084567890123'),
(5, 'PT Berkah Jaya', 'Semarang', '085678901234'),
(6, 'CV Mandiri', 'Yogyakarta', '086789012345'),
(7, 'PT Global ATK', 'Batam', '087890123456'),
(8, 'CV Sentosa', 'Makassar', '088901234567'),
(9, 'PT Nusantara', 'Palembang', '089012345678'),
(10, 'CV Sejahtera', 'Bali', '081298765432');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('Admin','Petugas') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `level`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'Admin'),
(2, 'petugas', '570c396b3fc856eceb8aa7357f32af1a', 'Petugas');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD PRIMARY KEY (`id_keluar`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indexes for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD PRIMARY KEY (`id_masuk`),
  ADD KEY `id_barang` (`id_barang`),
  ADD KEY `id_supplier` (`id_supplier`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  MODIFY `id_keluar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  MODIFY `id_masuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD CONSTRAINT `barang_keluar_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`);

--
-- Constraints for table `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD CONSTRAINT `barang_masuk_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`),
  ADD CONSTRAINT `barang_masuk_ibfk_2` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
