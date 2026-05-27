<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sant_entry_db');

try {
    // 1. Connect to MySQL server without selecting database first
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    // 2. Create the database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    
    // 3. Select the database
    $pdo->exec("USE `" . DB_NAME . "`");

    // Start session for authentication
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
<<<<<<< HEAD
    // 5. Ensure users table exists; create if not
=======
    // 5. Ensure all tables exist with correct schema

    // masters_people
    $pdo->exec("CREATE TABLE IF NOT EXISTS `masters_people` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL UNIQUE,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;");

    // masters_centers
    $pdo->exec("CREATE TABLE IF NOT EXISTS `masters_centers` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL UNIQUE,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;");

    // masters_areas — with center_id FK
    $pdo->exec("CREATE TABLE IF NOT EXISTS `masters_areas` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `center_id` INT DEFAULT NULL,
        `name` VARCHAR(100) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`center_id`) REFERENCES `masters_centers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE=InnoDB;");

    // Migration: add center_id if missing
    $colCheck = $pdo->query("SHOW COLUMNS FROM `masters_areas` LIKE 'center_id'")->fetch();
    if (!$colCheck) {
        // Disable FK checks temporarily for safe migration
        $pdo->exec("SET FOREIGN_KEY_CHECKS=0;");
        $pdo->exec("ALTER TABLE `masters_areas` ADD COLUMN `center_id` INT DEFAULT NULL AFTER `id`;");
        try {
            $pdo->exec("ALTER TABLE `masters_areas` ADD CONSTRAINT `fk_area_center`
                FOREIGN KEY (`center_id`) REFERENCES `masters_centers` (`id`)
                ON DELETE SET NULL ON UPDATE CASCADE;");
        } catch (PDOException $fkEx) { /* FK may already exist, ignore */ }
        $pdo->exec("SET FOREIGN_KEY_CHECKS=1;");
    }

    // Migration: drop UNIQUE constraint on masters_areas.name if it exists
    // (name should NOT be unique globally — same area name can exist in different centers)
    try {
        $idxCheck = $pdo->query("SHOW INDEX FROM `masters_areas` WHERE Key_name = 'name'")->fetch();
        if ($idxCheck) {
            $pdo->exec("ALTER TABLE `masters_areas` DROP INDEX `name`;");
        }
    } catch (PDOException $idxEx) { /* ignore */ }

    // masters_categories
    $pdo->exec("CREATE TABLE IF NOT EXISTS `masters_categories` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL UNIQUE,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;");

    // entries
    $pdo->exec("CREATE TABLE IF NOT EXISTS `entries` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `batch_id` VARCHAR(64) DEFAULT NULL,
        `people_id` INT NOT NULL,
        `center_id` INT NOT NULL,
        `area_id` INT DEFAULT NULL,
        `category_id` INT NOT NULL,
        `name` VARCHAR(100) NOT NULL,
        `mobile_number` VARCHAR(15) NOT NULL,
        `entry_date` DATE NOT NULL,
        `duration` VARCHAR(50) DEFAULT NULL,
        `remarks` TEXT DEFAULT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`people_id`)   REFERENCES `masters_people`     (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
        FOREIGN KEY (`center_id`)   REFERENCES `masters_centers`    (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
        FOREIGN KEY (`area_id`)     REFERENCES `masters_areas`      (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
        FOREIGN KEY (`category_id`) REFERENCES `masters_categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
    ) ENGINE=InnoDB;");

    // Migration: add batch_id column if missing
    $batchCheck = $pdo->query("SHOW COLUMNS FROM `entries` LIKE 'batch_id'")->fetch();
    if (!$batchCheck) {
        $pdo->exec("ALTER TABLE `entries` ADD COLUMN `batch_id` VARCHAR(64) DEFAULT NULL AFTER `id`;");
    }
    // Migration: add duration column if missing
    $durCheck = $pdo->query("SHOW COLUMNS FROM `entries` LIKE 'duration'")->fetch();
    if (!$durCheck) {
        $pdo->exec("ALTER TABLE `entries` ADD COLUMN `duration` VARCHAR(50) DEFAULT NULL AFTER `entry_date`;");
    }
    // Migration: make area_id nullable in entries if it was NOT NULL
    try {
        $areaColInfo = $pdo->query("SHOW COLUMNS FROM `entries` LIKE 'area_id'")->fetch();
        if ($areaColInfo && strtoupper($areaColInfo['Null']) === 'NO') {
            $pdo->exec("SET FOREIGN_KEY_CHECKS=0;");
            $pdo->exec("ALTER TABLE `entries` MODIFY COLUMN `area_id` INT DEFAULT NULL;");
            $pdo->exec("SET FOREIGN_KEY_CHECKS=1;");
        }
    } catch (PDOException $areaEx) { /* ignore */ }

    // users
>>>>>>> Side
    $userTableCheck = $pdo->query("SHOW TABLES LIKE 'users'")->fetch();
    if (!$userTableCheck) {
        $pdo->exec("CREATE TABLE `users` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(50) NOT NULL UNIQUE,
            `password_hash` VARCHAR(255) NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;");
<<<<<<< HEAD
        // Insert default user (username: santlogin, password: sant1234)
=======
>>>>>>> Side
        $defaultPass = password_hash('sant1234', PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO users (username, password_hash) VALUES ('santlogin', ?)")->execute([$defaultPass]);
    }

} catch (PDOException $e) {
    die("Database setup or connection failed: " . $e->getMessage());
}

/**
 * Sanitizes input string to prevent XSS.
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Formats a database date to a more readable format.
 */
function formatDate($dateStr) {
    if (empty($dateStr)) return '';
    $date = new DateTime($dateStr);
    return $date->format('d-m-Y');
}
?>
