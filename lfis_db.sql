-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 21, 2025 at 04:50 PM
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
-- Database: `lfis_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `category_list`
--

CREATE TABLE `category_list` (
  `id` bigint(30) NOT NULL,
  `name` text NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category_list`
--

INSERT INTO `category_list` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(5, 'Personal Items', '<p>Wallets, keys, watches, jewelry, etc.</p>\r\n', 1, '2025-03-21 20:43:35', NULL),
(6, 'Electronics', '<p>Phones, laptops, headphones, chargers, etc.</p>\r\n\r\n<p>&nbsp;</p>\r\n', 1, '2025-03-21 20:44:28', NULL),
(7, 'Bags &amp; Luggage', '<p>Backpacks, handbags, suitcases, etc.</p>\r\n', 1, '2025-03-21 20:44:54', NULL),
(8, 'Clothing &amp; Accessories', '<p>Jackets, hats, scarves, sunglasses, etc.</p>\r\n', 1, '2025-03-21 20:45:15', NULL),
(9, 'Documents &amp; Identification', '<p>Passports, ID cards, credit/debit cards, etc.</p>\r\n', 1, '2025-03-21 20:45:36', NULL),
(10, 'Vehicles &amp; Accessories', '<p>Bicycles, helmets, vehicle documents, etc.</p>\r\n', 1, '2025-03-21 20:45:57', NULL),
(11, 'Books &amp; Stationery', '<p>Notebooks, textbooks, pens, etc.</p>\r\n', 1, '2025-03-21 20:46:37', NULL),
(12, 'Sports &amp; Fitness Equipment', '<p>Gym bags, yoga mats, water bottles, etc.</p>\r\n', 1, '2025-03-21 20:46:56', NULL),
(13, 'Miscellaneous', '<p>Toys, musical instruments, household items, etc.</p>\r\n', 1, '2025-03-21 20:47:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `inquiry_list`
--

CREATE TABLE `inquiry_list` (
  `id` bigint(30) NOT NULL,
  `fullname` text NOT NULL,
  `contact` text NOT NULL,
  `email` text NOT NULL,
  `message` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquiry_list`
--

INSERT INTO `inquiry_list` (`id`, `fullname`, `contact`, `email`, `message`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Sujoy Dutta', '65434565432', '22052688@kiit.ac.in', 'Testing \r\n', 1, '2025-03-21 21:08:02', '2025-03-21 21:08:20'),
(3, 'Meghna', '23456754', '22051866@kiit.ac.in', 'help me 🥲😭😭😭😭😭', 1, '2025-03-21 21:09:26', '2025-03-21 21:09:49');

-- --------------------------------------------------------

--
-- Table structure for table `item_list`
--

CREATE TABLE `item_list` (
  `id` bigint(30) NOT NULL,
  `category_id` bigint(30) NOT NULL,
  `fullname` text NOT NULL,
  `title` text NOT NULL,
  `description` text NOT NULL,
  `contact` text NOT NULL,
  `image_path` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item_list`
--

INSERT INTO `item_list` (`id`, `category_id`, `fullname`, `title`, `description`, `contact`, `image_path`, `status`, `created_at`, `updated`) VALUES
(11, 6, 'Sujoy Dutta', 'iPhone', '<p>found iPhone in the Study room&nbsp;</p>\r\n', '65434565432', 'uploads/items/11.jpg?v=1742570529', 1, '2025-03-21 20:51:55', '2025-03-21 20:52:09'),
(12, 5, 'Meghna', 'Laptop Bag at Central Library', '<p>A black Dell laptop bag containing a laptop, charger, and notebooks.&nbsp;</p>\r\n', '87654345678', 'uploads/items/1742570798.jpg?v=1742570798', 1, '2025-03-21 20:56:38', NULL),
(13, 5, 'Sanjana', 'Keys with Red Keychain', '<p>A set of three house keys attached to a red keychain with a smiley face.</p>\r\n', '65434565432', 'uploads/items/1742570930.jpg?v=1742570930', 1, '2025-03-21 20:58:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `system_info`
--

CREATE TABLE `system_info` (
  `id` int(30) NOT NULL,
  `meta_field` text NOT NULL,
  `meta_value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_info`
--

INSERT INTO `system_info` (`id`, `meta_field`, `meta_value`) VALUES
(1, 'name', 'Lost and Found Information System'),
(6, 'short_name', 'Lost and Found'),
(11, 'logo', 'uploads/logo.png?v=1742564613'),
(13, 'user_avatar', 'uploads/user_avatar.jpg'),
(14, 'cover', 'uploads/cover.png?v=1682908055'),
(17, 'phone', '+91 987654321'),
(18, 'mobile', '+91 896745231'),
(19, 'email', 'kiit@kiit.ac.in'),
(20, 'address', 'KIIT, Bhubaneswar, Odisha');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(50) NOT NULL,
  `firstname` varchar(250) NOT NULL,
  `middlename` text DEFAULT NULL,
  `lastname` varchar(250) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `avatar` text DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `type` tinyint(1) NOT NULL DEFAULT 0,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='2';

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `middlename`, `lastname`, `username`, `password`, `avatar`, `last_login`, `type`, `date_added`, `date_updated`) VALUES
(1, 'Adminstrator', '', 'Admin', 'admin', '$2y$10$HfJsSzhlgwRrEa2pEqvjIeIMmqQ0Kjm/ErJlgOBuZ4mubuWYbZI5S', 'uploads/avatars/1.png?v=1678760026', '2025-03-21 21:19:09', 1, '2021-01-20 14:02:37', '2025-03-21 21:19:09'),
(11, 'Sujoy', '', 'Dutta', 'sujoy', '$2y$10$RwA4jl1Pqt.5S4H2Xi0S4u1Mt4LWSI3t.u/bRgWh6mkIYU.d6yOrO', NULL, '2025-03-21 21:17:16', 2, '2025-03-21 21:01:06', '2025-03-21 21:17:16'),
(12, 'Meghna', '', 'Halder', 'meghna', '$2y$10$Qz7J9nTa8StjMDo4s11SZOHYvoAEp5dZ7Wx4NNkvwM2Yd9wtGLZuq', NULL, NULL, 0, '2025-03-21 21:01:59', '2025-03-21 21:01:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category_list`
--
ALTER TABLE `category_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inquiry_list`
--
ALTER TABLE `inquiry_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_list`
--
ALTER TABLE `item_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_category_id` (`category_id`);

--
-- Indexes for table `system_info`
--
ALTER TABLE `system_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category_list`
--
ALTER TABLE `category_list`
  MODIFY `id` bigint(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `inquiry_list`
--
ALTER TABLE `inquiry_list`
  MODIFY `id` bigint(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `item_list`
--
ALTER TABLE `item_list`
  MODIFY `id` bigint(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `system_info`
--
ALTER TABLE `system_info`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `item_list`
--
ALTER TABLE `item_list`
  ADD CONSTRAINT `fk_category_id` FOREIGN KEY (`category_id`) REFERENCES `category_list` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
