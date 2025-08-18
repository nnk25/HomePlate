-- 1. Users
INSERT INTO users (email, password_hash, phone, is_active, is_banned, email_verified)
VALUES
('john.doe@example.com', 'hash123', '555-1111', TRUE, FALSE, TRUE),
('jane.smith@example.com', 'hash456', '555-2222', TRUE, FALSE, TRUE),
('cook.mike@example.com', 'hash789', '555-3333', TRUE, FALSE, TRUE),
('agent.lisa@example.com', 'hash321', '555-4444', TRUE, FALSE, FALSE),
('admin.bob@example.com', 'hash654', '555-5555', TRUE, FALSE, TRUE);

-- 2. User Roles
INSERT INTO user_roles (user_id, role)
VALUES
(1, 'customer'),
(2, 'customer'),
(3, 'cook'),
(4, 'delivery_agent'),
(5, 'admin');

-- 3. Customer Profiles
INSERT INTO customer_profiles (user_id, first_name, last_name, date_of_birth)
VALUES
(1, 'John', 'Doe', '1990-01-15'),
(2, 'Jane', 'Smith', '1985-05-20');

-- 4. Customer Addresses
INSERT INTO customer_addresses (customer_id, address_line1, city, state, postal_code, country, is_default)
VALUES
(1, '123 Main St', 'Springfield', 'IL', '62701', 'USA', TRUE),
(1, '456 Oak Ave', 'Springfield', 'IL', '62702', 'USA', FALSE),
(2, '789 Pine Rd', 'Madison', 'WI', '53703', 'USA', TRUE),
(2, '101 Maple St', 'Madison', 'WI', '53704', 'USA', FALSE),
(2, '202 Elm St', 'Madison', 'WI', '53705', 'USA', FALSE);

-- 5. Cook Profiles
INSERT INTO cook_profiles (user_id, business_name, first_name, last_name, specialties, experience_years, kitchen_address, is_online, hygiene_inspection_status)
VALUES
(3, 'Mike’s Kitchen', 'Mike', 'Brown', 'Italian, Pizza', 8, '12 Food St, Springfield, IL', TRUE, 'approved');

-- 6. Delivery Profiles
INSERT INTO delivery_profiles (user_id, first_name, last_name, phone, is_online, current_latitude, current_longitude)
VALUES
(4, 'Lisa', 'Green', '555-4444', TRUE, 39.7817, -89.6501);

-- 7. Delivery Vehicles
INSERT INTO delivery_vehicles (delivery_agent_id, vehicle_type, vehicle_make, vehicle_model, license_plate, insurance_number, insurance_expiry)
VALUES
(1, 'bicycle', 'Trek', 'FX 3', 'ABC123', 'INS001', '2026-01-01'),
(1, 'motorcycle', 'Honda', 'CB500', 'XYZ789', 'INS002', '2025-08-01'),
(1, 'car', 'Toyota', 'Corolla', 'CAR456', 'INS003', '2025-12-15'),
(1, 'scooter', 'Vespa', 'Primavera', 'SCO111', 'INS004', '2025-06-20'),
(1, 'bicycle', 'Giant', 'Escape 3', 'BIC222', 'INS005', '2026-05-05');

-- 8. Meals
INSERT INTO meals (cook_id, category_id, name, description, price, prep_time, serves, is_vegetarian, allergens, calories)
VALUES
(1, 1, 'Butter Chicken', 'Creamy tomato curry with tender chicken', 12.99, 30, 2, FALSE, 'dairy', 650),
(1, 2, 'Margherita Pizza', 'Classic pizza with tomato, mozzarella, and basil', 9.99, 20, 2, TRUE, 'dairy, gluten', 700),
(1, 3, 'Kung Pao Chicken', 'Spicy stir-fry with peanuts and vegetables', 11.50, 25, 2, FALSE, 'peanuts', 550),
(1, 4, 'Beef Tacos', 'Three tacos with seasoned beef and fresh toppings', 8.99, 15, 1, FALSE, 'gluten', 450),
(1, 10, 'Chocolate Cake', 'Rich and moist chocolate dessert', 5.50, 15, 4, TRUE, 'dairy, gluten', 400);

-- 9. Meal Images
INSERT INTO meal_images (meal_id, image_url, is_primary)
VALUES
(1, 'https://example.com/images/butter_chicken.jpg', TRUE),
(2, 'https://example.com/images/margherita_pizza.jpg', TRUE),
(3, 'https://example.com/images/kung_pao_chicken.jpg', TRUE),
(4, 'https://example.com/images/beef_tacos.jpg', TRUE),
(5, 'https://example.com/images/chocolate_cake.jpg', TRUE);

