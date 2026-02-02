-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 17, 2025 at 09:41 AM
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
-- Database: `homeplate`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_activity_logs`
--
drop database if exists homeplate;
create database homeplate;
USE homeplate;

CREATE TABLE `admin_activity_logs` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `target_type` enum('user','order','meal','complaint','system') NOT NULL,
  `target_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image`, `is_active`, `created_at`) VALUES
(1, 'Indian', 'Traditional Indian cuisine', NULL, 1, '2025-09-07 14:52:32'),
(2, 'Italian', 'Authentic Italian dishes', NULL, 1, '2025-09-07 14:52:32'),
(3, 'Chinese', 'Chinese food and cuisine', NULL, 1, '2025-09-07 14:52:32'),
(4, 'Mexican', 'Mexican and Tex-Mex dishes', NULL, 1, '2025-09-07 14:52:32'),
(5, 'American', 'Classic American comfort food', NULL, 1, '2025-09-07 14:52:32'),
(6, 'Thai', 'Thai cuisine and flavors', NULL, 1, '2025-09-07 14:52:32'),
(7, 'Mediterranean', 'Mediterranean and Middle Eastern', NULL, 1, '2025-09-07 14:52:32'),
(8, 'Japanese', 'Japanese cuisine including sushi', NULL, 1, '2025-09-07 14:52:32'),
(9, 'Healthy', 'Health-conscious and diet-friendly meals', NULL, 1, '2025-09-07 14:52:32'),
(10, 'Desserts', 'Sweet treats and desserts', NULL, 1, '2025-09-07 14:52:32');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `complainant_type` enum('customer','cook','delivery_agent') NOT NULL,
  `complainant_id` int(11) NOT NULL,
  `complaint_against_type` enum('customer','cook','delivery_agent','order','system') NOT NULL,
  `complaint_against_id` int(11) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` enum('open','investigating','resolved','closed') DEFAULT 'open',
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `admin_notes` text DEFAULT NULL,
  `resolved_by` int(11) DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cook_availability`
--

CREATE TABLE `cook_availability` (
  `id` int(11) NOT NULL,
  `cook_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `max_orders` int(11) DEFAULT 10,
  `current_orders` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cook_earnings`
--

CREATE TABLE `cook_earnings` (
  `id` int(11) NOT NULL,
  `cook_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `base_amount` decimal(10,2) NOT NULL,
  `commission_rate` decimal(5,4) NOT NULL,
  `commission_amount` decimal(10,2) NOT NULL,
  `net_earnings` decimal(10,2) NOT NULL,
  `payout_status` enum('pending','paid','on_hold') DEFAULT 'pending',
  `payout_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cook_profiles`
--

CREATE TABLE `cook_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `business_name` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `specialties` text DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `kitchen_address` text DEFAULT NULL,
  `is_online` tinyint(1) DEFAULT 0,
  `account_balance` decimal(10,2) DEFAULT 0.00,
  `hygiene_inspection_status` enum('pending','approved','rejected','expired') DEFAULT 'pending',
  `hygiene_inspection_date` date DEFAULT NULL,
  `hygiene_certificate` varchar(255) DEFAULT NULL,
  `rating_average` decimal(3,2) DEFAULT 0.00,
  `total_orders` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cook_profiles`
--

