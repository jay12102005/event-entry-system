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
    
    // 5. Ensure users table exists; create if not
    $userTableCheck = $pdo->query("SHOW TABLES LIKE 'users'")->fetch();
    if (!$userTableCheck) {
        $pdo->exec("CREATE TABLE `users` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(50) NOT NULL UNIQUE,
            `password_hash` VARCHAR(255) NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;");
        // Insert default user (username: santlogin, password: sant1234)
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
