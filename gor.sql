-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 20, 2025 at 06:26 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gor`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `date_created` int(11) NOT NULL,
  `role` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `username`, `password`, `foto`, `date_created`, `role`) VALUES
(5, 'Pemilik', 'admin', '123', '1653309075_26b29928ce6376dc7ccf.png', 1731369600, 1);

-- --------------------------------------------------------

--
-- Table structure for table `file`
--

CREATE TABLE `file` (
  `id_file` int(11) NOT NULL,
  `kode_file` varchar(255) NOT NULL,
  `nama_file` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id_jadwal` int(11) NOT NULL,
  `jam_jadwal` varchar(255) NOT NULL,
  `aktif` int(1) NOT NULL,
  `kode_jadwal` varchar(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id_jadwal`, `jam_jadwal`, `aktif`, `kode_jadwal`) VALUES
(1, '06:00 - 07:00', 1, 'A'),
(2, '07:00 - 08:00', 1, 'B'),
(3, '08:00 - 09:00', 1, 'C'),
(4, '09:00 - 10:00', 1, 'D'),
(5, '10:00 - 11:00', 1, 'E'),
(6, '11:00 - 12:00', 1, 'F'),
(7, '12:00 - 13:00', 1, 'G'),
(8, '13:00 - 14:00', 1, 'H'),
(9, '14:00 - 15:00', 1, 'I'),
(10, '15:00 - 16:00', 1, 'J'),
(11, '16:00 - 17:00', 1, 'K'),
(12, '17:00 - 18:00', 1, 'L'),
(13, '18:00 - 19:00', 1, 'M'),
(14, '19:00 - 20:00', 1, 'N'),
(15, '20:00 - 21:00', 1, 'O'),
(16, '21:00 - 22:00', 1, 'P'),
(17, '22:00 - 23:00', 1, 'Q'),
(18, '23:00 - 24:00', 0, 'R');

-- --------------------------------------------------------

--
-- Table structure for table `lapangan`
--

CREATE TABLE `lapangan` (
  `id_lapangan` int(11) NOT NULL,
  `kode_lapangan` varchar(255) NOT NULL,
  `nama_lapangan` varchar(255) NOT NULL,
  `jenis_lapangan` varchar(255) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `deskripsi` longtext NOT NULL,
  `tarif` int(11) NOT NULL,
  `thumbnail` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `lapangan`
--

INSERT INTO `lapangan` (`id_lapangan`, `kode_lapangan`, `nama_lapangan`, `jenis_lapangan`, `lokasi`, `deskripsi`, `tarif`, `thumbnail`) VALUES
(4, '4VRfxjNihb', 'Lapangan A', 'Vinyl', 'Indoor', 'Dilengkapi dengan tempat duduk pemain, toilet dan beberapa sepatu tambahan', 40000, '1731954231_cf616685a196e14ac731.jpg'),
(5, '2jG0axtevW', 'Lapangan B', 'Vinyl', 'Outdoor', 'Dilengkapi dengan tempat duduk pemain, toilet dan beberapa sepatu tambahan', 40000, '1731954269_42d97739f4729a30e0e3.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `rental`
--

CREATE TABLE `rental` (
  `id_rental` int(11) NOT NULL,
  `invoice` varchar(255) NOT NULL,
  `pelanggan` varchar(255) DEFAULT NULL,
  `lapangan` varchar(255) NOT NULL,
  `tgl` varchar(255) NOT NULL,
  `jam` varchar(255) NOT NULL,
  `total` int(11) NOT NULL,
  `user` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  `tgl_transaksi` int(11) NOT NULL,
  `tgl_transaksi2` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `rental`
--

INSERT INTO `rental` (`id_rental`, `invoice`, `pelanggan`, `lapangan`, `tgl`, `jam`, `total`, `user`, `email`, `bukti_transfer`, `status`, `tgl_transaksi`, `tgl_transaksi2`) VALUES
(28, 'INV0345287961', 'Andre', '4VRfxjNihb', '11/19/2024', 'B,C,', 80000, NULL, NULL, NULL, NULL, 1731954518, '2024-11-19 01:28:38'),
(29, 'INV8301254796', 'Fahrul', '4VRfxjNihb', '11/20/2024', 'L,M,', 80000, 'fahrul13', 'fahrul1998.fa@gmail.com', NULL, 0, 1731954780, '2024-11-19 01:33:00'),
(30, 'INV6417580923', 'Fahrul', '4VRfxjNihb', '11/19/2024', 'O,', 40000, 'fahrul13', 'fahrul1998.fa@gmail.com', NULL, 0, 1731955290, '2024-11-19 01:41:30'),
(31, 'INV8673095142', 'Fahrul', '4VRfxjNihb', '11/19/2024', 'G,H,', 80000, 'fahrul13', 'fahrul1998.fa@gmail.com', '1731955497_ddb218893f29ff27d48f.png', 1, 1731955368, '2024-11-19 01:42:48'),
(32, 'INV9342517068', 'Fahrul', '4VRfxjNihb', '11/19/2024', 'E,J,', 80000, 'fahrul13', 'fahrul1998.fa@gmail.com', NULL, 0, 1731985409, '2024-11-19 10:03:29'),
(33, 'INV4589136702', 'Fahrul', '4VRfxjNihb', '11/19/2024', 'L,', 40000, 'fahrul13', 'fahrul1998.fa@gmail.com', '1732000369_241eed857b448cdb97b3.png', 1, 1732000326, '2024-11-19 14:12:06'),
(34, 'INV2893654170', 'arul', '4VRfxjNihb', '04/15/2025', 'A,B,', 80000, 'arul', 'fahrulsupriatnaa@gmail.com', NULL, 0, 1744687007, '2025-04-15 10:16:47'),
(35, 'INV9351246807', 'arul', '4VRfxjNihb', '04/16/2025', 'B,C,', 80000, 'arul', 'fahrulsupriatnaa@gmail.com', NULL, 0, 1744782475, '2025-04-16 12:47:55'),
(36, 'INV1934782056', 'arul', '2jG0axtevW', '04/16/2025', 'D,', 40000, 'arul', 'fahrulsupriatnaa@gmail.com', NULL, 0, 1744782508, '2025-04-16 12:48:28'),
(37, 'INV2045681739', 'arul', '4VRfxjNihb', '04/16/2025', 'E,', 40000, 'arul', 'fahrulsupriatnaa@gmail.com', NULL, 0, 1744782526, '2025-04-16 12:48:46'),
(38, 'INV4507612938', 'arul', '4VRfxjNihb', '04/16/2025', 'F,', 40000, 'arul', 'fahrulsupriatnaa@gmail.com', NULL, 0, 1744782561, '2025-04-16 12:49:21'),
(39, 'INV1245976308', 'arul', '4VRfxjNihb', '04/16/2025', 'G,', 40000, 'arul', 'fahrulsupriatnaa@gmail.com', NULL, 0, 1744782593, '2025-04-16 12:49:53');

-- --------------------------------------------------------

--
-- Table structure for table `smtp`
--

CREATE TABLE `smtp` (
  `id_smtp` int(11) NOT NULL,
  `smtp_host` varchar(255) NOT NULL,
  `smtp_user` varchar(255) NOT NULL,
  `smtp_password` varchar(255) NOT NULL,
  `smtp_port` int(11) NOT NULL,
  `smtp_crypto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `smtp`
--

INSERT INTO `smtp` (`id_smtp`, `smtp_host`, `smtp_user`, `smtp_password`, `smtp_port`, `smtp_crypto`) VALUES
(1, 'smtp.gmail.com', 'fahrulsupriatnaa@gmail.com', 'lnnbheuqfbmzpsoh', 465, 'ssl');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nama_user` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `hp` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `alamat` longtext DEFAULT NULL,
  `foto` varchar(255) NOT NULL,
  `aktif` int(1) NOT NULL,
  `date_created` int(11) NOT NULL,
  `role` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama_user`, `username`, `password`, `hp`, `email`, `alamat`, `foto`, `aktif`, `date_created`, `role`) VALUES
