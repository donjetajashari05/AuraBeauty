-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 31, 2025 at 03:23 PM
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
-- Database: `aurabeauty1`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` enum('skin','eye','lips','face') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `description`, `category`) VALUES
(1, 'aura_cleanser', 50.00, '../photos/cleanse1r.jpg', 'A lightweight, hydrating moisturizer that nourishes and smooths the skin, leaving it soft, plump, and refreshed all day long. Perfect for all skin types.', 'skin'),
(2, 'aura_moisturizer', 38.00, '../photos/58a9f0aeee2591e40e8edcf681e9f3ea.jpg', 'Aura Sunscreen offers advanced protection against harmful UV rays, combining science-backed formulas with natural ingredients to keep your skin safe, healthy, and radiant every day.', 'skin'),
(3, 'aura_spf', 44.00, '../photos/sunscreen.jpg', 'Aura Cleanser gently removes dirt, oil, and impurities while nourishing your skin, leaving it clean, refreshed, and balanced for a healthy glow.', 'skin'),
(4, 'aura_eyeliner', 29.00, '../photos/eyeliner.jpg', 'Aura Eyeliner delivers precise, long-lasting definition with a smooth, smudge-proof formula, enhancing your eyes with bold, effortless style.', 'eye'),
(5, 'aura_eyeshadow', 40.00, '../photos/eyeshadow.jpg', 'A highly pigmented eyeshadow that glides on smoothly, delivering vibrant, blendable color with a soft, silky finish. Perfect for creating endless eye looks.', 'eye'),
(6, 'aura_mascara', 25.00, '../photos/mascara.jpg', 'Aura Mascara enhances your lashes with bold volume, length, and definition, providing a long-lasting, smudge-proof finish for a stunning look.', 'eye'),
(7, 'aura_lipstick', 20.00, '../photos/lipstick.jpg', 'A creamy, long-lasting lipstick that delivers vibrant color and keeps lips smooth and hydrated all day. Perfect for any occasion.', 'lips'),
(8, 'aura_lipliner', 17.00, '../photos/lipliner1.jpg', 'Aura Lipliner defines and shapes your lips with precision, offering a smooth, formula that enhances your lipstick.', 'lips'),
(9, 'aura_lipgloss', 20.00, '../photos/lipgloss.jpg', 'Aura Lip Gloss adds a touch of shine and hydration, delivering a smooth, non-sticky finish for irresistibly radiant lips.', 'lips'),
(10, 'aura_blush', 35.00, '../photos/blush.jpg', 'Aura Blush adds a natural, radiant glow to your cheeks with its silky, blendable formula, enhancing your look with a soft, healthy flush.', 'face'),
(11, 'aura_foundation', 40.00, '../photos/foundation.jpg', 'A lightweight, buildable foundation that provides flawless coverage, evening out skin tone while giving a natural, breathable finish. Ideal for all-day wear. For the perfect skin ', 'face'),
(12, 'aura_contour', 35.00, '../photos/contour.jpg', 'Aura Contour defines and sculpts your features with its blendable formula, delivering a flawless, naturally enhanced look.', 'face');

-- --------------------------------------------------------

--
-- Table structure for table `purchase`
--

CREATE TABLE `purchase` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `purchase_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase`
--

INSERT INTO `purchase` (`id`, `product_id`, `purchase_id`) VALUES
(7, 7, 0),
(8, 7, 0),
(9, 9, 0),
(10, 9, 0),
(14, 7, 1),
(15, 7, 1),
(16, 7, 2),
(17, 8, 2),
(18, 9, 2),
(19, 1, 3),
(20, 2, 3),
(21, 3, 3),
(22, 5, 3),
(23, 1, 4),
(24, 5, 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'client',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'violaolloni', 'vo@gmail.com', '$2y$10$XHXLvG77CatXsnkDFGQrSe1ZvZjvkKCMdCmdggT26qJuwC6l61Du6', 'client', '2025-01-28 01:57:16'),
(2, 'erahema', 'erahema@gmail.com', '$2y$10$0bL5NHS0RgkhL.zQnNfYDearSqwCaRfqv5Ul7HEhbEnuNxjolVn46', 'admin', '2025-01-28 02:07:10'),
(3, 'donjetajashari', 'dj@gmail.com', '$2y$10$furvUW7UUrtlepKydrJZ2uEUmADN7Z9e0Da2IkwMJPyS58S4TIoPu', 'client', '2025-01-28 19:39:58'),
(4, 'eriszeneli', 'ez@gmail.com', '$2y$10$ccvZVMthLHadLZNl0/zWCeOBag5ZBVW6AyA3XIlei6ko49s4qUWGe', 'client', '2025-01-31 15:13:52'),
(5, 'fatjonahaxholli', 'fh@gmail.com', '$2y$10$WhJdPBcpZq0obuHpLeqc9eDuwB09M79mcMbsFkE8g/Ox4jT9QDpEO', 'client', '2025-01-31 15:14:34'),
(6, 'adonisbabuni', 'ab@gmail.com', '$2y$10$AvAfz2TYVI8tU624ekoU9uPdsAjx71Pc/Wa9gC9N/fMU/B/r2pI0G', 'client', '2025-01-31 15:15:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase`
--
ALTER TABLE `purchase`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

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
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `purchase`
--
ALTER TABLE `purchase`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `purchase`
--
ALTER TABLE `purchase`
  ADD CONSTRAINT `purchase_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
