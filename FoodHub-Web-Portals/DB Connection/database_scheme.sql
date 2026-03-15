-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 25, 2025 at 08:36 AM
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
-- Database: `food_ordering_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action_type` varchar(255) NOT NULL,
  `action_description` text DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `user_id`, `action_type`, `action_description`, `timestamp`) VALUES
(1, 7, 'Admin Management', 'Added new super admin \'Shlok Pal\' (Username: shlok-admin).', '2025-07-18 16:48:48'),
(2, 7, 'Restaurant Approval', 'Approved restaurant \'The Great Hot Pot\' (ID: 4).', '2025-07-18 16:58:16'),
(3, 7, 'Customer Management', 'Deactivated customer \'Dilip Dhakal\' (ID: 1).', '2025-07-18 16:59:06'),
(4, 84, 'Account Management', 'Updated personal profile information. A new profile image was uploaded.', '2025-07-18 17:09:48'),
(5, 7, 'Customer Management', 'Deactivated customer \'Dilip Dhakal\' (ID: 1).', '2025-07-18 17:37:37'),
(6, 7, 'Settings Management', 'Updated brand settings.', '2025-07-18 17:38:58'),
(7, 7, 'Settings Management', 'Updated brand settings.', '2025-07-18 17:39:10'),
(8, 7, 'Admin Management', 'Deactivated super admin \'Super Admin 1\' (ID: 4).', '2025-07-18 17:39:34'),
(9, 7, 'Restaurant Approval', 'Approved restaurant \'A Fast\' (ID: 2).', '2025-07-18 17:40:00'),
(10, 7, 'Settings Management', 'Updated brand settings. A new logo was uploaded.', '2025-07-20 04:51:32'),
(11, 7, 'Settings Management', 'Updated brand settings. A new logo was uploaded.', '2025-07-20 04:52:27'),
(12, 7, 'Settings Management', 'Updated brand settings. A new logo was uploaded.', '2025-07-20 04:53:06'),
(13, 7, 'Settings Management', 'Updated brand settings. A new logo was uploaded.', '2025-07-20 04:56:35'),
(14, 7, 'Settings Management', 'Updated brand settings.', '2025-07-20 04:57:31'),
(15, 1, 'password_change', 'Restaurant password changed successfully', '2025-07-27 07:09:18'),
(16, 1, 'password_change', 'Restaurant password changed successfully', '2025-07-27 09:38:09'),
(17, 1, 'password_change', 'Restaurant password changed successfully', '2025-07-27 09:48:50'),
(18, 1, 'password_change', 'Restaurant password changed successfully', '2025-07-27 09:58:54'),
(19, 1, 'password_change', 'Restaurant password changed successfully', '2025-07-27 10:06:39'),
(20, 1, 'password_change', 'Restaurant password changed successfully', '2025-07-30 17:48:37'),
(21, 1, 'password_change', 'Restaurant password changed successfully', '2025-07-30 17:55:13'),
(22, 1, 'password_change', 'Restaurant password changed successfully', '2025-07-30 17:58:04'),
(23, 1, 'password_change', 'Restaurant password changed successfully', '2025-07-30 17:59:05'),
(24, 7, 'Settings Management', 'Updated brand settings.', '2025-07-30 18:21:33'),
(25, 7, 'Settings Management', 'Updated brand settings.', '2025-07-30 18:21:41'),
(26, 7, 'Account Security', 'Changed account password.', '2025-07-30 18:24:41'),
(27, 7, 'Account Security', 'Changed account password.', '2025-07-30 18:24:58'),
(28, 7, 'Account Management', 'Updated personal profile information.', '2025-07-30 18:25:23'),
(29, 7, 'Account Management', 'Updated personal profile information.', '2025-07-30 18:25:36'),
(30, 7, 'Settings Management', 'Updated brand settings.', '2025-08-17 05:10:28'),
(31, 7, 'Settings Management', 'Updated brand settings.', '2025-08-17 05:11:34'),
(32, 7, 'Restaurant Approval', 'Approved restaurant \'test\' (ID: 5).', '2025-08-17 05:14:46'),
(33, 7, 'Admin Management', 'Added new super admin \'Bimal Bhandari\' (Username: bimalbhandari).', '2025-08-17 06:12:35'),
(34, 7, 'Admin Management', 'Added new super admin \'Deepak Bist\' (Username: deepakbist).', '2025-08-17 06:14:30'),
(35, 7, 'Restaurant Rejection', 'Rejected restaurant \'The Great Hot Pot\' (ID: 4).', '2025-08-17 07:15:10'),
(36, 7, 'Restaurant Management', 'Updated details for restaurant \'Deepak Sekuwa Corner\' (ID: 3).', '2025-08-17 07:31:48');

-- --------------------------------------------------------

--
-- Table structure for table `brand_settings`
--

