-- Optional: run on your DB before using vehicle photo uploads from api/driver/vehicle.php
ALTER TABLE `delivery_vehicles`
  ADD COLUMN `vehicle_photo` varchar(255) DEFAULT NULL AFTER `insurance_expiry`;
