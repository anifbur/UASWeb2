-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 04, 2026 at 03:45 AM
-- Server version: 8.0.30
-- PHP Version: 8.4.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uasweb2`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` bigint UNSIGNED NOT NULL,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint UNSIGNED DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint UNSIGNED DEFAULT NULL,
  `attribute_changes` json DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `subject_id`, `event`, `causer_type`, `causer_id`, `attribute_changes`, `properties`, `created_at`, `updated_at`) VALUES
(1, 'user', 'updated', 'App\\Models\\User', 5, 'updated', 'App\\Models\\User', 5, '{\"old\": [], \"attributes\": []}', '[]', '2026-07-02 09:17:18', '2026-07-02 09:17:18'),
(2, 'barang_masuk', 'created', 'App\\Models\\BarangMasuk', 8, 'created', 'App\\Models\\User', 5, '{\"attributes\": {\"status\": \"diterima\", \"supplier_id\": 2, \"total_harga\": \"12000.00\", \"no_transaksi\": \"BM-20260702-0001\", \"tanggal_masuk\": \"2026-07-02T00:00:00.000000Z\"}}', '[]', '2026-07-02 09:18:03', '2026-07-02 09:18:03'),
(3, 'user', 'updated', 'App\\Models\\User', 5, 'updated', 'App\\Models\\User', 5, '{\"old\": [], \"attributes\": []}', '[]', '2026-07-02 09:19:59', '2026-07-02 09:19:59');

-- --------------------------------------------------------

--
-- Table structure for table `barangs`
--