(8, 'Fahrul', 'fahrul13', '12345678', '081248337862', 'fahrul1998.fa@gmail.com', NULL, 'default.png', 1, 1731953584, 2),
(9, 'fafa', 'fafa', '123456', '09876543456', 'ffsupriatna@gmail.com', NULL, 'default.png', 1, 1740811530, 2),
(10, 'arul', 'arul', '123', '081248337862', 'fahrulsupriatnaa@gmail.com', NULL, 'default.png', 1, 1744686964, 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `file`
--
ALTER TABLE `file`
  ADD PRIMARY KEY (`id_file`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id_jadwal`);

--
-- Indexes for table `lapangan`
--
ALTER TABLE `lapangan`
  ADD PRIMARY KEY (`id_lapangan`);

--
-- Indexes for table `rental`
--
ALTER TABLE `rental`
  ADD PRIMARY KEY (`id_rental`);

--
-- Indexes for table `smtp`
--
ALTER TABLE `smtp`
  ADD PRIMARY KEY (`id_smtp`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `file`
--
ALTER TABLE `file`
  MODIFY `id_file` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `lapangan`
--
ALTER TABLE `lapangan`
  MODIFY `id_lapangan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rental`
--
ALTER TABLE `rental`
  MODIFY `id_rental` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `smtp`
--
ALTER TABLE `smtp`
  MODIFY `id_smtp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
