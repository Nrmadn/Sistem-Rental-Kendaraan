-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 12, 2025 at 05:00 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rental_kendaraan`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int NOT NULL,
  `password` char(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `password`, `username`) VALUES
(1, 'halobos', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `kendaraan`
--

CREATE TABLE `kendaraan` (
  `id_kendaraan` int NOT NULL,
  `jenis_kendaraan` enum('Roda 2','Roda 4') NOT NULL,
  `merk` varchar(100) DEFAULT NULL,
  `tipe` varchar(50) DEFAULT NULL,
  `no_plat` char(15) DEFAULT NULL,
  `harga` int DEFAULT NULL,
  `warna` varchar(50) DEFAULT NULL,
  `status` enum('tersedia','tidak tersedia') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kendaraan`
--

INSERT INTO `kendaraan` (`id_kendaraan`, `jenis_kendaraan`, `merk`, `tipe`, `no_plat`, `harga`, `warna`, `status`, `foto`) VALUES
(1, 'Roda 4', 'Toyota', 'Avanza', 'N 5408 BJ', 400000, 'putih', 'tersedia', 'avanza.png'),
(2, 'Roda 4', 'Toyota', 'Calya', 'N 8921 KD', 300000, 'putih', 'tersedia', 'calya.jpg'),
(3, 'Roda 4', 'Honda', 'CRV', 'N 2318 DK', 600000, 'hitam', 'tersedia', 'crv.avif'),
(4, 'Roda 4', 'Honda', 'Brio', 'N 0738 LS', 200000, 'merah', 'tersedia', 'brio.jpg'),
(5, 'Roda 4', 'Daihatsu', 'Sigra', 'N 8402 SL', 300000, 'merah', 'tidak tersedia', 'sigra.jpg'),
(6, 'Roda 4', 'Daihatsu', 'Xenia', 'N 7619 KL', 450000, 'abu-abu', 'tersedia', 'xenia.jpg'),
(7, 'Roda 2', 'Honda', 'Beat', 'N 9235 JM', 150000, 'hitam', 'tersedia', '57.webp'),
(8, 'Roda 2', 'Honda', 'Vario', 'N 3761 GH', 200000, 'merah', 'tidak tersedia', 'vario.webp'),
(9, 'Roda 2', 'Yamaha', 'Nmax', 'N 4186 DF', 250000, 'abu-abu', 'tersedia', 'nmax.jpg'),
(10, 'Roda 2', 'Yamaha', 'Fillano', 'N 1307 PJ', 200000, 'abu-abu', 'tersedia', 'filano.png');

-- --------------------------------------------------------

--
-- Table structure for table `log_login`
--

CREATE TABLE `log_login` (
  `id` int NOT NULL,
  `id_admin` int DEFAULT NULL,
  `waktu_login` timestamp NULL DEFAULT NULL,
  `waktu_logout` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `log_login`
--

INSERT INTO `log_login` (`id`, `id_admin`, `waktu_login`, `waktu_logout`) VALUES
(1, 1, '2025-05-05 22:53:40', NULL),
(2, 1, '2025-05-05 22:54:47', NULL),
(3, 1, '2025-05-06 06:25:06', NULL),
(4, 1, '2025-05-08 07:14:34', NULL),
(5, 1, '2025-05-08 07:20:00', NULL),
(6, 1, '2025-05-09 08:12:24', NULL),
(7, 1, '2025-05-09 22:18:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `alamat` varchar(80) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama`, `alamat`, `email`, `no_hp`) VALUES
(1, 'bian', 'junrejo', 'bian@gmail.com', '081252696114'),
(2, 'nirma', 'batu', 'nirma@gmail.com', '081252696114');

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id_pemesanan` int NOT NULL,
  `id_kendaraan` int DEFAULT NULL,
  `id_pelanggan` int DEFAULT NULL,
  `tgl_sewa` date DEFAULT NULL,
  `tgl_selesai` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`id_pemesanan`, `id_kendaraan`, `id_pelanggan`, `tgl_sewa`, `tgl_selesai`, `status`) VALUES
(2, 3, 1, '2025-05-06', '2025-05-08', 'selesai');

-- --------------------------------------------------------

--
-- Table structure for table `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id_pengembalian` int NOT NULL,
  `id_pelanggan` int DEFAULT NULL,
  `id_pemesanan` int DEFAULT NULL,
  `tgl_sewa` date NOT NULL,
  `tgl_selesai` date NOT NULL,
  `tgl_kembali` date NOT NULL,
  `denda` int DEFAULT NULL,
  `status` enum('sudah dikembalikan','belum dikembalikan') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengembalian`
--

INSERT INTO `pengembalian` (`id_pengembalian`, `id_pelanggan`, `id_pemesanan`, `tgl_sewa`, `tgl_selesai`, `tgl_kembali`, `denda`, `status`) VALUES
(2, 1, 2, '2025-05-06', '2025-05-08', '2025-05-15', 350000, 'sudah dikembalikan');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_Transaksi` int NOT NULL,
  `id_pemesanan` int DEFAULT NULL,
  `tgl_transaksi` date DEFAULT NULL,
  `total_bayar` int DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `status_pembayaran` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_Transaksi`, `id_pemesanan`, `tgl_transaksi`, `total_bayar`, `metode_pembayaran`, `status_pembayaran`) VALUES
(1, 2, '2025-05-09', 500000, 'cash', 'selesai'),
(2, 2, '2025-05-09', 500, 'transfer', 'selesai'),
(3, 2, '2025-05-09', 500000, 'tunai', 'selesai'),
(4, 2, '2025-05-09', 500000, 'tunai', 'selesai'),
(5, 2, '2025-05-09', 500000, 'tunai', 'selesai'),
(6, 2, '2025-05-09', 500000, 'tunai', 'selesai'),
(7, 2, '2025-05-09', 300000, 'transfer', 'selesai'),
(8, 2, '2025-05-09', 200000, 'tunai', 'selesai'),
(9, 2, '2025-05-09', 100000, 'tunai', 'selesai'),
(10, 2, '2025-05-10', 600000, 'tunai', 'selesai'),
(11, 2, '2025-05-10', 4000000, 'tunai', 'selesai');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`);

--
-- Indexes for table `log_login`
--
ALTER TABLE `log_login`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id_pemesanan`),
  ADD KEY `id_pelanggan` (`id_pelanggan`),
  ADD KEY `FK_pemesanan_kendaraan` (`id_kendaraan`);

--
-- Indexes for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id_pengembalian`),
  ADD KEY `id_pelanggan` (`id_pelanggan`),
  ADD KEY `FK_pengembalian_pemesanan` (`id_pemesanan`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_Transaksi`),
  ADD KEY `id_pemesanan` (`id_pemesanan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `id_kendaraan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `log_login`
--
ALTER TABLE `log_login`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id_pemesanan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id_pengembalian` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_Transaksi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `log_login`
--
ALTER TABLE `log_login`
  ADD CONSTRAINT `log_login_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`);

--
-- Constraints for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `FK_pemesanan_kendaraan` FOREIGN KEY (`id_kendaraan`) REFERENCES `kendaraan` (`id_kendaraan`),
  ADD CONSTRAINT `FK_pemesanan_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);

--
-- Constraints for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `FK_pengembalian_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`),
  ADD CONSTRAINT `FK_pengembalian_pemesanan` FOREIGN KEY (`id_pemesanan`) REFERENCES `pemesanan` (`id_pemesanan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
