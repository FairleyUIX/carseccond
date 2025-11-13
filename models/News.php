<?php
/**
 * News Model
 * KOKOGARAGE - Used Car Buying & Selling Platform
 */

require_once 'config/database.php';

class News {
    private $conn;
    private $table = 'news';

    public $id;
    public $title;
    public $content;
    public $author_id;
    public $is_published;
    public $created_at;
    public $updated_at;

    public function __construct() {
        $this->conn = getDB();
    }

    /**
     * Create new news
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (title, content, author_id, is_published) 
                  VALUES (:title, :content, :author_id, :is_published)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':content', $this->content);
        $stmt->bindParam(':author_id', $this->author_id);
        $stmt->bindParam(':is_published', $this->is_published, PDO::PARAM_BOOL);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    /**
     * Get all published news
     */
    public function getAllPublished($limit = null, $offset = 0) {
        $query = "SELECT n.*, u.full_name as author_name
                  FROM " . $this->table . " n
                  LEFT JOIN users u ON n.author_id = u.id
                  WHERE n.is_published = 1
                  ORDER BY n.created_at DESC";
        
        if ($limit) {
            $query .= " LIMIT :limit OFFSET :offset";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get all news (admin only)
     */
    public function getAll($limit = null, $offset = 0) {
        $query = "SELECT n.*, u.full_name as author_name
                  FROM " . $this->table . " n
                  LEFT JOIN users u ON n.author_id = u.id
                  ORDER BY n.created_at DESC";
        
        if ($limit) {
            $query .= " LIMIT :limit OFFSET :offset";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get news by ID
     */
    public function getById($id) {
        $query = "SELECT n.*, u.full_name as author_name
                  FROM " . $this->table . " n
                  LEFT JOIN users u ON n.author_id = u.id
                  WHERE n.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch();
    }

    /**
     * Update news
     */
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET title = :title, content = :content, 
                      is_published = :is_published, updated_at = CURRENT_TIMESTAMP
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':content', $data['content']);
        $stmt->bindParam(':is_published', $data['is_published'], PDO::PARAM_BOOL);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Delete news
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Get news statistics
     */
    public function getStats() {
        $query = "SELECT 
                    COUNT(*) as total_news,
                    SUM(CASE WHEN is_published = 1 THEN 1 ELSE 0 END) as published_news,
                    SUM(CASE WHEN is_published = 0 THEN 1 ELSE 0 END) as draft_news
                  FROM " . $this->table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch();
    }
}
?>
