-- Run once on your database if `cover_image` does not exist on `cook_profiles`.
ALTER TABLE `cook_profiles`
ADD COLUMN `cover_image` VARCHAR(255) NULL DEFAULT NULL AFTER `profile_image`;
