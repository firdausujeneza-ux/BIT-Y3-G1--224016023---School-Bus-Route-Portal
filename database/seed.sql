-- Seed Data: Online School Bus Route Planning System
-- Initial Users, Routes, Sequential Stops, and Fleet Vehicles
-- Default user password for all seeded accounts is: password123

USE `school_bus_db`;

-- 1. Seed Users (password_hash created with password_hash('password123', PASSWORD_BCRYPT))
INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `role`) VALUES
(1, 'admin', 'admin@school.ac.rw', '$2y$10$pri/0jXH2/Smcw8l3ESJbueCRw7MzsHrqFFZgsatEK4xRo9JGMJRm', 'admin'),
(2, 'driver_john', 'driver.john@school.ac.rw', '$2y$10$pri/0jXH2/Smcw8l3ESJbueCRw7MzsHrqFFZgsatEK4xRo9JGMJRm', 'driver'),
(3, 'driver_eric', 'driver.eric@school.ac.rw', '$2y$10$pri/0jXH2/Smcw8l3ESJbueCRw7MzsHrqFFZgsatEK4xRo9JGMJRm', 'driver')
ON DUPLICATE KEY UPDATE `username`=VALUES(`username`), `password_hash`=VALUES(`password_hash`);

-- 2. Seed Routes
INSERT INTO `routes` (`route_id`, `name`, `description`) VALUES
(1, 'Route 1 - Kimironko / Kicukiro Line', 'Morning pickup and afternoon drop-off passing through Kimironko Market, Sonatubes, and Kicukiro Center.'),
(2, 'Route 2 - Nyamirambo / Nyarugenge Express', 'Serves Nyamirambo Stadium, Biryogo, Town City Center, and proceeds directly to the School Gate.')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

-- 3. Seed Stops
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
ON DUPLICATE KEY UPDATE `stop_name`=VALUES(`stop_name`);

-- 4. Seed Buses
INSERT INTO `buses` (`bus_id`, `route_id`, `plate_no`, `driver_name`, `capacity`) VALUES
(1, 1, 'RAE 452 A', 'John Mugisha (driver_john)', 35),
(2, 2, 'RAD 891 C', 'Eric Uwase (driver_eric)', 30)
ON DUPLICATE KEY UPDATE `plate_no`=VALUES(`plate_no`);
