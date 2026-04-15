-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 10, 2026 at 05:31 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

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
(7, 'Indian', 'Traditional Indian cuisine', 'category_1.png', 1, '2025-12-29 06:01:09');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int NOT NULL,
  `complainant_id` int NOT NULL,
  `complaint_against_type` enum('customer','cook','driver','meal') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `complaint_against_id` int DEFAULT NULL,
  `order_id` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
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
(1, 2, 'cook', 4, 'ORD20251229001', 'sdfsd', 'open', NULL, NULL, NULL, '2026-01-28 13:48:48', '2026-01-28 13:48:48'),
(2, 2, 'cook', 4, 'ORD20251229001', 'dfsd', 'open', NULL, NULL, NULL, '2026-01-28 13:49:13', '2026-01-28 13:49:13'),
(3, 2, 'cook', 5, 'ORD-BEDF', 'ciom=plaint', 'open', NULL, NULL, NULL, '2026-02-04 14:39:59', '2026-02-04 14:39:59'),
(4, 2, 'meal', 3, 'ORD-BEDF', 'ygygy', 'open', NULL, NULL, NULL, '2026-02-11 06:47:15', '2026-02-11 06:47:15');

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
  `bio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `specialties` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `experience_years` int DEFAULT NULL,
  `kitchen_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_online` tinyint(1) DEFAULT '0',
  `account_balance` decimal(10,2) DEFAULT '0.00',
  `hygiene_inspection_status` enum('pending','approved','rejected','expired') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'pending',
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

INSERT INTO `cook_profiles` (`id`, `user_id`, `business_name`, `first_name`, `last_name`, `profile_image`, `bio`, `specialties`, `experience_years`, `kitchen_address`, `is_online`, `account_balance`, `hygiene_inspection_status`, `hygiene_inspection_date`, `hygiene_certificate`, `rating_average`, `ratings_count`, `total_orders`, `created_at`, `updated_at`) VALUES
(1, 4, 'Mario\'s Italian Kitchen', 'Mario', 'Rossi', 'default_kitchen_pic.jpg', 'Authentic Italian chef with 15 years of experience', 'Italian, Pasta, Pizza', 15, 'Homagama', 1, 0.00, 'approved', NULL, NULL, 4.00, 1, 0, '2025-12-29 06:01:09', '2026-02-04 14:39:01'),
(2, 5, 'Emma\'s Asian Fusion', 'Emma', 'Chen', 'default_kitchen_pic.jpg', 'Specializing in Asian fusion cuisine', 'Chinese, Thai, Japanese', 10, 'Maharagama', 1, 0.00, 'approved', NULL, NULL, 3.00, 1, 0, '2025-12-29 06:01:09', '2026-02-11 06:47:43'),
(18, 40, 'sdfsdf', 'sdfs', 'fsdfs', NULL, '', NULL, 21, 'sdfsfdf, sfsdf', 0, 0.00, 'pending', NULL, NULL, 0.00, 0, 0, '2026-02-04 16:07:57', '2026-02-04 16:07:57');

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
(1, 2, '789 Main Street', 'Apt 4B', 'Food City', 'FC', '12345', 'USA', 40.74880000, -73.98560000, 1, '2025-12-29 06:01:09'),
(2, 2, '321 Oak Avenue', NULL, 'Food City', 'FC', '12346', 'USA', 40.75890000, -73.98510000, 0, '2025-12-29 06:01:09'),
(3, 3, '555 Elm Street', 'Suite 200', 'Food City', 'FC', '12347', 'USA', 40.73080000, -73.99750000, 1, '2025-12-29 06:01:09');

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
(11, 36, NULL, NULL, NULL, NULL, '2026-02-04 15:57:26', '2026-02-04 15:57:26');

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
  `vehicle_type` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `vehicle_plate` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `vehicle_label` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `insuarance_number` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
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
(1, 6, 'Mahinda', 'Rajapaksha', NULL, '555-0006', 'bike', 'ABC-2121', 'Bajaj Pulsar', NULL, 1, 40.71280000, -74.00600000, 0.00, 5.00, 1, 0, '2025-12-29 06:01:09', '2026-02-16 03:37:35'),
(2, 7, 'Lisa', 'Martinez', NULL, '555-0007', NULL, NULL, NULL, NULL, 1, 40.73060000, -73.93520000, 0.00, 4.85, 0, 0, '2025-12-29 06:01:09', '2025-12-29 06:01:09'),
(4, 39, NULL, NULL, NULL, '231', NULL, NULL, NULL, NULL, 0, NULL, NULL, 0.00, 0.00, NULL, 0, '2026-02-04 16:05:22', '2026-02-04 16:05:22');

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

--
-- Dumping data for table `delivery_vehicles`
--

INSERT INTO `delivery_vehicles` (`id`, `delivery_agent_id`, `vehicle_type`, `vehicle_make`, `vehicle_model`, `license_plate`, `insurance_number`, `insurance_expiry`, `is_active`, `created_at`) VALUES
(7, 39, 'car', NULL, NULL, '1231', NULL, NULL, 1, '2026-02-04 16:05:22');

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
  `image` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `prep_time` int NOT NULL,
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

INSERT INTO `meals` (`id`, `cook_id`, `category_id`, `name`, `description`, `image`, `price`, `prep_time`, `serves`, `available_days`, `max_orders`, `is_active`, `is_featured`, `featured_until`, `daily_limit`, `current_orders_count`, `rating_average`, `ratings_count`, `total_orders`, `boost_expires_at`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 'Spaghetti Carbonara', 'Classic Italian pasta with creamy egg sauce and crispy bacon', 'Grilled-Chicken.jpg', 14.99, 25, 2, '1000001', 20, 1, 1, NULL, 15, 0, 4.00, 1, 0, NULL, '2025-12-29 06:01:09', '2026-03-31 09:42:26'),
(2, 4, 1, 'Margherita Pizza', 'Traditional pizza with fresh mozzarella, tomatoes, and basil', 'grilled-salmon.jpg', 12.99, 20, 2, '0000001', 25, 1, 0, NULL, 20, 0, 4.85, 0, 0, NULL, '2025-12-29 06:01:09', '2026-03-31 09:42:10'),
(3, 5, 2, 'Pad Thai', 'Stir-fried rice noodles with shrimp, tofu, and peanuts', 'mashed-potatoes.jpg', 13.50, 20, 2, '0000001', 15, 1, 1, NULL, 12, 0, 4.00, 1, 0, NULL, '2025-12-29 06:01:09', '2026-03-31 09:42:10'),
(4, 5, 2, 'Chicken Teriyaki Bowl', 'Grilled chicken with teriyaki glaze over steamed rice', 'meal_1.png', 11.99, 18, 1, '0000001', 20, 1, 0, NULL, 18, 0, 2.40, 0, 0, NULL, '2025-12-29 06:01:09', '2026-03-31 09:42:10'),
(5, 4, 5, 'Tiramisu', 'Classic Italian dessert with coffee-soaked ladyfingers', 'meal_2.png', 7.99, 15, 4, '0000001', 10, 1, 0, NULL, 8, 0, 4.95, 0, 0, NULL, '2025-12-29 06:01:09', '2026-03-31 09:42:10'),
(16, 4, 1, 'Seafood Fried Rice', 'Aromatic fried rice with prawns, squid, and fish, tossed with vegetables and spices', 'Spaghetti-carbonara.jpg', 650.00, 20, 1, '0000001', 12, 1, 1, NULL, 10, 0, 4.70, 18, 52, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(17, 4, 1, 'Chicken Biriyani', 'Fragrant basmati rice cooked with tender chicken pieces, aromatic spices, and saffron', 'triple-chocolate-cake-4.jpg', 700.00, 45, 2, '0000001', 15, 1, 0, NULL, 12, 0, 4.80, 42, 120, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(18, 5, 2, 'Sweet & Sour Chicken', 'Crispy chicken pieces in tangy sweet and sour sauce with bell peppers and pineapple', 'VegetableStirFry_9.jpg', 580.00, 25, 1, '0000001', 10, 1, 0, NULL, 8, 0, 4.30, 15, 38, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(19, 5, 2, 'Vegetable Chow Mein', 'Stir-fried noodles with mixed vegetables in savory soy sauce', NULL, 420.00, 20, 1, '0000001', 15, 1, 0, NULL, 12, 0, 3.00, 1, 67, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(20, 4, 3, 'Margherita Pizza', 'Classic pizza with tomato sauce, fresh mozzarella, basil, and olive oil', NULL, 850.00, 30, 2, '0000001', 8, 1, 1, NULL, 6, 0, 4.50, 28, 78, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(21, 5, 3, 'Spaghetti Carbonara', 'Creamy pasta with bacon, parmesan cheese, and black pepper', NULL, 720.00, 25, 1, '0000001', 10, 1, 0, NULL, 8, 0, 4.60, 31, 89, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(22, 4, 1, 'Fish Ambul Thiyal', 'Traditional Sri Lankan sour fish curry with goraka and spices', NULL, 680.00, 35, 1, '0000001', 8, 1, 0, NULL, 6, 0, 4.85, 12, 35, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(23, 5, 1, 'String Hoppers with Curry', 'Steamed rice noodles served with chicken curry and coconut sambol', NULL, 380.00, 25, 1, '0000001', 20, 1, 0, NULL, 15, 0, 4.40, 38, 95, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(24, 4, 2, 'Kung Pao Chicken', 'Spicy stir-fried chicken with peanuts, vegetables, and chili peppers', NULL, 620.00, 25, 1, '0000001', 12, 1, 0, NULL, 10, 0, 4.55, 27, 71, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10'),
(25, 5, 1, 'Egg Hoppers Set', 'Crispy bowl-shaped pancakes with egg, served with lunu miris and seeni sambol', NULL, 320.00, 20, 1, '0000001', 25, 1, 0, NULL, 20, 0, 4.35, 45, 112, NULL, '2026-01-05 06:29:43', '2026-03-31 09:42:10');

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

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `user_role` enum('customer','cook','delivery_agent','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type` enum('order_update','payment','message','promotion','system') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `order_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `user_role`, `type`, `title`, `message`, `is_read`, `order_id`, `created_at`) VALUES
(1, 3, 'customer', 'order_update', 'Order Confirmed', 'Your order ORD20251229002 has been confirmed by the chef', 0, 2, '2025-12-29 06:01:09'),
(2, 5, 'cook', 'order_update', 'New Order', 'You have received a new order', 1, 2, '2025-12-29 06:01:09'),
(3, 3, 'customer', 'promotion', 'Special Offer', 'Get 20% off on your next order above $30!', 0, NULL, '2025-12-29 06:01:09');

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
  `delivery_address_id` int NOT NULL,
  `order_type` enum('one_time','scheduled','subscription') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'one_time',
  `deliver_date` date DEFAULT NULL,
  `deliver_time` time DEFAULT NULL,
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

INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `cook_id`, `delivery_agent_id`, `delivery_address_id`, `order_type`, `deliver_date`, `deliver_time`, `delivery_method`, `payment_method`, `order_status`, `subtotal`, `delivery_fee`, `total_amount`, `delivery_instructions`, `estimated_delivery_time`, `actual_delivery_time`, `lead_time_minutes`, `is_paid`, `payment_id`, `created_at`, `updated_at`) VALUES
(1, 'ORD20251229001', 2, 4, NULL, 1, 'one_time', NULL, '00:00:00', 'delivery', 'card', 'delivered', 14.99, 3.99, 18.98, 'Please ring doorbell twice', NULL, NULL, NULL, 1, NULL, '2025-12-27 06:01:09', '2026-01-28 01:30:09'),
(2, 'ORD20251229002', 2, 5, 6, 3, 'one_time', NULL, '00:00:00', 'delivery', 'card', 'preparing', 25.49, 3.99, 29.48, NULL, NULL, NULL, NULL, 1, NULL, '2025-12-29 06:01:09', '2026-01-25 12:45:40'),
(3, 'ORD20251229003', 2, 4, 6, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'ready', 12.99, 0.00, 12.99, NULL, NULL, NULL, NULL, 0, NULL, '2025-12-29 06:01:09', '2026-01-25 12:45:40'),
(11, 'ORD-8da2', 2, 5, 6, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'confirmed', 13.50, 0.00, 13.50, '', NULL, NULL, NULL, 0, NULL, '2026-01-24 15:45:13', '2026-01-25 12:45:40'),
(12, 'ORD-BEDF', 2, 5, 6, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'delivered', 433.50, 0.00, 433.50, '', NULL, NULL, NULL, 0, NULL, '2026-01-24 18:09:36', '2026-01-26 03:27:10'),
(17, 'ORD-FD83', 2, 4, NULL, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'pending', 712.99, 0.00, 712.99, '', NULL, NULL, NULL, 0, NULL, '2026-01-25 14:03:42', '2026-01-25 14:03:42'),
(18, 'ORD-24DA', 2, 5, NULL, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'pending', 593.50, 0.00, 593.50, '', NULL, NULL, NULL, 0, NULL, '2026-01-25 14:03:42', '2026-01-25 14:03:42'),
(19, 'ORD-9A78', 2, 4, NULL, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'pending', 712.99, 0.00, 712.99, '', NULL, NULL, NULL, 0, NULL, '2026-01-25 14:06:07', '2026-01-25 14:06:07'),
(20, 'ORD-B13A', 2, 5, NULL, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'cancelled', 593.50, 0.00, 593.50, '', NULL, NULL, NULL, 0, NULL, '2026-01-25 14:06:07', '2026-01-25 14:41:33'),
(21, 'ORD-B419', 2, 4, NULL, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'pending', 12.99, 0.00, 12.99, '', NULL, NULL, NULL, 0, NULL, '2026-01-25 14:42:31', '2026-01-25 14:42:31'),
(22, 'ORD-7774', 2, 5, NULL, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'pending', 13.50, 0.00, 13.50, '', NULL, NULL, NULL, 0, NULL, '2026-01-26 04:36:49', '2026-01-26 04:36:49'),
(23, 'ORD-5EF0', 2, 5, NULL, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'pending', 433.50, 0.00, 433.50, 'sdfds', NULL, NULL, NULL, 0, NULL, '2026-01-26 05:27:37', '2026-01-26 05:27:37'),
(24, 'ORD-BB7B', 2, 5, NULL, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'pending', 433.50, 0.00, 433.50, '', NULL, NULL, NULL, 0, NULL, '2026-01-31 05:10:43', '2026-01-31 05:10:43'),
(25, 'ORD-B5A0', 2, 4, NULL, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'pending', 14.99, 0.00, 14.99, '', NULL, NULL, NULL, 0, NULL, '2026-01-31 05:12:07', '2026-01-31 05:12:07'),
(26, 'ORD-DE48', 2, 5, NULL, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'pending', 35.97, 0.00, 35.97, '', NULL, NULL, NULL, 0, NULL, '2026-01-31 05:12:07', '2026-01-31 05:12:07'),
(27, 'ORD-040D', 2, 5, NULL, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'pending', 813.50, 0.00, 813.50, 'asdasdad', NULL, NULL, NULL, 0, NULL, '2026-01-31 05:17:06', '2026-01-31 05:17:06'),
(28, 'ORD-8B0B', 2, 4, NULL, 1, 'one_time', NULL, '00:00:00', 'delivery', 'cash', 'pending', 651.96, 0.00, 655.95, '', NULL, NULL, NULL, 0, NULL, '2026-02-04 14:01:07', '2026-02-04 14:01:07'),
(29, 'ORD-C09F', 2, 5, NULL, 1, 'one_time', NULL, '00:00:00', 'delivery', 'cash', 'pending', 580.00, 0.00, 583.99, '', NULL, NULL, NULL, 0, NULL, '2026-02-04 14:01:07', '2026-02-04 14:01:07'),
(30, 'ORD-FF8B', 2, 4, NULL, 1, 'one_time', NULL, '00:00:00', 'delivery', 'cash', 'cancelled', 7.99, 3.99, 11.98, '', NULL, NULL, NULL, 0, NULL, '2026-02-04 14:05:49', '2026-02-11 06:44:15'),
(31, 'ORD-75B3', 2, 4, NULL, 1, 'one_time', NULL, '00:00:00', 'delivery', 'cash', 'cancelled', 2710.98, 3.99, 2714.97, '', NULL, NULL, NULL, 0, NULL, '2026-02-04 14:06:40', '2026-02-04 15:41:08'),
(32, 'ORD-09E4', 2, 4, NULL, 1, 'one_time', NULL, '00:00:00', 'delivery', 'cash', 'cancelled', 702.98, 3.99, 706.97, '', NULL, NULL, NULL, 0, NULL, '2026-02-04 14:10:09', '2026-02-04 15:39:45'),
(33, 'ORD-3D4C', 2, 5, NULL, 1, 'one_time', NULL, '00:00:00', 'delivery', 'cash', 'cancelled', 1293.50, 3.99, 1297.49, '', NULL, NULL, NULL, 0, NULL, '2026-02-04 14:10:09', '2026-02-04 15:38:41'),
(34, 'ORD-5EF1', 2, 4, NULL, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'cancelled', 12.99, 300.00, 312.99, '', NULL, NULL, NULL, 0, NULL, '2026-02-11 06:45:53', '2026-03-31 09:11:53'),
(35, 'ORD-FCE7', 2, 4, NULL, 1, 'one_time', NULL, '00:00:00', 'pickup', 'cash', 'pending', 14.99, 300.00, 314.99, '', NULL, NULL, NULL, 0, NULL, '2026-03-31 10:40:32', '2026-03-31 10:40:32'),
(36, 'ORD-1CB1', 2, 4, NULL, 1, 'one_time', '2026-04-06', '00:00:00', 'pickup', 'cash', 'pending', 14.99, 300.00, 314.99, '', NULL, NULL, NULL, 0, NULL, '2026-03-31 10:41:53', '2026-03-31 10:41:53'),
(37, 'ORD-2E69', 2, 4, NULL, 1, 'one_time', '2026-04-06', '11:16:00', 'pickup', 'cash', 'pending', 14.99, 300.00, 314.99, '', NULL, NULL, NULL, 0, NULL, '2026-03-31 11:18:41', '2026-03-31 11:18:41'),
(38, 'ORD-F7A5', 2, 4, NULL, 1, 'one_time', NULL, NULL, 'pickup', 'cash', 'pending', 670.98, 300.00, 970.98, '', NULL, NULL, NULL, 0, NULL, '2026-04-05 15:23:02', '2026-04-05 15:23:02'),
(39, 'ORD-9A1C', 2, 4, NULL, 1, 'one_time', NULL, NULL, 'pickup', 'cash', 'pending', 20.98, 300.00, 320.98, '', NULL, NULL, NULL, 0, NULL, '2026-04-05 15:37:55', '2026-04-05 15:37:55'),
(40, 'ORD-AFFD', 2, 4, NULL, 1, 'one_time', NULL, NULL, 'pickup', 'cash', 'pending', 20.98, 300.00, 320.98, '', NULL, NULL, NULL, 0, NULL, '2026-04-05 15:37:56', '2026-04-05 15:37:56'),
(41, 'ORD-603F', 2, 4, NULL, 1, 'one_time', NULL, NULL, 'pickup', 'cash', 'pending', 20.98, 300.00, 320.98, '', NULL, NULL, NULL, 0, NULL, '2026-04-05 15:38:09', '2026-04-05 15:38:09'),
(42, 'ORD-EC35', 2, 4, NULL, 1, 'one_time', NULL, NULL, 'pickup', 'cash', 'pending', 20.98, 300.00, 320.98, '', NULL, NULL, NULL, 0, NULL, '2026-04-05 15:38:20', '2026-04-05 15:38:20'),
(43, 'ORD-0909', 2, 4, NULL, 1, 'one_time', NULL, NULL, 'pickup', 'cash', 'pending', 20.98, 300.00, 320.98, '', NULL, NULL, NULL, 0, NULL, '2026-04-05 15:43:48', '2026-04-05 15:43:48'),
(44, 'ORD-26B9', 2, 4, NULL, 1, 'one_time', NULL, NULL, 'pickup', 'cash', 'pending', 20.98, 300.00, 320.98, '', NULL, NULL, NULL, 0, NULL, '2026-04-05 15:45:03', '2026-04-05 15:45:03'),
(45, 'ORD-A638', 2, 4, NULL, 1, 'one_time', NULL, NULL, 'pickup', 'cash', 'pending', 20.98, 300.00, 320.98, '', NULL, NULL, NULL, 0, NULL, '2026-04-05 15:45:38', '2026-04-05 15:45:38'),
(46, 'ORD-6912', 2, 4, NULL, 1, 'one_time', NULL, NULL, 'pickup', 'cash', 'pending', 685.97, 300.00, 985.97, '', NULL, NULL, NULL, 0, NULL, '2026-04-05 15:46:19', '2026-04-05 15:46:19'),
(47, 'ORD-9B23', 2, 5, NULL, 1, 'one_time', NULL, NULL, 'pickup', 'cash', 'pending', 11.99, 300.00, 311.99, '', NULL, NULL, NULL, 0, NULL, '2026-04-05 15:46:19', '2026-04-05 15:46:19');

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
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `meal_id`, `quantity`, `unit_price`, `customization_requests`, `subtotal`, `deliver_date`, `deliver_time`, `created_at`) VALUES
(1, 1, 1, 1, 14.99, 'Regular portion', 14.99, NULL, NULL, '2025-12-27 06:01:09'),
(2, 2, 3, 1, 13.50, 'Medium spice', 13.50, NULL, NULL, '2025-12-29 06:01:09'),
(3, 2, 4, 1, 11.99, NULL, 11.99, NULL, NULL, '2025-12-29 06:01:09'),
(4, 3, 2, 1, 12.99, '10 inch', 12.99, NULL, NULL, '2025-12-29 06:01:09'),
(11, 11, 3, 1, 13.50, NULL, 13.50, NULL, NULL, '2026-01-24 15:45:13'),
(12, 12, 3, 1, 13.50, NULL, 13.50, NULL, NULL, '2026-01-24 18:09:36'),
(13, 12, 19, 1, 420.00, NULL, 420.00, NULL, NULL, '2026-01-24 18:09:36'),
(20, 17, 2, 1, 12.99, NULL, 12.99, NULL, NULL, '2026-01-25 14:03:42'),
(21, 17, 17, 1, 700.00, NULL, 700.00, NULL, NULL, '2026-01-25 14:03:42'),
(22, 18, 3, 1, 13.50, NULL, 13.50, NULL, NULL, '2026-01-25 14:03:42'),
(23, 18, 18, 1, 580.00, NULL, 580.00, NULL, NULL, '2026-01-25 14:03:42'),
(24, 19, 2, 1, 12.99, NULL, 12.99, NULL, NULL, '2026-01-25 14:06:07'),
(25, 19, 17, 1, 700.00, NULL, 700.00, NULL, NULL, '2026-01-25 14:06:07'),
(26, 20, 3, 1, 13.50, NULL, 13.50, NULL, NULL, '2026-01-25 14:06:07'),
(27, 20, 18, 1, 580.00, NULL, 580.00, NULL, NULL, '2026-01-25 14:06:07'),
(28, 21, 2, 1, 12.99, NULL, 12.99, NULL, NULL, '2026-01-25 14:42:31'),
(29, 22, 3, 1, 13.50, NULL, 13.50, NULL, NULL, '2026-01-26 04:36:49'),
(30, 23, 3, 1, 13.50, NULL, 13.50, NULL, NULL, '2026-01-26 05:27:37'),
(31, 23, 19, 1, 420.00, NULL, 420.00, NULL, NULL, '2026-01-26 05:27:37'),
(32, 25, 1, 1, 14.99, '', 14.99, NULL, NULL, '2026-01-31 05:12:07'),
(33, 26, 4, 3, 11.99, 'new req 2', 35.97, NULL, NULL, '2026-01-31 05:12:07'),
(34, 27, 3, 1, 13.50, '', 13.50, NULL, NULL, '2026-01-31 05:17:06'),
(35, 27, 19, 1, 420.00, 'asdasd', 420.00, NULL, NULL, '2026-01-31 05:17:06'),
(36, 27, 23, 1, 380.00, 'dfgdfgdfg', 380.00, NULL, NULL, '2026-01-31 05:17:06'),
(37, 28, 5, 4, 7.99, '', 31.96, NULL, NULL, '2026-02-04 14:01:07'),
(38, 28, 24, 1, 620.00, '', 620.00, NULL, NULL, '2026-02-04 14:01:07'),
(39, 29, 18, 1, 580.00, '', 580.00, NULL, NULL, '2026-02-04 14:01:07'),
(40, 30, 5, 1, 7.99, '', 7.99, NULL, NULL, '2026-02-04 14:05:49'),
(41, 31, 2, 1, 12.99, '', 12.99, NULL, NULL, '2026-02-04 14:06:40'),
(42, 31, 5, 1, 7.99, '', 7.99, NULL, NULL, '2026-02-04 14:06:40'),
(43, 31, 16, 1, 650.00, '', 650.00, NULL, NULL, '2026-02-04 14:06:40'),
(44, 31, 22, 3, 680.00, '', 2040.00, NULL, NULL, '2026-02-04 14:06:40'),
(45, 32, 1, 1, 14.99, '', 14.99, NULL, NULL, '2026-02-04 14:10:09'),
(46, 32, 5, 1, 7.99, '', 7.99, NULL, NULL, '2026-02-04 14:10:09'),
(47, 32, 22, 1, 680.00, '', 680.00, NULL, NULL, '2026-02-04 14:10:09'),
(48, 33, 3, 1, 13.50, '', 13.50, NULL, NULL, '2026-02-04 14:10:09'),
(49, 33, 18, 1, 580.00, '', 580.00, NULL, NULL, '2026-02-04 14:10:09'),
(50, 33, 23, 1, 380.00, '', 380.00, NULL, NULL, '2026-02-04 14:10:09'),
(51, 33, 25, 1, 320.00, '', 320.00, NULL, NULL, '2026-02-04 14:10:09'),
(52, 34, 2, 1, 12.99, '', 12.99, NULL, NULL, '2026-02-11 06:45:53'),
(53, 35, 1, 1, 14.99, '', 14.99, NULL, NULL, '2026-03-31 10:40:32'),
(54, 36, 1, 1, 14.99, '', 14.99, NULL, NULL, '2026-03-31 10:41:53'),
(55, 37, 1, 1, 14.99, '', 14.99, NULL, NULL, '2026-03-31 11:18:41'),
(56, 45, 2, 1, 12.99, '', 12.99, NULL, NULL, '2026-04-05 15:45:38'),
(57, 45, 5, 1, 7.99, '', 7.99, NULL, NULL, '2026-04-05 15:45:38'),
(58, 46, 1, 1, 14.99, '', 14.99, NULL, NULL, '2026-04-05 15:46:19'),
(59, 46, 2, 1, 12.99, '', 12.99, NULL, NULL, '2026-04-05 15:46:19'),
(60, 46, 5, 1, 7.99, '', 7.99, NULL, NULL, '2026-04-05 15:46:19'),
(61, 46, 16, 1, 650.00, '', 650.00, NULL, NULL, '2026-04-05 15:46:19'),
(62, 47, 4, 1, 11.99, '', 11.99, '2026-04-05', '12:12:00', '2026-04-05 15:46:19');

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
(1, 1, 'pending', 'Order placed', '2025-12-27 06:01:09'),
(2, 1, 'confirmed', 'Chef accepted order', '2025-12-27 06:01:09'),
(3, 1, 'delivered', 'Successfully delivered', '2025-12-27 06:01:09'),
(4, 2, 'pending', 'Order placed', '2025-12-29 06:01:09'),
(5, 2, 'confirmed', 'Chef accepted order', '2025-12-29 06:01:09'),
(6, 12, 'pending', NULL, '2026-01-24 18:09:36'),
(11, 17, 'pending', NULL, '2026-01-25 14:03:42'),
(12, 18, 'pending', NULL, '2026-01-25 14:03:42'),
(13, 19, 'pending', NULL, '2026-01-25 14:06:07'),
(14, 20, 'pending', NULL, '2026-01-25 14:06:07'),
(15, 21, 'pending', NULL, '2026-01-25 14:42:31'),
(16, 22, 'pending', NULL, '2026-01-26 04:36:49'),
(17, 23, 'pending', NULL, '2026-01-26 05:27:37'),
(18, 24, 'pending', NULL, '2026-01-31 05:10:43'),
(19, 25, 'pending', NULL, '2026-01-31 05:12:07'),
(20, 26, 'pending', NULL, '2026-01-31 05:12:07'),
(21, 27, 'pending', NULL, '2026-01-31 05:17:06'),
(22, 28, 'pending', NULL, '2026-02-04 14:01:07'),
(23, 29, 'pending', NULL, '2026-02-04 14:01:07'),
(24, 30, 'pending', NULL, '2026-02-04 14:05:49'),
(25, 31, 'pending', NULL, '2026-02-04 14:06:40'),
(26, 32, 'pending', NULL, '2026-02-04 14:10:09'),
(27, 33, 'pending', NULL, '2026-02-04 14:10:09'),
(28, 34, 'pending', NULL, '2026-02-11 06:45:53'),
(29, 35, 'pending', NULL, '2026-03-31 10:40:32'),
(30, 36, 'pending', NULL, '2026-03-31 10:41:53'),
(31, 37, 'pending', NULL, '2026-03-31 11:18:41'),
(32, 38, 'pending', NULL, '2026-04-05 15:23:02'),
(33, 39, 'pending', NULL, '2026-04-05 15:37:55'),
(34, 40, 'pending', NULL, '2026-04-05 15:37:56'),
(35, 41, 'pending', NULL, '2026-04-05 15:38:09'),
(36, 42, 'pending', NULL, '2026-04-05 15:38:20'),
(37, 43, 'pending', NULL, '2026-04-05 15:43:48'),
(38, 44, 'pending', NULL, '2026-04-05 15:45:03'),
(39, 45, 'pending', NULL, '2026-04-05 15:45:38'),
(40, 46, 'pending', NULL, '2026-04-05 15:46:19'),
(41, 47, 'pending', NULL, '2026-04-05 15:46:19');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int NOT NULL,
  `order_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `reviewer_type` enum('customer','cook','delivery_agent') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `reviewer_id` int NOT NULL,
  `reviewee_type` enum('customer','cook','driver','meal') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `reviewee_id` int NOT NULL,
  `rating` int NOT NULL,
  `review_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `order_number`, `reviewer_type`, `reviewer_id`, `reviewee_type`, `reviewee_id`, `rating`, `review_text`, `created_at`) VALUES
(49, 'ORD-BEDF', 'customer', 2, 'meal', 3, 4, '', '2026-02-04 14:35:02'),
(53, 'ORD-BEDF', 'customer', 2, 'meal', 19, 3, '', '2026-02-04 14:36:59'),
(55, 'ORD-BEDF', 'customer', 2, 'cook', 5, 3, '', '2026-02-04 14:37:24'),
(56, 'ORD-BEDF', 'customer', 2, 'driver', 6, 5, '', '2026-02-04 14:37:25'),
(57, 'ORD20251229001', 'customer', 2, 'cook', 4, 4, '', '2026-02-04 14:38:33');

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
(5, 'max_delivery_distance', '10.00', 'Maximum delivery distance in kilometers', 1, '2025-12-29 06:01:09');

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
(2, 'nisura@mail.com', 'nisura', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0002', 'customer', 1, 0, 1, '2025-12-29 06:01:09', '2026-01-19 07:38:24'),
(3, 'kalana@mail.com', 'david', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0003', 'customer', 1, 0, 1, '2025-12-29 06:01:09', '2026-01-05 04:53:19'),
(4, 'radeesh@mail.com', 'chefmario', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0004', 'chef', 1, 0, 1, '2025-12-29 06:01:09', '2026-01-05 04:53:28'),
(5, 'radeesh2@mail.com', 'chefemma', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0005', 'chef', 1, 0, 1, '2025-12-29 06:01:09', '2026-01-05 04:53:35'),
(6, 'kasun@mail.com', 'drivermike', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0006', 'delivery_agent', 1, 0, 1, '2025-12-29 06:01:09', '2026-01-05 04:53:44'),
(7, 'kasun2@mail.com', 'driverlisa', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0007', 'delivery_agent', 1, 0, 1, '2025-12-29 06:01:09', '2026-01-05 04:53:59'),
(36, 'cus2@mail.com', 'cus2', '$2y$10$LoqzrIXN4zwiuLbNa0p8guSqzeO8sX4ZBwZau2WocbiQUN88Yt56q', NULL, 'customer', 1, 0, 0, '2026-02-04 15:57:26', '2026-02-04 15:57:26'),
(39, 'driver@mail.com', 'driver', '$2y$10$5vbCSBJVsS5ibxcCdziPYOWE.GT6dwfjyOTQHND4F4YqvkxS4h2xC', NULL, 'driver', 1, 0, 0, '2026-02-04 16:05:22', '2026-02-04 16:05:22'),
(40, 'chef@mail.com', 'chef', '$2y$10$.xW1Ov7znUJCpCJOrgzMWOKk8bCiIsI36DHyA4WXFtmk0LtbS4JcO', NULL, 'chef', 1, 0, 0, '2026-02-04 16:06:37', '2026-02-04 16:06:37');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `role` enum('customer','cook','delivery_agent','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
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
(6, 6, 'delivery_agent', 1, '2025-12-29 06:01:09'),
(7, 7, 'delivery_agent', 1, '2025-12-29 06:01:09');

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `customer_cart`
--
ALTER TABLE `customer_cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=168;

--
-- AUTO_INCREMENT for table `customer_payment_methods`
--
ALTER TABLE `customer_payment_methods`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_profiles`
--
ALTER TABLE `customer_profiles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `delivery_vehicles`
--
ALTER TABLE `delivery_vehicles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `order_status_history`
--
ALTER TABLE `order_status_history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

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
