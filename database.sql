<<<<<<< HEAD
=======
-- Sant Seva System — Database Schema
>>>>>>> Side
-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `sant_entry_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sant_entry_db`;

<<<<<<< HEAD
-- Drop tables in reverse order of dependencies to avoid foreign key checks issues
=======
-- Drop tables in reverse order of dependencies to avoid foreign key constraint issues
>>>>>>> Side
DROP TABLE IF EXISTS `entries`;
DROP TABLE IF EXISTS `masters_categories`;
DROP TABLE IF EXISTS `masters_areas`;
DROP TABLE IF EXISTS `masters_centers`;
DROP TABLE IF EXISTS `masters_people`;
<<<<<<< HEAD
=======
DROP TABLE IF EXISTS `users`;
>>>>>>> Side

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

<<<<<<< HEAD
-- 3. Table for Area master data
CREATE TABLE `masters_areas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
=======
-- 3. Table for Area master data (center_id nullable — area is optional)
CREATE TABLE `masters_areas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `center_id` INT DEFAULT NULL,
  `name` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`center_id`) REFERENCES `masters_centers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
>>>>>>> Side
) ENGINE=InnoDB;

-- 4. Table for Category master data
CREATE TABLE `masters_categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Table for data entries
<<<<<<< HEAD
CREATE TABLE `entries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `people_id` INT NOT NULL,
  `center_id` INT NOT NULL,
  `area_id` INT NOT NULL,
=======
--    area_id  → nullable  (area selection is optional)
--    batch_id → groups multiple entries submitted together
--    duration → optional session duration
CREATE TABLE `entries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `batch_id` VARCHAR(64) DEFAULT NULL,
  `people_id` INT NOT NULL,
  `center_id` INT NOT NULL,
  `area_id` INT DEFAULT NULL,
>>>>>>> Side
  `category_id` INT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `mobile_number` VARCHAR(15) NOT NULL,
  `entry_date` DATE NOT NULL,
<<<<<<< HEAD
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
=======
  `duration` VARCHAR(50) DEFAULT NULL,
  `remarks` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`people_id`)   REFERENCES `masters_people`     (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  FOREIGN KEY (`center_id`)   REFERENCES `masters_centers`    (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  FOREIGN KEY (`area_id`)     REFERENCES `masters_areas`      (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  FOREIGN KEY (`category_id`) REFERENCES `masters_categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 6. Users table for login authentication
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default login: username = santlogin / password = sant1234
INSERT INTO `users` (`username`, `password_hash`)
VALUES ('santlogin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample master data for testing
INSERT INTO `masters_people`     (`name`) VALUES ('Ramesh Kumar'), ('Suresh Sharma'), ('Amit Patel');
INSERT INTO `masters_centers`    (`name`) VALUES ('Mumbai Center'), ('Delhi Center'), ('Pune Center');
INSERT INTO `masters_areas`      (`center_id`, `name`) VALUES (1, 'Andheri'), (2, 'Connaught Place'), (3, 'Kothrud');
INSERT INTO `masters_categories` (`name`) VALUES ('Sant Seva'), ('General'), ('VIP'), ('Staff');
>>>>>>> Side
