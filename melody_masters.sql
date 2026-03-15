-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 01, 2026 at 06:19 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `melody_masters`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `parent_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `parent_id`) VALUES
(1, 'Guitars & Basses', NULL),
(2, 'Drums & Percussion', NULL),
(3, 'Keys', NULL),
(4, 'Studio Equipment', NULL),
(5, 'Software', NULL),
(6, 'PA Equipment', NULL),
(7, 'Lighting & Stage', NULL),
(8, 'DJ Equipment', NULL),
(9, 'Microphones', NULL),
(10, 'Wind Instruments', NULL),
(11, 'Accessories', NULL),
(12, 'Cables & Connectors', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `digital_products`
--

CREATE TABLE `digital_products` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `max_downloads` int(11) DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `shipping_cost` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','paid','shipped','completed','cancelled') DEFAULT 'pending',
  `shipping_address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `shipping_cost`, `status`, `shipping_address`, `created_at`) VALUES
(1, 1, 3580.00, 0.00, 'paid', NULL, '2026-02-27 16:24:21'),
(2, 2, 1791900.00, 0.00, 'paid', NULL, '2026-03-01 15:49:11');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 1, 3580.00),
(2, 2, 1, 2, 358000.00),
(3, 2, 5, 1, 55000.00),
(4, 2, 8, 1, 1020900.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `product_type` enum('physical','digital') NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `brand`, `description`, `price`, `stock`, `product_type`, `image`, `created_at`) VALUES
(1, NULL, 'Guitar', 'Yamaha', NULL, 358000.00, 7, 'physical', 'e39d7ff8a32c3e44007c6f0125031670.jpg', '2026-02-27 16:08:07'),
(2, NULL, 'Piano', 'Yamaha', NULL, 590000.00, 5, 'physical', 'd8dde906c294209aa06ce5cf72ab5c6b.jpg', '2026-02-27 19:35:41'),
(3, NULL, 'Piano', 'Yamaha', NULL, 555000.00, 5, 'physical', 'bf4e294a558767eac2e29bca0dabb638.jpg', '2026-02-27 20:02:09'),
(4, 1, 'Guitar', 'Yamaha', NULL, 20000.00, 20, 'physical', '6428fb9c06366f72f26a45167c35a81e.jpg', '2026-02-28 09:57:48'),
(5, 2, 'Drums', 'Yamaha', NULL, 55000.00, 9, 'physical', '56dbb70934a4041535552fcedaca4854.jpg', '2026-02-28 10:01:18'),
(6, 3, 'Keys', 'Yamaha', NULL, 99900.00, 4, 'physical', '21315d78bece7335944b8829ff82d50b.jpg', '2026-02-28 10:04:15'),
(7, 4, 'Studio Equipment', 'Yamaha', NULL, 202500.00, 2, 'physical', '6d341632d573a54f5fe45fbcbece2499.jpg', '2026-02-28 10:07:02'),
(8, 5, 'Software', 'Yamaha', NULL, 1020900.00, 5, 'physical', '8caefd9ca831e6419c65542594d01518.jpg', '2026-02-28 10:09:54'),
(9, 6, 'PA Equipment', 'Yamaha', NULL, 1536600.00, 9, 'physical', '85a0b054c9213baa0cbfd0b5a365e910.jpg', '2026-02-28 10:12:56'),
(10, 7, 'Lighting & Stage', 'Yamaha', NULL, 5229000.00, 14, 'physical', 'eaf86249e863c462da5c468c597b9c42.jpg', '2026-02-28 10:15:09'),
(11, 8, 'DJ Equipment', 'Yamaha', NULL, 1425300.00, 16, 'physical', 'e96828d7c067188564f98f408bfc5e57.jpg', '2026-02-28 10:16:47'),
(12, 9, 'Microphones', 'Yamaha', NULL, 56000.00, 50, 'physical', 'd323bad646ba72c794bdaaac4a7c6ae5.jpg', '2026-02-28 10:18:11'),
(13, 10, 'Wind Instruments', 'Yamaha', NULL, 89000.00, 60, 'physical', '7e40cd335cec43f8f5ac332b1b6242ec.jpg', '2026-02-28 10:19:33'),
(14, 11, 'Accessories', 'Yamaha', NULL, 42100.00, 100, 'physical', 'e2f2b00accb925d92a30d4775a396a04.jpg', '2026-02-28 10:21:08'),
(15, 12, 'Cable & Connectors', 'Yamaha', NULL, 48200.00, 41, 'physical', 'c9a68d529a78d7c3bae2808de734f2ca.jpg', '2026-02-28 10:23:37'),
(16, 1, 'Gutar', 'Yamaha', NULL, 340000.00, 7, 'physical', 'f0129732d522670cb2f6166f81ad72a6.jpg', '2026-02-28 16:10:08');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 1, 2, 'good', '2026-02-27 17:49:50');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('customer','staff','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `address`, `role`, `created_at`) VALUES
(1, 'rashan', 'chanukarashan91@gmail.com', '$2y$10$37c76vpktNTHDXwud9umnet/imlcBQwF1LKQsV3adRHl39ZtCcVwO', NULL, NULL, 'admin', '2026-02-27 14:42:48'),
(2, 'chanuka', 'rchanuka361@gmail.com', '$2y$10$WPrak/t4W33aA2F4N0ouSeCLPPenCpkkTVy6MigUxh7uZq4iLO5.G', NULL, NULL, 'customer', '2026-02-27 15:36:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `digital_products`
--
ALTER TABLE `digital_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_orders_user` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_products_category` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_id` (`product_id`,`user_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_reviews_product` (`product_id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `digital_products`
--
ALTER TABLE `digital_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `digital_products`
--
ALTER TABLE `digital_products`
  ADD CONSTRAINT `digital_products_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
