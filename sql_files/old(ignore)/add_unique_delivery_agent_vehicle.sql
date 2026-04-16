-- Run after removing duplicate rows per delivery_agent_id (keep one per agent).
-- Enforces a single vehicle record per driver at the database level.
ALTER TABLE `delivery_vehicles`
  ADD UNIQUE KEY `uniq_delivery_agent_vehicle` (`delivery_agent_id`);
