-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 29, 2026 at 09:15 AM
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
-- Database: `vophithai_myweb`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'ASUS', 'asus', 'Thuong hieu laptop va linh kien may tinh', NULL, 1, '2026-12-29 13:57:30', '2026-12-29 13:57:30'),
(2, 'Logitech', 'logitech', 'Thuong hieu thiet bi ngoai vi', NULL, 1, '2026-12-29 13:57:30', '2026-12-29 13:57:30'),
(3, 'Samsung', 'samsung', 'Thuong hieu man hinh va thiet bi cong nghe', NULL, 1, '2026-12-29 13:57:30', '2026-12-29 13:57:30'),
(4, 'Dell', 'dell', 'Thuong hieu may tinh va man hinh', NULL, 1, '2026-12-29 13:57:30', '2026-12-29 13:57:30'),
(5, 'Corsair', 'corsair', 'Thuong hieu linh kien va phu kien gaming', NULL, 1, '2026-12-29 13:57:30', '2026-12-29 13:57:30');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Laptop', 'laptop', 'Laptop học tập, văn phòng và gaming', NULL, 1, '2026-12-29 13:54:37', '2026-12-29 13:54:37'),
(2, 'Ban phim', 'ban-phim', 'Ban phim co va ban phim van phong', NULL, 1, '2026-12-29 13:54:37', '2026-12-29 13:54:37'),
(3, 'Chuot may tinh', 'chuot-may-tinh', 'Chuot gaming va chuot lam viec', NULL, 1, '2026-12-29 13:54:37', '2026-12-29 13:54:37'),
(4, 'Man hinh', 'man-hinh', 'Man hinh may tinh phuc vu hoc tap va gaming', NULL, 1, '2026-12-29 13:54:37', '2026-12-29 13:54:37'),
(5, 'Tai nghe', 'tai-nghe', 'Tai nghe gaming va tai nghe lam viec', NULL, 1, '2026-12-29 13:54:37', '2026-12-29 13:54:37');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(250) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_featured` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `sku`, `name`, `slug`, `price`, `sale_price`, `quantity`, `image`, `description`, `is_featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'LAP001', 'ASUS Vivobook 15', 'asus-vivobook-15', 15000000.00, 13990000.00, 10, NULL, 'Laptop ASUS phuc vu hoc tap va van phong', 1, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(2, 1, 1, 'LAP002', 'ASUS TUF Gaming F15', 'asus-tuf-gaming-f15', 22000000.00, 20990000.00, 8, NULL, 'Laptop gaming ASUS', 1, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(3, 1, 4, 'LAP003', 'Dell Inspiron 15', 'dell-inspiron-15', 16000000.00, NULL, 12, NULL, 'Laptop Dell hoc tap va van phong', 0, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(4, 1, 4, 'LAP004', 'Dell Vostro 3520', 'dell-vostro-3520', 17500000.00, 16500000.00, 7, NULL, 'Laptop Dell danh cho cong viec', 0, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(5, 1, 1, 'LAP005', 'ASUS ROG Strix G16', 'asus-rog-strix-g16', 35000000.00, 32990000.00, 5, NULL, 'Laptop gaming cao cap ASUS', 1, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(6, 2, 2, 'KB001', 'Logitech K120', 'logitech-k120', 250000.00, NULL, 30, NULL, 'Ban phim co day Logitech', 0, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(7, 2, 5, 'KB002', 'Corsair K55 RGB', 'corsair-k55-rgb', 1500000.00, 1350000.00, 15, NULL, 'Ban phim gaming Corsair', 1, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(8, 2, 5, 'KB003', 'Corsair K70 RGB', 'corsair-k70-rgb', 3500000.00, 3290000.00, 9, NULL, 'Ban phim co Corsair', 1, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(9, 2, 2, 'KB004', 'Logitech G213', 'logitech-g213', 1200000.00, NULL, 18, NULL, 'Ban phim gaming Logitech', 0, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(10, 2, 1, 'KB005', 'ASUS TUF K1', 'asus-tuf-k1', 1100000.00, 990000.00, 14, NULL, 'Ban phim gaming ASUS', 0, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(11, 3, 2, 'MOU001', 'Logitech G102', 'logitech-g102', 450000.00, 399000.00, 40, NULL, 'Chuot gaming Logitech G102', 1, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(12, 3, 2, 'MOU002', 'Logitech G502', 'logitech-g502', 1500000.00, 1390000.00, 20, NULL, 'Chuot gaming Logitech G502', 1, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(13, 3, 5, 'MOU003', 'Corsair Katar Pro', 'corsair-katar-pro', 900000.00, NULL, 16, NULL, 'Chuot gaming Corsair', 0, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(14, 3, 1, 'MOU004', 'ASUS TUF M3', 'asus-tuf-m3', 650000.00, 590000.00, 22, NULL, 'Chuot gaming ASUS', 0, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(15, 4, 3, 'MON001', 'Samsung 24 inch FHD', 'samsung-24-inch-fhd', 3000000.00, 2790000.00, 12, NULL, 'Man hinh Samsung 24 inch Full HD', 1, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(16, 4, 4, 'MON002', 'Dell 27 inch IPS', 'dell-27-inch-ips', 5500000.00, 5290000.00, 10, NULL, 'Man hinh Dell 27 inch IPS', 1, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(17, 4, 3, 'MON003', 'Samsung Odyssey G5', 'samsung-odyssey-g5', 7500000.00, NULL, 6, NULL, 'Man hinh gaming Samsung', 1, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(18, 4, 4, 'MON004', 'Dell 24 inch P2422H', 'dell-p2422h', 4200000.00, 3990000.00, 8, NULL, 'Man hinh Dell phuc vu van phong', 0, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(19, 5, 2, 'HEAD001', 'Logitech H111', 'logitech-h111', 350000.00, NULL, 25, NULL, 'Tai nghe Logitech co day', 0, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46'),
(20, 5, 5, 'HEAD002', 'Corsair HS55', 'corsair-hs55', 1800000.00, 1650000.00, 11, NULL, 'Tai nghe gaming Corsair', 1, 1, '2026-12-29 14:21:46', '2026-12-29 14:21:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `password_hash`, `phone`, `address`, `avatar`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Quan tri vien', 'admin', 'admin@techstore.com', '$2y$10$qXN3K5qSGkA6QnBunqhMoOD0yABbwIvGaeJZX3fMaRUBRF/bxuVwe', NULL, NULL, NULL, 'admin', 1, '2026-12-29 15:09:47', '2026-12-29 15:09:47'),
(2, 'Nhan vien MyWeb', 'staff', 'staff@techstore.com', '$2y$10$pMT5hccTdFVVQHBzApcqFOH/Kqszre9iosAJK.l2z7khZ98FuA37O', NULL, NULL, NULL, 'staff', 1, '2026-12-29 15:09:47', '2026-12-29 15:10:45'),
(3, 'Khach hang MyWeb', 'customer', 'customer@techstore.com', '$2y$10$fhsFvAwHuBQGFPc7CQ4c.eFm0.9VIF508YJpyC/QOqcqp/jNr80hu', NULL, NULL, NULL, 'customer', 1, '2026-12-29 15:09:47', '2026-12-29 15:11:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
