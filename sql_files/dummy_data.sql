-- Dummy data for HomePlate database
-- Respects foreign key constraints and maintains referential integrity

USE homeplate;

-- Disable foreign key checks temporarily for truncation
SET FOREIGN_KEY_CHECKS = 0;

-- Truncate all tables
TRUNCATE TABLE `admin_activity_logs`;
TRUNCATE TABLE `ratings`;
TRUNCATE TABLE `order_status_history`;
TRUNCATE TABLE `order_items`;
TRUNCATE TABLE `cook_earnings`;
TRUNCATE TABLE `delivery_earnings`;
TRUNCATE TABLE `orders`;
TRUNCATE TABLE `subscription_plans`;
TRUNCATE TABLE `customer_cart`;
TRUNCATE TABLE `meal_options`;
TRUNCATE TABLE `meal_images`;
TRUNCATE TABLE `meals`;
TRUNCATE TABLE `cook_availability`;
TRUNCATE TABLE `delivery_vehicles`;
TRUNCATE TABLE `customer_payment_methods`;
TRUNCATE TABLE `customer_addresses`;
TRUNCATE TABLE `notifications`;
TRUNCATE TABLE `messages`;
TRUNCATE TABLE `complaints`;
TRUNCATE TABLE `delivery_profiles`;
TRUNCATE TABLE `cook_profiles`;
TRUNCATE TABLE `customer_profiles`;
TRUNCATE TABLE `user_roles`;
TRUNCATE TABLE `users`;
TRUNCATE TABLE `categories`;
TRUNCATE TABLE `delivery_fee_rates`;
TRUNCATE TABLE `system_settings`;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- Insert Users (must be first - base table)
INSERT INTO `users` (`id`, `email`, `username`, `password_hash`, `phone`, `user_role`, `is_active`, `is_banned`, `is_setup`) VALUES
(1, 'john.customer@email.com', 'johncustomer', '$2y$10$abcdefghijklmnopqrstuvwxyz123456', '+94771234567', 'customer', 1, 0, 1),
(2, 'sarah.cook@email.com', 'sarahcook', '$2y$10$abcdefghijklmnopqrstuvwxyz123456', '+94772345678', 'cook', 1, 0, 1),
(3, 'mike.delivery@email.com', 'mikedelivery', '$2y$10$abcdefghijklmnopqrstuvwxyz123456', '+94773456789', 'delivery_agent', 1, 0, 1),
(4, 'admin@homeplate.com', 'admin', '$2y$10$abcdefghijklmnopqrstuvwxyz123456', '+94774567890', 'admin', 1, 0, 1);

-- Insert User Roles
INSERT INTO `user_roles` (`id`, `user_id`, `role`, `is_active`) VALUES
(1, 1, 'customer', 1),
(2, 2, 'cook', 1),
(3, 3, 'delivery_agent', 1),
(4, 4, 'admin', 1);

-- Insert Categories (independent table)
INSERT INTO `categories` (`id`, `name`, `description`, `image`, `is_active`) VALUES
(1, 'Sri Lankan', 'Traditional Sri Lankan cuisine', 'srilanka.jpg', 1),
(2, 'Chinese', 'Chinese dishes and stir-fries', 'chinese.jpg', 1),
(3, 'Italian', 'Pasta, pizza and Italian favorites', 'italian.jpg', 1);

-- Insert Customer Profiles (references users.id)
INSERT INTO `customer_profiles` (`id`, `user_id`, `first_name`, `last_name`, `profile_image`, `date_of_birth`) VALUES
(1, 1, 'John', 'Silva', 'john.jpg', '1990-05-15');

-- Insert Cook Profiles (references users.id)
INSERT INTO `cook_profiles` (`id`, `user_id`, `business_name`, `first_name`, `last_name`, `profile_image`, `bio`, `specialties`, `experience_years`, `kitchen_address`, `is_online`, `account_balance`, `hygiene_inspection_status`, `rating_average`, `ratings_count`, `total_orders`) VALUES
(1, 2, 'Sarah\'s Kitchen', 'Sarah', 'Fernando', 'sarah.jpg', 'Passionate home chef specializing in Sri Lankan cuisine', 'Rice & Curry, Kottu, Biriyani', 5, '123 Galle Road, Colombo 03', 1, 5000.00, 'approved', 4.50, 25, 100);

-- Insert Delivery Profiles (references users.id)
INSERT INTO `delivery_profiles` (`id`, `user_id`, `first_name`, `last_name`, `profile_image`, `phone`, `is_online`, `current_latitude`, `current_longitude`, `account_balance`, `rating_average`, `total_deliveries`) VALUES
(1, 3, 'Mike', 'Perera', 'mike.jpg', '+94773456789', 1, 6.92707800, 79.86124300, 2500.00, 4.70, 150);

-- Insert Customer Addresses (references customer_profiles.user_id)
INSERT INTO `customer_addresses` (`id`, `customer_id`, `address_line1`, `address_line2`, `city`, `state`, `postal_code`, `country`, `latitude`, `longitude`, `is_default`) VALUES
(1, 1, '45 Duplication Road', 'Apartment 3B', 'Colombo', 'Western Province', '00400', 'Sri Lanka', 6.91689200, 79.86130500, 1);

-- Insert Meals (references cook_profiles.user_id and categories.id)
INSERT INTO `meals` (`id`, `cook_id`, `category_id`, `name`, `description`, `price`, `prep_time`, `serves`, `available_days`, `max_orders`, `is_active`, `is_featured`, `daily_limit`, `rating_average`, `ratings_count`, `total_orders`) VALUES
(1, 2, 1, 'Rice & Curry Set', 'Traditional Sri Lankan rice and curry with 3 curries, dhal, and sambola', 450.00, 30, 1, '1111111', 20, 1, 1, 15, 4.60, 30, 85),
(2, 2, 1, 'Chicken Kottu', 'Spicy chicken kottu roti with vegetables', 550.00, 25, 1, '1111111', 15, 1, 0, 10, 4.40, 20, 65);

