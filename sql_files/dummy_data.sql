-- Dummy Data Inserts for HomePlate Database
-- Run this after creating the database structure

USE homeplate;
SET FOREIGN_KEY_CHECKS = 0;
-- Insert Users
DELETE FROM `users`;
INSERT INTO `users` (`id`, `email`, `username`, `password_hash`, `phone`, `user_role`, `is_active`, `is_banned`, `is_setup`, `created_at`) VALUES
(1, 'admin@homeplate.com', 'admin', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0001', 'admin', 1, 0, 1, NOW()),
(2, 'john@mail.com', 'john', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0002', 'customer', 1, 0, 1, NOW()),
(3, 'david@mail.com', 'david', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0003', 'customer', 1, 0, 1, NOW()),
(4, 'chef.mario@mail.com', 'chefmario', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0004', 'chef', 1, 0, 1, NOW()),
(5, 'chef.emma@mail.com', 'chefemma', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0005', 'chef', 1, 0, 1, NOW()),
(6, 'driver.mike@mail.com', 'drivermike', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0006', 'delivery_agent', 1, 0, 1, NOW()),
(7, 'driver.lisa@mail.com', 'driverlisa', '$2a$12$EfKiqwhVs3a.d/7xxQnmCeVqtJpqglxiiDXHzhGdyyPOekL8u.A0u', '555-0007', 'delivery_agent', 1, 0, 1, NOW());

-- Insert Categories
DELETE FROM `categories`;

INSERT INTO `categories` (`id`, `name`, `description`, `image`, `is_active`, `created_at`) VALUES
(1, 'Italian', 'Authentic Italian cuisine', 'italian.jpg', 1, NOW()),
(2, 'Asian', 'Asian fusion dishes', 'asian.jpg', 1, NOW()),
(3, 'American', 'Classic American comfort food', 'american.jpg', 1, NOW()),
(4, 'Mexican', 'Traditional Mexican dishes', 'mexican.jpg', 1, NOW()),
(5, 'Desserts', 'Sweet treats and desserts', 'desserts.jpg', 1, NOW()),
(6, 'Healthy', 'Nutritious and diet-friendly meals', 'healthy.jpg', 1, NOW()),
(7, 'Indian', 'Traditional Indian cuisine', 'indian.jpg', 1, NOW());

-- Insert Customer Profiles (using user_id which must be unique)
DELETE FROM `customer_profiles`;

INSERT INTO `customer_profiles` (`id`, `user_id`, `first_name`, `last_name`, `profile_image`, `date_of_birth`, `created_at`) VALUES
(1, 2, 'John', 'Smith', NULL, '1990-05-15', NOW()),
(2, 3, 'Sarah', 'Johnson', NULL, '1985-08-22', NOW());

-- Insert Cook Profiles (using user_id which must be unique)
DELETE FROM `cook_profiles`;

INSERT INTO `cook_profiles` (`id`, `user_id`, `business_name`, `first_name`, `last_name`, `profile_image`, `bio`, `specialties`, `experience_years`, `kitchen_address`, `is_online`, `account_balance`, `hygiene_inspection_status`, `rating_average`, `total_orders`, `created_at`) VALUES
(1, 4, 'Mario\'s Italian Kitchen', 'Mario', 'Rossi', NULL, 'Authentic Italian chef with 15 years of experience', 'Italian, Pasta, Pizza', 15, '123 Culinary Street, Food City', 1, 0.00, 'approved', 4.85, 0, NOW()),
(2, 5, 'Emma\'s Asian Fusion', 'Emma', 'Chen', NULL, 'Specializing in Asian fusion cuisine', 'Chinese, Thai, Japanese', 10, '456 Flavor Avenue, Food City', 1, 0.00, 'approved', 4.75, 0, NOW());

-- Insert Delivery Profiles (using user_id which must be unique)
DELETE FROM `delivery_profiles`;

INSERT INTO `delivery_profiles` (`id`, `user_id`, `first_name`, `last_name`, `profile_image`, `phone`, `is_online`, `current_latitude`, `current_longitude`, `account_balance`, `rating_average`, `total_deliveries`, `created_at`) VALUES
(1, 6, 'Mike', 'Anderson', NULL, '555-0006', 1, 40.712800, -74.006000, 0.00, 4.90, 0, NOW()),
(2, 7, 'Lisa', 'Martinez', NULL, '555-0007', 1, 40.730600, -73.935200, 0.00, 4.85, 0, NOW());

-- Insert Customer Addresses (customer_id references customer_profiles.user_id)
DELETE FROM `customer_addresses`;

INSERT INTO `customer_addresses` (`id`, `customer_id`, `address_line1`, `address_line2`, `city`, `state`, `postal_code`, `country`, `latitude`, `longitude`, `is_default`, `created_at`) VALUES
(1, 2, '789 Main Street', 'Apt 4B', 'Food City', 'FC', '12345', 'USA', 40.748800, -73.985600, 1, NOW()),
(2, 2, '321 Oak Avenue', NULL, 'Food City', 'FC', '12346', 'USA', 40.758900, -73.985100, 0, NOW()),
(3, 3, '555 Elm Street', 'Suite 200', 'Food City', 'FC', '12347', 'USA', 40.730800, -73.997500, 1, NOW());

-- Insert Meals (cook_id references cook_profiles.user_id)
DELETE FROM `meals`;

INSERT INTO `meals` (`id`, `cook_id`, `category_id`, `name`, `description`, `price`, `prep_time`, `serves`, `available_days`, `max_orders`, `is_active`, `is_featured`, `daily_limit`, `rating_average`, `total_orders`, `created_at`) VALUES
(1, 4, 1, 'Spaghetti Carbonara', 'Classic Italian pasta with creamy egg sauce and crispy bacon', 14.99, 25, 2, '1111111', 20, 1, 1, 15, 4.90, 0, NOW()),
(2, 4, 1, 'Margherita Pizza', 'Traditional pizza with fresh mozzarella, tomatoes, and basil', 12.99, 20, 2, '1111111', 25, 1, 0, 20, 4.85, 0, NOW()),
(3, 5, 2, 'Pad Thai', 'Stir-fried rice noodles with shrimp, tofu, and peanuts', 13.50, 20, 2, '1111111', 15, 1, 1, 12, 4.80, 0, NOW()),
(4, 5, 2, 'Chicken Teriyaki Bowl', 'Grilled chicken with teriyaki glaze over steamed rice', 11.99, 18, 1, '1111111', 20, 1, 0, 18, 4.75, 0, NOW()),
(5, 4, 5, 'Tiramisu', 'Classic Italian dessert with coffee-soaked ladyfingers', 7.99, 15, 4, '1111111', 10, 1, 0, 8, 4.95, 0, NOW());

-- Insert Meal Images
DELETE FROM `meal_images`;

INSERT INTO `meal_images` (`id`, `meal_id`, `image_url`, `is_primary`, `created_at`) VALUES
(1, 1, 'carbonara_1.jpg', 1, NOW()),
(2, 2, 'pizza_1.jpg', 1, NOW()),
(3, 3, 'padthai_1.jpg', 1, NOW()),
(4, 4, 'teriyaki_1.jpg', 1, NOW()),
(5, 5, 'tiramisu_1.jpg', 1, NOW());

-- Insert Meal Options
DELETE FROM `meal_options`;

INSERT INTO `meal_options` (`option_id`, `meal_id`, `option_group_name`, `option_label`, `option_value`, `is_currency_adjustment`, `is_multi_valued`) VALUES
(1, 1, 'Portion Size', 'Regular', NULL, 0, 0),
(2, 1, 'Portion Size', 'Large', '3.00', 1, 0),
(3, 1, 'Add-ons', 'Extra Parmesan', '1.50', 1, 0),
(4, 2, 'Size', '10 inch', NULL, 0, 0),
(5, 2, 'Size', '14 inch', '5.00', 1, 0),
(6, 3, 'Spice Level', 'Mild', NULL, 0, 0),
(7, 3, 'Spice Level', 'Medium', NULL, 0, 0);

-- Insert Orders (customer_id and cook_id reference user_id from profiles)
DELETE FROM `orders`;

INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `cook_id`, `delivery_agent_id`, `delivery_address_id`, `order_type`, `delivery_method`, `payment_method`, `order_status`, `subtotal`, `delivery_fee`, `total_amount`, `special_instructions`, `is_paid`, `created_at`) VALUES
(1, 'ORD20251229001', 2, 4, 1, 1, 'one_time', 'delivery', 'card', 'delivered', 14.99, 3.99, 18.98, 'Please ring doorbell twice', 1, NOW() - INTERVAL 2 DAY),
(2, 'ORD20251229002', 3, 5, 2, 3, 'one_time', 'delivery', 'card', 'preparing', 25.49, 3.99, 29.48, NULL, 1, NOW()),
(3, 'ORD20251229003', 2, 4, NULL, 1, 'one_time', 'pickup', 'cash', 'ready', 12.99, 0.00, 12.99, NULL, 0, NOW());

-- Insert Order Items
DELETE FROM `order_items`;

INSERT INTO `order_items` (`id`, `order_id`, `meal_id`, `quantity`, `unit_price`, `customization_requests`, `subtotal`, `created_at`) VALUES
(1, 1, 1, 1, 14.99, 'Regular portion', 14.99, NOW() - INTERVAL 2 DAY),
(2, 2, 3, 1, 13.50, 'Medium spice', 13.50, NOW()),
(3, 2, 4, 1, 11.99, NULL, 11.99, NOW()),
(4, 3, 2, 1, 12.99, '10 inch', 12.99, NOW());

-- Insert Order Status History
DELETE FROM `order_status_history`;

INSERT INTO `order_status_history` (`id`, `order_id`, `status`, `notes`, `updated_by_type`, `updated_by_id`, `created_at`) VALUES
(1, 1, 'pending', 'Order placed', 'customer', 2, NOW() - INTERVAL 2 DAY),
(2, 1, 'confirmed', 'Chef accepted order', 'cook', 4, NOW() - INTERVAL 2 DAY),
(3, 1, 'delivered', 'Successfully delivered', 'delivery_agent', 6, NOW() - INTERVAL 2 DAY),
(4, 2, 'pending', 'Order placed', 'customer', 3, NOW()),
(5, 2, 'confirmed', 'Chef accepted order', 'cook', 5, NOW());

-- Insert Delivery Vehicles
DELETE FROM `delivery_vehicles`;

INSERT INTO `delivery_vehicles` (`id`, `delivery_agent_id`, `vehicle_type`, `vehicle_make`, `vehicle_model`, `license_plate`, `insurance_number`, `insurance_expiry`, `is_active`, `created_at`) VALUES
(1, 1, 'motorcycle', 'Honda', 'PCX 150', 'ABC-1234', 'INS-001-2024', '2026-12-31', 1, NOW()),
(2, 2, 'bicycle', 'Trek', 'FX Sport', 'BIKE-567', 'INS-002-2024', '2026-12-31', 1, NOW());

-- Insert Delivery Fee Rates
DELETE FROM `delivery_fee_rates`;

INSERT INTO `delivery_fee_rates` (`id`, `distance_from_km`, `distance_to_km`, `base_fee`, `per_km_fee`, `is_active`, `created_at`) VALUES
(1, 0.00, 3.00, 2.99, 0.00, 1, NOW()),
(2, 3.01, 5.00, 3.99, 0.50, 1, NOW()),
(3, 5.01, 10.00, 4.99, 0.75, 1, NOW()),
(4, 10.01, 999.99, 6.99, 1.00, 1, NOW());

-- Insert System Settings
DELETE FROM `system_settings`;

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_by`, `updated_at`) VALUES
(1, 'commission_rate_cook', '0.15', 'Commission rate for cooks (15%)', 1, NOW()),
(2, 'commission_rate_delivery', '0.10', 'Commission rate for delivery agents (10%)', 1, NOW()),
(3, 'default_delivery_fee', '3.99', 'Default delivery fee', 1, NOW()),
(4, 'free_delivery_threshold', '25.00', 'Minimum order amount for free delivery', 1, NOW()),
(5, 'max_delivery_distance', '10.00', 'Maximum delivery distance in kilometers', 1, NOW());

-- Insert Ratings
DELETE FROM `ratings`;

INSERT INTO `ratings` (`id`, `order_id`, `reviewer_type`, `reviewer_id`, `reviewee_type`, `reviewee_id`, `rating`, `review_text`, `created_at`) VALUES
(1, 1, 'customer', 2, 'cook', 4, 5, 'Amazing pasta! Just like in Italy!', NOW() - INTERVAL 2 DAY),
(2, 1, 'customer', 2, 'delivery_agent', 6, 5, 'Fast and friendly delivery', NOW() - INTERVAL 2 DAY),
(3, 1, 'customer', 2, 'meal', 1, 5, 'Best carbonara I\'ve ever had', NOW() - INTERVAL 2 DAY);

-- Insert Notifications
DELETE FROM `notifications`;

INSERT INTO `notifications` (`id`, `user_id`, `user_role`, `type`, `title`, `message`, `is_read`, `order_id`, `created_at`) VALUES
(1, 3, 'customer', 'order_update', 'Order Confirmed', 'Your order ORD20251229002 has been confirmed by the chef', 0, 2, NOW()),
(2, 5, 'cook', 'order_update', 'New Order', 'You have received a new order', 1, 2, NOW()),
(3, 3, 'customer', 'promotion', 'Special Offer', 'Get 20% off on your next order above $30!', 0, NULL, NOW());

-- Insert User Roles
DELETE FROM `user_roles`;

INSERT INTO `user_roles` (`id`, `user_id`, `role`, `is_active`, `created_at`) VALUES
(1, 1, 'admin', 1, NOW()),
(2, 2, 'customer', 1, NOW()),
(3, 3, 'customer', 1, NOW()),
(4, 4, 'cook', 1, NOW()),
(5, 5, 'cook', 1, NOW()),
(6, 6, 'delivery_agent', 1, NOW()),
(7, 7, 'delivery_agent', 1, NOW());

SET FOREIGN_KEY_CHECKS = 1;