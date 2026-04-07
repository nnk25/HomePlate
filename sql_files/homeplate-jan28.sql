-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 28, 2026 at 02:22 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10
DROP DATABASE IF EXISTS `homeplate`;
CRESATE DATABASE `homeplate` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `homeplate`;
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
(1, 'Italian', 'Authentic Italian cuisine', 'italian.jpg', 1, '2025-12-29 06:01:09'),
(2, 'Asian', 'Asian fusion dishes', 'asian.jpg', 1, '2025-12-29 06:01:09'),
(3, 'American', 'Classic American comfort food', 'american.jpg', 1, '2025-12-29 06:01:09'),
(4, 'Mexican', 'Traditional Mexican dishes', 'mexican.jpg', 1, '2025-12-29 06:01:09'),
(5, 'Desserts', 'Sweet treats and desserts', 'desserts.jpg', 1, '2025-12-29 06:01:09'),
(6, 'Healthy', 'Nutritious and diet-friendly meals', 'healthy.jpg', 1, '2025-12-29 06:01:09'),
(7, 'Indian', 'Traditional Indian cuisine', 'indian.jpg', 1, '2025-12-29 06:01:09');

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
(2, 2, 'cook', 4, 'ORD20251229001', 'dfsd', 'open', NULL, NULL, NULL, '2026-01-28 13:49:13', '2026-01-28 13:49:13');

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
(1, 4, 'Mario\'s Italian Kitchen', 'Mario', 'Rossi', NULL, 'Authentic Italian chef with 15 years of experience', 'Italian, Pasta, Pizza', 15, 'Homagama', 1, 0.00, 'approved', NULL, NULL, 4.00, 1, 0, '2025-12-29 06:01:09', '2026-01-26 04:26:37'),
(2, 5, 'Emma\'s Asian Fusion', 'Emma', 'Chen', NULL, 'Specializing in Asian fusion cuisine', 'Chinese, Thai, Japanese', 10, 'Maharagama', 1, 0.00, 'approved', NULL, NULL, 5.00, 1, 0, '2025-12-29 06:01:09', '2026-01-26 04:21:22');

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
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_cart`
--

INSERT INTO `customer_cart` (`id`, `customer_id`, `meal_id`, `count`, `created_at`) VALUES
(73, 2, 1, 1, '2026-01-28 01:17:49');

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
(2, 3, 'Sarah', 'Johnson', NULL, '1985-08-22', '2025-12-29 06:01:09', '2025-12-29 06:01:09');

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
  `first_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `profile_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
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

INSERT INTO `delivery_profiles` (`id`, `user_id`, `first_name`, `last_name`, `profile_image`, `phone`, `is_online`, `current_latitude`, `current_longitude`, `account_balance`, `rating_average`, `ratings_count`, `total_deliveries`, `created_at`, `updated_at`) VALUES
(1, 6, 'Mike', 'Anderson', NULL, '555-0006', 1, 40.71280000, -74.00600000, 0.00, 2.50, 2, 0, '2025-12-29 06:01:09', '2026-01-26 04:26:38'),
(2, 7, 'Lisa', 'Martinez', NULL, '555-0007', 1, 40.73060000, -73.93520000, 0.00, 4.85, 0, 0, '2025-12-29 06:01:09', '2025-12-29 06:01:09');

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
(1, 1, 'motorcycle', 'Honda', 'PCX 150', 'ABC-1234', 'INS-001-2024', '2026-12-31', 1, '2025-12-29 06:01:09'),
(2, 2, 'bicycle', 'Trek', 'FX Sport', 'BIKE-567', 'INS-002-2024', '2026-12-31', 1, '2025-12-29 06:01:09');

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
(1, 4, 1, 'Spaghetti Carbonara', 'Classic Italian pasta with creamy egg sauce and crispy bacon', NULL, 14.99, 25, 2, '1111111', 20, 1, 1, NULL, 15, 0, 5.00, 1, 0, NULL, '2025-12-29 06:01:09', '2026-01-28 14:08:42'),
(2, 4, 1, 'Margherita Pizza', 'Traditional pizza with fresh mozzarella, tomatoes, and basil', NULL, 12.99, 20, 2, '1111111', 25, 1, 0, NULL, 20, 0, 4.85, 0, 0, NULL, '2025-12-29 06:01:09', '2025-12-29 06:01:09'),
(3, 5, 2, 'Pad Thai', 'Stir-fried rice noodles with shrimp, tofu, and peanuts', NULL, 13.50, 20, 2, '1111111', 15, 1, 1, NULL, 12, 0, 4.80, 0, 0, NULL, '2025-12-29 06:01:09', '2025-12-29 06:01:09'),
(4, 5, 2, 'Chicken Teriyaki Bowl', 'Grilled chicken with teriyaki glaze over steamed rice', NULL, 11.99, 18, 1, '1111111', 20, 1, 0, NULL, 18, 0, 2.40, 0, 0, NULL, '2025-12-29 06:01:09', '2026-01-05 05:53:22'),
(5, 4, 5, 'Tiramisu', 'Classic Italian dessert with coffee-soaked ladyfingers', NULL, 7.99, 15, 4, '1111111', 10, 1, 0, NULL, 8, 0, 4.95, 0, 0, NULL, '2025-12-29 06:01:09', '2025-12-29 06:01:09'),
(16, 4, 1, 'Seafood Fried Rice', 'Aromatic fried rice with prawns, squid, and fish, tossed with vegetables and spices', NULL, 650.00, 20, 1, '1111111', 12, 1, 1, NULL, 10, 0, 4.70, 18, 52, NULL, '2026-01-05 06:29:43', '2026-01-05 06:29:43'),
(17, 4, 1, 'Chicken Biriyani', 'Fragrant basmati rice cooked with tender chicken pieces, aromatic spices, and saffron', NULL, 700.00, 45, 2, '1111111', 15, 1, 0, NULL, 12, 0, 4.80, 42, 120, NULL, '2026-01-05 06:29:43', '2026-01-05 06:29:43'),
(18, 5, 2, 'Sweet & Sour Chicken', 'Crispy chicken pieces in tangy sweet and sour sauce with bell peppers and pineapple', NULL, 580.00, 25, 1, '1111111', 10, 1, 0, NULL, 8, 0, 4.30, 15, 38, NULL, '2026-01-05 06:29:43', '2026-01-05 06:29:43'),
(19, 5, 2, 'Vegetable Chow Mein', 'Stir-fried noodles with mixed vegetables in savory soy sauce', NULL, 420.00, 20, 1, '1111111', 15, 1, 0, NULL, 12, 0, 2.00, 1, 67, NULL, '2026-01-05 06:29:43', '2026-01-28 14:20:32'),
(20, 4, 3, 'Margherita Pizza', 'Classic pizza with tomato sauce, fresh mozzarella, basil, and olive oil', NULL, 850.00, 30, 2, '1111110', 8, 1, 1, NULL, 6, 0, 4.50, 28, 78, NULL, '2026-01-05 06:29:43', '2026-01-05 06:29:43'),
(21, 5, 3, 'Spaghetti Carbonara', 'Creamy pasta with bacon, parmesan cheese, and black pepper', NULL, 720.00, 25, 1, '1111111', 10, 1, 0, NULL, 8, 0, 4.60, 31, 89, NULL, '2026-01-05 06:29:43', '2026-01-05 06:29:43'),
(22, 4, 1, 'Fish Ambul Thiyal', 'Traditional Sri Lankan sour fish curry with goraka and spices', NULL, 680.00, 35, 1, '1111100', 8, 1, 0, NULL, 6, 0, 4.85, 12, 35, NULL, '2026-01-05 06:29:43', '2026-01-05 06:29:43'),
(23, 5, 1, 'String Hoppers with Curry', 'Steamed rice noodles served with chicken curry and coconut sambol', NULL, 380.00, 25, 1, '1111111', 20, 1, 0, NULL, 15, 0, 4.40, 38, 95, NULL, '2026-01-05 06:29:43', '2026-01-05 06:29:43'),
(24, 4, 2, 'Kung Pao Chicken', 'Spicy stir-fried chicken with peanuts, vegetables, and chili peppers', NULL, 620.00, 25, 1, '1111111', 12, 1, 0, NULL, 10, 0, 4.55, 27, 71, NULL, '2026-01-05 06:29:43', '2026-01-05 06:29:43'),
(25, 5, 1, 'Egg Hoppers Set', 'Crispy bowl-shaped pancakes with egg, served with lunu miris and seeni sambol', NULL, 320.00, 20, 1, '1111111', 25, 1, 0, NULL, 20, 0, 4.35, 45, 112, NULL, '2026-01-05 06:29:43', '2026-01-05 06:29:43');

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
  `sender_type` enum('customer','cook','delivery_agent','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sender_id` int NOT NULL,
  `receiver_type` enum('customer','cook','delivery_agent','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `receiver_id` int NOT NULL,
  `order_id` int DEFAULT NULL,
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
  `scheduled_for` timestamp NULL DEFAULT NULL,
  `delivery_method` enum('delivery','pickup') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `payment_method` enum('card','cash','wallet') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `order_status` enum('pending','confirmed','preparing','ready','picked_up','delivered','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `subtotal` decimal(10,2) NOT NULL,
  `delivery_fee` decimal(8,2) DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL,
  `special_instructions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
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

INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `cook_id`, `delivery_agent_id`, `delivery_address_id`, `order_type`, `scheduled_for`, `delivery_method`, `payment_method`, `order_status`, `subtotal`, `delivery_fee`, `total_amount`, `special_instructions`, `estimated_delivery_time`, `actual_delivery_time`, `lead_time_minutes`, `is_paid`, `payment_id`, `created_at`, `updated_at`) VALUES
(1, 'ORD20251229001', 2, 4, NULL, 1, 'one_time', NULL, 'delivery', 'card', 'delivered', 14.99, 3.99, 18.98, 'Please ring doorbell twice', NULL, NULL, NULL, 1, NULL, '2025-12-27 06:01:09', '2026-01-28 01:30:09'),
(2, 'ORD20251229002', 2, 5, 6, 3, 'one_time', NULL, 'delivery', 'card', 'preparing', 25.49, 3.99, 29.48, NULL, NULL, NULL, NULL, 1, NULL, '2025-12-29 06:01:09', '2026-01-25 12:45:40'),
(3, 'ORD20251229003', 2, 4, 6, 1, 'one_time', NULL, 'pickup', 'cash', 'ready', 12.99, 0.00, 12.99, NULL, NULL, NULL, NULL, 0, NULL, '2025-12-29 06:01:09', '2026-01-25 12:45:40'),
(11, 'ORD-8da2', 2, 5, 6, 1, 'one_time', NULL, 'pickup', 'cash', 'confirmed', 13.50, 0.00, 13.50, '', NULL, NULL, NULL, 0, NULL, '2026-01-24 15:45:13', '2026-01-25 12:45:40'),
(12, 'ORD-BEDF', 2, 5, 6, 1, 'one_time', NULL, 'pickup', 'cash', 'delivered', 433.50, 0.00, 433.50, '', NULL, NULL, NULL, 0, NULL, '2026-01-24 18:09:36', '2026-01-26 03:27:10'),
(17, 'ORD-FD83', 2, 4, NULL, 1, 'one_time', NULL, 'pickup', 'cash', 'pending', 712.99, 0.00, 712.99, '', NULL, NULL, NULL, 0, NULL, '2026-01-25 14:03:42', '2026-01-25 14:03:42'),
(18, 'ORD-24DA', 2, 5, NULL, 1, 'one_time', NULL, 'pickup', 'cash', 'pending', 593.50, 0.00, 593.50, '', NULL, NULL, NULL, 0, NULL, '2026-01-25 14:03:42', '2026-01-25 14:03:42'),
(19, 'ORD-9A78', 2, 4, NULL, 1, 'one_time', NULL, 'pickup', 'cash', 'pending', 712.99, 0.00, 712.99, '', NULL, NULL, NULL, 0, NULL, '2026-01-25 14:06:07', '2026-01-25 14:06:07'),
(20, 'ORD-B13A', 2, 5, NULL, 1, 'one_time', NULL, 'pickup', 'cash', 'cancelled', 593.50, 0.00, 593.50, '', NULL, NULL, NULL, 0, NULL, '2026-01-25 14:06:07', '2026-01-25 14:41:33'),
(21, 'ORD-B419', 2, 4, NULL, 1, 'one_time', NULL, 'pickup', 'cash', 'pending', 12.99, 0.00, 12.99, '', NULL, NULL, NULL, 0, NULL, '2026-01-25 14:42:31', '2026-01-25 14:42:31'),
(22, 'ORD-7774', 2, 5, NULL, 1, 'one_time', NULL, 'pickup', 'cash', 'pending', 13.50, 0.00, 13.50, '', NULL, NULL, NULL, 0, NULL, '2026-01-26 04:36:49', '2026-01-26 04:36:49'),
(23, 'ORD-5EF0', 2, 5, NULL, 1, 'one_time', NULL, 'pickup', 'cash', 'pending', 433.50, 0.00, 433.50, 'sdfds', NULL, NULL, NULL, 0, NULL, '2026-01-26 05:27:37', '2026-01-26 05:27:37');

-- --------------------------------------------------------

--
-- Table structure for table `orders_customer`
--

CREATE TABLE `orders_customer` (
  `id` varchar(50) NOT NULL,
  `customer_order_id` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `customer_id` int NOT NULL,
  `order_status` enum('pending','completed') NOT NULL,
  `delivery_address_id` int NOT NULL,
  `delivery_method` enum('pickup','delivery') NOT NULL,
  `payment_method` enum('card','cash') NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `delivery_fee` decimal(8,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `special_instructions` text,
  `is_paid` int NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `meal_id`, `quantity`, `unit_price`, `customization_requests`, `subtotal`, `created_at`) VALUES
(1, 1, 1, 1, 14.99, 'Regular portion', 14.99, '2025-12-27 06:01:09'),
(2, 2, 3, 1, 13.50, 'Medium spice', 13.50, '2025-12-29 06:01:09'),
(3, 2, 4, 1, 11.99, NULL, 11.99, '2025-12-29 06:01:09'),
(4, 3, 2, 1, 12.99, '10 inch', 12.99, '2025-12-29 06:01:09'),
(11, 11, 3, 1, 13.50, NULL, 13.50, '2026-01-24 15:45:13'),
(12, 12, 3, 1, 13.50, NULL, 13.50, '2026-01-24 18:09:36'),
(13, 12, 19, 1, 420.00, NULL, 420.00, '2026-01-24 18:09:36'),
(20, 17, 2, 1, 12.99, NULL, 12.99, '2026-01-25 14:03:42'),
(21, 17, 17, 1, 700.00, NULL, 700.00, '2026-01-25 14:03:42'),
(22, 18, 3, 1, 13.50, NULL, 13.50, '2026-01-25 14:03:42'),
(23, 18, 18, 1, 580.00, NULL, 580.00, '2026-01-25 14:03:42'),
(24, 19, 2, 1, 12.99, NULL, 12.99, '2026-01-25 14:06:07'),
(25, 19, 17, 1, 700.00, NULL, 700.00, '2026-01-25 14:06:07'),
(26, 20, 3, 1, 13.50, NULL, 13.50, '2026-01-25 14:06:07'),
(27, 20, 18, 1, 580.00, NULL, 580.00, '2026-01-25 14:06:07'),
(28, 21, 2, 1, 12.99, NULL, 12.99, '2026-01-25 14:42:31'),
(29, 22, 3, 1, 13.50, NULL, 13.50, '2026-01-26 04:36:49'),
(30, 23, 3, 1, 13.50, NULL, 13.50, '2026-01-26 05:27:37'),
(31, 23, 19, 1, 420.00, NULL, 420.00, '2026-01-26 05:27:37');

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
(17, 23, 'pending', NULL, '2026-01-26 05:27:37');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `order_number`, `reviewer_type`, `reviewer_id`, `reviewee_type`, `reviewee_id`, `rating`, `review_text`, `created_at`) VALUES
(4, 'ORD20251229001', 'customer', 2, 'cook', 4, 4, '', '2026-01-26 04:07:43'),
(6, 'ORD20251229001', 'customer', 2, 'driver', 6, 4, '', '2026-01-26 04:12:42'),
(9, 'ORD-BEDF', 'customer', 2, 'cook', 5, 5, '', '2026-01-26 04:21:22'),
(13, 'ORD-BEDF', 'customer', 2, 'driver', 6, 1, '', '2026-01-26 04:21:25'),
(20, 'ORD20251229001', 'customer', 2, 'meal', 1, 5, '', '2026-01-28 14:08:42'),
(21, 'ORD-BEDF', 'customer', 2, 'meal', 19, 2, '', '2026-01-28 14:20:32');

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
(3, 'default_delivery_fee', '3.99', 'Default delivery fee', 1, '2025-12-29 06:01:09'),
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
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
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
(7, 'kasun2@mail.com', 'driverlisa', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0007', 'delivery_agent', 1, 0, 1, '2025-12-29 06:01:09', '2026-01-05 04:53:59');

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
  ADD UNIQUE KEY `user_id` (`user_id`);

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
  ADD KEY `order_id` (`order_id`),
  ADD KEY `idx_messages_participants` (`sender_type`,`sender_id`,`receiver_type`,`receiver_id`);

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
-- Indexes for table `orders_customer`
--
ALTER TABLE `orders_customer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_customer_ibfk_1` (`customer_id`),
  ADD KEY `orders_customer_ibfk_2` (`delivery_address_id`),
  ADD KEY `orders_customer_ibfk_3` (`customer_order_id`);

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
  ADD UNIQUE KEY `order_number` (`order_number`,`reviewee_type`),
  ADD KEY `order_id` (`order_number`),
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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `customer_cart`
--
ALTER TABLE `customer_cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `customer_payment_methods`
--
ALTER TABLE `customer_payment_methods`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_profiles`
--
ALTER TABLE `customer_profiles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `delivery_vehicles`
--
ALTER TABLE `delivery_vehicles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `order_status_history`
--
ALTER TABLE `order_status_history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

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
  ADD CONSTRAINT `delivery_vehicles_ibfk_1` FOREIGN KEY (`delivery_agent_id`) REFERENCES `delivery_profiles` (`id`) ON DELETE CASCADE;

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
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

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
-- Constraints for table `orders_customer`
--
ALTER TABLE `orders_customer`
  ADD CONSTRAINT `orders_customer_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_profiles` (`user_id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `orders_customer_ibfk_2` FOREIGN KEY (`delivery_address_id`) REFERENCES `customer_addresses` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `orders_customer_ibfk_3` FOREIGN KEY (`customer_order_id`) REFERENCES `orders` (`order_number`) ON DELETE RESTRICT ON UPDATE RESTRICT;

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
