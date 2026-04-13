-- Migrate vehicle info from delivery_vehicles to delivery_profiles,
-- then drop delivery_vehicles table.

START TRANSACTION;

-- Backfill vehicle_type and vehicle_plate from the latest vehicle row per agent.
UPDATE delivery_profiles dp
JOIN (
    SELECT dv.delivery_agent_id, dv.vehicle_type, dv.license_plate
    FROM delivery_vehicles dv
    JOIN (
        SELECT delivery_agent_id, MAX(id) AS latest_id
        FROM delivery_vehicles
        GROUP BY delivery_agent_id
    ) latest ON latest.latest_id = dv.id
) v ON v.delivery_agent_id = dp.user_id
SET
    dp.vehicle_type = COALESCE(v.vehicle_type, dp.vehicle_type),
    dp.vehicle_plate = COALESCE(v.license_plate, dp.vehicle_plate);

DROP TABLE IF EXISTS delivery_vehicles;

COMMIT;
