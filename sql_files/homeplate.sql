-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: db:3306
-- Generation Time: Apr 19, 2026 at 09:06 AM
-- Server version: 8.0.45
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `homeplate`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_activity_logs`
--

CREATE TABLE `admin_activity_logs` (
  `id` int NOT NULL,
  `admin_id` int NOT NULL,
  `action` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `target_type` enum('user','order','meal','complaint','system') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `target_id` int DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image`, `is_active`, `created_at`) VALUES
(1, 'Italian', 'Authentic Italian cuisine', 'category_1.png', 1, '2025-12-29 06:01:09'),
(2, 'Asian', 'Asian fusion dishes', 'category_1.png', 1, '2025-12-29 06:01:09'),
(3, 'American', 'Classic American comfort food', 'category_1.png', 1, '2025-12-29 06:01:09'),
(4, 'Mexican', 'Traditional Mexican dishes', 'category_1.png', 1, '2025-12-29 06:01:09'),
(5, 'Desserts', 'Sweet treats and desserts', 'category_1.png', 1, '2025-12-29 06:01:09'),
(6, 'Healthy', 'Nutritious and diet-friendly meals', 'category_1.png', 1, '2025-12-29 06:01:09'),
(7, 'Indian', 'Traditional Indian cuisine', 'category_1.png', 0, '2025-12-29 06:01:09');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int NOT NULL,
  `complainant_id` int NOT NULL,
  `complaint_against_type` enum('customer','driver','meal','system','chef') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `complaint_against_id` int DEFAULT NULL,
  `order_id` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('open','investigating','resolved','closed') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'open',
  `admin_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `resolved_by` int DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `complainant_id`, `complaint_against_type`, `complaint_against_id`, `order_id`, `description`, `status`, `admin_notes`, `resolved_by`, `resolved_at`, `created_at`, `updated_at`) VALUES
(17, 2, 'chef', 4, 'ORD-7D99', 'Category: chef_issue\nPriority: medium\nContact method: email\nSubject: safa\n\nasd', 'open', NULL, NULL, NULL, '2026-04-19 05:29:16', '2026-04-19 05:29:16'),
(18, 2, 'chef', 4, 'ORD-7D99', 'Category: chef_issue\nPriority: medium\nContact method: email\nSubject: asdas\n\nasdasd', 'open', NULL, NULL, NULL, '2026-04-19 05:31:19', '2026-04-19 05:31:19'),
(19, 2, 'chef', 4, 'ORD-7D99', 'Category: chef_issue\nPriority: medium\nContact method: email\nSubject: dsfds\n\nfsf', 'open', NULL, NULL, NULL, '2026-04-19 05:33:09', '2026-04-19 05:33:09'),
(20, 2, 'chef', 4, 'ORD-7D99', 'Category: chef_issue\nPriority: medium\nContact method: email\nSubject: sdasdsdsd\n\nsda', 'open', NULL, NULL, NULL, '2026-04-19 05:34:28', '2026-04-19 05:34:28'),
(21, 2, 'chef', 4, 'ORD-7D99', 'Category: chef_issue\nPriority: medium\nContact method: email\nSubject: sadasd\n\nasda', 'resolved', 'sdf', 1, '2026-04-19 05:56:33', '2026-04-19 05:38:25', '2026-04-19 05:56:33'),
(22, 53, 'chef', 4, 'ORD-28F1', 'Category: order_incorrect\nPriority: medium\nContact method: email\nSubject: Wrong order\n\nChef sent the wrong order', 'open', NULL, NULL, NULL, '2026-04-19 07:43:43', '2026-04-19 07:43:43');

-- --------------------------------------------------------

--
-- Table structure for table `cook_availability`
--

CREATE TABLE `cook_availability` (
  `id` int NOT NULL,
  `cook_id` int NOT NULL,
  `date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT '1',
  `max_orders` int DEFAULT '10',
  `current_orders` int DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cook_earnings`
--

CREATE TABLE `cook_earnings` (
  `id` int NOT NULL,
  `cook_id` int NOT NULL,
  `order_id` int NOT NULL,
  `base_amount` decimal(10,2) NOT NULL,
  `commission_rate` decimal(5,4) NOT NULL,
  `commission_amount` decimal(10,2) NOT NULL,
  `net_earnings` decimal(10,2) NOT NULL,
  `payout_status` enum('pending','paid','on_hold') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `payout_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cook_profiles`
--

CREATE TABLE `cook_profiles` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `business_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `first_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `profile_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cover_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `specialties` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `experience_years` int DEFAULT NULL,
  `kitchen_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_online` tinyint(1) DEFAULT '0',
  `account_balance` decimal(10,2) DEFAULT '0.00',
  `hygiene_inspection_status` enum('pending','approved','rejected','expired') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `hygiene_inspection_date` date DEFAULT NULL,
  `hygiene_certificate` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `rating_average` decimal(3,2) DEFAULT '0.00',
  `ratings_count` int NOT NULL DEFAULT '0',
  `total_orders` int DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cook_profiles`
--

INSERT INTO `cook_profiles` (`id`, `user_id`, `business_name`, `first_name`, `last_name`, `profile_image`, `cover_image`, `bio`, `specialties`, `experience_years`, `kitchen_address`, `is_online`, `account_balance`, `hygiene_inspection_status`, `hygiene_inspection_date`, `hygiene_certificate`, `rating_average`, `ratings_count`, `total_orders`, `created_at`, `updated_at`) VALUES
(1, 4, 'Mario\'s Italian Kitchen', 'Mario', 'Rossi', NULL, NULL, 'Authentic Italian chef with 15 years of experience', 'Italian, Pasta, Pizza', 15, 'Homagama', 1, 0.00, 'approved', NULL, NULL, 2.50, 2, 30, '2025-12-29 06:01:09', '2026-04-19 08:29:42'),
(2, 5, 'Emma\'s Asian Fusion', 'Emma', 'Chen', 'default_kitchen_pic.jpg', NULL, 'Specializing in Asian fusion cuisine', 'Chinese, Thai, Japanese', 10, 'Maharagama', 1, 0.00, 'approved', NULL, NULL, 3.00, 1, 3, '2025-12-29 06:01:09', '2026-04-18 10:09:11'),
(18, 40, 'sdfsdf', 'sdfs', 'fsdfs', NULL, NULL, '', NULL, 21, 'sdfsfdf, sfsdf', 0, 0.00, 'approved', '2026-04-17', NULL, 0.00, 0, 0, '2026-02-04 16:07:57', '2026-04-17 16:04:49'),
(20, 55, '', 'sdf', 'sdf', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0.00, NULL, NULL, NULL, 0.00, 0, 0, '2026-04-19 08:15:54', '2026-04-19 08:25:24');

-- --------------------------------------------------------

--
-- Table structure for table `customer_addresses`
--

CREATE TABLE `customer_addresses` (
  `id` int NOT NULL,
  `customer_id` int NOT NULL,
  `address_line1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `address_line2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `city` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `state` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `postal_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `country` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_addresses`
--

INSERT INTO `customer_addresses` (`id`, `customer_id`, `address_line1`, `address_line2`, `city`, `state`, `postal_code`, `country`, `latitude`, `longitude`, `is_default`, `created_at`) VALUES
(3, 3, '555 Elm Street', 'Suite 200', 'Food City', 'FC', '12347', 'USA', 40.73080000, -73.99750000, 1, '2025-12-29 06:01:09'),
(15, 44, '123', '', 'City', 'Western', '1212', 'LK', NULL, NULL, 0, '2026-04-17 15:45:25'),
(19, 2, '', '', '78687', '', '', 'LK', NULL, NULL, 0, '2026-04-18 18:56:46'),
(20, 53, '123', '', 'Colombo', 'Western', '1111', 'LK', NULL, NULL, 1, '2026-04-19 06:28:26');

-- --------------------------------------------------------

--
-- Table structure for table `customer_cart`
--

CREATE TABLE `customer_cart` (
  `id` int NOT NULL,
  `customer_id` int NOT NULL,
  `meal_id` int NOT NULL,
  `count` int NOT NULL DEFAULT '1',
  `deliver_date` date DEFAULT NULL,
  `deliver_time` time DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_payment_methods`
