<?php
class DatabaseConfig {
    // Database Configuration
    const DB_HOST = 'localhost';
    const DB_NAME = 'goldworku';
    const DB_USER = 'root';
    const DB_PASS = ''; // Your XAMPP MySQL password is usually empty

    /**
     * Get PDO database connection
     */
    public static function getConnection() {
        try {
            $dsn = "mysql:host=" . self::DB_HOST . ";dbname=" . self::DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, self::DB_USER, self::DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            return $pdo;
        } catch (PDOException $e) {
            throw new Exception("Database Connection Error: " . $e->getMessage());
        }
    }
}