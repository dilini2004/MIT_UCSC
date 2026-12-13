-- Run ONCE in phpMyAdmin against the database used by config/database.php.
-- Existing active users are preserved.
USE givingbridge;
ALTER TABLE users MODIFY COLUMN status ENUM('active','inactive','pending','rejected') NOT NULL DEFAULT 'pending';
