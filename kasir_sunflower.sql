-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 18, 2026 at 09:04 AM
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
-- Database: `kasir_sunflower`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` enum('Bunga Plastik') NOT NULL DEFAULT 'Bunga Plastik',
  `selling_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `current_stock` int(11) NOT NULL DEFAULT 0,
  `minimum_stock` int(11) NOT NULL DEFAULT 0,
  `unit` varchar(50) NOT NULL DEFAULT 'pcs',
  `image_url` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `selling_price`, `current_stock`, `minimum_stock`, `unit`, `image_url`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(9, 'Daisy Kuning', 'Bunga Plastik', 20000.00, 19, 5, 'tangkai', 'uploads/products/product_20260512_205501_d7e8782f.jpg', NULL, 1, '2026-05-12 18:55:01', '2026-06-03 10:35:27'),
(10, 'Daisy Putih', 'Bunga Plastik', 20000.00, 18, 5, 'tangkai', 'uploads/products/product_20260512_211436_6f30528c.jpg', NULL, 1, '2026-05-12 19:14:36', '2026-06-15 05:04:31'),
(11, 'Lily Kuning', 'Bunga Plastik', 35000.00, 49, 5, 'tangkai', 'uploads/products/product_20260512_211553_8cd4a9f2.jpg', NULL, 1, '2026-05-12 19:15:53', '2026-06-04 01:24:53'),
(12, 'Lily Pink', 'Bunga Plastik', 35000.00, 21, 0, 'tangkai', 'uploads/products/product_20260512_211630_48d9e116.jpg', NULL, 1, '2026-05-12 19:16:30', '2026-06-04 02:15:14'),
(13, 'Lily Biru', 'Bunga Plastik', 35000.00, 17, 5, 'tangkai', 'uploads/products/product_20260512_211724_3311e049.jpg', NULL, 1, '2026-05-12 19:17:24', '2026-06-02 11:24:18'),
(14, 'Lily Peach', 'Bunga Plastik', 35000.00, 8, 5, 'tangkai', 'uploads/products/product_20260512_211854_80b86476.jpg', NULL, 1, '2026-05-12 19:18:54', '2026-05-24 13:49:48'),
(15, 'Mawar Biru', 'Bunga Plastik', 35000.00, 22, 5, 'tangkai', 'uploads/products/product_20260512_211943_c643bf79.jpg', NULL, 1, '2026-05-12 19:19:43', '2026-05-24 13:49:48'),
(16, 'Mawar Pink', 'Bunga Plastik', 35000.00, 19, 5, 'tangkai', 'uploads/products/product_20260512_212024_835dbb54.jpg', NULL, 1, '2026-05-12 19:20:24', '2026-06-02 11:24:18'),
(17, 'Mawar Biru Muda', 'Bunga Plastik', 35000.00, 34, 5, 'tangkai', 'uploads/products/product_20260512_212112_44ac8c2e.jpg', NULL, 1, '2026-05-12 19:21:12', '2026-05-24 13:49:48'),
(18, 'Mawar Hijau', 'Bunga Plastik', 35000.00, 39, 5, 'tangkai', 'uploads/products/product_20260512_212143_0c75a49c.jpg', NULL, 1, '2026-05-12 19:21:43', '2026-06-04 02:16:33'),
(19, 'Mawar Kuning', 'Bunga Plastik', 35000.00, 19, 5, 'tangkai', 'uploads/products/product_20260512_212227_65f4ae02.jpg', NULL, 1, '2026-05-12 19:22:27', '2026-05-24 13:49:48'),
(20, 'Mawar Merah', 'Bunga Plastik', 35000.00, 13, 5, 'tangkai', 'uploads/products/product_20260512_212258_d432415a.jpg', NULL, 1, '2026-05-12 19:22:58', '2026-06-04 02:15:52'),
(21, 'Crysanthemum Kuning', 'Bunga Plastik', 20000.00, 29, 5, 'tangkai', 'uploads/products/product_20260512_212401_eb6e52f5.jpg', NULL, 0, '2026-05-12 19:24:01', '2026-05-24 13:49:48'),
(22, 'Crysanthemum Ungu', 'Bunga Plastik', 20000.00, 24, 5, 'tangkai', 'uploads/products/product_20260512_212438_2f37cffa.jpg', NULL, 1, '2026-05-12 19:24:38', '2026-05-24 13:49:48'),
(23, 'Crysanthemum Merah', 'Bunga Plastik', 20000.00, 19, 5, 'tangkai', 'uploads/products/product_20260512_212531_3149b1f4.jpg', NULL, 1, '2026-05-12 19:25:31', '2026-05-24 13:49:48'),
(24, 'Anggrek Latex Hijau', 'Bunga Plastik', 50000.00, 25, 5, 'tangkai', 'uploads/products/product_20260512_212617_fe22845a.jpg', NULL, 1, '2026-05-12 19:26:17', '2026-05-24 13:49:48'),
(25, 'Anggrek Latex Ungu', 'Bunga Plastik', 50000.00, 12, 5, 'tangkai', 'uploads/products/product_20260512_212712_065c3c69.jpg', NULL, 1, '2026-05-12 19:27:12', '2026-05-24 13:49:48'),
(26, 'Alium Ungu', 'Bunga Plastik', 34000.00, 0, 5, 'tangkai', 'uploads/products/product_20260512_212821_81848ed0.jpg', NULL, 1, '2026-05-12 19:28:21', '2026-06-04 01:48:51'),
(27, 'Hydrangea Putih', 'Bunga Plastik', 25000.00, 27, 5, 'tangkai', 'uploads/products/product_20260512_212907_03a38505.jpg', NULL, 1, '2026-05-12 19:29:07', '2026-05-24 13:49:48'),
(28, 'Hydrangea Ungu', 'Bunga Plastik', 25000.00, 34, 5, 'pcs', 'uploads/products/product_20260512_212936_e02dc88d.jpg', NULL, 1, '2026-05-12 19:29:36', '2026-05-24 13:49:48'),
(29, 'Bougenville Ungu', 'Bunga Plastik', 25000.00, 34, 5, 'tangkai', 'uploads/products/product_20260512_213009_d31c528f.jpg', NULL, 1, '2026-05-12 19:30:09', '2026-05-24 13:49:48'),
(30, 'Daun Anggur', 'Bunga Plastik', 9900.00, 22, 5, 'tangkai', 'uploads/products/product_20260512_213038_27c14469.jpg', NULL, 1, '2026-05-12 19:30:38', '2026-05-24 13:49:48'),
(31, 'Daun Pakis', 'Bunga Plastik', 10000.00, 23, 5, 'tangkai', 'uploads/products/product_20260512_213111_5b7c652f.jpg', NULL, 1, '2026-05-12 19:31:11', '2026-05-24 13:49:48'),
(32, 'Rumput', 'Bunga Plastik', 15000.00, 19, 5, 'tangkai', 'uploads/products/product_20260512_213143_c71f920d.jpg', NULL, 1, '2026-05-12 19:31:43', '2026-05-24 13:49:48'),
(33, 'Eukaliptus', 'Bunga Plastik', 20000.00, 27, 5, 'tangkai', 'uploads/products/product_20260512_213225_2a4909aa.jpg', NULL, 1, '2026-05-12 19:32:25', '2026-05-24 13:49:48'),
(34, 'Sirih Belanda', 'Bunga Plastik', 80000.00, 21, 5, 'tangkai', 'uploads/products/product_20260512_213300_4b418c40.jpg', NULL, 1, '2026-05-12 19:33:00', '2026-05-24 13:49:48'),
(35, 'Lavender', 'Bunga Plastik', 10000.00, 60, 5, 'pcs', 'uploads/products/product_20260521_181654_b649c6bf.jpg', NULL, 1, '2026-05-21 16:02:50', '2026-05-24 13:49:48'),
(36, 'Lavender Ungu', 'Bunga Plastik', 15000.00, 25, 5, 'tangkai', 'uploads/products/product_20260521_203512_9e8ceafb.jpg', NULL, 1, '2026-05-21 18:31:36', '2026-05-24 13:49:48'),
(37, 'test', 'Bunga Plastik', 10000.00, 15, 5, 'pcs', 'uploads/products/product_20260524_155201_5b36d85c.jpg', NULL, 1, '2026-05-24 13:52:01', '2026-05-24 13:52:01'),
(38, 'Bunga Plastik', 'Bunga Plastik', 15000.00, 8, 5, 'tangkai', NULL, NULL, 1, '2026-05-24 19:03:07', '2026-05-24 19:24:55'),
(39, 'Bunga Kertas', 'Bunga Plastik', 15000.00, 10, 5, 'plastik', NULL, NULL, 1, '2026-05-24 19:18:09', '2026-05-24 19:43:15'),
(40, 'Bunga Kertas', 'Bunga Plastik', 19900.00, 10, 5, 'tangkai', NULL, NULL, 1, '2026-05-24 19:20:26', '2026-05-24 19:20:26'),
(41, 'Bunga Kertas', 'Bunga Plastik', 20000.00, 10, 5, 'tangkai', NULL, NULL, 1, '2026-05-24 19:42:15', '2026-05-24 19:42:15'),
(42, 'Pita', 'Bunga Plastik', 10000.00, 5, 5, 'pcs', NULL, NULL, 1, '2026-06-04 01:23:59', '2026-06-04 01:23:59');

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name_snapshot` varchar(150) NOT NULL,
  `movement_type` enum('IN','OUT_SALE','ADJUSTMENT_IN','ADJUSTMENT_OUT','SET_STOCK') NOT NULL,
  `quantity` int(11) NOT NULL,
  `stock_before` int(11) NOT NULL,
  `stock_after` int(11) NOT NULL,
  `note` text DEFAULT NULL,
  `reference_transaction_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `product_id`, `product_name_snapshot`, `movement_type`, `quantity`, `stock_before`, `stock_after`, `note`, `reference_transaction_id`, `created_at`) VALUES
