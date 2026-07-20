-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Jul 2026 pada 23.56
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sdn_cimuning_3`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admins`
--

CREATE TABLE `admins` (
  `id_admin` int(10) UNSIGNED NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `class` varchar(50) DEFAULT NULL,
  `role` enum('superadmin','admin','user') NOT NULL DEFAULT 'user',
  `is_blacklisted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `admins`
--

INSERT INTO `admins` (`id_admin`, `email`, `password`, `name`, `class`, `role`, `is_blacklisted`, `created_at`, `updated_at`) VALUES
(1, 'admin@sdnpadurenan1.sch.id', '$2y$10$gXq.32T21mH6Xf2Mug/88exg.xGfe7pms4oP5iBvF3h7M02f5aW/i', 'Admin SDN Padurenan 1', NULL, 'superadmin', 0, '2026-06-12 15:17:22', '2026-06-12 15:17:22'),
(5, 'siswapintar@sdn.ac.id', '$2y$10$OkUggC2uR6B4DpwG0bLmMOEiyT5f1pDV3UkBLNSYOa.dLaufY9hrW', 'siswa 1', '3-A', 'user', 0, '2026-06-15 08:49:59', '2026-07-05 15:38:28'),
(6, 'siswa2@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Siswa Kedua', '4-A', 'user', 0, '2026-06-24 15:04:29', '2026-06-24 15:04:29'),
(7, 'siswa3@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Siswa Ketiga', '5-B', 'user', 0, '2026-06-24 15:04:29', '2026-06-24 15:04:29'),
(8, 'siswa4@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Siswa Keempat', '6-A', 'user', 0, '2026-06-24 15:04:29', '2026-06-24 15:04:29'),
(9, 'siswa5@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Siswa Kelima', '6-B', 'user', 0, '2026-06-24 15:04:29', '2026-06-24 15:04:29'),
(10, 'siswa6@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Siswa Keenam', '4-B', 'user', 0, '2026-06-24 15:04:29', '2026-06-24 15:04:29'),
(11, 'siswa7@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Siswa Ketujuh', '5-A', 'user', 0, '2026-06-24 15:04:29', '2026-07-05 00:57:16'),
(12, 'budi@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Budi Santoso', '4-A', 'user', 1, '2026-06-24 15:05:24', '2026-07-05 14:10:40'),
(13, 'siti@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Siti Aminah', '5-B', 'user', 1, '2026-06-24 15:05:24', '2026-07-05 14:10:40'),
(14, 'rian@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Rian Hidayat', '6-A', 'user', 1, '2026-06-24 15:05:24', '2026-07-07 01:25:01'),
(15, 'lani@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Lani Wijaya', '3-A', 'user', 0, '2026-06-24 15:05:24', '2026-06-24 15:05:24'),
(16, 'dewi@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Dewi Sartika', '4-B', 'user', 1, '2026-06-24 15:05:24', '2026-07-07 01:25:01'),
(17, 'adi@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Adi Saputra', '5-A', 'user', 0, '2026-06-24 15:05:24', '2026-07-05 00:54:00'),
(18, 'fitri@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Fitriani', '6-B', 'user', 1, '2026-06-24 15:05:24', '2026-07-05 14:10:40'),
(19, 'gani@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Gani Kusuma', '2-A', 'user', 0, '2026-06-24 15:05:24', '2026-06-24 15:05:24'),
(20, 'hana@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Hana Maulida', '1-A', 'user', 1, '2026-06-24 15:05:24', '2026-07-06 13:40:57'),
(21, 'joni@sdn.ac.id', '$2y$10$UYT0QuxxeiyE3.pwU8YGXuXL7Ac6avYSf.7yDJGhPJCbfv7O2rxRm', 'Joni Iskandar', '3-B', 'user', 0, '2026-06-24 15:05:24', '2026-06-24 15:05:24'),
(43, 'admin@gmail.com', '$2y$10$tu7x.FY3C06M3JpJ9a4cH.ZjtMA5IFM4iA32zQeCNxgnoSDUKa32O', 'admin', '3-A', 'superadmin', 0, '2026-06-30 07:42:25', '2026-06-30 07:42:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `books`
--

CREATE TABLE `books` (
  `id_book` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(150) DEFAULT NULL,
  `category` enum('Buku Materi','Kamus','Novel','Buku Cerita') NOT NULL,
  `grade_class` varchar(50) NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `price` int(11) NOT NULL DEFAULT 0,
  `qty` int(11) NOT NULL DEFAULT 1,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `books`
--

INSERT INTO `books` (`id_book`, `title`, `author`, `category`, `grade_class`, `cover_image`, `price`, `qty`, `is_available`, `created_at`, `updated_at`) VALUES
(1, 'E-Plus PAI & Budi Pekerti Kelas 1', 'Erviana Nur Izzati, dkk', 'Buku Materi', 'Kelas 1', 'assets/picture/book/buku_materi/eplus_pai.jpeg', 107000, 10, 1, '2026-06-20 16:19:57', '2026-06-20 16:19:57'),
(2, 'E-Plus PAI & Budi Pekerti Kelas 2', 'Erviana Nur Izzati, dkk', 'Buku Materi', 'Kelas 2', 'assets/picture/book/buku_materi/eplus_pai.jpeg', 107000, 10, 1, '2026-06-20 16:19:57', '2026-06-20 16:19:57'),
(3, 'E-Plus PAI & Budi Pekerti Kelas 3', 'Erviana Nur Izzati, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/eplus_pai.jpeg', 107000, 10, 1, '2026-06-20 16:19:57', '2026-06-20 16:19:57'),
(4, 'E-Plus PAI & Budi Pekerti Kelas 4', 'Erviana Nur Izzati, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/eplus_pai.jpeg', 116000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(5, 'E-Plus PAI & Budi Pekerti Kelas 5', 'Erviana Nur Izzati, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/eplus_pai.jpeg', 116000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(6, 'E-Plus PAI & Budi Pekerti Kelas 6', 'Erviana Nur Izzati, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/eplus_pai.jpeg', 116000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(7, 'E-Plus Pendidikan Pancasila Kelas 1', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 1', 'assets/picture/book/buku_materi/eplus_pancasila.jpeg', 105000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(8, 'E-Plus Pendidikan Pancasila Kelas 2', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 2', 'assets/picture/book/buku_materi/eplus_pancasila.jpeg', 105000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(9, 'E-Plus Pendidikan Pancasila Kelas 3', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/eplus_pancasila.jpeg', 105000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(10, 'E-Plus Pendidikan Pancasila Kelas 4', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/eplus_pancasila.jpeg', 107000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(11, 'E-Plus Pendidikan Pancasila Kelas 5', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/eplus_pancasila.jpeg', 107000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(12, 'E-Plus Pendidikan Pancasila Kelas 6', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/eplus_pancasila.jpeg', 107000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(13, 'E-Plus Bahasa Indonesia Kelas 1', 'Sekar Galuh P L, dkk', 'Buku Materi', 'Kelas 1', 'assets/picture/book/buku_materi/eplus_indonesia.jpeg', 119000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(14, 'E-Plus Bahasa Indonesia Kelas 2', 'Sekar Galuh P L, dkk', 'Buku Materi', 'Kelas 2', 'assets/picture/book/buku_materi/eplus_indonesia.jpeg', 119000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(15, 'E-Plus Bahasa Indonesia Kelas 3', 'Sekar Galuh P L, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/eplus_indonesia.jpeg', 119000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(16, 'E-Plus Bahasa Indonesia Kelas 4', 'Sekar Galuh P L, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/eplus_indonesia.jpeg', 123000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(17, 'E-Plus Bahasa Indonesia Kelas 5', 'Sekar Galuh P L, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/eplus_indonesia.jpeg', 123000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(18, 'E-Plus Bahasa Indonesia Kelas 6', 'Sekar Galuh P L, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/eplus_indonesia.jpeg', 119000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(19, 'E-Plus Bahasa Inggris Kelas 3', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/eplus_inggris.jpeg', 119000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(20, 'E-Plus Bahasa Inggris Kelas 4', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/eplus_inggris.jpeg', 116000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(21, 'E-Plus Bahasa Inggris Kelas 5', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/eplus_inggris.jpeg', 119000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(22, 'E-Plus Bahasa Inggris Kelas 6', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/eplus_inggris.jpeg', 119000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(23, 'E-Plus IPAS Kelas 3', 'Annisa Kusumaningrum, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/eplus_ipas.jpeg', 119000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(24, 'E-Plus IPAS Kelas 4', 'Annisa Kusumaningrum, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/eplus_ipas.jpeg', 119000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(25, 'E-Plus IPAS Kelas 5', 'Annisa Kusumaningrum, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/eplus_ipas.jpeg', 119000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(26, 'E-Plus IPAS Kelas 6', 'Annisa Kusumaningrum, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/eplus_ipas.jpeg', 121000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(27, 'E-Plus Matematika Kelas 1', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 1', 'assets/picture/book/buku_materi/eplus_matematika.jpeg', 119000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(28, 'E-Plus Matematika Kelas 2', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 2', 'assets/picture/book/buku_materi/eplus_matematika.jpeg', 119000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(29, 'E-Plus Matematika Kelas 3', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/eplus_matematika.jpeg', 119000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(30, 'E-Plus Matematika Kelas 4', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/eplus_matematika.jpeg', 123000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(31, 'E-Plus Matematika Kelas 5', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/eplus_matematika.jpeg', 121000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(32, 'E-Plus Matematika Kelas 6', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/eplus_matematika.jpeg', 123000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(33, 'E-Plus Bahasa Arab Kelas 1', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 1', 'assets/picture/book/buku_materi/eplus_islamic_arab.jpeg', 107000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(34, 'E-Plus Bahasa Arab Kelas 2', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 2', 'assets/picture/book/buku_materi/eplus_islamic_arab.jpeg', 107000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(35, 'E-Plus Bahasa Arab Kelas 3', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/eplus_islamic_arab.jpeg', 107000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(36, 'E-Plus Bahasa Arab Kelas 4', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/eplus_islamic_arab.jpeg', 116000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(37, 'E-Plus Bahasa Arab Kelas 5', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/eplus_islamic_arab.jpeg', 116000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(38, 'E-Plus Bahasa Arab Kelas 6', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/eplus_islamic_arab.jpeg', 116000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(39, 'E-Plus Fiqih Kelas 1', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 1', 'assets/picture/book/buku_materi/eplus_islamic_fiqih.jpeg', 107000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(40, 'E-Plus Fiqih Kelas 2', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 2', 'assets/picture/book/buku_materi/eplus_islamic_fiqih.jpeg', 107000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(41, 'E-Plus Fiqih Kelas 3', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/eplus_islamic_fiqih.jpeg', 107000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(42, 'E-Plus Fiqih Kelas 4', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/eplus_islamic_fiqih.jpeg', 116000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(43, 'E-Plus Fiqih Kelas 5', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/eplus_islamic_fiqih.jpeg', 116000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(44, 'E-Plus Fiqih Kelas 6', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/eplus_islamic_fiqih.jpeg', 116000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(45, 'E-Plus Qurdis Kelas 1', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 1', 'assets/picture/book/buku_materi/eplus_islamic_qurdis.jpeg', 107000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(46, 'E-Plus Qurdis Kelas 2', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 2', 'assets/picture/book/buku_materi/eplus_islamic_qurdis.jpeg', 107000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(47, 'E-Plus Qurdis Kelas 3', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/eplus_islamic_qurdis.jpeg', 107000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(48, 'E-Plus Qurdis Kelas 4', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/eplus_islamic_qurdis.jpeg', 116000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(49, 'E-Plus Qurdis Kelas 5', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/eplus_islamic_qurdis.jpeg', 116000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(50, 'E-Plus Qurdis Kelas 6', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/eplus_islamic_qurdis.jpeg', 116000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(51, 'E-Plus SKI Kelas 3', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/eplus_islamic_ski.jpeg', 105000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(52, 'E-Plus SKI Kelas 4', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/eplus_islamic_ski.jpeg', 114000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(53, 'E-Plus SKI Kelas 5', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/eplus_islamic_ski.jpeg', 114000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(54, 'E-Plus SKI Kelas 6', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/eplus_islamic_ski.jpeg', 114000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(55, 'E-Plus Aqidah Akhlak Kelas 1', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 1', 'assets/picture/book/buku_materi/eplus_islamic_aqidah.jpeg', 105000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(56, 'E-Plus Aqidah Akhlak Kelas 2', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 2', 'assets/picture/book/buku_materi/eplus_islamic_aqidah.jpeg', 105000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(57, 'E-Plus Aqidah Akhlak Kelas 3', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/eplus_islamic_aqidah.jpeg', 105000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(58, 'E-Plus Aqidah Akhlak Kelas 4', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/eplus_islamic_aqidah.jpeg', 114000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(59, 'E-Plus Aqidah Akhlak Kelas 5', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/eplus_islamic_aqidah.jpeg', 114000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(60, 'E-Plus Aqidah Akhlak Kelas 6', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/eplus_islamic_aqidah.jpeg', 114000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(61, 'Esensi Seni Rupa Kelas 1', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 1', 'assets/picture/book/buku_materi/esensi_senirupa.jpeg', 80000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(62, 'Esensi Seni Rupa Kelas 2', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 2', 'assets/picture/book/buku_materi/esensi_senirupa.jpeg', 78000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(63, 'Esensi Seni Rupa Kelas 3', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/esensi_senirupa.jpeg', 80000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(64, 'Esensi Seni Rupa Kelas 4', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/esensi_senirupa.jpeg', 76000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(65, 'Esensi Seni Rupa Kelas 5', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/esensi_senirupa.jpeg', 87000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(66, 'Esensi Seni Rupa Kelas 6', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/esensi_senirupa.jpeg', 80000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(67, 'Esensi PJOK Kelas 1', 'Khoirudin, dkk', 'Buku Materi', 'Kelas 1', 'assets/picture/book/buku_materi/esensi_pjok.jpeg', 69000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(68, 'Esensi PJOK Kelas 2', 'Khoirudin, dkk', 'Buku Materi', 'Kelas 2', 'assets/picture/book/buku_materi/esensi_pjok.jpeg', 71000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(69, 'Esensi PJOK Kelas 3', 'Khoirudin, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/esensi_pjok.jpeg', 71000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(70, 'Esensi PJOK Kelas 4', 'Khoirudin, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/esensi_pjok.jpeg', 67000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(71, 'Esensi PJOK Kelas 5', 'Khoirudin, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/esensi_pjok.jpeg', 67000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(72, 'Esensi PJOK Kelas 6', 'Khoirudin, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/esensi_pjok.jpeg', 67000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(73, 'Esensi IPAS Kelas 3', 'Annisa Kusumaningrum, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/esensi_ipas.jpeg', 83000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(74, 'Esensi IPAS Kelas 4', 'Annisa Kusumaningrum, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/esensi_ipas.jpeg', 87000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(75, 'Esensi IPAS Kelas 5', 'Annisa Kusumaningrum, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/esensi_ipas.jpeg', 78000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(76, 'Esensi IPAS Kelas 6', 'Annisa Kusumaningrum, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/esensi_ipas.jpeg', 78000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(77, 'Esensi Wasis Basa (Mulok) Kelas 1', 'Sri Widiyani, dkk', 'Buku Materi', 'Kelas 1', 'assets/picture/book/buku_materi/esensi_wasisbasa.jpeg', 60000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(78, 'Esensi Wasis Basa (Mulok) Kelas 2', 'Sri Widiyani, dkk', 'Buku Materi', 'Kelas 2', 'assets/picture/book/buku_materi/esensi_wasisbasa.jpeg', 60000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(79, 'Esensi Wasis Basa (Mulok) Kelas 3', 'Sri Widiyani, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/esensi_wasisbasa.jpeg', 60000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(80, 'Esensi Wasis Basa (Mulok) Kelas 4', 'Sri Widiyani, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/esensi_wasisbasa.jpeg', 64000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(81, 'Esensi Wasis Basa (Mulok) Kelas 5', 'Sri Widiyani, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/esensi_wasisbasa.jpeg', 64000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(82, 'Esensi Wasis Basa (Mulok) Kelas 6', 'Sri Widiyani, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/esensi_wasisbasa.jpeg', 64000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(83, 'Esensi Pendidikan Pancasila Kelas 1', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 1', 'assets/picture/book/buku_materi/esensi_pancasila.jpeg', 76000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(84, 'Esensi Pendidikan Pancasila Kelas 2', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 2', 'assets/picture/book/buku_materi/esensi_pancasila.jpeg', 76000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(85, 'Esensi Pendidikan Pancasila Kelas 3', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/esensi_pancasila.jpeg', 76000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(86, 'Esensi Pendidikan Pancasila Kelas 4', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/esensi_pancasila.jpeg', 80000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(87, 'Esensi Pendidikan Pancasila Kelas 5', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/esensi_pancasila.jpeg', 80000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(88, 'Esensi Pendidikan Pancasila Kelas 6', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/esensi_pancasila.jpeg', 80000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(89, 'Esensi Bahasa Indonesia Kelas 1', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 1', 'assets/picture/book/buku_materi/esensi_indonesia.jpeg', 90000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(90, 'Esensi Bahasa Indonesia Kelas 2', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 2', 'assets/picture/book/buku_materi/esensi_indonesia.jpeg', 90000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(91, 'Esensi Bahasa Indonesia Kelas 3', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/esensi_indonesia.jpeg', 90000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(92, 'Esensi Bahasa Indonesia Kelas 4', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/esensi_indonesia.jpeg', 90000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(93, 'Esensi Bahasa Indonesia Kelas 5', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/esensi_indonesia.jpeg', 90000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(94, 'Esensi Bahasa Indonesia Kelas 6', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/esensi_indonesia.jpeg', 90000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(95, 'Esensi Matematika Kelas 1', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 1', 'assets/picture/book/buku_materi/esensi_matematika.jpeg', 85000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(96, 'Esensi Matematika Kelas 2', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 2', 'assets/picture/book/buku_materi/esensi_matematika.jpeg', 85000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(97, 'Esensi Matematika Kelas 3', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 3', 'assets/picture/book/buku_materi/esensi_matematika.jpeg', 90000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(98, 'Esensi Matematika Kelas 4', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 4', 'assets/picture/book/buku_materi/esensi_matematika.jpeg', 90000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(99, 'Esensi Matematika Kelas 5', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/esensi_matematika.jpeg', 90000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(100, 'Esensi Matematika Kelas 6', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/esensi_matematika.jpeg', 85000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(101, 'E-Modulku PAI dan Budi Pekerti Kelas 1 A', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 1 A', 'assets/picture/book/buku_materi/emodulku_pai.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(102, 'E-Modulku PAI dan Budi Pekerti Kelas 1 B', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 1 B', 'assets/picture/book/buku_materi/emodulku_pai.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(103, 'E-Modulku PAI dan Budi Pekerti Kelas 2 A', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 2 A', 'assets/picture/book/buku_materi/emodulku_pai.jpeg', 42000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(104, 'E-Modulku PAI dan Budi Pekerti Kelas 2 B', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 2 B', 'assets/picture/book/buku_materi/emodulku_pai.jpeg', 42000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(105, 'E-Modulku PAI dan Budi Pekerti Kelas 3 A', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 3 A', 'assets/picture/book/buku_materi/emodulku_pai.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(106, 'E-Modulku PAI dan Budi Pekerti Kelas 3 B', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 3 B', 'assets/picture/book/buku_materi/emodulku_pai.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(107, 'E-Modulku PAI dan Budi Pekerti Kelas 4 A', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 4 A', 'assets/picture/book/buku_materi/emodulku_pai.jpeg', 39000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(108, 'E-Modulku PAI dan Budi Pekerti Kelas 4 B', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 4 B', 'assets/picture/book/buku_materi/emodulku_pai.jpeg', 39000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(109, 'E-Modulku PAI dan Budi Pekerti Kelas 5 A', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 5 A', 'assets/picture/book/buku_materi/emodulku_pai.jpeg', 39000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(110, 'E-Modulku PAI dan Budi Pekerti Kelas 5 B', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 5 B', 'assets/picture/book/buku_materi/emodulku_pai.jpeg', 39000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(111, 'E-Modulku PAI dan Budi Pekerti Kelas 6 A', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 6 A', 'assets/picture/book/buku_materi/emodulku_pai.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(112, 'E-Modulku PAI dan Budi Pekerti Kelas 6 B', 'Qurroh Abdillah L, dkk', 'Buku Materi', 'Kelas 6 B', 'assets/picture/book/buku_materi/emodulku_pai.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(113, 'E-Modulku Pendidikan Pancasila Kelas 1 A', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 1 A', 'assets/picture/book/buku_materi/emodulku_pancasila.jpeg', 36000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(114, 'E-Modulku Pendidikan Pancasila Kelas 1 B', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 1 B', 'assets/picture/book/buku_materi/emodulku_pancasila.jpeg', 36000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(115, 'E-Modulku Pendidikan Pancasila Kelas 2 A', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 2 A', 'assets/picture/book/buku_materi/emodulku_pancasila.jpeg', 36000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(116, 'E-Modulku Pendidikan Pancasila Kelas 2 B', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 2 B', 'assets/picture/book/buku_materi/emodulku_pancasila.jpeg', 36000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(117, 'E-Modulku Pendidikan Pancasila Kelas 3 A', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 3 A', 'assets/picture/book/buku_materi/emodulku_pancasila.jpeg', 36000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(118, 'E-Modulku Pendidikan Pancasila Kelas 3 B', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 3 B', 'assets/picture/book/buku_materi/emodulku_pancasila.jpeg', 36000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(119, 'E-Modulku Pendidikan Pancasila Kelas 4 A', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 4 A', 'assets/picture/book/buku_materi/emodulku_pancasila.jpeg', 36000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(120, 'E-Modulku Pendidikan Pancasila Kelas 4 B', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 4 B', 'assets/picture/book/buku_materi/emodulku_pancasila.jpeg', 36000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(121, 'E-Modulku Pendidikan Pancasila Kelas 5 A', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 5 A', 'assets/picture/book/buku_materi/emodulku_pancasila.jpeg', 36000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(122, 'E-Modulku Pendidikan Pancasila Kelas 5 B', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 5 B', 'assets/picture/book/buku_materi/emodulku_pancasila.jpeg', 36000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(123, 'E-Modulku Pendidikan Pancasila Kelas 6 A', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 6 A', 'assets/picture/book/buku_materi/emodulku_pancasila.jpeg', 36000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(124, 'E-Modulku Pendidikan Pancasila Kelas 6 B', 'Istiana Nen Arienti, dkk', 'Buku Materi', 'Kelas 6 B', 'assets/picture/book/buku_materi/emodulku_pancasila.jpeg', 36000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(125, 'E-Modulku Bahasa Inggris Kelas 1 A', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 1 A', 'assets/picture/book/buku_materi/emodulku_inggris.jpeg', 39000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(126, 'E-Modulku Bahasa Inggris Kelas 1 B', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 1 B', 'assets/picture/book/buku_materi/emodulku_inggris.jpeg', 39000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(127, 'E-Modulku Bahasa Inggris Kelas 2 A', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 2 A', 'assets/picture/book/buku_materi/emodulku_inggris.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(128, 'E-Modulku Bahasa Inggris Kelas 2 B', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 2 B', 'assets/picture/book/buku_materi/emodulku_inggris.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(129, 'E-Modulku Bahasa Inggris Kelas 3 A', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 3 A', 'assets/picture/book/buku_materi/emodulku_inggris.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(130, 'E-Modulku Bahasa Inggris Kelas 3 B', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 3 B', 'assets/picture/book/buku_materi/emodulku_inggris.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(131, 'E-Modulku Bahasa Inggris Kelas 4 A', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 4 A', 'assets/picture/book/buku_materi/emodulku_inggris.jpeg', 39000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(132, 'E-Modulku Bahasa Inggris Kelas 4 B', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 4 B', 'assets/picture/book/buku_materi/emodulku_inggris.jpeg', 39000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(133, 'E-Modulku Bahasa Inggris Kelas 5 A', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 5 A', 'assets/picture/book/buku_materi/emodulku_inggris.jpeg', 39000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(134, 'E-Modulku Bahasa Inggris Kelas 5 B', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 5 B', 'assets/picture/book/buku_materi/emodulku_inggris.jpeg', 39000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(135, 'E-Modulku Bahasa Inggris Kelas 6 A', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 6 A', 'assets/picture/book/buku_materi/emodulku_inggris.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(136, 'E-Modulku Bahasa Inggris Kelas 6 B', 'Yuni Prihartanti, dkk', 'Buku Materi', 'Kelas 6 B', 'assets/picture/book/buku_materi/emodulku_inggris.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(137, 'E-Modulku Bahasa Indonesia Kelas 1 A', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 1 A', 'assets/picture/book/buku_materi/emodulku_indonesia.jpeg', 42000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(138, 'E-Modulku Bahasa Indonesia Kelas 1 B', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 1 B', 'assets/picture/book/buku_materi/emodulku_indonesia.jpeg', 42000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(139, 'E-Modulku Bahasa Indonesia Kelas 2 A', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 2 A', 'assets/picture/book/buku_materi/emodulku_indonesia.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(140, 'E-Modulku Bahasa Indonesia Kelas 2 B', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 2 B', 'assets/picture/book/buku_materi/emodulku_indonesia.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(141, 'E-Modulku Bahasa Indonesia Kelas 3 A', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 3 A', 'assets/picture/book/buku_materi/emodulku_indonesia.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(142, 'E-Modulku Bahasa Indonesia Kelas 3 B', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 3 B', 'assets/picture/book/buku_materi/emodulku_indonesia.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(143, 'E-Modulku Bahasa Indonesia Kelas 4 A', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 4 A', 'assets/picture/book/buku_materi/emodulku_indonesia.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(144, 'E-Modulku Bahasa Indonesia Kelas 4 B', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 4 B', 'assets/picture/book/buku_materi/emodulku_indonesia.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(145, 'E-Modulku Bahasa Indonesia Kelas 5 A', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 5 A', 'assets/picture/book/buku_materi/emodulku_indonesia.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(146, 'E-Modulku Bahasa Indonesia Kelas 5 B', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 5 B', 'assets/picture/book/buku_materi/emodulku_indonesia.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(147, 'E-Modulku Bahasa Indonesia Kelas 6 A', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 6 A', 'assets/picture/book/buku_materi/emodulku_indonesia.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(148, 'E-Modulku Bahasa Indonesia Kelas 6 B', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 6 B', 'assets/picture/book/buku_materi/emodulku_indonesia.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(149, 'E-Modulku Matematika Kelas 1 A', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 1 A', 'assets/picture/book/buku_materi/emodulku_matematika.jpeg', 43000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(150, 'E-Modulku Matematika Kelas 1 B', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 1 B', 'assets/picture/book/buku_materi/emodulku_matematika.jpeg', 43000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(151, 'E-Modulku Matematika Kelas 2 A', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 2 A', 'assets/picture/book/buku_materi/emodulku_matematika.jpeg', 43000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(152, 'E-Modulku Matematika Kelas 2 B', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 2 B', 'assets/picture/book/buku_materi/emodulku_matematika.jpeg', 43000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(153, 'E-Modulku Matematika Kelas 3 A', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 3 A', 'assets/picture/book/buku_materi/emodulku_matematika.jpeg', 42000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(154, 'E-Modulku Matematika Kelas 3 B', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 3 B', 'assets/picture/book/buku_materi/emodulku_matematika.jpeg', 42000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(155, 'E-Modulku Matematika Kelas 4 A', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 4 A', 'assets/picture/book/buku_materi/emodulku_matematika.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(156, 'E-Modulku Matematika Kelas 4 B', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 4 B', 'assets/picture/book/buku_materi/emodulku_matematika.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(157, 'E-Modulku Matematika Kelas 5 A', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 5 A', 'assets/picture/book/buku_materi/emodulku_matematika.jpeg', 43000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(158, 'E-Modulku Matematika Kelas 5 B', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 5 B', 'assets/picture/book/buku_materi/emodulku_matematika.jpeg', 43000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(159, 'E-Modulku Matematika Kelas 6 A', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 6 A', 'assets/picture/book/buku_materi/emodulku_matematika.jpeg', 42000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(160, 'E-Modulku Matematika Kelas 6 B', 'Kurniawati, dkk', 'Buku Materi', 'Kelas 6 B', 'assets/picture/book/buku_materi/emodulku_matematika.jpeg', 42000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(161, 'E-Modulku Seni Rupa Kelas 1 A', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 1 A', 'assets/picture/book/buku_materi/emodulku_senirupa.jpeg', 38000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(162, 'E-Modulku Seni Rupa Kelas 1 B', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 1 B', 'assets/picture/book/buku_materi/emodulku_senirupa.jpeg', 38000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(163, 'E-Modulku Seni Rupa Kelas 2 A', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 2 A', 'assets/picture/book/buku_materi/emodulku_senirupa.jpeg', 38000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(164, 'E-Modulku Seni Rupa Kelas 2 B', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 2 B', 'assets/picture/book/buku_materi/emodulku_senirupa.jpeg', 38000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(165, 'E-Modulku Seni Rupa Kelas 3 A', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 3 A', 'assets/picture/book/buku_materi/emodulku_senirupa.jpeg', 38000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(166, 'E-Modulku Seni Rupa Kelas 3 B', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 3 B', 'assets/picture/book/buku_materi/emodulku_senirupa.jpeg', 38000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(167, 'E-Modulku Seni Rupa Kelas 4 A', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 4 A', 'assets/picture/book/buku_materi/emodulku_senirupa.jpeg', 38000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(168, 'E-Modulku Seni Rupa Kelas 4 B', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 4 B', 'assets/picture/book/buku_materi/emodulku_senirupa.jpeg', 38000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(169, 'E-Modulku Seni Rupa Kelas 5 A', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 5 A', 'assets/picture/book/buku_materi/emodulku_senirupa.jpeg', 36000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(170, 'E-Modulku Seni Rupa Kelas 5 B', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 5 B', 'assets/picture/book/buku_materi/emodulku_senirupa.jpeg', 36000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(171, 'E-Modulku Seni Rupa Kelas 6 A', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 6 A', 'assets/picture/book/buku_materi/emodulku_senirupa.jpeg', 38000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(172, 'E-Modulku Seni Rupa Kelas 6 B', 'Annisa Nur R, dkk', 'Buku Materi', 'Kelas 6 B', 'assets/picture/book/buku_materi/emodulku_senirupa.jpeg', 38000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(173, 'E-Modulku IPAS Kelas 4 A', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 4 A', 'assets/picture/book/buku_materi/emodulku_ipas.jpeg', 38000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(174, 'E-Modulku IPAS Kelas 4 B', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 4 B', 'assets/picture/book/buku_materi/emodulku_ipas.jpeg', 38000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(175, 'E-Modulku IPAS Kelas 5 A', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 5 A', 'assets/picture/book/buku_materi/emodulku_ipas.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(176, 'E-Modulku IPAS Kelas 5 B', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 5 B', 'assets/picture/book/buku_materi/emodulku_ipas.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(177, 'E-Modulku IPAS Kelas 6 A', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 6 A', 'assets/picture/book/buku_materi/emodulku_ipas.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(178, 'E-Modulku IPAS Kelas 6 B', 'Yayuk Lestari, dkk', 'Buku Materi', 'Kelas 6 B', 'assets/picture/book/buku_materi/emodulku_ipas.jpeg', 40000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(179, 'Koding dan Kecerdasan Artifisial (KA) Kelas V', 'Deva Putri Anggelina, dkk', 'Buku Materi', 'Kelas 5', 'assets/picture/book/buku_materi/special_koding.jpeg', 71000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(180, 'Koding dan Kecerdasan Artifisial (KA) Kelas VI', 'Deva Putri Anggelina, dkk', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/special_koding.jpeg', 71000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(181, 'Speed TKA (Matematika - Bahasa Indonesia) Kelas VI', 'TIM PENULIS', 'Buku Materi', 'Kelas 6', 'assets/picture/book/buku_materi/special_speedtka.jpeg', 67000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(182, 'B To Be Seri 1', 'TIM PENULIS', 'Buku Materi', 'Umum', 'assets/picture/book/buku_materi/special_btobe.jpeg', 57000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(183, 'B To Be Seri 2', 'TIM PENULIS', 'Buku Materi', 'Umum', 'assets/picture/book/buku_materi/special_btobe.jpeg', 57000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(184, 'Kamuflase Menyelamatkanku', 'Wulandari', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hewan_kamuflase.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(185, 'Bagas dan Unggas-Unggasnya', 'Qurroh Abdillah Luthfiana', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hewan_bagas_unggas.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(186, 'Menjelajah Dunia Serangga', 'Yunita Maysyaroh', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hewan_serangga.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(187, 'Wow! Hewan ini menginspirasi Teknologi', 'Firda Reza Agustina', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hewan_inspirasi_tek.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(188, 'Kiki dan Ikan-Ikannya', 'Ikhsan Wahyu Pamungkas', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hewan_kiki_ikan.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(189, 'Aku Melihat dalam Gelap', 'Annisa Nuraini Yaasiin', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hewan_dalam_gelap.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(190, 'Indahnya Dunia Laut', 'Wulandari', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hewan_dunia_laut.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(191, 'Sapi-Sapiku Yang Happy', 'Diah Wulandari', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hewan_sapi_happy.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(192, 'Kisah Dombi & Teman-Temannya', 'Wahid Ilham Isnanto', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hewan_dombi_teman.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(193, 'Alee Si Lebah', 'Ika Uswatun Hasanah', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hewan_alee_lebah.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(194, 'Jangan Takut, Kamu Tidak Sendiri', 'Annisa Nur Rohmah', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_bullying_jangan_takut.jpeg', 60000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(195, 'Petualangan Si Mokko', 'Wahid Ilham Isnanto', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_hebat_mokko.jpeg', 25000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(196, 'Bergurau Boleh, Asal ...', 'Annisa Nur Rohmah', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_bullying_bergurau_boleh.jpeg', 60000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(197, 'Aku Bisa Melindungi Diriku Sendiri', 'Wulandari', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_bullying_melindungi_diri.jpeg', 60000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(198, 'Tutu Si Pantang Menyerah', 'Kuncoro Budi Pramono', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_hebat_tutu.jpeg', 25000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(199, 'Stop Bullying, Siapa Takut', 'Rahmah Maulida', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_bullying_stop.jpeg', 60000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(200, 'Generasi Cerdas Tanpa Bullying', 'Rutiana Prasetyawati', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_bullying_generasi_cerdas.jpeg', 60000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(201, 'Mut Mut dan Kawan-Kawan', 'Sari Dwi Astuti', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_hebat_mutmut.jpeg', 25000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(202, 'Petualangan Lala dan Miko', 'Anis Khoirunisa', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_hebat_lalamiko.jpeg', 25000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(203, 'Hari-Hari Si Hoppie', 'Ikhsan Wahyu Pamungkas', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_hebat_hoppie.jpeg', 25000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(204, 'Flappy Tugas Beratnya', 'Lia Candra Rufikasari', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_teladan_flappy.jpeg', 25000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(205, 'Sima yang Tak Pernah Takut', 'Deni Septianto Sumbogo', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_teladan_sima.jpeg', 25000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(206, 'Toby Si Arsitek', 'Suhendra Diningrat', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_teladan_toby.jpeg', 25000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(207, 'Cinta Tabi untuk Anaknya', 'Annisa Nurlathifa Diar Ridniar', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_teladan_tabi.jpeg', 25000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(208, 'Wolly Si Penjaga Keadilan', 'Esti Wulandari', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_hebat_teladan_wolly.jpeg', 25000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(209, 'Ayo, Belajar Jujur Mulai dari Diri Sendiri', 'Sari Ratna, Istiana Nen', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_korupsi_jujur_diri.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(210, 'Ayo, Belajar Menabung dengan Celengan Ayam', 'Kuncoro B P, Nur Fitri', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_korupsi_menabung_celengan.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(211, 'Ayo, Belajar Hidup Sederhana Jangan Boros', 'Sarwo Indah I, Istiana', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_korupsi_sederhana_boros.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(212, 'Ayo, Belajar Cermat dan Hemat', 'Siti M, Istiana Nen A', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_korupsi_cermat_hemat.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(213, 'Ayo, Belajar Jadi Anak yang Bertanggung Jawab dan Disiplin', 'Yayuk Lestari, Nur Fitri', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_korupsi_tanggung_jawab.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(214, 'Berani Jujur Itu Hebat dan Keren', 'Annisa Nur R, Istiana', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_korupsi_berani_jujur.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(215, 'Kumpulan Dongeng Anti Korupsi', 'Sekar Galuh, Nur Fitri', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_korupsi_dongeng_korupsi.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(216, 'Hidup Ini Secukupnya Saja', 'Istiana Nen, Hartomo', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_korupsi_hidup_cukup.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(217, 'Celaka Karena Rakus', 'Nur Fitriyani, Kuncoro', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_korupsi_celaka_rakus.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(218, 'Mengapa Dia Korupsi', 'Istiana Nen, Riswanti', 'Buku Cerita', 'Semua Kelas', 'assets/picture/book/buku_cerita/cerita_korupsi_kenapa_korupsi.jpeg', 30000, 10, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(219, 'Kamus Bahasa Arab', 'Dr. H. Abdurrahman', 'Kamus', 'Umum', 'assets/picture/book/kamus/kamus_bhs_arab.png', 95000, 5, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(220, 'Kamus Bahasa Indonesia', 'Pusat Bahasa Kemendikbud', 'Kamus', 'Umum', 'assets/picture/book/kamus/kamus_bhs_indo.png', 95000, 5, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(221, 'Kamus Inggris - Indonesia', 'John M. Echols, Hassan Shadily', 'Kamus', 'Umum', 'assets/picture/book/kamus/kamus_indo-inggris.png', 95000, 5, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(222, 'Kamus Lengkap Indonesia - Inggris', 'Tim Redaksi', 'Kamus', 'Umum', 'assets/picture/book/kamus/kamus_lengkap_indo-inggris.png', 95000, 5, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(223, 'Anak-Anak Minyak', 'Andrea Hirata', 'Novel', 'Kelas 6', 'assets/picture/book/novel/anak_anak_minyak.png', 60000, 5, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(224, 'Kopral Jono', 'M. Rahardjo', 'Novel', 'Kelas 5', 'assets/picture/book/novel/kopral_jono.png', 60000, 5, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(225, 'Petualangan Pohon Kelana Ajaib', 'Siti Rahma', 'Novel', 'Kelas 4', 'assets/picture/book/novel/petualangan_pohon_kelana_ajaib.png', 60000, 5, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58'),
(226, 'Si Anak Pintar', 'Tere Liye', 'Novel', 'Kelas 6', 'assets/picture/book/novel/si_anak_pintar.png', 60000, 5, 1, '2026-06-20 16:19:58', '2026-06-20 16:19:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `borrowings`
--

CREATE TABLE `borrowings` (
  `id_borrowing` int(10) UNSIGNED NOT NULL,
  `id_book` int(10) UNSIGNED NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `student_class` varchar(50) NOT NULL,
  `borrow_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('Pending','Borrowed','Returned','Lost') NOT NULL DEFAULT 'Borrowed',
  `fine_amount` int(11) NOT NULL DEFAULT 0,
  `returned_date` date DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `id_admin` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `borrowings`
--

INSERT INTO `borrowings` (`id_borrowing`, `id_book`, `student_name`, `student_class`, `borrow_date`, `return_date`, `status`, `fine_amount`, `returned_date`, `payment_proof`, `is_verified`, `id_admin`, `created_at`, `updated_at`) VALUES
(1, 226, 'Budi Santoso', '4-A', '2026-06-01', '2026-06-08', 'Returned', 0, '2026-06-07', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(2, 226, 'Siti Aminah', '5-B', '2026-06-02', '2026-06-09', 'Returned', 0, '2026-06-09', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(3, 226, 'Rian Hidayat', '6-A', '2026-06-05', '2026-06-12', 'Returned', 0, '2026-06-11', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(4, 226, 'Lani Wijaya', '3-A', '2026-06-10', '2026-06-17', 'Returned', 0, '2026-06-16', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(5, 226, 'Dewi Sartika', '4-B', '2026-06-12', '2026-06-19', 'Returned', 0, '2026-06-19', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(6, 226, 'Adi Saputra', '5-A', '2026-06-15', '2026-06-22', 'Returned', 0, '2026-06-21', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(7, 226, 'Fitriani', '6-B', '2026-06-20', '2026-06-27', 'Lost', 0, NULL, NULL, 0, NULL, '2026-07-05 12:57:34', '2026-07-05 14:10:40'),
(8, 226, 'Joni Iskandar', '3-B', '2026-06-24', '2026-07-01', 'Pending', 0, NULL, NULL, 0, NULL, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(9, 221, 'Budi Santoso', '4-A', '2026-06-03', '2026-06-10', 'Returned', 0, '2026-06-10', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(10, 221, 'Rian Hidayat', '6-A', '2026-06-06', '2026-06-13', 'Returned', 0, '2026-06-12', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(11, 221, 'Adi Saputra', '5-A', '2026-06-10', '2026-06-17', 'Returned', 0, '2026-06-17', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(12, 221, 'Gani Kusuma', '2-A', '2026-06-14', '2026-06-21', 'Returned', 0, '2026-06-20', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(13, 221, 'Hana Maulida', '1-A', '2026-06-21', '2026-06-28', 'Lost', 0, NULL, NULL, 0, NULL, '2026-07-05 12:57:34', '2026-07-06 13:40:57'),
(14, 221, 'Lani Wijaya', '3-A', '2026-06-24', '2026-07-01', 'Pending', 0, NULL, NULL, 0, NULL, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(15, 184, 'Budi Santoso', '4-A', '2026-06-04', '2026-06-11', 'Returned', 0, '2026-06-11', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(16, 184, 'Siti Aminah', '5-B', '2026-06-08', '2026-06-15', 'Returned', 0, '2026-06-14', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(17, 184, 'Dewi Sartika', '4-B', '2026-06-12', '2026-06-19', 'Returned', 0, '2026-06-18', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(18, 184, 'Fitriani', '6-B', '2026-06-16', '2026-06-23', 'Returned', 0, '2026-06-22', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(19, 184, 'Rian Hidayat', '6-A', '2026-06-22', '2026-06-29', 'Lost', 0, NULL, NULL, 0, NULL, '2026-07-05 12:57:34', '2026-07-07 01:25:01'),
(20, 179, 'Siti Aminah', '5-B', '2026-06-05', '2026-06-12', 'Returned', 0, '2026-06-11', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(21, 179, 'Adi Saputra', '5-A', '2026-06-10', '2026-06-17', 'Returned', 0, '2026-06-16', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(22, 179, 'Joni Iskandar', '3-B', '2026-06-15', '2026-06-22', 'Returned', 0, '2026-06-22', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(23, 179, 'Budi Santoso', '4-A', '2026-06-23', '2026-06-30', 'Borrowed', 0, NULL, NULL, 0, NULL, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(24, 223, 'Rian Hidayat', '6-A', '2026-06-07', '2026-06-14', 'Returned', 0, '2026-06-14', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(25, 223, 'Fitriani', '6-B', '2026-06-14', '2026-06-21', 'Returned', 0, '2026-06-20', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(26, 223, 'Dewi Sartika', '4-B', '2026-06-22', '2026-06-29', 'Lost', 0, NULL, NULL, 0, NULL, '2026-07-05 12:57:34', '2026-07-07 01:25:01'),
(27, 180, 'Rian Hidayat', '6-A', '2026-06-08', '2026-06-15', 'Returned', 0, '2026-06-14', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(28, 180, 'Fitriani', '6-B', '2026-06-23', '2026-06-30', 'Borrowed', 0, NULL, NULL, 0, NULL, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(29, 1, 'Hana Maulida', '1-A', '2026-06-09', '2026-06-16', 'Returned', 0, '2026-06-15', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(30, 1, 'Gani Kusuma', '2-A', '2026-06-24', '2026-07-01', 'Borrowed', 0, NULL, NULL, 0, NULL, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(31, 206, 'Joni Iskandar', '3-B', '2026-06-10', '2026-06-17', 'Returned', 0, '2026-06-17', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(32, 168, 'Dewi Sartika', '4-B', '2026-06-11', '2026-06-18', 'Returned', 0, '2026-06-17', NULL, 0, 1, '2026-07-05 12:57:34', '2026-07-05 12:57:34'),
(33, 179, 'Budi Santoso', '4-A', '2026-06-01', '2026-06-09', 'Lost', 0, NULL, NULL, 0, NULL, '2026-07-05 12:57:34', '2026-07-05 14:10:40'),
(34, 221, 'Siti Aminah', '5-B', '2026-05-01', '2026-05-10', 'Lost', 0, NULL, NULL, 0, NULL, '2026-07-05 12:57:34', '2026-07-05 14:10:40'),
(35, 181, 'siswa 1', '3-A', '2026-07-05', '2026-07-09', 'Pending', 0, NULL, NULL, 0, NULL, '2026-07-05 14:13:40', '2026-07-05 14:13:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `id_reset` int(10) UNSIGNED NOT NULL,
  `id_admin` int(10) UNSIGNED NOT NULL,
  `email` varchar(100) NOT NULL,
  `status` enum('Pending','Resolved') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `password_resets`
--

INSERT INTO `password_resets` (`id_reset`, `id_admin`, `email`, `status`, `created_at`, `updated_at`) VALUES
(1, 5, 'siswapintar@sdn.ac.id', 'Resolved', '2026-07-05 15:37:51', '2026-07-05 15:38:28'),
(2, 5, 'siswapintar@sdn.ac.id', 'Pending', '2026-07-05 15:46:36', '2026-07-05 15:46:36');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id_book`),
  ADD KEY `idx_books_category` (`category`);

--
-- Indeks untuk tabel `borrowings`
--
ALTER TABLE `borrowings`
  ADD PRIMARY KEY (`id_borrowing`),
  ADD KEY `idx_borrowings_student_name` (`student_name`),
  ADD KEY `idx_borrowings_status` (`status`),
  ADD KEY `fk_borrowings_book` (`id_book`),
  ADD KEY `fk_borrowings_admin` (`id_admin`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id_reset`),
  ADD KEY `fk_password_resets_admin` (`id_admin`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admins`
--
ALTER TABLE `admins`
  MODIFY `id_admin` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT untuk tabel `books`
--
ALTER TABLE `books`
  MODIFY `id_book` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=228;

--
-- AUTO_INCREMENT untuk tabel `borrowings`
--
ALTER TABLE `borrowings`
  MODIFY `id_borrowing` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id_reset` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `borrowings`
--
ALTER TABLE `borrowings`
  ADD CONSTRAINT `fk_borrowings_admin` FOREIGN KEY (`id_admin`) REFERENCES `admins` (`id_admin`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_borrowings_book` FOREIGN KEY (`id_book`) REFERENCES `books` (`id_book`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_password_resets_admin` FOREIGN KEY (`id_admin`) REFERENCES `admins` (`id_admin`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
