-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 29, 2025 at 06:03 AM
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
  `ratings_count` int(11) NOT NULL DEFAULT 0,
  `total_orders` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cook_profiles`
--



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

-- --------------------------------------------------------

--
-- Table structure for table `customer_cart`
--

CREATE TABLE `customer_cart` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `meal_id` int(11) NOT NULL,
  `count` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_cart`
--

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
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_profiles`
--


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
  `available_days` varchar(7) NOT NULL DEFAULT '1111111',
  `max_orders` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_featured` tinyint(1) DEFAULT 0,
  `featured_until` timestamp NULL DEFAULT NULL,
  `daily_limit` int(11) DEFAULT NULL,
  `current_orders_count` int(11) DEFAULT 0,
  `rating_average` decimal(3,2) DEFAULT 0.00,
  `ratings_count` int(11) NOT NULL DEFAULT 0,
  `total_orders` int(11) DEFAULT 0,
  `boost_expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meals`
--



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

-- --------------------------------------------------------

--
-- Table structure for table `meal_options`
--

CREATE TABLE `meal_options` (
  `option_id` int(11) NOT NULL,
  `meal_id` int(11) NOT NULL,
  `option_group_name` varchar(255) NOT NULL,
  `option_label` varchar(255) NOT NULL,
  `option_value` varchar(255) DEFAULT NULL,
  `is_currency_adjustment` tinyint(4) NOT NULL DEFAULT 0,
  `is_multi_valued` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meal_options`
--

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

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(50) DEFAULT NULL,
  `customer_id` int(11) NOT NULL,
  `cook_id` int(11) NOT NULL,
  `delivery_agent_id` int(11) DEFAULT NULL,
  `delivery_address_id` int(11) NOT NULL,
  `order_type` enum('one_time','scheduled','subscription') NOT NULL DEFAULT 'one_time',
  `scheduled_for` timestamp NULL DEFAULT NULL,
  `delivery_method` enum('delivery','pickup') NOT NULL,
  `payment_method` enum('card','cash','wallet') NOT NULL,
  `order_status` enum('pending','confirmed','preparing','ready','picked_up','delivered','cancelled') DEFAULT 'pending',
  `subtotal` decimal(10,2) NOT NULL,
  `delivery_fee` decimal(8,2) DEFAULT 0.00,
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


-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL DEFAULT '',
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `customer_cart`
--
ALTER TABLE `customer_cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `customer_payment_methods`
--
ALTER TABLE `customer_payment_methods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_profiles`
--
ALTER TABLE `customer_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `meal_images`
--
ALTER TABLE `meal_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `meal_options`
--
ALTER TABLE `meal_options`
  MODIFY `option_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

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
--chathura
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
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`delivery_agent_id`) REFERENCES `delivery_profiles` (`id`) ON DELETE SET NULL;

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




-- Dummy Data Inserts for HomePlate Database
-- Run this after creating the database structure

-- Insert Users
INSERT INTO `users` (`id`, `email`, `username`, `password_hash`, `phone`, `user_role`, `is_active`, `is_banned`, `is_setup`, `created_at`) VALUES
(1, 'admin@homeplate.com', 'admin', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0001', 'admin', 1, 0, 1, NOW()),
(2, 'john@mail.com', 'john', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0002', 'customer', 1, 0, 1, NOW()),
(3, 'david@mail.com', 'david', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0003', 'customer', 1, 0, 1, NOW()),
(4, 'chef.mario@mail.com', 'chefmario', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0004', 'chef', 1, 0, 1, NOW()),
(5, 'chef.emma@mail.com', 'chefemma', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0005', 'chef', 1, 0, 1, NOW()),
(6, 'driver.mike@mail.com', 'drivermike', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0006', 'delivery_agent', 1, 0, 1, NOW()),
(7, 'driver.lisa@mail.com', 'driverlisa', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0007', 'delivery_agent', 1, 0, 1, NOW());

-- Insert Categories
INSERT INTO `categories` (`id`, `name`, `description`, `image`, `is_active`, `created_at`) VALUES
(1, 'Italian', 'Authentic Italian cuisine', 'italian.jpg', 1, NOW()),
(2, 'Asian', 'Asian fusion dishes', 'asian.jpg', 1, NOW()),
(3, 'American', 'Classic American comfort food', 'american.jpg', 1, NOW()),
(4, 'Mexican', 'Traditional Mexican dishes', 'mexican.jpg', 1, NOW()),
(5, 'Desserts', 'Sweet treats and desserts', 'desserts.jpg', 1, NOW()),
(6, 'Healthy', 'Nutritious and diet-friendly meals', 'healthy.jpg', 1, NOW()),
(7, 'Indian', 'Traditional Indian cuisine', 'indian.jpg', 1, NOW());

-- Insert Customer Profiles (using user_id which must be unique)
INSERT INTO `customer_profiles` (`id`, `user_id`, `first_name`, `last_name`, `profile_image`, `date_of_birth`, `created_at`) VALUES
(1, 2, 'John', 'Smith', NULL, '1990-05-15', NOW()),
(2, 3, 'Sarah', 'Johnson', NULL, '1985-08-22', NOW());

-- Insert Cook Profiles (using user_id which must be unique)
INSERT INTO `cook_profiles` (`id`, `user_id`, `business_name`, `first_name`, `last_name`, `profile_image`, `bio`, `specialties`, `experience_years`, `kitchen_address`, `is_online`, `account_balance`, `hygiene_inspection_status`, `rating_average`, `total_orders`, `created_at`) VALUES
(1, 4, 'Mario\'s Italian Kitchen', 'Mario', 'Rossi', NULL, 'Authentic Italian chef with 15 years of experience', 'Italian, Pasta, Pizza', 15, '123 Culinary Street, Food City', 1, 0.00, 'approved', 4.85, 0, NOW()),
(2, 5, 'Emma\'s Asian Fusion', 'Emma', 'Chen', NULL, 'Specializing in Asian fusion cuisine', 'Chinese, Thai, Japanese', 10, '456 Flavor Avenue, Food City', 1, 0.00, 'approved', 4.75, 0, NOW());

-- Insert Delivery Profiles (using user_id which must be unique)
INSERT INTO `delivery_profiles` (`id`, `user_id`, `first_name`, `last_name`, `profile_image`, `phone`, `is_online`, `current_latitude`, `current_longitude`, `account_balance`, `rating_average`, `total_deliveries`, `created_at`) VALUES
(1, 6, 'Mike', 'Anderson', NULL, '555-0006', 1, 40.712800, -74.006000, 0.00, 4.90, 0, NOW()),
(2, 7, 'Lisa', 'Martinez', NULL, '555-0007', 1, 40.730600, -73.935200, 0.00, 4.85, 0, NOW());

-- Insert Customer Addresses (customer_id references customer_profiles.user_id)
INSERT INTO `customer_addresses` (`id`, `customer_id`, `address_line1`, `address_line2`, `city`, `state`, `postal_code`, `country`, `latitude`, `longitude`, `is_default`, `created_at`) VALUES
(1, 2, '789 Main Street', 'Apt 4B', 'Food City', 'FC', '12345', 'USA', 40.748800, -73.985600, 1, NOW()),
(2, 2, '321 Oak Avenue', NULL, 'Food City', 'FC', '12346', 'USA', 40.758900, -73.985100, 0, NOW()),
(3, 3, '555 Elm Street', 'Suite 200', 'Food City', 'FC', '12347', 'USA', 40.730800, -73.997500, 1, NOW());

-- Insert Meals (cook_id references cook_profiles.user_id)
INSERT INTO `meals` (`id`, `cook_id`, `category_id`, `name`, `description`, `price`, `prep_time`, `serves`, `available_days`, `max_orders`, `is_active`, `is_featured`, `daily_limit`, `rating_average`, `total_orders`, `created_at`) VALUES
(1, 4, 1, 'Spaghetti Carbonara', 'Classic Italian pasta with creamy egg sauce and crispy bacon', 14.99, 25, 2, '1111111', 20, 1, 1, 15, 4.90, 0, NOW()),
(2, 4, 1, 'Margherita Pizza', 'Traditional pizza with fresh mozzarella, tomatoes, and basil', 12.99, 20, 2, '1111111', 25, 1, 0, 20, 4.85, 0, NOW()),
(3, 5, 2, 'Pad Thai', 'Stir-fried rice noodles with shrimp, tofu, and peanuts', 13.50, 20, 2, '1111111', 15, 1, 1, 12, 4.80, 0, NOW()),
(4, 5, 2, 'Chicken Teriyaki Bowl', 'Grilled chicken with teriyaki glaze over steamed rice', 11.99, 18, 1, '1111111', 20, 1, 0, 18, 4.75, 0, NOW()),
(5, 4, 5, 'Tiramisu', 'Classic Italian dessert with coffee-soaked ladyfingers', 7.99, 15, 4, '1111111', 10, 1, 0, 8, 4.95, 0, NOW());

-- Insert Meal Images
INSERT INTO `meal_images` (`id`, `meal_id`, `image_url`, `is_primary`, `created_at`) VALUES
(1, 1, 'carbonara_1.jpg', 1, NOW()),
(2, 2, 'pizza_1.jpg', 1, NOW()),
(3, 3, 'padthai_1.jpg', 1, NOW()),
(4, 4, 'teriyaki_1.jpg', 1, NOW()),
(5, 5, 'tiramisu_1.jpg', 1, NOW());

-- Insert Meal Options
INSERT INTO `meal_options` (`option_id`, `meal_id`, `option_group_name`, `option_label`, `option_value`, `is_currency_adjustment`, `is_multi_valued`) VALUES
(1, 1, 'Portion Size', 'Regular', NULL, 0, 0),
(2, 1, 'Portion Size', 'Large', '3.00', 1, 0),
(3, 1, 'Add-ons', 'Extra Parmesan', '1.50', 1, 0),
(4, 2, 'Size', '10 inch', NULL, 0, 0),
(5, 2, 'Size', '14 inch', '5.00', 1, 0),
(6, 3, 'Spice Level', 'Mild', NULL, 0, 0),
(7, 3, 'Spice Level', 'Medium', NULL, 0, 0);

-- Insert Orders (customer_id and cook_id reference user_id from profiles)
INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `cook_id`, `delivery_agent_id`, `delivery_address_id`, `order_type`, `delivery_method`, `payment_method`, `order_status`, `subtotal`, `delivery_fee`, `total_amount`, `special_instructions`, `is_paid`, `created_at`) VALUES
(1, 'ORD20251229001', 2, 4, 1, 1, 'one_time', 'delivery', 'card', 'delivered', 14.99, 3.99, 18.98, 'Please ring doorbell twice', 1, NOW() - INTERVAL 2 DAY),
(2, 'ORD20251229002', 3, 5, 2, 3, 'one_time', 'delivery', 'card', 'preparing', 25.49, 3.99, 29.48, NULL, 1, NOW()),
(3, 'ORD20251229003', 2, 4, NULL, 1, 'one_time', 'pickup', 'cash', 'ready', 12.99, 0.00, 12.99, NULL, 0, NOW());

-- Insert Order Items
INSERT INTO `order_items` (`id`, `order_id`, `meal_id`, `quantity`, `unit_price`, `customization_requests`, `subtotal`, `created_at`) VALUES
(1, 1, 1, 1, 14.99, 'Regular portion', 14.99, NOW() - INTERVAL 2 DAY),
(2, 2, 3, 1, 13.50, 'Medium spice', 13.50, NOW()),
(3, 2, 4, 1, 11.99, NULL, 11.99, NOW()),
(4, 3, 2, 1, 12.99, '10 inch', 12.99, NOW());

-- Insert Order Status History
INSERT INTO `order_status_history` (`id`, `order_id`, `status`, `notes`, `updated_by_type`, `updated_by_id`, `created_at`) VALUES
(1, 1, 'pending', 'Order placed', 'customer', 2, NOW() - INTERVAL 2 DAY),
(2, 1, 'confirmed', 'Chef accepted order', 'cook', 4, NOW() - INTERVAL 2 DAY),
(3, 1, 'delivered', 'Successfully delivered', 'delivery_agent', 6, NOW() - INTERVAL 2 DAY),
(4, 2, 'pending', 'Order placed', 'customer', 3, NOW()),
(5, 2, 'confirmed', 'Chef accepted order', 'cook', 5, NOW());

-- Insert Delivery Vehicles
INSERT INTO `delivery_vehicles` (`id`, `delivery_agent_id`, `vehicle_type`, `vehicle_make`, `vehicle_model`, `license_plate`, `insurance_number`, `insurance_expiry`, `is_active`, `created_at`) VALUES
(1, 1, 'motorcycle', 'Honda', 'PCX 150', 'ABC-1234', 'INS-001-2024', '2026-12-31', 1, NOW()),
(2, 2, 'bicycle', 'Trek', 'FX Sport', 'BIKE-567', 'INS-002-2024', '2026-12-31', 1, NOW());

-- Insert Delivery Fee Rates
INSERT INTO `delivery_fee_rates` (`id`, `distance_from_km`, `distance_to_km`, `base_fee`, `per_km_fee`, `is_active`, `created_at`) VALUES
(1, 0.00, 3.00, 2.99, 0.00, 1, NOW()),
(2, 3.01, 5.00, 3.99, 0.50, 1, NOW()),
(3, 5.01, 10.00, 4.99, 0.75, 1, NOW()),
(4, 10.01, 999.99, 6.99, 1.00, 1, NOW());

-- Insert System Settings
INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_by`, `updated_at`) VALUES
(1, 'commission_rate_cook', '0.15', 'Commission rate for cooks (15%)', 1, NOW()),
(2, 'commission_rate_delivery', '0.10', 'Commission rate for delivery agents (10%)', 1, NOW()),
(3, 'default_delivery_fee', '3.99', 'Default delivery fee', 1, NOW()),
(4, 'free_delivery_threshold', '25.00', 'Minimum order amount for free delivery', 1, NOW()),
(5, 'max_delivery_distance', '10.00', 'Maximum delivery distance in kilometers', 1, NOW());