(1, 13, 'Lily Biru', 'SET_STOCK', 19, 0, 19, 'Salah catat stok', NULL, '2026-05-12 14:34:29'),
(2, 12, 'Lily Pink', 'IN', 2, 23, 25, 'Stok masuk', NULL, '2026-05-18 22:00:38'),
(4, 10, 'Daisy Putih', 'OUT_SALE', 2, 26, 24, 'Penjualan nota TRX-20260519-0001', 1, '2026-05-19 20:12:23'),
(5, 9, 'Daisy Kuning', 'OUT_SALE', 3, 26, 23, 'Penjualan nota TRX-20260519-0001', 1, '2026-05-19 20:12:23'),
(6, 9, 'Daisy Kuning', 'OUT_SALE', 4, 23, 19, 'Penjualan nota TRX-20260519-0002', 2, '2026-05-19 20:13:13'),
(7, 14, 'Lily Peach', 'OUT_SALE', 2, 12, 10, 'Penjualan nota TRX-20260519-0002', 2, '2026-05-19 20:13:13'),
(8, 14, 'Lily Peach', 'OUT_SALE', 1, 10, 9, 'Penjualan nota TRX-20260519-0003', 3, '2026-05-19 20:16:48'),
(9, 15, 'Mawar Biru', 'OUT_SALE', 1, 23, 22, 'Penjualan nota TRX-20260519-0003', 3, '2026-05-19 20:16:48'),
(10, 14, 'Lily Peach', 'OUT_SALE', 1, 9, 8, 'Penjualan nota TRX-20260519-0004', 4, '2026-05-19 20:17:10'),
(11, 10, 'Daisy Putih', 'OUT_SALE', 1, 24, 23, 'Penjualan nota TRX-20260520-0001', 5, '2026-05-20 06:59:27'),
(12, 9, 'Daisy Kuning', 'OUT_SALE', 1, 19, 18, 'Penjualan nota TRX-20260520-0001', 5, '2026-05-20 06:59:27'),
(13, 10, 'Daisy Putih', 'OUT_SALE', 1, 23, 22, 'Penjualan nota TRX-20260521-0001', 6, '2026-05-21 04:12:03'),
(14, 10, 'Daisy Putih', 'OUT_SALE', 1, 22, 21, 'Penjualan nota TRX-20260521-0002', 7, '2026-05-21 04:26:31'),
(15, 10, 'Daisy Putih', 'OUT_SALE', 1, 21, 20, 'Penjualan nota TRX-20260521-0003', 8, '2026-05-21 04:27:48'),
(16, 10, 'Daisy Putih', 'ADJUSTMENT_IN', 1, 20, 21, 'Pembatalan nota TRX-20260521-0003', 8, '2026-05-21 04:28:00'),
(17, 10, 'Daisy Putih', 'OUT_SALE', 1, 21, 20, 'Penjualan nota TRX-20260521-0004', 9, '2026-05-21 04:28:09'),
(18, 10, 'Daisy Putih', 'OUT_SALE', 1, 20, 19, 'Penjualan nota TRX-20260521-0005', 10, '2026-05-21 04:36:15'),
(19, 11, 'Lily Kuning', 'OUT_SALE', 1, 40, 39, 'Penjualan nota TRX-20260521-0005', 10, '2026-05-21 04:36:15'),
(20, 12, 'Lily Pink', 'OUT_SALE', 2, 25, 23, 'Penjualan nota TRX-20260521-0006', 11, '2026-05-21 07:24:44'),
(21, 26, 'Alium Ungu', 'IN', 10, 16, 26, 'restok', NULL, '2026-05-21 07:12:58'),
(22, 27, 'Hydrangea Putih', 'ADJUSTMENT_OUT', 8, 55, 47, 'Barang rusak', NULL, '2026-05-21 07:19:03'),
(23, 27, 'Hydrangea Putih', 'ADJUSTMENT_OUT', 10, 47, 37, 'Barang rusak', NULL, '2026-05-21 07:19:36'),
(24, 12, 'Lily Pink', 'OUT_SALE', 1, 23, 22, 'Penjualan nota TRX-20260521-0007', 12, '2026-05-21 12:32:55'),
(25, 12, 'Lily Pink', 'OUT_SALE', 1, 22, 21, 'Penjualan nota TRX-20260521-0009', 14, '2026-05-21 12:35:08'),
(26, 24, 'Anggrek Latex Hijau', 'IN', 20, 5, 25, 'restok', NULL, '2026-05-21 10:52:37'),
(27, 27, 'Hydrangea Putih', 'ADJUSTMENT_OUT', 10, 37, 27, 'Barang rusak', NULL, '2026-05-20 10:54:11'),
(28, 35, 'Lavender', 'ADJUSTMENT_OUT', 15, 20, 5, 'Salah catat stok', NULL, '2026-05-21 11:08:12'),
(29, 35, 'Lavender', 'IN', 20, 5, 25, 'Stok masuk', NULL, '2026-05-22 11:20:29'),
(30, 11, 'Lily Kuning', 'ADJUSTMENT_OUT', 5, 39, 34, 'Barang hilang', NULL, '2026-05-20 11:23:23'),
(31, 9, 'Daisy Kuning', 'OUT_SALE', 1, 18, 17, 'Penjualan nota TRX-20260521-0010', 15, '2026-05-21 16:39:55'),
(32, 11, 'Lily Kuning', 'OUT_SALE', 1, 34, 33, 'Penjualan nota TRX-20260521-0010', 15, '2026-05-21 16:39:55'),
(33, 9, 'Daisy Kuning', 'ADJUSTMENT_IN', 1, 17, 18, 'Pembatalan nota TRX-20260521-0010', 15, '2026-05-21 16:54:07'),
(34, 11, 'Lily Kuning', 'ADJUSTMENT_IN', 1, 33, 34, 'Pembatalan nota TRX-20260521-0010', 15, '2026-05-21 16:54:07'),
(35, 9, 'Daisy Kuning', 'OUT_SALE', 1, 18, 17, 'Penjualan nota TRX-20260521-0011', 16, '2026-05-21 16:56:37'),
(36, 10, 'Daisy Putih', 'OUT_SALE', 1, 19, 18, 'Penjualan nota TRX-20260521-0011', 16, '2026-05-21 16:56:37'),
(37, 12, 'Lily Pink', 'ADJUSTMENT_IN', 1, 21, 22, 'Pembatalan nota TRX-20260521-0009', 14, '2026-05-21 17:05:26'),
(38, 35, 'Lavender', 'IN', 35, 25, 60, 'Stok masuk', NULL, '2026-05-21 13:38:44'),
(39, 36, 'Lavender Ungu', 'SET_STOCK', 10, 15, 25, 'Barang rusak', NULL, '2026-05-21 13:39:33'),
(40, 10, 'Daisy Putih', 'OUT_SALE', 1, 18, 17, 'Penjualan nota TRX-20260521-0012', 17, '2026-05-21 18:40:13'),
(41, 13, 'Lily Biru', 'OUT_SALE', 1, 18, 17, 'Penjualan nota TRX-20260521-0012', 17, '2026-05-21 18:40:13'),
(42, 10, 'Daisy Putih', 'ADJUSTMENT_IN', 1, 17, 18, 'Pembatalan nota TRX-20260521-0012', 17, '2026-05-21 18:41:41'),
(43, 13, 'Lily Biru', 'ADJUSTMENT_IN', 1, 17, 18, 'Pembatalan nota TRX-20260521-0012', 17, '2026-05-21 18:41:41'),
(44, 26, 'Alium Ungu', 'IN', 10, 26, 36, 'Stok masuk', NULL, '2026-05-24 14:27:16'),
(45, 9, 'Daisy Kuning', 'SET_STOCK', 3, 17, 20, 'Barang rusak', NULL, '2026-05-24 14:30:50'),
(46, 9, 'Daisy Kuning', 'OUT_SALE', 1, 20, 19, 'Penjualan nota TRX-20260524-0001', 18, '2026-05-24 19:33:44'),
(47, 26, 'Alium Ungu', 'OUT_SALE', 1, 36, 35, 'Penjualan nota TRX-20260524-0001', 18, '2026-05-24 19:33:44'),
(48, 9, 'Daisy Kuning', 'ADJUSTMENT_IN', 1, 19, 20, 'Pembatalan nota TRX-20260524-0001', 18, '2026-05-24 19:36:53'),
(49, 26, 'Alium Ungu', 'ADJUSTMENT_IN', 1, 35, 36, 'Pembatalan nota TRX-20260524-0001', 18, '2026-05-24 19:36:53'),
(50, 26, 'Alium Ungu', 'IN', 9, 36, 45, 'Stok masuk', NULL, '2026-05-24 14:44:24'),
(51, 9, 'Daisy Kuning', 'SET_STOCK', 0, 20, 20, 'Barang rusak', NULL, '2026-05-24 14:45:00'),
(52, 9, 'Daisy Kuning', 'OUT_SALE', 1, 20, 19, 'Penjualan nota TRX-20260524-0002', 19, '2026-05-24 19:46:23'),
(53, 26, 'Alium Ungu', 'OUT_SALE', 1, 45, 44, 'Penjualan nota TRX-20260524-0002', 19, '2026-05-24 19:46:23'),
(54, 9, 'Daisy Kuning', 'ADJUSTMENT_IN', 1, 19, 20, 'Pembatalan nota TRX-20260524-0002', 19, '2026-05-24 19:47:35'),
(55, 26, 'Alium Ungu', 'ADJUSTMENT_IN', 1, 44, 45, 'Pembatalan nota TRX-20260524-0002', 19, '2026-05-24 19:47:35'),
(56, 10, 'Daisy Putih', 'OUT_SALE', 2, 18, 16, 'Penjualan nota TRX-20260525-0001', 20, '2026-05-25 12:19:51'),
(57, 10, 'Daisy Putih', 'OUT_SALE', 1, 16, 15, 'Penjualan nota TRX-20260602-0001', 21, '2026-06-02 11:24:18'),
(58, 13, 'Lily Biru', 'OUT_SALE', 1, 18, 17, 'Penjualan nota TRX-20260602-0001', 21, '2026-06-02 11:24:18'),
(59, 16, 'Mawar Pink', 'OUT_SALE', 1, 20, 19, 'Penjualan nota TRX-20260602-0001', 21, '2026-06-02 11:24:18'),
(60, 20, 'Mawar Merah', 'OUT_SALE', 1, 15, 14, 'Penjualan nota TRX-20260602-0001', 21, '2026-06-02 11:24:18'),
(61, 10, 'Daisy Putih', 'OUT_SALE', 1, 15, 14, 'Penjualan nota TRX-20260603-0001', 22, '2026-06-03 10:35:27'),
(62, 9, 'Daisy Kuning', 'OUT_SALE', 1, 20, 19, 'Penjualan nota TRX-20260603-0001', 22, '2026-06-03 10:35:27'),
(63, 10, 'Daisy Putih', 'OUT_SALE', 1, 14, 13, 'Penjualan nota TRX-20260604-0001', 41, '2026-06-04 01:21:19'),
(64, 11, 'Lily Kuning', 'IN', 15, 34, 49, 'Stok masuk', NULL, '2026-06-02 20:24:53'),
(65, 26, 'Alium Ungu', 'ADJUSTMENT_OUT', 10, 45, 35, 'Koreksi manual', NULL, '2026-06-03 20:25:35'),
(66, 26, 'Alium Ungu', 'ADJUSTMENT_IN', 10, 35, 45, 'Barang rusak', NULL, '2026-06-03 20:26:20'),
(67, 26, 'Alium Ungu', 'SET_STOCK', 40, 45, 5, 'Barang rusak', NULL, '2026-06-03 20:26:35'),
(68, 10, 'Daisy Putih', 'ADJUSTMENT_IN', 1, 13, 14, 'Pembatalan nota TRX-20260604-0001', 41, '2026-06-04 01:27:00'),
(69, 26, 'Alium Ungu', 'SET_STOCK', 5, 5, 0, 'Barang rusak', NULL, '2026-06-03 20:48:51'),
(70, 10, 'Daisy Putih', 'OUT_SALE', 1, 14, 13, 'Penjualan nota TRX-20260604-0003', 43, '2026-06-04 02:15:14'),
(71, 12, 'Lily Pink', 'OUT_SALE', 1, 22, 21, 'Penjualan nota TRX-20260604-0003', 43, '2026-06-04 02:15:14'),
(72, 20, 'Mawar Merah', 'OUT_SALE', 1, 14, 13, 'Penjualan nota TRX-20260604-0004', 44, '2026-06-04 02:15:52'),
(73, 18, 'Mawar Hijau', 'OUT_SALE', 1, 40, 39, 'Penjualan nota TRX-20260604-0005', 45, '2026-06-04 02:16:33'),
(74, 10, 'Daisy Putih', 'IN', 10, 13, 23, 'Stok masuk', NULL, '2026-06-14 23:46:20'),
(75, 10, 'Daisy Putih', 'ADJUSTMENT_OUT', 3, 23, 20, 'Barang rusak', NULL, '2026-06-14 23:47:41'),
(76, 10, 'Daisy Putih', 'OUT_SALE', 1, 20, 19, 'Penjualan nota TRX-20260615-0001', 46, '2026-06-15 04:48:26'),
(77, 10, 'Daisy Putih', 'OUT_SALE', 1, 19, 18, 'Penjualan nota TRX-20260615-0002', 47, '2026-06-15 05:04:31');