CREATE TABLE `brand_settings` (
  `id` int(11) NOT NULL DEFAULT 1,
  `brand_name` varchar(100) NOT NULL,
  `brand_logo` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(20) NOT NULL,
  `contact_email` varchar(100) NOT NULL,
  `office_address` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brand_settings`
--

INSERT INTO `brand_settings` (`id`, `brand_name`, `brand_logo`, `contact_phone`, `contact_email`, `office_address`, `updated_at`) VALUES
(1, 'FoodHub', 'assets/images/logo.png', '+977-9805792502', 'info@mrtyson.me', 'Dhangadhi, kailai, Nepal', '2025-08-17 05:11:34');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `restaurant_id` int(11) DEFAULT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `restaurant_id`, `category_name`, `description`, `status`) VALUES
(1, 1, 'Chowmein', 'Stir-fried noodles with vegetables or meat, seasoned with soy sauce and spices.', 1),
(2, 1, 'Momos', 'Steamed or fried dumplings filled with vegetables or meat, served with spicy chutney.', 1),
(3, 1, 'Drinks', 'Assorted beverages including soft drinks, juice, and water.', 1),
(4, 1, 'Fried Rice', 'Rice stir-fried with vegetables, eggs, or meat and seasoned with soy sauce.', 1),
(6, 1, 'Burgers', 'Delicious grilled burgers with cheese and veggies.', 1),
(7, 1, 'Wraps', 'Stuffed flatbreads with chicken or veggies.', 1),
(8, 1, 'Fries', 'Crispy golden French fries.', 1),
(9, 1, 'Cold Drinks', 'Chilled soft drinks and juices.', 1),
(10, 1, 'Shakes', 'Thick milkshakes with chocolate, vanilla, and more.', 1),
(11, 1, 'Thukpa', 'Nepali-style noodle soup.', 1),
(12, 1, 'Set Meals', 'Combo meals with rice, curry, and sides.', 1),
(13, 1, 'Soups', 'Hot and spicy or creamy soups.', 1),
(14, 1, 'Ice Cream', 'Varieties of frozen desserts.', 1),
(15, 1, 'Sandwiches', 'Grilled and cold sandwiches.', 1),
(16, 2, 'Pizzas', 'Freshly baked pizzas with various toppings.', 1),
(17, 2, 'Pasta', 'Italian pasta with different sauces.', 1),
(18, 2, 'Starters', 'Appetizers like garlic bread and nuggets.', 1),
(19, 2, 'Desserts', 'Sweet treats including brownies and cakes.', 1),
(20, 2, 'Mocktails', 'Refreshing non-alcoholic beverages.', 1),
(21, 2, 'Hot Beverages', 'Tea, coffee, and hot chocolate.', 1),
(22, 2, 'Salads', 'Fresh and healthy salads.', 1),
(23, 2, 'Sizzlers', 'Grilled food served sizzling hot.', 1),
(24, 2, 'Combos', 'Meal combos with drinks and sides.', 1),
(25, 2, 'Biryani', 'Spiced rice dishes with meat or vegetables.', 1),
(26, 1, 'Pizzas', 'Freshly baked pizzas with various toppings.', 1),
(27, 1, 'Pasta', 'Italian pasta with different sauces.', 1),
(28, 1, 'Starters', 'Appetizers like garlic bread and nuggets.', 1),
(29, 1, 'Desserts', 'Sweet treats including brownies and cakes.', 1),
(30, 1, 'Mocktails', 'Refreshing non-alcoholic beverages.', 1),
(31, 1, 'Hot Beverages', 'Tea, coffee, and hot chocolate.', 1),
(32, 1, 'Salads', 'Fresh and healthy salads.', 1),
(33, 1, 'Sizzlers', 'Grilled food served sizzling hot.', 1),
(34, 1, 'Combos', 'Meal combos with drinks and sides.', 1),
(35, 1, 'Biryani', 'Spiced rice dishes with meat or vegetables.', 1),
(36, 2, 'Burgers', 'Delicious grilled burgers with cheese and veggies.', 1),
(37, 2, 'Wraps', 'Stuffed flatbreads with chicken or veggies.', 1),
(38, 2, 'Fries', 'Crispy golden French fries.', 1),
(39, 2, 'Cold Drinks', 'Chilled soft drinks and juices.', 1),
(40, 2, 'Shakes', 'Thick milkshakes with chocolate, vanilla, and more.', 1),
(41, 2, 'Thukpa', 'Nepali-style noodle soup.', 1),
(42, 2, 'Set Meals', 'Combo meals with rice, curry, and sides.', 1),
(43, 2, 'Soups', 'Hot and spicy or creamy soups.', 1),
(44, 2, 'Ice Cream', 'Varieties of frozen desserts.', 1),
(45, 2, 'Sandwiches', 'Grilled and cold sandwiches.', 1);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `joined_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `user_id`, `full_name`, `email`, `phone`, `address`, `status`, `joined_on`) VALUES
(1, 8, 'Dilip Kumar Dhakal', 'dilip@mrtyson.me', '9856471120', 'Sahid Gate, Chatakpur, Dhangadhi', 1, '2025-08-16 14:37:08'),
(2, 9, 'Hemant Joshi', 'hemant@mrtyson.me', '9897535678', 'Taranagar-5, Dhangadhi', 1, '2025-08-16 14:37:08'),
(3, 10, 'Jagadish Pandey', 'Pandey@mrtyson.me', '9876871200', 'Taranagar-5', 1, '2025-08-16 14:37:08'),
(4, 85, 'Sagar Mahara', 'sagar@mrtyson.me', '9812345678', 'Attariya', 1, '2025-08-16 14:37:08'),
(5, 105, 'Sujan Bista', 'sujan@example.com', '9801123456', 'Chauraha, Dhangadhi', 1, '2025-08-16 14:37:08'),
(6, 86, 'Sabin Chaudhary', 'sabin@example.com', '9801234567', 'Campus Road, Dhangadhi', 1, '2025-08-16 14:37:08'),
(7, 87, 'Pratik Joshi', 'pratik@example.com', '9802345678', 'Parkmode, Dhangadhi', 1, '2025-08-16 14:37:08'),
(8, 88, 'Aayush Thapa', 'aayush@example.com', '9803456789', 'Milan Chowk, Dhangadhi', 1, '2025-08-16 14:37:08'),
(9, 89, 'Santoshi Shahi', 'santoshi@example.com', '9804567890', 'LN Chowk, Dhangadhi', 1, '2025-08-16 14:37:08'),
(10, 90, 'Dikshya Rokaya', 'dikshya@example.com', '9805678901', 'Hasanpur, Dhangadhi', 1, '2025-08-16 14:37:08'),
(11, 91, 'Bibek Rawal', 'bibek@example.com', '9806789012', 'Airport Road, Dhangadhi', 1, '2025-08-16 14:37:08'),
(12, 92, 'Nirajan Shah', 'nirajan@example.com', '9807890123', 'Dhangadhi-3, Kailali', 1, '2025-08-16 14:37:08'),
(13, 93, 'Bishal Rana', 'bishal@example.com', '9808901234', 'Chandani Road, Dhangadhi', 1, '2025-08-16 14:37:08'),
(14, 94, 'Anisha Saud', 'anisha@example.com', '9809012345', 'Kampus Gate, Dhangadhi', 1, '2025-08-16 14:37:08'),
(15, 95, 'Binita Kunwar', 'binita@example.com', '9810123456', 'Masuriya, Kailali', 1, '2025-08-16 14:37:08'),
(16, 96, 'Sagarika Singh', 'sagarika@example.com', '9811234567', 'Tikapur Road, Dhangadhi', 1, '2025-08-16 14:37:08'),
(17, 97, 'Nikita Neupane', 'nikita@example.com', '9812345678', 'Godawari Chowk, Dhangadhi', 1, '2025-08-16 14:37:08'),
(18, 98, 'Manoj Chaudhary', 'manoj@example.com', '9813456789', 'Chauraha Line, Dhangadhi', 1, '2025-08-16 14:37:08'),
(19, 99, 'Sudip Khadka', 'sudip@example.com', '9814567890', 'Geta Medical Road, Kailali', 1, '2025-08-16 14:37:08'),
(20, 100, 'Rojina Bohora', 'rojina@example.com', '9815678901', 'Campus Line, Dhangadhi', 1, '2025-08-16 14:37:08'),
(21, 101, 'Manish Bhatta', 'manish@example.com', '9816789012', 'Hasanpur-2, Dhangadhi', 1, '2025-08-16 14:37:08'),
(22, 102, 'Sunil Rawat', 'sunil@example.com', '9817890123', 'Taranagar, Dhangadhi', 1, '2025-08-16 14:37:08'),
(23, 103, 'Rekha BK', 'rekha@example.com', '9818901234', 'Malakheti Road, Kailali', 1, '2025-08-16 14:37:08'),
(24, 104, 'Ramesh Panta', 'ramesh@example.com', '9819012345', 'Godawari Municipality, Kailali', 1, '2025-08-16 14:37:08'),
(25, 106, 'Hari Joshi', 'hari@mrtyson.me', '9800000001', 'Nepal', 1, '2025-08-16 14:37:08'),
(26, 107, 'Ganga Joshi', 'ganga@mrtyson.me', '9815543652', 'Dhangadhi', 1, '2025-08-16 14:37:08');

