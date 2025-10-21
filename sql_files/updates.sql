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
