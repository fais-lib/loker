-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 31, 2026 at 07:58 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_loker`
--

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

CREATE TABLE `petugas` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_petugas` varchar(100) NOT NULL,
  `jabatan` varchar(50) DEFAULT 'Pustakawan Piket'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`id`, `username`, `password`, `nama_petugas`, `jabatan`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rina Pustakawan', 'Koordinator Layanan');

-- --------------------------------------------------------

--
-- Table structure for table `sirkulasi_loker`
--

CREATE TABLE `sirkulasi_loker` (
  `id` int NOT NULL,
  `nomor_loker` varchar(10) NOT NULL,
  `no_anggota` varchar(50) NOT NULL,
  `nama_pemustaka` varchar(150) NOT NULL,
  `waktu_pinjam` datetime DEFAULT CURRENT_TIMESTAMP,
  `waktu_kembali` datetime DEFAULT NULL,
  `status` enum('dipinjam','kembali') DEFAULT 'dipinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sirkulasi_loker`
--

INSERT INTO `sirkulasi_loker` (`id`, `nomor_loker`, `no_anggota`, `nama_pemustaka`, `waktu_pinjam`, `waktu_kembali`, `status`) VALUES
(1, 'L-01', '2026001', 'Mohandes Faiz Ezzati H.', '2026-12-30 00:53:21', '2026-12-30 01:01:28', 'kembali'),
(2, 'L-04', '2026001', 'Ahmad Fauzan', '2026-12-30 01:01:40', NULL, 'dipinjam'),
(3, 'L-02', '2026002', 'Siti Nurhaliza', '2026-12-30 01:02:04', NULL, 'dipinjam');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `sirkulasi_loker`
--
ALTER TABLE `sirkulasi_loker`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `petugas`
--
ALTER TABLE `petugas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sirkulasi_loker`
--
ALTER TABLE `sirkulasi_loker`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