INSERT INTO `cook_profiles` (`id`, `user_id`, `business_name`, `first_name`, `last_name`, `profile_image`, `bio`, `specialties`, `experience_years`, `kitchen_address`, `is_online`, `account_balance`, `hygiene_inspection_status`, `hygiene_inspection_date`, `hygiene_certificate`, `rating_average`, `total_orders`, `created_at`, `updated_at`) VALUES
(1, 3, 'Mike’s Kitchen', 'Mike', 'Brown', NULL, NULL, 'Italian, Pizza', 8, '12 Food St, Springfield, IL', 1, 0.00, 'approved', NULL, NULL, 0.00, 0, '2025-09-07 14:53:19', '2025-09-07 14:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `customer_addresses`
--

CREATE TABLE `customer_addresses` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `address_line1` varchar(255) NOT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `postal_code` varchar(20) NOT NULL,
  `country` varchar(100) NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_addresses`
--

INSERT INTO `customer_addresses` (`id`, `customer_id`, `address_line1`, `address_line2`, `city`, `state`, `postal_code`, `country`, `latitude`, `longitude`, `is_default`, `created_at`) VALUES
(1, 1, '123 Main St', NULL, 'Springfield', 'IL', '62701', 'USA', NULL, NULL, 1, '2025-09-07 14:53:19'),
(2, 1, '456 Oak Ave', NULL, 'Springfield', 'IL', '62702', 'USA', NULL, NULL, 0, '2025-09-07 14:53:19'),
(3, 2, '789 Pine Rd', NULL, 'Madison', 'WI', '53703', 'USA', NULL, NULL, 1, '2025-09-07 14:53:19'),
(4, 2, '101 Maple St', NULL, 'Madison', 'WI', '53704', 'USA', NULL, NULL, 0, '2025-09-07 14:53:19'),
(5, 2, '202 Elm St', NULL, 'Madison', 'WI', '53705', 'USA', NULL, NULL, 0, '2025-09-07 14:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `customer_favorites`
--

CREATE TABLE `customer_favorites` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `meal_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_favorites`
--

INSERT INTO `customer_favorites` (`id`, `customer_id`, `meal_id`, `created_at`) VALUES
(1, 1, 1, '2025-09-07 14:53:19'),
(2, 1, 5, '2025-09-07 14:53:19'),
(3, 2, 2, '2025-09-07 14:53:19'),
(4, 2, 4, '2025-09-07 14:53:19'),
(5, 2, 3, '2025-09-07 14:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `customer_payment_methods`
--

CREATE TABLE `customer_payment_methods` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `payment_type` enum('card','bank_account') NOT NULL,
  `card_last_four` varchar(4) DEFAULT NULL,
  `card_brand` varchar(20) DEFAULT NULL,
  `cardholder_name` varchar(255) DEFAULT NULL,
  `expiry_month` int(11) DEFAULT NULL,
  `expiry_year` int(11) DEFAULT NULL,
  `billing_address` text DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `stripe_payment_method_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_profiles`
--

CREATE TABLE `customer_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_profiles`
--

INSERT INTO `customer_profiles` (`id`, `user_id`, `first_name`, `last_name`, `profile_image`, `date_of_birth`, `created_at`, `updated_at`) VALUES
(1, 1, 'John', 'Doe', NULL, '1990-01-15', '2025-09-07 14:53:19', '2025-09-07 14:53:19'),
(2, 2, 'Jane', 'Smith', NULL, '1985-05-20', '2025-09-07 14:53:19', '2025-09-07 14:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_earnings`
--

CREATE TABLE `delivery_earnings` (
  `id` int(11) NOT NULL,
  `delivery_agent_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `delivery_fee` decimal(8,2) NOT NULL,
  `commission_rate` decimal(5,4) NOT NULL,
  `commission_amount` decimal(8,2) NOT NULL,
  `net_earnings` decimal(8,2) NOT NULL,
  `distance_km` decimal(5,2) DEFAULT NULL,
  `payout_status` enum('pending','paid','on_hold') DEFAULT 'pending',
  `payout_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_fee_rates`
--

CREATE TABLE `delivery_fee_rates` (
  `id` int(11) NOT NULL,
  `distance_from_km` decimal(5,2) NOT NULL,
  `distance_to_km` decimal(5,2) NOT NULL,
  `base_fee` decimal(8,2) NOT NULL,
  `per_km_fee` decimal(8,2) DEFAULT 0.00,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_fee_rates`
--

INSERT INTO `delivery_fee_rates` (`id`, `distance_from_km`, `distance_to_km`, `base_fee`, `per_km_fee`, `is_active`, `created_at`) VALUES
(1, 0.00, 3.00, 2.99, 0.00, 1, '2025-09-07 14:52:32'),
(2, 3.01, 5.00, 3.99, 0.50, 1, '2025-09-07 14:52:32'),
(3, 5.01, 10.00, 4.99, 0.75, 1, '2025-09-07 14:52:32'),
(4, 10.01, 999.99, 6.99, 1.00, 1, '2025-09-07 14:52:32');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_profiles`
--

CREATE TABLE `delivery_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `is_online` tinyint(1) DEFAULT 0,
  `current_latitude` decimal(10,8) DEFAULT NULL,
  `current_longitude` decimal(11,8) DEFAULT NULL,
  `account_balance` decimal(10,2) DEFAULT 0.00,
  `rating_average` decimal(3,2) DEFAULT 0.00,
  `total_deliveries` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_profiles`
--

INSERT INTO `delivery_profiles` (`id`, `user_id`, `first_name`, `last_name`, `profile_image`, `phone`, `is_online`, `current_latitude`, `current_longitude`, `account_balance`, `rating_average`, `total_deliveries`, `created_at`, `updated_at`) VALUES
(1, 4, 'Lisa', 'Green', NULL, '555-4444', 1, 39.78170000, -89.65010000, 0.00, 0.00, 0, '2025-09-07 14:53:19', '2025-09-07 14:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_vehicles`
--

CREATE TABLE `delivery_vehicles` (
  `id` int(11) NOT NULL,
  `delivery_agent_id` int(11) NOT NULL,
  `vehicle_type` enum('bicycle','motorcycle','car','scooter') NOT NULL,
  `vehicle_make` varchar(100) DEFAULT NULL,
  `vehicle_model` varchar(100) DEFAULT NULL,
  `license_plate` varchar(20) DEFAULT NULL,
  `insurance_number` varchar(100) DEFAULT NULL,
  `insurance_expiry` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_vehicles`
--

INSERT INTO `delivery_vehicles` (`id`, `delivery_agent_id`, `vehicle_type`, `vehicle_make`, `vehicle_model`, `license_plate`, `insurance_number`, `insurance_expiry`, `is_active`, `created_at`) VALUES
(1, 1, 'bicycle', 'Trek', 'FX 3', 'ABC123', 'INS001', '2026-01-01', 1, '2025-09-07 14:53:19'),
(2, 1, 'motorcycle', 'Honda', 'CB500', 'XYZ789', 'INS002', '2025-08-01', 1, '2025-09-07 14:53:19'),
(3, 1, 'car', 'Toyota', 'Corolla', 'CAR456', 'INS003', '2025-12-15', 1, '2025-09-07 14:53:19'),
(4, 1, 'scooter', 'Vespa', 'Primavera', 'SCO111', 'INS004', '2025-06-20', 1, '2025-09-07 14:53:19'),
(5, 1, 'bicycle', 'Giant', 'Escape 3', 'BIC222', 'INS005', '2026-05-05', 1, '2025-09-07 14:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `meals`
--

CREATE TABLE `meals` (
  `id` int(11) NOT NULL,
  `cook_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `prep_time` int(11) NOT NULL,
  `serves` int(11) DEFAULT 1,
  `is_vegetarian` tinyint(1) DEFAULT 0,
  `is_vegan` tinyint(1) DEFAULT 0,
  `is_gluten_free` tinyint(1) DEFAULT 0,
  `allergens` text DEFAULT NULL,
  `calories` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_featured` tinyint(1) DEFAULT 0,
  `featured_until` timestamp NULL DEFAULT NULL,
  `daily_limit` int(11) DEFAULT NULL,
  `current_orders_count` int(11) DEFAULT 0,
  `rating_average` decimal(3,2) DEFAULT 0.00,
  `total_orders` int(11) DEFAULT 0,
  `boost_expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meals`
--

INSERT INTO `meals` (`id`, `cook_id`, `category_id`, `name`, `description`, `price`, `prep_time`, `serves`, `is_vegetarian`, `is_vegan`, `is_gluten_free`, `allergens`, `calories`, `is_active`, `is_featured`, `featured_until`, `daily_limit`, `current_orders_count`, `rating_average`, `total_orders`, `boost_expires_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Butter Chicken', 'Creamy tomato curry with tender chicken', 12.99, 30, 2, 0, 0, 0, 'dairy', 650, 1, 0, NULL, NULL, 0, 0.00, 0, NULL, '2025-09-07 14:53:19', '2025-09-07 14:53:19'),
(2, 1, 2, 'Margherita Pizza', 'Classic pizza with tomato, mozzarella, and basil', 9.99, 20, 2, 1, 0, 0, 'dairy, gluten', 700, 1, 0, NULL, NULL, 0, 0.00, 0, NULL, '2025-09-07 14:53:19', '2025-09-07 14:53:19'),
(3, 1, 3, 'Kung Pao Chicken', 'Spicy stir-fry with peanuts and vegetables', 11.50, 25, 2, 0, 0, 0, 'peanuts', 550, 1, 0, NULL, NULL, 0, 0.00, 0, NULL, '2025-09-07 14:53:19', '2025-09-07 14:53:19'),
(4, 1, 4, 'Beef Tacos', 'Three tacos with seasoned beef and fresh toppings', 8.99, 15, 1, 0, 0, 0, 'gluten', 450, 1, 0, NULL, NULL, 0, 0.00, 0, NULL, '2025-09-07 14:53:19', '2025-09-07 14:53:19'),
(5, 1, 10, 'Chocolate Cake', 'Rich and moist chocolate dessert', 5.50, 15, 4, 1, 0, 0, 'dairy, gluten', 400, 1, 0, NULL, NULL, 0, 0.00, 0, NULL, '2025-09-07 14:53:19', '2025-09-07 14:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `meal_availability`
--

CREATE TABLE `meal_availability` (
  `id` int(11) NOT NULL,
  `meal_id` int(11) NOT NULL,
  `availableDays` varchar(7) NOT NULL DEFAULT '1111111',
  `max_orders` int(11) DEFAULT NULL,
  `current_orders` int(11) DEFAULT 0,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meal_images`
--

CREATE TABLE `meal_images` (
  `id` int(11) NOT NULL,
  `meal_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meal_images`
--

INSERT INTO `meal_images` (`id`, `meal_id`, `image_url`, `is_primary`, `created_at`) VALUES
(1, 1, 'https://example.com/images/butter_chicken.jpg', 1, '2025-09-07 14:53:19'),
(2, 2, 'https://example.com/images/margherita_pizza.jpg', 1, '2025-09-07 14:53:19'),
(3, 3, 'https://example.com/images/kung_pao_chicken.jpg', 1, '2025-09-07 14:53:19'),
(4, 4, 'https://example.com/images/beef_tacos.jpg', 1, '2025-09-07 14:53:19'),
(5, 5, 'https://example.com/images/chocolate_cake.jpg', 1, '2025-09-07 14:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_type` enum('customer','cook','delivery_agent','admin') NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_type` enum('customer','cook','delivery_agent','admin') NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `message_text` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_role` enum('customer','cook','delivery_agent','admin') NOT NULL,
  `type` enum('order_update','payment','message','promotion','system') NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `order_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `user_role`, `type`, `title`, `message`, `is_read`, `order_id`, `created_at`) VALUES
(1, 1, 'customer', 'order_update', 'Order Confirmed', 'Your order ORD001 has been confirmed', 0, 1, '2025-09-07 14:53:19'),
(2, 2, 'customer', 'order_update', 'Order Ready', 'Your order ORD002 is ready for pickup', 0, 2, '2025-09-07 14:53:19'),
(3, 3, 'cook', 'order_update', 'New Order', 'You have a new order ORD003', 0, 3, '2025-09-07 14:53:19'),
(4, 4, 'delivery_agent', 'order_update', 'Delivery Assigned', 'You have been assigned order ORD004', 0, 4, '2025-09-07 14:53:19'),
(5, 1, 'customer', 'promotion', 'Special Offer', 'Get 20% off your next order', 0, NULL, '2025-09-07 14:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `cook_id` int(11) NOT NULL,
  `delivery_agent_id` int(11) DEFAULT NULL,
  `delivery_address_id` int(11) NOT NULL,
  `order_type` enum('one_time','scheduled','subscription') NOT NULL,
  `scheduled_for` timestamp NULL DEFAULT NULL,
  `delivery_method` enum('delivery','pickup') NOT NULL,
  `payment_method` enum('card','cash','wallet') NOT NULL,
  `order_status` enum('pending','confirmed','preparing','ready','picked_up','delivered','cancelled') DEFAULT 'pending',
  `subtotal` decimal(10,2) NOT NULL,
  `delivery_fee` decimal(8,2) DEFAULT 0.00,
  `tax_amount` decimal(8,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `special_instructions` text DEFAULT NULL,
  `estimated_delivery_time` timestamp NULL DEFAULT NULL,
  `actual_delivery_time` timestamp NULL DEFAULT NULL,
  `lead_time_minutes` int(11) DEFAULT NULL,
  `is_paid` tinyint(1) DEFAULT 0,
  `payment_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `cook_id`, `delivery_agent_id`, `delivery_address_id`, `order_type`, `scheduled_for`, `delivery_method`, `payment_method`, `order_status`, `subtotal`, `delivery_fee`, `tax_amount`, `total_amount`, `special_instructions`, `estimated_delivery_time`, `actual_delivery_time`, `lead_time_minutes`, `is_paid`, `payment_id`, `created_at`, `updated_at`) VALUES
(1, 'ORD001', 1, 1, 1, 1, 'one_time', NULL, 'delivery', 'card', 'pending', 25.98, 3.99, 2.00, 31.97, NULL, '2025-08-12 13:30:00', NULL, NULL, 1, NULL, '2025-09-07 14:53:19', '2025-09-07 14:53:19'),
(2, 'ORD002', 2, 1, 1, 3, 'one_time', NULL, 'pickup', 'cash', 'pending', 9.99, 0.00, 0.80, 10.79, NULL, NULL, NULL, NULL, 0, NULL, '2025-09-07 14:53:19', '2025-09-07 14:53:19'),
(3, 'ORD003', 1, 1, 1, 2, 'scheduled', NULL, 'delivery', 'wallet', 'pending', 12.99, 3.99, 1.00, 17.98, NULL, '2025-08-13 07:00:00', NULL, NULL, 1, NULL, '2025-09-07 14:53:19', '2025-09-07 14:53:19'),
(4, 'ORD004', 2, 1, 1, 4, 'one_time', NULL, 'delivery', 'card', 'pending', 8.99, 3.99, 0.70, 13.68, NULL, '2025-08-12 14:45:00', NULL, NULL, 1, NULL, '2025-09-07 14:53:19', '2025-09-07 14:53:19'),
(5, 'ORD005', 1, 1, 1, 1, 'subscription', NULL, 'delivery', 'card', 'pending', 5.50, 3.99, 0.50, 9.99, NULL, '2025-08-14 12:30:00', NULL, NULL, 1, NULL, '2025-09-07 14:53:19', '2025-09-07 14:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `meal_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(8,2) NOT NULL,
  `customization_requests` text DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `meal_id`, `quantity`, `unit_price`, `customization_requests`, `subtotal`, `created_at`) VALUES
(1, 1, 1, 2, 12.99, NULL, 25.98, '2025-09-07 14:53:19'),
(2, 2, 2, 1, 9.99, NULL, 9.99, '2025-09-07 14:53:19'),
(3, 3, 1, 1, 12.99, NULL, 12.99, '2025-09-07 14:53:19'),
(4, 4, 4, 1, 8.99, NULL, 8.99, '2025-09-07 14:53:19'),
(5, 5, 5, 1, 5.50, NULL, 5.50, '2025-09-07 14:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `order_status_history`
--

CREATE TABLE `order_status_history` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `status` enum('pending','confirmed','preparing','ready','picked_up','delivered','cancelled') NOT NULL,
  `notes` text DEFAULT NULL,
  `updated_by_type` enum('customer','cook','delivery_agent','admin','system') NOT NULL,
  `updated_by_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_status_history`
--

INSERT INTO `order_status_history` (`id`, `order_id`, `status`, `notes`, `updated_by_type`, `updated_by_id`, `created_at`) VALUES
(1, 1, 'confirmed', 'Cook accepted the order', 'cook', 1, '2025-09-07 14:53:19'),
(2, 2, 'ready', 'Order prepared and ready for pickup', 'cook', 1, '2025-09-07 14:53:19'),
(3, 3, 'pending', 'Scheduled for tomorrow', 'system', NULL, '2025-09-07 14:53:19'),
(4, 4, 'picked_up', 'Picked up by delivery agent', 'delivery_agent', 1, '2025-09-07 14:53:19'),
(5, 5, 'delivered', 'Enjoy your meal!', 'delivery_agent', 1, '2025-09-07 14:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `reviewer_type` enum('customer','cook','delivery_agent') NOT NULL,
  `reviewer_id` int(11) NOT NULL,
  `reviewee_type` enum('customer','cook','delivery_agent','meal') NOT NULL,
  `reviewee_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `review_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `order_id`, `reviewer_type`, `reviewer_id`, `reviewee_type`, `reviewee_id`, `rating`, `review_text`, `created_at`) VALUES
(1, 1, 'customer', 1, 'cook', 1, 5, 'Amazing butter chicken!', '2025-09-07 14:53:19'),
(2, 2, 'customer', 2, 'cook', 1, 4, 'Pizza was great, but could be hotter.', '2025-09-07 14:53:19'),
(3, 3, 'customer', 1, 'cook', 1, 5, 'Perfect as always.', '2025-09-07 14:53:19'),
(4, 4, 'customer', 2, 'cook', 1, 3, 'Tacos were okay, but a bit soggy.', '2025-09-07 14:53:19'),
(5, 5, 'customer', 1, 'cook', 1, 5, 'Loved the chocolate cake!', '2025-09-07 14:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `subscription_plans`
--

CREATE TABLE `subscription_plans` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `meal_id` int(11) NOT NULL,
  `plan_name` varchar(255) NOT NULL,
  `frequency` enum('daily','weekly','monthly') NOT NULL,
  `delivery_days` set('monday','tuesday','wednesday','thursday','friday','saturday','sunday') DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `next_delivery_date` date DEFAULT NULL,
  `total_deliveries` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscription_plans`
--

INSERT INTO `subscription_plans` (`id`, `customer_id`, `meal_id`, `plan_name`, `frequency`, `delivery_days`, `start_date`, `end_date`, `is_active`, `next_delivery_date`, `total_deliveries`, `created_at`) VALUES
(1, 1, 5, 'Dessert Every Friday', 'weekly', 'friday', '2025-08-01', NULL, 1, '2025-08-15', 0, '2025-09-07 14:53:19'),
(2, 2, 2, 'Pizza Mondays', 'weekly', 'monday', '2025-08-01', NULL, 1, '2025-08-18', 0, '2025-09-07 14:53:19'),
(3, 1, 1, 'Daily Curry', 'daily', 'monday,tuesday,wednesday,thursday,friday', '2025-08-10', NULL, 1, '2025-08-13', 0, '2025-09-07 14:53:19'),
(4, 2, 4, 'Taco Tuesday Special', 'weekly', 'tuesday', '2025-08-01', NULL, 1, '2025-08-19', 0, '2025-09-07 14:53:19'),
(5, 1, 3, 'Healthy Stir Fry', 'monthly', 'wednesday', '2025-08-01', NULL, 1, '2025-09-01', 0, '2025-09-07 14:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL,
  `description` text DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_by`, `updated_at`) VALUES
(1, 'commission_rate_cook', '0.15', 'Commission rate for cooks (15%)', NULL, '2025-09-07 14:52:32'),
(2, 'commission_rate_delivery', '0.10', 'Commission rate for delivery agents (10%)', NULL, '2025-09-07 14:52:32'),
(3, 'default_delivery_fee', '3.99', 'Default delivery fee', NULL, '2025-09-07 14:52:32'),
(4, 'free_delivery_threshold', '25.00', 'Minimum order amount for free delivery', NULL, '2025-09-07 14:52:32'),
(5, 'max_delivery_distance', '10.00', 'Maximum delivery distance in kilometers', NULL, '2025-09-07 14:52:32'),
(6, 'order_cancellation_time', '30', 'Time limit for order cancellation in minutes', NULL, '2025-09-07 14:52:32'),
(7, 'app_maintenance_mode', '0', 'Application maintenance mode (0=off, 1=on)', NULL, '2025-09-07 14:52:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `user_role` varchar(32) NOT NULL DEFAULT '''customer''',
  `is_active` tinyint(1) DEFAULT 1,
  `is_banned` tinyint(1) DEFAULT 0,
  `is_setup` tinyint(1) DEFAULT 0,
  --`email_verified` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `username`, `password_hash`, `phone`, `user_role`, `is_active`, `is_banned`, `email_verified`, `created_at`, `updated_at`) VALUES
(1, 'customer', NULL, '$2a$12$89GV44Xzdk8COK6nDIkWLOlKt5L8q4dKUEAtTbGq.O0f45nQoHIOe', '555-1111', 'customer', 1, 0, 1, '2025-09-07 14:53:19', '2025-09-07 16:36:18'),
(2, 'jane', NULL, '$2y$10$SqOELCxSpeB5Jsk78tKzA.VugFpGrCz8qC5kUpwnHfGZpK94s0OMu', '555-2222', 'customer', 1, 0, 1, '2025-09-07 14:53:19', '2025-10-16 18:28:59'),
(3, 'cook.mike@example.com', NULL, 'hash789', '555-3333', 'customer', 1, 0, 1, '2025-09-07 14:53:19', '2025-09-07 14:53:19'),
(4, 'agent.lisa@example.com', NULL, 'hash321', '555-4444', 'customer', 1, 0, 0, '2025-09-07 14:53:19', '2025-09-07 14:53:19'),
(5, 'admin', NULL, '$2a$12$7U5j3tA9Tw32k5sU2fXK3umu/sMdiq54lDYSsFuQViihiuZmjoUFm', '555-5555', 'admin', 1, 0, 1, '2025-09-07 14:53:19', '2025-09-07 16:13:59'),
(6, 'nigga', NULL, '$2y$10$giAAWHLqumk6OnoTIBMBY.mW68Ir1K96OAKnm1OWclRjmN5Od8Jt2', NULL, 'customer', 1, 0, 0, '2025-10-16 16:58:37', '2025-10-16 16:58:37'),
(7, 'nig', NULL, '$2y$10$SqOELCxSpeB5Jsk78tKzA.VugFpGrCz8qC5kUpwnHfGZpK94s0OMu', NULL, 'customer', 1, 0, 0, '2025-10-16 16:59:45', '2025-10-16 16:59:45');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role` enum('customer','cook','delivery_agent','admin') NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`id`, `user_id`, `role`, `is_active`, `created_at`) VALUES
(1, 1, 'customer', 1, '2025-09-07 14:53:19'),
(2, 2, 'customer', 1, '2025-09-07 14:53:19'),
(3, 3, 'cook', 1, '2025-09-07 14:53:19'),
(4, 4, 'delivery_agent', 1, '2025-09-07 14:53:19'),
(5, 5, 'admin', 1, '2025-09-07 14:53:19');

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
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `customer_favorites`
--
ALTER TABLE `customer_favorites`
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
  ADD KEY `user_id` (`user_id`);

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
-- Indexes for table `meal_availability`
--
ALTER TABLE `meal_availability`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meal_images`
--
ALTER TABLE `meal_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `meal_id` (`meal_id`);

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
  ADD KEY `order_id` (`order_id`),
  ADD KEY `idx_ratings_reviewee` (`reviewee_type`,`reviewee_id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cook_availability`
--
ALTER TABLE `cook_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cook_earnings`
--
ALTER TABLE `cook_earnings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cook_profiles`
--
ALTER TABLE `cook_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `customer_favorites`
--
ALTER TABLE `customer_favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `customer_payment_methods`
--
ALTER TABLE `customer_payment_methods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_profiles`
--
ALTER TABLE `customer_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `delivery_earnings`
--
ALTER TABLE `delivery_earnings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_fee_rates`
--
ALTER TABLE `delivery_fee_rates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `delivery_profiles`
--
ALTER TABLE `delivery_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `delivery_vehicles`
--
ALTER TABLE `delivery_vehicles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `meals`
--
ALTER TABLE `meals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `meal_availability`
--
ALTER TABLE `meal_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meal_images`
--
ALTER TABLE `meal_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `order_status_history`
--
ALTER TABLE `order_status_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
  ADD CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `complaints_ibfk_2` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `cook_availability`
--
ALTER TABLE `cook_availability`
  ADD CONSTRAINT `cook_availability_ibfk_1` FOREIGN KEY (`cook_id`) REFERENCES `cook_profiles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cook_earnings`
--
ALTER TABLE `cook_earnings`
  ADD CONSTRAINT `cook_earnings_ibfk_1` FOREIGN KEY (`cook_id`) REFERENCES `cook_profiles` (`id`),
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
  ADD CONSTRAINT `customer_addresses_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_profiles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_favorites`
--
ALTER TABLE `customer_favorites`
  ADD CONSTRAINT `customer_favorites_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_profiles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `customer_favorites_ibfk_2` FOREIGN KEY (`meal_id`) REFERENCES `meals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_payment_methods`
--
ALTER TABLE `customer_payment_methods`
  ADD CONSTRAINT `customer_payment_methods_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_profiles` (`id`) ON DELETE CASCADE;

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
--chathura
ALTER TABLE `meals`
  ADD CONSTRAINT `meals_ibfk_1` FOREIGN KEY (`cook_id`) REFERENCES `cook_profiles` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `meals_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `meal_availability`
--
ALTER TABLE `meal_availability`
  ADD CONSTRAINT `meal_availability_ibfk_1` FOREIGN KEY (`meal_id`) REFERENCES `meals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meal_images`
--
ALTER TABLE `meal_images`
  ADD CONSTRAINT `meal_images_ibfk_1` FOREIGN KEY (`meal_id`) REFERENCES `meals` (`id`) ON DELETE CASCADE;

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
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_profiles` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`cook_id`) REFERENCES `cook_profiles` (`id`),
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`delivery_agent_id`) REFERENCES `delivery_profiles` (`id`),
  ADD CONSTRAINT `orders_ibfk_4` FOREIGN KEY (`delivery_address_id`) REFERENCES `customer_addresses` (`id`);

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
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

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
