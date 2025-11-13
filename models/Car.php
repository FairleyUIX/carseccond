<?php
/**
 * Car Model
 * KOKOGARAGE - Used Car Buying & Selling Platform
 */

require_once 'config/database.php';

class Car {
    private $conn;
    private $table = 'cars';
    private $images_table = 'car_images';

    public $id;
    public $seller_id;
    public $name;
    public $brand;
    public $year;
    public $price;
    public $fuel_type;
    public $mileage;
    public $car_type;
    public $car_condition;
    public $drive_type;
    public $transmission;
    public $description;
    public $whatsapp_number;
    public $is_sold;
    public $is_approved;
    public $latitude;
    public $longitude;
    public $location_text;
    public $installment_available;
    public $installment_amount;
    public $installment_tenor;
    public $installment_monthly;
    public $created_at;
    public $updated_at;

    public function __construct() {
        $this->conn = getDB();
    }

    /**
     * Create new car listing
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (seller_id, name, brand, year, price, fuel_type, mileage, car_type, car_condition, drive_type, transmission, description, whatsapp_number, latitude, longitude, location_text, installment_available, installment_amount, installment_tenor, installment_monthly, is_approved) 
                  VALUES (:seller_id, :name, :brand, :year, :price, :fuel_type, :mileage, :car_type, :car_condition, :drive_type, :transmission, :description, :whatsapp_number, :latitude, :longitude, :location_text, :installment_available, :installment_amount, :installment_tenor, :installment_monthly, 0)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':seller_id', $this->seller_id);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':brand', $this->brand);
        $stmt->bindParam(':year', $this->year);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':fuel_type', $this->fuel_type);
        $stmt->bindParam(':mileage', $this->mileage);
        $stmt->bindParam(':car_type', $this->car_type);
        $stmt->bindParam(':car_condition', $this->car_condition);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':whatsapp_number', $this->whatsapp_number);
        $stmt->bindParam(':drive_type', $this->drive_type);
        $stmt->bindParam(':transmission', $this->transmission);
        $stmt->bindParam(':latitude', $this->latitude);
        $stmt->bindParam(':longitude', $this->longitude);
        $stmt->bindParam(':location_text', $this->location_text);
        $stmt->bindParam(':installment_available', $this->installment_available, PDO::PARAM_BOOL);
        $stmt->bindParam(':installment_amount', $this->installment_amount);
        $stmt->bindParam(':installment_tenor', $this->installment_tenor);
        $stmt->bindParam(':installment_monthly', $this->installment_monthly);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    /**
     * Get all cars with seller info
     */
    public function getAll($limit = null, $offset = 0, $brand = null, $minPrice = null, $maxPrice = null, $year = null, $fuelType = null, $minMileage = null, $maxMileage = null, $carType = null, $originLat = null, $originLon = null, $transmission = null, $driveType = null) {
        // Build SELECT clause with distance calculation if origin coordinates provided
        if ($originLat !== null && $originLon !== null) {
            $query = "SELECT c.*, u.full_name as seller_name, u.phone as seller_phone,
                             (SELECT image_path FROM " . $this->images_table . " 
                              WHERE car_id = c.id AND is_primary = 1 LIMIT 1) as primary_image,
                             (6371 * acos(
                                cos(radians(:origin_lat1)) * 
                                cos(radians(c.latitude)) * 
                                cos(radians(c.longitude) - radians(:origin_lon1)) + 
                                sin(radians(:origin_lat2)) * 
                                sin(radians(c.latitude))
                             )) AS distance
                      FROM " . $this->table . " c
                      LEFT JOIN users u ON c.seller_id = u.id
                      WHERE c.is_approved = 1 AND c.is_sold = 0";
        } else {
            $query = "SELECT c.*, u.full_name as seller_name, u.phone as seller_phone,
                             (SELECT image_path FROM " . $this->images_table . " 
                              WHERE car_id = c.id AND is_primary = 1 LIMIT 1) as primary_image
                      FROM " . $this->table . " c
                      LEFT JOIN users u ON c.seller_id = u.id
                      WHERE c.is_approved = 1 AND c.is_sold = 0";
        }
        
        $params = [];
        
        // Add origin coordinates to params if provided
        if ($originLat !== null && $originLon !== null) {
            $params[':origin_lat1'] = $originLat;
            $params[':origin_lat2'] = $originLat;
            $params[':origin_lon1'] = $originLon;
        }
        
        if ($brand) {
            $query .= " AND c.brand = :brand";
            $params[':brand'] = $brand;
        }
        
        if ($minPrice) {
            $query .= " AND c.price >= :min_price";
            $params[':min_price'] = $minPrice;
        }
        
        if ($maxPrice) {
            $query .= " AND c.price <= :max_price";
            $params[':max_price'] = $maxPrice;
        }
        
        if ($year) {
            $query .= " AND c.year = :year";
            $params[':year'] = $year;
        }
        if ($fuelType) {
            $query .= " AND c.fuel_type = :fuel_type";
            $params[':fuel_type'] = $fuelType;
        }
        if ($minMileage !== null && $minMileage !== '') {
            $query .= " AND c.mileage >= :min_mileage";
            $params[':min_mileage'] = (int)$minMileage;
        }
        if ($maxMileage !== null && $maxMileage !== '') {
            $query .= " AND c.mileage <= :max_mileage";
            $params[':max_mileage'] = (int)$maxMileage;
        }
        if ($carType) {
            $query .= " AND c.car_type = :car_type";
            $params[':car_type'] = $carType;
        }
        if ($transmission) {
            $query .= " AND c.transmission = :transmission";
            $params[':transmission'] = $transmission;
        }
        if ($driveType) {
            $query .= " AND c.drive_type = :drive_type";
            $params[':drive_type'] = $driveType;
        }
        
        // Add ordering based on distance if origin coordinates provided
        if ($originLat !== null && $originLon !== null) {
            $query .= " ORDER BY distance ASC, c.created_at DESC";
        } else {
            $query .= " ORDER BY c.created_at DESC";
        }
        
        if ($limit) {
            $query .= " LIMIT :limit OFFSET :offset";
            $params[':limit'] = $limit;
            $params[':offset'] = $offset;
        }
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Count all cars for pagination with the same filters
     */
    public function countAll($brand = null, $minPrice = null, $maxPrice = null, $year = null, $fuelType = null, $minMileage = null, $maxMileage = null, $carType = null, $transmission = null, $driveType = null) {
        $query = "SELECT COUNT(*) as total
                  FROM " . $this->table . " c
                  LEFT JOIN users u ON c.seller_id = u.id
                  WHERE c.is_approved = 1 AND c.is_sold = 0";

        $params = [];

        if ($brand) {
            $query .= " AND c.brand = :brand";
            $params[':brand'] = $brand;
        }
        if ($minPrice) {
            $query .= " AND c.price >= :min_price";
            $params[':min_price'] = $minPrice;
        }
        if ($maxPrice) {
            $query .= " AND c.price <= :max_price";
            $params[':max_price'] = $maxPrice;
        }
        if ($year) {
            $query .= " AND c.year = :year";
            $params[':year'] = $year;
        }
        if ($fuelType) {
            $query .= " AND c.fuel_type = :fuel_type";
            $params[':fuel_type'] = $fuelType;
        }
        if ($minMileage !== null && $minMileage !== '') {
            $query .= " AND c.mileage >= :min_mileage";
            $params[':min_mileage'] = (int)$minMileage;
        }
        if ($maxMileage !== null && $maxMileage !== '') {
            $query .= " AND c.mileage <= :max_mileage";
            $params[':max_mileage'] = (int)$maxMileage;
        }
        if ($carType) {
            $query .= " AND c.car_type = :car_type";
            $params[':car_type'] = $carType;
        }
        if ($transmission) {
            $query .= " AND c.transmission = :transmission";
            $params[':transmission'] = $transmission;
        }
        if ($driveType) {
            $query .= " AND c.drive_type = :drive_type";
            $params[':drive_type'] = $driveType;
        }

        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        $row = $stmt->fetch();
        return (int)($row['total'] ?? 0);
    }

    /**
     * Get car by ID with seller info
     */
    public function getById($id) {
        $query = "SELECT c.*, u.full_name as seller_name, u.phone as seller_phone
                  FROM " . $this->table . " c
                  LEFT JOIN users u ON c.seller_id = u.id
                  WHERE c.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch();
    }

    /**
     * Get cars by seller ID
     */
    public function getBySeller($sellerId) {
        $query = "SELECT c.*, 
                         (SELECT image_path FROM " . $this->images_table . " 
                          WHERE car_id = c.id AND is_primary = 1 LIMIT 1) as primary_image
                  FROM " . $this->table . " c
                  WHERE c.seller_id = :seller_id
                  ORDER BY c.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':seller_id', $sellerId);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Update car
     */
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, brand = :brand, year = :year, 
                      price = :price, fuel_type = :fuel_type, mileage = :mileage, car_type = :car_type, car_condition = :car_condition, drive_type = :drive_type, transmission = :transmission,
                      description = :description, whatsapp_number = :whatsapp_number,
                      latitude = :latitude, longitude = :longitude, location_text = :location_text,
                      installment_available = :installment_available, installment_amount = :installment_amount,
                      installment_tenor = :installment_tenor, installment_monthly = :installment_monthly,
                      updated_at = CURRENT_TIMESTAMP
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':brand', $data['brand']);
        $stmt->bindParam(':year', $data['year']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':fuel_type', $data['fuel_type']);
        $stmt->bindParam(':mileage', $data['mileage']);
        $stmt->bindParam(':car_type', $data['car_type']);
        $stmt->bindParam(':car_condition', $data['car_condition']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':whatsapp_number', $data['whatsapp_number']);
        $stmt->bindParam(':drive_type', $data['drive_type']);
        $stmt->bindParam(':transmission', $data['transmission']);
        $stmt->bindParam(':latitude', $data['latitude']);
        $stmt->bindParam(':longitude', $data['longitude']);
        $stmt->bindParam(':location_text', $data['location_text']);
        $stmt->bindParam(':installment_available', $data['installment_available'], PDO::PARAM_BOOL);
        $stmt->bindParam(':installment_amount', $data['installment_amount']);
        $stmt->bindParam(':installment_tenor', $data['installment_tenor']);
        $stmt->bindParam(':installment_monthly', $data['installment_monthly']);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Mark car as sold
     */
    public function markAsSold($id) {
        $query = "UPDATE " . $this->table . " SET is_sold = 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Get pending cars for admin approval
     */
    public function getPendingCars() {
        $query = "SELECT c.*, u.full_name as seller_name, u.phone as seller_phone,
                         (SELECT image_path FROM " . $this->images_table . " 
                          WHERE car_id = c.id AND is_primary = 1 LIMIT 1) as primary_image
                  FROM " . $this->table . " c
                  LEFT JOIN users u ON c.seller_id = u.id
                  WHERE c.is_approved = 0 AND c.is_sold = 0
                  ORDER BY c.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Approve car (admin only)
     */
    public function approve($id) {
        $query = "UPDATE " . $this->table . " SET is_approved = 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Reject car (admin only)
     */
    public function reject($id) {
        $query = "UPDATE " . $this->table . " SET is_approved = 0 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Delete car
     */
    public function delete($id) {
        // Delete car images first
        $this->deleteCarImages($id);
        
        // Delete car
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Get car images
     */
    public function getImages($carId) {
        $query = "SELECT * FROM " . $this->images_table . " WHERE car_id = :car_id ORDER BY is_primary DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':car_id', $carId);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Add car image
     */
    public function addImage($carId, $imagePath, $isPrimary = false) {
        $query = "INSERT INTO " . $this->images_table . " (car_id, image_path, is_primary) 
                  VALUES (:car_id, :image_path, :is_primary)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':car_id', $carId);
        $stmt->bindParam(':image_path', $imagePath);
        $stmt->bindParam(':is_primary', $isPrimary, PDO::PARAM_BOOL);
        
        return $stmt->execute();
    }

    /**
     * Delete single car image
     */
    public function deleteImage($imageId) {
        // First get image info to delete file
        $query = "SELECT image_path FROM " . $this->images_table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $imageId);
        $stmt->execute();
        $image = $stmt->fetch();
        
        if ($image) {
            // Delete from database
            $query = "DELETE FROM " . $this->images_table . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $imageId);
            
            if ($stmt->execute()) {
                // Delete physical file
                if (file_exists($image['image_path'])) {
                    unlink($image['image_path']);
                }
                return true;
            }
        }
        
        return false;
    }

    /**
     * Delete car images
     */
    public function deleteCarImages($carId) {
        $query = "DELETE FROM " . $this->images_table . " WHERE car_id = :car_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':car_id', $carId);
        
        return $stmt->execute();
    }

    /**
     * Get new cars only
     */
    public function getNewCars($limit = null, $offset = 0) {
        $query = "SELECT c.*, u.full_name as seller_name, u.phone as seller_phone,
                         (SELECT image_path FROM " . $this->images_table . " 
                          WHERE car_id = c.id AND is_primary = 1 LIMIT 1) as primary_image
                  FROM " . $this->table . " c
                  LEFT JOIN users u ON c.seller_id = u.id
                  WHERE c.is_approved = 1 AND c.is_sold = 0 AND c.car_condition = 'new'
                  ORDER BY c.created_at DESC";
        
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
     * Get car statistics
     */
    public function getStats() {
        $query = "SELECT 
                    COUNT(*) as total_cars,
                    SUM(CASE WHEN is_approved = 1 THEN 1 ELSE 0 END) as approved_cars,
                    SUM(CASE WHEN is_sold = 1 THEN 1 ELSE 0 END) as sold_cars,
                    SUM(CASE WHEN is_approved = 0 THEN 1 ELSE 0 END) as pending_cars
                  FROM " . $this->table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch();
    }

    /**
     * Get brands
     */
    public function getBrands() {
        $query = "SELECT DISTINCT brand FROM " . $this->table . " WHERE is_approved = 1 ORDER BY brand";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Search cars
     */
    public function search($keyword) {
        $query = "SELECT c.*, u.full_name as seller_name, u.phone as seller_phone,
                         (SELECT image_path FROM " . $this->images_table . " 
                          WHERE car_id = c.id AND is_primary = 1 LIMIT 1) as primary_image
                  FROM " . $this->table . " c
                  LEFT JOIN users u ON c.seller_id = u.id
                  WHERE c.is_approved = 1 AND c.is_sold = 0
                  AND (c.name LIKE :kw1 OR c.brand LIKE :kw2 OR c.description LIKE :kw3)
                  ORDER BY c.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $like = "%" . $keyword . "%";
        $stmt->bindValue(':kw1', $like);
        $stmt->bindValue(':kw2', $like);
        $stmt->bindValue(':kw3', $like);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Calculate monthly installment
     */
    public function calculateMonthlyInstallment($amount, $tenor) {
        // Simple calculation: amount / tenor (no interest for now)
        // In real application, you might want to add interest calculation
        return $amount / $tenor;
    }

    /**
     * Format currency
     */
    public function formatCurrency($amount) {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
?>
