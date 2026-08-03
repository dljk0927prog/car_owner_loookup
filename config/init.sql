-- ============================================================
-- Smart License Plate Recognition - Database Schema
-- Compatible with ifastnet / cPanel / phpMyAdmin
-- ============================================================
--
-- IMPORTANT (ifastnet / shared hosting):
-- 1. In cPanel > MySQL Databases, CREATE the database first
--    (e.g. youruser_car_owner_system). Do NOT uncomment
--    CREATE DATABASE below if your host blocks it.
-- 2. Create a DB user and grant ALL privileges on that database.
-- 3. In phpMyAdmin, SELECT that database, then Import this file.
-- 4. Update config/database.php to match your host DB name,
--    username, and password.
--
-- Tables used by the live app (complete set):
--   - admins
--   - car_owners
-- (No other tables are required. owner_credentials is unused.)
-- ============================================================

-- Uncomment ONLY if you have CREATE DATABASE privilege (local XAMPP):
-- CREATE DATABASE IF NOT EXISTS car_owner_system
--   CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE car_owner_system;

SET NAMES utf8mb4;

-- ------------------------------------------------------------
-- Table: admins
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_admins_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: car_owners
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `car_owners` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `license_plate` VARCHAR(20) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `face_data` LONGTEXT NULL,
  `face_uploaded` TINYINT(1) NOT NULL DEFAULT 0,
  `registered_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_car_owners_plate` (`license_plate`),
  KEY `idx_car_owners_name` (`name`),
  KEY `idx_car_owners_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Default admin account
--   Username: admin
--   Password: admin123
-- ------------------------------------------------------------
INSERT INTO `admins` (`username`, `password`)
VALUES (
  'admin',
  '$2y$10$JnjIPXEaNTXeXzEMcRAB7uWS0dJ6XNxe2cd8HCAiA4oeSX27jg3l6'
)
ON DUPLICATE KEY UPDATE `password` = VALUES(`password`);

-- ------------------------------------------------------------
-- Optional sample owners
--   Owner login password for ALL samples: 123456
-- Delete these rows or skip this block for a clean production DB.
-- ------------------------------------------------------------
INSERT IGNORE INTO `car_owners`
  (`name`, `license_plate`, `phone`, `password`, `face_uploaded`)
VALUES
  ('Zhang San',  '京A12345', '13800138001', '$2y$10$yYtGPycsLyG5DGgsETiloOPf.JWfT9zT.CJvZu.z8LAIf1TmWM1MO', 0),
  ('Li Si',      '沪B67890', '13800138002', '$2y$10$yYtGPycsLyG5DGgsETiloOPf.JWfT9zT.CJvZu.z8LAIf1TmWM1MO', 0),
  ('Wang Wu',    '粤C11111', '13800138003', '$2y$10$yYtGPycsLyG5DGgsETiloOPf.JWfT9zT.CJvZu.z8LAIf1TmWM1MO', 0),
  ('Zhao Liu',   '川D22222', '13800138004', '$2y$10$yYtGPycsLyG5DGgsETiloOPf.JWfT9zT.CJvZu.z8LAIf1TmWM1MO', 0),
  ('Test User',  'PPU5500',  '0189501548',  '$2y$10$yYtGPycsLyG5DGgsETiloOPf.JWfT9zT.CJvZu.z8LAIf1TmWM1MO', 0),
  ('Intl Owner', 'ABC123',   '1234567890',  '$2y$10$yYtGPycsLyG5DGgsETiloOPf.JWfT9zT.CJvZu.z8LAIf1TmWM1MO', 0),
  ('Plate Test', 'XYZ789',   '0987654321',  '$2y$10$yYtGPycsLyG5DGgsETiloOPf.JWfT9zT.CJvZu.z8LAIf1TmWM1MO', 0),
  ('VS Owner',   'VS2277',   '0112345678',  '$2y$10$yYtGPycsLyG5DGgsETiloOPf.JWfT9zT.CJvZu.z8LAIf1TmWM1MO', 0);

-- After import, edit config/database.php:
--   $host     = 'localhost';
--   $db_name  = 'your_cpanel_database_name';
--   $username = 'your_cpanel_db_user';
--   $password = 'your_cpanel_db_password';