-- Database schema for Online School Bus Route Planning
-- Entities: users, routes, stops, buses

CREATE DATABASE IF NOT EXISTS `school_bus_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `school_bus_db`;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS `users` (
    `user_id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'driver') NOT NULL DEFAULT 'driver',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Routes Table
CREATE TABLE IF NOT EXISTS `routes` (
    `route_id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Stops Table
CREATE TABLE IF NOT EXISTS `stops` (
    `stop_id` INT AUTO_INCREMENT PRIMARY KEY,
    `route_id` INT NOT NULL,
    `stop_name` VARCHAR(100) NOT NULL,
    `sequence_no` INT NOT NULL,
    `arrival_time` TIME NOT NULL,
    CONSTRAINT `fk_stops_route` FOREIGN KEY (`route_id`) REFERENCES `routes` (`route_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Buses Table
CREATE TABLE IF NOT EXISTS `buses` (
    `bus_id` INT AUTO_INCREMENT PRIMARY KEY,
    `route_id` INT NULL,
    `plate_no` VARCHAR(30) NOT NULL UNIQUE,
    `driver_name` VARCHAR(100) NOT NULL,
    `capacity` INT NOT NULL,
    CONSTRAINT `fk_buses_route` FOREIGN KEY (`route_id`) REFERENCES `routes` (`route_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed initial data
-- Passwords are all: 'password123'
-- Hash generated via password_hash('password123', PASSWORD_BCRYPT)
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`) VALUES
('admin', 'admin@school.ac.rw', '$2y$10$eA09yTcvxW7U0s2P5F3d3.q5sZ0X07Y.v1t41j2W27q8E2iU17wfe', 'admin'),
('driver_john', 'driver.john@school.ac.rw', '$2y$10$eA09yTcvxW7U0s2P5F3d3.q5sZ0X07Y.v1t41j2W27q8E2iU17wfe', 'driver'),
('driver_eric', 'driver.eric@school.ac.rw', '$2y$10$eA09yTcvxW7U0s2P5F3d3.q5sZ0X07Y.v1t41j2W27q8E2iU17wfe', 'driver')
ON DUPLICATE KEY UPDATE `username`=`username`;

-- Seed Routes
INSERT INTO `routes` (`route_id`, `name`, `description`) VALUES
(1, 'Route 1 - Kimironko / Kicukiro Line', 'Morning pickup and afternoon drop-off passing through Kimironko Market, Sonatubes, and Kicukiro Center.'),
(2, 'Route 2 - Nyamirambo / Nyarugenge Express', 'Serves Nyamirambo Stadium, Biryogo, Town City Center, and proceeds directly to the School Gate.')
ON DUPLICATE KEY UPDATE `name`=`name`;

-- Seed Stops
INSERT INTO `stops` (`stop_id`, `route_id`, `stop_name`, `sequence_no`, `arrival_time`) VALUES
(1, 1, 'Kimironko Market Terminal', 1, '06:30:00'),
(2, 1, 'Remera Giporoso Junction', 2, '06:45:00'),
(3, 1, 'Sonatubes Roundabout', 3, '07:05:00'),
(4, 1, 'Kicukiro Centre Bus Station', 4, '07:20:00'),
(5, 1, 'Main School Campus Gate', 5, '07:40:00'),
(6, 2, 'Nyamirambo Stadium Gates', 1, '06:35:00'),
(7, 2, 'Biryogo Green Mosque', 2, '06:50:00'),
(8, 2, 'CBD / UTC Mall', 3, '07:10:00'),
(9, 2, 'Main School Campus Gate', 4, '07:35:00')
ON DUPLICATE KEY UPDATE `stop_name`=`stop_name`;

-- Seed Buses
INSERT INTO `buses` (`bus_id`, `route_id`, `plate_no`, `driver_name`, `capacity`) VALUES
(1, 1, 'RAE 452 A', 'John Mugisha (driver_john)', 35),
(2, 2, 'RAD 891 C', 'Eric Uwase (driver_eric)', 30)
ON DUPLICATE KEY UPDATE `plate_no`=`plate_no`;