-- 10. Orders
INSERT INTO orders (order_number, customer_id, cook_id, delivery_agent_id, delivery_address_id, order_type, delivery_method, payment_method, subtotal, delivery_fee, tax_amount, total_amount, estimated_delivery_time, is_paid)
VALUES
('ORD001', 1, 1, 1, 1, 'one_time', 'delivery', 'card', 25.98, 3.99, 2.00, 31.97, '2025-08-12 19:00:00', TRUE),
('ORD002', 2, 1, 1, 3, 'one_time', 'pickup', 'cash', 9.99, 0.00, 0.80, 10.79, NULL, FALSE),
('ORD003', 1, 1, 1, 2, 'scheduled', 'delivery', 'wallet', 12.99, 3.99, 1.00, 17.98, '2025-08-13 12:30:00', TRUE),
('ORD004', 2, 1, 1, 4, 'one_time', 'delivery', 'card', 8.99, 3.99, 0.70, 13.68, '2025-08-12 20:15:00', TRUE),
('ORD005', 1, 1, 1, 1, 'subscription', 'delivery', 'card', 5.50, 3.99, 0.50, 9.99, '2025-08-14 18:00:00', TRUE);

-- 11. Order Items
INSERT INTO order_items (order_id, meal_id, quantity, unit_price, subtotal)
VALUES
(1, 1, 2, 12.99, 25.98),
(2, 2, 1, 9.99, 9.99),
(3, 1, 1, 12.99, 12.99),
(4, 4, 1, 8.99, 8.99),
(5, 5, 1, 5.50, 5.50);

-- 12. Subscription Plans
INSERT INTO subscription_plans (customer_id, meal_id, plan_name, frequency, delivery_days, start_date, next_delivery_date)
VALUES
(1, 5, 'Dessert Every Friday', 'weekly', 'friday', '2025-08-01', '2025-08-15'),
(2, 2, 'Pizza Mondays', 'weekly', 'monday', '2025-08-01', '2025-08-18'),
(1, 1, 'Daily Curry', 'daily', 'monday,tuesday,wednesday,thursday,friday', '2025-08-10', '2025-08-13'),
(2, 4, 'Taco Tuesday Special', 'weekly', 'tuesday', '2025-08-01', '2025-08-19'),
(1, 3, 'Healthy Stir Fry', 'monthly', 'wednesday', '2025-08-01', '2025-09-01');

-- 13. Customer Favorites
INSERT INTO customer_favorites (customer_id, meal_id)
VALUES
(1, 1),
(1, 5),
(2, 2),
(2, 4),
(2, 3);

-- 14. Ratings
INSERT INTO ratings (order_id, reviewer_type, reviewer_id, reviewee_type, reviewee_id, rating, review_text)
VALUES
(1, 'customer', 1, 'cook', 1, 5, 'Amazing butter chicken!'),
(2, 'customer', 2, 'cook', 1, 4, 'Pizza was great, but could be hotter.'),
(3, 'customer', 1, 'cook', 1, 5, 'Perfect as always.'),
(4, 'customer', 2, 'cook', 1, 3, 'Tacos were okay, but a bit soggy.'),
(5, 'customer', 1, 'cook', 1, 5, 'Loved the chocolate cake!');

-- 15. Notifications
INSERT INTO notifications (user_id, user_role, type, title, message, order_id)
VALUES
(1, 'customer', 'order_update', 'Order Confirmed', 'Your order ORD001 has been confirmed', 1),
(2, 'customer', 'order_update', 'Order Ready', 'Your order ORD002 is ready for pickup', 2),
(3, 'cook', 'order_update', 'New Order', 'You have a new order ORD003', 3),
(4, 'delivery_agent', 'order_update', 'Delivery Assigned', 'You have been assigned order ORD004', 4),
(1, 'customer', 'promotion', 'Special Offer', 'Get 20% off your next order', NULL);

-- 16. Order Status History
INSERT INTO order_status_history (order_id, status, notes, updated_by_type, updated_by_id)
VALUES
(1, 'confirmed', 'Cook accepted the order', 'cook', 1),
(2, 'ready', 'Order prepared and ready for pickup', 'cook', 1),
(3, 'pending', 'Scheduled for tomorrow', 'system', NULL),
(4, 'picked_up', 'Picked up by delivery agent', 'delivery_agent', 1),
(5, 'delivered', 'Enjoy your meal!', 'delivery_agent', 1);
