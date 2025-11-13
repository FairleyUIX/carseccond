<?php
/**
 * Offer Model
 * KOKOGARAGE - Used Car Buying & Selling Platform
 */

require_once 'config/database.php';

class Offer {
    private $conn;
    private $table = 'offers';

    public $id;
    public $car_id;
    public $buyer_id;
    public $message;
    public $status;
    public $created_at;
    public $updated_at;

    public function __construct() {
        $this->conn = getDB();
    }

    /**
     * Create new offer
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . " (car_id, buyer_id, message) 
                  VALUES (:car_id, :buyer_id, :message)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':car_id', $this->car_id);
        $stmt->bindParam(':buyer_id', $this->buyer_id);
        $stmt->bindParam(':message', $this->message);
        
        return $stmt->execute();
    }

    /**
     * Get offers by car ID
     */
    public function getByCarId($carId) {
        $query = "SELECT o.*, u.full_name as buyer_name, u.phone as buyer_phone, u.email as buyer_email
                  FROM " . $this->table . " o
                  LEFT JOIN users u ON o.buyer_id = u.id
                  WHERE o.car_id = :car_id
                  ORDER BY o.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':car_id', $carId);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Get offers by buyer ID
     */
    public function getByBuyerId($buyerId) {
        $query = "SELECT o.*, c.name as car_name, c.brand, c.price, c.whatsapp_number,
                         u.full_name as seller_name
                  FROM " . $this->table . " o
                  LEFT JOIN cars c ON o.car_id = c.id
                  LEFT JOIN users u ON c.seller_id = u.id
                  WHERE o.buyer_id = :buyer_id
                  ORDER BY o.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':buyer_id', $buyerId);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Update offer status
     */
    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Get offer by ID
     */
    public function getById($id) {
        $query = "SELECT o.*, u.full_name as buyer_name, u.phone as buyer_phone, u.email as buyer_email,
                         c.name as car_name, c.brand, c.price, c.whatsapp_number
                  FROM " . $this->table . " o
                  LEFT JOIN users u ON o.buyer_id = u.id
                  LEFT JOIN cars c ON o.car_id = c.id
                  WHERE o.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch();
    }

    /**
     * Get all offers (for admin)
     */
    public function getAll() {
        $query = "SELECT o.*, u.full_name as buyer_name, u.phone as buyer_phone,
                         c.name as car_name, c.brand, c.price,
                         s.full_name as seller_name
                  FROM " . $this->table . " o
                  LEFT JOIN users u ON o.buyer_id = u.id
                  LEFT JOIN cars c ON o.car_id = c.id
                  LEFT JOIN users s ON c.seller_id = s.id
                  ORDER BY o.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Get offer statistics
     */
    public function getStats() {
        $query = "SELECT 
                    COUNT(*) as total_offers,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_offers,
                    SUM(CASE WHEN status = 'accepted' THEN 1 ELSE 0 END) as accepted_offers,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_offers
                  FROM " . $this->table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch();
    }
}
?>

