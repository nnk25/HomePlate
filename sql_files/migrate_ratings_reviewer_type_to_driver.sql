-- Lockstep migration for ratings reviewer_type.
-- 1) Expand enum to include both values.
-- 2) Backfill legacy reviewer_type values.
-- 3) Keep both temporarily for compatibility (contract in a later release).

START TRANSACTION;

ALTER TABLE ratings
MODIFY reviewer_type ENUM('customer','cook','delivery_agent','driver')
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL;

UPDATE ratings
SET reviewer_type = 'driver'
WHERE reviewer_type = 'delivery_agent';

COMMIT;
