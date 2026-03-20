<?php
require_once __DIR__ . '/../database.php';

class Project {
    public static function getAll() {
        $pdo = DatabaseConfig::getConnection();

        // Use LEFT JOIN to include category info, and handle cases where a project might not have a category
        $stmt = $pdo->prepare("
            SELECT 
                p.*, 
                c.name as category_name, 
                c.slug as category_slug 
            FROM 
                projects p 
            LEFT JOIN 
                categories c ON p.category_id = c.id
            ORDER BY 
                p.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getCategories() {
        $pdo = DatabaseConfig::getConnection();
        
        $stmt = $pdo->prepare("SELECT * FROM categories ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}