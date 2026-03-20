<?php
/**
 * Portfolio Model
 */

class goldworku {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get all portfolio projects
     */
    public function getAll($publishedOnly = true, $limit = null, $offset = 0) {
        $sql = "SELECT p.*, c.name as category_name, c.color as category_color 
                FROM portfolio p 
                LEFT JOIN portfolio_categories c ON p.category_id = c.id";
        
        $params = [];
        
        if ($publishedOnly) {
            $sql .= " WHERE p.is_published = 1";
        }
        
        $sql .= " ORDER BY p.sort_order ASC, p.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $params = [$limit, $offset];
        }
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get featured projects
     */
    public function getFeatured($limit = 6) {
        $sql = "SELECT p.*, c.name as category_name, c.color as category_color 
                FROM portfolio p 
                LEFT JOIN portfolio_categories c ON p.category_id = c.id 
                WHERE p.is_published = 1 AND p.is_featured = 1 
                ORDER BY p.sort_order ASC, p.created_at DESC 
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    /**
     * Get project by slug
     */
    public function getBySlug($slug) {
        $sql = "SELECT p.*, c.name as category_name, c.color as category_color 
                FROM portfolio p 
                LEFT JOIN portfolio_categories c ON p.category_id = c.id 
                WHERE p.slug = ? AND p.is_published = 1";
        
        $project = $this->db->fetch($sql, [$slug]);
        
        // Increment view count
        if ($project) {
            $this->incrementViewCount($project['id']);
        }
        
        return $project;
    }
    
    /**
     * Get projects by category
     */
    public function getByCategory($categoryId, $limit = null) {
        $sql = "SELECT p.*, c.name as category_name, c.color as category_color 
                FROM portfolio p 
                LEFT JOIN portfolio_categories c ON p.category_id = c.id 
                WHERE p.category_id = ? AND p.is_published = 1 
                ORDER BY p.sort_order ASC, p.created_at DESC";
        
        $params = [$categoryId];
        
        if ($limit) {
            $sql .= " LIMIT ?";
            $params[] = $limit;
        }
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Search projects
     */
    public function search($query, $limit = 10) {
        $sql = "SELECT p.*, c.name as category_name, c.color as category_color 
                FROM portfolio p 
                LEFT JOIN portfolio_categories c ON p.category_id = c.id 
                WHERE p.is_published = 1 AND (
                    p.title LIKE ? OR 
                    p.description LIKE ? OR 
                    p.short_description LIKE ? OR 
                    p.technologies LIKE ?
                ) 
                ORDER BY p.sort_order ASC, p.created_at DESC 
                LIMIT ?";
        
        $searchTerm = "%{$query}%";
        return $this->db->fetchAll($sql, [
            $searchTerm, $searchTerm, $searchTerm, $searchTerm, $limit
        ]);
    }
    
    /**
     * Create new project
     */
    public function create($data) {
        $sql = "INSERT INTO portfolio (
            title, slug, description, short_description, client_name, 
            project_date, project_url, github_url, featured_image, 
            images, technologies, category_id, is_featured, 
            is_published, meta_title, meta_description, sort_order
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['title'],
            $data['slug'],
            $data['description'],
            $data['short_description'] ?? null,
            $data['client_name'] ?? null,
            $data['project_date'] ?? null,
            $data['project_url'] ?? null,
            $data['github_url'] ?? null,
            $data['featured_image'] ?? null,
            json_encode($data['images'] ?? []),
            json_encode($data['technologies'] ?? []),
            $data['category_id'] ?? null,
            $data['is_featured'] ?? false,
            $data['is_published'] ?? true,
            $data['meta_title'] ?? null,
            $data['meta_description'] ?? null,
            $data['sort_order'] ?? 0
        ];
        
        $this->db->query($sql, $params);
        return $this->db->lastInsertId();
    }
    
    /**
     * Update project
     */
    public function update($id, $data) {
        $sql = "UPDATE portfolio SET 
            title = ?, slug = ?, description = ?, short_description = ?, 
            client_name = ?, project_date = ?, project_url = ?, 
            github_url = ?, featured_image = ?, images = ?, 
            technologies = ?, category_id = ?, is_featured = ?, 
            is_published = ?, meta_title = ?, meta_description = ?, 
            sort_order = ?, updated_at = CURRENT_TIMESTAMP
        WHERE id = ?";
        
        $params = [
            $data['title'],
            $data['slug'],
            $data['description'],
            $data['short_description'] ?? null,
            $data['client_name'] ?? null,
            $data['project_date'] ?? null,
            $data['project_url'] ?? null,
            $data['github_url'] ?? null,
            $data['featured_image'] ?? null,
            json_encode($data['images'] ?? []),
            json_encode($data['technologies'] ?? []),
            $data['category_id'] ?? null,
            $data['is_featured'] ?? false,
            $data['is_published'] ?? true,
            $data['meta_title'] ?? null,
            $data['meta_description'] ?? null,
            $data['sort_order'] ?? 0,
            $id
        ];
        
        return $this->db->query($sql, $params);
    }
    
    /**
     * Delete project
     */
    public function delete($id) {
        // First, get the project to delete associated files
        $project = $this->getById($id);
        
        if ($project) {
            // Delete featured image
            if ($project['featured_image'] && file_exists($project['featured_image'])) {
                unlink($project['featured_image']);
            }
            
            // Delete additional images
            $images = json_decode($project['images'], true) ?? [];
            foreach ($images as $image) {
                if (file_exists($image)) {
                    unlink($image);
                }
            }
        }
        
        $sql = "DELETE FROM portfolio WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }
    
    /**
     * Get project by ID
     */
    public function getById($id) {
        $sql = "SELECT p.*, c.name as category_name, c.color as category_color 
                FROM portfolio p 
                LEFT JOIN portfolio_categories c ON p.category_id = c.id 
                WHERE p.id = ?";
        
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Increment view count
     */
    private function incrementViewCount($id) {
        $sql = "UPDATE portfolio SET view_count = view_count + 1 WHERE id = ?";
        $this->db->query($sql, [$id]);
    }
    
    /**
     * Get project count
     */
    public function getCount($publishedOnly = true) {
        $sql = "SELECT COUNT(*) as count FROM portfolio";
        
        if ($publishedOnly) {
            $sql .= " WHERE is_published = 1";
        }
        
        $result = $this->db->fetch($sql);
        return $result['count'] ?? 0;
    }
    
    /**
     * Get recent projects
     */
    public function getRecent($limit = 5) {
        $sql = "SELECT p.*, c.name as category_name, c.color as category_color 
                FROM portfolio p 
                LEFT JOIN portfolio_categories c ON p.category_id = c.id 
                WHERE p.is_published = 1 
                ORDER BY p.created_at DESC 
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }
}