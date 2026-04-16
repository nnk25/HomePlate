-- Emergency rollback for role values only.
-- Use only if application code is still compatible with delivery_agent.

START TRANSACTION;

UPDATE users
SET user_role = 'delivery_agent'
WHERE user_role = 'driver';

ALTER TABLE notifications
MODIFY user_role ENUM('customer','cook','delivery_agent','driver','admin')
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL;

UPDATE notifications
SET user_role = 'delivery_agent'
WHERE user_role = 'driver';

ALTER TABLE notifications
MODIFY user_role ENUM('customer','cook','delivery_agent','admin')
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL;

UPDATE user_roles
SET role = 'delivery_agent'
WHERE role = 'driver';

COMMIT;
