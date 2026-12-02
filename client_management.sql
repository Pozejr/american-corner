-- American Corner Management System
-- Database schema with DUMMY sample data only (no real people or accounts).
--
-- Usage:
--   mysql -u root -p -e "CREATE DATABASE client_management;"
--   mysql -u root -p client_management < client_management.sql
--
-- All sample users share the password: ChangeMe123!
-- Change or delete them before using this system for real.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------
-- users
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL,
  `profile_pic` varchar(255) DEFAULT 'default_profile_pic_url',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `profile_pic`) VALUES
(1, 'admin_demo', 'admin@example.com', '$2y$10$u7.nUhuoRrRsx9KX6xbLIOPkcrRevZ6knXp9iD8SyKiEDFBOkeu0C', 'admin', 'default_profile_pic_url'),
(2, 'staff_demo1', 'staff1@example.com', '$2y$10$u7.nUhuoRrRsx9KX6xbLIOPkcrRevZ6knXp9iD8SyKiEDFBOkeu0C', 'user', 'default_profile_pic_url'),
(3, 'staff_demo2', 'staff2@example.com', '$2y$10$u7.nUhuoRrRsx9KX6xbLIOPkcrRevZ6knXp9iD8SyKiEDFBOkeu0C', 'user', 'default_profile_pic_url');

-- ---------------------------------------------------------------
-- password_resets
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------
-- clients
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `clients`;
CREATE TABLE `clients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone_no` varchar(20) DEFAULT NULL,
  `id_no` varchar(50) DEFAULT NULL,
  `date_stamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `address` text,
  `check_in` timestamp NULL DEFAULT NULL,
  `check_out` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `clients` (`id`, `name`, `email`, `phone_no`, `id_no`, `address`) VALUES
(1, 'Jane Doe', 'jane.doe@example.com', '0700000001', '10000001', 'Sample Street 1, Sample Town'),
(2, 'John Smith', 'john.smith@example.com', '0700000002', '10000002', 'Sample Street 2, Sample Town'),
(3, 'Mary Johnson', 'mary.johnson@example.com', '0700000003', '10000003', 'Sample Street 3, Sample Town'),
(4, 'Peter Brown', 'peter.brown@example.com', '0700000004', '10000004', 'Sample Street 4, Sample Town');

-- ---------------------------------------------------------------
-- check_ins
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `check_ins`;
CREATE TABLE `check_ins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `client_name` varchar(255) DEFAULT NULL,
  `check_in_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `check_out_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `client_name` (`client_name`),
  CONSTRAINT `check_ins_ibfk_1` FOREIGN KEY (`client_name`) REFERENCES `clients` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `check_ins` (`id`, `client_name`, `check_in_time`, `check_out_time`) VALUES
(1, 'Jane Doe', '2024-01-10 09:00:00', '2024-01-10 11:00:00'),
(2, 'John Smith', '2024-01-10 09:30:00', '2024-01-10 12:15:00');

-- ---------------------------------------------------------------
-- computer
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `computer`;
CREATE TABLE `computer` (
  `id` int NOT NULL AUTO_INCREMENT,
  `comp_name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `comp_name` (`comp_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `computer` (`id`, `comp_name`) VALUES
(1, 'PC 01'),
(2, 'PC 02'),
(3, 'PC 03'),
(4, 'PC 04');

-- ---------------------------------------------------------------
-- computer_check_in
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `computer_check_in`;
CREATE TABLE `computer_check_in` (
  `id` int NOT NULL AUTO_INCREMENT,
  `comp_name` varchar(100) DEFAULT NULL,
  `client_name` varchar(100) NOT NULL,
  `check_in_time` datetime NOT NULL,
  `check_out_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `computer_check_in` (`id`, `comp_name`, `client_name`, `check_in_time`, `check_out_time`) VALUES
(1, 'PC 01', 'Jane Doe', '2024-01-10 09:05:00', '2024-01-10 10:30:00'),
(2, 'PC 02', 'John Smith', '2024-01-10 09:35:00', '2024-01-10 11:45:00');

-- ---------------------------------------------------------------
-- equipment
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `equipment`;
CREATE TABLE `equipment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `client_id` varchar(50) NOT NULL,
  `type` varchar(255) NOT NULL,
  `serial_number` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `status` enum('available','checked-out','checked-in') DEFAULT 'available',
  `date_registered` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `equipment` (`id`, `client_id`, `type`, `serial_number`, `model`, `status`) VALUES
(1, '10000001', 'LAPTOP', 'SN-0001', 'Sample Model A', 'checked-out'),
(2, '10000002', 'MOUSE', 'SN-0002', 'Sample Model B', 'available'),
(3, '10000003', 'CHARGER', 'SN-0003', 'Sample Model C', 'available');

-- ---------------------------------------------------------------
-- equipment_log
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `equipment_log`;
CREATE TABLE `equipment_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `equipment_id` int DEFAULT NULL,
  `action` enum('check-in','check-out') NOT NULL,
  `action_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `equipment_log_ibfk_1` (`equipment_id`),
  CONSTRAINT `equipment_log_ibfk_1` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `equipment_log` (`id`, `equipment_id`, `action`, `action_date`) VALUES
(1, 1, 'check-out', '2024-01-10 09:10:00');

-- ---------------------------------------------------------------
-- trainers
-- (not present in the original dump; columns inferred from the code)
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `trainers`;
CREATE TABLE `trainers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `trainers` (`id`, `name`) VALUES
(1, 'Alex Trainer'),
(2, 'Sam Instructor');

-- ---------------------------------------------------------------
-- programs
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `programs`;
CREATE TABLE `programs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `allocated_day` varchar(20) DEFAULT NULL,
  `trainer_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `trainer_id` (`trainer_id`),
  CONSTRAINT `programs_ibfk_1` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `programs` (`id`, `name`, `description`, `allocated_day`, `trainer_id`) VALUES
(1, 'English Conversation Club', 'Weekly practice session for spoken English.', 'Monday', 1),
(2, 'Digital Skills Workshop', 'Introductory computer skills class.', 'Wednesday', 2);

-- ---------------------------------------------------------------
-- program_attendance
-- ---------------------------------------------------------------
DROP TABLE IF EXISTS `program_attendance`;
CREATE TABLE `program_attendance` (
  `id` int NOT NULL AUTO_INCREMENT,
  `program_id` int NOT NULL,
  `client_id` int DEFAULT NULL,
  `trainer_id` int DEFAULT NULL,
  `attended_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `program_id` (`program_id`),
  KEY `client_id` (`client_id`),
  KEY `trainer_id` (`trainer_id`),
  CONSTRAINT `pa_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`),
  CONSTRAINT `pa_ibfk_2` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  CONSTRAINT `pa_ibfk_3` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `program_attendance` (`id`, `program_id`, `client_id`, `trainer_id`, `attended_at`) VALUES
(1, 1, 1, NULL, '2024-01-08 15:00:00'),
(2, 1, 2, NULL, '2024-01-08 15:00:00'),
(3, 1, NULL, 1, '2024-01-08 15:00:00'),
(4, 2, 3, NULL, '2024-01-10 10:00:00');

SET FOREIGN_KEY_CHECKS = 1;
