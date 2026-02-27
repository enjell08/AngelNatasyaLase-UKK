-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 27, 2026 at 09:24 AM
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
-- Database: `ukk_parkir`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_area_parkir`
--

CREATE TABLE `tb_area_parkir` (
  `id_area` int(11) NOT NULL,
  `nama_area` varchar(50) DEFAULT NULL,
  `kapasitas` int(5) DEFAULT NULL,
  `terisi` int(5) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_area_parkir`
--

INSERT INTO `tb_area_parkir` (`id_area`, `nama_area`, `kapasitas`, `terisi`) VALUES
(1, 'A1', 50, 0),
(2, 'B1', 30, 3),
(3, 'C1', 20, 1),
(4, 'A2', 40, 2),
(5, 'A3', 45, 0),
(6, 'A4', 50, 0),
(7, 'A5', 35, 0),
(8, 'A6', 60, 0),
(9, 'A7', 55, 0),
(10, 'A8', 30, 0),
(11, 'A9', 25, 0),
(12, 'A10', 70, 0),
(13, 'B2', 40, 0),
(14, 'B3', 45, 0),
(15, 'B4', 50, 0),
(16, 'B5', 35, 0),
(17, 'B6', 60, 0),
(18, 'B7', 55, 0),
(19, 'B8', 30, 0),
(20, 'B9', 25, 0),
(21, 'B10', 70, 0),
(22, 'C2', 40, 0),
(23, 'C3', 45, 0),
(24, 'C4', 50, 0),
(25, 'C5', 35, 0),
(26, 'C6', 60, 0),
(27, 'C7', 55, 0),
(28, 'C8', 30, 0),
(29, 'C9', 25, 0),
(30, 'C10', 70, 0),
(31, 'D1', 40, 0),
(32, 'D2', 45, 0),
(33, 'D3', 50, 0),
(34, 'D4', 35, 0),
(35, 'D5', 60, 0),
(36, 'D6', 55, 0),
(37, 'D7', 30, 0),
(38, 'D8', 25, 0),
(39, 'D9', 70, 0),
(40, 'D10', 65, 0),
(41, 'E1', 40, 0),
(42, 'E2', 45, 0),
(43, 'E3', 50, 0),
(44, 'E4', 35, 0),
(45, 'E5', 60, 0),
(46, 'E6', 55, 0),
(47, 'E7', 30, 0),
(48, 'E8', 25, 0),
(49, 'E9', 70, 0),
(50, 'E10', 65, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tb_kendaraan`
--

CREATE TABLE `tb_kendaraan` (
  `id_kendaraan` int(11) NOT NULL,
  `plat_nomor` varchar(15) DEFAULT NULL,
  `jenis_kendaraan` varchar(20) DEFAULT NULL,
  `warna` varchar(20) DEFAULT NULL,
  `pemilik` varchar(100) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_kendaraan`
--

INSERT INTO `tb_kendaraan` (`id_kendaraan`, `plat_nomor`, `jenis_kendaraan`, `warna`, `pemilik`, `id_user`) VALUES
(1, 'BP 2316 GW', 'motor', 'Hitam', 'Angel Natasya Lase', 2),
(2, 'BP 3001 AA', 'motor', 'Hitam', 'Andi Saputra', 5),
(3, 'BP 3002 BB', 'motor', 'Merah', 'Budi Santoso', 6),
(4, 'BP 3003 CC', 'mobil', 'Putih', 'Cahyo Pratama', 7),
(5, 'BP 3004 DD', 'motor', 'Biru', 'Dedi Kurniawan', 8),
(6, 'BP 3005 EE', 'mobil', 'Silver', 'Eko Prasetyo', 9),
(7, 'BP 3006 FF', 'motor', 'Hitam', 'Fajar Hidayat', 10),
(8, 'BP 3007 GG', 'mobil', 'Abu-abu', 'Gilang Ramadhan', 11),
(9, 'BP 3008 HH', 'motor', 'Merah', 'Hendra Wijaya', 12),
(10, 'BP 3009 II', 'mobil', 'Putih', 'Indra Gunawan', 13),
(11, 'BP 3010 JJ', 'motor', 'Hitam', 'Joko Susilo', 14),
(12, 'BP 3011 KK', 'mobil', 'Biru', 'Kevin Maulana', 15),
(13, 'BP 3012 LL', 'motor', 'Hitam', 'Lukman Hakim', 16),
(14, 'BP 3013 MM', 'motor', 'Putih', 'Muhammad Rizky', 17),
(15, 'BP 3014 NN', 'mobil', 'Silver', 'Nanda Prakoso', 18),
(16, 'BP 3015 OO', 'motor', 'Merah', 'Oki Setiawan', 19),
(17, 'BP 3016 PP', 'mobil', 'Hitam', 'Putra Mahendra', 20),
(18, 'BP 3017 QQ', 'motor', 'Biru', 'Rizal Fahmi', 21),
(19, 'BP 3018 RR', 'mobil', 'Putih', 'Satria Nugraha', 22),
(20, 'BP 3019 SS', 'motor', 'Hitam', 'Taufik Hidayat', 23),
(21, 'BP 3020 TT', 'mobil', 'Abu-abu', 'Umar Faruq', 24),
(22, 'BP 3021 UU', 'motor', 'Merah', 'Vino Pratama', 25),
(23, 'BP 3022 VV', 'mobil', 'Putih', 'Wahyu Setiawan', 26),
(24, 'BP 3023 WW', 'motor', 'Hitam', 'Yogi Saputra', 27),
(25, 'BP 3024 XX', 'mobil', 'Silver', 'Zaki Ramadhan', 28),
(26, 'BP 3025 YY', 'motor', 'Biru', 'Agus Salim', 29),
(27, 'BP 3026 ZZ', 'mobil', 'Hitam', 'Bayu Aji', 30),
(28, 'BP 3027 AB', 'motor', 'Putih', 'Candra Wijaya', 31),
(29, 'BP 3028 AC', 'mobil', 'Abu-abu', 'Dimas Prabowo', 32),
(30, 'BP 3029 AD', 'motor', 'Merah', 'Erwin Syahputra', 33),
(31, 'BP 3030 AE', 'mobil', 'Putih', 'Farhan Akbar', 34),
(32, 'BP 3031 AF', 'motor', 'Hitam', 'Galih Pranata', 35),
(33, 'BP 3032 AG', 'mobil', 'Silver', 'Hari Purnomo', 36),
(34, 'BP 3033 AH', 'motor', 'Biru', 'Iqbal Maulana', 37),
(35, 'BP 3034 AI', 'mobil', 'Putih', 'Jefri Kurniawan', 38),
(36, 'BP 3035 AJ', 'motor', 'Hitam', 'Kurnia Setiawan', 39),
(37, 'BP 3036 AK', 'mobil', 'Abu-abu', 'Luthfi Hakim', 40),
(38, 'BP 3037 AL', 'motor', 'Merah', 'Mochamad Arif', 41),
(39, 'BP 3038 AM', 'mobil', 'Putih', 'Nugroho Saputro', 42),
(40, 'BP 3039 AN', 'motor', 'Hitam', 'Rama Saputra', 43),
(41, 'BP 3040 AO', 'mobil', 'Silver', 'Sandi Pratama', 44),
(42, 'BP 3041 AP', 'motor', 'Biru', 'Tri Wahyudi', 45),
(43, 'BP 3042 AQ', 'mobil', 'Putih', 'Yudha Prasetyo', 46),
(44, 'BP 3043 AR', 'motor', 'Hitam', 'Aditya Nugroho', 47),
(45, 'BP 3044 AS', 'mobil', 'Abu-abu', 'Bagas Kurnia', 48),
(46, 'BP 3045 AT', 'motor', 'Merah', 'Dani Firmansyah', 49),
(47, 'BP 3046 AU', 'mobil', 'Putih', 'Fikri Ramadhan', 50),
(48, 'BP 3047 AV', 'motor', 'Hitam', 'Hafiz Rahman', 51),
(49, 'BP 3048 AW', 'mobil', 'Silver', 'Ilham Pratama', 52),
(50, 'BP 3049 AX', 'motor', 'Biru', 'Rendi Saputra', 53),
(51, 'BP 3050 AY', 'mobil', 'Putih', 'Yoga Prananda', 54);

-- --------------------------------------------------------

--
-- Table structure for table `tb_log_aktivitas`
--

CREATE TABLE `tb_log_aktivitas` (
  `id_log` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `aktivitas` varchar(100) DEFAULT NULL,
  `waktu_aktivitas` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_log_aktivitas`
--

INSERT INTO `tb_log_aktivitas` (`id_log`, `id_user`, `aktivitas`, `waktu_aktivitas`) VALUES
(1, NULL, 'Gagal login - reCAPTCHA tidak valid', NULL),
(2, 1, 'Berhasil login sebagai admin', NULL),
(3, 1, 'Menambah user baru', NULL),
(4, 1, 'Soft delete user ID 4', NULL),
(5, 1, 'Berhasil login sebagai admin', NULL),
(6, 1, 'Berhasil login sebagai admin', NULL),
(7, 1, 'Berhasil login sebagai admin', NULL),
(8, 2, 'Berhasil login sebagai petugas', NULL),
(9, 1, 'Berhasil login sebagai admin', NULL),
(10, 3, 'Berhasil login sebagai owner', NULL),
(11, 2, 'Berhasil login sebagai petugas', NULL),
(12, 1, 'Berhasil login sebagai admin', NULL),
(13, 2, 'Berhasil login sebagai petugas', NULL),
(14, 1, 'Berhasil login sebagai admin', NULL),
(15, 2, 'Berhasil login sebagai petugas', NULL),
(16, 2, 'Berhasil login sebagai petugas', NULL),
(17, 1, 'Berhasil login sebagai admin', NULL),
(18, 2, 'Berhasil login sebagai petugas', NULL),
(19, 2, 'Berhasil login sebagai petugas', NULL),
(20, 2, 'Berhasil login sebagai petugas', NULL),
(21, 2, 'Berhasil login sebagai petugas', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_parkir`
--

CREATE TABLE `tb_parkir` (
  `id_parkir` int(11) NOT NULL,
  `id_kendaraan` int(11) DEFAULT NULL,
  `id_area` int(11) DEFAULT NULL,
  `waktu_masuk` datetime DEFAULT NULL,
  `waktu_keluar` datetime DEFAULT NULL,
  `durasi_menit` int(11) DEFAULT NULL,
  `total_bayar` decimal(10,0) DEFAULT 0,
  `status` enum('masuk','keluar') DEFAULT 'masuk'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_parkir`
--

INSERT INTO `tb_parkir` (`id_parkir`, `id_kendaraan`, `id_area`, `waktu_masuk`, `waktu_keluar`, `durasi_menit`, `total_bayar`, `status`) VALUES
(1, 1, 1, '2026-02-27 02:54:52', '2026-02-27 02:57:27', 3, 0, 'keluar'),
(2, 1, 1, '2026-02-27 02:57:51', '2026-02-27 03:24:02', 27, 2000, 'keluar'),
(3, 1, 1, '2026-02-27 02:58:04', '2026-02-27 03:24:55', 27, 2000, 'keluar'),
(4, 1, 1, '2026-02-27 03:25:12', '2026-02-27 03:52:17', 28, 2000, 'keluar'),
(6, 1, 1, '2026-02-27 04:18:41', '2026-02-27 04:24:08', 6, 2000, 'keluar'),
(7, 2, 1, '2026-02-27 08:41:58', '2026-02-27 08:43:02', 2, 0, 'keluar'),
(8, 2, 1, '2026-02-27 08:53:38', '2026-02-27 12:30:59', 218, 5000, 'keluar'),
(9, 4, 2, '2026-02-27 08:54:41', NULL, NULL, 0, 'masuk'),
(10, 6, 2, '2026-02-27 08:55:03', NULL, NULL, 0, 'masuk'),
(11, 8, 4, '2026-02-27 09:25:53', NULL, NULL, 0, 'masuk'),
(12, 3, 4, '2026-02-27 09:31:43', NULL, NULL, 0, 'masuk'),
(13, 16, 3, '2026-02-27 10:58:02', NULL, NULL, 0, 'masuk'),
(14, 2, 2, '2026-02-27 16:00:52', NULL, NULL, 0, 'masuk'),
(15, 20, 2, '2026-02-27 10:21:26', '2026-02-27 15:21:19', 300, 6000, 'keluar');

-- --------------------------------------------------------

--
-- Table structure for table `tb_tarif`
--

CREATE TABLE `tb_tarif` (
  `id_tarif` int(11) NOT NULL,
  `jenis_kendaraan` enum('motor','mobil','lainnya') DEFAULT NULL,
  `tarif_per_jam` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_tarif`
--

INSERT INTO `tb_tarif` (`id_tarif`, `jenis_kendaraan`, `tarif_per_jam`) VALUES
(1, 'motor', 2000),
(2, 'mobil', 3000),
(3, 'lainnya', 7000);

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi`
--

CREATE TABLE `tb_transaksi` (
  `id_parkir` int(11) NOT NULL,
  `id_kendaraan` int(11) DEFAULT NULL,
  `waktu_masuk` datetime DEFAULT NULL,
  `waktu_keluar` datetime DEFAULT NULL,
  `id_tarif` int(11) DEFAULT NULL,
  `durasi_jam` int(5) DEFAULT NULL,
  `biaya_total` decimal(10,0) DEFAULT NULL,
  `status` enum('masuk','keluar') DEFAULT 'masuk',
  `id_user` int(11) DEFAULT NULL,
  `id_area` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(50) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','petugas','owner') DEFAULT NULL,
  `status_aktif` tinyint(1) DEFAULT 1,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama_lengkap`, `username`, `password`, `role`, `status_aktif`, `deleted_at`) VALUES
(1, 'Admin', 'admin', '202cb962ac59075b964b07152d234b70', 'admin', 1, NULL),
(2, 'Petugas', 'petugas', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(3, 'Owner', 'owner', '202cb962ac59075b964b07152d234b70', 'owner', 1, NULL),
(4, 'Yaya', 'Petugas 2', '$2y$10$m60fXj8pqTB4HACTkDn2Ruj17VG/PvjXIO2/FwsoeLAHzl2me5BD6', 'petugas', 1, '2026-02-27 00:12:00'),
(5, 'Andi Saputra', 'andi.saputra', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(6, 'Budi Santoso', 'budi.santoso', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(7, 'Cahyo Pratama', 'cahyo.pratama', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(8, 'Dedi Kurniawan', 'dedi.kurniawan', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(9, 'Eko Prasetyo', 'eko.prasetyo', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(10, 'Fajar Hidayat', 'fajar.hidayat', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(11, 'Gilang Ramadhan', 'gilang.ramadhan', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(12, 'Hendra Wijaya', 'hendra.wijaya', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(13, 'Indra Gunawan', 'indra.gunawan', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(14, 'Joko Susilo', 'joko.susilo', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(15, 'Kevin Maulana', 'kevin.maulana', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(16, 'Lukman Hakim', 'lukman.hakim', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(17, 'Muhammad Rizky', 'muhammad.rizky', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(18, 'Nanda Prakoso', 'nanda.prakoso', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(19, 'Oki Setiawan', 'oki.setiawan', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(20, 'Putra Mahendra', 'putra.mahendra', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(21, 'Rizal Fahmi', 'rizal.fahmi', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(22, 'Satria Nugraha', 'satria.nugraha', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(23, 'Taufik Hidayat', 'taufik.hidayat', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(24, 'Umar Faruq', 'umar.faruq', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(25, 'Vino Pratama', 'vino.pratama', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(26, 'Wahyu Setiawan', 'wahyu.setiawan', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(27, 'Yogi Saputra', 'yogi.saputra', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(28, 'Zaki Ramadhan', 'zaki.ramadhan', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(29, 'Agus Salim', 'agus.salim', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(30, 'Bayu Aji', 'bayu.aji', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(31, 'Candra Wijaya', 'candra.wijaya', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(32, 'Dimas Prabowo', 'dimas.prabowo', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(33, 'Erwin Syahputra', 'erwin.syahputra', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(34, 'Farhan Akbar', 'farhan.akbar', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(35, 'Galih Pranata', 'galih.pranata', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(36, 'Hari Purnomo', 'hari.purnomo', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(37, 'Iqbal Maulana', 'iqbal.maulana', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(38, 'Jefri Kurniawan', 'jefri.kurniawan', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(39, 'Kurnia Setiawan', 'kurnia.setiawan', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(40, 'Luthfi Hakim', 'luthfi.hakim', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(41, 'Mochamad Arif', 'mochamad.arif', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(42, 'Nugroho Saputro', 'nugroho.saputro', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(43, 'Rama Saputra', 'rama.saputra', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(44, 'Sandi Pratama', 'sandi.pratama', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(45, 'Tri Wahyudi', 'tri.wahyudi', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(46, 'Yudha Prasetyo', 'yudha.prasetyo', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(47, 'Aditya Nugroho', 'aditya.nugroho', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(48, 'Bagas Kurnia', 'bagas.kurnia', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(49, 'Dani Firmansyah', 'dani.firmansyah', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(50, 'Fikri Ramadhan', 'fikri.ramadhan', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(51, 'Hafiz Rahman', 'hafiz.rahman', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(52, 'Ilham Pratama', 'ilham.pratama', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(53, 'Rendi Saputra', 'rendi.saputra', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL),
(54, 'Yoga Prananda', 'yoga.prananda', '202cb962ac59075b964b07152d234b70', 'petugas', 1, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_area_parkir`
--
ALTER TABLE `tb_area_parkir`
  ADD PRIMARY KEY (`id_area`);

--
-- Indexes for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `tb_parkir`
--
ALTER TABLE `tb_parkir`
  ADD PRIMARY KEY (`id_parkir`),
  ADD KEY `id_kendaraan` (`id_kendaraan`),
  ADD KEY `id_area` (`id_area`);

--
-- Indexes for table `tb_tarif`
--
ALTER TABLE `tb_tarif`
  ADD PRIMARY KEY (`id_tarif`);

--
-- Indexes for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD PRIMARY KEY (`id_parkir`),
  ADD KEY `id_kendaraan` (`id_kendaraan`),
  ADD KEY `id_tarif` (`id_tarif`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_area` (`id_area`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_area_parkir`
--
ALTER TABLE `tb_area_parkir`
  MODIFY `id_area` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  MODIFY `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tb_parkir`
--
ALTER TABLE `tb_parkir`
  MODIFY `id_parkir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tb_tarif`
--
ALTER TABLE `tb_tarif`
  MODIFY `id_tarif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  MODIFY `id_parkir` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=175;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  ADD CONSTRAINT `tb_kendaraan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  ADD CONSTRAINT `tb_log_aktivitas_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_parkir`
--
ALTER TABLE `tb_parkir`
  ADD CONSTRAINT `tb_parkir_ibfk_1` FOREIGN KEY (`id_kendaraan`) REFERENCES `tb_kendaraan` (`id_kendaraan`),
  ADD CONSTRAINT `tb_parkir_ibfk_2` FOREIGN KEY (`id_area`) REFERENCES `tb_area_parkir` (`id_area`);

--
-- Constraints for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD CONSTRAINT `tb_transaksi_ibfk_1` FOREIGN KEY (`id_kendaraan`) REFERENCES `tb_kendaraan` (`id_kendaraan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_transaksi_ibfk_2` FOREIGN KEY (`id_tarif`) REFERENCES `tb_tarif` (`id_tarif`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_transaksi_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_transaksi_ibfk_4` FOREIGN KEY (`id_area`) REFERENCES `tb_area_parkir` (`id_area`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
