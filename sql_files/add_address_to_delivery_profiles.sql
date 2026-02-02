-- Add address columns to delivery_profiles table
-- Run this SQL to add address fields to delivery_profiles

ALTER TABLE `delivery_profiles` 
ADD COLUMN `address_no` VARCHAR(50) DEFAULT NULL AFTER `phone`,
ADD COLUMN `street` VARCHAR(255) DEFAULT NULL AFTER `address_no`,
ADD COLUMN `town` VARCHAR(100) DEFAULT NULL AFTER `street`;

-- Optional: Update existing record with sample data
-- UPDATE `delivery_profiles` SET address_no = '123', street = 'Main Street', town = 'Kaluthara' WHERE id = 1;
