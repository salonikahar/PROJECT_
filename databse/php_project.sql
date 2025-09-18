-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 27, 2025 at 09:44 AM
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
-- Database: `php_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(250) NOT NULL,
  `admin_email` text NOT NULL,
  `admin_password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(10, 'admin', 'admin@gmail.com', 'e6e061838856bf47e1de730719fb2609');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `order_cost` decimal(6,2) NOT NULL,
  `order_status` varchar(100) NOT NULL DEFAULT 'on_hold',
  `user_id` int(11) NOT NULL,
  `user_phone` int(11) NOT NULL,
  `user_city` varchar(255) NOT NULL,
  `user_address` varchar(255) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `order_cost`, `order_status`, `user_id`, `user_phone`, `user_city`, `user_address`, `order_date`) VALUES
(2, 910.00, 'paid', 2, 2147483647, 'surat', '261 shanti nagar 1', '2024-09-13 17:58:18'),
(3, 352.00, 'not paid yet', 2, 2147483647, 'surat', '261 shanti nagar 1', '2024-09-13 17:59:25'),
(4, 763.00, 'not paid yet', 5, 2147483647, 'surat', '261 shanti nagar 1', '2024-09-14 00:28:24'),
(5, 825.00, 'not paid yet', 5, 18713731, 'surat', '1527416534421', '2024-09-15 17:34:43'),
(6, 722.00, 'not paid yet', 5, 18713731, 'surat', '1527416534421', '2024-09-15 19:06:52'),
(7, 872.00, 'paid', 5, 18713731, 'surat', '1527416534421', '2024-09-15 19:37:08'),
(8, 872.00, 'not paid yet', 6, 18713731, 'surat', '1527416534421', '2024-09-17 11:45:32'),
(9, 722.00, 'not paid yet', 5, 18713731, 'surat', '1527416534421', '2024-09-23 22:47:18'),
(10, 722.00, 'not paid yet', 5, 18713731, 'surat', '1527416534421', '2024-10-02 00:19:28'),
(11, 2162.00, 'not paid yet', 5, 18713731, 'surat', '1527416534421', '2024-10-02 23:48:34'),
(12, 853.00, 'not paid yet', 5, 18713731, 'surat', '1527416534421', '2024-10-03 00:00:26'),
(13, 597.00, 'paid', 5, 18713731, 'surat', '1527416534421', '2024-10-03 01:29:20'),
(14, 292.00, 'not paid yet', 5, 18713731, 'surat', '1527416534421', '2024-10-04 19:42:29'),
(15, 981.00, 'shipped', 7, 18713731, 'surat', '1527416534421', '2024-10-04 19:58:47'),
(16, 825.00, 'shipped', 7, 18713731, 'surat', '1527416534421', '2024-10-04 20:06:50'),
(17, 962.00, 'paid', 7, 18713731, 'surat', '1527416534421', '2024-10-04 20:07:51'),
(18, 761.00, 'not paid yet', 7, 18713731, 'surat', '1527416534421', '2024-10-04 20:08:58'),
(19, 523.00, 'paid', 8, 18713731, 'surat', '1527416534421', '2024-10-04 23:18:12'),
(20, 722.00, 'paid', 8, 18713731, 'surat', '1527416534421', '2024-10-04 23:42:48'),
(21, 722.00, 'paid', 8, 18713731, 'surat', '1527416534421', '2024-10-05 00:12:38'),
(22, 640.00, 'paid', 8, 18713731, 'surat', '1527416534421', '2024-10-05 00:34:47'),
(23, 853.00, 'paid', 8, 2147483647, 'surat', '261 shanti nagar 1', '2024-10-05 00:37:15'),
(24, 772.00, 'paid', 8, 0, 'uoii', 'iuti', '2024-10-05 00:41:18'),
(25, 281.00, 'paid', 8, 0, 'hfqeiuh', 'qhu', '2024-10-05 00:54:55'),
(26, 269.00, 'paid', 8, 0, 'djuu', 'iuduid', '2024-10-05 01:05:21'),
(27, 358.00, 'paid', 8, 2147483647, 'surat', 'hfwygfig', '2024-10-05 01:11:42'),
(28, 712.00, 'paid', 8, 18713731, 'surat', '1527416534421', '2024-10-05 01:33:48'),
(29, 308.00, 'paid', 8, 18713731, 'surat', '1527416534421', '2024-10-05 01:52:57'),
(30, 722.00, 'paid', 8, 18713731, 'surat', '1527416534421', '2024-10-05 02:23:50'),
(31, 218.00, 'paid', 8, 6666666, 'fef', 'w4f42', '2024-10-05 14:22:18'),
(32, 1032.00, 'paid', 8, 6666666, 'fef', 'w4f42', '2024-10-05 15:16:00'),
(33, 625.00, 'paid', 10, 2147483647, 'surat', '261 shanti nagar 1 udhna limbayat', '2025-03-27 09:24:39');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_price` decimal(6,0) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `order_id`, `product_id`, `product_name`, `product_image`, `product_price`, `product_quantity`, `user_id`, `order_date`) VALUES
(1, 2, '91', 'jordan 1 ocean', 'g1.png', 910, 1, 2, '2024-09-13 17:58:18'),
(2, 3, '2', 'air max BW', 'blackwhite.png', 352, 1, 2, '2024-09-13 17:59:25'),
(3, 4, '89', 'jordan 1 spice', 'g11.png', 763, 1, 5, '2024-09-14 00:28:24'),
(4, 5, '94', 'jordan 4 infrared', 'og1.jpg', 825, 1, 5, '2024-09-15 17:34:43'),
(5, 6, '27', 'jordan 1 mid SE', 'jod3.png', 722, 1, 5, '2024-09-15 19:06:52'),
(6, 7, '95', 'jordan 4 canvas', 'og3.jpg', 872, 1, 5, '2024-09-15 19:37:08'),
(7, 8, '101', 'jordan 4 university', 'og16.jpg', 872, 1, 6, '2024-09-17 11:45:32'),
(8, 9, '27', 'jordan 1 mid SE', 'jod3.png', 722, 1, 5, '2024-09-23 22:47:18'),
(9, 10, '27', 'jordan 1 mid SE', 'jod3.png', 722, 1, 5, '2024-10-02 00:19:28'),
(10, 11, '82', 'air max freak', '90premium.png', 761, 2, 5, '2024-10-02 23:48:34'),
(11, 11, '43', 'jordan 3 spice', 'jod19.png', 640, 1, 5, '2024-10-02 23:48:34'),
(12, 12, '54', 'jordan 4 yellow', 'jod30.png', 853, 1, 5, '2024-10-03 00:00:26'),
(13, 13, '40', 'jordan 4 retro bread', 'jod16.png', 421, 1, 5, '2024-10-03 01:29:20'),
(14, 13, '39', 'jordan legacy 312', 'jod15.png', 176, 1, 5, '2024-10-03 01:29:20'),
(15, 14, '203', 'air force 1 crimson', 'f11.png', 146, 2, 5, '2024-10-04 19:42:29'),
(16, 15, '41', 'jordan 1 low retro', 'jod17.png', 981, 1, 7, '2024-10-04 19:58:47'),
(17, 16, '94', 'jordan 4 infrared', 'og1.jpg', 825, 1, 7, '2024-10-04 20:06:50'),
(18, 17, '99', 'jordan 4 maniere', 'og11.jpg', 962, 1, 7, '2024-10-04 20:07:51'),
(19, 18, '98', 'jordan 4 urban', 'og17.jpg', 761, 1, 7, '2024-10-04 20:08:58'),
(20, 19, '57', 'blazer low 21', 'jod33.png', 523, 1, 8, '2024-10-04 23:18:12'),
(21, 20, '51', 'jordan 1 low SE', 'jod27.png', 722, 1, 8, '2024-10-04 23:42:48'),
(22, 21, '27', 'jordan 1 mid SE', 'jod3.png', 722, 1, 8, '2024-10-05 00:12:38'),
(23, 22, '43', 'jordan 3 spice', 'jod19.png', 640, 1, 8, '2024-10-05 00:34:47'),
(24, 23, '54', 'jordan 4 yellow', 'jod30.png', 853, 1, 8, '2024-10-05 00:37:15'),
(25, 24, '30', 'jordan 1 low quail', 'jod6.png', 281, 1, 8, '2024-10-05 00:41:18'),
(26, 24, '62', 'air force green', 'jod38.png', 491, 1, 8, '2024-10-05 00:41:18'),
(27, 25, '30', 'jordan 1 low quail', 'jod6.png', 281, 1, 8, '2024-10-05 00:54:55'),
(28, 26, '31', 'air jordan 6 white', 'jod7.png', 269, 1, 8, '2024-10-05 01:05:21'),
(29, 27, '64', 'air force 1 energy', 'jod40.png', 358, 1, 8, '2024-10-05 01:11:42'),
(30, 28, '145', 'Jordan 1 Sapphire Ember', 's41.jpg', 712, 1, 8, '2024-10-05 01:33:48'),
(31, 29, '63', 'air force 1 shadow', 'jod39.png', 308, 1, 8, '2024-10-05 01:52:57'),
(32, 30, '51', 'jordan 1 low SE', 'jod27.png', 722, 1, 8, '2024-10-05 02:23:50'),
(33, 31, '47', 'jordan 1 red', 'jod23.png', 218, 1, 8, '2024-10-05 14:22:18'),
(34, 32, '89', 'jordan 1 spice', 'g11.png', 763, 1, 8, '2024-10-05 15:16:00'),
(35, 32, '31', 'air jordan 6 white', 'jod7.png', 269, 1, 8, '2024-10-05 15:16:00'),
(36, 33, '97', 'jordan 4 retro', 'og10.jpg', 625, 1, 10, '2025-03-27 09:24:39');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `transaction_id` varchar(250) NOT NULL,
  `payment_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `order_id`, `user_id`, `transaction_id`, `payment_date`) VALUES
