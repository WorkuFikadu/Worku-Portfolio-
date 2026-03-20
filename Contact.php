<?php
require_once __DIR__ . '/../database.php';

class Contact {
    /**
     * Store a new contact message in the database
     */
    public static function save($name, $email, $subject, $message) {
        $pdo = DatabaseConfig::getConnection();

        $stmt = $pdo->prepare("
            INSERT INTO contact_messages (name, email, subject, message, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");
        
        $success = $stmt->execute([$name, $email, $subject, $message]);
        return $success ? $pdo->lastInsertId() : false;
    }

    /**
     * Get all contact messages for the admin panel
     */
    public static function getAll() {
        $pdo = DatabaseConfig::getConnection();
        
        $stmt = $pdo->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC");
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
