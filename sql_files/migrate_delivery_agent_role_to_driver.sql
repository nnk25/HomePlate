-- Normalize application role naming from `delivery_agent` to `driver`.
-- Run this once after deploying auth compatibility code.

START TRANSACTION;

-- Pre-flight visibility (should trend to zero before strict cleanup).
SELECT 'users.delivery_agent' AS check_name, COUNT(*) AS rows_found
FROM users
WHERE user_role = 'delivery_agent';

SELECT 'notifications.delivery_agent' AS check_name, COUNT(*) AS rows_found
FROM notifications
WHERE user_role = 'delivery_agent';

SELECT 'user_roles.delivery_agent' AS check_name, COUNT(*) AS rows_found
FROM user_roles
WHERE role = 'delivery_agent';

-- Existing users.
UPDATE users
SET user_role = 'driver'
WHERE user_role = 'delivery_agent';

-- If notifications currently uses an enum without `driver`, expand first.
ALTER TABLE notifications
MODIFY user_role ENUM('customer','cook','delivery_agent','driver','admin')
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL;

-- Normalize stored role values.
UPDATE notifications
SET user_role = 'driver'
WHERE user_role = 'delivery_agent';

-- Remove legacy enum variant after data conversion.
ALTER TABLE notifications
MODIFY user_role ENUM('customer','cook','driver','admin')
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL;

-- Defensive cleanup for installs where user_roles once contained legacy value.
UPDATE user_roles
SET role = 'driver'
WHERE role = 'delivery_agent';

COMMIT;