(1, 54, 34, '52718322YV783041V', '0000-00-00'),
(2, 27, 34, '4XM18089MA247635D', '0000-00-00'),
(3, 56, 34, '8EP48854698513226', '0000-00-00'),
(4, 28, 34, '4TR32604YY897433Y', '0000-00-00'),
(5, 57, 34, '0F4196979N348680G', '0000-00-00'),
(6, 58, 36, '74J27412XX694535E', '0000-00-00'),
(7, 26, 34, '74906529FD256480F', '2024-08-29'),
(8, 62, 38, '3CV094261M779850L', '2024-08-29'),
(9, 63, 38, '27777229T8394164Y', '2024-08-29'),
(10, 64, 34, '09336184U3598151X', '2024-08-30'),
(11, 31, 34, '09092809AX189434C', '2024-08-31'),
(12, 29, 34, '9Y514007WT5471147', '2024-08-31'),
(13, 61, 34, '36W9923114061602P', '2024-08-31'),
(14, 68, 46, '58P95534G0234180A', '2024-08-31'),
(15, 25, 34, '1K099479004516922', '2024-08-31'),
(16, 71, 51, '4M646016YF198594A', '2024-08-31'),
(17, 74, 34, '0PP64251N1445464D', '2024-09-06'),
(18, 1, 2, '3GP11800D07983045', '2024-09-13'),
(19, 2, 2, '4NN12999PA4175137', '2024-09-13'),
(20, 7, 5, '34947042G3476710W', '2024-09-15'),
(21, 13, 5, '3G778252AC522201R', '2024-10-03'),
(22, 15, 7, '09J915080C170580P', '2024-10-04'),
(23, 16, 7, '7FV17899G3296870F', '2024-10-04'),
(24, 17, 7, '39R36484PV962030U', '2024-10-04'),
(25, 19, 8, '3UB77461K7456893Y', '2024-10-04'),
(26, 19, 8, '3UB77461K7456893Y', '2024-10-04'),
(27, 20, 8, '2R139713FA813420S', '2024-10-04'),
(28, 20, 8, '2R139713FA813420S', '2024-10-04'),
(29, 21, 8, '3D0468625M0200824', '2024-10-05'),
(30, 22, 8, '8FK546188R944315R', '2024-10-05'),
(31, 23, 8, '30483615G06852319', '2024-10-05'),
(32, 24, 8, '41U32552UW1885144', '2024-10-05'),
(33, 25, 8, '68N310244B956922B', '2024-10-05'),
(34, 26, 8, '613826836X957111P', '2024-10-05'),
(35, 27, 8, '96R35693186271151', '2024-10-05'),
(36, 28, 8, '95155333M4823820B', '2024-10-05'),
(37, 29, 8, '7LY95281XT389523E', '2024-10-05'),
(38, 30, 8, '8PS13400K1139473C', '2024-10-05'),
(39, 31, 8, '3T781123V8095054N', '2024-10-05'),
(40, 32, 8, '5DK66927ND895694E', '2024-10-05'),
(41, 33, 10, '7H3088123U794005D', '2025-03-27');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_category` varchar(100) NOT NULL,
  `product_description` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_price` decimal(6,2) NOT NULL,
  `product_color` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `product_category`, `product_description`, `product_image`, `product_price`, `product_color`) VALUES
