-- Database Schema: Online School Bus Route Planning System
-- Entities (3NF, PK/FK): users, routes, stops, buses

CREATE DATABASE IF NOT EXISTS `school_bus_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `school_bus_db`;

-- Drop tables in reverse foreign key order if needed
DROP TABLE IF EXISTS `buses`;
DROP TABLE IF EXISTS `stops`;
DROP TABLE IF EXISTS `routes`;
DROP TABLE IF EXISTS `users`;

-- 1. Entity: Users
-- Primary Key: user_id
-- Unique: username, email
CREATE TABLE `users` (
    `user_id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'driver') NOT NULL DEFAULT 'driver',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Entity: Routes
-- Primary Key: route_id
CREATE TABLE `routes` (
    `route_id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Entity: Stops
-- Primary Key: stop_id
-- Foreign Key: route_id references routes(route_id) ON DELETE CASCADE
CREATE TABLE `stops` (
    `stop_id` INT AUTO_INCREMENT PRIMARY KEY,
    `route_id` INT NOT NULL,
    `stop_name` VARCHAR(100) NOT NULL,
    `sequence_no` INT NOT NULL,
    `arrival_time` TIME NOT NULL,
    CONSTRAINT `fk_stops_route` FOREIGN KEY (`route_id`) REFERENCES `routes` (`route_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Entity: Buses
-- Primary Key: bus_id
-- Unique: plate_no
-- Foreign Key: route_id references routes(route_id) ON DELETE SET NULL
CREATE TABLE `buses` (
    `bus_id` INT AUTO_INCREMENT PRIMARY KEY,
    `route_id` INT NULL,
    `plate_no` VARCHAR(30) NOT NULL UNIQUE,
    `driver_name` VARCHAR(100) NOT NULL,
    `capacity` INT NOT NULL,
    CONSTRAINT `fk_buses_route` FOREIGN KEY (`route_id`) REFERENCES `routes` (`route_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
