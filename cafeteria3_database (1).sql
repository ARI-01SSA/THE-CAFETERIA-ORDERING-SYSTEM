-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 31, 2026 at 04:29 AM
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
-- Database: `cafeteria3_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `cafeteria_status`
--

CREATE TABLE `cafeteria_status` (
  `status_id` int(11) NOT NULL,
  `cafestatus` enum('OPEN','CLOSED') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cafeteria_status`
--

INSERT INTO `cafeteria_status` (`status_id`, `cafestatus`) VALUES
(1, 'OPEN');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`cart_id`, `user_id`, `is_active`, `created_at`) VALUES
(1, 2, 1, '2026-01-28 13:26:42'),
(2, 2, 1, '2026-02-06 16:16:11'),
(3, 2, 1, '2026-02-07 07:12:58'),
(4, 2, 1, '2026-02-07 07:14:12'),
(5, 2, 1, '2026-02-12 12:15:38'),
(6, 2, 1, '2026-02-12 12:16:02'),
(7, 2, 1, '2026-02-18 15:16:37'),
(8, 2, 1, '2026-02-19 09:11:02'),
(9, 2, 1, '2026-02-19 09:13:15'),
(10, 2, 1, '2026-02-19 09:34:07'),
(11, 2, 1, '2026-02-19 09:35:05'),
(12, 2, 1, '2026-02-19 09:36:41'),
(13, 2, 1, '2026-02-19 15:26:39'),
(15, 2, 1, '2026-02-19 15:28:07'),
(16, 2, 1, '2026-02-19 15:43:26'),
(17, 2, 1, '2026-02-19 15:45:58'),
(18, 2, 1, '2026-02-19 17:30:38'),
(19, 2, 1, '2026-02-19 17:51:51'),
(20, 2, 1, '2026-02-20 01:39:41'),
(21, 2, 1, '2026-02-20 06:30:15'),
(22, 2, 1, '2026-02-20 06:39:38'),
(23, 2, 1, '2026-02-20 06:42:47'),
(24, 2, 1, '2026-02-20 06:47:13'),
(25, 2, 1, '2026-02-20 06:53:27'),
(26, 2, 1, '2026-02-20 06:57:13'),
(27, 2, 1, '2026-02-20 06:59:29'),
(28, 2, 1, '2026-02-20 07:04:48'),
(29, 2, 1, '2026-02-20 07:09:33'),
(30, 2, 1, '2026-02-20 08:07:19'),
(31, 2, 1, '2026-02-20 08:15:39'),
(32, 2, 1, '2026-02-20 08:22:56'),
(33, 2, 1, '2026-02-20 08:27:36'),
(34, 2, 1, '2026-02-21 16:17:47'),
(35, 2, 1, '2026-02-21 16:35:10'),
(36, 2, 1, '2026-02-22 10:17:47'),
(37, 2, 1, '2026-02-22 17:03:52'),
(38, 2, 1, '2026-02-22 18:18:34'),
(39, 2, 1, '2026-02-22 18:18:49'),
(40, 2, 1, '2026-02-22 18:19:27'),
(41, 2, 1, '2026-02-22 18:20:13'),
(42, 2, 1, '2026-02-22 18:20:25'),
(43, 2, 1, '2026-02-23 03:10:22'),
(44, 2, 1, '2026-02-23 03:26:41'),
(45, 2, 1, '2026-02-23 03:50:25'),
(46, 8, 1, '2026-02-23 04:02:12'),
(47, 2, 1, '2026-02-23 04:16:40'),
(48, 2, 1, '2026-02-23 04:24:21'),
(49, 2, 1, '2026-02-23 06:12:43'),
(50, 2, 1, '2026-02-23 06:30:14'),
(51, 2, 1, '2026-02-23 06:40:36'),
(52, 2, 1, '2026-02-23 07:25:51'),
(53, 2, 1, '2026-02-23 07:32:05'),
(54, 2, 1, '2026-02-23 07:46:51'),
(55, 2, 1, '2026-02-23 08:01:47'),
(56, 2, 1, '2026-02-23 08:30:03'),
(57, 2, 1, '2026-02-23 08:33:04'),
(58, 2, 1, '2026-02-23 09:33:06'),
(59, 8, 1, '2026-02-23 11:03:10'),
(60, 2, 1, '2026-02-23 14:37:38'),
(61, 8, 1, '2026-02-23 14:43:06'),
(62, 8, 1, '2026-02-23 15:51:24'),
(63, 8, 1, '2026-02-23 16:12:32'),
(64, 8, 1, '2026-02-23 16:14:24'),
(65, 9, 1, '2026-02-23 17:35:33'),
(66, 9, 1, '2026-02-23 17:37:37'),
(67, 9, 1, '2026-02-23 17:44:32'),
(68, 8, 1, '2026-02-24 13:22:51'),
(69, 8, 1, '2026-02-24 13:23:43'),
(70, 8, 1, '2026-02-24 15:19:52'),
(71, 8, 1, '2026-02-24 15:24:13'),
(72, 8, 1, '2026-02-24 16:17:45'),
(73, 8, 1, '2026-02-24 16:17:56'),
(74, 8, 1, '2026-02-24 16:40:29'),
(75, 8, 1, '2026-02-24 16:40:59'),
(76, 8, 1, '2026-02-24 16:45:04'),
(77, 8, 1, '2026-02-24 16:45:42'),
(78, 8, 1, '2026-02-24 16:46:53'),
(79, 8, 1, '2026-02-26 02:24:03'),
(80, 8, 1, '2026-02-28 09:59:20'),
(81, 2, 1, '2026-03-05 07:21:57'),
(82, 2, 1, '2026-03-05 07:34:05'),
(83, 2, 1, '2026-03-05 07:35:19'),
(84, 8, 1, '2026-03-10 15:53:31'),
(85, 8, 1, '2026-03-10 15:54:40'),
(86, 8, 1, '2026-03-10 16:07:35'),
(87, 8, 1, '2026-03-10 16:08:39'),
(88, 8, 1, '2026-03-10 16:24:16'),
(89, 8, 1, '2026-03-10 16:24:47'),
(90, 8, 1, '2026-03-10 16:26:37'),
(91, 8, 1, '2026-03-10 16:42:12'),
(92, 8, 1, '2026-03-10 16:44:35'),
(93, 8, 1, '2026-03-10 16:53:58'),
(94, 8, 1, '2026-03-10 16:55:00'),
(95, 8, 1, '2026-03-10 16:56:33'),
(96, 2, 1, '2026-03-10 16:58:11'),
(97, 2, 1, '2026-03-10 16:58:36'),
(98, 2, 1, '2026-03-10 16:58:57'),
(99, 2, 1, '2026-03-10 17:03:34'),
(100, 2, 1, '2026-03-10 17:07:45'),
(101, 2, 1, '2026-03-10 17:09:43'),
(102, 2, 1, '2026-03-10 17:24:45'),
(103, 2, 1, '2026-03-10 17:25:39'),
(104, 8, 1, '2026-03-10 17:44:12'),
(105, 8, 1, '2026-03-10 17:44:42'),
(106, 8, 1, '2026-03-10 17:47:52'),
(107, 8, 1, '2026-03-10 17:55:22'),
(108, 8, 1, '2026-03-10 17:58:08'),
(109, 8, 1, '2026-03-10 18:06:07'),
(110, 8, 1, '2026-03-10 18:08:26'),
(111, 8, 1, '2026-03-10 18:16:31'),
(112, 8, 1, '2026-03-10 18:17:47'),
(113, 8, 1, '2026-03-10 18:23:18'),
(114, 2, 1, '2026-03-11 05:05:40'),
(115, 2, 1, '2026-03-11 05:06:18'),
(116, 2, 1, '2026-03-11 06:22:37'),
(117, 2, 1, '2026-03-11 06:30:09'),
(118, 2, 1, '2026-03-11 06:30:32'),
(119, 2, 1, '2026-03-11 08:23:20'),
(120, 2, 1, '2026-03-11 08:24:36'),
(121, 2, 1, '2026-03-11 08:26:00'),
(122, 2, 1, '2026-03-11 08:35:15'),
(123, 2, 1, '2026-03-11 08:46:08'),
(124, 2, 1, '2026-03-11 08:47:06'),
(125, 2, 1, '2026-03-11 08:54:45'),
(126, 2, 1, '2026-03-11 08:57:05'),
(127, 2, 1, '2026-03-11 09:01:08'),
(128, 2, 1, '2026-03-11 09:02:33'),
(129, 2, 1, '2026-03-11 09:04:31'),
(130, 2, 1, '2026-03-11 09:13:17'),
(131, 2, 1, '2026-03-11 09:16:32'),
(132, 2, 1, '2026-03-11 09:17:21'),
(133, 12, 1, '2026-03-12 06:21:55'),
(134, 12, 1, '2026-03-12 06:22:33'),
(135, 13, 1, '2026-03-29 18:44:26'),
(136, 13, 1, '2026-03-29 18:46:24'),
(137, 2, 1, '2026-03-29 18:48:04'),
(138, 13, 1, '2026-03-30 11:54:29'),
(139, 13, 1, '2026-03-30 11:56:14'),
(140, 12, 1, '2026-03-30 11:56:56'),
(141, 12, 1, '2026-03-30 12:00:39'),
(142, 8, 1, '2026-03-31 00:06:07'),
(143, 8, 1, '2026-03-31 00:06:44'),
(144, 8, 1, '2026-03-31 00:07:37'),
(145, 8, 1, '2026-03-31 00:07:57'),
(146, 8, 1, '2026-03-31 00:27:23'),
(147, 13, 1, '2026-03-31 00:32:36'),
(148, 8, 1, '2026-03-31 01:14:17'),
(149, 8, 1, '2026-03-31 01:14:33');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_item_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `price_at_time` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`cart_item_id`, `cart_id`, `item_id`, `quantity`, `price_at_time`) VALUES
(172, 119, 22, 1, 6.00),
(173, 120, 20, 1, 5.00),
(174, 121, 21, 1, 1.50),
(175, 121, 22, 1, 6.00),
(176, 122, 20, 1, 5.00),
(177, 123, 22, 1, 6.00),
(178, 124, 17, 1, 3.00),
(179, 124, 22, 1, 6.00),
(180, 124, 21, 1, 1.50),
(181, 124, 20, 1, 5.00),
(182, 125, 19, 1, 1.00),
(183, 125, 12, 1, 4.00),
(184, 125, 13, 1, 2.00),
(185, 125, 17, 1, 3.00),
(186, 126, 16, 1, 3.00),
(187, 126, 17, 2, 3.00),
(188, 127, 21, 1, 1.50),
(189, 127, 20, 1, 5.00),
(190, 128, 16, 1, 3.00),
(192, 128, 22, 1, 6.00),
(193, 129, 16, 1, 3.00),
(194, 129, 12, 1, 4.00),
(195, 129, 20, 1, 5.00),
(196, 130, 21, 2, 1.50),
(197, 130, 22, 1, 6.00),
(198, 131, 12, 3, 4.00),
(200, 131, 16, 2, 3.00),
(201, 131, 22, 2, 6.00),
(202, 132, 22, 1, 6.00),
(203, 133, 21, 1, 1.50),
(204, 134, 20, 1, 5.00),
(205, 135, 20, 1, 5.00),
(206, 136, 19, 1, 1.00),
(207, 137, 19, 1, 1.00),
(208, 138, 22, 1, 6.00),
(209, 138, 23, 2, 20.00),
(210, 138, 19, 1, 1.00),
(211, 139, 23, 1, 20.00),
(212, 140, 23, 1, 20.00),
(213, 140, 22, 1, 6.00),
(214, 141, 22, 1, 6.00),
(215, 142, 18, 1, 0.50),
(216, 143, 22, 1, 6.00),
(217, 144, 23, 1, 20.00),
(218, 144, 26, 1, 3.00),
(219, 145, 23, 1, 20.00),
(220, 145, 26, 1, 3.00),
(221, 146, 19, 1, 1.00),
(222, 147, 18, 1, 0.50),
(223, 147, 20, 1, 5.00),
(224, 147, 26, 1, 3.00),
(225, 148, 26, 2, 3.00),
(226, 148, 20, 1, 5.00),
(227, 148, 19, 1, 1.00),
(228, 149, 23, 1, 20.00);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`) VALUES
(10, 'Rice'),
(11, 'Chicken'),
(12, 'Egg'),
(13, 'Vegetables'),
(14, 'Drinks'),
(15, 'Fish'),
(16, 'Set');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `item_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('available','unavailable') DEFAULT 'available',
  `type` enum('a_la_carte','add_on') DEFAULT 'a_la_carte',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`item_id`, `name`, `description`, `price`, `category_id`, `image`, `status`, `type`, `created_at`) VALUES