-- --------------------------------------------------------

--
-- Table structure for table `customer_notifications`
--

CREATE TABLE `customer_notifications` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_notifications`
--

INSERT INTO `customer_notifications` (`id`, `customer_id`, `order_id`, `title`, `message`, `is_read`, `created_at`) VALUES
(1, 25, 10, 'Order in Progress!', 'Your order #10 is now being prepared.', 0, '2025-08-14 13:14:20'),
(3, 25, 1, 'Your Order is on the Way!', 'Your order #1 is out for delivery.', 0, '2025-08-14 13:15:45'),
(4, 25, 10, 'Order Cancelled', 'You have cancelled your order #10.', 0, '2025-08-14 13:16:56'),
(6, 25, 22, 'Order Delivered!', 'You have marked order #22 as delivered.', 0, '2025-08-14 13:18:58'),
(7, 25, 13, 'Order in Progress!', 'Your order #13 is now being prepared.', 0, '2025-08-14 14:27:58'),
(8, 25, 23, 'Order in Progress!', 'Your order #23 is now being prepared.', 0, '2025-08-16 12:47:29'),
(9, 25, 23, 'Your Order is on the Way!', 'Your order #23 is out for delivery.', 0, '2025-08-16 12:48:36'),
(10, 25, 23, 'Order in Progress!', 'Your order #23 is now being prepared.', 0, '2025-08-16 12:50:13'),
(11, 25, 23, 'Order Cancelled', 'You have cancelled your order #23.', 0, '2025-08-16 12:54:38'),
(12, 25, 13, 'Your Order is on the Way!', 'Your order #13 is out for delivery.', 0, '2025-08-16 13:04:01'),
(13, 25, 13, 'Order Cancelled', 'Unfortunately, your order #13 has been cancelled. Reason: Failed to Delivery at Given Address', 0, '2025-08-16 13:11:48'),
(14, 25, 21, 'Your Order is on the Way!', 'Your order #21 is out for delivery.', 0, '2025-08-16 13:12:19'),
(15, 25, 10, 'Order in Progress!', 'Your order #10 is now being prepared.', 0, '2025-08-16 13:12:51'),
(16, 25, 21, 'Your Order is on the Way!', 'Your order #21 is out for delivery.', 1, '2025-08-16 13:18:41'),
(17, 25, 13, 'Order in Progress!', 'Your order #13 is now being prepared.', 0, '2025-08-16 13:19:22'),
(18, 25, 13, 'Your Order is on the Way!', 'Your order #13 is out for delivery.', 0, '2025-08-16 13:21:00'),
(19, 25, 22, 'Order in Progress!', 'Your order #22 is now being prepared.', 0, '2025-08-16 13:23:12'),
(20, 25, 13, 'Order in Progress!', 'Your order #13 is now being prepared.', 0, '2025-08-16 13:27:12'),
(21, 1, 19, 'Order in Progress!', 'Your order #19 is now being prepared.', 0, '2025-08-16 13:33:00'),
(22, 1, 19, 'Your Order is on the Way!', 'Your order #19 is out for delivery.', 0, '2025-08-16 13:33:45'),
(23, 25, 22, 'Your Order is on the Way!', 'Your order #22 is out for delivery.', 0, '2025-08-16 13:35:30'),
(24, 25, 13, 'Your Order is on the Way!', 'Your order #13 is out for delivery.', 0, '2025-08-16 13:37:26'),
(25, 1, 19, 'Order in Progress!', 'Your order #19 is now being prepared.', 0, '2025-08-16 13:38:51'),
(26, 25, 21, 'Order in Progress!', 'Your order #21 is now being prepared.', 0, '2025-08-16 13:40:01'),
(27, 25, 11, 'Order in Progress!', 'Your order #11 is now being prepared.', 0, '2025-08-16 13:40:42'),
(28, 25, 21, 'Your Order is on the Way!', 'Your order #21 is out for delivery.', 0, '2025-08-16 13:40:56'),
(29, 25, 21, 'Order Delivered!', 'You have marked order #21 as delivered.', 0, '2025-08-16 13:50:18'),
(30, 25, 10, 'Order in Progress!', 'Your order #10 is now being prepared.', 1, '2025-08-16 13:51:51'),
(31, 25, 11, 'Your Order is on the Way!', 'Your order #11 is out for delivery.', 0, '2025-08-16 13:52:13'),
(32, 25, 10, 'Your Order is on the Way!', 'Your order #10 is out for delivery.', 0, '2025-08-16 14:00:13'),
(33, 25, 5, 'Order in Progress!', 'Your order #5 is now being prepared.', 1, '2025-08-16 14:00:33'),
(34, 25, 22, 'Order Cancelled', 'You have cancelled your order #22.', 0, '2025-08-16 14:13:42'),
(35, 25, 13, 'Order Cancelled', 'You have cancelled your order #13.', 0, '2025-08-16 14:13:55'),
(36, 25, 5, 'Your Order is on the Way!', 'Your order #5 is out for delivery.', 0, '2025-08-16 14:14:13'),
(37, 5, 9, 'Order in Progress!', 'Your order #9 is now being prepared.', 0, '2025-08-17 04:38:45'),
(38, 1, 19, 'Your Order is on the Way!', 'Your order #19 is out for delivery.', 0, '2025-08-17 04:40:27'),
(39, 25, 11, 'Order Delivered!', 'You have marked order #11 as delivered.', 0, '2025-08-17 04:51:20'),
(40, 25, 24, 'Order in Progress!', 'Your order #24 is now being prepared.', 0, '2025-08-17 04:57:13'),
(41, 2, 3, 'Order Cancelled', 'Unfortunately, your order #3 has been cancelled. Reason: Cancel by Ravi sir', 0, '2025-08-17 07:21:46'),
(42, 25, 25, 'Order in Progress!', 'Your order #25 is now being prepared.', 0, '2025-08-17 07:22:03'),
(43, 25, 25, 'Your Order is on the Way!', 'Your order #25 is out for delivery.', 0, '2025-08-17 07:22:50'),
(44, 25, 26, 'Order in Progress!', 'Your order #26 is now being prepared.', 0, '2025-08-17 07:52:35'),
(45, 25, 26, 'Your Order is on the Way!', 'Your order #26 is out for delivery.', 0, '2025-08-17 07:53:22'),
(46, 25, 26, 'Order Cancelled', 'Unfortunately, your order #26 has been cancelled. Reason: xyz', 1, '2025-08-17 07:53:54'),
(47, 25, 24, 'Your Order is on the Way!', 'Your order #24 is out for delivery.', 0, '2025-08-19 09:18:09');

-- --------------------------------------------------------

--
-- Table structure for table `fcm_tokens`
--

CREATE TABLE `fcm_tokens` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `token` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fcm_tokens`
--