-- --------------------------------------------------------

--
-- Table structure for table `store_settings`
--

CREATE TABLE `store_settings` (
  `id` int(11) NOT NULL,
  `store_name` varchar(150) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `owner_name` varchar(100) DEFAULT NULL,
  `receipt_note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `store_settings`
--

INSERT INTO `store_settings` (`id`, `store_name`, `address`, `phone`, `owner_name`, `receipt_note`, `created_at`, `updated_at`) VALUES
(1, 'Toko Bunga Sunflower', 'Jln. Baron Km 3', '-', 'Pemilik Toko', 'Terima kasih sudah berbelanja.', '2026-05-10 09:41:02', '2026-05-10 09:41:02');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `receipt_number` varchar(30) NOT NULL,
  `transaction_date` datetime NOT NULL DEFAULT current_timestamp(),
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('Tunai','Transfer Manual','QRIS Manual') NOT NULL,
  `payment_status` enum('Menunggu Pembayaran','Lunas','Gagal','Dibatalkan') NOT NULL DEFAULT 'Menunggu Pembayaran',
  `note` text DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `stock_deducted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `receipt_number`, `transaction_date`, `subtotal`, `discount`, `grand_total`, `payment_method`, `payment_status`, `note`, `created_by`, `stock_deducted`, `created_at`, `updated_at`) VALUES