(1, 'air max nature', 'shoe', 'The Air Max Nature is an iconic sneaker that has set the standard for innovation and style in athletic footwear since its introduction in 1987. Known for its revolutionary visible air cushioning, the Air Max line has become a symbol of both performance.', 'nature.png', 254.00, 'white'),
(2, 'air max dark', 'shoe', 'Air Max dark is an iconic sneaker that has set the standard for innovation and style in athletic footwear since its introduction in 1987. Known for its revolutionary visible air cushioning, the Air Max line has become a symbol of both performance and fash', 'blackwhite.png', 352.00, 'brown'),
(3, 'air max neon', 'shoe', 'Air Max Neon is an iconic sneaker that has set the standard for innovation and style in athletic footwear since its introduction in 1987. Known for its revolutionary visible air cushioning, the Air Max line has become a symbol of both performance and fa', 'neon.png', 728.00, 'black'),
(4, 'air max spear', 'shoe', 'Air Max spear is an iconic sneaker that has set the standard for innovation and style in athletic footwear since its introduction in 1987. Known for its revolutionary visible air cushioning, the Air Max line has become a symbol of both performance and fas', '1.png', 458.00, 'blue'),
(7, 'air max cottage', 'shoe', 'Air Max Cottage is an iconic sneaker that has set the standard for innovation and style in athletic footwear since its introduction in 1987. Known for its revolutionary visible air cushioning, the Air Max line has become a symbol of both performance and f', 'cottage.png', 342.00, 'golden'),
(8, 'air max drift', 'shoe', 'Air Max Drift is an iconic sneaker that has set the standard for innovation and style in athletic footwear since its introduction in 1987. Known for its revolutionary visible air cushioning, the Air Max line has become a symbol of both performance and', 'drift.png', 326.00, 'golden'),
(16, 'metal keychains', 'anime', 'Our leather bracelet is a stylish accessory that adds a touch of sophistication to any outfit. Crafted from high-quality leather, this bracelet is both durable and comfortable to wear. The sleek design is perfect for both men and women, makes it a versat.', 'OIP.jpeg', 593.00, 'silver'),
(17, 'naruto bracelet', 'anime', 'Our leather bracelet is a stylish accessory that adds a touch of sophistication to any outfit. Crafted from high-quality leather, this bracelet is both durable and comfortable to wear. The sleek design is perfect for both men and women similarly.', 'bracelet.jpg', 544.00, 'black gold'),
(18, 'dark sharingan ring', 'anime', 'The Dark Sharingan Ring is a striking accessory that exudes an aura of mystery and power. Inspired by the iconic Sharingan from the world of anime, this ring features a dark, eye-catching design with intricate detailing that resembles.', 'ring2.jpg', 511.00, 'gold black'),
(19, 'luffy pen stand', 'anime', 'Channel your inner ninja with our luffy pen stand, a must-have accessory for fans of the iconic anime series. Made from high-quality metal, this piece offers both comfort and durability, making it perfect for every anime fan.\r\n', 'luffy2.webp', 533.00, 'black red'),
(20, 'luffy pendant', 'anime', 'Show your love for the Pirate King with our Luffy pendant, a stylish accessory inspired by the legendary anime character. This pendant is crafted from high-quality materials and features a detailed design that captures the essence of Luffy\'s adventures.', 'pendant.jpeg', 576.00, 'silver'),
(21, 'sharingan ring', 'anime', 'Our red ring is a striking piece of jewelry that adds a bold splash of color to any outfit. Crafted with precision, this ring features a vibrant red stone set in a sleek, modern band. The intense color of the stone contrasts beautifully with red.', 'ring1.jpg', 566.00, ' red silver'),
(22, 'bluegem pendant', 'anime', 'Add a touch of tranquility to your look with our Bluegum pendant, a piece that embodies serenity and elegance. This pendant features a beautifully crafted blue gemstone that captures the soothing hues of the sky and sea. Set in a sleek and polished gem.', 'pendant2.jpeg', 588.00, 'silver'),
(23, 'otaku action figure', 'anime', 'Bring your favorite characters to life with our otaku action figure, a must-have collectible for any anime fan. This highly detailed figure is crafted with precision, capturing the essence of the character with accurate colors, intricate designs.', 'toy1.jpg', 523.00, 'silver'),
(25, 'jordan 4 green glow', 'jordan', 'jordan 4 green glow continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod1.png', 265.00, 'brown white'),
(26, 'air jordan 1 elevate', 'jordan', 'air jordan 1 elevate continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod14.png', 231.00, 'brown white'),
(27, 'jordan 1 mid SE', 'jordan', 'jordan 1 mid SE continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod3.png', 722.00, 'brown white'),
(28, 'jordan legacy 432', 'jordan', 'jordan legacy 432 continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod4.png', 681.00, 'brown white'),
(29, 'jordan 1 SE', 'jordan', 'jordan 1 SE continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod5.png', 334.00, 'brown white'),
(30, 'jordan 1 low quail', 'jordan', 'jordan 1 low quail continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod6.png', 281.00, 'brown white'),
(31, 'air jordan 6 white', 'jordan', 'air jordan 6 white continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod7.png', 269.00, 'brown white'),
(32, 'air jordan 6 black', 'jordan', 'air jordan 6 black continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod8.png', 218.00, 'brown white'),
(33, 'jordan 4 blue', 'jordan', 'jordan 4 blue continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod9.png', 350.00, 'brown white'),
(34, 'air jordan 3 craft', 'jordan', 'air jordan 3 craft continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod10.png', 935.00, 'brown white'),
(35, 'jordan 13 dune red', 'jordan', 'jordan 13 dune red continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod11.png', 163.00, 'brown white'),
(36, 'jordan 4 Sp Low', 'jordan', 'jordan 4 Sp Low continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod12.png', 508.00, 'brown white'),
(37, 'air jordan 1 retro og', 'jordan', 'air jordan 1 retro og continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod13.png', 970.00, 'brown white'),
(38, 'jordan stadium 90', 'jordan', 'jordan stadium 90 continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod2.png', 576.00, 'brown white'),
(39, 'jordan legacy 312', 'jordan', 'jordan legacy 312 continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod15.png', 176.00, 'brown white'),
(40, 'jordan 4 retro bread', 'jordan', 'jordan 4 retro bread continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod16.png', 421.00, 'brown white'),
(41, 'jordan 1 low retro', 'jordan', 'jordan 1 low retro continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod17.png', 981.00, 'brown white'),
(42, 'air jordan 1 mid SE', 'jordan', 'air jordan 1 mid SE continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod18.png', 868.00, 'brown white'),
(43, 'jordan 3 spice', 'jordan', 'jordan 3 spice continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod19.png', 640.00, 'brown white'),
(44, 'tatum 2', 'jordan', 'tatum 2 continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod20.png', 251.00, 'brown white'),
(45, 'jordan 5 luck green', 'jordan', 'jordan 5 luck green continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod21.png', 204.00, 'brown white'),
(46, 'jordan 1 method', 'jordan', 'jordan 1 method continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod22.png', 135.00, 'brown white'),
(47, 'jordan 1 red', 'jordan', 'jordan 1 red continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod23.png', 218.00, 'brown white'),
(48, 'jordan 1 method RE', 'jordan', 'jordan 1 method RE continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod24.png', 610.00, 'brown white'),
(49, 'jordan 1 sneaker ', 'jordan', 'jordan 1 sneaker  continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod25.png', 548.00, 'brown white'),
(50, 'air jordan 1 NU', 'jordan', 'air jordan 1 NU continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod26.png', 941.00, 'brown white'),
(51, 'jordan 1 low SE', 'jordan', 'jordan 1 low SE continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod27.png', 722.00, 'brown white'),
(52, 'luka 3 photo finish', 'jordan', 'luka 3 photo finish continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod28.png', 107.00, 'brown white'),
(53, 'jordan legacy 332', 'jordan', 'jordan legacy 332 continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod29.png', 580.00, 'brown white'),
(54, 'jordan 4 yellow', 'jordan', 'jordan 4 yellow continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod30.png', 853.00, 'brown white'),
(55, 'jordan stadium 90', 'jordan', 'jordan stadium 90 continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod31.png', 861.00, 'brown white'),
(56, 'jordan 4 pink white', 'jordan', 'jordan 4 pink white continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod32.png', 897.00, 'brown white'),
(57, 'blazer low 21', 'jordan', 'blazer low 21 continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod33.png', 523.00, 'brown white'),
(58, 'blazer MId 77', 'jordan', 'blazer MId 77 continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod34.png', 414.00, 'brown white'),
(59, 'nike SB Zoom ', 'jordan', 'nike SB Zoom  continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod35.png', 589.00, 'brown white'),
(60, 'nike sb blazer 1', 'jordan', 'nike sb blazer 1 continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod36.png', 909.00, 'brown white'),
(61, 'air force 1 Red', 'jordan', 'air force 1 Red continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod37.png', 323.00, 'brown white'),
(62, 'air force green', 'jordan', 'air force green continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod38.png', 491.00, 'brown white'),
(63, 'air force 1 shadow', 'jordan', 'air force 1 shadow continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod39.png', 308.00, 'brown white'),
(64, 'air force 1 energy', 'jordan', 'air force 1 energy continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod40.png', 358.00, 'brown white'),
(65, 'tatum 2 PF red', 'jordan', 'tatum 2 PF red continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod41.png', 152.00, 'brown white'),
(66, 'tatum 2 PF blue ', 'jordan', 'tatum 2 PF blue  continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod42.png', 909.00, 'brown white'),
(67, 'tatum 2 PF beige', 'jordan', 'tatum 2 PF beige continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod43.png', 973.00, 'brown white'),
(68, 'tatum vortex PF', 'jordan', 'tatum vortex PF continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 'jod44.png', 817.00, 'brown white'),
(69, 'jordan 1 coffee', 'watch', 'The Jordan 1 coffee is an iconic sneaker that first debuted in 1985 as Michael Jordan\'s first signature shoe with Nike. Featuring a high-top design, the Air Jordan 1 revolutionized both basketball footwear and sneaker culture. Its timeless silhouette ', 'g2.png', 334.00, 'brown white'),
(70, 'jordan 1 stardust', 'watch', 'The Jordan 1 stardust is an iconic sneaker that first debuted in 1985 as Michael Jordan\'s first signature shoe with Nike. Featuring a high-top design, the Air Jordan 1 revolutionized both basketball footwear and sneaker culture. Its timeless silhouette', 'g3.png', 312.00, 'brown white'),
(71, 'jordan 1 heaven', 'watch', 'The Jordan 1 heaven is an iconic sneaker that first debuted in 1985 as Michael Jordan\'s first signature shoe with Nike. Featuring a high-top design, the Air Jordan 1 revolutionized both basketball footwear and sneaker culture. Its timeless silhouette', 'g4.png', 340.00, 'brown white'),
(72, 'jordan 1 rediant', 'watch', 'The Jordan 1 rediant is an iconic sneaker that first debuted in 1985 as Michael Jordan\'s first signature shoe with Nike. Featuring a high-top design, the Air Jordan 1 revolutionized both basketball footwear and sneaker culture. Its timeless silhouette', 'g5.png', 345.00, 'brown white'),
(73, 'jordan 1 origin', 'watch', 'The Jordan 1 origin is an iconic sneaker that first debuted in 1985 as Michael Jordan\'s first signature shoe with Nike. Featuring a high-top design, the Air Jordan 1 revolutionized both basketball footwear and sneaker culture. Its timeless silhouette', 'g6.png', 322.00, 'brown white'),
(74, ' jordan 1 mid verse', 'watch', 'The Jordan 1 mid verse is an iconic sneaker that first debuted in 1985 as Michael Jordan\'s first signature shoe with Nike. Featuring a high-top design, the Air Jordan 1 revolutionized both basketball footwear and sneaker culture. Its timeless silhouette', 'new.png', 366.00, 'brown white'),
(75, 'jordan 1 sky', 'watch', 'The Jordan 1 sky is an iconic sneaker that first debuted in 1985 as Michael Jordan\'s first signature shoe with Nike. Featuring a high-top design, the Air Jordan 1 revolutionized both basketball footwear and sneaker culture. Its timeless silhouette', 'g8.png', 380.00, 'brown white'),
(76, 'jordan 1 electro', 'watch', 'The Jordan 1 Electro is an iconic sneaker that first debuted in 1985 as Michael Jordan\'s first signature shoe with Nike. Featuring a high-top design, the Air Jordan 1 revolutionized both basketball footwear and sneaker culture. Its timeless silhouette', 'g9.png', 310.00, 'brown white'),
(82, 'air max freak', 'shoe', 'Air Max freak is an iconic sneaker that has set the standard for innovation and style in athletic footwear since its introduction in 1987. Known for its revolutionary visible air cushioning, the Air Max line has become a symbol of both performance and fas', '90premium.png', 761.00, 'wood'),
(83, 'air max lava', 'shoe', 'Air Max Lava is an iconic sneaker that has set the standard for innovation and style in athletic footwear since its introduction in 1987. Known for its revolutionary visible air cushioning, the Air Max line has become a symbol of both performance and fash', 'gblack.png', 777.00, 'black'),
(84, 'air max essential', 'shoe', 'Air Max Essential is an iconic sneaker that has set the standard for innovation and style in athletic footwear since its introduction in 1987. Known for its revolutionary visible air cushioning, the Air Max line has become a symbol of both performance and', 'essential.png', 222.00, 'white'),
(85, 'air max fantom ', 'shoe', 'Air Max Fantom is an iconic sneaker that has set the standard for innovation and style in athletic footwear since its introduction in 1987. Known for its revolutionary visible air cushioning, the Air Max line has become a symbol of both performance and fa', 'pinkblack.png', 321.00, 'pink '),
(86, 'air max vortex', 'shoe', 'Air Max Vortex is an iconic sneaker that has set the standard for innovation and style in athletic footwear since its introduction in 1987. Known for its revolutionary visible air cushioning, the Air Max line has become a symbol of both performance and fa', 'villa.png', 654.00, 'blue'),
(87, 'air max exotic', 'shoe', 'Air Max Exotic is an iconic sneaker that has set the standard for innovation and style in athletic footwear since its introduction in 1987. Known for its revolutionary visible air cushioning, the Air Max line has become a symbol of both performance and fa', 'exotic.png', 588.00, 'black'),
(88, 'jordan 1 silvet', 'watch', 'The Jordan 1 Silvet is an iconic sneaker that first debuted in 1985 as Michael Jordan\'s first signature shoe with Nike. Featuring a high-top design, the Air Jordan 1 revolutionized both basketball footwear and sneaker culture. Its timeless silhouette', 'g10.png', 909.00, 'red'),
(89, 'jordan 1 spice', 'watch', 'The Jordan 1 Spice is an iconic sneaker that first debuted in 1985 as Michael Jordan\'s first signature shoe with Nike. Featuring a high-top design, the Air Jordan 1 revolutionized both basketball footwear and sneaker culture. Its timeless silhouette', 'g11.png', 763.00, 'red'),
(90, ' jordan 1 classic', 'watch', 'The Jordan 1 classic is an iconic sneaker that first debuted in 1985 as Michael Jordan\'s first signature shoe with Nike. Featuring a high-top design, the Air Jordan 1 revolutionized both basketball footwear and sneaker culture. Its timeless silhouette', 'g13.png', 489.00, 'black'),
(91, 'jordan 1 ocean', 'watch', 'The Jordan 1 Ocean is an iconic sneaker that first debuted in 1985 as Michael Jordan\'s first signature shoe with Nike. Featuring a high-top design, the Air Jordan 1 revolutionized both basketball footwear and sneaker culture. Its timeless silhouette', 'g1.png', 910.00, 'sky blue'),
(93, 'jordan 4 militray ', '4', '  Jordan 4 military is a bold and electrifying sneaker that brings together classic design and striking colors. Originally released in 2006, this fan-favorite features a sleek black nubuck upper contrasted with vibrant yellow accents on the midsole', 'og2.jpg', 972.00, 'white'),
(94, 'jordan 4 infrared', '4', 'jordan 4 infrared is a bold and electrifying sneaker that brings together classic design and striking colors. Originally released in 2006, this fan-favorite features a sleek black nubuck upper contrasted with vibrant yellow accents on the midsole', 'og1.jpg', 825.00, 'red'),
(95, 'jordan 4 canvas', '4', 'jordan 4 canvas is a bold and electrifying sneaker that brings together classic design and striking colors. Originally released in 2006, this fan-favorite features a sleek black nubuck upper contrasted with vibrant yellow accents on the midsole', 'og3.jpg', 872.00, 'red'),
(96, 'jordan 4 myth', '4', 'jordan 4 myth is a bold and electrifying sneaker that brings together classic design and striking colors. Originally released in 2006, this fan-favorite features a sleek black nubuck upper contrasted with vibrant yellow accents on the midsole', 'og4.jpg', 876.00, 'red'),
(97, 'jordan 4 retro', '4', 'jordan 4 retro is a bold and electrifying sneaker that brings together classic design and striking colors. Originally released in 2006, this fan-favorite features a sleek black nubuck upper contrasted with vibrant yellow accents on the midsole', 'og10.jpg', 625.00, 'red'),
(98, 'jordan 4 urban', '4', 'jordan 4 urban is a bold and electrifying sneaker that brings together classic design and striking colors. Originally released in 2006, this fan-favorite features a sleek black nubuck upper contrasted with vibrant yellow accents on the midsole\r\n', 'og17.jpg', 761.00, 'red'),
(99, 'jordan 4 maniere', '4', 'jordan 4 maniere is a bold and electrifying sneaker that brings together classic design and striking colors. Originally released in 2006, this fan-favorite features a sleek black nubuck upper contrasted with vibrant yellow accents on the midsole', 'og11.jpg', 962.00, 'red'),
(100, 'jordan 4 order', '4', 'jordan 4 order is a bold and electrifying sneaker that brings together classic design and striking colors. Originally released in 2006, this fan-favorite features a sleek black nubuck upper contrasted with vibrant yellow accents on the midsole', 'og15.jpg', 888.00, 're'),
(101, 'jordan 4 university', '4', 'jordan 4 university is a bold and electrifying sneaker that brings together classic design and striking colors. Originally released in 2006, this fan-favorite features a sleek black nubuck upper contrasted with vibrant yellow accents on the midsole', 'og16.jpg', 872.00, 'red'),
(102, 'jordan 4 weed', '4', 'jordan 4 weed is a bold and electrifying sneaker that brings together classic design and striking colors. Originally released in 2006, this fan-favorite features a sleek black nubuck upper contrasted with vibrant yellow accents on the midsole', 'og13.jpg', 699.00, 'daf'),
(103, 'jordan 4 thunder', '4', 'jordan 4 thunder is a bold and electrifying sneaker that brings together classic design and striking colors. Originally released in 2006, this fan-favorite features a sleek black nubuck upper contrasted with vibrant yellow accents on the midsole', 'og5.jpg', 888.00, 'q'),
(104, 'jordan 4 canvas', '4', 'jordan 4 canvas is a bold and electrifying sneaker that brings together classic design and striking colors. Originally released in 2006, this fan-favorite features a sleek black nubuck upper contrasted with vibrant yellow accents on the midsole', 'og7.jpg', 718.00, 'wef'),
(105, 'Jordan 1 Mystic River', 'jordan', 'Jordan 1 Mystic River continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's1.jpg', 606.00, ''),
(106, 'Jordan 1 Shadow Stone', 'jordan', 'Jordan 1 Shadow Stone continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's2.jpg', 261.00, ''),
(107, 'Jordan 1 Ember Crest', 'jordan', 'Jordan 1 Ember Crest continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's3.jpg', 289.00, ''),
(108, 'Jordan 1 Sunset Ridge', 'jordan', 'Jordan 1 Sunset Ridge continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's4.jpg', 560.00, ''),
(109, 'Jordan 1 Thunder Peak', 'jordan', 'Jordan 1 Thunder Peak continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's5.jpg', 935.00, ''),
(110, 'Jordan 1 Horizon Blaze', 'jordan', 'Jordan 1 Horizon Blaze continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's6.jpg', 196.00, ''),
(111, 'Jordan 1 Granite Smoke', 'jordan', 'Jordan 1 Granite Smoke continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's7.jpg', 774.00, ''),
(112, 'Jordan 1 Olive Storm Veil', 'jordan', 'Jordan 1 Olive Storm Veil continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated', 's8.jpg', 485.00, ''),
(113, 'Jordan 1 Eclipse Gold', 'jordan', 'Jordan 1 Eclipse Gold continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's9.jpg', 901.00, ''),
(114, 'Jordan 1 Phantom Fire', 'jordan', 'Jordan 1 Phantom Fire continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's10.jpg', 251.00, ''),
(115, 'Jordan 1 Mystic Wave', 'jordan', 'Jordan 1 Mystic Wave continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's11.jpg', 254.00, ''),
(116, 'Jordan 1 Mysterious Grey', 'jordan', 'Jordan 1 Mysterious Grey continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's12.jpg', 417.00, ''),
(117, 'Jordan 1 Shadow Crest', 'jordan', 'Jordan 1 Shadow Crest continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's13.jpg', 323.00, ''),
(118, 'Jordan 1 Granite Flame', 'jordan', 'Jordan 1 Granite Flame continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's14.jpg', 265.00, ''),
(119, 'Jordan 1 Sapphire Pulse', 'jordan', 'Jordan 1 Sapphire Pulse continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's15.jpg', 255.00, ''),
(120, 'Jordan 1 Thunder Shade', 'jordan', 'Jordan 1 Thunder Shade continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's16.png', 382.00, ''),
(121, 'Jordan 1 Storm Ember', 'jordan', 'Jordan 1 Storm Ember continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's17.jpg', 145.00, ''),
(122, 'Jordan 1 Crimson Peak', 'jordan', 'Jordan 1 Crimson Peak continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's18.jpg', 378.00, ''),
(123, 'Jordan 1 Obsidian Flame', 'jordan', 'Jordan 1 Obsidian Flame continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's19.jpg', 458.00, ''),
(124, 'Jordan 1 Eclipse Stone', 'jordan', 'Jordan 1 Eclipse Stone continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's20.jpg', 154.00, ''),
(125, 'Jordan 1 Shadow Pulse', 'jordan', 'Jordan 1 Shadow Pulse continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's21.jpg', 198.00, ''),
(126, 'Jordan 1 Horizon Granite', 'jordan', 'Jordan 1 Horizon Granite continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's22.jpg', 427.00, ''),
(127, 'Jordan 1 Sapphire Drift', 'jordan', 'Jordan 1 Sapphire Drift continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's23.jpg', 544.00, ''),
(128, 'Jordan 1 Mystic Crest', 'jordan', 'Jordan 1 Mystic Crest continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's24.jpg', 440.00, ''),
(129, 'Jordan 1 Ember Ridge', 'jordan', 'Jordan 1 Ember Ridge continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's25.jpg', 468.00, ''),
(130, 'Jordan 1 beige pattern', 'jordan', 'Jordan 1 beige pattern continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's26.jpg', 921.00, ''),
(131, 'Jordan 1 Phantom Smoke', 'jordan', 'Jordan 1 Phantom Smoke continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's27.jpg', 401.00, ''),
(132, 'Jordan 1 Crimson Jet', 'jordan', 'Jordan 1 Crimson Jet continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's28.jpg', 943.00, ''),
(133, 'Jordan 1 Thunder Veil', 'jordan', 'Jordan 1 Thunder Veil continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's29.jpg', 713.00, ''),
(134, 'Jordan 1 Mystic Ember', 'jordan', 'Jordan 1 Mystic Ember continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's30.jpg', 635.00, ''),
(135, 'Jordan 1 Sapphire Shadow', 'jordan', 'Jordan 1 Sapphire Shadow continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's31.jpg', 938.00, ''),
(136, 'Jordan 1 thunder Storm Crest', 'jordan', 'Jordan 1 thunder Storm Crest continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perfora', 's32.jpg', 883.00, ''),
(137, 'Jordan 1 Horizon Smoke', 'jordan', 'Jordan 1 Horizon Smoke continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's33.jpg', 603.00, ''),
(138, 'Jordan 1 Phantom Ridge', 'jordan', 'Jordan 1 Phantom Ridge continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's34.jpg', 267.00, ''),
(139, 'Jordan 1 Crimson Horizon', 'jordan', 'Jordan 1 Crimson Horizon continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's35.jpg', 327.00, ''),
(140, 'Jordan 1 Shadow Ridge', 'jordan', 'Jordan 1 Shadow Ridge continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's36.jpg', 734.00, ''),
(141, 'Jordan 1 Ember Drift', 'jordan', 'Jordan 1 Ember Drift continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's37.jpg', 788.00, ''),
(142, 'Jordan 1 Thunder Smoke', 'jordan', 'Jordan 1 Thunder Smoke continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's38.jpg', 738.00, ''),
(143, 'Jordan 1 Obsidian Crest', 'jordan', 'Jordan 1 Obsidian Crest continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's39.jpg', 325.00, ''),
(144, 'Jordan 1 Storm Blaze', 'jordan', 'Jordan 1 Storm Blaze continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's40.jpg', 215.00, ''),
(145, 'Jordan 1 Sapphire Ember', 'jordan', 'Jordan 1 Sapphire Ember continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's41.jpg', 712.00, ''),
(146, 'Jordan 1 Horizon Fire', 'jordan', 'Jordan 1 Horizon Fire continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's42.jpg', 982.00, ''),
(147, 'Jordan 1 Phantom Pulse', 'jordan', 'Jordan 1 Phantom Pulse continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's43.jpg', 987.00, ''),
(148, 'Jordan 1 Thunder Jet', 'jordan', 'Jordan 1 Thunder Jet continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's44.jpg', 821.00, ''),
(149, 'Jordan 1 Crimson Stone', 'jordan', 'Jordan 1 Crimson Stone continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's45.jpg', 800.00, ''),
(150, 'Jordan 1 Shadow Granite', 'jordan', 'Jordan 1 Shadow Granite continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's46.jpg', 831.00, ''),
(151, 'Jordan 1 Ember Thunder', 'jordan', 'Jordan 1 Ember Thunder continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's47.jpg', 706.00, ''),
(152, 'Jordan 1 Obsidian Shadow', 'jordan', 'Jordan 1 Obsidian Shadow continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's48.jpg', 888.00, ''),
(153, 'Jordan 1 Storm Sapphire', 'jordan', 'Jordan 1 Storm Sapphire continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's49.jpg', 914.00, ''),
(154, 'Jordan 1 Sapphire Blaze', 'jordan', 'Jordan 1 Sapphire Blaze continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's50.jpg', 706.00, ''),
(155, 'Jordan 1 Ember Granite', 'jordan', 'Jordan 1 Ember Granite continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's51.jpg', 633.00, ''),
(156, 'Jordan 1 Thunder Crest', 'jordan', 'Jordan 1 Thunder Crest continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's52.jpg', 861.00, ''),
(157, 'Jordan 1 Obsidian Ridge', 'jordan', 'Jordan 1 Obsidian Ridge continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's53.jpg', 504.00, ''),
(158, 'Jordan 1 Shadow Blaze', 'jordan', 'Jordan 1 Shadow Blaze continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's54.jpg', 738.00, ''),
(159, 'Jordan 1 Mystic blend', 'jordan', 'Jordan 1 Mystic blend continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's55.jpg', 281.00, ''),
(160, 'Jordan 1 Sapphire Crest', 'jordan', 'Jordan 1 Sapphire Crest continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's56.jpg', 888.00, ''),
(161, 'Jordan 1 Phantom Granite', 'jordan', 'Jordan 1 Phantom Granite continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's57.jpg', 800.00, ''),
(162, 'Jordan 1 Horizon Ember', 'jordan', 'Jordan 1 Horizon Ember continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's58.jpg', 334.00, ''),
(163, 'Jordan 1 Crimson Sapphire', 'jordan', 'Jordan 1 Crimson Sapphire continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated', 's59.jpg', 970.00, ''),
(164, 'Jordan 1 relevent yellow', 'jordan', 'Jordan 1 relevent yellow continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's60.jpg', 148.00, ''),
(165, 'Jordan 1 Thunder Granite', 'jordan', 'Jordan 1 Thunder Granite continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's61.jpg', 434.00, ''),
(166, 'Jordan 1 Obsidian Flame', 'jordan', 'Jordan 1 Obsidian Flame continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's62.jpg', 724.00, ''),
(167, 'Jordan 1 Phantom Crest', 'jordan', 'Jordan 1 Phantom Crest continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's63.jpg', 417.00, ''),
(168, 'Jordan 1 Mystic Granite', 'jordan', 'Jordan 1 Mystic Granite continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's64.jpg', 716.00, ''),
(169, 'Jordan 1 Ember Shadow', 'jordan', 'Jordan 1 Ember Shadow continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's65.jpg', 428.00, ''),
(170, 'Jordan 1 Horizon Crest', 'jordan', 'Jordan 1 Horizon Crest continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's66.jpg', 793.00, ''),
(171, 'Jordan 1 Crimson Blaze', 'jordan', 'Jordan 1 Crimson Blaze continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's67.jpg', 780.00, ''),
(172, 'Jordan 1 Sapphire Jet', 'jordan', 'Jordan 1 Sapphire Jet continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's68.jpg', 523.00, '');
INSERT INTO `products` (`product_id`, `product_name`, `product_category`, `product_description`, `product_image`, `product_price`, `product_color`) VALUES
(173, 'Jordan 1 Thunder Fire', 'jordan', 'Jordan 1 Thunder Fire continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's69.jpg', 174.00, ''),
(174, 'Jordan 1 Obsidian Smoke', 'jordan', 'Jordan 1 Obsidian Smoke continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's70.jpg', 103.00, ''),
(175, 'Jordan 1 Storm Ember', 'jordan', 'Jordan 1 Storm Ember continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's71.jpg', 794.00, ''),
(176, 'Jordan 1 Phantom Drift', 'jordan', 'Jordan 1 Phantom Drift continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's72.jpg', 859.00, ''),
(177, 'Jordan 1 Mystic Shadow', 'jordan', 'Jordan 1 Mystic Shadow continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's73.jpg', 916.00, ''),
(178, 'Jordan 1 Thunder Stone', 'jordan', 'Jordan 1 Thunder Stone continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's74.jpg', 105.00, ''),
(179, 'Jordan 1 Crimson Jet', 'jordan', 'Jordan 1 Crimson Jet continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's75.jpg', 374.00, ''),
(180, 'Jordan 1 Sapphire Granite', 'jordan', 'Jordan 1 Sapphire Granite continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated', 's76.png', 556.00, ''),
(181, 'Jordan 1 Obsidian Smoke', 'jordan', 'Jordan 1 Obsidian Smoke continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's77.png', 661.00, ''),
(182, 'Jordan 1 Storm Ember', 'jordan', 'Jordan 1 Storm Ember continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's17.png', 635.00, ''),
(183, 'Jordan 1 Phantom Drift', 'jordan', 'Jordan 1 Phantom Drift continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's79.png', 193.00, ''),
(184, 'Jordan 1 Thunder Gold', 'jordan', 'Jordan 1 Thunder Gold continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's80.png', 762.00, ''),
(185, 'Jordan 1 Saphire Stone', 'jordan', 'Jordan 1 Saphire Stone continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's81.png', 432.00, ''),
(186, 'Jordan 1 Crimson Shadow', 'jordan', 'Jordan 1 Crimson Shadow continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's82.png', 672.00, ''),
(187, 'Jordan 1 Eclipse white', 'jordan', 'Jordan 1 Eclipse white continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's83.png', 166.00, ''),
(188, 'Jordan 1 Granite Beige', 'jordan', 'Jordan 1 Granite Beige continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's84.png', 514.00, ''),
(189, 'Jordan 1 Blaze Sapphire', 'jordan', 'Jordan 1 Blaze Sapphire continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's85.png', 171.00, ''),
(190, 'Jordan 1 wonder brown', 'jordan', 'Jordan 1 wonder brown continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's86.png', 114.00, ''),
(191, 'Jordan 1 Ember Stone', 'jordan', 'Jordan 1 Ember Stone continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's87.png', 858.00, ''),
(192, 'Jordan 1 Thunder Ember', 'jordan', 'Jordan 1 Thunder Ember continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated.', 's88.png', 248.00, ''),
(193, 'air force 1 blaze', '1', 'air force 1 blaze continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated toe box', 'f1.png', 304.00, 'faef'),
(194, 'air force 1 granite ', '1', 'air force 1 granite continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated toe ', 'f2.png', 527.00, 'er'),
(195, 'air force 1 echo', '1', 'air force 1 echo continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated toe box\r', 'f3.png', 722.00, 'af'),
(196, 'air force 1 level', '1', 'air force 1 level continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated toe box', 'f4.png', 132.00, 'wd'),
(197, 'air force 1 obsidian ', '1', 'air force 1 obsidian continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated toe ', 'f5.png', 193.00, 'qfd'),
(198, 'air force 1 glow', '1', 'air force 1 glow continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated toe box\r', 'f6.png', 471.00, 'qd'),
(199, 'air force 1 consec', '1', 'air force 1 consec continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated toe ', 'f7.png', 774.00, 'fe'),
(200, 'air force 1 blaze', '1', 'air force 1 blaze continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated toe box', 'f8.png', 559.00, 'af'),
(201, 'air force 1 horizon ', '1', 'air force 1 horizon continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated toe ', 'f9.png', 374.00, 'w'),
(202, 'air force 1 phantom', '1', 'air force 1 phantom continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated toe ', 'f10.png', 994.00, 'qwd'),
(203, 'air force 1 crimson', '1', 'air force 1 crimson continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated toe ', 'f11.png', 146.00, 'dq'),
(204, 'air force 1 granite', '1', 'air force 1 granite continues to reign supreme as a symbol of iconic streetwear and sports fashion. Renowned for its clean lines and versatile design, this classic sneaker features a durable leather upper, cushioned midsole, and signature perforated toe ', 'f12.png', 351.00, 'ac');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_number` varchar(12) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `user_password` varchar(100) NOT NULL,
  `status` varchar(20) DEFAULT 'inactive',
  `login_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_number`, `user_email`, `user_password`, `status`, `login_time`) VALUES
(5, 'dhiraj', '2147483647', 'dhiraj@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'inactive', '2024-10-04 08:53:45'),
(7, 'kunal', '9106104130', 'kunal@gmaill.com', 'e10adc3949ba59abbe56e057f20f883e', 'active', '2024-10-04 05:56:20'),
(8, 'jack', '9106104130', 'jack8989.op@yahoo.com', 'e10adc3949ba59abbe56e057f20f883e', 'active', '2024-10-05 00:21:56'),
(9, 'jack', '9106104130', 'User@gmail.com', '448ddd517d3abb70045aea6929f02367', 'active', '2025-02-13 13:14:37'),
(10, 'dhiraj', '9106104130', 'dhirajpatil72826@gmail.com', '29d93d737018892db286f6636edf0d46', 'active', '2025-03-27 13:54:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `UX_Constraint` (`user_email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=205;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
