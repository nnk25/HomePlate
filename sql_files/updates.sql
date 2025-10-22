ALTER TABLE `meals`
  DROP `is_vegetarian`,
  DROP `is_vegan`,
  DROP `is_gluten_free`,
  DROP `allergens`,
  DROP `calories`; 

ALTER TABLE `meals` ADD `available_days` VARCHAR(7) NOT NULL DEFAULT '1111111' AFTER `serves`, ADD `max_orders` INT NULL DEFAULT NULL AFTER `available_days`; 

DROP TABLE IF EXISTS `meal_availability`;

ALTER TABLE `meals` DROP FOREIGN KEY `meals_ibfk_1`; ALTER TABLE `meals` ADD CONSTRAINT `meals_ibfk_1` FOREIGN KEY (`cook_id`) REFERENCES `cook_profiles`(`user_id`) ON DELETE CASCADE ON UPDATE RESTRICT; 

ALTER TABLE `cook_profiles` ADD `ratings_count` INT NOT NULL DEFAULT '0' AFTER `rating_average`; 

ALTER TABLE `meals` ADD `ratings_count` INT NOT NULL DEFAULT '0' AFTER `rating_average`; 
ALTER TABLE `orders` DROP FOREIGN KEY `orders_ibfk_1`; ALTER TABLE `orders` ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_profiles`(`id`) ON DELETE CASCADE ON UPDATE RESTRICT;
ALTER TABLE `orders` DROP FOREIGN KEY `orders_ibfk_2`; ALTER TABLE `orders` ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`cook_id`) REFERENCES `cook_profiles`(`id`) ON DELETE CASCADE ON UPDATE RESTRICT; ALTER TABLE `orders` DROP FOREIGN KEY `orders_ibfk_3`; ALTER TABLE `orders` ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`delivery_agent_id`) REFERENCES `delivery_profiles`(`id`) ON DELETE CASCADE ON UPDATE RESTRICT; ALTER TABLE `orders` DROP FOREIGN KEY `orders_ibfk_4`; ALTER TABLE `orders` ADD CONSTRAINT `orders_ibfk_4` FOREIGN KEY (`delivery_address_id`) REFERENCES `customer_addresses`(`id`) ON DELETE CASCADE ON UPDATE RESTRICT;



ALTER TABLE `orders` DROP FOREIGN KEY `orders_ibfk_2`; ALTER TABLE `orders` ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`cook_id`) REFERENCES `cook_profiles`(`id`) ON DELETE CASCADE ON UPDATE RESTRICT; ALTER TABLE `orders` DROP FOREIGN KEY `orders_ibfk_3`; ALTER TABLE `orders` ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`delivery_agent_id`) REFERENCES `delivery_profiles`(`id`) ON DELETE CASCADE ON UPDATE RESTRICT; ALTER TABLE `orders` DROP FOREIGN KEY `orders_ibfk_4`; ALTER TABLE `orders` ADD CONSTRAINT `orders_ibfk_4` FOREIGN KEY (`delivery_address_id`) REFERENCES `customer_addresses`(`id`) ON DELETE CASCADE ON UPDATE RESTRICT;
ALTER TABLE `notifications` DROP FOREIGN KEY `notifications_ibfk_2`; ALTER TABLE `notifications` ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE ON UPDATE RESTRICT;

ALTER TABLE `subscription_plans` DROP FOREIGN KEY `subscription_plans_ibfk_1`; ALTER TABLE `subscription_plans` ADD CONSTRAINT `subscription_plans_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_profiles`(`id`) ON DELETE CASCADE ON UPDATE RESTRICT;
ALTER TABLE `subscription_plans` DROP FOREIGN KEY `subscription_plans_ibfk_2`; ALTER TABLE `subscription_plans` ADD CONSTRAINT `subscription_plans_ibfk_2` FOREIGN KEY (`meal_id`) REFERENCES `meals`(`id`) ON DELETE CASCADE ON UPDATE RESTRICT;



-- 21 oct

CREATE TABLE meal_options (
  option_id int(11) NOT NULL AUTO_INCREMENT,
  meal_id int(11) NOT NULL,
  option_group varchar(100) NOT NULL,
  option_label varchar(100) NOT NULL,
  option_value  varchar(100) NULL,
  is_currency_adjustment tinyint(1) NOT NULL DEFAULT '0',
  is_multi_valued tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (option_id)
  ADD CONSTRAINT `meal_options_ibfk1` FOREIGN KEY (`meal_id`) REFERENCES `meals`(`id`) ON DELETE CASCADE ON UPDATE RESTRICT 
)

ALTER TABLE `meal_options` ADD CONSTRAINT `meal_options_ibfk_1` FOREIGN KEY (`meal_id`) REFERENCES `meals`(`id`) ON DELETE CASCADE ON UPDATE RESTRICT; 

RENAME TABLE `customer_favorites` TO `customer_cart`;

ALTER TABLE `customer_cart` DROP FOREIGN KEY `customer_cart_ibfk_1`; ALTER TABLE `customer_cart` ADD CONSTRAINT `customer_cart_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_profiles`(`user_id`) ON DELETE CASCADE ON UPDATE RESTRICT; 

ALTER TABLE `customer_cart` ADD `count` INT NOT NULL DEFAULT '1' AFTER `meal_id`; 