INSERT INTO `fcm_tokens` (`id`, `customer_id`, `token`) VALUES
(1, 25, 'fITviQV6SW24ZkahkFI4Wt:APA91bHd0ydpceLMlubSrxcjJKvzXhnADrf9fShvDtszzMRwDxmFY5zq93gcLzX3bvDu2PNtCephFia8jm7ubkSI8bc9Ow99KgBR2qVJVt15y2ULfdAubjc');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `restaurant_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `img` varchar(255) DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `status` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `restaurant_id`, `name`, `category_id`, `description`, `price`, `img`, `is_available`, `status`) VALUES
(9, 1, 'Veg Chowmein', 1, 'Classic stir-fried noodles with vegetables.', 90.00, 'uploads/menu_images/veg_chowmein.jpg', 1, 1),
(10, 1, 'Chicken Chowmein', 1, 'Stir-fried noodles with chicken and vegetables.', 120.00, 'uploads/menu_images/chicken_chowmein.jpg', 1, 1),
(11, 1, 'Steamed Veg Momos', 2, 'Steamed dumplings filled with veggies.', 100.00, 'uploads/menu_images/veg_momos.jpg', 1, 1),
(12, 1, 'Chicken Fried Momos', 2, 'Deep-fried chicken momos served with spicy sauce.', 130.00, 'uploads/menu_images/fried_chicken_momos.jpg', 1, 1),
(13, 1, 'Pepsi 500ml', 3, 'Chilled Pepsi bottle.', 60.00, 'uploads/menu_images/pepsi.jpg', 1, 1),
(14, 1, 'Frooti', 3, 'Mango flavored juice drink.', 50.00, 'uploads/menu_images/frooti.jpg', 1, 1),
(15, 1, 'Egg Fried Rice', 4, 'Fried rice with scrambled eggs and veggies.', 110.00, 'uploads/menu_images/egg_fried_rice.jpg', 1, 1),
(16, 1, 'Chicken Fried Rice', 4, 'Fried rice with shredded chicken.', 130.00, 'uploads/menu_images/chicken_fried_rice.jpg', 1, 1),
(17, 1, 'Cheese Pizza', 26, 'Classic cheese-loaded pizza.', 250.00, 'uploads/menu_images/cheese_pizza.jpg', 1, 1),
(18, 1, 'Veggie Delight Pizza', 26, 'Pizza topped with mushrooms, capsicum, and onion.', 270.00, 'uploads/menu_images/veggie_pizza.jpg', 1, 1),
(19, 1, 'Cheese Burger', 6, 'Juicy burger with cheese, lettuce, and tomato.', 150.00, 'uploads/menu_images/cheese_burger.jpg', 1, 1),
(20, 1, 'Chicken Wrap', 7, 'Spicy grilled chicken wrapped in a soft tortilla.', 120.00, 'uploads/menu_images/chicken_wrap.jpg', 1, 1),
(21, 1, 'Crispy Fries', 8, 'Hot and crispy potato fries.', 80.00, 'uploads/menu_images/fries.jpg', 1, 1),
(22, 1, 'Coke 500ml', 9, 'Chilled Coca-Cola bottle.', 60.00, 'uploads/menu_images/coke.jpg', 1, 1),
(23, 1, 'Chocolate Shake', 10, 'Thick shake with chocolate ice cream.', 130.00, 'uploads/menu_images/chocolate_shake.jpg', 1, 1),
(24, 1, 'Chicken Thukpa', 11, 'Hot noodle soup with chicken.', 140.00, 'uploads/menu_images/chicken_thukpa.jpg', 1, 1),
(25, 1, 'Veg Set Meal', 12, 'Rice, lentil soup, seasonal veggies, pickle.', 200.00, 'uploads/menu_images/veg_set_meal.jpg', 1, 1),
(26, 1, 'Tomato Soup', 13, 'Warm creamy tomato soup.', 90.00, 'uploads/menu_images/tomato_soup.jpg', 1, 1),
(27, 1, 'Vanilla Ice Cream', 14, 'Classic vanilla ice cream scoop.', 70.00, 'uploads/menu_images/vanilla_ice_cream.jpg', 1, 1),
(28, 1, 'Grilled Cheese Sandwich', 14, 'Toasted sandwich with melted cheese.', 110.00, 'uploads/menu_images/cheese_sandwich.jpg', 1, 1),
(29, 2, 'Margherita Pizza', 16, 'Classic pizza with tomato sauce and mozzarella.', 220.00, 'uploads/menu_images/margherita_pizza.jpg', 1, 1),
(30, 2, 'BBQ Chicken Pizza', 16, 'Barbecue chicken, onions, and cheese.', 320.00, 'uploads/menu_images/bbq_chicken_pizza.jpg', 1, 1),
(31, 2, 'Creamy Alfredo Pasta', 17, 'Pasta in a creamy Alfredo sauce.', 280.00, 'uploads/menu_images/alfredo_pasta.jpg', 1, 1),
(32, 2, 'Spicy Arrabiata Pasta', 17, 'Pasta with spicy tomato-based sauce.', 260.00, 'uploads/menu_images/arrabiata_pasta.jpg', 1, 1),
(33, 2, 'Garlic Bread', 18, 'Toasted bread with garlic butter.', 90.00, 'uploads/menu_images/garlic_bread.jpg', 1, 1),
(34, 2, 'Chicken Nuggets', 18, 'Crispy chicken bites.', 150.00, 'uploads/menu_images/chicken_nuggets.jpg', 1, 1),
(35, 2, 'Brownie with Ice Cream', 19, 'Chocolate brownie served warm with vanilla ice cream.', 180.00, 'uploads/menu_images/brownie_icecream.jpg', 1, 1),
(36, 2, 'Strawberry Cheesecake', 19, 'Creamy cheesecake with strawberry topping.', 200.00, 'uploads/menu_images/cheesecake.jpg', 1, 1),
(37, 2, 'Virgin Mojito', 20, 'Minty, lime-based chilled drink.', 120.00, 'uploads/menu_images/virgin_mojito.jpg', 1, 1),
(38, 2, 'Hot Chocolate', 21, 'Creamy hot chocolate topped with marshmallows.', 100.00, 'uploads/menu_images/hot_chocolate.jpg', 1, 1),
(49, 1, 'test', 26, 'test', 120.00, 'uploads/menu_images/6885bd5698a14_1753595222.png', 1, 0),
(50, 1, 'test', 8, 'test', 200.00, 'uploads/menu_images/68a161d85ccee_1755406808.png', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `status` enum('pending','preparing','completed','cancelled','delivering') DEFAULT 'pending',
  `cancel_remark` text DEFAULT NULL,
  `order_date_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `restaurant_id`, `status`, `cancel_remark`, `order_date_time`) VALUES
