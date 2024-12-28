-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 24, 2025 at 08:47 AM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `eco_forces`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
CREATE TABLE IF NOT EXISTS `cart_items` (
  `cartitem_id` int NOT NULL AUTO_INCREMENT,
  `cart_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`cartitem_id`),
  KEY `cart_id` (`cart_id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`cartitem_id`, `cart_id`, `product_id`, `quantity`, `created_at`) VALUES
(1, 1, 1, 1, '2025-03-03 17:32:16'),
(2, 1, 3, 1, '2025-03-03 17:35:27'),
(3, 2, 2, 1, '2025-03-03 18:01:36'),
(4, 9, 3, 1, '2025-03-03 18:05:54'),
(5, 10, 4, 1, '2025-03-03 18:06:18'),
(6, 11, 5, 1, '2025-03-03 18:06:40'),
(7, 12, 1, 1, '2025-03-03 18:07:32'),
(9, 14, 11, 1, '2025-03-03 18:11:40'),
(12, 16, 13, 1, '2025-03-04 14:03:49'),
(13, 18, 0, 1, '2025-03-19 16:06:47'),
(17, 18, 33, 1, '2025-03-22 18:50:40'),
(15, 3, 21, 1, '2025-03-20 20:22:00'),
(18, 21, 42, 1, '2025-03-23 20:51:19');

-- --------------------------------------------------------

--
-- Table structure for table `ecopickup`
--

