-- Final strict cleanup after monitoring confirms no legacy delivery_agent usage.
-- Run only when all prechecks return zero legacy rows.

START TRANSACTION;

SELECT 'users.delivery_agent' AS check_name, COUNT(*) AS rows_found
FROM users
WHERE user_role = 'delivery_agent';

SELECT 'notifications.delivery_agent' AS check_name, COUNT(*) AS rows_found
FROM notifications
WHERE user_role = 'delivery_agent';

SELECT 'user_roles.delivery_agent' AS check_name, COUNT(*) AS rows_found
FROM user_roles
WHERE role = 'delivery_agent';

SELECT 'ratings.reviewer_type.delivery_agent' AS check_name, COUNT(*) AS rows_found
FROM ratings
WHERE reviewer_type = 'delivery_agent';

-- Keep only canonical reviewer_type values after data is fully migrated.
ALTER TABLE ratings
MODIFY reviewer_type ENUM('customer','cook','driver')
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL;

COMMIT;
