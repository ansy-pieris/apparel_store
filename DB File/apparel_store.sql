-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 18, 2025 at 09:55 PM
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
-- Database: `apparel_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_price` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Mens', '2025-05-25 22:13:06', NULL),
(2, 'Womens', '2025-05-25 22:13:06', NULL),
(3, 'Accessories', '2025-05-25 22:13:06', NULL),
(4, 'Footwear', '2025-05-25 22:13:06', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `product_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `total_price`, `status`, `product_image`, `created_at`, `updated_at`) VALUES
(6, 24, 15000.00, 'delivered', '1748273897_Ares.jpg', '2025-05-28 03:42:40', NULL),
(7, 24, 7500.00, 'shipped', '1748273897_Ares.jpg', '2025-05-28 03:44:18', NULL),
(8, 24, 4500.00, 'pending', '1748273897_Ares.jpg', '2025-05-29 03:31:36', NULL),
(9, 24, 3600.00, 'pending', '1748273830_Ares.jpg', '2025-05-29 03:45:45', NULL),
(10, 24, 1200.00, 'delivered', '1748273830_Ares.jpg', '2025-05-29 05:12:45', NULL),
(11, 24, 3750.00, 'shipped', '1748496635_Ares.jpg', '2025-05-29 05:42:05', NULL),
(13, 24, 7500.00, 'delivered', '1748496635_Ares.jpg', '2025-06-07 04:53:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `product_image`, `quantity`, `price`) VALUES
(1, 6, 50, '1748273897_Ares.jpg', 10, 1500.00),
(2, 7, 50, '1748273897_Ares.jpg', 5, 1500.00),
(3, 8, 50, '1748273897_Ares.jpg', 3, 1500.00),
(4, 9, 44, '1748273830_Ares.jpg', 3, 1200.00),
(5, 10, 44, '1748273830_Ares.jpg', 1, 1200.00),
(6, 11, 56, '1748496635_Ares.jpg', 3, 1250.00),
(8, 13, 56, '1748496635_Ares.jpg', 6, 1250.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `added_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `name`, `description`, `price`, `stock`, `image`, `category_id`, `added_by`, `created_at`, `updated_at`) VALUES
(44, 'Testing Product', 'Testing description', 1200.00, 86, '1748273830_Ares.jpg', 1, 11, '2025-05-26 15:34:46', NULL),
(45, 'Testing product 2', 'Testing description 2', 390.00, 20, '1748273821_Ares.jpg', 2, 11, '2025-05-26 15:35:27', NULL),
(46, 'Testing 3', 'Testing description 3', 2300.00, 30, '1748273815_Ares.jpg', 3, 11, '2025-05-26 15:36:07', NULL),
(47, 'Testing product 4', 'Testing Description 4', 3000.00, 20, '1748273801_Ares.jpg', 4, 11, '2025-05-26 15:36:41', NULL),
(50, 'Testing Product 5', 'Testing Description 5', 1500.00, 12, '1748273897_Ares.jpg', 1, NULL, '2025-05-26 15:38:17', NULL),
(51, 'testing', 'testing description', 1500.00, 45, '1748342444_Ares.jpg', 2, 12, '2025-05-27 10:40:44', NULL),
(52, 'Admin Testing', 'testing description', 2500.00, 35, '1748342652_Ares.jpg', 4, 11, '2025-05-27 10:44:12', NULL),
(53, 'New Product', 'New description', 1400.00, 12, '1748404996_Ares.jpg', 3, 12, '2025-05-28 04:03:16', NULL),
(54, 'New Product 2', 'New Product 2 decription', 1550.00, 20, '1748487620_Ares.jpg', 4, 11, '2025-05-29 03:00:20', NULL),
(55, 'Ares', 'Ares Description', 1300.00, 9, '1748489204_Ares.jpg', 2, 12, '2025-05-29 03:26:44', NULL),
(56, 'Product', 'Description', 1250.00, 2, '1748496635_Ares.jpg', 1, 11, '2025-05-29 05:30:35', NULL),
(57, 'Footwear', 'Description', 1350.00, 12, '1748497197_Ares.jpg', 4, 12, '2025-05-29 05:39:57', NULL),
(58, 'Women', 'Description', 1600.00, 10, '1749272207_2.jpg', 1, 11, '2025-05-29 05:48:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `shipping_addresses`
--

CREATE TABLE `shipping_addresses` (
  `address_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `recipient_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shipping_addresses`
--

INSERT INTO `shipping_addresses` (`address_id`, `user_id`, `recipient_name`, `phone`, `address`, `city`, `postal_code`, `is_default`, `created_at`) VALUES
(1, 24, 'dd', '0712444528', 'No-02 dias mawatha kuruduwatta', 'Ekala', '11380', 1, '2025-05-28 03:32:26'),
(2, 24, 'Devon', '0777123543', 'No-02 dias mawatha kuruduwatta', 'Ekala', '11380', 1, '2025-05-28 03:42:40'),
(3, 24, 'Devon', '0712444520', 'No-02 dias mawatha kuruduwatta', 'Ekala', '11380', 1, '2025-05-28 03:44:18'),
(4, 24, 'dd', '0712444528', 'No-02 dias mawatha kuruduwatta', 'Ekala', '11380', 1, '2025-05-29 03:31:36'),
(5, 24, 'Devon', '0712444520', 'No-02 dias mawatha kuruduwatta', 'Ekala', '11380', 1, '2025-05-29 03:45:45'),
(6, 24, 'Final ', '0712444528', 'No-02 dias mawatha kuruduwatta', 'Ekala', '11380', 1, '2025-05-29 05:12:45'),
(7, 24, 'Devon', '0757653974', 'No-02 dias mawatha kuruduwatta', 'Ekala', '11380', 1, '2025-05-29 05:42:05'),
(8, 23, 'Testing User', '0757653974', 'No-02 dias mawatha kuruduwatta', 'Ekala', '11380', 1, '2025-05-29 06:04:38'),
(9, 24, 'madushan', '0712444528', 'No-02 dias mawatha kuruduwatta', 'Ekala', '11380', 1, '2025-06-07 04:53:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `role` enum('admin','staff','customer') DEFAULT 'customer',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `role`, `phone`, `address`, `city`, `postal_code`, `created_at`, `updated_at`) VALUES
(11, 'Ansy Pieris', 'ansypieris@gmail.com', NULL, '$2y$12$ETUxyBoCele/NIwS.Xh4PuxsTjl1.mrfdYUS3cCBucgxAT8miO8HC', NULL, NULL, NULL, NULL, NULL, NULL, 'admin', '0712444528', '123/4 Admin Streat', 'Ekala', '11380', '2025-05-26 00:48:36', '2025-09-18 14:06:49'),
(12, 'Shanaka Abishek', 'abishek@ares.com', NULL, '$2y$10$n.HrQsVNKq1RvBSOGaeYOevaF9BOAy1HzM7okC2ledRvWYOduEh7S', NULL, NULL, NULL, NULL, NULL, NULL, 'staff', '077887451', '145/4 Malabe', 'Arangala', '11570', '2025-05-26 00:48:36', NULL),
(23, 'testing', 'testing@ares.com', NULL, '$2y$10$Y3NdAHSFFHUaoYRt4j5eyOYLNTPcwxC/LkJAC4P8iAnTIeziP48Tq', NULL, NULL, NULL, NULL, NULL, NULL, 'customer', '0712444520', 'customer address', 'Jaela', '11380', '2025-05-26 14:25:45', NULL),
(24, 'Madushan Perera', 'madushanp685@gmail.com', NULL, '$2y$10$YpMvbFdudXKzZLc/T3dSC.8547pJ42LaKqpZaL4CS9XupPoXjmJmG', NULL, NULL, NULL, NULL, NULL, NULL, 'customer', '0757653974', '224/3 New Address', 'Seeduwa', '11360', '2025-05-28 03:20:03', NULL),
(25, 'New User', 'new@gmail.com', NULL, '$2y$10$3xlvvzT9bfr1FxXrIOtC5OlmR3.8lSHA.X24v3e5Y7spRU8MUp6A2', NULL, NULL, NULL, NULL, NULL, NULL, 'admin', NULL, NULL, NULL, NULL, '2025-05-28 11:26:48', NULL),
(26, 'Staff Member', 'staff@ares.com', NULL, '$2y$10$WVdKkiTDGSB0H78fH8u.Dume5K3aTma0Om28W7NXtJsKhunOM15ay', NULL, NULL, NULL, NULL, NULL, NULL, 'staff', NULL, NULL, NULL, NULL, '2025-05-29 03:11:05', NULL),
(27, 'New Admin User', 'admin@ares.com', NULL, '$2y$10$FEJayby6jBQVz5ZlaYuaPuGnm8jim1ZjMyJxVdgN7Eam.D5zj7V0G', NULL, NULL, NULL, NULL, NULL, NULL, 'admin', NULL, NULL, NULL, NULL, '2025-05-29 03:15:58', NULL),
(28, 'Diyanjani Jayamanne', 'dili@ares.com', NULL, '$2y$10$XodNaL6Twss9Rx6ukIU3Uei/gOmsCwg6PqLP.kKldqq8kK0gqq9U2', NULL, NULL, NULL, NULL, NULL, NULL, 'admin', NULL, NULL, NULL, NULL, '2025-05-29 05:18:16', NULL),
(29, 'Sandaru', 'sdk@ares.com', NULL, '$2y$10$cwJPhFDun.byMBgb9yuTaegzkEB.JERfReIqm7H4vmftAdK931b8.', NULL, NULL, NULL, NULL, NULL, NULL, 'staff', NULL, NULL, NULL, NULL, '2025-05-29 05:41:19', NULL),
(30, 'lasaan', 'lasan@gmail.com', NULL, '$2y$10$Yfo9w5F0ss46fXWB0wLfLOmuymlzziJ7Cv7bzFZp7o.7hLTKJh36W', NULL, NULL, NULL, NULL, NULL, NULL, 'staff', NULL, NULL, NULL, NULL, '2025-06-07 04:54:48', NULL),
(32, 'Madushan Perera', 'ansy@ares.lk', NULL, '$2y$10$eLlNa7uT0eOe/U6bFI9MAerXanFM/mx3HbVivXZ4KK5KAFtuIpfAa', NULL, NULL, NULL, NULL, NULL, NULL, 'customer', NULL, NULL, NULL, NULL, '2025-08-01 07:14:12', NULL),
(34, 'Priyashantha Fernando', 'priya@ares.com', NULL, '$2y$10$q39poonhAulJAu3pY4qZbuVygzAKfekyzstY5GWLCzgR1dCiaNMGK', NULL, NULL, NULL, NULL, NULL, NULL, 'admin', '0778874589', '12/4 Apiit sri lanka', 'Negombo', '11420', '2025-08-30 04:27:26', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `added_by` (`added_by`);

--
-- Indexes for table `shipping_addresses`
--
ALTER TABLE `shipping_addresses`
  ADD PRIMARY KEY (`address_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `shipping_addresses`
--
ALTER TABLE `shipping_addresses`
  MODIFY `address_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`added_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `shipping_addresses`
--
ALTER TABLE `shipping_addresses`
  ADD CONSTRAINT `shipping_addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