(1, 25, 1, 'cancelled', 'No Delivery Person Avaliable', '2025-07-20 17:30:38'),
(2, 25, 2, 'pending', NULL, '2025-07-20 17:30:38'),
(3, 2, 1, 'cancelled', 'Cancel by Ravi sir', '2025-07-20 17:31:30'),
(4, 2, 2, 'pending', NULL, '2025-07-20 17:31:30'),
(5, 25, 1, 'delivering', NULL, '2025-07-20 17:31:51'),
(6, 3, 2, 'pending', NULL, '2025-07-20 17:31:51'),
(7, 4, 1, 'cancelled', 'Critical ingredients out of stock', '2025-06-26 17:32:14'),
(8, 4, 2, 'pending', NULL, '2025-07-20 17:32:14'),
(9, 5, 1, 'preparing', NULL, '2025-07-24 18:54:03'),
(10, 25, 1, 'delivering', NULL, '2025-07-24 18:54:03'),
(11, 25, 1, 'completed', NULL, '2025-07-24 18:54:03'),
(12, 7, 1, 'preparing', NULL, '2025-07-25 12:47:35'),
(13, 25, 1, 'cancelled', 'Cancelled by Customer', '2025-08-12 23:10:05'),
(19, 1, 1, 'delivering', NULL, '2025-08-13 17:56:02'),
(21, 25, 1, 'completed', NULL, '2025-08-13 18:20:18'),
(22, 25, 1, 'cancelled', 'Cancelled by Customer', '2025-08-14 10:25:26'),
(23, 25, 1, 'cancelled', 'Cancelled by Customer', '2025-08-16 18:31:57'),
(24, 25, 1, 'delivering', NULL, '2025-08-17 10:41:33'),
(25, 25, 1, 'delivering', NULL, '2025-08-17 11:03:49'),
(26, 25, 1, 'cancelled', 'xyz', '2025-08-17 13:37:02');

-- --------------------------------------------------------

--
-- Table structure for table `order_delivery_info`
--

CREATE TABLE `order_delivery_info` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `delivery_address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_delivery_info`
--

