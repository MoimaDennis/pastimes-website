-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 18, 2026 at 07:14 PM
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
-- Database: `clothingstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `tblclothes`
--

CREATE TABLE `tblclothes` (
  `item_id` int(11) NOT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `item_name` varchar(150) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `category` varchar(80) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  `condition_desc` enum('Good','Very Good','Like New') DEFAULT 'Good',
  `price` decimal(10,2) NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `is_sold` tinyint(1) NOT NULL DEFAULT 0,
  `listed_date` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tblclothes`
--

INSERT INTO `tblclothes` (`item_id`, `seller_id`, `item_name`, `brand`, `category`, `size`, `condition_desc`, `price`, `photo_path`, `is_sold`, `listed_date`) VALUES
(1, 3, 'Nike Tech Hoodie', 'Nike', 'tops', 'M', 'Like New', 850.00, 'item1.jpg', 0, '2026-06-18 16:11:24'),
(2, 4, 'Levi\'s 501 Jeans', 'Levi\'s', 'jeans', '32', 'Very Good', 490.00, 'item2.jpg', 1, '2026-06-18 16:11:24'),
(3, 3, 'Zara Floral Dress', 'Zara', 'dresses', 'S', 'Like New', 320.00, 'item3.jpg', 0, '2026-06-18 16:11:24'),
(4, 4, 'Adidas Superstar', 'Adidas', 'shoes', '9', 'Good', 650.00, 'item4.jpg', 0, '2026-06-18 16:11:24'),
(5, 3, 'Guess Tote Bag', 'Guess', 'bags', 'OS', 'Good', 890.00, 'item5.jpg', 0, '2026-06-18 16:11:24'),
(6, 4, 'Woolworths Blazer', 'Woolworths', 'tops', 'L', 'Like New', 560.00, 'item6.jpg', 0, '2026-06-18 16:11:24'),
(7, 3, 'H&M Mom Jeans', 'H&M', 'jeans', '30', 'Good', 280.00, 'item7.jpg', 0, '2026-06-18 16:11:24'),
(8, 4, 'Steve Madden Boots', 'Steve Madden', 'shoes', '7', 'Very Good', 720.00, 'item8.jpg', 0, '2026-06-18 16:11:24');

-- --------------------------------------------------------

--
-- Table structure for table `tblorder`
--

CREATE TABLE `tblorder` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `order_total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `order_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tblorder`
--

INSERT INTO `tblorder` (`order_id`, `user_id`, `session_id`, `order_total`, `order_date`) VALUES
(1, 6, 'btvfe7deiro8247qhp4v6mls5n', 490.00, '2026-06-18 19:07:15');

-- --------------------------------------------------------

--
-- Table structure for table `tblorderline`
--

CREATE TABLE `tblorderline` (
  `line_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `item_id` int(11) DEFAULT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `line_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tblorderline`
--

INSERT INTO `tblorderline` (`line_id`, `order_id`, `item_id`, `qty`, `unit_price`, `line_total`) VALUES
(1, 1, 2, 1, 490.00, 490.00);

-- --------------------------------------------------------

--
-- Table structure for table `tbluser`
--

CREATE TABLE `tbluser` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('buyer','seller','admin') DEFAULT 'buyer',
  `seller_status` enum('pending','verified','suspended') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbluser`
--

INSERT INTO `tbluser` (`user_id`, `full_name`, `email`, `password_hash`, `phone`, `role`, `seller_status`) VALUES
(1, 'John Doe', 'j.doe@pastimes.co.za', '$2y$10$cOrkGFWfulH.DyIoLRzx3esBTZPj5D/.j3Rb65tloR0L1TgM9m7Ia', '0812345678', 'buyer', 'verified'),
(2, 'Jane Smith', 'j.smith@pastimes.co.za', '$2y$10$WMgmq1IfK9W7HGphgM6J5uDzQkWKS2eNNBypFREIgMrIG4n9YP56.', '0823456789', 'buyer', 'verified'),
(3, 'Dennis Moima', 'd.moima@pastimes.co.za', '$2y$10$TaWIslp5FyErLIfznqBJkeNCbm5MSSeufJ4TFbFCvrGnJjf/dbhU.', '0834567890', 'seller', 'pending'),
(4, 'Valencia Mazibuko', 'v.mazibuko@pastimes.co.za', '$2y$10$mJd67qUOvSDh1CU.WLpBMOIjt8mqs1Z5K10D2CIH6b94rJaJnrwuO', '0845678901', 'seller', 'verified'),
(5, 'Admin User', 'admin@pastimes.co.za', '$2y$10$/5sFO5w4G.Oj90dJZQKPQez2fHOeagErNXiXAd5JVRCiLjVswX7QC', '0856789012', 'admin', 'verified'),
(6, 'mimi', 'mimi@gmail.com', '$2y$10$wDNrr460TU4BubWEJp9Dm.Wlk6T.FGiDhE4/jJ7n5HU/hk5c4YaZm', '0606418485', 'buyer', 'verified');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tblclothes`
--
ALTER TABLE `tblclothes`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `tblorder`
--
ALTER TABLE `tblorder`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tblorderline`
--
ALTER TABLE `tblorderline`
  ADD PRIMARY KEY (`line_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `tbluser`
--
ALTER TABLE `tbluser`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tblclothes`
--
ALTER TABLE `tblclothes`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tblorder`
--
ALTER TABLE `tblorder`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblorderline`
--
ALTER TABLE `tblorderline`
  MODIFY `line_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbluser`
--
ALTER TABLE `tbluser`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
