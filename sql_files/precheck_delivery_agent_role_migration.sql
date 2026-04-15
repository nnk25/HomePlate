-- Precheck report before migrating delivery_agent -> driver.
-- Safe read-only checks.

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

SELECT 'ratings.reviewer_type.driver' AS check_name, COUNT(*) AS rows_found
FROM ratings
WHERE reviewer_type = 'driver';