INSERT INTO `order_delivery_info` (`id`, `order_id`, `delivery_address`) VALUES
(1, 1, 'Sahid Gate, Chatakpur, Dhangadhi'),
(2, 2, 'Sahid Gate, Chatakpur, Dhangadhi'),
(3, 3, 'Taranagar-5, Dhangadhi'),
(4, 4, 'Taranagar-5, Dhangadhi'),
(5, 5, 'Taranagar-5'),
(6, 6, 'Taranagar-5'),
(7, 7, 'Attariya'),
(8, 8, 'Attariya'),
(9, 9, 'Chauraha, Dhangadhi'),
(10, 10, 'Campus Road, Dhangadhi'),
(11, 11, 'Parkmode, Dhangadhi'),
(12, 12, 'Parkmode, Dhangadhi'),
(13, 13, 'Sahid Gate, Chatakpur, Dhangadhi'),
(19, 19, 'Test Address from Postman'),
(21, 21, 'Test Address, Dhangadhi'),
(22, 22, 'Nepal'),
(23, 23, 'Nepal'),
(24, 24, 'Nepal'),
(25, 25, 'Nepal'),
(26, 26, 'Nepal');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `menu_item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_item_id`, `quantity`, `price`, `amount`, `status`) VALUES
(1, 1, 19, 2, 150, 300.00, 1),
(2, 1, 20, 1, 120, 120.00, 1),
(3, 1, 21, 1, 80, 80.00, 1),
(4, 2, 29, 1, 220, 220.00, 1),
(5, 2, 31, 2, 280, 560.00, 1),
(6, 3, 22, 2, 60, 120.00, 1),
(7, 3, 23, 1, 130, 130.00, 1),
(8, 4, 32, 3, 260, 780.00, 1),
(9, 4, 33, 1, 90, 90.00, 1),
(10, 5, 24, 1, 140, 140.00, 1),
(11, 5, 25, 1, 200, 200.00, 1),
(12, 6, 35, 2, 180, 360.00, 1),
(13, 6, 36, 1, 200, 200.00, 1),
(14, 7, 26, 2, 90, 180.00, 1),
(15, 7, 27, 1, 70, 70.00, 1),
(16, 8, 37, 2, 120, 240.00, 1),
(17, 8, 38, 1, 100, 100.00, 1),
(18, 9, 19, 2, 120, 240.00, 1),
(19, 9, 20, 2, 100, 200.00, 1),
(20, 10, 19, 2, 120, 240.00, 1),
(21, 10, 20, 2, 100, 200.00, 1),
(22, 11, 19, 2, 120, 240.00, 1),
(23, 11, 20, 2, 100, 200.00, 1),
(24, 12, 19, 1, 150, 150.00, 1),
(25, 12, 20, 1, 120, 120.00, 1),
(26, 13, 19, 2, 150, 300.00, 1),
(27, 13, 21, 1, 80, 80.00, 1),
(39, 19, 19, 1, 150, 150.00, 1),
(40, 19, 20, 2, 120, 240.00, 1),
(44, 21, 22, 1, 60, 60.00, 1),
(45, 22, 20, 2, 120, 240.00, 1),
(46, 23, 25, 2, 200, 400.00, 1),
(47, 24, 17, 2, 250, 500.00, 1),
(48, 25, 13, 1, 60, 60.00, 1),
(49, 26, 22, 2, 60, 120.00, 1),
(50, 26, 10, 2, 120, 240.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `order_notifications`
--

CREATE TABLE `order_notifications` (
  `id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `notification_type` enum('new_order','order_completed') NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_notifications`
--

INSERT INTO `order_notifications` (`id`, `restaurant_id`, `order_id`, `notification_type`, `title`, `message`, `is_read`, `created_at`) VALUES
(1, 1, 1, 'new_order', 'New Order Received', 'New order #1 received from Dilip Dhakal for ₹500.00', 0, '2025-07-30 15:52:43'),
(2, 1, 3, 'new_order', 'New Order Received', 'New order #3 received from Hemant Joshi for ₹250.00', 0, '2025-07-30 15:52:43'),
(3, 1, 9, 'new_order', 'New Order Received', 'New order #9 received from Sujan Bista for ₹440.00', 0, '2025-07-30 15:52:43'),
(4, 1, 5, 'order_completed', 'Order Completed', 'Order #5 for Jagadish Pandey has been completed', 0, '2025-07-30 15:52:43'),
(6, 1, 21, 'order_completed', 'Order Completed', 'Order #21 for Hari Joshi has been completed', 0, '2025-08-16 14:20:47'),
(7, 1, 11, 'order_completed', 'Order Completed', 'Order #11 for Hari Joshi has been completed', 0, '2025-08-17 04:51:27'),
(8, 1, 24, 'new_order', 'New Order Received', 'New order #24 received from Hari Joshi for ₹500.00', 0, '2025-08-17 04:56:57'),
(9, 1, 25, 'new_order', 'New Order Received', 'New order #25 received from Hari Joshi for ₹60.00', 0, '2025-08-17 05:27:02'),
(10, 1, 26, 'new_order', 'New Order Received', 'New order #26 received from Hari Joshi for ₹360.00', 0, '2025-08-17 07:52:23');

-- --------------------------------------------------------

--
-- Table structure for table `order_payments`
--

CREATE TABLE `order_payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` enum('unpaid','paid','refunded') DEFAULT 'unpaid',
  `payment_method` enum('cash','card','wallet') DEFAULT 'cash'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_payments`
--

INSERT INTO `order_payments` (`id`, `order_id`, `amount`, `payment_status`, `payment_method`) VALUES
(1, 1, 500.00, 'unpaid', 'cash'),
(2, 2, 780.00, 'paid', 'wallet'),
(3, 3, 250.00, 'paid', 'wallet'),
(4, 4, 870.00, 'unpaid', 'cash'),
(5, 5, 340.00, 'paid', 'cash'),
(6, 6, 560.00, 'paid', 'wallet'),
(7, 7, 250.00, 'unpaid', 'cash'),
(8, 8, 340.00, 'paid', 'wallet'),
(9, 9, 440.00, 'paid', 'wallet'),
(10, 10, 440.00, 'paid', 'wallet'),
(11, 11, 440.00, 'paid', 'wallet'),
(12, 12, 270.00, 'unpaid', 'cash'),
(13, 13, 380.00, 'unpaid', 'cash'),
(16, 19, 390.00, 'unpaid', 'cash'),
(18, 21, 60.00, 'paid', 'cash'),
(19, 22, 240.00, 'paid', 'cash'),
(20, 23, 400.00, 'unpaid', 'cash'),
(21, 24, 500.00, 'paid', 'wallet'),
(22, 25, 60.00, 'unpaid', 'cash'),
(23, 26, 360.00, 'unpaid', 'cash');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `otp_code` varchar(6) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `otp_code`, `expires_at`) VALUES
(7, 'ganga@mrtyson.me', '118337', '2025-08-15 00:50:39'),
(8, 'hari@mrtyson.me', '692477', '2025-08-16 18:20:42'),
(12, 'hemjoshi@mrtyson.me', '145031', '2025-08-16 22:02:57'),
(15, 'admin@mrtyson.me', '815709', '2025-08-17 13:30:40');

-- --------------------------------------------------------

--
-- Table structure for table `restaurants`
--

CREATE TABLE `restaurants` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `owner_name` varchar(100) DEFAULT NULL,
  `restaurant_name` varchar(150) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `location` text DEFAULT NULL,
  `pan_no` varchar(50) DEFAULT NULL,
  `pan_image` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `active_status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restaurants`
--

INSERT INTO `restaurants` (`id`, `user_id`, `owner_name`, `restaurant_name`, `email`, `phone`, `location`, `pan_no`, `pan_image`, `logo`, `status`, `created_at`, `active_status`) VALUES
(1, 1, 'Hem Joshi', 'E-Fast Food', 'hemjoshi@mrtyson.me', '9867812650', 'Hasanpur-05, Dhangadhi, Kailali', 'A1B2C3D45', 'uploads/pan_docs/6846b4537586e_Dollar Card.jpg', 'uploads/restaurant_logos/logo_1_1753898312.png', 1, '2025-06-09 10:15:47', 1),
(2, 79, 'Shlok Pal', 'A Fast', 'Pall@mrtyson.me', '97654345679', 'Dhangadhi, Kailali', '9807699710', 'uploads/pan_docs/685e0f7d8d3da_Pizza.png', NULL, 1, '2025-06-27 03:26:54', 1),
(3, 80, 'Deepak Bist', 'Deepak Sekuwa Corner', 'DeepakBisttt@mrtyson.me', '9876494735', 'Belauri', 'A1B2C3D4', 'uploads/pan_docs/686f41496be70_Screenshot 2025-07-07 123326.png', NULL, 1, '2025-07-10 04:27:53', 1),
(4, 81, 'Bimal Bhandari', 'The Great Hot Pot', 'bb@mrtyson.me', '9876543210', 'Gulariya - kanchanpur', 'A1B2C3D4', 'uploads/pan_docs/686f8506ae5f2_paypal.png', NULL, 2, '2025-07-10 09:16:54', 1),
(5, 108, 'Hem Raj Joshi', 'test', 'testxyz@mrtyson.me', '9801400016', 'Hasanpur', 'A1b2c466', 'uploads/pan_docs/68a165068b661_Screenshot 2025-07-20 175524.png', NULL, 0, '2025-08-17 05:13:42', 1);

-- --------------------------------------------------------

--
-- Table structure for table `restaurants_staffs`
--

CREATE TABLE `restaurants_staffs` (
  `id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `role` enum('chef','waiter','delivery_staff','cashier','manager','kitchen_staff','cleaner','other') NOT NULL,
  `joining_date` date NOT NULL,
  `salary` decimal(10,2) DEFAULT 0.00,
  `id_proof_type` varchar(50) DEFAULT NULL,
  `id_proof_number` varchar(50) DEFAULT NULL,
  `working_hours` varchar(100) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restaurants_staffs`
--

INSERT INTO `restaurants_staffs` (`id`, `restaurant_id`, `name`, `gender`, `phone`, `email`, `address`, `role`, `joining_date`, `salary`, `id_proof_type`, `id_proof_number`, `working_hours`, `status`) VALUES
(1, 1, 'Ramesh Bista', 'Male', '9801000011', 'ramesh.chef@example.com', 'Chauraha, Dhangadhi', 'chef', '2023-05-12', 25000.00, 'Citizenship', '06-01-74-2345', '6am - 2pm', 1),
(2, 1, 'Sujata Chaudhary', 'Female', '9801000012', 'sujata.waiter@example.com', 'Parkmode, Dhangadhi', 'waiter', '2023-06-01', 15000.00, 'Driving License', 'DL-45K-92834', '9am - 5pm', 1),
(3, 1, 'Binod Rawat', 'Male', '9801000013', 'binod.delivery@example.com', 'LN Chowk, Dhangadhi', 'delivery_staff', '2022-12-15', 18000.00, 'Driving License', 'DL-45K-76543', '10am - 6pm', 1),
(4, 1, 'Anita Joshi', 'Female', '9801400014', 'anita.cashier@example.com', 'Hasanpur, Dhangadhi', 'cashier', '2023-01-20', 123456.00, 'Citizenship', '06-01-75-5678', '8am - 4pm', 1),
(5, 1, 'Raju Singh', 'Male', '9801000015', 'raju.manager@example.com', 'Campus Road, Dhangadhi', 'manager', '2022-11-10', 30000.00, 'Citizenship', '06-01-70-1234', '9am - 5pm', 1),
(6, 1, 'Bibek Thapa', 'Male', '9801000016', 'bibek.kitchen@example.com', 'Milan Chowk, Dhangadhi', 'kitchen_staff', '2023-03-18', 18000.00, 'Driving License', 'DL-45K-12345', '6am - 2pm', 1),
(7, 1, 'Rekha BK', 'Female', '9801000017', 'rekha.cleaner@example.com', 'Taranagar-3, Dhangadhi', 'cleaner', '2023-04-05', 12000.00, 'Citizenship', '06-01-77-8888', '7am - 3pm', 1),
(8, 1, 'Niraj Bohora', 'Male', '9801000018', 'niraj.staff@example.com', 'Airport Road, Dhangadhi', 'other', '2023-02-28', 15000.00, 'Driving License', 'DL-45K-66778', 'Flexible', 1),
(21, 1, 'Hem Joshi', 'Male', '9876543218', 'brp10080@gmail.com', 'Hasanpur', 'chef', '0000-00-00', 0.00, '', '', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role` varchar(50) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role`, `status`) VALUES
(1, 'Super Admin', 1),
(2, 'Restaurant Admin', 1),
(3, 'Customer', 1);

-- --------------------------------------------------------

--
-- Table structure for table `super_admins`
--

CREATE TABLE `super_admins` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `profile_img` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `super_admins`
--

INSERT INTO `super_admins` (`id`, `user_id`, `full_name`, `email`, `profile_img`, `status`) VALUES
(2, 7, 'Hem Joshi', 'admin@mrtyson.me', 'uploads/profile_images/admin_2_1752571019.jpeg', 1),
(3, 82, 'Mr. Tyson', 'tyson@mrtyson.me', NULL, 1),
(4, 83, 'Super Admin 1', 'admin1@mrtyson.me', NULL, 1),
(5, 84, 'Shlok Pal', 'shlok@mrtyson.me', 'uploads/profile_images/admin_5_1752858588.jpg', 1),
(6, 109, 'Bimal Bhandari', 'bimalbha@mrtyson.me', NULL, 1),
(7, 110, 'Deepak Bist', 'd@mrtyson.me', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `status` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role_id`, `status`) VALUES
(1, 'E-Fast', '$2y$10$KUFwYZxvCcE1/RxpLIe2UOM011ee2o6JgWzhp8hjcrHMJoHpxGy46', 2, 1),
(7, 'admin', '$2y$10$E6CCy6ZnoQpcrms9p6LneufcKpofa8lHKXlNiEkrZ9cLGmSP1baVW', 1, 1),
(8, 'dilip', '$2y$10$EaJ7O3.b5PkUJziBBn5IkO6Wt1/AAxxE94HAQ2vsLZri0nuYEkTB6', 3, 1),
(9, 'hemant', 'hemant', 3, 1),
(10, 'jagadish', 'jagadish', 3, 1),
(11, 'A-fast', 'A-fast', 2, 1),
(12, 'B-fast', 'B-fast', 2, 1),
(79, 'Z-Fast', '$2y$10$JiB1y8tHG7FOLLWeSzcni.xxeJUhhSB77yAT5G/vc63LFjWkkqZZ6', 2, 1),
(80, 'Deepak-Sekuwa', '$2y$10$ZokSHnf/.qSN3ABw.MyieOn8nJZABaEP3lTom4F2FWJ9D5wXYvERi', 2, 1),
(81, 'Hot-Pot', '$2y$10$JdwVXD5Drg/rsrfV9T5MzOW6oLL.VMkc88g8Tu4DvFlR/ZGSmiLLC', 2, 1),
(82, 'mrTyson', '$2y$10$Gd.nqumThvL2nn0jVAzQ2Oemy46VKPxSvuTT.gjWFKUXsX2px16gC', 1, 1),
(83, 'admin1', '$2y$10$bYe//E6ZcnohRYmlSXLBOeu/0n1npZ736Cy.kMJNmddrKJNEOsja6', 1, 1),
(84, 'shlok-admin', '$2y$10$r840Ix1UlnLejq8fvTfgUevWCGBVtA2dC21gYtEEwv9Af8gNB9KYi', 1, 1),
(85, 'sagar', 'sagar', 3, 1),
(86, 'sujan', 'sujan', 3, 1),
(87, 'sabin', 'sabin', 3, 1),
(88, 'pratik', 'pratik', 3, 1),
(89, 'aayush', 'aayush', 3, 1),
(90, 'santoshi', 'santoshi', 3, 1),
(91, 'dikshya', 'dikshya', 3, 1),
(92, 'bibek', 'bibek', 3, 1),
(93, 'nirajan', 'nirajan', 3, 1),
(94, 'bishal', 'bishal', 3, 1),
(95, 'anisha', 'anisha', 3, 1),
(96, 'binita', 'binita', 3, 1),
(97, 'sagarika', 'sagarika', 3, 1),
(98, 'nikita', 'nikita', 3, 1),
(99, 'manoj', 'manoj', 3, 1),
(100, 'sudip', 'sudip', 3, 1),
(101, 'rojina', 'rojina', 3, 1),
(102, 'manish', 'manish', 3, 1),
(103, 'sunil', 'sunil', 3, 1),
(104, 'rekha', 'rekha', 3, 1),
(105, 'ramesh', 'ramesh', 3, 1),
(106, 'newcustomer', '$2y$10$z7NxoZI9elN6BgrC5kuN..NPUuTDIU6Vj334wkp09HowbI6WqpLFG', 3, 1),
(107, 'ganga', '$2y$10$vKYVP.NBBnsbJK4WLckKU.QIVB/Hv9inA8LOJG3/qiiMT7eP7t8TS', 3, 1),
(108, 'testxyz', '$2y$10$8AIYEEtmdT7MuHPFrynzSOVfZZhxH0xWVs8itDbocl5FMM3Zz9W/.', 2, 1),
(109, 'bimalbhandari', '$2y$10$NrWqjOpLZicUO6xk9ma.l.92SCt64Yc6bJcEi7/Sc.g9VZVMgU0Um', 1, 1),
(110, 'deepakbist', '$2y$10$Hh5QUtRdFllSxf3Xu.0D/ucLSKd21JGxFK59..FejEycQ6pZqZKFG', 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `brand_settings`
--
ALTER TABLE `brand_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`),
  ADD KEY `fk_category_restaurant` (`restaurant_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `customer_notifications`
--
ALTER TABLE `customer_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `fcm_tokens`
--
ALTER TABLE `fcm_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_id` (`customer_id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_id` (`restaurant_id`),
  ADD KEY `fk_category` (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `order_delivery_info`
--
ALTER TABLE `order_delivery_info`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_delivery_order` (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `menu_item_id` (`menu_item_id`);

--
-- Indexes for table `order_notifications`
--
ALTER TABLE `order_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `idx_restaurant_read` (`restaurant_id`,`is_read`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `order_payments`
--
ALTER TABLE `order_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payment_order` (`order_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email_index` (`email`);

--
-- Indexes for table `restaurants`
--
ALTER TABLE `restaurants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `restaurants_staffs`
--
ALTER TABLE `restaurants_staffs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role` (`role`);

--
-- Indexes for table `super_admins`
--
ALTER TABLE `super_admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_user_role` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `customer_notifications`
--
ALTER TABLE `customer_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `fcm_tokens`
--
ALTER TABLE `fcm_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `order_delivery_info`
--
ALTER TABLE `order_delivery_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `order_notifications`
--
ALTER TABLE `order_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `order_payments`
--
ALTER TABLE `order_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `restaurants`
--
ALTER TABLE `restaurants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `restaurants_staffs`
--
ALTER TABLE `restaurants_staffs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `super_admins`
--
ALTER TABLE `super_admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD CONSTRAINT `activity_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `category`
--
ALTER TABLE `category`
  ADD CONSTRAINT `fk_category_restaurant` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_notifications`
--
ALTER TABLE `customer_notifications`
  ADD CONSTRAINT `customer_notifications_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `customer_notifications_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_delivery_info`
--
ALTER TABLE `order_delivery_info`
  ADD CONSTRAINT `fk_delivery_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_notifications`
--
ALTER TABLE `order_notifications`
  ADD CONSTRAINT `order_notifications_ibfk_1` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_notifications_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_payments`
--
ALTER TABLE `order_payments`
  ADD CONSTRAINT `fk_payment_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `restaurants`
--
ALTER TABLE `restaurants`
  ADD CONSTRAINT `restaurants_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `restaurants_staffs`
--
ALTER TABLE `restaurants_staffs`
  ADD CONSTRAINT `restaurants_staffs_ibfk_1` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `super_admins`
--
ALTER TABLE `super_admins`
  ADD CONSTRAINT `super_admins_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_user_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
