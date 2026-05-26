-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `sant_entry_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sant_entry_db`;

-- Drop tables in reverse order of dependencies to avoid foreign key checks issues
DROP TABLE IF EXISTS `entries`;
DROP TABLE IF EXISTS `masters_categories`;
DROP TABLE IF EXISTS `masters_areas`;
DROP TABLE IF EXISTS `masters_centers`;
DROP TABLE IF EXISTS `masters_people`;

-- 1. Table for People master data
CREATE TABLE `masters_people` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Table for Center master data
CREATE TABLE `masters_centers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Table for Area master data
CREATE TABLE `masters_areas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 4. Table for Category master data
CREATE TABLE `masters_categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Table for data entries
CREATE TABLE `entries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `people_id` INT NOT NULL,
  `center_id` INT NOT NULL,
  `area_id` INT NOT NULL,
  `category_id` INT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `mobile_number` VARCHAR(15) NOT NULL,
  `entry_date` DATE NOT NULL,
  `remarks` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`people_id`) REFERENCES `masters_people` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  FOREIGN KEY (`center_id`) REFERENCES `masters_centers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  FOREIGN KEY (`area_id`) REFERENCES `masters_areas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  FOREIGN KEY (`category_id`) REFERENCES `masters_categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Insert some default/sample values for testing (optional, user can add more from Create New Page)
INSERT INTO `masters_people` (`name`) VALUES ('Ramesh Kumar'), ('Suresh Sharma'), ('Amit Patel');
INSERT INTO `masters_centers` (`name`) VALUES ('Mumbai Center'), ('Delhi Center'), ('Pune Center');
INSERT INTO `masters_areas` (`name`) VALUES ('Andheri'), ('Connaught Place'), ('Kothrud');
INSERT INTO `masters_categories` (`name`) VALUES ('General'), ('VIP'), ('Staff');
