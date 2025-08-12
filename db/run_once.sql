-- Food Delivery App Database Structure
-- Created for multi-role food delivery platform
CREATE DATABASE homeplate;
use homeplate;
-- Users table (main authentication table)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    is_active BOOLEAN DEFAULT TRUE,
    is_banned BOOLEAN DEFAULT FALSE,
    email_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- User roles table (for role switching functionality)
CREATE TABLE user_roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    role ENUM('customer', 'cook', 'delivery_agent', 'admin') NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_role (user_id, role)
);

-- Customer profiles
CREATE TABLE customer_profiles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    profile_image VARCHAR(255),
    date_of_birth DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Customer addresses
CREATE TABLE customer_addresses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    address_line1 VARCHAR(255) NOT NULL,
    address_line2 VARCHAR(255),
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customer_profiles(id) ON DELETE CASCADE
);

-- Cook profiles
CREATE TABLE cook_profiles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    business_name VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    profile_image VARCHAR(255),
    bio TEXT,
    specialties TEXT,
    experience_years INT,
    kitchen_address TEXT,
    is_online BOOLEAN DEFAULT FALSE,
    account_balance DECIMAL(10,2) DEFAULT 0.00,
    hygiene_inspection_status ENUM('pending', 'approved', 'rejected', 'expired') DEFAULT 'pending',
    hygiene_inspection_date DATE,
    hygiene_certificate VARCHAR(255),
    rating_average DECIMAL(3,2) DEFAULT 0.00,
    total_orders INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Cook availability calendar
CREATE TABLE cook_availability (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cook_id INT NOT NULL,
    date DATE NOT NULL,
    start_time TIME,
    end_time TIME,
    is_available BOOLEAN DEFAULT TRUE,
    max_orders INT DEFAULT 10,
    current_orders INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cook_id) REFERENCES cook_profiles(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cook_date (cook_id, date)
);

-- Delivery agent profiles
CREATE TABLE delivery_profiles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    profile_image VARCHAR(255),
    phone VARCHAR(20),
    is_online BOOLEAN DEFAULT FALSE,
    current_latitude DECIMAL(10,8),
    current_longitude DECIMAL(11,8),
    account_balance DECIMAL(10,2) DEFAULT 0.00,
    rating_average DECIMAL(3,2) DEFAULT 0.00,
    total_deliveries INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Vehicle information for delivery agents
CREATE TABLE delivery_vehicles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    delivery_agent_id INT NOT NULL,
    vehicle_type ENUM('bicycle', 'motorcycle', 'car', 'scooter') NOT NULL,
    vehicle_make VARCHAR(100),
    vehicle_model VARCHAR(100),
    license_plate VARCHAR(20),
    insurance_number VARCHAR(100),
    insurance_expiry DATE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (delivery_agent_id) REFERENCES delivery_profiles(id) ON DELETE CASCADE
);

-- Categories for meals
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Meals/Menu items
CREATE TABLE meals (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cook_id INT NOT NULL,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(8,2) NOT NULL,
    prep_time INT NOT NULL, -- in minutes
    serves INT DEFAULT 1,
    is_vegetarian BOOLEAN DEFAULT FALSE,
    is_vegan BOOLEAN DEFAULT FALSE,
    is_gluten_free BOOLEAN DEFAULT FALSE,
    allergens TEXT,
    calories INT,
    is_active BOOLEAN DEFAULT TRUE,
    is_featured BOOLEAN DEFAULT FALSE,
    featured_until TIMESTAMP NULL,
    daily_limit INT,
    current_orders_count INT DEFAULT 0,
    rating_average DECIMAL(3,2) DEFAULT 0.00,
    total_orders INT DEFAULT 0,
    boost_expires_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cook_id) REFERENCES cook_profiles(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Meal images
CREATE TABLE meal_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    meal_id INT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (meal_id) REFERENCES meals(id) ON DELETE CASCADE
);

-- Meal availability calendar
CREATE TABLE meal_availability (
    id INT PRIMARY KEY AUTO_INCREMENT,
    meal_id INT NOT NULL,
    available_date DATE NOT NULL,
    available_from TIME,
    available_until TIME,
    max_orders INT,
    current_orders INT DEFAULT 0,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (meal_id) REFERENCES meals(id) ON DELETE CASCADE,
    UNIQUE KEY unique_meal_date (meal_id, available_date)
);