CREATE TABLE `barangs` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_barang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_barang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_id` bigint UNSIGNED NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `satuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `stok_minimum` int NOT NULL DEFAULT '0',
  `harga_beli` decimal(15,2) NOT NULL DEFAULT '0.00',
  `harga_jual` decimal(15,2) NOT NULL DEFAULT '0.00',
  `lokasi_rak` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barangs`
--

INSERT INTO `barangs` (`id`, `kode_barang`, `nama_barang`, `kategori_id`, `deskripsi`, `satuan`, `stok`, `stok_minimum`, `harga_beli`, `harga_jual`, `lokasi_rak`, `foto`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'BRG-001', 'Laptop Dell Inspiron 15', 5, NULL, 'unit', 20, 3, '8500000.00', '9500000.00', 'A1', NULL, 1, '2026-06-28 07:23:01', '2026-06-28 09:39:46', NULL),
(2, 'BRG-002', 'Mouse Wireless Logitech', 5, NULL, 'pcs', 70, 10, '150000.00', '200000.00', 'A2', NULL, 1, '2026-06-28 07:23:01', '2026-06-28 09:39:46', NULL),
(3, 'BRG-003', 'Keyboard Mechanical USB', 5, NULL, 'pcs', 40, 5, '280000.00', '350000.00', 'A2', NULL, 1, '2026-06-28 07:23:01', '2026-06-28 09:39:46', NULL),
(4, 'BRG-004', 'Monitor LED 24 Inch', 5, NULL, 'unit', 8, 2, '2200000.00', '2600000.00', 'A3', NULL, 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(5, 'BRG-005', 'Proyektor Epson EB-X41', 1, NULL, 'unit', 5, 1, '5500000.00', '6200000.00', 'B1', NULL, 1, '2026-06-28 07:23:01', '2026-06-28 07:24:06', NULL),
(6, 'BRG-006', 'UPS APC 1200VA', 1, NULL, 'unit', 10, 2, '1200000.00', '1500000.00', 'B2', NULL, 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(7, 'BRG-007', 'Switch TP-Link 16 Port', 6, NULL, 'unit', 25, 2, '450000.00', '600000.00', 'C1', NULL, 1, '2026-06-28 07:23:01', '2026-06-29 23:29:20', NULL),
(8, 'BRG-008', 'Kabel UTP Cat6 (per meter)', 6, NULL, 'meter', 485, 100, '5000.00', '8000.00', 'C2', NULL, 1, '2026-06-28 07:23:01', '2026-06-28 07:24:06', NULL),
(9, 'BRG-009', 'Printer Canon PIXMA G2010', 7, NULL, 'unit', 9, 2, '1350000.00', '1650000.00', 'D1', NULL, 1, '2026-06-28 07:23:01', '2026-06-28 07:24:06', NULL),
(10, 'BRG-010', 'Tinta Printer Hitam 100ml', 7, NULL, 'botol', 18, 10, '35000.00', '50000.00', 'D1', NULL, 1, '2026-06-28 07:23:01', '2026-06-28 07:24:06', NULL),
(11, 'BRG-011', 'Kertas HVS A4 80gr (Rim)', 2, NULL, 'rim', 160, 20, '45000.00', '58000.00', 'E1', NULL, 1, '2026-06-28 07:23:01', '2026-06-28 07:24:06', NULL),
(12, 'BRG-012', 'Pulpen Pilot BPS-GP', 2, NULL, 'lusin', 55, 10, '18000.00', '25000.00', 'E2', NULL, 1, '2026-06-28 07:23:01', '2026-06-28 07:24:06', NULL),
(13, 'BRG-013', 'Stapler Kenko 10', 2, NULL, 'pcs', 12, 5, '22000.00', '32000.00', 'E3', NULL, 1, '2026-06-28 07:23:01', '2026-06-28 07:24:06', NULL),
(14, 'BRG-014', 'Sabun Cuci Tangan 500ml', 4, NULL, 'botol', 0, 20, '12000.00', '18000.00', 'F1', NULL, 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(15, 'BRG-015', 'Tisu Kotak 200 lembar', 4, NULL, 'kotak', 90, 15, '8500.00', '13000.00', 'F2', NULL, 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(16, 'BRG-MM7EQX', 'router', 6, 'router', 'pcs', 2, 0, '7000.00', '8000.00', 'A1', NULL, 1, '2026-06-28 08:06:37', '2026-06-29 23:30:04', NULL),
(17, 'BRG-G5TWC3', 'DRI Cabl', 6, 'test IMG', 'roll', 22, 5, '12000.00', '15000.00', 'A5', 'barang/0gNTIMCZp6bT2v2Z2H6NNnIUOSDUHkIWCR1X30yZ.jpg', 1, '2026-06-29 23:32:34', '2026-07-02 09:18:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `barang_keluars`
--

CREATE TABLE `barang_keluars` (
  `id` bigint UNSIGNED NOT NULL,
  `no_transaksi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `tanggal_keluar` date NOT NULL,
  `penerima` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `departemen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keperluan` text COLLATE utf8mb4_unicode_ci,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `total_harga` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','disetujui','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'disetujui',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_keluars`
--

INSERT INTO `barang_keluars` (`id`, `no_transaksi`, `user_id`, `tanggal_keluar`, `penerima`, `departemen`, `keperluan`, `keterangan`, `total_harga`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'BK-20240110-0001', 2, '2024-01-10', 'Divisi IT', 'Teknologi Informasi', 'Setup workstation baru karyawan', NULL, '20100000.00', 'disetujui', '2026-06-28 07:24:06', '2026-06-28 09:39:46', '2026-06-28 09:39:46'),
(2, 'BK-20240215-0001', 2, '2024-02-15', 'Bu Sinta', 'Administrasi', 'Kebutuhan ATK bulanan administrasi', NULL, '801000.00', 'disetujui', '2026-06-28 07:24:06', '2026-06-28 07:24:06', NULL),
(3, 'BK-20240320-0001', 1, '2024-03-20', 'Ruang Rapat', 'Umum', 'Pemasangan perangkat proyektor ruang rapat', NULL, '6320000.00', 'disetujui', '2026-06-28 07:24:06', '2026-06-28 07:24:06', NULL),
(4, 'BK-20240425-0001', 2, '2024-04-25', 'Pak Rudi', 'Keuangan', 'Penggantian perangkat cetak', NULL, '1900000.00', 'disetujui', '2026-06-28 07:24:06', '2026-06-28 07:24:06', NULL),
(5, 'BK-20260628-0002', 2, '2026-06-28', 'anif', 'IT', 'pakean', 'mau pake', '600000.00', 'disetujui', '2026-06-28 10:05:13', '2026-06-28 10:05:13', NULL),
(6, 'BK-20260630-0001', 5, '2026-06-30', 'burhan', 'IT', 'make wa', 'wa aja', '88000.00', 'disetujui', '2026-06-29 23:30:04', '2026-06-29 23:30:04', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `barang_masuks`
--

CREATE TABLE `barang_masuks` (
  `id` bigint UNSIGNED NOT NULL,
  `no_transaksi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `no_faktur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `total_harga` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','diterima','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diterima',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_masuks`