(12, 'Ayam Masak Lemak Cili Api', 'Taste: Rich and creamy coconut gravy with a mild, comforting spice. It\'s smooth, slightly yellow from turmeric, and packed with aromatic flavours.\r\nBest for: Students who love creamy dishes, coconut lovers, or anyone wanting a milder alternative to spicy curries.', 4.00, 11, '1773215811_Ayam-Masak-Lemak-Cili.jpg', 'unavailable', 'a_la_carte', '2026-03-11 07:56:51'),
(13, 'Nasi Putih', 'Taste: Warm, fragrant steamed rice. Light and fluffy texture that soaks up all the delicious gravy.\r\nBest for: Completing your meal. A must-have with any lauk (side dish).', 2.00, 10, '1773215938_nasi putih.jpg', 'available', 'a_la_carte', '2026-03-11 07:58:58'),
(14, 'Sirap', 'Taste: Sweet, floral, and brightly coloured. A classic rose-flavoured syrup mixed with ice-cold water for a refreshing treat.\r\nBest for: Anyone with a sweet tooth or looking for a nostalgic, brightly coloured drink to cool down.', 2.00, 14, '1773216081_SIRAP-AIS.png', 'available', 'a_la_carte', '2026-03-11 08:01:21'),
(15, 'Teh O Ais', 'Taste: Smooth and slightly robust black tea, poured over ice. Unsweetened, so you get the true tea flavour without the sugar.\r\nBest for: Students watching their sugar intake or anyone who prefers their tea plain and refreshing.', 2.00, 14, '1773216167_teh-o-icehot-1717664213304.jpg', 'available', 'a_la_carte', '2026-03-11 08:02:47'),
(16, 'Sayur Kailan Ikan Masin', 'Taste: Fresh kailan greens wok-tossed with crispy salted fish bits and garlic. Salty, savoury, and incredibly aromatic.\r\nBest for: Anyone who loves strong, savoury flavours or wants a tasty way to eat their veggies.', 3.00, 13, '1773216258_kailan ikan masin.jpg', 'available', 'a_la_carte', '2026-03-11 08:04:18'),
(17, 'Kari Ikan', 'Taste: Tender fish pieces in a fragrant, yellowish-red curry. Creamy coconut blends with spices and a hint of sourness for that classic Malaysian fish curry taste.\r\nBest for: Students who love curry with a tangy twist. Perfect with lots of rice to soak up the gravy.', 3.00, 15, '1773216390_kari ikan.jpg', 'available', 'a_la_carte', '2026-03-11 08:06:30'),
(18, 'Telur Goreng', 'Taste: Golden fried egg with crispy edges and a soft centre. Simple, savoury, and satisfying.\r\nBest for: Students who want to add more protein to their rice or noodle dishes.', 0.50, 12, '1773216464_telur goreng.jpg', 'available', 'a_la_carte', '2026-03-11 08:07:44'),
(19, 'Telur Dadar', 'Taste: Light and fluffy egg omelette, fried until golden. A savoury classic that goes with everything.\r\nBest for: Students looking for an affordable way to make their meal more filling.', 1.00, 12, '1773216525_telur dadar.jpg', 'available', 'a_la_carte', '2026-03-11 08:08:45'),
(20, 'Nasi Lemak Ayam', 'Taste: Fluffy coconut-infused rice paired with a sweet-spicy sambal, crunchy peanuts and anchovies, and a slice of egg. A perfect balance of flavours and textures.\r\nBest for: Students looking for a filling, all-in-one meal that\'s satisfying any time of day.', 5.00, 16, '1773216645_1771944785_c6f3fbcc7da3cca56372d5f5f28e1d83.jpg', 'available', 'a_la_carte', '2026-03-11 08:10:45'),
(21, 'Air Kosong (cold)', 'Cold water', 1.50, 14, '1773216734_cold water.jpg', 'unavailable', 'a_la_carte', '2026-03-11 08:12:14'),
(22, 'Nasi Kerabu', 'Taste: Fluffy blue-colored rice (naturally coloured with butterfly pea flower) served with a medley of fresh herbs, beansprouts, salted egg, fried coconut, and kerisik (toasted coconut). Comes with a side of spicy kerabu sambal and grilled or fried chicken.\r\nBest for: Students who want to try something unique and colourful, or anyone who loves fresh, herbaceous flavours with a spicy kick.', 6.00, 16, '1773216841_nasi kerabu.jpg', 'available', 'a_la_carte', '2026-03-11 08:14:01'),
(23, 'AYAM MASAK SAMBAL', '', 20.00, 12, '1774813567_Ayam-Masak-Lemak-Cili.jpg', 'available', 'a_la_carte', '2026-03-29 19:46:07'),
(26, 'PROMOTION- Ayam Paprik', 'it the promotion price for Ramadan Day.', 3.00, 11, '1774870976_ayam paprik.jpg', 'available', 'add_on', '2026-03-30 11:42:56');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `order_number` varchar(20) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_type` enum('dine_in','take_away') DEFAULT 'dine_in',
  `payment_method` enum('cash','online') DEFAULT 'cash',
  `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'failed',
  `order_status` enum('pending','preparing','ready','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `cart_id`, `order_number`, `total_amount`, `order_type`, `payment_method`, `payment_status`, `order_status`, `created_at`, `updated_at`) VALUES
(134, 2, 132, 'ORD202603113499', 6.00, 'dine_in', 'cash', 'paid', 'completed', '2026-03-11 09:17:21', '2026-03-30 23:21:04'),
(137, 13, 135, 'ORD202603297149', 5.00, 'dine_in', 'cash', 'pending', 'pending', '2026-03-29 18:44:26', NULL),
(138, 13, 136, 'ORD202603291593', 1.00, 'take_away', 'online', 'pending', 'pending', '2026-03-29 18:46:24', NULL),
(141, 13, 139, 'ORD202603303953', 20.00, 'dine_in', 'online', 'pending', 'pending', '2026-03-30 11:56:14', NULL),
(144, 8, 142, 'ORD202603319453', 0.50, 'dine_in', 'online', 'pending', 'cancelled', '2026-03-31 00:06:07', '2026-03-31 01:07:19'),
(145, 8, 143, 'ORD202603311308', 6.00, 'dine_in', 'online', 'paid', 'completed', '2026-03-31 00:06:44', '2026-03-31 01:07:38'),
(146, 8, 144, 'ORD202603313329', 23.00, 'dine_in', 'cash', 'pending', 'pending', '2026-03-31 00:07:37', NULL),
(147, 8, 145, 'ORD202603313575', 23.00, 'dine_in', 'online', 'paid', 'completed', '2026-03-31 00:07:57', '2026-03-31 00:57:56'),
(148, 8, 146, 'ORD202603314800', 1.00, 'dine_in', 'online', 'refunded', 'cancelled', '2026-03-31 00:27:23', '2026-03-31 00:57:01'),
(149, 13, 147, 'ORD202603317649', 8.50, 'dine_in', 'online', 'paid', 'completed', '2026-03-31 00:32:36', '2026-03-31 00:56:23'),
(150, 8, 148, 'ORD202603312009', 12.00, 'take_away', 'cash', 'paid', 'preparing', '2026-03-31 01:14:17', '2026-03-31 01:14:48'),
(151, 8, 149, 'ORD202603316313', 20.00, 'dine_in', 'cash', 'paid', 'completed', '2026-03-31 01:14:33', '2026-03-31 01:15:27');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `item_id` int(11) DEFAULT NULL,
  `item_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `type` enum('a_la_carte','add_on') NOT NULL DEFAULT 'a_la_carte'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `item_id`, `item_name`, `quantity`, `unit_price`, `total_price`, `type`) VALUES
(201, 134, 22, 'Nasi Kerabu', 1, 6.00, 6.00, 'a_la_carte'),
(204, 137, 20, 'Nasi Lemak Ayam', 1, 5.00, 5.00, 'a_la_carte'),
(205, 138, 19, 'Telur Dadar', 1, 1.00, 1.00, 'a_la_carte'),
(210, 141, 23, 'AYAM MASAK SAMBAL', 1, 20.00, 20.00, 'a_la_carte'),
(214, 144, 18, 'Telur Goreng', 1, 0.50, 0.50, 'a_la_carte'),
(215, 145, 22, 'Nasi Kerabu', 1, 6.00, 6.00, 'a_la_carte'),
(216, 146, 23, 'AYAM MASAK SAMBAL', 1, 20.00, 20.00, 'a_la_carte'),
(217, 146, 26, 'PROMOTION- Ayam Paprik', 1, 3.00, 3.00, 'add_on'),
(218, 147, 23, 'AYAM MASAK SAMBAL', 1, 20.00, 20.00, 'a_la_carte'),
(219, 147, 26, 'PROMOTION- Ayam Paprik', 1, 3.00, 3.00, 'add_on'),
(220, 148, 19, 'Telur Dadar', 1, 1.00, 1.00, 'a_la_carte'),
(221, 149, 18, 'Telur Goreng', 1, 0.50, 0.50, 'a_la_carte'),
(222, 149, 20, 'Nasi Lemak Ayam', 1, 5.00, 5.00, 'a_la_carte'),
(223, 149, 26, 'PROMOTION- Ayam Paprik', 1, 3.00, 3.00, 'add_on'),
(224, 150, 26, 'PROMOTION- Ayam Paprik', 2, 3.00, 6.00, 'add_on'),
(225, 150, 20, 'Nasi Lemak Ayam', 1, 5.00, 5.00, 'a_la_carte'),
(226, 150, 19, 'Telur Dadar', 1, 1.00, 1.00, 'a_la_carte'),
(227, 151, 23, 'AYAM MASAK SAMBAL', 1, 20.00, 20.00, 'a_la_carte');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_method` enum('cash','online') NOT NULL,
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `bill_code` varchar(100) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `order_id`, `user_id`, `payment_method`, `payment_status`, `amount`, `bill_code`, `transaction_id`, `created_at`) VALUES
(124, 134, 2, 'cash', 'paid', 6.00, NULL, NULL, '2026-03-11 09:17:21'),
(127, 137, 13, 'cash', 'pending', 5.00, NULL, NULL, '2026-03-29 18:44:26'),
(128, 138, 13, 'online', 'pending', 1.00, '8v2uf20t', NULL, '2026-03-29 18:46:24'),
(131, 141, 13, 'online', 'pending', 20.00, 'at5yvhkb', NULL, '2026-03-30 11:56:14'),
(134, 144, 8, 'online', 'pending', 0.50, NULL, NULL, '2026-03-31 00:06:07'),
(135, 145, 8, 'online', 'paid', 6.00, 'q0w16p2j', 'TP2603313695106309', '2026-03-31 00:06:44'),
(136, 146, 8, 'cash', 'pending', 23.00, NULL, NULL, '2026-03-31 00:07:37'),
(137, 147, 8, 'online', 'paid', 23.00, 'getg91ap', 'TP2603314395716942', '2026-03-31 00:07:57'),
(138, 148, 8, 'online', 'refunded', 1.00, 'bwnjuljw', 'TP2603312598373108', '2026-03-31 00:27:23'),
(139, 149, 13, 'online', 'paid', 8.50, '0hzcws9e', 'TP2603313736888196', '2026-03-31 00:32:36'),
(140, 150, 8, 'cash', 'paid', 12.00, NULL, NULL, '2026-03-31 01:14:17'),
(141, 151, 8, 'cash', 'paid', 20.00, NULL, NULL, '2026-03-31 01:14:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `role`, `phone`, `created_at`, `deleted`) VALUES
(1, 'admin', 'nskcatering4@gmail.com', 'nskcatering1234', 'admin', '1234567899', '2026-01-23 11:01:34', 0),
(2, 'arissa', 'arissa2626muzafar@gmail.com', '1234', 'customer', '0179407588', '2026-01-23 11:02:57', 0),
(8, 'yasmin', 'yasminmuzafar26@gmail.com', '1234', 'customer', '017-609 7186', '2026-02-23 04:01:43', 0),
(9, 'ICHA', 'nurarissa2626@gmail.com', '1234', 'customer', '017-940 7588', '2026-02-23 17:34:35', 1),
(12, 'mimi', 'onichanlevi484@gmail.com', '123456', 'customer', '011-278 84401', '2026-03-11 16:34:58', 1),
(13, 'Farisya', 'farisya.maryam@gmail.com', 'farisya1234', 'customer', '019-754 0294', '2026-03-29 18:18:16', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cafeteria_status`
--
ALTER TABLE `cafeteria_status`
  ADD PRIMARY KEY (`status_id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `idx_cart_user` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `fk_menu_category` (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `idx_order_user` (`user_id`),
  ADD KEY `idx_order_status` (`order_status`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `fk_payments_order` (`order_id`),
  ADD KEY `fk_payments_user` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=150;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=229;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=152;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=228;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=142;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`cart_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `menu_items` (`item_id`);

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_menu_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`cart_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `menu_items` (`item_id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_payments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