--

CREATE TABLE `customer_payment_methods` (
  `id` int NOT NULL,
  `customer_id` int NOT NULL,
  `payment_type` enum('card','bank_account') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `card_last_four` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `card_brand` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cardholder_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `expiry_month` int DEFAULT NULL,
  `expiry_year` int DEFAULT NULL,
  `billing_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_default` tinyint(1) DEFAULT '0',
  `stripe_payment_method_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_profiles`
--

CREATE TABLE `customer_profiles` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `first_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `last_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `profile_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_profiles`
--

INSERT INTO `customer_profiles` (`id`, `user_id`, `first_name`, `last_name`, `profile_image`, `date_of_birth`, `created_at`, `updated_at`) VALUES
(1, 2, 'Nisura', 'Karunarthne', NULL, '1990-05-15', '2025-12-29 06:01:09', '2026-01-05 04:54:26'),
(2, 3, 'Sarah', 'Johnson', NULL, '1985-08-22', '2025-12-29 06:01:09', '2025-12-29 06:01:09'),
(11, 36, NULL, NULL, NULL, NULL, '2026-02-04 15:57:26', '2026-02-04 15:57:26'),
(12, 44, NULL, NULL, NULL, NULL, '2026-04-17 15:43:17', '2026-04-17 15:43:17'),
(13, 47, NULL, NULL, NULL, NULL, '2026-04-18 19:07:19', '2026-04-18 19:07:19'),
(14, 48, NULL, NULL, NULL, NULL, '2026-04-18 19:54:45', '2026-04-18 19:54:45'),
(15, 49, NULL, NULL, NULL, NULL, '2026-04-18 20:04:37', '2026-04-18 20:04:37'),
(16, 50, NULL, NULL, NULL, NULL, '2026-04-18 20:20:51', '2026-04-18 20:20:51'),
(17, 53, 'Nisura', 'Karunarathne', NULL, NULL, '2026-04-19 06:27:38', '2026-04-19 06:28:07');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_earnings`
--

CREATE TABLE `delivery_earnings` (
  `id` int NOT NULL,
  `delivery_agent_id` int NOT NULL,
  `order_id` int NOT NULL,
  `delivery_fee` decimal(8,2) NOT NULL,
  `commission_rate` decimal(5,4) NOT NULL,
  `commission_amount` decimal(8,2) NOT NULL,
  `net_earnings` decimal(8,2) NOT NULL,
  `distance_km` decimal(5,2) DEFAULT NULL,
  `payout_status` enum('pending','paid','on_hold') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `payout_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_fee_rates`
--

CREATE TABLE `delivery_fee_rates` (
  `id` int NOT NULL,
  `distance_from_km` decimal(5,2) NOT NULL,
  `distance_to_km` decimal(5,2) NOT NULL,
  `base_fee` decimal(8,2) NOT NULL,
  `per_km_fee` decimal(8,2) DEFAULT '0.00',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_fee_rates`
--

INSERT INTO `delivery_fee_rates` (`id`, `distance_from_km`, `distance_to_km`, `base_fee`, `per_km_fee`, `is_active`, `created_at`) VALUES
(1, 0.00, 3.00, 2.99, 0.00, 1, '2025-12-29 06:01:09'),
(2, 3.01, 5.00, 3.99, 0.50, 1, '2025-12-29 06:01:09'),
(3, 5.01, 10.00, 4.99, 0.75, 1, '2025-12-29 06:01:09'),
(4, 10.01, 999.99, 6.99, 1.00, 1, '2025-12-29 06:01:09');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_profiles`
--

CREATE TABLE `delivery_profiles` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `first_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `last_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `profile_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `vehicle_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `vehicle_plate` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `vehicle_label` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `insuarance_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_online` tinyint(1) DEFAULT '0',
  `current_latitude` decimal(10,8) DEFAULT NULL,
  `current_longitude` decimal(11,8) DEFAULT NULL,
  `account_balance` decimal(10,2) DEFAULT '0.00',
  `rating_average` decimal(3,2) DEFAULT '0.00',
  `ratings_count` int DEFAULT NULL,
  `total_deliveries` int DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_profiles`
--

INSERT INTO `delivery_profiles` (`id`, `user_id`, `first_name`, `last_name`, `profile_image`, `phone`, `vehicle_type`, `vehicle_plate`, `vehicle_label`, `insuarance_number`, `is_online`, `current_latitude`, `current_longitude`, `account_balance`, `rating_average`, `ratings_count`, `total_deliveries`, `created_at`, `updated_at`) VALUES
(6, 43, 'Nisura', 'Karunarathne', 'drv_43_ee053f08aa5e3c3e.png', '1231121', 'motorcycle', '1212', NULL, NULL, 0, NULL, NULL, 1800.00, 3.00, 1, 6, '2026-04-13 12:48:03', '2026-04-18 18:43:09'),
(7, 51, 'sad', 'dasds', NULL, 'dasd', 'car', '123213', NULL, NULL, 0, NULL, NULL, 0.00, 0.00, NULL, 0, '2026-04-18 20:26:31', '2026-04-18 20:28:36'),
(8, 52, '21', '213', NULL, '123', 'car', 'sdfdf', NULL, NULL, 1, NULL, NULL, 0.00, 0.00, NULL, 1, '2026-04-18 20:31:08', '2026-04-18 20:35:10');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_vehicles`
--

CREATE TABLE `delivery_vehicles` (
  `id` int NOT NULL,
  `delivery_agent_id` int NOT NULL,
  `vehicle_type` enum('bicycle','motorcycle','car','scooter') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `vehicle_make` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `vehicle_model` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `license_plate` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `insurance_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `insurance_expiry` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meals`
--

CREATE TABLE `meals` (
  `id` int NOT NULL,
  `cook_id` int NOT NULL,
  `category_id` int NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `image` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `prep_start_time` time DEFAULT NULL,
  `serves` int DEFAULT '1',
  `available_days` varchar(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '1111111',
  `max_orders` int DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `is_featured` tinyint(1) DEFAULT '0',
  `featured_until` timestamp NULL DEFAULT NULL,
  `daily_limit` int DEFAULT NULL,
  `current_orders_count` int DEFAULT '0',
  `rating_average` decimal(3,2) DEFAULT '0.00',
  `ratings_count` int NOT NULL DEFAULT '0',
  `total_orders` int DEFAULT '0',
  `boost_expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meals`
--

INSERT INTO `meals` (`id`, `cook_id`, `category_id`, `name`, `description`, `image`, `price`, `prep_start_time`, `serves`, `available_days`, `max_orders`, `is_active`, `is_featured`, `featured_until`, `daily_limit`, `current_orders_count`, `rating_average`, `ratings_count`, `total_orders`, `boost_expires_at`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 'Spaghetti Carbonara', 'Classic Italian pasta with creamy egg sauce and crispy bacon', 'Grilled-Chicken.jpg', 14.99, '00:00:25', 2, '1000001', 20, 1, 1, NULL, 15, 0, 4.00, 1, 0, NULL, '2025-12-29 06:01:09', '2026-03-31 09:42:26'),
(2, 4, 1, 'Margherita Pizza', 'Traditional pizza with fresh mozzarella, tomatoes, and basil', 'grilled-salmon.jpg', 12.99, '00:00:20', 2, '0000001', 25, 1, 0, NULL, 20, 0, 4.00, 2, 0, NULL, '2025-12-29 06:01:09', '2026-04-17 09:04:17'),
(3, 5, 2, 'Pad Thai', 'Stir-fried rice noodles with shrimp, tofu, and peanuts', 'mashed-potatoes.jpg', 13.50, '00:00:20', 2, '0000001', 15, 1, 1, NULL, 12, 0, 4.00, 1, 0, NULL, '2025-12-29 06:01:09', '2026-03-31 09:42:10'),
(4, 5, 2, 'Chicken Teriyaki Bowl', 'Grilled chicken with teriyaki glaze over steamed rice', 'meal_1.png', 11.99, '00:00:18', 1, '0000001', 20, 0, 0, NULL, 18, 0, 2.40, 0, 0, NULL, '2025-12-29 06:01:09', '2026-04-17 14:37:25'),
(5, 4, 5, 'Tiramisu', 'Classic Italian dessert with coffee-soaked ladyfingers', 'meal_2.png', 7.99, '00:00:15', 4, '0000001', 10, 1, 0, NULL, 8, 0, 4.95, 0, 0, NULL, '2025-12-29 06:01:09', '2026-03-31 09:42:10'),
(16, 4, 1, 'Seafood Fried Rice', 'Aromatic fried rice with prawns, squid, and fish, tossed with vegetables and spices', 'Spaghetti-carbonara.jpg', 650.00, '00:00:20', 1, '0000001', 12, 1, 1, NULL, 10, 0, 4.70, 18, 52, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(17, 4, 1, 'Chicken Biriyani', 'Fragrant basmati rice cooked with tender chicken pieces, aromatic spices, and saffron', 'triple-chocolate-cake-4.jpg', 700.00, '00:00:45', 2, '0000001', 15, 1, 0, NULL, 12, 0, 4.80, 42, 120, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(18, 5, 2, 'Sweet & Sour Chicken', 'Crispy chicken pieces in tangy sweet and sour sauce with bell peppers and pineapple', 'VegetableStirFry_9.jpg', 580.00, '00:00:25', 1, '0000001', 10, 1, 0, NULL, 8, 0, 4.30, 15, 38, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(19, 5, 2, 'Vegetable Chow Mein', 'Stir-fried noodles with mixed vegetables in savory soy sauce', NULL, 420.00, '00:00:20', 1, '0000001', 15, 1, 0, NULL, 12, 0, 3.00, 1, 67, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(22, 4, 1, 'Fish Ambul Thiyal', 'Traditional Sri Lankan sour fish curry with goraka and spices', NULL, 680.00, '00:00:35', 1, '0000001', 8, 1, 0, NULL, 6, 0, 4.85, 12, 35, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(23, 5, 1, 'String Hoppers with Curry', 'Steamed rice noodles served with chicken curry and coconut sambol', NULL, 380.00, '00:00:25', 1, '0000001', 20, 1, 0, NULL, 15, 0, 5.00, 1, 95, NULL, '2026-01-05 06:29:43', '2026-04-18 16:51:54'),
(24, 4, 2, 'Kung Pao Chicken', 'Spicy stir-fried chicken with peanuts, vegetables, and chili peppers', NULL, 620.00, '00:00:25', 1, '0000001', 12, 1, 0, NULL, 10, 0, 4.55, 27, 71, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(25, 5, 1, 'Egg Hoppers Set', 'Crispy bowl-shaped pancakes with egg, served with lunu miris and seeni sambol', NULL, 320.00, '00:00:20', 1, '0000001', 25, 1, 0, NULL, 20, 0, 4.35, 45, 112, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10');

-- --------------------------------------------------------

--
-- Table structure for table `meal_images`
--

CREATE TABLE `meal_images` (
  `id` int NOT NULL,
  `meal_id` int NOT NULL,
  `image_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_primary` tinyint(1) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meal_options`
--

CREATE TABLE `meal_options` (
  `option_id` int NOT NULL,
  `meal_id` int NOT NULL,
  `option_group_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `option_label` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `option_value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_currency_adjustment` tinyint NOT NULL DEFAULT '0',
  `is_multi_valued` tinyint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meal_options`
--

INSERT INTO `meal_options` (`option_id`, `meal_id`, `option_group_name`, `option_label`, `option_value`, `is_currency_adjustment`, `is_multi_valued`) VALUES
(1, 1, 'Portion Size', 'Regular', NULL, 0, 0),
(2, 1, 'Portion Size', 'Large', '3.00', 1, 0),
(3, 1, 'Add-ons', 'Extra Parmesan', '1.50', 1, 0),
(4, 2, 'Size', '10 inch', NULL, 0, 0),
(5, 2, 'Size', '14 inch', '5.00', 1, 0),
(6, 3, 'Spice Level', 'Mild', NULL, 0, 0),
(7, 3, 'Spice Level', 'Medium', NULL, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int NOT NULL,
  `sender_id` int NOT NULL,
  `receiver_id` int NOT NULL,
  `order_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `message_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `order_number`, `message_text`, `is_read`, `created_at`) VALUES
(68, 2, 4, 'ORD-4CA5', 'sdf', 0, '2026-04-12 06:32:21'),
(69, 2, 4, 'ORD-8EEB', 'Hello', 0, '2026-04-18 12:49:30'),
(70, 53, 4, 'ORD-28F1', 'Hello', 0, '2026-04-19 07:26:01');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `user_role` enum('customer','chef','driver','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `order_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `user_role`, `title`, `message`, `is_read`, `order_id`, `created_at`) VALUES
(6, 2, 'customer', 'Order ORD-EA76 status updated', 'Order ORD-EA76 status changed to preparing.', 1, 57, '2026-04-19 03:25:50'),
(7, 4, 'chef', 'Order ORD-EA76 status updated', 'Order ORD-EA76 status changed to preparing.', 0, 57, '2026-04-19 03:25:50'),
(8, 2, 'customer', 'Order ORD-EA76 status updated', 'Order ORD-EA76 status changed to ready.', 1, 57, '2026-04-19 04:17:08'),
(9, 4, 'chef', 'Order ORD-EA76 status updated', 'Order ORD-EA76 status changed to ready.', 0, 57, '2026-04-19 04:17:08'),
(10, 2, 'customer', 'Order ORD-B235 status updated', 'Order ORD-B235 status changed to ready.', 1, 59, '2026-04-19 04:33:45'),
(11, 4, 'chef', 'Order ORD-B235 status updated', 'Order ORD-B235 status changed to ready.', 0, 59, '2026-04-19 04:33:45'),
(12, 4, 'chef', 'New Complaint Filed for Order ORD-7D99', 'A new complaint has been filed regarding order ORD-7D99. Please review the complaint details.', 0, NULL, '2026-04-19 05:38:25'),
(13, 53, 'customer', 'Order ORD-28F1 status updated', 'Order ORD-28F1 status changed to preparing.', 0, 87, '2026-04-19 07:40:07'),
(14, 2, 'customer', 'Order ORD-64B0 status updated', 'Order ORD-64B0 status changed to preparing.', 0, 86, '2026-04-19 07:40:12'),
(15, 53, 'customer', 'Order ORD-28F1 status updated', 'Order ORD-28F1 status changed to ready.', 0, 87, '2026-04-19 07:40:20'),
(16, 53, 'customer', 'Order ORD-28F1 status updated', 'Order ORD-28F1 status changed to delivered.', 0, 87, '2026-04-19 07:41:05'),
(17, 4, 'chef', 'New Complaint Filed for Order ORD-28F1', 'A new complaint has been filed regarding order ORD-28F1.', 0, NULL, '2026-04-19 07:43:43');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `order_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `customer_id` int NOT NULL,
  `cook_id` int NOT NULL,
  `delivery_agent_id` int DEFAULT NULL,
  `delivery_address_id` int DEFAULT NULL,
  `deliver_date` date DEFAULT NULL,
  `deliver_time` time DEFAULT NULL,
  `order_type` enum('one_time','scheduled','subscription') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'one_time',
  `delivery_method` enum('delivery','pickup') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `payment_method` enum('card','cash','wallet') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `order_status` enum('pending','confirmed','preparing','ready','picked_up','delivered','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `subtotal` decimal(10,2) NOT NULL,
  `delivery_fee` decimal(8,2) DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL,
  `delivery_instructions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `estimated_delivery_time` timestamp NULL DEFAULT NULL,
  `actual_delivery_time` timestamp NULL DEFAULT NULL,
  `lead_time_minutes` int DEFAULT NULL,
  `is_paid` tinyint(1) DEFAULT '0',
  `payment_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `cook_id`, `delivery_agent_id`, `delivery_address_id`, `deliver_date`, `deliver_time`, `order_type`, `delivery_method`, `payment_method`, `order_status`, `subtotal`, `delivery_fee`, `total_amount`, `delivery_instructions`, `estimated_delivery_time`, `actual_delivery_time`, `lead_time_minutes`, `is_paid`, `payment_id`, `created_at`, `updated_at`) VALUES
(50, 'ORD-8EEB', 2, 4, 43, 1, NULL, NULL, 'one_time', 'delivery', 'cash', 'delivered', 12.99, 300.00, 312.99, '', NULL, '2026-04-13 13:14:51', NULL, 0, NULL, '2026-04-13 12:52:27', '2026-04-18 20:40:29'),
(51, 'ORD-3543', 2, 4, 43, 1, NULL, NULL, 'one_time', 'delivery', 'cash', 'delivered', 12.99, 300.00, 312.99, '', NULL, '2026-04-13 19:28:36', NULL, 0, NULL, '2026-04-13 16:56:37', '2026-04-18 20:40:29'),
(52, 'ORD-1BD0', 2, 4, NULL, 1, NULL, NULL, 'one_time', 'delivery', 'cash', 'cancelled', 12.99, 300.00, 312.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-16 05:50:37', '2026-04-18 20:40:29'),
(53, 'ORD-9E71', 2, 4, 43, 1, NULL, NULL, 'one_time', 'delivery', 'cash', 'delivered', 12.99, 300.00, 312.99, '', NULL, '2026-04-17 08:41:42', NULL, 1, NULL, '2026-04-16 09:54:37', '2026-04-18 20:40:29'),
(54, 'ORD-FE70', 2, 5, 43, 1, NULL, NULL, 'one_time', 'delivery', 'card', 'delivered', 1140.00, 300.00, 1440.00, 'Leave at door', NULL, '2026-04-17 14:18:05', NULL, 0, NULL, '2026-04-17 13:29:30', '2026-04-18 20:40:29'),
(55, 'ORD-8F66', 44, 4, 43, 15, NULL, NULL, 'one_time', 'delivery', 'cash', 'delivered', 12.99, 300.00, 312.99, '', NULL, '2026-04-17 15:56:41', NULL, 0, NULL, '2026-04-17 15:45:25', '2026-04-17 15:56:41'),
(56, 'ORD-C03B', 44, 4, 43, 15, NULL, NULL, 'one_time', 'delivery', 'cash', 'delivered', 650.00, 300.00, 950.00, '', NULL, '2026-04-17 15:59:12', NULL, 0, NULL, '2026-04-17 15:58:37', '2026-04-18 20:40:29'),
(57, 'ORD-EA76', 2, 4, NULL, 16, NULL, NULL, 'one_time', 'delivery', 'cash', 'ready', 12.99, 300.00, 312.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 09:27:01', '2026-04-19 04:17:08'),
(58, 'ORD-5E19', 2, 5, NULL, 16, NULL, NULL, 'one_time', 'delivery', 'cash', 'pending', 740.00, 300.00, 1040.00, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 09:27:01', '2026-04-18 20:40:29'),
(59, 'ORD-B235', 2, 4, NULL, 17, NULL, NULL, 'one_time', 'delivery', 'cash', 'ready', 720.97, 0.00, 720.97, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 09:48:17', '2026-04-19 04:33:45'),
(60, 'ORD-6C4D', 2, 5, NULL, 17, NULL, NULL, 'one_time', 'delivery', 'cash', 'pending', 380.00, 0.00, 380.00, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 09:49:04', '2026-04-18 20:40:29'),
(61, 'ORD-7939', 2, 4, NULL, 17, NULL, NULL, 'one_time', 'delivery', 'cash', 'pending', 620.00, 0.00, 620.00, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 09:49:04', '2026-04-18 20:40:29'),
(62, 'ORD-0D16', 2, 4, NULL, 17, NULL, NULL, 'one_time', 'delivery', 'cash', 'pending', 632.99, 0.00, 632.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 09:55:08', '2026-04-18 20:40:29'),
(63, 'ORD-8DA4', 2, 5, NULL, NULL, NULL, NULL, 'one_time', 'delivery', 'cash', 'pending', 380.00, 0.00, 380.00, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 10:09:11', '2026-04-18 20:40:29'),
(64, 'ORD-BA68', 2, 4, NULL, NULL, NULL, NULL, 'one_time', 'delivery', 'cash', 'pending', 620.00, 0.00, 620.00, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 10:09:11', '2026-04-18 20:40:29'),
(65, 'ORD-BBAC', 2, 4, NULL, NULL, NULL, NULL, 'one_time', 'delivery', 'cash', 'pending', 12.99, 0.00, 12.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 10:44:36', '2026-04-18 20:40:29'),
(66, 'ORD-4DDB', 2, 4, NULL, NULL, NULL, NULL, 'one_time', 'delivery', 'card', 'pending', 12.99, 0.00, 12.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 10:45:29', '2026-04-18 20:40:29'),
(67, 'ORD-E054', 2, 4, NULL, NULL, NULL, NULL, 'one_time', 'delivery', 'card', 'pending', 12.99, 0.00, 12.99, '', NULL, NULL, NULL, 1, NULL, '2026-04-18 10:46:45', '2026-04-18 20:40:29'),
(68, 'ORD-81B9', 2, 4, NULL, NULL, NULL, NULL, 'one_time', 'delivery', 'cash', 'cancelled', 7.99, 0.00, 7.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 12:29:11', '2026-04-18 20:40:29'),
(69, 'ORD-E04D', 2, 4, NULL, 18, NULL, NULL, 'one_time', 'delivery', 'cash', 'pending', 657.99, 0.00, 657.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 14:29:58', '2026-04-18 20:40:29'),
(70, 'ORD-40E0', 2, 4, NULL, 18, NULL, NULL, 'one_time', 'delivery', 'card', 'pending', 7.99, 0.00, 7.99, '', NULL, NULL, NULL, 1, NULL, '2026-04-18 14:31:56', '2026-04-18 20:40:29'),
(71, 'ORD-6159', 2, 4, NULL, 18, NULL, NULL, 'one_time', 'delivery', 'card', 'pending', 680.00, 0.00, 680.00, '', NULL, NULL, NULL, 1, NULL, '2026-04-18 14:39:12', '2026-04-18 20:40:29'),
(72, 'ORD-5C8D', 2, 4, NULL, 18, NULL, NULL, 'one_time', 'delivery', 'cash', 'pending', 12.99, 0.00, 12.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 14:42:03', '2026-04-18 20:40:29'),
(73, 'ORD-D90A', 2, 4, NULL, 18, NULL, NULL, 'one_time', 'delivery', 'cash', 'pending', 12.99, 0.00, 12.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 14:43:21', '2026-04-18 20:40:29'),
(74, 'ORD-519D', 2, 4, NULL, NULL, NULL, NULL, 'one_time', 'delivery', 'cash', 'pending', 650.00, 0.00, 650.00, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 15:47:43', '2026-04-18 20:40:29'),
(75, 'ORD-8FE7', 2, 4, NULL, NULL, NULL, NULL, 'one_time', 'delivery', 'cash', 'pending', 650.00, 0.00, 650.00, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 15:47:59', '2026-04-18 20:40:29'),
(76, 'ORD-60F8', 2, 4, NULL, NULL, '2026-04-19', '12:32:00', 'scheduled', 'delivery', 'cash', 'pending', 14.99, 0.00, 14.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 15:55:58', '2026-04-18 20:40:29'),
(77, 'ORD-EF29', 2, 4, NULL, NULL, NULL, NULL, 'scheduled', 'delivery', 'cash', 'pending', 4760.00, 0.00, 4760.00, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 17:53:57', '2026-04-18 20:40:29'),
(78, 'ORD-E864', 2, 4, NULL, NULL, NULL, NULL, 'scheduled', 'delivery', 'cash', 'pending', 4760.00, 0.00, 4760.00, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 17:59:56', '2026-04-18 20:40:29'),
(79, 'ORD-4321', 2, 4, 52, NULL, NULL, NULL, 'scheduled', 'delivery', 'cash', 'delivered', 4760.00, 0.00, 4760.00, '', NULL, '2026-04-18 20:35:10', NULL, 0, NULL, '2026-04-18 17:59:59', '2026-04-18 20:40:29'),
(80, 'ORD-1DD4', 2, 4, NULL, NULL, NULL, NULL, 'scheduled', 'delivery', 'cash', 'pending', 4760.00, 0.00, 4760.00, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 18:00:50', '2026-04-18 20:40:29'),
(81, 'ORD-1E97', 2, 4, NULL, NULL, NULL, NULL, 'scheduled', 'delivery', 'cash', 'pending', 4760.00, 0.00, 4760.00, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 18:00:54', '2026-04-18 20:40:29'),
(82, 'ORD-4B83', 2, 4, NULL, NULL, NULL, NULL, 'scheduled', 'delivery', 'cash', 'pending', 4760.00, 0.00, 4760.00, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 18:04:38', '2026-04-18 20:40:29'),
(83, 'ORD-110D', 2, 4, NULL, NULL, NULL, NULL, 'one_time', 'delivery', 'cash', 'pending', 14.99, 0.00, 14.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-18 18:10:26', '2026-04-18 20:40:29'),
(84, 'ORD-9177', 2, 4, NULL, 19, NULL, NULL, 'one_time', 'pickup', 'cash', 'pending', 12.99, 0.00, 12.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-19 03:24:29', '2026-04-19 03:24:29'),
(85, 'ORD-7D99', 2, 4, NULL, 19, NULL, NULL, 'one_time', 'pickup', 'cash', 'pending', 7.99, 0.00, 7.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-19 04:54:57', '2026-04-19 04:54:57'),
(86, 'ORD-64B0', 2, 4, NULL, 19, NULL, NULL, 'one_time', 'pickup', 'cash', 'preparing', 12.99, 0.00, 12.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-19 06:26:38', '2026-04-19 07:40:12'),
(87, 'ORD-28F1', 53, 4, NULL, 20, NULL, NULL, 'one_time', 'pickup', 'cash', 'delivered', 700.00, 0.00, 700.00, '', NULL, NULL, NULL, 1, NULL, '2026-04-19 07:25:37', '2026-04-19 07:41:05'),
(88, 'ORD-C87D', 53, 4, NULL, 20, NULL, NULL, 'one_time', 'delivery', 'card', 'pending', 700.00, 300.00, 1000.00, '', NULL, NULL, NULL, 1, NULL, '2026-04-19 07:53:21', '2026-04-19 07:53:21'),
(89, 'ORD-A7A2', 2, 4, NULL, 19, NULL, NULL, 'one_time', 'pickup', 'cash', 'pending', 700.00, 0.00, 700.00, '', NULL, NULL, NULL, 0, NULL, '2026-04-19 08:29:42', '2026-04-19 08:29:42');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `meal_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `unit_price` decimal(8,2) NOT NULL,
  `customization_requests` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `subtotal` decimal(10,2) NOT NULL,
  `deliver_date` date DEFAULT NULL,
  `deliver_time` time DEFAULT NULL,
  `order_item_status` enum('pending','preparing','ready','picked_up','delivered') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `meal_id`, `quantity`, `unit_price`, `customization_requests`, `subtotal`, `deliver_date`, `deliver_time`, `order_item_status`, `created_at`) VALUES
(65, 50, 2, 1, 12.99, '', 12.99, NULL, NULL, 'pending', '2026-04-13 12:52:27'),
(66, 51, 2, 1, 12.99, '', 12.99, NULL, NULL, 'pending', '2026-04-13 16:56:37'),
(67, 52, 2, 1, 12.99, '', 12.99, NULL, NULL, 'pending', '2026-04-16 05:50:37'),
(68, 53, 2, 1, 12.99, '', 12.99, NULL, NULL, 'ready', '2026-04-16 09:54:37'),
(69, 54, 23, 3, 380.00, 'Dont add salt', 1140.00, NULL, NULL, 'ready', '2026-04-17 13:29:30'),
(70, 55, 2, 1, 12.99, '', 12.99, '2026-04-19', '12:12:00', 'ready', '2026-04-17 15:45:25'),
(71, 56, 16, 1, 650.00, '', 650.00, NULL, NULL, 'ready', '2026-04-17 15:58:37'),
(72, 57, 2, 1, 12.99, '', 12.99, NULL, NULL, 'ready', '2026-04-18 09:27:01'),
(73, 58, 19, 1, 420.00, '', 420.00, NULL, NULL, 'pending', '2026-04-18 09:27:01'),
(74, 58, 25, 1, 320.00, '', 320.00, NULL, NULL, 'pending', '2026-04-18 09:27:01'),
(75, 59, 1, 1, 14.99, '', 14.99, NULL, NULL, 'ready', '2026-04-18 09:48:17'),
(76, 59, 2, 2, 12.99, '', 25.98, NULL, NULL, 'ready', '2026-04-18 09:48:17'),
(77, 59, 22, 1, 680.00, '', 680.00, NULL, NULL, 'ready', '2026-04-18 09:48:17'),
(78, 60, 23, 1, 380.00, '', 380.00, NULL, NULL, 'pending', '2026-04-18 09:49:04'),
(79, 61, 24, 1, 620.00, '', 620.00, NULL, NULL, 'pending', '2026-04-18 09:49:04'),
(80, 62, 2, 1, 12.99, '', 12.99, NULL, NULL, 'pending', '2026-04-18 09:55:08'),
(81, 62, 24, 1, 620.00, '', 620.00, NULL, NULL, 'pending', '2026-04-18 09:55:08'),
(82, 63, 23, 1, 380.00, '', 380.00, NULL, NULL, 'pending', '2026-04-18 10:09:11'),
(83, 64, 24, 1, 620.00, '', 620.00, NULL, NULL, 'pending', '2026-04-18 10:09:11'),
(84, 65, 2, 1, 12.99, '', 12.99, NULL, NULL, 'pending', '2026-04-18 10:44:36'),
(85, 66, 2, 1, 12.99, '', 12.99, NULL, NULL, 'pending', '2026-04-18 10:45:29'),
(86, 67, 2, 1, 12.99, '', 12.99, NULL, NULL, 'pending', '2026-04-18 10:46:45'),
(87, 68, 5, 1, 7.99, '', 7.99, NULL, NULL, 'pending', '2026-04-18 12:29:11'),
(88, 69, 5, 1, 7.99, '', 7.99, NULL, NULL, 'pending', '2026-04-18 14:29:58'),
(89, 69, 16, 1, 650.00, '', 650.00, NULL, NULL, 'pending', '2026-04-18 14:29:58'),
(90, 70, 5, 1, 7.99, '', 7.99, NULL, NULL, 'pending', '2026-04-18 14:31:56'),
(91, 71, 22, 1, 680.00, '', 680.00, NULL, NULL, 'pending', '2026-04-18 14:39:12'),
(92, 72, 2, 1, 12.99, '', 12.99, NULL, NULL, 'pending', '2026-04-18 14:42:03'),
(93, 73, 2, 1, 12.99, '', 12.99, NULL, NULL, 'pending', '2026-04-18 14:43:21'),
(94, 74, 16, 1, 650.00, '', 650.00, '2026-04-19', '21:21:00', 'pending', '2026-04-18 15:47:43'),
(95, 75, 16, 1, 650.00, '', 650.00, '2026-04-19', '21:21:00', 'pending', '2026-04-18 15:47:59'),
(96, 76, 1, 1, 14.99, '', 14.99, '2026-04-19', '12:32:00', 'pending', '2026-04-18 15:55:58'),
(97, 77, 22, 7, 680.00, '', 4760.00, NULL, NULL, 'pending', '2026-04-18 17:53:57'),
(98, 78, 22, 7, 680.00, '', 4760.00, NULL, NULL, 'pending', '2026-04-18 17:59:56'),
(99, 79, 22, 7, 680.00, '', 4760.00, NULL, NULL, 'pending', '2026-04-18 17:59:59'),
(100, 80, 22, 7, 680.00, '', 4760.00, NULL, NULL, 'pending', '2026-04-18 18:00:50'),
(101, 81, 22, 7, 680.00, '', 4760.00, NULL, NULL, 'pending', '2026-04-18 18:00:54'),
(102, 82, 22, 7, 680.00, '', 4760.00, NULL, NULL, 'pending', '2026-04-18 18:04:38'),
(103, 83, 1, 1, 14.99, '', 14.99, NULL, NULL, 'pending', '2026-04-18 18:10:26'),
(104, 84, 2, 1, 12.99, '', 12.99, NULL, NULL, 'pending', '2026-04-19 03:24:29'),
(105, 85, 5, 1, 7.99, '', 7.99, NULL, NULL, 'pending', '2026-04-19 04:54:58'),
(106, 86, 2, 1, 12.99, '', 12.99, NULL, NULL, 'preparing', '2026-04-19 06:26:38'),
(107, 87, 17, 1, 700.00, '', 700.00, NULL, NULL, 'ready', '2026-04-19 07:25:38'),
(108, 88, 17, 1, 700.00, '', 700.00, NULL, NULL, 'pending', '2026-04-19 07:53:21'),
(109, 89, 17, 1, 700.00, '', 700.00, NULL, NULL, 'pending', '2026-04-19 08:29:42');

-- --------------------------------------------------------

--
-- Table structure for table `order_status_history`
--

CREATE TABLE `order_status_history` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `status` enum('pending','confirmed','preparing','ready','picked_up','delivered','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_status_history`
--

INSERT INTO `order_status_history` (`id`, `order_id`, `status`, `notes`, `created_at`) VALUES
(44, 50, 'pending', NULL, '2026-04-13 12:52:27'),
(45, 50, 'ready', 'Driver accepted the delivery', '2026-04-13 13:12:09'),
(46, 50, 'picked_up', 'Order picked up from restaurant', '2026-04-13 13:14:34'),
(47, 50, 'delivered', 'Delivery completed by driver', '2026-04-13 13:14:51'),
(48, 51, 'pending', NULL, '2026-04-13 16:56:37'),
(49, 51, 'ready', 'Driver accepted the delivery', '2026-04-13 17:07:33'),
(50, 51, 'picked_up', 'Order picked up from restaurant', '2026-04-13 19:27:19'),
(51, 51, 'delivered', 'Delivery completed by driver', '2026-04-13 19:28:36'),
(52, 52, 'pending', NULL, '2026-04-16 05:50:37'),
(53, 53, 'pending', NULL, '2026-04-16 09:54:37'),
(54, 53, 'ready', 'Driver accepted the delivery', '2026-04-17 08:39:01'),
(55, 53, 'picked_up', 'Order picked up from restaurant', '2026-04-17 08:40:54'),
(56, 53, 'delivered', 'Delivery completed by driver', '2026-04-17 08:41:42'),
(57, 54, 'pending', NULL, '2026-04-17 13:29:30'),
(58, 54, 'ready', 'Driver accepted the delivery', '2026-04-17 14:17:16'),
(59, 54, 'picked_up', 'Order picked up from restaurant', '2026-04-17 14:17:58'),
(60, 54, 'delivered', 'Delivery completed by driver', '2026-04-17 14:18:05'),
(61, 55, 'pending', NULL, '2026-04-17 15:45:25'),
(62, 55, 'ready', 'Driver accepted the delivery', '2026-04-17 15:55:14'),
(63, 55, 'picked_up', 'Order picked up from restaurant', '2026-04-17 15:55:32'),
(64, 55, 'delivered', 'Delivery completed by driver', '2026-04-17 15:56:41'),
(65, 56, 'pending', NULL, '2026-04-17 15:58:37'),
(66, 56, 'ready', 'Driver accepted the delivery', '2026-04-17 15:59:01'),
(67, 56, 'picked_up', 'Order picked up from restaurant', '2026-04-17 15:59:06'),
(68, 56, 'delivered', 'Delivery completed by driver', '2026-04-17 15:59:12'),
(69, 57, 'pending', NULL, '2026-04-18 09:27:01'),
(70, 58, 'pending', NULL, '2026-04-18 09:27:01'),
(71, 59, 'pending', NULL, '2026-04-18 09:48:17'),
(72, 60, 'pending', NULL, '2026-04-18 09:49:04'),
(73, 61, 'pending', NULL, '2026-04-18 09:49:04'),
(74, 62, 'pending', NULL, '2026-04-18 09:55:08'),
(75, 63, 'pending', NULL, '2026-04-18 10:09:11'),
(76, 64, 'pending', NULL, '2026-04-18 10:09:11'),
(77, 65, 'pending', NULL, '2026-04-18 10:44:36'),
(78, 66, 'pending', NULL, '2026-04-18 10:45:29'),
(79, 67, 'pending', NULL, '2026-04-18 10:46:45'),
(80, 53, 'delivered', NULL, '2026-04-18 11:21:56'),
(81, 53, 'delivered', NULL, '2026-04-18 12:02:09'),
(82, 68, 'pending', NULL, '2026-04-18 12:29:11'),
(83, 69, 'pending', NULL, '2026-04-18 14:29:58'),
(84, 70, 'pending', NULL, '2026-04-18 14:31:56'),
(85, 71, 'pending', NULL, '2026-04-18 14:39:12'),
(86, 72, 'pending', NULL, '2026-04-18 14:42:03'),
(87, 73, 'pending', NULL, '2026-04-18 14:43:21'),
(88, 74, 'pending', NULL, '2026-04-18 15:47:43'),
(89, 75, 'pending', NULL, '2026-04-18 15:47:59'),
(90, 76, 'pending', NULL, '2026-04-18 15:55:58'),
(91, 77, 'pending', NULL, '2026-04-18 17:53:57'),
(92, 78, 'pending', NULL, '2026-04-18 17:59:56'),
(93, 79, 'pending', NULL, '2026-04-18 17:59:59'),
(94, 80, 'pending', NULL, '2026-04-18 18:00:50'),
(95, 81, 'pending', NULL, '2026-04-18 18:00:54'),
(96, 82, 'pending', NULL, '2026-04-18 18:04:38'),
(97, 83, 'pending', NULL, '2026-04-18 18:10:26'),
(98, 79, 'ready', 'Driver accepted the delivery', '2026-04-18 20:34:52'),
(99, 79, 'picked_up', 'Order picked up from restaurant', '2026-04-18 20:35:09'),
(100, 79, 'delivered', 'Delivery completed by driver', '2026-04-18 20:35:10'),
(101, 84, 'pending', NULL, '2026-04-19 03:24:29'),
(102, 85, 'pending', NULL, '2026-04-19 04:54:57'),
(103, 86, 'pending', NULL, '2026-04-19 06:26:38'),
(104, 87, 'pending', NULL, '2026-04-19 07:25:38'),
(105, 87, 'delivered', NULL, '2026-04-19 07:41:05'),
(106, 88, 'pending', NULL, '2026-04-19 07:53:21'),
(107, 89, 'pending', NULL, '2026-04-19 08:29:42');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int NOT NULL,
  `order_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `reviewer_type` enum('customer','cook','driver') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `reviewer_id` int NOT NULL,
  `reviewee_type` enum('customer','cook','driver','meal') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `reviewee_id` int NOT NULL,
  `rating` int NOT NULL,
  `review_text` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `order_number`, `reviewer_type`, `reviewer_id`, `reviewee_type`, `reviewee_id`, `rating`, `review_text`, `created_at`) VALUES
(97, 'ORD-9E71', 'customer', 2, 'cook', 4, 4, 'dsfdsf', '2026-04-17 20:13:35'),
(98, 'ORD-FE70', 'customer', 2, 'cook', 5, 3, 'Good chef', '2026-04-17 20:19:50'),
(110, 'ORD-FE70', 'customer', 2, 'driver', 43, 3, '', '2026-04-18 06:45:16'),
(113, 'ORD-FE70', 'customer', 2, 'meal', 23, 5, '', '2026-04-18 16:50:42'),
(115, 'ORD-28F1', 'customer', 53, 'cook', 4, 1, 'Bad', '2026-04-19 07:45:22');

-- --------------------------------------------------------

--
-- Table structure for table `subscription_plans`
--

CREATE TABLE `subscription_plans` (
  `id` int NOT NULL,
  `customer_id` int NOT NULL,
  `meal_id` int NOT NULL,
  `plan_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `frequency` enum('daily','weekly','monthly') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `delivery_days` set('monday','tuesday','wednesday','thursday','friday','saturday','sunday') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `next_delivery_date` date DEFAULT NULL,
  `total_deliveries` int DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int NOT NULL,
  `setting_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `setting_value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_by`, `updated_at`) VALUES
(1, 'commission_rate_cook', '0.15', 'Commission rate for cooks (15%)', 1, '2025-12-29 06:01:09'),
(2, 'commission_rate_delivery', '0.10', 'Commission rate for delivery agents (10%)', 1, '2025-12-29 06:01:09'),
(3, 'default_delivery_fee', '300', 'Default delivery fee', 1, '2026-02-04 17:04:29'),
(4, 'free_delivery_threshold', '25.00', 'Minimum order amount for free delivery', 1, '2025-12-29 06:01:09'),
(5, 'max_delivery_distance', '10.00', 'Maximum delivery distance in kilometers', 1, '2025-12-29 06:01:09'),
(8, 'min_password_length', '8', 'Minimum password length', NULL, '2026-04-18 18:16:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_role` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '''customer''',
  `is_active` tinyint(1) DEFAULT '1',
  `is_banned` tinyint(1) DEFAULT '0',
  `is_setup` tinyint(1) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `username`, `password_hash`, `phone`, `user_role`, `is_active`, `is_banned`, `is_setup`, `created_at`, `updated_at`) VALUES
(1, 'admin@homeplate.com', 'admin', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0001', 'admin', 1, 0, 1, '2025-12-29 06:01:09', '2025-12-29 06:01:09'),
(2, 'nisura@mail.com', 'nisura', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '55555', 'customer', 1, 0, 1, '2025-12-29 06:01:09', '2026-04-18 18:56:28'),
(3, 'kalana@mail.com', 'david', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0003', 'customer', 1, 0, 1, '2025-12-29 06:01:09', '2026-01-05 04:53:19'),
(4, 'radeesh@mail.com', 'chefmario', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0004', 'chef', 1, 0, 1, '2025-12-29 06:01:09', '2026-01-05 04:53:28'),
(5, 'radeesh2@mail.com', 'chefemma', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0005', 'chef', 1, 0, 1, '2025-12-29 06:01:09', '2026-01-05 04:53:35'),
(6, 'kasun@mail.com', 'drivermike', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0006', 'driver', 1, 0, 1, '2025-12-29 06:01:09', '2026-04-13 19:31:18'),
(7, 'kasun2@mail.com', 'driverlisa', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0007', 'driver', 1, 0, 1, '2025-12-29 06:01:09', '2026-04-13 19:31:22'),
(36, 'cus2@mail.com', 'cus2', '$2y$10$LoqzrIXN4zwiuLbNa0p8guSqzeO8sX4ZBwZau2WocbiQUN88Yt56q', NULL, 'customer', 1, 0, 0, '2026-02-04 15:57:26', '2026-02-04 15:57:26'),
(40, 'chef@mail.com', 'chef', '$2y$10$.xW1Ov7znUJCpCJOrgzMWOKk8bCiIsI36DHyA4WXFtmk0LtbS4JcO', NULL, 'chef', 1, 0, 0, '2026-02-04 16:06:37', '2026-02-04 16:06:37'),
(43, 'driver@mail.com', 'driver', '$2y$10$8W.3H2rfjJzzuIKiGseKVe4LPX1fmLkujBlmivSjK5f/ZjTZvzYoK', NULL, 'driver', 1, 0, 0, '2026-04-13 12:48:03', '2026-04-13 19:31:25'),
(44, 'customer@mail.com', 'customer', '$2y$10$EyceSZZL62moTVOGb5QnMO4WB5ooly8i09mMkDnudWkAlF4J/2ox2', NULL, 'customer', 1, 0, 0, '2026-04-17 15:43:17', '2026-04-17 15:43:17'),
(46, 'chef22@mail.com', 'chef22', '$2y$10$zELQtSoouIhkrEzwVV4gvesanrGlZaMIv11np3lMRUSwunORbALkK', NULL, 'chef', 1, 0, 0, '2026-04-17 16:48:49', '2026-04-17 16:48:49'),
(47, 'cus@mail.com', 'cus', '$2y$10$2bOZRnOfxhttpOGtvTDH8uOASt7ZDbIOTTsJ8mdG5WYdTABMT.gni', NULL, 'customer', 1, 0, 0, '2026-04-18 19:07:19', '2026-04-18 19:07:19'),
(48, 'sdf@df.dsf', 'sdf', '$2y$10$5h2ACckJYI00UXrViFzRe.pTK4P5xQmggNJURc2SWSMaOkt9caykK', NULL, 'customer', 1, 0, 0, '2026-04-18 19:54:45', '2026-04-18 19:54:45'),
(49, 'asdasd@dfsf.df', 'asdasd', '$2y$10$vyWjpyRe86APcmKVLRTwTeD7KrtAcoUdcXq4MkGorkaPASY4yEm/S', NULL, 'customer', 1, 0, 0, '2026-04-18 20:04:37', '2026-04-18 20:04:37'),
(50, 'newcustomer@mail.com', 'newcustomer', '$2y$10$e8VzoasSs3RWy/gbwLL0meR.hKbaZPWLBM297LOdOTyEW9rjy/CFW', NULL, 'customer', 1, 0, 0, '2026-04-18 20:20:51', '2026-04-18 20:20:51'),
(51, 'test@mail.com', 'test', '$2y$10$XebhcrizhHkcElVsxRszS.I9AlvGx.30EIbBmtobSiFEojNlQ1KJy', NULL, 'driver', 1, 0, 0, '2026-04-18 20:26:31', '2026-04-18 20:26:31'),
(52, 'newdriver@mail.com', 'newdriver', '$2y$10$Q3OcQAvSgniWfPXqgearOetSBj8Dqp/Ndzl.Hbh6JdUA81H5zIa32', NULL, 'driver', 1, 0, 0, '2026-04-18 20:31:08', '2026-04-18 20:31:08'),
(53, 'newcus@mail.com', 'newcus', '$2y$10$KktTveMt.xJL5V0XkeskguuRUrDtlzEkCwxOATUMwIadALVQr8igO', '0777777777', 'customer', 1, 0, 0, '2026-04-19 06:27:38', '2026-04-19 06:28:07'),
(55, 'sfsdf@dsf.sdf', 'sfsdf', '$2y$10$Ed9m4IA8naqYM0Q51MTYP.8H9DvEECJWRefrE1rbhkQP9jllW.cBu', NULL, 'chef', 1, 0, 0, '2026-04-19 08:15:54', '2026-04-19 08:15:54');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `role` enum('customer','cook','admin','driver') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`id`, `user_id`, `role`, `is_active`, `created_at`) VALUES
(1, 1, 'admin', 1, '2025-12-29 06:01:09'),
(2, 2, 'customer', 1, '2025-12-29 06:01:09'),
(3, 3, 'customer', 1, '2025-12-29 06:01:09'),
(4, 4, 'cook', 1, '2025-12-29 06:01:09'),
(5, 5, 'cook', 1, '2025-12-29 06:01:09'),
(6, 6, 'driver', 1, '2025-12-29 06:01:09'),
(7, 7, 'driver', 1, '2025-12-29 06:01:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `resolved_by` (`resolved_by`);

--
-- Indexes for table `cook_availability`
--
ALTER TABLE `cook_availability`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cook_date` (`cook_id`,`date`);

--
-- Indexes for table `cook_earnings`
--
ALTER TABLE `cook_earnings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cook_id` (`cook_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `cook_profiles`
--
ALTER TABLE `cook_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `customer_cart`
--
ALTER TABLE `customer_cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_customer_meal` (`customer_id`,`meal_id`),
  ADD KEY `meal_id` (`meal_id`);

--
-- Indexes for table `customer_payment_methods`
--
ALTER TABLE `customer_payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `customer_profiles`
--
ALTER TABLE `customer_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `delivery_earnings`
--
ALTER TABLE `delivery_earnings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `delivery_agent_id` (`delivery_agent_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `delivery_fee_rates`
--
ALTER TABLE `delivery_fee_rates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `delivery_profiles`
--
ALTER TABLE `delivery_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `delivery_vehicles`
--
ALTER TABLE `delivery_vehicles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `delivery_agent_id` (`delivery_agent_id`);

--
-- Indexes for table `meals`
--
ALTER TABLE `meals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_meals_cook` (`cook_id`),
  ADD KEY `idx_meals_category` (`category_id`),
  ADD KEY `idx_meals_featured` (`is_featured`);

--
-- Indexes for table `meal_images`
--
ALTER TABLE `meal_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `meal_id` (`meal_id`);

--
-- Indexes for table `meal_options`
--
ALTER TABLE `meal_options`
  ADD PRIMARY KEY (`option_id`),
  ADD KEY `meal_options_ibfk_1` (`meal_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_number`),
  ADD KEY `idx_messages_participants` (`sender_id`,`receiver_id`),
  ADD KEY `messages_ibfk_2` (`receiver_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `idx_notifications_user` (`user_id`,`is_read`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `delivery_agent_id` (`delivery_agent_id`),
  ADD KEY `delivery_address_id` (`delivery_address_id`),
  ADD KEY `idx_orders_customer` (`customer_id`),
  ADD KEY `idx_orders_cook` (`cook_id`),
  ADD KEY `idx_orders_status` (`order_status`),
  ADD KEY `idx_orders_created_at` (`created_at`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `meal_id` (`meal_id`);

--
-- Indexes for table `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`,`reviewee_type`,`reviewee_id`) USING BTREE,
  ADD UNIQUE KEY `order_number_2` (`order_number`,`reviewer_id`,`reviewee_type`,`reviewee_id`),
  ADD KEY `idx_ratings_reviewee` (`reviewee_type`,`reviewee_id`),
  ADD KEY `ratings_ibfk_1` (`reviewee_id`),
  ADD KEY `ratings_ibfk_2` (`reviewer_id`);

--
-- Indexes for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `meal_id` (`meal_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_email` (`email`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_role` (`user_id`,`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `cook_availability`
--
ALTER TABLE `cook_availability`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cook_earnings`
--
ALTER TABLE `cook_earnings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cook_profiles`
--
ALTER TABLE `cook_profiles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `customer_cart`
--
ALTER TABLE `customer_cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=229;

--
-- AUTO_INCREMENT for table `customer_payment_methods`
--
ALTER TABLE `customer_payment_methods`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_profiles`
--
ALTER TABLE `customer_profiles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `delivery_earnings`
--
ALTER TABLE `delivery_earnings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_fee_rates`
--
ALTER TABLE `delivery_fee_rates`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `delivery_profiles`
--
ALTER TABLE `delivery_profiles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `delivery_vehicles`
--
ALTER TABLE `delivery_vehicles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `meals`
--
ALTER TABLE `meals`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `meal_images`
--
ALTER TABLE `meal_images`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `meal_options`
--
ALTER TABLE `meal_options`
  MODIFY `option_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT for table `order_status_history`
--
ALTER TABLE `order_status_history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- AUTO_INCREMENT for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  ADD CONSTRAINT `admin_activity_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_number`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `complaints_ibfk_2` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `cook_availability`
--
ALTER TABLE `cook_availability`
  ADD CONSTRAINT `cook_availability_ibfk_1` FOREIGN KEY (`cook_id`) REFERENCES `cook_profiles` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `cook_earnings`
--
ALTER TABLE `cook_earnings`
  ADD CONSTRAINT `cook_earnings_ibfk_1` FOREIGN KEY (`cook_id`) REFERENCES `cook_profiles` (`user_id`),
  ADD CONSTRAINT `cook_earnings_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Constraints for table `cook_profiles`
--
ALTER TABLE `cook_profiles`
  ADD CONSTRAINT `cook_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD CONSTRAINT `customer_addresses_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_profiles` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_cart`
--
ALTER TABLE `customer_cart`
  ADD CONSTRAINT `customer_cart_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_profiles` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `customer_cart_ibfk_2` FOREIGN KEY (`meal_id`) REFERENCES `meals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_payment_methods`
--
ALTER TABLE `customer_payment_methods`
  ADD CONSTRAINT `customer_payment_methods_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_profiles` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_profiles`
--
ALTER TABLE `customer_profiles`
  ADD CONSTRAINT `customer_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `delivery_earnings`
--
ALTER TABLE `delivery_earnings`
  ADD CONSTRAINT `delivery_earnings_ibfk_1` FOREIGN KEY (`delivery_agent_id`) REFERENCES `delivery_profiles` (`id`),
  ADD CONSTRAINT `delivery_earnings_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Constraints for table `delivery_profiles`
--
ALTER TABLE `delivery_profiles`
  ADD CONSTRAINT `delivery_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `delivery_vehicles`
--
ALTER TABLE `delivery_vehicles`
  ADD CONSTRAINT `delivery_vehicles_ibfk_1` FOREIGN KEY (`delivery_agent_id`) REFERENCES `delivery_profiles` (`user_id`) ON DELETE CASCADE ON UPDATE RESTRICT;

--
-- Constraints for table `meals`
--
ALTER TABLE `meals`
  ADD CONSTRAINT `meals_ibfk_1` FOREIGN KEY (`cook_id`) REFERENCES `cook_profiles` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `meals_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `meal_images`
--
ALTER TABLE `meal_images`
  ADD CONSTRAINT `meal_images_ibfk_1` FOREIGN KEY (`meal_id`) REFERENCES `meals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meal_options`
--
ALTER TABLE `meal_options`
  ADD CONSTRAINT `meal_options_ibfk_1` FOREIGN KEY (`meal_id`) REFERENCES `meals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`order_number`) REFERENCES `orders` (`order_number`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `messages_ibfk_3` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_profiles` (`user_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`cook_id`) REFERENCES `cook_profiles` (`user_id`),
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`delivery_agent_id`) REFERENCES `delivery_profiles` (`user_id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`meal_id`) REFERENCES `meals` (`id`);

--
-- Constraints for table `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD CONSTRAINT `order_status_history_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`order_number`) REFERENCES `orders` (`order_number`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  ADD CONSTRAINT `subscription_plans_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_profiles` (`id`),
  ADD CONSTRAINT `subscription_plans_ibfk_2` FOREIGN KEY (`meal_id`) REFERENCES `meals` (`id`);

--
-- Constraints for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD CONSTRAINT `system_settings_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