--

INSERT INTO `barang_masuks` (`id`, `no_transaksi`, `supplier_id`, `user_id`, `tanggal_masuk`, `no_faktur`, `keterangan`, `total_harga`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'BM-20240101-0001', 1, 1, '2024-01-05', 'INV/2024/001', 'Pembelian awal tahun', '48300000.00', 'diterima', '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(2, 'BM-20240201-0001', 2, 2, '2024-02-10', 'INV/2024/055', 'Restok ATK', '2865000.00', 'diterima', '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(3, 'BM-20240301-0001', 3, 1, '2024-03-15', 'GTN/2024/078', 'Pengadaan perangkat jaringan', '17150000.00', 'diterima', '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(4, 'BM-20240401-0001', 1, 2, '2024-04-20', 'INV/2024/102', 'Pembelian printer & tinta', '4750000.00', 'diterima', '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(5, 'BM-20260628-0002', 6, 2, '2026-06-28', NULL, 'datang lagi', '3241000.00', 'diterima', '2026-06-28 10:02:36', '2026-06-28 10:02:36', NULL),
(6, 'BM-20260630-0001', 6, 5, '2026-06-30', 'dri123', 'test wa', '4950000.00', 'diterima', '2026-06-29 23:29:20', '2026-06-29 23:29:20', NULL),
(7, 'BM-20260630-0002', 6, 5, '2026-06-30', 'dri12322', 'tambah', '252000.00', 'diterima', '2026-06-29 23:59:54', '2026-06-29 23:59:54', NULL),
(8, 'BM-20260702-0001', 2, 5, '2026-07-02', 'mj123', 'awe', '12000.00', 'diterima', '2026-07-02 09:18:03', '2026-07-02 09:18:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `barang_supplier`
--

CREATE TABLE `barang_supplier` (
  `id` bigint UNSIGNED NOT NULL,
  `barang_id` bigint UNSIGNED NOT NULL,
  `supplier_id` bigint UNSIGNED NOT NULL,
  `harga_supplier` decimal(15,2) NOT NULL DEFAULT '0.00',
  `is_preferred` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang_supplier`
--

INSERT INTO `barang_supplier` (`id`, `barang_id`, `supplier_id`, `harga_supplier`, `is_preferred`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '7650000.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(2, 1, 3, '7650000.00', 0, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(3, 2, 1, '135000.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(4, 2, 2, '135000.00', 0, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(5, 3, 1, '252000.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(6, 4, 3, '1980000.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(7, 5, 3, '4950000.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(8, 6, 1, '1080000.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(9, 6, 3, '1080000.00', 0, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(10, 7, 3, '405000.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(11, 8, 2, '4500.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(12, 8, 4, '4500.00', 0, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(13, 9, 1, '1215000.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(14, 10, 2, '31500.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(15, 10, 4, '31500.00', 0, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(16, 11, 2, '40500.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(17, 12, 2, '16200.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(18, 12, 4, '16200.00', 0, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(19, 13, 4, '19800.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(20, 14, 4, '10800.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(21, 15, 4, '7650.00', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(22, 16, 6, '0.00', 0, '2026-06-28 08:06:37', '2026-06-28 08:06:37');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_barang_keluars`
--

CREATE TABLE `detail_barang_keluars` (
  `id` bigint UNSIGNED NOT NULL,
  `barang_keluar_id` bigint UNSIGNED NOT NULL,
  `barang_id` bigint UNSIGNED NOT NULL,
  `jumlah` int NOT NULL,
  `harga_satuan` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_barang_keluars`
--

INSERT INTO `detail_barang_keluars` (`id`, `barang_keluar_id`, `barang_id`, `jumlah`, `harga_satuan`, `subtotal`, `created_at`, `updated_at`) VALUES
(4, 2, 11, 10, '58000.00', '580000.00', '2026-06-28 07:24:06', '2026-06-28 07:24:06'),
(5, 2, 12, 5, '25000.00', '125000.00', '2026-06-28 07:24:06', '2026-06-28 07:24:06'),
(6, 2, 13, 3, '32000.00', '96000.00', '2026-06-28 07:24:06', '2026-06-28 07:24:06'),
(7, 3, 5, 1, '6200000.00', '6200000.00', '2026-06-28 07:24:06', '2026-06-28 07:24:06'),
(8, 3, 8, 15, '8000.00', '120000.00', '2026-06-28 07:24:06', '2026-06-28 07:24:06'),
(9, 4, 9, 1, '1650000.00', '1650000.00', '2026-06-28 07:24:06', '2026-06-28 07:24:06'),
(10, 4, 10, 5, '50000.00', '250000.00', '2026-06-28 07:24:06', '2026-06-28 07:24:06'),
(11, 5, 7, 1, '600000.00', '600000.00', '2026-06-28 10:05:13', '2026-06-28 10:05:13'),
(12, 6, 16, 11, '8000.00', '88000.00', '2026-06-29 23:30:04', '2026-06-29 23:30:04');

-- --------------------------------------------------------

--
-- Table structure for table `detail_barang_masuks`
--

CREATE TABLE `detail_barang_masuks` (
  `id` bigint UNSIGNED NOT NULL,
  `barang_masuk_id` bigint UNSIGNED NOT NULL,
  `barang_id` bigint UNSIGNED NOT NULL,
  `jumlah` int NOT NULL,
  `harga_satuan` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_barang_masuks`
--

INSERT INTO `detail_barang_masuks` (`id`, `barang_masuk_id`, `barang_id`, `jumlah`, `harga_satuan`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 5, '8500000.00', '42500000.00', '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(2, 1, 2, 20, '150000.00', '3000000.00', '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(3, 1, 3, 10, '280000.00', '2800000.00', '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(4, 2, 11, 50, '45000.00', '2250000.00', '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(5, 2, 12, 20, '18000.00', '360000.00', '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(6, 2, 15, 30, '8500.00', '255000.00', '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(7, 3, 7, 3, '450000.00', '1350000.00', '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(8, 3, 5, 2, '5500000.00', '11000000.00', '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(9, 3, 6, 4, '1200000.00', '4800000.00', '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(10, 4, 9, 3, '1350000.00', '4050000.00', '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(11, 4, 10, 20, '35000.00', '700000.00', '2026-06-28 07:23:01', '2026-06-28 07:23:01'),
(12, 5, 16, 13, '7000.00', '91000.00', '2026-06-28 10:02:36', '2026-06-28 10:02:36'),
(13, 5, 7, 7, '450000.00', '3150000.00', '2026-06-28 10:02:36', '2026-06-28 10:02:36'),
(14, 6, 7, 11, '450000.00', '4950000.00', '2026-06-29 23:29:20', '2026-06-29 23:29:20'),
(15, 7, 17, 21, '12000.00', '252000.00', '2026-06-29 23:59:54', '2026-06-29 23:59:54'),
(16, 8, 17, 1, '12000.00', '12000.00', '2026-07-02 09:18:03', '2026-07-02 09:18:03');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategoris`
--

CREATE TABLE `kategoris` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategoris`
--

INSERT INTO `kategoris` (`id`, `nama_kategori`, `kode_kategori`, `deskripsi`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Elektronik', 'KAT-ELK', 'Perangkat elektronik dan gadget', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(2, 'Alat Tulis Kantor', 'KAT-ATK', 'Perlengkapan tulis dan kantor', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(3, 'Furnitur', 'KAT-FRN', 'Perabot dan furnitur kantor', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(4, 'Kebersihan', 'KAT-KBR', 'Produk kebersihan dan sanitasi', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(5, 'Komputer', 'KAT-KMP', 'Hardware dan aksesori komputer', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(6, 'Jaringan', 'KAT-JRN', 'Peralatan jaringan dan telekomunikasi', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(7, 'Mesin Kantor', 'KAT-MKN', 'Printer, scanner, fotokopi, dll', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000001_create_users_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_06_16_000002_create_kategoris_table', 1),
(5, '2026_06_16_000003_create_suppliers_table', 1),
(6, '2026_06_16_000004_create_barangs_table', 1),
(7, '2026_06_16_000005_create_barang_supplier_table', 1),
(8, '2026_06_16_000006_create_barang_masuks_table', 1),
(9, '2026_06_16_000007_create_detail_barang_masuks_table', 1),
(10, '2026_06_16_000008_create_barang_keluars_table', 1),
(11, '2026_06_16_000009_create_detail_barang_keluars_table', 1),
(12, '2026_06_28_142621_create_sessions_table', 2),
(13, '2026_06_30_090647_create_activity_log_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('pxCEfbmldpcUL30Qre4MyCckYhsREMGqk7fiKssW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'eyJfdG9rZW4iOiJFR000N3N0aEtJRlN3aUJNNXJPaDduWXd1RVZONEhOQXVkY2dZR0dwIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvdWFzd2ViMi50ZXN0In0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC91YXN3ZWIyLnRlc3QiLCJyb3V0ZSI6ImRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1783009019),
('tZPsQXNTCl7EdF0krO9A7TwoNWZMNer7TcEQ0URK', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', 'eyJfdG9rZW4iOiJvUWhFcmhkbXpaWGRQYnQ0QXZ6NGxqRG9sTHloTDl5c0M0VGhkb2FlIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1783009545);

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_supplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_supplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `kota` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_person` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `nama_supplier`, `kode_supplier`, `email`, `phone`, `alamat`, `kota`, `kontak_person`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'PT Sumber Jaya Abadi', 'SUP-001', 'info@sumberjaya.com', '021-5551001', 'Jl. Industri No. 12, Kawasan MM2100', 'Bekasi', 'Pak Herman', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(2, 'CV Maju Bersama', 'SUP-002', 'sales@majubersama.co.id', '022-5552002', 'Jl. Raya Cimahi No. 88', 'Bandung', 'Bu Rini', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(3, 'PT Global Tech Nusantara', 'SUP-003', 'order@globaltech.id', '021-5553003', 'Gedung Cyber Lt. 5, Jl. Rasuna Said', 'Jakarta Selatan', 'Pak Dodi', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(4, 'UD Sejahtera Mandiri', 'SUP-004', 'ud.sejahtera@gmail.com', '031-5554004', 'Jl. Rungkut Industri No. 23', 'Surabaya', 'Bu Lestari', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(5, 'PT Karya Prima Sentosa', 'SUP-005', 'procurement@karyaprima.com', '024-5555005', 'Jl. Pemuda No. 150', 'Semarang', 'Pak Agus', 1, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(6, 'PT DRI', 'SUP-XYK5', 'pt@gmail.com', '0986', 'bandung', 'bandung', '09876', 1, '2026-06-28 08:04:59', '2026-06-28 08:04:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','petugas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'petugas',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `address`, `is_active`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Administrator', 'admin@inventaris.com', NULL, '$2y$12$qBczQ1E5MBwkkomOJnhVBuT0v1yBz6yNx3uvmWZy.O61ntwWjwE3.', 'admin', '081234567890', 'Jl. Pusat No. 1, Jakarta', 1, NULL, '2026-06-28 07:23:00', '2026-06-28 07:23:00', NULL),
(2, 'Budi Santoso', 'budi@inventaris.com', NULL, '$2y$12$46XLJz7EpjdPx3xW0zqYn.KV8iMuir3vj.KlsSDgYOSvckPJCtbTG', 'petugas', '082345678901', 'Jl. Merdeka No. 5, Bandung', 1, NULL, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(3, 'Sari Dewi', 'sari@inventaris.com', NULL, '$2y$12$K/NObKlAbYKgIRqgayXmxOI/H5D596VuCI2RE6L3EBabbWguDKyBC', 'petugas', '083456789012', 'Jl. Sudirman No. 10, Surabaya', 1, NULL, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(4, 'Andi Wijaya', 'andi@inventaris.com', NULL, '$2y$12$EfYFz7rV6ZFDuMy.jrGF5u1REGUDlJJDk7Rr9Ke9YbzJmF0BXSqJS', 'petugas', '084567890123', NULL, 0, NULL, '2026-06-28 07:23:01', '2026-06-28 07:23:01', NULL),
(5, 'jaman', 'jamananip@gmail.com', NULL, '$2y$12$602bTcMXMcKm2DPFwAxjVO/TTzqT7bMhxGO6sSkUNTe5CxtDzjoLm', 'petugas', '087654', NULL, 1, 'CwXhxtDk9E1foyxc6rs7lQwGjFBEIwQbNl5uVgcuxuUxyQ19WYQNLmpPZZYr', '2026-06-28 10:13:04', '2026-06-28 10:13:04', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject` (`subject_type`,`subject_id`),
  ADD KEY `causer` (`causer_type`,`causer_id`),
  ADD KEY `activity_log_log_name_index` (`log_name`);

--
-- Indexes for table `barangs`
--
ALTER TABLE `barangs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barangs_kode_barang_unique` (`kode_barang`),
  ADD KEY `barangs_kategori_id_foreign` (`kategori_id`);

--
-- Indexes for table `barang_keluars`
--
ALTER TABLE `barang_keluars`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barang_keluars_no_transaksi_unique` (`no_transaksi`),
  ADD KEY `barang_keluars_user_id_foreign` (`user_id`);

--
-- Indexes for table `barang_masuks`
--
ALTER TABLE `barang_masuks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barang_masuks_no_transaksi_unique` (`no_transaksi`),
  ADD KEY `barang_masuks_supplier_id_foreign` (`supplier_id`),
  ADD KEY `barang_masuks_user_id_foreign` (`user_id`);

--
-- Indexes for table `barang_supplier`
--
ALTER TABLE `barang_supplier`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barang_supplier_barang_id_supplier_id_unique` (`barang_id`,`supplier_id`),
  ADD KEY `barang_supplier_supplier_id_foreign` (`supplier_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `detail_barang_keluars`
--
ALTER TABLE `detail_barang_keluars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_barang_keluars_barang_keluar_id_foreign` (`barang_keluar_id`),
  ADD KEY `detail_barang_keluars_barang_id_foreign` (`barang_id`);

--
-- Indexes for table `detail_barang_masuks`
--
ALTER TABLE `detail_barang_masuks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_barang_masuks_barang_masuk_id_foreign` (`barang_masuk_id`),
  ADD KEY `detail_barang_masuks_barang_id_foreign` (`barang_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategoris`
--
ALTER TABLE `kategoris`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kategoris_kode_kategori_unique` (`kode_kategori`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `suppliers_kode_supplier_unique` (`kode_supplier`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `barangs`
--
ALTER TABLE `barangs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `barang_keluars`
--
ALTER TABLE `barang_keluars`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `barang_masuks`
--
ALTER TABLE `barang_masuks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `barang_supplier`
--
ALTER TABLE `barang_supplier`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `detail_barang_keluars`
--
ALTER TABLE `detail_barang_keluars`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `detail_barang_masuks`
--
ALTER TABLE `detail_barang_masuks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategoris`
--
ALTER TABLE `kategoris`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barangs`
--
ALTER TABLE `barangs`
  ADD CONSTRAINT `barangs_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategoris` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `barang_keluars`
--
ALTER TABLE `barang_keluars`
  ADD CONSTRAINT `barang_keluars_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `barang_masuks`
--
ALTER TABLE `barang_masuks`
  ADD CONSTRAINT `barang_masuks_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `barang_masuks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `barang_supplier`
--
ALTER TABLE `barang_supplier`
  ADD CONSTRAINT `barang_supplier_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `barang_supplier_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `detail_barang_keluars`
--
ALTER TABLE `detail_barang_keluars`
  ADD CONSTRAINT `detail_barang_keluars_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `detail_barang_keluars_barang_keluar_id_foreign` FOREIGN KEY (`barang_keluar_id`) REFERENCES `barang_keluars` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `detail_barang_masuks`
--
ALTER TABLE `detail_barang_masuks`
  ADD CONSTRAINT `detail_barang_masuks_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `detail_barang_masuks_barang_masuk_id_foreign` FOREIGN KEY (`barang_masuk_id`) REFERENCES `barang_masuks` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
