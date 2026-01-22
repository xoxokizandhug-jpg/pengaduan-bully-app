-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 21, 2026 at 03:24 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pengaduan`
--

-- --------------------------------------------------------

--
-- Table structure for table `bukti`
--

CREATE TABLE `bukti` (
  `id_bukti` int(11) NOT NULL,
  `id_pengaduan` int(11) NOT NULL,
  `id_kesiswaan` int(11) DEFAULT NULL,
  `file` text NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bukti`
--

INSERT INTO `bukti` (`id_bukti`, `id_pengaduan`, `id_kesiswaan`, `file`, `deskripsi`, `created_at`) VALUES
(1, 5, NULL, 'uploads/bukti/1768997295_WhatsApp Image 2026-01-20 at 8.26.53 PM.jpeg', NULL, '2026-01-21 12:08:15'),
(2, 6, NULL, 'uploads/bukti/1768998620_WhatsApp Image 2026-01-20 at 8.26.53 PM.jpeg', NULL, '2026-01-21 12:30:20'),
(3, 8, NULL, 'uploads/bukti/1769003819_WhatsApp Image 2026-01-20 at 8.26.53 PM.jpeg', NULL, '2026-01-21 13:56:59'),
(4, 9, NULL, 'uploads/bukti/1769004723_Screenshot 2026-01-20 230734.png', NULL, '2026-01-21 14:12:03'),
(5, 10, NULL, 'uploads/bukti/1769004724_Screenshot 2026-01-20 230734.png', NULL, '2026-01-21 14:12:04');

-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE `chat` (
  `id_chat` int(11) NOT NULL,
  `id_pengaduan` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `pesan` text NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat`
--

INSERT INTO `chat` (`id_chat`, `id_pengaduan`, `id_user`, `pesan`, `created_at`) VALUES
(1, 1, 3, 'dd', '2026-01-20 15:41:07'),
(2, 1, 3, 'memang anaknya ya', '2026-01-20 15:41:16'),
(3, 1, 2, 'aduh anaknya udah dikelaurkan kasus selesai', '2026-01-20 15:42:00'),
(4, 2, 7, 'ada apa gerangan', '2026-01-20 16:06:31'),
(5, 2, 6, 'itu pak', '2026-01-20 16:06:59'),
(6, 5, 7, 'd', '2026-01-21 12:09:09'),
(7, 5, 7, 'j', '2026-01-21 12:19:06'),
(8, 5, 2, 'f', '2026-01-21 12:19:36'),
(9, 8, 11, 'hm', '2026-01-21 13:59:32'),
(10, 10, 2, 'fff', '2026-01-21 14:23:58');

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id_guru` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nik` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id_guru`, `id_user`, `nik`) VALUES
(1, 3, '3143444'),
(3, 7, '1412414'),
(4, 9, '44343'),
(5, 10, '11111111'),
(6, 14, '432424');

-- --------------------------------------------------------

--
-- Table structure for table `jurusan`
--