-- Orders table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    customer_id INT NOT NULL,
    cook_id INT NOT NULL,
    delivery_agent_id INT NULL,
    delivery_address_id INT NOT NULL,
    order_type ENUM('one_time', 'scheduled', 'subscription') NOT NULL,
    scheduled_for TIMESTAMP NULL,
    delivery_method ENUM('delivery', 'pickup') NOT NULL,
    payment_method ENUM('card', 'cash', 'wallet') NOT NULL,
    order_status ENUM('pending', 'confirmed', 'preparing', 'ready', 'picked_up', 'delivered', 'cancelled') DEFAULT 'pending',
    subtotal DECIMAL(10,2) NOT NULL,
    delivery_fee DECIMAL(8,2) DEFAULT 0.00,
    tax_amount DECIMAL(8,2) DEFAULT 0.00,
    total_amount DECIMAL(10,2) NOT NULL,
    special_instructions TEXT,
    estimated_delivery_time TIMESTAMP NULL DEFAULT NULL,
    actual_delivery_time TIMESTAMP NULL DEFAULT NULL,
    lead_time_minutes INT,
    is_paid BOOLEAN DEFAULT FALSE,
    payment_id VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customer_profiles(id),
    FOREIGN KEY (cook_id) REFERENCES cook_profiles(id),
    FOREIGN KEY (delivery_agent_id) REFERENCES delivery_profiles(id),
    FOREIGN KEY (delivery_address_id) REFERENCES customer_addresses(id)
);

-- Order items
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    meal_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(8,2) NOT NULL,
    customization_requests TEXT,
    subtotal DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (meal_id) REFERENCES meals(id)
);

-- Subscription plans
CREATE TABLE subscription_plans (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    meal_id INT NOT NULL,
    plan_name VARCHAR(255) NOT NULL,
    frequency ENUM('daily', 'weekly', 'monthly') NOT NULL,
    delivery_days SET('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'),
    start_date DATE NOT NULL,
    end_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    next_delivery_date DATE,
    total_deliveries INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customer_profiles(id),
    FOREIGN KEY (meal_id) REFERENCES meals(id)
);

-- Customer favorites
CREATE TABLE customer_favorites (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    meal_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customer_profiles(id) ON DELETE CASCADE,
    FOREIGN KEY (meal_id) REFERENCES meals(id) ON DELETE CASCADE,
    UNIQUE KEY unique_customer_meal (customer_id, meal_id)
);

-- Payment methods
CREATE TABLE customer_payment_methods (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    payment_type ENUM('card', 'bank_account') NOT NULL,
    card_last_four VARCHAR(4),
    card_brand VARCHAR(20),
    cardholder_name VARCHAR(255),
    expiry_month INT,
    expiry_year INT,
    billing_address TEXT,
    is_default BOOLEAN DEFAULT FALSE,
    stripe_payment_method_id VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customer_profiles(id) ON DELETE CASCADE
);

-- Ratings and reviews
CREATE TABLE ratings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    reviewer_type ENUM('customer', 'cook', 'delivery_agent') NOT NULL,
    reviewer_id INT NOT NULL,
    reviewee_type ENUM('customer', 'cook', 'delivery_agent', 'meal') NOT NULL,
    reviewee_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id)
);

-- Messages between users
CREATE TABLE messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sender_type ENUM('customer', 'cook', 'delivery_agent', 'admin') NOT NULL,
    sender_id INT NOT NULL,
    receiver_type ENUM('customer', 'cook', 'delivery_agent', 'admin') NOT NULL,
    receiver_id INT NOT NULL,
    order_id INT NULL,
    message_text TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id)
);

-- Complaints
CREATE TABLE complaints (
    id INT PRIMARY KEY AUTO_INCREMENT,
    complainant_type ENUM('customer', 'cook', 'delivery_agent') NOT NULL,
    complainant_id INT NOT NULL,
    complaint_against_type ENUM('customer', 'cook', 'delivery_agent', 'order', 'system') NOT NULL,
    complaint_against_id INT NULL,
    order_id INT NULL,
    subject VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('open', 'investigating', 'resolved', 'closed') DEFAULT 'open',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    admin_notes TEXT,
    resolved_by INT NULL,
    resolved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (resolved_by) REFERENCES users(id)
);

-- Notifications
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    user_role ENUM('customer', 'cook', 'delivery_agent', 'admin') NOT NULL,
    type ENUM('order_update', 'payment', 'message', 'promotion', 'system') NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    order_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id)
);

-- System settings
CREATE TABLE system_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT NOT NULL,
    description TEXT,
    updated_by INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (updated_by) REFERENCES users(id)
);

