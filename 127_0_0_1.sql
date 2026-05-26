-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 14, 2025 at 02:12 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `food_ordering`
--
CREATE DATABASE IF NOT EXISTS `food_ordering` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `food_ordering`;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
CREATE TABLE IF NOT EXISTS `carts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `restaurant_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `restaurant_id` (`restaurant_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
CREATE TABLE IF NOT EXISTS `cart_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `cart_id` int DEFAULT NULL,
  `menu_item_id` int DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cart_id` (`cart_id`),
  KEY `menu_item_id` (`menu_item_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `deliveries`
--

DROP TABLE IF EXISTS `deliveries`;
CREATE TABLE IF NOT EXISTS `deliveries` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int DEFAULT NULL,
  `rider_id` int DEFAULT NULL,
  `delivery_time` timestamp NULL DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Assigned',
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `rider_id` (`rider_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `deliveries`
--

INSERT INTO `deliveries` (`id`, `order_id`, `rider_id`, `delivery_time`, `status`) VALUES
(11, 9, 9, NULL, 'Delivered'),
(10, 9, NULL, NULL, 'Assigned'),
(12, 13, NULL, NULL, 'Assigned'),
(13, 14, NULL, NULL, 'Assigned'),
(14, 14, 20, NULL, 'Out for Delivery'),
(15, 13, 20, NULL, 'Out for Delivery');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

DROP TABLE IF EXISTS `menu_items`;
CREATE TABLE IF NOT EXISTS `menu_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `restaurant_id` int DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `price` decimal(8,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT 'default_food.png',
  PRIMARY KEY (`id`),
  KEY `restaurant_id` (`restaurant_id`)
) ENGINE=MyISAM AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `restaurant_id`, `name`, `price`, `image`) VALUES
(10, 1, 'Snack Plate Combo (Medium)', 17.90, '68247f7070c86_Snack Plate Combo (Medium).png'),
(11, 1, 'Zinger Classic Combo (Medium)', 18.90, '68248315746a2_zinger-classic-combo_1.webp'),
(12, 1, '2-pc Nasi Lemak KFC Combo', 15.50, '6824833c2d718_regular2pcnasilemakcombo-hardboiled_1.webp'),
(13, 1, 'Pepsi', 3.00, '68248373b6522_3850661F-15A6-4C64-9A68-64B2F474D646.webp'),
(14, 1, '7Up', 3.00, '6824837a510f0_KFC4507~44452_W5_24_MOBORDER_REG_7UP_1200x800.jpg'),
(15, 2, 'Chicken Teriyaki Sub', 20.00, '6824850638ec0_maxresdefault.jpg'),
(16, 2, 'Meatball Marinara Sub', 19.50, '6824851e7dbb6_IMG_1352.jpg'),
(17, 2, 'Italian B.M.T.™ Sub', 21.00, '682485372a6af_04-Italian-BMT_Footlong_hires.jpg'),
(18, 2, 'Coca-Cola', 3.50, '6824854aa7107_Drinks-drink-small.jpg'),
(19, 2, 'Sprite', 3.50, '6824865275cf2_a432d4c2-6008-4fea-a097-34d8bbd1608d.png'),
(20, 3, 'Big Mac', 14.90, '6824873f7cd2a_mcdonalds-big-mac-1_1-3-product-tile-desktop.png'),
(21, 3, 'McChicken', 12.90, '68248739d8f5e_mcdonalds-mcchicken_1-3-product-tile-desktop.png'),
(22, 3, 'Filet-O-Fish', 13.90, '6824879ab1a94_011-Fof.png'),
(23, 3, 'Coca-Cola', 3.00, '682487da2a59e_mcdonalds-Coca-Cola-Zero-Sugar-Medium-new-updated_1-3-product-tile-desktop.png'),
(24, 3, 'Iced Lemon Tea', 3.50, '682487f0e4887_Lemon-Iced-Tea.png'),
(40, 4, 'Crunchwrap Supreme Combo', 18.90, '68249357df6bf_CRUNCHWRAP-SUPREME-COMBO-400x400-1.jpg'),
(41, 4, '2 Taco Supreme Combo', 17.90, '6824936dde256_CRUNCHY-TACO-SUPREME-COMBO-400x400-1.jpg'),
(42, 4, 'Chicken Quesadilla Combo', 19.50, '6824938112bb7_CHICKEN-QUESDILLA-COMBO-400x400-2.jpg'),
(43, 4, 'Pepsi', 3.00, '6824939ea8b85_pepsi.webp'),
(44, 4, '7Up', 3.00, '682493b0b8daf_629071.jpg'),
(45, 5, 'Original Glazed Doughnut', 4.00, '682497d23f1b0_xs.png'),
(46, 5, 'Chocolate Custard Filled Doughnut', 5.00, '6824983693a55_682494554ff49_DC_202408_14461_KrispyKremeChocolateIcedFilledDoughnut_1564x1564_product-header-mobile.png'),
(47, 5, 'Oreo Doughnut', 5.50, '682494738e4f8_57c65761-c825-40a5-b908-cd2641eae1cd-retina-large.png'),
(50, 6, 'Natural Frozen Yogurt with Toppings', 9.90, '682496695d285_Llao-Llao-Sanum-5.jpg'),
(52, 6, 'Petitllao (Mini Yogurt Cup)', 9.90, '682496d9f2bb3_9afe9fc96891fc6732898e6c7ce975e2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_id` int DEFAULT NULL,
  `restaurant_id` int DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','Ready','Out for Delivery','Assigned','Delivered') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `total_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `delivery_rider_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  KEY `restaurant_id` (`restaurant_id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `restaurant_id`, `total`, `status`, `created_at`, `total_price`, `delivery_rider_id`) VALUES
(9, 8, 3, NULL, 'Delivered', '2025-05-08 00:40:37', 17.99, NULL),
(10, 8, 3, NULL, 'pending', '2025-05-08 00:48:35', 35.98, NULL),
(11, 8, 3, NULL, 'pending', '2025-05-08 00:49:26', 35.98, NULL),
(12, 8, 3, NULL, 'pending', '2025-05-08 00:50:19', 35.98, NULL),
(13, 19, 2, NULL, 'Out for Delivery', '2025-05-14 14:07:59', 39.50, NULL),
(14, 19, 2, NULL, 'Out for Delivery', '2025-05-14 14:10:03', 39.50, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int DEFAULT NULL,
  `menu_item_id` int DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `menu_item_id` (`menu_item_id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_item_id`, `quantity`) VALUES
(13, 12, 8, 2),
(12, 11, 8, 2),
(11, 9, 8, 1),
(14, 13, 16, 1),
(15, 13, 15, 1),
(16, 14, 16, 1),
(17, 14, 15, 1);

-- --------------------------------------------------------

--
-- Table structure for table `restaurants`
--

DROP TABLE IF EXISTS `restaurants`;
CREATE TABLE IF NOT EXISTS `restaurants` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `owner_id` int DEFAULT NULL,
  `image` varchar(255) DEFAULT 'default_restaurant.png',
  PRIMARY KEY (`id`),
  KEY `owner_id` (`owner_id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `restaurants`
--

INSERT INTO `restaurants` (`id`, `name`, `owner_id`, `image`) VALUES
(1, 'KFC', 1, '682480e7b0e91_68247e0628f88_kfc.png'),
(2, 'Subway', 2, '682484e3d74c1_SubWayNewLogo.png'),
(3, 'McDonald\'s', 3, '682486ce7173d_644fb7a67678b8a9fe0db1fe_20230501T1259-96320b36-97db-4f1f-8c02-54f4c2a7cae4.jpeg'),
(4, 'Taco Bell', 4, '682493349c5ac_Taco-Bell-Logo.png'),
(5, 'Krispy Kreme', 5, '682493e07bf9f_Krispy-Kreme.png'),
(6, 'Llao Llao', 6, '68249622ad6ca_Llaollao.svg.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text,
  `user_type` enum('customer','owner','rider') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `address`, `user_type`) VALUES
(2, 'Subway', 'Subway@gmail.com', '$2y$10$eJhzjoaKurEiEHa/zREBxO861x3oKTQhayL0umAODGxk4yHudBfRK', 'ioi city mall', 'owner'),
(1, 'KFC', 'kfc@gmail.com', '$2y$10$LuZimzbzhSMvpY9.FBoJFercKA/c0Y8P.V2gzyIMgL9KzvhkU2qGK', 'ioi city mall', 'owner'),
(3, 'McDonald\'s', 'McDonald@gmail.com', '$2y$10$Y.dYvL7bFvl25JOTKEDlzecdLi4pvQy.fzc.7hTS9nA/9U6Q.iz8G', 'ioi city mall', 'owner'),
(20, 'jack', 'j@gmail.com', '$2y$10$bqNwgIk095GgXtnOv.MBbOFfiWDxCj5ZltBRz0y7BhLsSi3H8nXP6', NULL, 'rider'),
(4, 'Taco Bell', 'tacobell@gmail.com', '$2y$10$9iWXzqVjy4H5GcCTmMUDC.lGZgWr2wNAZ7O4b2fKRgXDay5hQChRq', 'ioi city mall', 'owner'),
(5, 'Krispy Kreme', 'kk@gmail.com', '$2y$10$sFZ93PbQDqgPRO/mYQboK.mABBDrZ3HWnwk6rHRWiJhv9h35vJywq', 'ioi city mall', 'owner'),
(6, 'Llao Llao', 'll@gmail.com', '$2y$10$QjsOioLswifmBRXi2n39kOczckXLx9nQb2d2ky1hZW1t3ufooCSTe', 'ioi city mall', 'owner'),
(19, 'Majed', 'm@gmail.com', '$2y$10$vAMLorCx0I41WvWXGFoNgO9jPuUVHlqPg201n4YEjiZsE3iN8r9SW', 'de centrum', 'customer');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