CREATE TABLE `jurusan` (
  `id_jurusan` int(11) NOT NULL,
  `nama_jurusan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jurusan`
--

INSERT INTO `jurusan` (`id_jurusan`, `nama_jurusan`) VALUES
(1, 'RPL'),
(2, 'AKL'),
(3, 'BDP');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int(11) NOT NULL,
  `nama_kelas` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`) VALUES
(1, 'RPL 12 A'),
(2, 'AKL 11 B'),
(3, 'sdssd'),
(4, 'RPL 10 C');

-- --------------------------------------------------------

--
-- Table structure for table `kesiswaan`
--

CREATE TABLE `kesiswaan` (
  `id_kesiswaan` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nik` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kesiswaan`
--

INSERT INTO `kesiswaan` (`id_kesiswaan`, `id_user`, `nik`) VALUES
(1, 2, '13214341'),
(2, 11, '2231233');

-- --------------------------------------------------------

--
-- Table structure for table `level`
--

CREATE TABLE `level` (
  `id_level` int(11) NOT NULL,
  `nama_level` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `level`
--

INSERT INTO `level` (`id_level`, `nama_level`) VALUES
(1, 'Admin'),
(2, 'Siswa'),
(3, 'Guru'),
(4, 'Kesiswaan');

-- --------------------------------------------------------

--
-- Table structure for table `log`
--

CREATE TABLE `log` (
  `id_log` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `activity` text NOT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `log`
--

INSERT INTO `log` (`id_log`, `id_user`, `activity`, `ip_address`, `created_at`) VALUES
(1, 1, 'Update Privileges', '127.0.0.1', '2026-01-20 15:07:58'),
(2, 1, 'Update Privileges', '127.0.0.1', '2026-01-20 15:08:05'),
(3, 1, 'Logout', '127.0.0.1', '2026-01-20 15:21:51'),
(4, 1, 'Login Success', '127.0.0.1', '2026-01-20 15:21:57'),
(5, 1, 'Create Kelas: RPL 12 A', '127.0.0.1', '2026-01-20 15:22:58'),
(6, 1, 'Create Kesiswaan: kesiswaan', '127.0.0.1', '2026-01-20 15:23:23'),
(7, 1, 'Create Guru: guru', '127.0.0.1', '2026-01-20 15:23:56'),
(8, 1, 'Create Jurusan: RPL', '127.0.0.1', '2026-01-20 15:24:37'),
(9, 1, 'Create Siswa: siswa', '127.0.0.1', '2026-01-20 15:25:53'),
(10, 1, 'Logout', '127.0.0.1', '2026-01-20 15:25:57'),
(11, 4, 'Login Success', '127.0.0.1', '2026-01-20 15:26:01'),
(12, 4, 'Logout', '127.0.0.1', '2026-01-20 15:26:07'),
(13, 2, 'Login Success', '127.0.0.1', '2026-01-20 15:26:15'),
(14, 1, 'Login Success', '127.0.0.1', '2026-01-20 15:26:28'),
(15, 1, 'Update Privileges', '127.0.0.1', '2026-01-20 15:27:54'),
(16, 1, 'Logout', '127.0.0.1', '2026-01-20 15:27:59'),
(17, 4, 'Login Success', '127.0.0.1', '2026-01-20 15:28:05'),
(18, 4, 'Membuat Pengaduan: pembullyan terhadap saya', '127.0.0.1', '2026-01-20 15:28:34'),
(19, 4, 'Logout', '127.0.0.1', '2026-01-20 15:29:03'),
(20, 2, 'Login Success', '127.0.0.1', '2026-01-20 15:29:11'),
(21, 2, 'Logout', '127.0.0.1', '2026-01-20 15:29:30'),
(22, 1, 'Login Success', '127.0.0.1', '2026-01-20 15:29:42'),
(23, 1, 'Logout', '127.0.0.1', '2026-01-20 15:33:25'),
(24, 3, 'Login Success', '127.0.0.1', '2026-01-20 15:33:33'),
(25, 3, 'Logout', '127.0.0.1', '2026-01-20 15:33:44'),
(26, 1, 'Login Success', '127.0.0.1', '2026-01-20 15:36:09'),
(27, 1, 'Logout', '127.0.0.1', '2026-01-20 15:40:22'),
(28, 3, 'Login Success', '127.0.0.1', '2026-01-20 15:40:31'),
(29, 3, 'Menyetujui Pengaduan ID: 1', '127.0.0.1', '2026-01-20 15:41:00'),
(30, 3, 'Mengirim Pesan pada Pengaduan ID: 1', '127.0.0.1', '2026-01-20 15:41:07'),
(31, 3, 'Mengirim Pesan pada Pengaduan ID: 1', '127.0.0.1', '2026-01-20 15:41:16'),
(32, 3, 'Logout', '127.0.0.1', '2026-01-20 15:41:24'),
(33, 2, 'Login Success', '127.0.0.1', '2026-01-20 15:41:31'),
(34, 2, 'Mengirim Pesan pada Pengaduan ID: 1', '127.0.0.1', '2026-01-20 15:42:00'),
(35, 2, 'Menyelesaikan Pengaduan ID: 1', '127.0.0.1', '2026-01-20 15:42:14'),
(36, 2, 'Logout', '127.0.0.1', '2026-01-20 15:42:26'),
(37, 1, 'Login Success', '127.0.0.1', '2026-01-20 15:42:35'),
(38, 1, 'Create Guru: siswa1', '127.0.0.1', '2026-01-20 16:02:16'),
(39, 1, 'Delete Guru: siswa1', '127.0.0.1', '2026-01-20 16:02:52'),
(40, 1, 'Create Siswa: siswa1', '127.0.0.1', '2026-01-20 16:03:11'),
(41, 1, 'Create Guru: guru1', '127.0.0.1', '2026-01-20 16:03:33'),
(42, 1, 'Create Jurusan: AKL', '127.0.0.1', '2026-01-20 16:04:13'),
(43, 1, 'Create Kelas: AKL 11 B', '127.0.0.1', '2026-01-20 16:04:19'),
(44, 1, 'Update Siswa: siswa1', '127.0.0.1', '2026-01-20 16:04:43'),
(45, 1, 'Logout', '127.0.0.1', '2026-01-20 16:04:44'),
(46, 6, 'Login Success', '127.0.0.1', '2026-01-20 16:04:52'),
(47, 6, 'Membuat Pengaduan: mental rusak', '127.0.0.1', '2026-01-20 16:05:28'),
(48, 6, 'Logout', '127.0.0.1', '2026-01-20 16:05:51'),
(49, 7, 'Login Success', '127.0.0.1', '2026-01-20 16:05:56'),
(50, 7, 'Menyetujui Pengaduan ID: 2', '127.0.0.1', '2026-01-20 16:06:06'),
(51, 7, 'Mengirim Pesan pada Pengaduan ID: 2', '127.0.0.1', '2026-01-20 16:06:31'),
(52, 7, 'Logout', '127.0.0.1', '2026-01-20 16:06:40'),
(53, 6, 'Login Success', '127.0.0.1', '2026-01-20 16:06:50'),
(54, 6, 'Mengirim Pesan pada Pengaduan ID: 2', '127.0.0.1', '2026-01-20 16:06:59'),
(55, 6, 'Logout', '127.0.0.1', '2026-01-20 16:07:01'),
(56, 2, 'Login Success', '127.0.0.1', '2026-01-20 16:07:06'),
(57, 1, 'Login Success', '127.0.0.1', '2026-01-21 11:23:20'),
(58, 1, 'Logout', '127.0.0.1', '2026-01-21 11:24:18'),
(59, 6, 'Login Success', '127.0.0.1', '2026-01-21 11:24:23'),
(60, 6, 'Membuat Pengaduan: pendorongan diri saya', '127.0.0.1', '2026-01-21 11:24:51'),
(61, 6, 'Membuat Pengaduan: dssd', '127.0.0.1', '2026-01-21 12:08:15'),
(62, 6, 'Logout', '127.0.0.1', '2026-01-21 12:08:37'),
(63, 7, 'Login Success', '127.0.0.1', '2026-01-21 12:08:44'),
(64, 7, 'Menyetujui Pengaduan ID: 5', '127.0.0.1', '2026-01-21 12:09:00'),
(65, 7, 'Mengirim Pesan pada Pengaduan ID: 5', '127.0.0.1', '2026-01-21 12:09:09'),
(66, 7, 'Mengirim Pesan pada Pengaduan ID: 5', '127.0.0.1', '2026-01-21 12:19:06'),
(67, 7, 'Logout', '127.0.0.1', '2026-01-21 12:19:08'),
(68, 2, 'Login Success', '127.0.0.1', '2026-01-21 12:19:16'),
(69, 2, 'Mengirim Pesan pada Pengaduan ID: 5', '127.0.0.1', '2026-01-21 12:19:36'),
(70, 2, 'Menyelesaikan Pengaduan ID: 5', '127.0.0.1', '2026-01-21 12:19:44'),
(71, 2, 'Logout', '127.0.0.1', '2026-01-21 12:21:08'),
(72, 1, 'Login Success', '127.0.0.1', '2026-01-21 12:22:37'),
(73, 1, 'Create Kelas: sdssd', '127.0.0.1', '2026-01-21 12:23:06'),
(74, 1, 'Logout', '127.0.0.1', '2026-01-21 12:23:37'),
(75, 1, 'Login Success', '127.0.0.1', '2026-01-21 12:23:56'),
(76, 1, 'Create Siswa: siswa2', '127.0.0.1', '2026-01-21 12:25:13'),
(77, 1, 'Logout', '127.0.0.1', '2026-01-21 12:25:19'),
(78, 8, 'Login Success', '127.0.0.1', '2026-01-21 12:25:24'),
(79, 8, 'Membuat Pengaduan: ewe', '127.0.0.1', '2026-01-21 12:30:20'),
(80, 8, 'Logout', '127.0.0.1', '2026-01-21 12:30:32'),
(81, 1, 'Login Success', '127.0.0.1', '2026-01-21 12:30:38'),
(82, 1, 'Create Guru: guru2', '127.0.0.1', '2026-01-21 12:31:12'),
(83, 1, 'Logout', '127.0.0.1', '2026-01-21 12:31:21'),
(84, 9, 'Login Success', '127.0.0.1', '2026-01-21 12:31:27'),
(85, 9, 'Logout', '127.0.0.1', '2026-01-21 12:31:36'),
(86, 1, 'Login Success', '127.0.0.1', '2026-01-21 12:31:47'),
(87, 1, 'Logout', '127.0.0.1', '2026-01-21 12:32:11'),
(88, 9, 'Login Success', '127.0.0.1', '2026-01-21 12:32:16'),
(89, 9, 'Logout', '127.0.0.1', '2026-01-21 12:32:24'),
(90, 8, 'Login Success', '127.0.0.1', '2026-01-21 12:32:33'),
(91, 8, 'Membuat Pengaduan: d', '127.0.0.1', '2026-01-21 12:32:39'),
(92, 8, 'Logout', '127.0.0.1', '2026-01-21 12:32:40'),
(93, 9, 'Login Success', '127.0.0.1', '2026-01-21 12:32:45'),
(94, 9, 'Logout', '127.0.0.1', '2026-01-21 12:33:01'),
(95, 1, 'Login Success', '127.0.0.1', '2026-01-21 12:33:25'),
(96, 1, 'Logout', '127.0.0.1', '2026-01-21 13:47:56'),
(97, 1, 'Login Success', '127.0.0.1', '2026-01-21 13:48:11'),
(98, 1, 'Update Privileges', '127.0.0.1', '2026-01-21 13:51:24'),
(99, 4, 'Login Success', '127.0.0.1', '2026-01-21 13:51:40'),
(100, 4, 'Logout', '127.0.0.1', '2026-01-21 13:52:46'),
(101, 1, 'Login Success', '127.0.0.1', '2026-01-21 13:52:53'),
(102, 1, 'Update Privileges', '127.0.0.1', '2026-01-21 13:52:57'),
(103, 1, 'Create Guru: tes1', '127.0.0.1', '2026-01-21 13:53:17'),
(104, 1, 'Update Guru: guru3', '127.0.0.1', '2026-01-21 13:53:46'),
(105, 1, 'Create Kesiswaan: kesiswaan3', '127.0.0.1', '2026-01-21 13:54:06'),
(106, 1, 'Create Kelas: RPL 10 C', '127.0.0.1', '2026-01-21 13:54:16'),
(107, 1, 'Create Jurusan: BDP', '127.0.0.1', '2026-01-21 13:54:21'),
(108, 1, 'Create Siswa: siswa3', '127.0.0.1', '2026-01-21 13:56:41'),
(109, 1, 'Logout', '127.0.0.1', '2026-01-21 13:56:46'),
(110, 12, 'Login Success', '127.0.0.1', '2026-01-21 13:56:51'),
(111, 12, 'Membuat Pengaduan: dsdd', '127.0.0.1', '2026-01-21 13:56:59'),
(112, 12, 'Logout', '127.0.0.1', '2026-01-21 13:57:06'),
(113, 11, 'Login Success', '127.0.0.1', '2026-01-21 13:57:19'),
(114, 11, 'Logout', '127.0.0.1', '2026-01-21 13:58:18'),
(115, 10, 'Login Success', '127.0.0.1', '2026-01-21 13:58:23'),
(116, 10, 'Menyetujui Pengaduan ID: 8', '127.0.0.1', '2026-01-21 13:58:38'),
(117, 10, 'Logout', '127.0.0.1', '2026-01-21 13:58:48'),
(118, 11, 'Login Success', '127.0.0.1', '2026-01-21 13:59:22'),
(119, 11, 'Mengirim Pesan pada Pengaduan ID: 8', '127.0.0.1', '2026-01-21 13:59:33'),
(120, 11, 'Logout', '127.0.0.1', '2026-01-21 14:02:15'),
(121, 1, 'Login Success', '127.0.0.1', '2026-01-21 14:02:22'),
(122, 1, 'Update Menu: Jurusan', '127.0.0.1', '2026-01-21 14:04:20'),
(123, 1, 'Update Menu: Jurusan', '127.0.0.1', '2026-01-21 14:04:46'),
(124, 1, 'Create Siswa: joss', '127.0.0.1', '2026-01-21 14:10:47'),
(125, 1, 'Create Guru: bafake', '127.0.0.1', '2026-01-21 14:11:09'),
(126, 1, 'Logout', '127.0.0.1', '2026-01-21 14:11:45'),
(127, 13, 'Login Success', '127.0.0.1', '2026-01-21 14:11:51'),
(128, 13, 'Membuat Pengaduan: tes', '127.0.0.1', '2026-01-21 14:12:03'),
(129, 13, 'Membuat Pengaduan: tes', '127.0.0.1', '2026-01-21 14:12:04'),
(130, 13, 'Logout', '127.0.0.1', '2026-01-21 14:12:06'),
(131, 14, 'Login Success', '127.0.0.1', '2026-01-21 14:12:15'),
(132, 14, 'Logout', '127.0.0.1', '2026-01-21 14:12:24'),
(133, 1, 'Login Success', '127.0.0.1', '2026-01-21 14:12:40'),
(134, 1, 'Update Siswa: joss', '127.0.0.1', '2026-01-21 14:12:59'),
(135, 1, 'Logout', '127.0.0.1', '2026-01-21 14:13:28'),
(136, 14, 'Login Success', '127.0.0.1', '2026-01-21 14:13:35'),
(137, 14, 'Logout', '127.0.0.1', '2026-01-21 14:14:21'),
(138, 1, 'Login Success', '127.0.0.1', '2026-01-21 14:14:25'),
(139, 1, 'Logout', '127.0.0.1', '2026-01-21 14:21:21'),
(140, 14, 'Login Success', '127.0.0.1', '2026-01-21 14:21:27'),
(141, 14, 'Logout', '127.0.0.1', '2026-01-21 14:21:38'),
(142, 1, 'Login Success', '127.0.0.1', '2026-01-21 14:21:49'),
(143, 1, 'Update Siswa: joss', '127.0.0.1', '2026-01-21 14:22:13'),
(144, 1, 'Logout', '127.0.0.1', '2026-01-21 14:22:29'),
(145, 14, 'Login Success', '127.0.0.1', '2026-01-21 14:22:39'),
(146, 14, 'Menyetujui Pengaduan ID: 10', '127.0.0.1', '2026-01-21 14:22:46'),
(147, 14, 'Logout', '127.0.0.1', '2026-01-21 14:22:50'),
(148, 1, 'Login Success', '127.0.0.1', '2026-01-21 14:22:55'),
(149, 1, 'Logout', '127.0.0.1', '2026-01-21 14:23:44'),
(150, 2, 'Login Success', '127.0.0.1', '2026-01-21 14:23:51'),
(151, 2, 'Mengirim Pesan pada Pengaduan ID: 10', '127.0.0.1', '2026-01-21 14:23:58'),
(152, 2, 'Logout', '127.0.0.1', '2026-01-21 14:24:15');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_menu` int(11) NOT NULL,
  `nama_menu` varchar(255) NOT NULL,
  `url` text NOT NULL,
  `icon` text DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id_menu`, `nama_menu`, `url`, `icon`, `parent_id`) VALUES
(1, 'Dashboard', 'dashboard', 'home', NULL),
(2, 'User', 'user', 'users', NULL),
(3, 'Level', 'level', 'layers', NULL),
(4, 'Log All', 'log-all', 'list', NULL),
(5, 'Menu', 'menu', 'grid', NULL),
(6, 'Hak Akses Menu', 'privileges', 'settings', NULL),
(7, 'Siswa', 'siswa', 'user', NULL),
(8, 'Guru', 'guru', 'user-check', NULL),
(9, 'Kesiswaan', 'kesiswaan', 'user-plus', NULL),
(10, 'Kelas', 'kelas', 'book', NULL),
(11, 'Jurusan', 'jurusan', 'briefcase', NULL),
(12, 'Rombel', 'rombel', 'users', NULL),
(13, 'Pengaduan', 'pengaduan', 'alert-circle', NULL),
(14, 'Log', 'log', 'file-text', NULL),
(15, 'Laporan', 'laporan', 'printer', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2025_01_20_000000_create_all_tables', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pengaduan`
--

CREATE TABLE `pengaduan` (
  `id_pengaduan` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengaduan`
--

INSERT INTO `pengaduan` (`id_pengaduan`, `id_siswa`, `judul`, `deskripsi`, `status`, `tanggal`, `created_at`, `updated_at`) VALUES
(1, 1, 'pembullyan terhadap saya', 'ada yang bully aku aku ga mau dia disekolah ini', 'Selesai', '2026-01-20', '2026-01-20 15:28:34', '2026-01-20 15:42:14'),
(2, 2, 'mental rusak', 'mental saya rusak karena siti', 'Disetujui Walikelas', '2026-01-20', '2026-01-20 16:05:28', '2026-01-20 16:06:06'),
(3, 2, 'pendorongan diri saya', 'ada yang dorong saya', 'Menunggu Persetujuan', '2026-01-21', '2026-01-21 11:24:51', '2026-01-21 11:24:51'),
(4, 2, 'maslaah besar tolonmg', 'ada yang buat masalah besaa', 'Menunggu Persetujuan', '2026-01-21', '2026-01-21 11:38:52', '2026-01-21 11:38:52'),
(5, 2, 'dssd', 'dsds', 'Selesai', '2026-01-21', '2026-01-21 12:08:15', '2026-01-21 12:19:44'),
(6, 3, 'ewe', 'ewwe', 'Menunggu Persetujuan', '2026-01-21', '2026-01-21 12:30:20', '2026-01-21 12:30:20'),
(7, 3, 'd', 'd', 'Menunggu Persetujuan', '2026-01-21', '2026-01-21 12:32:39', '2026-01-21 12:32:39'),
(8, 4, 'dsdd', 'dd', 'Ditindak Kesiswaan', '2026-01-21', '2026-01-21 13:56:59', '2026-01-21 13:59:33'),
(9, 5, 'tes', 'tes', 'Menunggu Persetujuan', '2026-01-21', '2026-01-21 14:12:03', '2026-01-21 14:12:03'),
(10, 5, 'tes', 'tes', 'Ditindak Kesiswaan', '2026-01-21', '2026-01-21 14:12:04', '2026-01-21 14:23:58');

-- --------------------------------------------------------

--
-- Table structure for table `persetujuan_wali`
--

CREATE TABLE `persetujuan_wali` (
  `id_persetujuan` int(11) NOT NULL,
  `id_pengaduan` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `status` varchar(255) NOT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `persetujuan_wali`
--

INSERT INTO `persetujuan_wali` (`id_persetujuan`, `id_pengaduan`, `id_guru`, `status`, `catatan`, `tanggal`) VALUES
(1, 1, 1, 'Disetujui', 'stelah bapak cek kebanrnya memang betul kamu dibully, akan saya teruskan ke kesiswaan ya nak', '2026-01-20'),
(2, 2, 3, 'Disetujui', NULL, '2026-01-20'),
(3, 5, 3, 'Disetujui', 'oke asli ya', '2026-01-21'),
(4, 8, 5, 'Disetujui', 'dd', '2026-01-21'),
(5, 10, 6, 'Disetujui', 'ff', '2026-01-21');

-- --------------------------------------------------------

--
-- Table structure for table `privileges`
--

CREATE TABLE `privileges` (
  `id_privileges` int(11) NOT NULL,
  `id_level` int(11) NOT NULL,
  `id_menu` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `privileges`
--

INSERT INTO `privileges` (`id_privileges`, `id_level`, `id_menu`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(4, 1, 4),
(5, 1, 5),
(6, 1, 6),
(8, 1, 8),
(9, 1, 9),
(10, 1, 10),
(11, 1, 11),
(12, 1, 12),
(13, 1, 13),
(14, 1, 14),
(15, 1, 15),
(16, 1, 7),
(17, 2, 1),
(18, 2, 13),
(19, 2, 14),
(20, 3, 1),
(21, 3, 13),
(22, 3, 14),
(23, 4, 1),
(24, 4, 13),
(25, 4, 14);

-- --------------------------------------------------------

--
-- Table structure for table `rombel`
--

CREATE TABLE `rombel` (
  `id_rombel` int(11) NOT NULL,
  `id_guru` int(11) DEFAULT NULL,
  `id_kelas` int(11) NOT NULL,
  `id_jurusan` int(11) NOT NULL,
  `nama_rombel` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rombel`
--

INSERT INTO `rombel` (`id_rombel`, `id_guru`, `id_kelas`, `id_jurusan`, `nama_rombel`) VALUES
(1, 1, 1, 1, 'Kelas 12 RPL A'),
(2, 3, 2, 2, 'Kelas 11 AKL B'),
(3, 3, 3, 2, 'dsaas'),
(4, 4, 3, 2, 'dkdskas'),
(5, 5, 4, 1, 'Kelas RPL 10 C'),
(6, 6, 1, 1, 'Kelas bafake');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_rombel` int(11) DEFAULT NULL,
  `nis` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `id_user`, `id_rombel`, `nis`) VALUES
(1, 4, 1, '12212221'),
(2, 6, 2, '21412342354'),
(3, 8, 3, '213123'),
(4, 12, 5, '23112312123'),
(5, 13, 6, '23424234');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `foto` text DEFAULT NULL,
  `level` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `nama`, `foto`, `level`) VALUES
(1, 'admin', '$2y$12$SawmLpR9XsWilFjIHuRzKej5xNglR7YZT3Pvw9lL.LEpwohd/mZ4C', 'Administrator', NULL, 1),
(2, 'kesiswaan', '$2y$12$/QQ.Qp.YMrt961D61OkdXeR/LSDTj8Y/us7UXLtS1e/CqfbueEPRm', 'kesiswaan', NULL, 4),
(3, 'guru', '$2y$12$XsVqNfInsZiNObSiQtK0cu3ZRM6Wu5/L6sj6PRltLG.N7IxO/2ahe', 'guru', NULL, 3),
(4, 'siswa', '$2y$12$yzsmSr0.82hFTxVKqPl4Z.iOeDzcYzKJ5z/bqIbZpCHw3VTkF5.fG', 'siswa', NULL, 2),
(6, 'siswa1', '$2y$12$1irV37N.rrAhAWkP1u84duD952jI.yYOTVC1JS5bdKOhD6FGfrsH6', 'siswa1', NULL, 2),
(7, 'guru1', '$2y$12$L1Wm6g8pG/K.q7sr4UjQ3ev2FcMv.BKI3OaJbDW1C3QPqVLIyHMrW', 'guru1', NULL, 3),
(8, 'siswa2', '$2y$12$lNrAd0pEK.I1cEiNNhwZsuokKN7/96hQTjqQrH92hrHsZXmE3bxuu', 'siswa2', NULL, 2),
(9, 'guru2', '$2y$12$8jdc6Vog/t7iYuAAxME6uea81HtOc/HvqUHjwRw45oqdXwPJ/tnoy', 'guru2', NULL, 3),
(10, 'guru3', '$2y$12$QyV8giIMj6es2jPZClyHBu.yIspdxtdWFby9UCcXRXcVbAzLGxr4m', 'guru3', NULL, 3),
(11, 'kesiswaan3', '$2y$12$P9uwO7I3E3K5XbcOyAmboeDxu2wiZfVH4bofUUvr4Zz4Es5a6svW6', 'kesiswaan3', NULL, 4),
(12, 'siswa3', '$2y$12$/w6yuMPoayFfDdJRc.p7FOTcI4wUQVxNbqhJabaBUH7HwImfMXewe', 'siswa3', NULL, 2),
(13, 'joss', '$2y$12$bW6ufCQ/U93Q9uqj4VpYLOKg5RpOOxqL/qdmTGuuhP2aXe6IOgPLi', 'joss', NULL, 2),
(14, 'bafake', '$2y$12$VGQpxxHZFAL3kNKZ1MiXN./qj9R163ADcPh7/HUNBU6/91FSK/hNO', 'bafake', NULL, 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bukti`
--
ALTER TABLE `bukti`
  ADD PRIMARY KEY (`id_bukti`);

--
-- Indexes for table `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`id_chat`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id_guru`),
  ADD UNIQUE KEY `guru_id_user_unique` (`id_user`),
  ADD UNIQUE KEY `guru_nik_unique` (`nik`);

--
-- Indexes for table `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`id_jurusan`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `kesiswaan`
--
ALTER TABLE `kesiswaan`
  ADD PRIMARY KEY (`id_kesiswaan`),
  ADD UNIQUE KEY `kesiswaan_id_user_unique` (`id_user`),
  ADD UNIQUE KEY `kesiswaan_nik_unique` (`nik`);

--
-- Indexes for table `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id_level`);

--
-- Indexes for table `log`
--
ALTER TABLE `log`
  ADD PRIMARY KEY (`id_log`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id_pengaduan`);

