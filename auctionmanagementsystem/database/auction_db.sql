-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 04, 2025 at 01:19 PM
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
-- Database: `auction_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `auctions`
--

CREATE TABLE `auctions` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `start_price` decimal(10,2) DEFAULT NULL,
  `current_price` decimal(10,2) DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `status` enum('active','completed') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `start_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `auctions`
--

INSERT INTO `auctions` (`id`, `title`, `description`, `image`, `start_price`, `current_price`, `end_time`, `status`, `created_at`, `start_time`) VALUES
(14, 'Brand New iPhone 16', '✔ A18 Pro Chip – Ultra-fast speed & AI power\r\n✔ 6.7\" Super Retina XDR Display – Stunning visuals\r\n✔ 48MP Pro Camera – Professional photos & videos\r\n✔ All-Day Battery Life – Fast charging supported\r\n✔ iOS 18 – Advanced features & smooth performance\r\n✔ Unlocked – Works with all Nigerian networks (MTN, Airtel, Glo, 9mobile)\r\n\r\n📦 Condition:\r\n🔹 Brand new in box (sealed)\r\n🔹 Full Apple warranty\r\n🔹 Includes original charger, cable & accessories', 'iPhone 16 Plus is built for Apple Intelligence….jpeg', 1200000.00, 3000000.00, '2025-07-04 07:00:00', 'completed', '2025-07-03 14:56:06', '2025-07-03 15:56:06'),
(15, 'Premium Washing Machine', '✨ Key Features:\r\n✔ 10kg Large Capacity – Washes more clothes in one go\r\n✔ Front/Load Top Load (specify model) – Gentle on fabrics\r\n✔ Digital Display + Multiple Wash Programs (Cotton, Quick, Delicate, etc.)\r\n✔ Energy-Saving (A++ Rating) – Cuts electricity costs\r\n✔ Strong Spin (1200 RPM) – Faster drying, less dampness\r\n✔ Stainless Steel Drum – Durable & rust-resistant\r\n\r\n📦 Condition:\r\n🔹 Brand New (Sealed in Box) / Slightly Used (Excellent Condition)\r\n🔹 Includes: Hose, Manual, Warranty Card\r\n🔹 1-Year Warranty Valid (if new)', 'b2ef316a-ce65-4e5b-9e9d-757c457c8e71.jpeg', 250000.00, 2510000.00, '2025-07-04 08:00:00', 'completed', '2025-07-03 14:58:30', '2025-07-03 15:58:30'),
(16, '2024 Range Rover Electric – Luxury Redefined', 'Experience the future of luxury with the all-new 2024 Range Rover Electric – a powerful blend of refinement, technology, and zero-emission performance. This is your exclusive chance to own a cutting-edge SUV that defines prestige and sustainability.', 'Range Rover Electric 2024 _ L’alliance du luxe et….jpeg', 95000000.00, 95500000.00, '2025-07-05 08:24:00', 'active', '2025-07-04 10:50:22', '2025-07-04 11:50:22');

-- --------------------------------------------------------

--
-- Table structure for table `bids`
--

CREATE TABLE `bids` (
  `id` int(11) NOT NULL,
  `auction_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `bid_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bids`
--

INSERT INTO `bids` (`id`, `auction_id`, `user_id`, `amount`, `bid_time`) VALUES
(4, 14, 2, 1300000.00, '2025-07-03 14:59:11'),
(5, 15, 3, 2510000.00, '2025-07-03 15:00:00'),
(6, 14, 3, 2000000.00, '2025-07-03 15:00:37'),
(7, 14, 2, 2500000.00, '2025-07-03 15:01:09'),
(8, 14, 2, 3000000.00, '2025-07-03 18:03:46'),
(9, 16, 2, 95500000.00, '2025-07-04 10:51:41');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `auction_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_time` datetime DEFAULT current_timestamp(),
  `status` enum('completed','refunded') DEFAULT 'completed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `auction_id`, `amount`, `payment_time`, `status`) VALUES
(19, 2, 14, 3000000.00, '2025-07-04 11:10:16', 'completed'),
(20, 3, 15, 2510000.00, '2025-07-04 11:35:49', 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `receipts`
--

CREATE TABLE `receipts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `auction_id` int(11) DEFAULT NULL,
  `amount_paid` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_time` datetime DEFAULT NULL,
  `receipt_number` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','bidder') DEFAULT 'bidder',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin admin', 'admin', 'admin@gmail.com', '$2y$10$U2gFaU3.lX4oY0nc0HK6KeHP5hoCnBVnJEKjv8nkN8.l1SB7QK/hO', 'admin', '2025-07-01 14:22:53'),
(2, NULL, 'deen', 'deen@gmail.com', '$2y$10$bPgioRqya7u1taqcSXBLz.cqWnfkrT4Sk9AOfSeKcgrOo5qF7cQse', 'bidder', '2025-07-01 14:25:54'),
(3, NULL, 'dan', '', '$2y$10$7icIjzjvIQM0GknI.wZOYebRf0ATUqhG47NXFcAM0mUeZVzTaqWuq', 'bidder', '2025-07-01 14:28:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auctions`
--
ALTER TABLE `auctions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bids`
--
ALTER TABLE `bids`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auction_id` (`auction_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `receipts`
--
ALTER TABLE `receipts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receipt_number` (`receipt_number`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `auction_id` (`auction_id`);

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
-- AUTO_INCREMENT for table `auctions`
--
ALTER TABLE `auctions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `bids`
--
ALTER TABLE `bids`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `receipts`
--
ALTER TABLE `receipts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bids`
--
ALTER TABLE `bids`
  ADD CONSTRAINT `bids_ibfk_1` FOREIGN KEY (`auction_id`) REFERENCES `auctions` (`id`),
  ADD CONSTRAINT `bids_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `receipts`
--
ALTER TABLE `receipts`
  ADD CONSTRAINT `receipts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `receipts_ibfk_2` FOREIGN KEY (`auction_id`) REFERENCES `auctions` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