DROP TABLE IF EXISTS `ecopickup`;
CREATE TABLE IF NOT EXISTS `ecopickup` (
  `pickup_id` int NOT NULL AUTO_INCREMENT,
  `pickup_location` varchar(255) DEFAULT NULL,
  `pickup_date` date DEFAULT NULL,
  `pickup_time` time DEFAULT NULL,
  PRIMARY KEY (`pickup_id`)
) ENGINE=MyISAM AUTO_INCREMENT=97 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ecopickup`
--

INSERT INTO `ecopickup` (`pickup_id`, `pickup_location`, `pickup_date`, `pickup_time`) VALUES
(46, 'Kota Kinabalu - Tanjung Aru', '2025-04-04', '15:00:00'),
(45, 'Melaka - Jonker Street', '2025-04-04', '14:00:00'),
(44, 'Johor Bahru - Danga Bay', '2025-04-04', '13:00:00'),
(43, 'Penang - Gurney Drive', '2025-04-04', '12:00:00'),
(42, 'Kuala Lumpur - Central Market', '2025-04-04', '11:00:00'),
(41, 'Kota Kinabalu - Tanjung Aru', '2025-04-03', '14:00:00'),
(40, 'Melaka - Jonker Street', '2025-04-03', '13:00:00'),
(39, 'Johor Bahru - Danga Bay', '2025-04-03', '12:00:00'),
(38, 'Penang - Gurney Drive', '2025-04-03', '11:00:00'),
(37, 'Kuala Lumpur - Central Market', '2025-04-03', '10:00:00'),
(36, 'Kota Kinabalu - Tanjung Aru', '2025-04-02', '13:30:00'),
(35, 'Melaka - Jonker Street', '2025-04-02', '12:30:00'),
(34, 'Johor Bahru - Danga Bay', '2025-04-02', '11:30:00'),
(33, 'Penang - Gurney Drive', '2025-04-02', '10:30:00'),
(32, 'Kuala Lumpur - Central Market', '2025-04-02', '09:30:00'),
(31, 'Kota Kinabalu - Tanjung Aru', '2025-04-01', '13:00:00'),
(30, 'Melaka - Jonker Street', '2025-04-01', '12:00:00'),
(29, 'Johor Bahru - Danga Bay', '2025-04-01', '11:00:00'),
(28, 'Penang - Gurney Drive', '2025-04-01', '10:00:00'),
(27, 'Kuala Lumpur - Central Market', '2025-04-01', '09:00:00'),
(47, 'Kuala Lumpur - Central Market', '2025-05-01', '09:00:00'),
(48, 'Penang - Gurney Drive', '2025-05-01', '10:00:00'),
(49, 'Johor Bahru - Danga Bay', '2025-05-01', '11:00:00'),
(50, 'Melaka - Jonker Street', '2025-05-01', '12:00:00'),
(51, 'Kota Kinabalu - Tanjung Aru', '2025-05-01', '13:00:00'),
(52, 'Kuala Lumpur - Central Market', '2025-05-02', '09:30:00'),
(53, 'Penang - Gurney Drive', '2025-05-02', '10:30:00'),
(54, 'Johor Bahru - Danga Bay', '2025-05-02', '11:30:00'),
(55, 'Melaka - Jonker Street', '2025-05-02', '12:30:00'),
(56, 'Kota Kinabalu - Tanjung Aru', '2025-05-02', '13:30:00'),
(57, 'Kuala Lumpur - Central Market', '2025-05-03', '10:00:00'),
(58, 'Penang - Gurney Drive', '2025-05-03', '11:00:00'),
(59, 'Johor Bahru - Danga Bay', '2025-05-03', '12:00:00'),
(60, 'Melaka - Jonker Street', '2025-05-03', '13:00:00'),
(61, 'Kota Kinabalu - Tanjung Aru', '2025-05-03', '14:00:00'),
(62, 'Kuala Lumpur - Central Market', '2025-05-04', '11:00:00'),
(63, 'Penang - Gurney Drive', '2025-05-04', '12:00:00'),
(64, 'Johor Bahru - Danga Bay', '2025-05-04', '13:00:00'),
(65, 'Melaka - Jonker Street', '2025-05-04', '14:00:00'),
(66, 'Kota Kinabalu - Tanjung Aru', '2025-05-04', '15:00:00'),
(67, 'Kuala Lumpur - Central Market', '2025-06-01', '09:00:00'),
(68, 'Penang - Gurney Drive', '2025-06-01', '10:00:00'),
(69, 'Johor Bahru - Danga Bay', '2025-06-01', '11:00:00'),
(70, 'Melaka - Jonker Street', '2025-06-01', '12:00:00'),
(71, 'Kota Kinabalu - Tanjung Aru', '2025-06-01', '13:00:00'),
(72, 'Kuala Lumpur - Central Market', '2025-06-02', '09:30:00'),
(73, 'Penang - Gurney Drive', '2025-06-02', '10:30:00'),
(74, 'Johor Bahru - Danga Bay', '2025-06-02', '11:30:00'),
(75, 'Melaka - Jonker Street', '2025-06-02', '12:30:00'),
(76, 'Kota Kinabalu - Tanjung Aru', '2025-06-02', '13:30:00'),
(77, 'Kuala Lumpur - Central Market', '2025-06-03', '10:00:00'),
(78, 'Penang - Gurney Drive', '2025-06-03', '11:00:00'),
(79, 'Johor Bahru - Danga Bay', '2025-06-03', '12:00:00'),
(80, 'Melaka - Jonker Street', '2025-06-03', '13:00:00'),
(81, 'Kota Kinabalu - Tanjung Aru', '2025-06-03', '14:00:00'),
(82, 'Kuala Lumpur - Central Market', '2025-06-04', '11:00:00'),
(83, 'Penang - Gurney Drive', '2025-06-04', '12:00:00'),
(84, 'Johor Bahru - Danga Bay', '2025-06-04', '13:00:00'),
(85, 'Melaka - Jonker Street', '2025-06-04', '14:00:00'),
(86, 'Kota Kinabalu - Tanjung Aru', '2025-06-04', '15:00:00'),
(87, 'Kuala Lumpur - Central Market', '2025-07-01', '09:00:00'),
(88, 'Penang - Gurney Drive', '2025-07-01', '10:00:00'),
(89, 'Johor Bahru - Danga Bay', '2025-07-01', '11:00:00'),
(90, 'Melaka - Jonker Street', '2025-07-01', '12:00:00'),
(91, 'Kota Kinabalu - Tanjung Aru', '2025-07-01', '13:00:00'),
(92, 'Kuala Lumpur - Central Market', '2025-07-02', '09:30:00'),
(93, 'Penang - Gurney Drive', '2025-07-02', '10:30:00'),
(94, 'Johor Bahru - Danga Bay', '2025-07-02', '11:30:00'),
(95, 'Melaka - Jonker Street', '2025-07-02', '12:30:00'),
(96, 'Kota Kinabalu - Tanjung Aru', '2025-07-02', '13:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `forum_comment`
--

DROP TABLE IF EXISTS `forum_comment`;
CREATE TABLE IF NOT EXISTS `forum_comment` (
  `comment_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `post_id` int DEFAULT NULL,
  `content` text NOT NULL,
  `time_stamp` datetime DEFAULT CURRENT_TIMESTAMP,
  `comment_reply` text,
  PRIMARY KEY (`comment_id`),
  KEY `user_id` (`user_id`),
  KEY `post_id` (`post_id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `forum_comment`
--

INSERT INTO `forum_comment` (`comment_id`, `user_id`, `post_id`, `content`, `time_stamp`, `comment_reply`) VALUES
(4, 11, 6, 'xsz', '2025-03-19 18:32:53', '3'),
(3, 11, 6, 'd', '2025-03-19 18:30:29', NULL),
(5, 1, 6, 'i hate this', '2025-03-19 22:02:43', NULL),
(6, 1, 8, 'Ok', '2025-03-20 22:19:07', NULL),
(7, 17, 10, 'We can have an Eco campaign to educate youngsters', '2025-03-24 15:21:49', NULL),
(8, 17, 9, 'i think a campaign will be good', '2025-03-24 15:23:07', NULL),
(9, 18, 10, 'Sosial Media Advertising', '2025-03-24 15:48:16', NULL),
(10, 18, 9, 'Sosial Media Advertising', '2025-03-24 15:48:29', NULL),
(11, 19, 11, 'Use ecomart for ur bussiness. this is amazing', '2025-03-24 15:51:44', NULL),
(12, 20, 12, 'Yes think that would be insane', '2025-03-24 15:57:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `forum_post`
--

DROP TABLE IF EXISTS `forum_post`;
CREATE TABLE IF NOT EXISTS `forum_post` (
  `post_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `content` text NOT NULL,
  `title` varchar(100) NOT NULL,
  `likes` int NOT NULL,
  `time_stamp` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`post_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `forum_post`
--

INSERT INTO `forum_post` (`post_id`, `user_id`, `content`, `title`, `likes`, `time_stamp`) VALUES
(9, 11, 'Sustainability is something we should all be thinking about, but it doesn’t have to be overwhelming. Small changes in our daily lives, like reducing plastic use or planting more trees, can make a huge difference over time.\n\nWhat sustainable practices do you think our community could start adopting? How can we encourage everyone to get involved?', 'Promoting Sustainability: Small Changes, Big Impact', 4, '2025-03-24 14:52:02'),
(10, 11, 'Education is a cornerstone of any thriving community, but there’s always room for improvement. Whether it’s supporting local schools, tutoring programs, or creating partnerships with educational organizations, we can all contribute.\n\nHow can we strengthen education in our area, both for children and adults? Let’s brainstorm ways to support and uplift our local learners!', 'Enhancing Local Education: What Can We Do?', 5, '2025-03-24 14:53:08'),
(11, 18, 'Small businesses are the heart of any community, but they can often face unique challenges. Whether it’s helping spread the word, organizing events, or supporting local entrepreneurs, there’s a lot we can do to make sure our small businesses thrive.\n\nWhat are some creative ways we can support local businesses in our area? Share your ideas!', 'Supporting Small Businesses: How Can We Help?', 3, '2025-03-24 15:49:03'),
(12, 20, 'We all know that emergencies can happen at any time, and being prepared is key to keeping everyone safe. I’d like to know your thoughts on how we can improve our emergency preparedness plans as a community.\n\nWould it help to have more workshops on disaster preparedness, or perhaps an updated emergency contact directory for neighbors?', 'Strengthening Our Community’s Emergency Preparedness', 1, '2025-03-24 15:57:09');

-- --------------------------------------------------------

--
-- Table structure for table `green_programs`
--

DROP TABLE IF EXISTS `green_programs`;
CREATE TABLE IF NOT EXISTS `green_programs` (
  `program_id` int NOT NULL AUTO_INCREMENT,
  `program_name` varchar(255) NOT NULL,
  `program_media_path` varchar(255) DEFAULT NULL,
  `program_info` text,
  `program_xp` int DEFAULT '0',
  `program_datetime` datetime DEFAULT NULL,
  `program_location` varchar(255) DEFAULT NULL,
  `program_reward_code` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`program_id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `green_programs`
--

INSERT INTO `green_programs` (`program_id`, `program_name`, `program_media_path`, `program_info`, `program_xp`, `program_datetime`, `program_location`, `program_reward_code`) VALUES
(1, 'Tree Planting Drive', '../medias/greenprogram/tree_planting.jpg', 'Community event to plant 500 trees in the city.', 50, '2025-03-15 10:00:00', 'Central Park', 'TREEPLANT2025'),
(2, 'Beach Cleanup', '../medias/greenprogram/beach.jpg', 'Volunteers gather to clean the beach.', 40, '2025-04-05 08:30:00', 'Sunset Beach', 'BEACHCLEAN2025'),
(3, 'Recycling Workshop', '../medias/greenprogram/recycling_workshop.jpg', 'Educational session on recycling best practices.', 30, '2025-04-20 14:00:00', 'Community Center', 'RECYCLE2025'),
(4, 'Urban Gardening Workshop', '../medias/greenprogram/urban_gardening.jpg', 'Learn how to grow your own vegetables in small urban spaces.', 35, '2025-05-10 09:00:00', 'City Community Hall', 'URBANGARDEN2025'),
(5, 'Forest Restoration Initiative', '../medias/greenprogram/forest_restoration.jpg', 'Help restore a degraded forest area by planting native trees.', 60, '2025-06-12 07:30:00', 'National Park', 'FORESTRESTORE2025'),
(6, 'Eco-Friendly Product Fair', '../medias/greenprogram/eco_fair.jpg', 'Discover and support local businesses offering sustainable products.', 30, '2025-07-05 12:00:00', 'Green Market Square', 'ECOFAIR2025'),
(7, 'Clean River Project', '../medias/greenprogram/clean_river.jpg', 'A river cleanup project to remove waste and pollutants.', 55, '2025-08-18 08:00:00', 'Blue River Park', 'CLEANRIVER2025'),
(8, 'Wildlife Conservation Talk', '../medias/greenprogram/wildlife_talk.jpg', 'Expert talk on wildlife protection and conservation.', 25, '2025-09-10 15:00:00', 'Eco Education Center', 'WILDLIFE2025'),
(9, 'Solar Energy Awareness Campaign', '../medias/greenprogram/solar_energy.jpg', 'Educational session on the benefits of solar power.', 30, '2025-10-05 10:30:00', 'Tech Innovation Hub', 'SOLAR2025'),
(10, 'Zero-Waste Lifestyle Seminar', '../medias/greenprogram/zero_waste.jpg', 'Learn practical ways to live a zero-waste lifestyle.', 40, '2025-11-22 14:00:00', 'Sustainable Living Center', 'ZEROWASTE2025'),
(11, 'Composting for Beginners', '../medias/greenprogram/composting.jpg', 'A hands-on workshop on how to compost organic waste at home.', 35, '2025-12-15 11:00:00', 'Organic Farm', 'COMPOST2025'),
(12, 'Electric Vehicles Showcase', '../medias/greenprogram/ev_showcase.jpg', 'A showcase of electric vehicles and sustainable transport options.', 20, '2026-01-08 16:00:00', 'Future Mobility Expo', 'EVSHOWCASE2026'),
(13, 'Green Home Design Workshop', '../medias/greenprogram/green_home.jpg', 'Discover eco-friendly home design and energy-efficient architecture.', 45, '2026-02-20 13:00:00', 'Sustainable Housing Expo', 'GREENHOME2026'),
(17, 'Cleaning Park ', '../medias/greenprogram/1742803726_1200px-Paper_towel.png', 'Please come and join us to to clean the National Park ', 100, '2025-03-27 16:08:00', 'Bukit Jalil ', 'BUKITJALIL!))');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `total_price` decimal(10,2) DEFAULT NULL,
  `delivery_address` varchar(255) DEFAULT NULL,
  `order_status` varchar(50) DEFAULT NULL,
  `cart_id` int DEFAULT NULL,
  PRIMARY KEY (`order_id`),
  KEY `user_id` (`user_id`),
  KEY `cart_id` (`cart_id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `order_date`, `total_price`, `delivery_address`, `order_status`, `cart_id`) VALUES
(1, 6, '2025-03-03 17:35:31', 42.00, NULL, 'pending', 1),
(2, 6, '2025-03-03 18:05:41', 21.00, 'dsadas', 'pending', 2),
(3, 6, '2025-03-03 18:05:45', 0.00, 'dsadas', 'pending', 8),
(4, 6, '2025-03-03 18:06:00', 21.00, 'qweq', 'pending', 9),
(5, 6, '2025-03-03 18:06:28', 32.00, 'fssa', 'pending', 10),
(6, 6, '2025-03-03 18:06:45', 21.00, 'wq', 'pending', 11),
(7, 6, '2025-03-03 18:07:39', 21.00, 'dsa', 'pending', 12),
(8, 7, '2025-03-03 18:20:24', 21.00, 'erwq', 'pending', 14),
(9, 12, '2025-03-04 14:07:04', 233322.00, 'hfdxwhdc', 'pending', 16),
(10, 1, '2025-03-20 20:22:06', 21.00, 'nilia', 'pending', 3),
(11, 11, '2025-03-22 18:51:04', 343.00, 'germany centralize camp', 'pending', 18);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
CREATE TABLE IF NOT EXISTS `product` (
  `product_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `product_media_path` varchar(255) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_description` varchar(100) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`product_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `user_id`, `product_media_path`, `product_name`, `product_description`, `category`, `price`, `status`) VALUES
(58, 20, '../medias/ecomart/1742802941_cloths.png', 'Vegan T-Shirt ', 'A vegan t-shirt is made from 100% plant-based or sustainable materials, such as organic cotton or he', 'electronics', 50.00, 'Available'),
(57, 19, '../medias/ecomart/1742802762_vegan_dog_collar.png', 'Vegan Dog Collar', '3 pcs ', 'others', 50.00, 'Available'),
(56, 18, '../medias/ecomart/1742802458_cleaning_products.png', 'Chemical Free Cleaning Spray & Detergent ', 'Chemical-free cleaning spray and detergent are eco-friendly alternatives made from natural ingredien', 'electronics', 20.00, 'Available'),
(55, 18, '../medias/ecomart/1742802359_bamboo_furnitur.png', 'Bamboo Furniture (Full Set)', 'Full set Bamboo Cofee Table', 'furniture', 90.00, 'Available'),
(52, 17, '../medias/ecomart/1742801441_waterbottle.png', 'Eco Water bottle', 'This is BPA Free', 'others', 21.00, 'Available'),
(53, 17, '../medias/ecomart/1742801515_1200px-Paper_towel.png', 'Paper Towel', '10 sets of paper towel ', 'electronics', 10.00, 'Available'),
(54, 17, '../medias/ecomart/1742801672_bamboo_toothbrush.png', 'Bamboo Tooth Brush', 'Bamboo toothbrush is an eco-friendly alternative to plastic, featuring a biodegradable bamboo handle', 'others', 19.99, 'Available'),
(50, 17, '../medias/ecomart/1742801121_bamboo_cutlery.png', 'Bamboo Cutlery ', 'This is copletely reusable\r\n', 'others', 10.00, 'Available'),
(51, 17, '../medias/ecomart/1742801310_bamboo_towel.png', 'Bamboo Towel ', 'Good for sensitive skin ', 'clothing', 20.00, 'Available'),
(48, 11, '../medias/ecomart/1742798382_Bamboo-hair-brush.png', 'Bamboo Brush ', 'Brand new brush, my daddy bought 2 so selling one ', 'others', 8.00, 'Available'),
(49, 11, '../medias/ecomart/1742798660_books.png', 'Books (12 pcs)', 'Entire collections of Engineering ', 'electronics', 50.00, 'Available'),
(47, 11, '../medias/ecomart/1742798295_keyboard.png', 'Keyboard', 'This is a brand new keyboard i only used it twice', 'electronics', 25.00, 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `shopping_cart`
--

DROP TABLE IF EXISTS `shopping_cart`;
CREATE TABLE IF NOT EXISTS `shopping_cart` (
  `cart_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `cart_status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`cart_id`),
  KEY `fk_shoppingcart_user` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `shopping_cart`
--

INSERT INTO `shopping_cart` (`cart_id`, `user_id`, `cart_status`) VALUES
(1, 6, 'completed'),
(2, 6, 'completed'),
(3, 1, 'completed'),
(4, 2, 'active'),
(5, 3, 'active'),
(6, 4, 'active'),
(7, 5, 'active'),
(8, 6, 'completed'),
(9, 6, 'completed'),
(10, 6, 'completed'),
(11, 6, 'completed'),
(12, 6, 'completed'),
(13, 6, 'active'),
(14, 7, 'completed'),
(15, 7, 'active'),
(16, 12, 'completed'),
(17, 12, 'active'),
(18, 11, 'completed'),
(19, 1, 'active'),
(20, 11, 'active'),
(21, 16, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `user_post_likes`
--

DROP TABLE IF EXISTS `user_post_likes`;
CREATE TABLE IF NOT EXISTS `user_post_likes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `post_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_post_unique` (`user_id`,`post_id`),
  KEY `fk_likes_post` (`post_id`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_post_likes`
--

INSERT INTO `user_post_likes` (`id`, `user_id`, `post_id`, `created_at`) VALUES
(2, 11, 6, '2025-03-19 10:25:06'),
(3, 1, 7, '2025-03-19 13:57:05'),
(4, 1, 6, '2025-03-19 14:02:34'),
(5, 1, 8, '2025-03-20 14:18:58'),
(7, 11, 9, '2025-03-24 06:52:39'),
(8, 11, 10, '2025-03-24 06:53:11'),
(10, 17, 10, '2025-03-24 07:21:59'),
(11, 18, 10, '2025-03-24 07:48:04'),
(12, 18, 9, '2025-03-24 07:48:31'),
(13, 18, 11, '2025-03-24 07:49:09'),
(14, 19, 11, '2025-03-24 07:50:33'),
(15, 19, 10, '2025-03-24 07:50:34'),
(16, 19, 9, '2025-03-24 07:50:34'),
(17, 20, 11, '2025-03-24 07:56:06'),
(18, 20, 10, '2025-03-24 07:56:07'),
(19, 20, 9, '2025-03-24 07:56:07'),
(20, 20, 12, '2025-03-24 07:57:16');

-- --------------------------------------------------------

--
-- Table structure for table `user_profile`
--

DROP TABLE IF EXISTS `user_profile`;
CREATE TABLE IF NOT EXISTS `user_profile` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` varchar(20) NOT NULL,
  `eco_xp` int DEFAULT '0',
  `profile_pic_path` varchar(255) DEFAULT NULL,
  `account_status` varchar(20) NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_profile`
--

INSERT INTO `user_profile` (`user_id`, `username`, `email`, `password`, `role`, `eco_xp`, `profile_pic_path`, `account_status`) VALUES
(1, 'admin', 'ecoforce0001@gmail.com', 'p@ssword123', 'admin', 1157, NULL, ''),
(11, 'Zhen Ping', 'e@mail.com', 'p@ssword123', '', 159, 'medias/profile_pic/11_1742729548.jpg', 'active'),
(13, 'Kuan', 'tes@gmail.com', 'p@ssword123', '', 0, NULL, ''),
(14, 'Cyntie', 'hello@gmail.com', 'p@ssword123', '', 0, NULL, ''),
(15, 'Rajen', 'rajenk211@yahoo.com', 'p@ssword123', '', 0, 'medias/profile_pic/15_1742803318.png', ''),
(17, 'Muhlis', 'muhlis@gmail.com', 'p@ssword123', 'user', 0, 'medias/profile_pic/17_1742801882.png', 'active'),
(18, 'XinMIn', 'xinmin@gmail.com', 'p@ssword123p@ssword123', 'user', 0, NULL, 'active'),
(19, 'Serena', 'serena@gmail.com', 'p@ssword123', 'user', 0, NULL, 'active'),
(20, 'Sangeerthanaa', 'sangee@gmail.com', 'P@ssword123', 'user', 0, NULL, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `user_program_participation`
--

DROP TABLE IF EXISTS `user_program_participation`;
CREATE TABLE IF NOT EXISTS `user_program_participation` (
  `user_id` int NOT NULL,
  `program_id` int NOT NULL,
  PRIMARY KEY (`user_id`,`program_id`),
  KEY `program_id` (`program_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_program_participation`
--

INSERT INTO `user_program_participation` (`user_id`, `program_id`) VALUES
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 10),
(7, 1),
(7, 4),
(11, 2),
(11, 3),
(11, 8),
(11, 9),
(12, 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
Update on 2024-12-02 00:27:22
Update on 2024-12-27 11:56:29
Update on 2024-12-28 14:50:06