--
-- Indexes for table `persetujuan_wali`
--
ALTER TABLE `persetujuan_wali`
  ADD PRIMARY KEY (`id_persetujuan`);

--
-- Indexes for table `privileges`
--
ALTER TABLE `privileges`
  ADD PRIMARY KEY (`id_privileges`);

--
-- Indexes for table `rombel`
--
ALTER TABLE `rombel`
  ADD PRIMARY KEY (`id_rombel`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD UNIQUE KEY `siswa_id_user_unique` (`id_user`),
  ADD UNIQUE KEY `siswa_nis_unique` (`nis`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bukti`
--
ALTER TABLE `bukti`
  MODIFY `id_bukti` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `chat`
--
ALTER TABLE `chat`
  MODIFY `id_chat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id_guru` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jurusan`
--
ALTER TABLE `jurusan`
  MODIFY `id_jurusan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kesiswaan`
--
ALTER TABLE `kesiswaan`
  MODIFY `id_kesiswaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `level`
--
ALTER TABLE `level`
  MODIFY `id_level` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `log`
--
ALTER TABLE `log`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id_pengaduan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `persetujuan_wali`
--
ALTER TABLE `persetujuan_wali`
  MODIFY `id_persetujuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `privileges`
--
ALTER TABLE `privileges`
  MODIFY `id_privileges` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `rombel`
--
ALTER TABLE `rombel`
  MODIFY `id_rombel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