-- Delivery fee rates
CREATE TABLE delivery_fee_rates (
    id INT PRIMARY KEY AUTO_INCREMENT,
    distance_from_km DECIMAL(5,2) NOT NULL,
    distance_to_km DECIMAL(5,2) NOT NULL,
    base_fee DECIMAL(8,2) NOT NULL,
    per_km_fee DECIMAL(8,2) DEFAULT 0.00,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Order tracking/status history
CREATE TABLE order_status_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    status ENUM('pending', 'confirmed', 'preparing', 'ready', 'picked_up', 'delivered', 'cancelled') NOT NULL,
    notes TEXT,
    updated_by_type ENUM('customer', 'cook', 'delivery_agent', 'admin', 'system') NOT NULL,
    updated_by_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Cook earnings tracking
CREATE TABLE cook_earnings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cook_id INT NOT NULL,
    order_id INT NOT NULL,
    base_amount DECIMAL(10,2) NOT NULL,
    commission_rate DECIMAL(5,4) NOT NULL,
    commission_amount DECIMAL(10,2) NOT NULL,
    net_earnings DECIMAL(10,2) NOT NULL,
    payout_status ENUM('pending', 'paid', 'on_hold') DEFAULT 'pending',
    payout_date TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cook_id) REFERENCES cook_profiles(id),
    FOREIGN KEY (order_id) REFERENCES orders(id)
);

-- Delivery agent earnings tracking
CREATE TABLE delivery_earnings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    delivery_agent_id INT NOT NULL,
    order_id INT NOT NULL,
    delivery_fee DECIMAL(8,2) NOT NULL,
    commission_rate DECIMAL(5,4) NOT NULL,
    commission_amount DECIMAL(8,2) NOT NULL,
    net_earnings DECIMAL(8,2) NOT NULL,
    distance_km DECIMAL(5,2),
    payout_status ENUM('pending', 'paid', 'on_hold') DEFAULT 'pending',
    payout_date TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (delivery_agent_id) REFERENCES delivery_profiles(id),
    FOREIGN KEY (order_id) REFERENCES orders(id)
);

-- Admin activity logs
CREATE TABLE admin_activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    admin_id INT NOT NULL,
    action VARCHAR(255) NOT NULL,
    target_type ENUM('user', 'order', 'meal', 'complaint', 'system') NOT NULL,
    target_id INT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id)
);

-- Insert default categories
INSERT INTO categories (name, description) VALUES 
('Indian', 'Traditional Indian cuisine'),
('Italian', 'Authentic Italian dishes'),
('Chinese', 'Chinese food and cuisine'),
('Mexican', 'Mexican and Tex-Mex dishes'),
('American', 'Classic American comfort food'),
('Thai', 'Thai cuisine and flavors'),
('Mediterranean', 'Mediterranean and Middle Eastern'),
('Japanese', 'Japanese cuisine including sushi'),
('Healthy', 'Health-conscious and diet-friendly meals'),
('Desserts', 'Sweet treats and desserts');

-- Insert default system settings
INSERT INTO system_settings (setting_key, setting_value, description) VALUES
('commission_rate_cook', '0.15', 'Commission rate for cooks (15%)'),
('commission_rate_delivery', '0.10', 'Commission rate for delivery agents (10%)'),
('default_delivery_fee', '3.99', 'Default delivery fee'),
('free_delivery_threshold', '25.00', 'Minimum order amount for free delivery'),
('max_delivery_distance', '10.00', 'Maximum delivery distance in kilometers'),
('order_cancellation_time', '30', 'Time limit for order cancellation in minutes'),
('app_maintenance_mode', '0', 'Application maintenance mode (0=off, 1=on)');

-- Insert default delivery fee rates
INSERT INTO delivery_fee_rates (distance_from_km, distance_to_km, base_fee, per_km_fee) VALUES
(0.00, 3.00, 2.99, 0.00),
(3.01, 5.00, 3.99, 0.50),
(5.01, 10.00, 4.99, 0.75),
(10.01, 999.99, 6.99, 1.00);

-- Create indexes for better performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_orders_customer ON orders(customer_id);
CREATE INDEX idx_orders_cook ON orders(cook_id);
CREATE INDEX idx_orders_status ON orders(order_status);
CREATE INDEX idx_orders_created_at ON orders(created_at);
CREATE INDEX idx_meals_cook ON meals(cook_id);
CREATE INDEX idx_meals_category ON meals(category_id);
CREATE INDEX idx_meals_featured ON meals(is_featured);
CREATE INDEX idx_ratings_reviewee ON ratings(reviewee_type, reviewee_id);
CREATE INDEX idx_notifications_user ON notifications(user_id, is_read);
CREATE INDEX idx_messages_participants ON messages(sender_type, sender_id, receiver_type, receiver_id);