(1, 'TRX-20260519-0001', '2026-05-20 03:12:23', 100000.00, 0.00, 100000.00, 'Tunai', 'Lunas', '', 'Admin Toko', 1, '2026-05-19 20:12:23', '2026-05-19 20:12:23'),
(2, 'TRX-20260519-0002', '2026-05-20 03:13:13', 150000.00, 0.00, 150000.00, 'QRIS Manual', 'Lunas', '', 'Admin Toko', 1, '2026-05-19 20:13:13', '2026-05-19 20:13:13'),
(3, 'TRX-20260519-0003', '2026-05-20 03:16:48', 70000.00, 0.00, 70000.00, 'Transfer Manual', 'Lunas', '', 'Admin Toko', 1, '2026-05-19 20:16:48', '2026-05-19 20:16:48'),
(4, 'TRX-20260519-0004', '2026-05-20 03:17:10', 35000.00, 0.00, 35000.00, 'Tunai', 'Lunas', '', 'Admin Toko', 1, '2026-05-19 20:17:10', '2026-05-19 20:17:10'),
(5, 'TRX-20260520-0001', '2026-05-20 13:59:27', 40000.00, 0.00, 40000.00, 'Tunai', 'Lunas', '', 'Admin Toko', 1, '2026-05-20 06:59:27', '2026-05-20 06:59:27'),
(6, 'TRX-20260521-0001', '2026-05-21 11:12:03', 20000.00, 0.00, 20000.00, 'Tunai', 'Lunas', '', 'Admin Toko', 1, '2026-05-21 04:12:03', '2026-05-21 04:12:03'),
(7, 'TRX-20260521-0002', '2026-05-21 11:26:31', 20000.00, 0.00, 20000.00, 'Tunai', 'Lunas', '', 'Admin Toko', 1, '2026-05-21 04:26:31', '2026-05-21 04:26:31'),
(8, 'TRX-20260521-0003', '2026-05-21 11:27:48', 20000.00, 0.00, 20000.00, 'QRIS Manual', 'Dibatalkan', '', 'Admin Toko', 0, '2026-05-21 04:27:48', '2026-05-21 04:28:00'),
(9, 'TRX-20260521-0004', '2026-05-21 11:28:09', 20000.00, 0.00, 20000.00, 'QRIS Manual', 'Lunas', '', 'Admin Toko', 1, '2026-05-21 04:28:09', '2026-05-21 04:28:09'),
(10, 'TRX-20260521-0005', '2026-05-21 11:35:58', 55000.00, 0.00, 55000.00, 'QRIS Manual', 'Lunas', '', 'Admin Toko', 1, '2026-05-21 04:35:58', '2026-05-21 04:36:15'),
(11, 'TRX-20260521-0006', '2026-05-21 14:24:23', 70000.00, 0.00, 70000.00, 'QRIS Manual', 'Lunas', '', 'Admin Toko', 1, '2026-05-21 07:24:23', '2026-05-21 07:24:44'),
(12, 'TRX-20260521-0007', '2026-05-21 19:32:00', 35000.00, 5000.00, 30000.00, 'Tunai', 'Lunas', '', 'Admin Toko', 1, '2026-05-21 12:32:00', '2026-05-21 12:32:55'),
(13, 'TRX-20260521-0008', '2026-05-21 19:33:14', 35000.00, 0.00, 35000.00, 'Tunai', 'Dibatalkan', '', 'Admin Toko', 0, '2026-05-21 12:33:14', '2026-05-21 12:34:51'),
(14, 'TRX-20260521-0009', '2026-05-21 19:35:04', 35000.00, 0.00, 35000.00, 'QRIS Manual', 'Dibatalkan', '', 'Admin Toko', 0, '2026-05-21 12:35:04', '2026-05-21 17:05:26'),
(15, 'TRX-20260521-0010', '2026-05-21 23:31:51', 55000.00, 0.00, 55000.00, 'Tunai', 'Dibatalkan', '', 'Admin Toko', 0, '2026-05-21 16:31:51', '2026-05-21 16:54:07'),
(16, 'TRX-20260521-0011', '2026-05-21 23:56:27', 40000.00, 0.00, 40000.00, 'Transfer Manual', 'Lunas', '', 'Admin Toko', 1, '2026-05-21 16:56:27', '2026-05-21 16:56:37'),
(17, 'TRX-20260521-0012', '2026-05-22 01:40:08', 55000.00, 0.00, 55000.00, 'Tunai', 'Dibatalkan', '', 'Admin Toko', 0, '2026-05-21 18:40:08', '2026-05-21 18:41:41'),
(18, 'TRX-20260524-0001', '2026-05-25 02:32:56', 54000.00, 0.00, 54000.00, 'Tunai', 'Dibatalkan', '', 'Admin Toko', 0, '2026-05-24 19:32:56', '2026-05-24 19:36:53'),
(19, 'TRX-20260524-0002', '2026-05-25 02:45:55', 54000.00, 0.00, 54000.00, 'Tunai', 'Dibatalkan', '', 'Admin Toko', 0, '2026-05-24 19:45:55', '2026-05-24 19:47:35'),
(20, 'TRX-20260525-0001', '2026-05-25 19:19:22', 40000.00, 0.00, 40000.00, 'QRIS Manual', 'Lunas', '', 'Admin Toko', 1, '2026-05-25 12:19:22', '2026-05-25 12:19:51'),
(21, 'TRX-20260602-0001', '2026-06-02 18:24:15', 125000.00, 0.00, 125000.00, 'Tunai', 'Lunas', '', 'Admin Toko', 1, '2026-06-02 11:24:15', '2026-06-02 11:24:18'),
(22, 'TRX-20260603-0001', '2026-06-03 17:35:10', 40000.00, 15000.00, 25000.00, 'Tunai', 'Lunas', '', 'Admin Toko', 1, '2026-06-03 10:35:10', '2026-06-03 10:35:27'),
(23, 'TRX-DEMO-20250705-01', '2025-07-05 10:15:00', 1050000.00, 0.00, 1050000.00, 'Tunai', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2025-07-05 03:15:00', '2025-07-05 03:15:00'),
(24, 'TRX-DEMO-20250718-01', '2025-07-18 14:20:00', 1030000.00, 0.00, 1030000.00, 'QRIS Manual', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2025-07-18 07:20:00', '2025-07-18 07:20:00'),
(25, 'TRX-DEMO-20250806-01', '2025-08-06 11:30:00', 1100000.00, 0.00, 1100000.00, 'Tunai', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2025-08-06 04:30:00', '2025-08-06 04:30:00'),
(26, 'TRX-DEMO-20250821-01', '2025-08-21 15:10:00', 1050000.00, 0.00, 1050000.00, 'Transfer Manual', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2025-08-21 08:10:00', '2025-08-21 08:10:00'),
(27, 'TRX-DEMO-20250904-01', '2025-09-04 09:45:00', 1000000.00, 0.00, 1000000.00, 'Tunai', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2025-09-04 02:45:00', '2025-09-04 02:45:00'),
(28, 'TRX-DEMO-20250923-01', '2025-09-23 13:25:00', 1060000.00, 0.00, 1060000.00, 'QRIS Manual', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2025-09-23 06:25:00', '2025-09-23 06:25:00'),
(29, 'TRX-DEMO-20251008-01', '2025-10-08 10:40:00', 1120000.00, 0.00, 1120000.00, 'Tunai', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2025-10-08 03:40:00', '2025-10-08 03:40:00'),
(30, 'TRX-DEMO-20251025-01', '2025-10-25 16:05:00', 1080000.00, 0.00, 1080000.00, 'Transfer Manual', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2025-10-25 09:05:00', '2025-10-25 09:05:00'),
(31, 'TRX-DEMO-20251107-01', '2025-11-07 12:10:00', 1015000.00, 0.00, 1015000.00, 'QRIS Manual', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2025-11-07 05:10:00', '2025-11-07 05:10:00'),
(32, 'TRX-DEMO-20251122-01', '2025-11-22 15:30:00', 1015000.00, 0.00, 1015000.00, 'Tunai', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2025-11-22 08:30:00', '2025-11-22 08:30:00'),
(33, 'TRX-DEMO-20251209-01', '2025-12-09 10:00:00', 1140000.00, 0.00, 1140000.00, 'Tunai', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2025-12-09 03:00:00', '2025-12-09 03:00:00'),
(34, 'TRX-DEMO-20251227-01', '2025-12-27 14:45:00', 1140000.00, 0.00, 1140000.00, 'QRIS Manual', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2025-12-27 07:45:00', '2025-12-27 07:45:00'),
(35, 'TRX-DEMO-20260110-01', '2026-01-10 11:15:00', 1050000.00, 0.00, 1050000.00, 'Transfer Manual', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2026-01-10 04:15:00', '2026-01-10 04:15:00'),
(36, 'TRX-DEMO-20260124-01', '2026-01-24 13:35:00', 1050000.00, 0.00, 1050000.00, 'Tunai', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2026-01-24 06:35:00', '2026-01-24 06:35:00'),
(37, 'TRX-DEMO-20260206-01', '2026-02-06 10:25:00', 1020000.00, 0.00, 1020000.00, 'Tunai', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2026-02-06 03:25:00', '2026-02-06 03:25:00'),
(38, 'TRX-DEMO-20260220-01', '2026-02-20 15:50:00', 1020000.00, 0.00, 1020000.00, 'QRIS Manual', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2026-02-20 08:50:00', '2026-02-20 08:50:00'),
(39, 'TRX-DEMO-20260308-01', '2026-03-08 09:55:00', 1100000.00, 0.00, 1100000.00, 'Tunai', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2026-03-08 02:55:00', '2026-03-08 02:55:00'),
(40, 'TRX-DEMO-20260326-01', '2026-03-26 16:20:00', 1090000.00, 0.00, 1090000.00, 'Transfer Manual', 'Lunas', 'Data demo laporan', 'Admin Toko', 1, '2026-03-26 09:20:00', '2026-03-26 09:20:00'),
(41, 'TRX-20260604-0001', '2026-06-04 08:21:06', 20000.00, 0.00, 20000.00, 'QRIS Manual', 'Dibatalkan', '', 'Admin Toko', 0, '2026-06-04 01:21:06', '2026-06-04 01:27:00'),
(42, 'TRX-20260604-0002', '2026-06-04 08:22:40', 110000.00, 0.00, 110000.00, 'Transfer Manual', 'Dibatalkan', '', 'Admin Toko', 0, '2026-06-04 01:22:40', '2026-06-04 01:22:48'),
(43, 'TRX-20260604-0003', '2026-06-04 09:15:11', 55000.00, 0.00, 55000.00, 'Transfer Manual', 'Lunas', '', 'Admin Toko', 1, '2026-06-04 02:15:11', '2026-06-04 02:15:14'),
(44, 'TRX-20260604-0004', '2026-06-04 09:15:50', 35000.00, 0.00, 35000.00, 'Tunai', 'Lunas', '', 'Admin Toko', 1, '2026-06-04 02:15:50', '2026-06-04 02:15:52'),
(45, 'TRX-20260604-0005', '2026-06-04 09:16:30', 35000.00, 0.00, 35000.00, 'QRIS Manual', 'Lunas', '', 'Admin Toko', 1, '2026-06-04 02:16:30', '2026-06-04 02:16:33'),
(46, 'TRX-20260615-0001', '2026-06-15 11:48:22', 20000.00, 0.00, 20000.00, 'QRIS Manual', 'Lunas', '', 'Admin Toko', 1, '2026-06-15 04:48:22', '2026-06-15 04:48:26'),
(47, 'TRX-20260615-0002', '2026-06-15 12:04:28', 20000.00, 0.00, 20000.00, 'Tunai', 'Lunas', '', 'Admin Toko', 1, '2026-06-15 05:04:28', '2026-06-15 05:04:31');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_items`
--

CREATE TABLE `transaction_items` (
  `id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name_snapshot` varchar(150) NOT NULL,
  `unit_price_snapshot` decimal(12,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data for table `transaction_items`
--

INSERT INTO `transaction_items` (`id`, `transaction_id`, `product_id`, `product_name_snapshot`, `unit_price_snapshot`, `quantity`, `subtotal`, `created_at`) VALUES
(1, 1, 10, 'Daisy Putih', 20000.00, 2, 40000.00, '2026-05-19 20:12:23'),
(2, 1, 9, 'Daisy Kuning', 20000.00, 3, 60000.00, '2026-05-19 20:12:23'),
(3, 2, 9, 'Daisy Kuning', 20000.00, 4, 80000.00, '2026-05-19 20:13:13'),
(4, 2, 14, 'Lily Peach', 35000.00, 2, 70000.00, '2026-05-19 20:13:13'),
(5, 3, 14, 'Lily Peach', 35000.00, 1, 35000.00, '2026-05-19 20:16:48'),
(6, 3, 15, 'Mawar Biru', 35000.00, 1, 35000.00, '2026-05-19 20:16:48'),
(7, 4, 14, 'Lily Peach', 35000.00, 1, 35000.00, '2026-05-19 20:17:10'),
(8, 5, 10, 'Daisy Putih', 20000.00, 1, 20000.00, '2026-05-20 06:59:27'),
(9, 5, 9, 'Daisy Kuning', 20000.00, 1, 20000.00, '2026-05-20 06:59:27'),
(10, 6, 10, 'Daisy Putih', 20000.00, 1, 20000.00, '2026-05-21 04:12:03'),
(11, 7, 10, 'Daisy Putih', 20000.00, 1, 20000.00, '2026-05-21 04:26:31'),
(12, 8, 10, 'Daisy Putih', 20000.00, 1, 20000.00, '2026-05-21 04:27:48'),
(13, 9, 10, 'Daisy Putih', 20000.00, 1, 20000.00, '2026-05-21 04:28:09'),
(14, 10, 10, 'Daisy Putih', 20000.00, 1, 20000.00, '2026-05-21 04:35:58'),
(15, 10, 11, 'Lily Kuning', 35000.00, 1, 35000.00, '2026-05-21 04:35:58'),
(16, 11, 12, 'Lily Pink', 35000.00, 2, 70000.00, '2026-05-21 07:24:23'),
(17, 12, 12, 'Lily Pink', 35000.00, 1, 35000.00, '2026-05-21 12:32:00'),
(18, 13, 11, 'Lily Kuning', 35000.00, 1, 35000.00, '2026-05-21 12:33:14'),
(19, 14, 12, 'Lily Pink', 35000.00, 1, 35000.00, '2026-05-21 12:35:04'),
(20, 15, 9, 'Daisy Kuning', 20000.00, 1, 20000.00, '2026-05-21 16:31:51'),
(21, 15, 11, 'Lily Kuning', 35000.00, 1, 35000.00, '2026-05-21 16:31:51'),
(22, 16, 9, 'Daisy Kuning', 20000.00, 1, 20000.00, '2026-05-21 16:56:28'),
(23, 16, 10, 'Daisy Putih', 20000.00, 1, 20000.00, '2026-05-21 16:56:28'),
(24, 17, 10, 'Daisy Putih', 20000.00, 1, 20000.00, '2026-05-21 18:40:08'),
(25, 17, 13, 'Lily Biru', 35000.00, 1, 35000.00, '2026-05-21 18:40:09'),
(26, 18, 9, 'Daisy Kuning', 20000.00, 1, 20000.00, '2026-05-24 19:32:57'),
(27, 18, 26, 'Alium Ungu', 34000.00, 1, 34000.00, '2026-05-24 19:32:57'),
(28, 19, 9, 'Daisy Kuning', 20000.00, 1, 20000.00, '2026-05-24 19:45:55'),
(29, 19, 26, 'Alium Ungu', 34000.00, 1, 34000.00, '2026-05-24 19:45:55'),
(30, 20, 10, 'Daisy Putih', 20000.00, 2, 40000.00, '2026-05-25 12:19:22'),
(31, 21, 10, 'Daisy Putih', 20000.00, 1, 20000.00, '2026-06-02 11:24:15'),
(32, 21, 13, 'Lily Biru', 35000.00, 1, 35000.00, '2026-06-02 11:24:15'),
(33, 21, 16, 'Mawar Pink', 35000.00, 1, 35000.00, '2026-06-02 11:24:15'),
(34, 21, 20, 'Mawar Merah', 35000.00, 1, 35000.00, '2026-06-02 11:24:15'),
(35, 22, 10, 'Daisy Putih', 20000.00, 1, 20000.00, '2026-06-03 10:35:10'),
(36, 22, 9, 'Daisy Kuning', 20000.00, 1, 20000.00, '2026-06-03 10:35:10'),
(37, 23, 9, 'Daisy Kuning', 20000.00, 35, 700000.00, '2025-07-05 03:15:00'),
(38, 23, 11, 'Lily Kuning', 35000.00, 10, 350000.00, '2025-07-05 03:15:00'),
(39, 24, 10, 'Daisy Putih', 20000.00, 34, 680000.00, '2025-07-18 07:20:00'),
(40, 24, 12, 'Lily Pink', 35000.00, 10, 350000.00, '2025-07-18 07:20:00'),
(41, 25, 9, 'Daisy Kuning', 20000.00, 20, 400000.00, '2025-08-06 04:30:00'),
(42, 25, 11, 'Lily Kuning', 35000.00, 20, 700000.00, '2025-08-06 04:30:00'),
(43, 26, 10, 'Daisy Putih', 20000.00, 35, 700000.00, '2025-08-21 08:10:00'),
(44, 26, 12, 'Lily Pink', 35000.00, 10, 350000.00, '2025-08-21 08:10:00'),
(45, 27, 9, 'Daisy Kuning', 20000.00, 50, 1000000.00, '2025-09-04 02:45:00'),
(46, 28, 10, 'Daisy Putih', 20000.00, 18, 360000.00, '2025-09-23 06:25:00'),
(47, 28, 11, 'Lily Kuning', 35000.00, 20, 700000.00, '2025-09-23 06:25:00'),
(48, 29, 9, 'Daisy Kuning', 20000.00, 21, 420000.00, '2025-10-08 03:40:00'),
(49, 29, 11, 'Lily Kuning', 35000.00, 20, 700000.00, '2025-10-08 03:40:00'),
(50, 30, 10, 'Daisy Putih', 20000.00, 19, 380000.00, '2025-10-25 09:05:00'),
(51, 30, 12, 'Lily Pink', 35000.00, 20, 700000.00, '2025-10-25 09:05:00'),
(52, 31, 11, 'Lily Kuning', 35000.00, 29, 1015000.00, '2025-11-07 05:10:00'),
(53, 32, 12, 'Lily Pink', 35000.00, 29, 1015000.00, '2025-11-22 08:30:00'),
(54, 33, 9, 'Daisy Kuning', 20000.00, 22, 440000.00, '2025-12-09 03:00:00'),
(55, 33, 11, 'Lily Kuning', 35000.00, 20, 700000.00, '2025-12-09 03:00:00'),
(56, 34, 10, 'Daisy Putih', 20000.00, 22, 440000.00, '2025-12-27 07:45:00'),
(57, 34, 12, 'Lily Pink', 35000.00, 20, 700000.00, '2025-12-27 07:45:00'),
(58, 35, 9, 'Daisy Kuning', 20000.00, 35, 700000.00, '2026-01-10 04:15:00'),
(59, 35, 11, 'Lily Kuning', 35000.00, 10, 350000.00, '2026-01-10 04:15:00'),
(60, 36, 10, 'Daisy Putih', 20000.00, 35, 700000.00, '2026-01-24 06:35:00'),
(61, 36, 12, 'Lily Pink', 35000.00, 10, 350000.00, '2026-01-24 06:35:00'),
(62, 37, 9, 'Daisy Kuning', 20000.00, 16, 320000.00, '2026-02-06 03:25:00'),
(63, 37, 11, 'Lily Kuning', 35000.00, 20, 700000.00, '2026-02-06 03:25:00'),
(64, 38, 10, 'Daisy Putih', 20000.00, 16, 320000.00, '2026-02-20 08:50:00'),
(65, 38, 12, 'Lily Pink', 35000.00, 20, 700000.00, '2026-02-20 08:50:00'),
(66, 39, 9, 'Daisy Kuning', 20000.00, 20, 400000.00, '2026-03-08 02:55:00'),
(67, 39, 11, 'Lily Kuning', 35000.00, 20, 700000.00, '2026-03-08 02:55:00'),
(68, 40, 10, 'Daisy Putih', 20000.00, 37, 740000.00, '2026-03-26 09:20:00'),
(69, 40, 12, 'Lily Pink', 35000.00, 10, 350000.00, '2026-03-26 09:20:00'),
(70, 41, 10, 'Daisy Putih', 20000.00, 1, 20000.00, '2026-06-04 01:21:06'),
(71, 42, 11, 'Lily Kuning', 35000.00, 2, 70000.00, '2026-06-04 01:22:40'),
(72, 42, 10, 'Daisy Putih', 20000.00, 2, 40000.00, '2026-06-04 01:22:40'),
(73, 43, 10, 'Daisy Putih', 20000.00, 1, 20000.00, '2026-06-04 02:15:11'),
(74, 43, 12, 'Lily Pink', 35000.00, 1, 35000.00, '2026-06-04 02:15:11'),
(75, 44, 20, 'Mawar Merah', 35000.00, 1, 35000.00, '2026-06-04 02:15:50'),
(76, 45, 18, 'Mawar Hijau', 35000.00, 1, 35000.00, '2026-06-04 02:16:30'),
(77, 46, 10, 'Daisy Putih', 20000.00, 1, 20000.00, '2026-06-15 04:48:22'),
(78, 47, 10, 'Daisy Putih', 20000.00, 1, 20000.00, '2026-06-15 05:04:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin') NOT NULL DEFAULT 'Admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin Toko', 'sunflower@gmail.com', '12345', 'Admin', '2026-05-10 09:41:02', '2026-06-04 00:02:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_stock_movements_product` (`product_id`),
  ADD KEY `fk_stock_movements_transaction` (`reference_transaction_id`);

--
-- Indexes for table `store_settings`
--
ALTER TABLE `store_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receipt_number` (`receipt_number`);

--
-- Indexes for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_transaction_items_transaction` (`transaction_id`),
  ADD KEY `fk_transaction_items_product` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `store_settings`
--
ALTER TABLE `store_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `fk_stock_movements_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_stock_movements_transaction` FOREIGN KEY (`reference_transaction_id`) REFERENCES `transactions` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD CONSTRAINT `fk_transaction_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaction_items_transaction` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