-- Insert Meal Images (references meals.id)
INSERT INTO `meal_images` (`id`, `meal_id`, `image_url`, `is_primary`) VALUES
(1, 1, 'rice-curry-1.jpg', 1),
(2, 2, 'kottu-1.jpg', 1);

-- Insert Meal Options (references meals.id)
INSERT INTO `meal_options` (`option_id`, `meal_id`, `option_group_name`, `option_label`, `option_value`, `is_currency_adjustment`, `is_multi_valued`) VALUES
(1, 1, 'Spice Level', 'Mild', 'mild', 0, 0),
(2, 1, 'Spice Level', 'Medium', 'medium', 0, 0),
(3, 1, 'Spice Level', 'Hot', 'hot', 0, 0),
(4, 2, 'Extra Meat', 'Add Extra Chicken', '100', 1, 0);

-- Insert Delivery Fee Rates (independent table)
INSERT INTO `delivery_fee_rates` (`id`, `distance_from_km`, `distance_to_km`, `base_fee`, `per_km_fee`, `is_active`) VALUES
(1, 0.00, 5.00, 150.00, 0.00, 1),
(2, 5.01, 10.00, 200.00, 15.00, 1),
(3, 10.01, 20.00, 300.00, 20.00, 1);

-- Insert Delivery Vehicles (references delivery_profiles.user_id)
INSERT INTO `delivery_vehicles` (`id`, `delivery_agent_id`, `vehicle_type`, `vehicle_make`, `vehicle_model`, `license_plate`, `insurance_number`, `insurance_expiry`, `is_active`) VALUES
(1, 3, 'motorcycle', 'Honda', 'CBR 150', 'ABC-1234', 'INS123456', '2026-12-31', 1);

-- Insert Orders (references customer_profiles.user_id, cook_profiles.user_id, delivery_profiles.user_id, customer_addresses.id)
INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `cook_id`, `delivery_agent_id`, `delivery_address_id`, `order_type`, `delivery_method`, `payment_method`, `order_status`, `subtotal`, `delivery_fee`, `total_amount`, `estimated_delivery_time`, `lead_time_minutes`, `is_paid`, `payment_id`) VALUES
(1, 'ORD-20251217-0001', 1, 2, 3, 1, 'one_time', 'delivery', 'card', 'delivered', 900.00, 150.00, 1050.00, '2024-12-15 13:30:00', 45, 1, 'pi_1234567890');

-- Insert Order Items (references orders.id and meals.id)
INSERT INTO `order_items` (`id`, `order_id`, `meal_id`, `quantity`, `unit_price`, `customization_requests`, `subtotal`) VALUES
(1, 1, 1, 2, 450.00, 'Medium spice level', 900.00);

-- Insert Order Status History (references orders.id)
INSERT INTO `order_status_history` (`id`, `order_id`, `status`, `notes`, `updated_by_type`, `updated_by_id`) VALUES
(1, 1, 'pending', 'Order placed', 'customer', 1),
(2, 1, 'confirmed', 'Order confirmed by cook', 'cook', 2),
(3, 1, 'preparing', 'Meal preparation started', 'cook', 2),
(4, 1, 'ready', 'Order ready for pickup', 'cook', 2),
(5, 1, 'picked_up', 'Picked up by delivery agent', 'delivery_agent', 3),
(6, 1, 'delivered', 'Successfully delivered', 'delivery_agent', 3);

-- Insert Ratings (references orders.id)
INSERT INTO `ratings` (`id`, `order_id`, `reviewer_type`, `reviewer_id`, `reviewee_type`, `reviewee_id`, `rating`, `review_text`) VALUES
(1, 1, 'customer', 1, 'cook', 2, 5, 'Excellent food! Very tasty and authentic.'),
(2, 1, 'customer', 1, 'delivery_agent', 3, 5, 'Fast delivery and friendly rider.');

-- Insert Cook Earnings (references cook_profiles.user_id and orders.id)
INSERT INTO `cook_earnings` (`id`, `cook_id`, `order_id`, `base_amount`, `commission_rate`, `commission_amount`, `net_earnings`, `payout_status`) VALUES
(1, 2, 1, 900.00, 0.1500, 135.00, 765.00, 'paid');

-- Insert Delivery Earnings (references delivery_profiles.user_id and orders.id)
INSERT INTO `delivery_earnings` (`id`, `delivery_agent_id`, `order_id`, `delivery_fee`, `commission_rate`, `commission_amount`, `net_earnings`, `distance_km`, `payout_status`) VALUES
(1, 3, 1, 150.00, 0.2000, 30.00, 120.00, 3.50, 'paid');

-- Insert System Settings (references users.id for updated_by)
INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_by`) VALUES
(1, 'platform_commission_rate', '0.15', 'Commission rate charged to cooks (15%)', 4),
(2, 'delivery_commission_rate', '0.20', 'Commission rate charged to delivery agents (20%)', 4),
(3, 'max_delivery_distance', '20', 'Maximum delivery distance in kilometers', 4);

-- Insert Notifications (references users.id and orders.id)
INSERT INTO `notifications` (`id`, `user_id`, `user_role`, `type`, `title`, `message`, `is_read`, `order_id`) VALUES
(1, 1, 'customer', 'order_update', 'Order Delivered', 'Your order #ORD-20251217-0001 has been delivered successfully.', 1, 1),
(2, 2, 'cook', 'order_update', 'New Order Received', 'You have received a new order #ORD-20251217-0001.', 1, 1);