-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 01, 2022 at 09:33 AM
-- Server version: 10.4.17-MariaDB
-- PHP Version: 7.4.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_smkn1driyorejo`
--

-- --------------------------------------------------------

--
-- Stand-in structure for view `daftar_pekerjaan`
-- (See below for the actual view)
--
CREATE TABLE `daftar_pekerjaan` (
`id_pekerjaan` int(11)
,`id_perusahaan` int(11)
,`kategori` varchar(255)
,`nama_pekerjaan` varchar(255)
,`penempatan` varchar(255)
,`deskripsi` varchar(255)
,`kualifikasi` varchar(255)
,`keuntungan` varchar(255)
,`gaji` varchar(255)
,`tgl_unggah` varchar(255)
,`status` tinyint(1)
,`report` int(11)
,`perusahaan` varchar(255)
,`alamat` varchar(255)
,`logo` varchar(255)
,`bidang` varchar(255)
,`deskripsi_perusahaan` varchar(255)
,`email` varchar(255)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `daftar_pelamar`
-- (See below for the actual view)
--
CREATE TABLE `daftar_pelamar` (
);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`id_admin`, `username`, `password`, `status`) VALUES
(1, 'admin', '$2y$10$0c/3av0iXLqCZ9OQh/Szo.VCN223eY5ff7keDzfZRo8pF0tUMxHVu', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pekerjaan`
--

