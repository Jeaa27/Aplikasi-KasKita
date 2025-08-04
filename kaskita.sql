-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2025 at 03:42 AM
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
-- Database: `kaskita`
--

-- --------------------------------------------------------

--
-- Table structure for table `iuran`
--

CREATE TABLE `iuran` (
  `id_iuran` int(11) NOT NULL,
  `nis` varchar(20) DEFAULT NULL,
  `nominal` int(11) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `iuran`
--

INSERT INTO `iuran` (`id_iuran`, `nis`, `nominal`, `tanggal`) VALUES
(1, '232410087', 10000, '2025-05-26');

-- --------------------------------------------------------

--
-- Table structure for table `pengeluaran`
--

CREATE TABLE `pengeluaran` (
  `id_pengeluaran` int(11) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `nominal` int(11) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `nis` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `hutang_kas` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`nis`, `nama`, `kelas`, `jenis_kelamin`, `hutang_kas`) VALUES
('232410006', 'DINA SHAFA LAURA', 'XI RPL 1', 'P', 10000),
('232410007', 'DIRTANDRA PUTRA TAUFIQ AL-RAFII', 'XI RPL 1', 'L', 10000),
('232410013', 'KAUTSAR KHAIRI PAMUNGKAS', 'XI RPL 1', 'L', 10000),
('232410015', 'MUHAMAD ALEE ALGHIFARI', 'XI RPL 1', 'L', 10000),
('232410017', 'MUHAMMAD AL BANI DAVIANNANDA', 'XI RPL 1', 'L', 10000),
('232410021', 'NICO DYAN DWIPUTRA', 'XI RPL 1', 'L', 10000),
('232410022', 'RACHEL HANNABELL AURORA', 'XI RPL 1', 'P', 10000),
('232410024', 'RAFID ABHINAYA IRIANTO PUTRA', 'XI RPL 1', 'L', 10000),
('232410026', 'REKISHII LUCY', 'XI RPL 1', 'L', 10000),
('232410030', 'AHMAD REVANSYAH', 'XI RPL 1', 'L', 0),
('232410032', 'ALTAVINO ANAAFI CHANDRA', 'XI RPL 1', 'L', 100000000),
('232410042', 'LINGGA ARKAAN KAMAL', 'XI RPL 1', 'L', 10000),
('232410043', 'MUHAMMAD ASYRAF RABBANI AL ISLAMIY', 'XI RPL 1', 'L', 10000),
('232410046', 'MUHAMMAD RUFFI ARVIAN RINJANI IRAWAN', 'XI RPL 1', 'L', 10000),
('232410051', 'RAFIF DHIYA\'ULHAQ', 'XI RPL 1', 'L', 10000),
('232410054', 'RIZKY FADILLAH', 'XI RPL 1', 'L', 10000),
('232410058', 'ANDRA MOCHAMMAD HAIKAL', 'XI RPL 1', 'L', 5000),
('232410059', 'ANNISA MAULIDA NUGRAHA', 'XI RPL 1', 'P', 10000),
('232410062', 'BAGAS HAIDAR', 'XI RPL 1', 'L', 0),
('232410066', 'IKHBAR DARA WIGUNA', 'XI RPL 1', 'L', 10000),
('232410072', 'MUHAMMAD ATTAR PURNAMA', 'XI RPL 1', 'L', 10000),
('232410087', 'ALI RADITYA AL-HAQ', 'XI RPL 1', 'L', 10000),
('232410090', 'EGY GUNAWAN', 'XI RPL 1', 'L', 10000),
('232410091', 'EUAGGELION FERDINAN SITUMORANG', 'XI RPL 1', 'L', 10000),
('232410092', 'FAKHRI MUZAKKI', 'XI RPL 1', 'L', 10000),
('232410099', 'MUHAMMAD FARIS AURA RAMADHAN', 'XI RPL 1', 'L', 10000),
('232410110', 'RAYYAN AMMAR FADHILLAH', 'XI RPL 1', 'L', 10000),
('232410112', 'RIDHOTUL ANWAR', 'XI RPL 1', 'L', 10000),
('232410289', 'MOCHAMMAD FATHIN ADLI HIDAYAT', 'XI RPL 1', 'L', 10000);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('admin','user') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `iuran`
--
ALTER TABLE `iuran`
  ADD PRIMARY KEY (`id_iuran`),
  ADD KEY `nis` (`nis`);

--
-- Indexes for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD PRIMARY KEY (`id_pengeluaran`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`nis`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `iuran`
--
ALTER TABLE `iuran`
  MODIFY `id_iuran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  MODIFY `id_pengeluaran` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `iuran`
--
ALTER TABLE `iuran`
  ADD CONSTRAINT `iuran_ibfk_1` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