-- Insert Ratings
INSERT INTO `ratings` (`id`, `order_id`, `reviewer_type`, `reviewer_id`, `reviewee_type`, `reviewee_id`, `rating`, `review_text`, `created_at`) VALUES
(1, 1, 'customer', 2, 'cook', 4, 5, 'Amazing pasta! Just like in Italy!', NOW() - INTERVAL 2 DAY),
(2, 1, 'customer', 2, 'delivery_agent', 6, 5, 'Fast and friendly delivery', NOW() - INTERVAL 2 DAY),
(3, 1, 'customer', 2, 'meal', 1, 5, 'Best carbonara I\'ve ever had', NOW() - INTERVAL 2 DAY);

-- Insert Notifications
INSERT INTO `notifications` (`id`, `user_id`, `user_role`, `type`, `title`, `message`, `is_read`, `order_id`, `created_at`) VALUES
(1, 3, 'customer', 'order_update', 'Order Confirmed', 'Your order ORD20251229002 has been confirmed by the chef', 0, 2, NOW()),
(2, 5, 'cook', 'order_update', 'New Order', 'You have received a new order', 1, 2, NOW()),
(3, 3, 'customer', 'promotion', 'Special Offer', 'Get 20% off on your next order above $30!', 0, NULL, NOW());

-- Insert User Roles
INSERT INTO `user_roles` (`id`, `user_id`, `role`, `is_active`, `created_at`) VALUES
(1, 1, 'admin', 1, NOW()),
(2, 2, 'customer', 1, NOW()),
(3, 3, 'customer', 1, NOW()),
(4, 4, 'cook', 1, NOW()),
(5, 5, 'cook', 1, NOW()),
(6, 6, 'delivery_agent', 1, NOW()),
(7, 7, 'delivery_agent', 1, NOW());






COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
-- Dummy Data Inserts for HomePlate Database
-- Run this after creating the database structure