CREATE TABLE `tbl_pekerjaan` (
  `id_pekerjaan` int(11) NOT NULL,
  `id_perusahaan` int(11) DEFAULT NULL,
  `kategori` varchar(255) DEFAULT NULL,
  `nama_pekerjaan` varchar(255) DEFAULT NULL,
  `penempatan` varchar(255) DEFAULT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `kualifikasi` varchar(255) DEFAULT NULL,
  `keuntungan` varchar(255) DEFAULT NULL,
  `gaji` varchar(255) NOT NULL,
  `tgl_unggah` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `report` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_pekerjaan`
--

INSERT INTO `tbl_pekerjaan` (`id_pekerjaan`, `id_perusahaan`, `kategori`, `nama_pekerjaan`, `penempatan`, `deskripsi`, `kualifikasi`, `keuntungan`, `gaji`, `tgl_unggah`, `status`, `report`) VALUES
(8, 5, 'Teknik Instalasi Tenaga Listrik', 'pekertjaan 1', 'dsdcdsv', 'vvbb', 'fb', 'bfdbxf', '23132', '2022-10-03', 1, 0),
(9, 5, 'Teknik Instalasi Tenaga Listrik', 'pekerjan 2', 'fdvdfb', 'dfv', 'vfdvdfv', 'dfx', '3423', '2022-10-03', 1, 1),
(10, 5, 'Teknik Instalasi Tenaga Listrik', 'pekerjaan 3', 'vdfb', 'dfgvdv', 'fdvfdv', 'fdvdx', '3424', '2022-10-03', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pekerjaandetail`
--

CREATE TABLE `tbl_pekerjaandetail` (
  `id_pekerjaandetail` int(11) NOT NULL,
  `id_pekerjaan` int(11) DEFAULT NULL,
  `id_pelamar` int(11) DEFAULT NULL,
  `proposal` varchar(255) DEFAULT NULL,
  `cv` varchar(255) DEFAULT NULL,
  `tgl_melamar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_pekerjaandetail`
--

INSERT INTO `tbl_pekerjaandetail` (`id_pekerjaandetail`, `id_pekerjaan`, `id_pelamar`, `proposal`, `cv`, `tgl_melamar`) VALUES
(1, 2, 5, NULL, NULL, NULL),
(2, 3, 5, 'cx f', '5_1664800725_21-021_Rr.Putri Ananda Saleha_Modul3 (1).ipynb', '2022-10-03'),
(3, 2, 6, 'feaf', '6_1664801030_2019-07-18.jpg', '2022-10-03'),
(4, 4, 6, 'grfev', '6_1664801120_banner-16x9-–-3.png', '2022-10-03'),
(5, 5, 6, 'frdvre', '6_1664801375_banner-16x9-–-3.png', '2022-10-03'),
(6, 6, 6, NULL, NULL, NULL),
(7, 7, 6, 'fdsqzre', '6_1664801434_2019-07-18.jpg', '2022-10-03'),
(8, 8, 6, 'gdsfrbxtxb', '6_1664801537_banner-16x9-–-3.png', '2022-10-03'),
(9, 9, 6, NULL, NULL, NULL),
(10, 9, 5, 'fdszv', '5_1664801835_2019-07-18.jpg', '2022-10-03'),
(11, 8, 5, 'ferget', '5_1664801869_2019-07-18.jpg', '2022-10-03');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pelamar`
--

CREATE TABLE `tbl_pelamar` (
  `id_pelamar` int(11) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `notelp` varchar(255) DEFAULT NULL,
  `nik` varchar(255) DEFAULT NULL,
  `jurusan` varchar(255) NOT NULL,
  `thn_lulus` varchar(255) DEFAULT NULL,
  `ijazah` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `folder` varchar(255) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `pekerjaan` varchar(255) NOT NULL,
  `keterangan_pekerjaan` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_pelamar`
--

INSERT INTO `tbl_pelamar` (`id_pelamar`, `nama`, `alamat`, `notelp`, `nik`, `jurusan`, `thn_lulus`, `ijazah`, `foto`, `folder`, `password`, `pekerjaan`, `keterangan_pekerjaan`, `status`) VALUES
(1, 'fssfrf', 'CSD', '923829', 'fdvrf@ds.com', 'Teknik Instalasi Tenaga Listrik', '3823', '1_1664799167_ijz_2019-07-18.jpg', '1_1664799167_ft_2019-07-18.jpg', '1_fssfrf', '$2y$10$Ke8U/b.gTHmTE/4uhR2qnOxeZ1GURQ0u2AdZM0st9avhibGYOEy3y', 'DCSC', '', 1),
(2, 'aaaaaaa', 'a', '1', 'a@gmail.com', 'Teknik Elektronika Industri', '1', '2_1664799219_ijz_2019-07-18.jpg', '2_1664799219_ft_2019-07-18.jpg', '2_a', '$2y$10$ohjm4IVCBvOAgosGJSlQze/M.UDjTr5sJFYY2BvdLzfXuv5iDMJ0u', 'a', '', 1),
(3, 'a', '1', '1', 'aa@gmail.com', 'Teknik Pemesinan', '1', '3_1664799438_ijz_2019-07-18.jpg', '3_1664799438_ft_2019-07-18.jpg', '3_a', '$2y$10$M9I/ML7z5toIju.TqlXIiuwkNGqAjP45gJTnyMlBisbFb22bCaBO.', '1', '', 1),
(4, 'a', '1', '1', 'aaa@gmail.com', 'Teknik Instalasi Tenaga Listrik', '1', '4_1664799614_ijz_banner-16x9-–-3.png', '4_1664799614_ft_2019-07-18.jpg', '4_a', '$2y$10$s2ABH8sBnIRD74wJsh1koOFN3fXe0w8.MKP4FHSZK7FpWufRPuxWe', '1', '', 1),
(5, 'akun 1', 'A', '1', '2004', 'Teknik Instalasi Tenaga Listrik', '1', '5_1664800001_ijz_2019-07-18.jpg', '5_1664800001_ft_2019-07-18.jpg', '5_akun-1', '$2y$10$xfNAeZgSuDB1dkg9FBf8webTsPksr/wKxQ3XqnCwl1.afXCXWuu8K', 'Belum Bekerja', '', 1),
(6, 'akun2', 'cds', '0', 'akun2@gmail.com', 'Teknik Instalasi Tenaga Listrik', '0', '6_1664800959_ijz_banner-16x9-–-3.png', '6_1664800959_ft_2019-07-18.jpg', '6_akun2', '$2y$10$WZkzpU9nqPp.VaIgp3/xVeY1YxxP5rRskjdP/weB5aYRxvQrGMFiW', 'cd', '', 1),
(7, 'Alex', 'Sidoarjo', '0123', '20045', 'Multimedia / DKV', '2002', '7_1665573414_ijz_309312084_3276684635881293_3279737108402064924_n.jpg', '7_1665573414_ft_309151768_3276695135880243_1577363671646623932_n.jpg', '7_Alex', '$2y$10$ctemz6dnYMLQ/7Lhgj5pceW8jqJLcZUnaTRqiN65aHyQwctCa31OO', 'Sudah Bekerja', 'Admin - PT Syariah', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_perusahaan`
--

CREATE TABLE `tbl_perusahaan` (
  `id_perusahaan` int(11) NOT NULL,
  `perusahaan` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `npwp` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `bidang` varchar(255) DEFAULT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_perusahaan`
--

INSERT INTO `tbl_perusahaan` (`id_perusahaan`, `perusahaan`, `alamat`, `npwp`, `logo`, `bidang`, `deskripsi`, `email`, `password`, `status`) VALUES
(1, 'Maju bersama', 'Jalan bersama', '', '1_1664543009_2019-07-18.jpg', 'Marketing', 'Deskripsi', 'maju@gmail.com', '$2y$10$.CKUAmw.Lxbhu8vQXMElWee.2dlWY.OHDNbrL4WBGzRc6eFgj./Xe', 1),
(2, 't', 't', '', '2_1664543717_Selection_068.png', 't', 't', 't@gmail.com', '$2y$10$x4R2Dvgrz4SNuKNLRA9RKufAT3DP4h9s0CMgxkGB3nsr6aUsUh62C', 1),
(3, 'asuka', 'a', '', '3_1664799759_2019-07-18.jpg', 'bidang', 'dd', 'a@gmail.com', '$2y$10$Phvrw6Qphlyfv9PpYsjtmuMi/RvK52rOeeV3t8yU9V7TNIb9VAIp2', 1),
(4, '22', '22', '', '4_1664799874_2019-07-18.jpg', 'q', 'd', 'aa@gmail.com', '$2y$10$.q6O1Ol9hBpSIq1bVaDr7umWIiif.6eRqjbhuZwFAJE2OhwAVZbAu', 1),
(5, 'a', 'a', '', '5_1664800081_2019-07-18.jpg', 'z', 'scsdcds', 'akun1@gmail.com', '$2y$10$C4ajMUWUNwNlbsRrfwRW0OO3GFSfXMSpl/SM2uCPRU/HEV35vKera', 1);

-- --------------------------------------------------------

--
-- Structure for view `daftar_pekerjaan`
--
DROP TABLE IF EXISTS `daftar_pekerjaan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `daftar_pekerjaan`  AS SELECT `tbl_pekerjaan`.`id_pekerjaan` AS `id_pekerjaan`, `tbl_pekerjaan`.`id_perusahaan` AS `id_perusahaan`, `tbl_pekerjaan`.`kategori` AS `kategori`, `tbl_pekerjaan`.`nama_pekerjaan` AS `nama_pekerjaan`, `tbl_pekerjaan`.`penempatan` AS `penempatan`, `tbl_pekerjaan`.`deskripsi` AS `deskripsi`, `tbl_pekerjaan`.`kualifikasi` AS `kualifikasi`, `tbl_pekerjaan`.`keuntungan` AS `keuntungan`, `tbl_pekerjaan`.`gaji` AS `gaji`, `tbl_pekerjaan`.`tgl_unggah` AS `tgl_unggah`, `tbl_pekerjaan`.`status` AS `status`, `tbl_pekerjaan`.`report` AS `report`, `tbl_perusahaan`.`perusahaan` AS `perusahaan`, `tbl_perusahaan`.`alamat` AS `alamat`, `tbl_perusahaan`.`logo` AS `logo`, `tbl_perusahaan`.`bidang` AS `bidang`, `tbl_perusahaan`.`deskripsi` AS `deskripsi_perusahaan`, `tbl_perusahaan`.`email` AS `email` FROM (`tbl_pekerjaan` join `tbl_perusahaan` on(`tbl_perusahaan`.`id_perusahaan` = `tbl_pekerjaan`.`id_perusahaan`)) ;

-- --------------------------------------------------------

--
-- Structure for view `daftar_pelamar`
--
DROP TABLE IF EXISTS `daftar_pelamar`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `daftar_pelamar`  AS SELECT `tbl_pekerjaandetail`.`id_pekerjaandetail` AS `id_pekerjaandetail`, `tbl_pekerjaandetail`.`proposal` AS `proposal`, `tbl_pekerjaandetail`.`cv` AS `cv`, `tbl_pekerjaandetail`.`tgl_melamar` AS `tgl_melamar`, `tbl_pekerjaan`.`id_pekerjaan` AS `id_pekerjaan`, `tbl_pekerjaan`.`id_perusahaan` AS `id_perusahaan`, `tbl_pekerjaan`.`kategori` AS `kategori`, `tbl_pekerjaan`.`nama_pekerjaan` AS `nama_pekerjaan`, `tbl_pekerjaan`.`penempatan` AS `penempatan`, `tbl_pekerjaan`.`deskripsi` AS `deskripsi`, `tbl_pekerjaan`.`kualifikasi` AS `kualifikasi`, `tbl_pekerjaan`.`keuntungan` AS `keuntungan`, `tbl_pekerjaan`.`gaji` AS `gaji`, `tbl_pekerjaan`.`tgl_unggah` AS `tgl_unggah`, `tbl_pelamar`.`id_pelamar` AS `id_pelamar`, `tbl_pelamar`.`nama` AS `nama`, `tbl_pelamar`.`alamat` AS `alamat`, `tbl_pelamar`.`notelp` AS `notelp`, `tbl_pelamar`.`email` AS `email`, `tbl_pelamar`.`jurusan` AS `jurusan`, `tbl_pelamar`.`thn_lulus` AS `thn_lulus`, `tbl_pelamar`.`pekerjaan` AS `pekerjaan`, `tbl_pelamar`.`ijazah` AS `ijazah`, `tbl_pelamar`.`foto` AS `foto`, `tbl_pelamar`.`folder` AS `folder`, `tbl_pelamar`.`password` AS `password`, `tbl_perusahaan`.`logo` AS `logo` FROM (((`tbl_pekerjaandetail` join `tbl_pekerjaan` on(`tbl_pekerjaandetail`.`id_pekerjaan` = `tbl_pekerjaan`.`id_pekerjaan`)) join `tbl_pelamar` on(`tbl_pekerjaandetail`.`id_pelamar` = `tbl_pelamar`.`id_pelamar`)) join `tbl_perusahaan` on(`tbl_perusahaan`.`id_perusahaan` = `tbl_pekerjaan`.`id_perusahaan`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `tbl_pekerjaan`
--
ALTER TABLE `tbl_pekerjaan`
  ADD PRIMARY KEY (`id_pekerjaan`);

--
-- Indexes for table `tbl_pekerjaandetail`
--
ALTER TABLE `tbl_pekerjaandetail`
  ADD PRIMARY KEY (`id_pekerjaandetail`);

--
-- Indexes for table `tbl_pelamar`
--
ALTER TABLE `tbl_pelamar`
  ADD PRIMARY KEY (`id_pelamar`);

--
-- Indexes for table `tbl_perusahaan`
--
ALTER TABLE `tbl_perusahaan`
  ADD PRIMARY KEY (`id_perusahaan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_pekerjaan`
--
ALTER TABLE `tbl_pekerjaan`
  MODIFY `id_pekerjaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_pekerjaandetail`
--
ALTER TABLE `tbl_pekerjaandetail`
  MODIFY `id_pekerjaandetail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_pelamar`
--
ALTER TABLE `tbl_pelamar`
  MODIFY `id_pelamar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_perusahaan`
--
ALTER TABLE `tbl_perusahaan`
  MODIFY `id_perusahaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
