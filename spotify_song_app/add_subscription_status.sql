-- Add the subscription status attribute to an existing spotify_db.User table.
-- Safe to run more than once. No existing user rows are removed.
USE spotify_db;

SET @subscription_status_column_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'User'
      AND COLUMN_NAME = 'Subscription_Status'
);

SET @subscription_status_sql = IF(
    @subscription_status_column_exists = 0,
    'ALTER TABLE `User` ADD COLUMN `Subscription_Status` VARCHAR(20) NOT NULL DEFAULT ''Free''',
    'SELECT ''Subscription_Status already exists'' AS message'
);

PREPARE subscription_status_stmt FROM @subscription_status_sql;
EXECUTE subscription_status_stmt;
DEALLOCATE PREPARE subscription_status_stmt;
