<?php
/**
 * Car Controller
 * KOKOGARAGE - Used Car Buying & Selling Platform
 */

require_once 'models/Car.php';
require_once 'models/User.php';
require_once 'models/Offer.php';

class CarController {
    private $carModel;
    private $userModel;
    private $offerModel;

    public function __construct() {
        $this->carModel = new Car();
        $this->userModel = new User();
        $this->offerModel = new Offer();
    }

    /**
     * Show homepage with car listings
     */
    public function index() {
        $page = isset($_GET['page_num']) ? (int)$_GET['page_num'] : 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;
        
        $brand = $_GET['brand'] ?? null;
        $minPrice = $_GET['min_price'] ?? null;
        $maxPrice = $_GET['max_price'] ?? null;
        $year = $_GET['year'] ?? null;
        $fuelType = $_GET['fuel_type'] ?? null;
        $minMileage = $_GET['min_mileage'] ?? null;
        $maxMileage = $_GET['max_mileage'] ?? null;
        $carType = $_GET['car_type'] ?? null;
        $transmission = $_GET['transmission'] ?? null;
        $driveType = $_GET['drive_type'] ?? null;
        $originLat = isset($_GET['origin_lat']) ? (float)$_GET['origin_lat'] : null;
        $originLon = isset($_GET['origin_lon']) ? (float)$_GET['origin_lon'] : null;
        $search = $_GET['search'] ?? null;

        if ($search) {
            $cars = $this->carModel->search($search);
            $total = count($cars);
            $totalPages = 1;
        } else {
            $cars = $this->carModel->getAll($limit, $offset, $brand, $minPrice, $maxPrice, $year, $fuelType, $minMileage, $maxMileage, $carType, $originLat, $originLon, $transmission, $driveType);
            $total = $this->carModel->countAll($brand, $minPrice, $maxPrice, $year, $fuelType, $minMileage, $maxMileage, $carType, $transmission, $driveType);
            $totalPages = (int)max(1, ceil($total / $limit));
        }

        $brands = $this->carModel->getBrands();
        
        include 'views/cars/index.php';
    }

    /**
     * Show car details
     */
    public function show() {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: index.php');
            exit;
        }

        $car = $this->carModel->getById($id);
        
        if (!$car) {
            header('Location: index.php');
            exit;
        }

        $images = $this->carModel->getImages($id);
        
        include 'views/cars/show.php';
    }

    /**
     * Seller dashboard - manage cars
     */
    public function sellerDashboard() {
        $this->requireSeller();
        
        $cars = $this->carModel->getBySeller($_SESSION['user_id']);
        
        include 'views/seller/dashboard.php';
    }

    /**
     * Show add car form
     */
    public function addForm() {
        $this->requireSeller();
        
        include 'views/seller/add_car.php';
    }

    /**
     * Handle add car
     */
    public function add() {
        $this->requireSeller();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $brand = trim($_POST['brand'] ?? '');
            $year = (int)($_POST['year'] ?? 0);
            $price = (float)($_POST['price'] ?? 0);
            $fuelType = trim($_POST['fuel_type'] ?? '');
            $mileage = (int)($_POST['mileage'] ?? 0);
            $carType = trim($_POST['car_type'] ?? '');
            $latitude = isset($_POST['latitude']) ? (float)$_POST['latitude'] : null;
            $longitude = isset($_POST['longitude']) ? (float)$_POST['longitude'] : null;
            $locationText = trim($_POST['location_text'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $whatsappNumber = trim($_POST['whatsapp_number'] ?? '');
            
            // Installment data (amount derives from full price)
            $installmentAvailable = isset($_POST['installment_available']) ? (bool)$_POST['installment_available'] : false;
            $installmentTenor = $installmentAvailable ? (int)($_POST['installment_tenor'] ?? 0) : null;
            $installmentAmount = null;
            $installmentMonthly = null;

            // Validation
            $errors = [];

            if (empty($name)) {
                $errors[] = 'Nama mobil harus diisi';
            }

            if (empty($brand)) {
                $errors[] = 'Brand harus diisi';
            }

            if ($year < 1990 || $year > date('Y') + 1) {
                $errors[] = 'Tahun tidak valid';
            }

            if ($price <= 0) {
                $errors[] = 'Harga harus lebih dari 0';
            }

            if (empty($fuelType)) {
                $errors[] = 'Jenis bahan bakar harus diisi';
            }

            if ($mileage < 0) {
                $errors[] = 'Kilometer tidak boleh negatif';
            }

            if (empty($carType)) {
                $errors[] = 'Jenis mobil harus diisi';
            }

            if (empty($description)) {
                $errors[] = 'Deskripsi harus diisi';
            }

            if (empty($whatsappNumber)) {
                $errors[] = 'Nomor WhatsApp harus diisi';
            }

            // Installment validation
            if ($installmentAvailable) {
                if (!in_array($installmentTenor, [12, 24, 36, 48, 60])) {
                    $errors[] = 'Tenor cicilan tidak valid';
                }
                if ($price > 0 && $installmentTenor > 0) {
                    $installmentAmount = $price; // full price
                    $installmentMonthly = $price / $installmentTenor;
                }
            }

            // Optional: if lat/lon provided, validate ranges
            if ($latitude !== null && ($latitude < -90 || $latitude > 90)) {
                $errors[] = 'Latitude tidak valid';
            }
            if ($longitude !== null && ($longitude < -180 || $longitude > 180)) {
                $errors[] = 'Longitude tidak valid';
            }

            if (!empty($errors)) {
                $_SESSION['error_message'] = implode(', ', $errors);
                header('Location: index.php?page=seller/add-car');
                exit;
            }

            // Create car
            $this->carModel->seller_id = $_SESSION['user_id'];
            $this->carModel->name = $name;
            $this->carModel->brand = $brand;
            $this->carModel->year = $year;
            $this->carModel->price = $price;
            $this->carModel->fuel_type = $fuelType;
            $this->carModel->mileage = $mileage;
            $this->carModel->car_type = $carType;
            $this->carModel->car_condition = trim($_POST['car_condition'] ?? 'second_hand');
            $this->carModel->description = $description;
            $this->carModel->drive_type = trim($_POST['drive_type'] ?? '');
            $this->carModel->transmission = trim($_POST['transmission'] ?? '');
            $this->carModel->whatsapp_number = $whatsappNumber;
            $this->carModel->latitude = $latitude;
            $this->carModel->longitude = $longitude;
            $this->carModel->location_text = $locationText;
            $this->carModel->installment_available = $installmentAvailable;
            $this->carModel->installment_amount = $installmentAmount;
            $this->carModel->installment_tenor = $installmentTenor;
            $this->carModel->installment_monthly = $installmentMonthly;

            $carId = $this->carModel->create();

            if ($carId) {
                // Handle image upload
                $this->handleImageUpload($carId);
                
                $_SESSION['success_message'] = 'Mobil berhasil ditambahkan dan sedang menunggu persetujuan admin';
                header('Location: index.php?page=seller/dashboard');
                exit;
            } else {
                $_SESSION['error_message'] = 'Terjadi kesalahan saat menambah mobil';
                header('Location: index.php?page=seller/add-car');
                exit;
            }
        }

        header('Location: index.php?page=seller/add-car');
        exit;
    }

    /**
     * Show edit car form
     */
    public function editForm() {
        $this->requireSeller();
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: index.php?page=seller/dashboard');
            exit;
        }

        $car = $this->carModel->getById($id);
        
        if (!$car || $car['seller_id'] != $_SESSION['user_id']) {
            header('Location: index.php?page=seller/dashboard');
            exit;
        }

        $images = $this->carModel->getImages($id);
        
        include 'views/seller/edit_car.php';
    }

    /**
     * Handle edit car
     */
    public function edit() {
        $this->requireSeller();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            
            if (!$id) {
                header('Location: index.php?page=seller/dashboard');
                exit;
            }

            $car = $this->carModel->getById($id);
            
            if (!$car || $car['seller_id'] != $_SESSION['user_id']) {
                header('Location: index.php?page=seller/dashboard');
                exit;
            }

            // Installment data (amount derives from full price)
            $installmentAvailable = isset($_POST['installment_available']) ? (bool)$_POST['installment_available'] : false;
            $installmentTenor = $installmentAvailable ? (int)($_POST['installment_tenor'] ?? 0) : null;
            $installmentAmount = null;
            $installmentMonthly = null;

            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'brand' => trim($_POST['brand'] ?? ''),
                'year' => (int)($_POST['year'] ?? 0),
                'price' => (float)($_POST['price'] ?? 0),
                'fuel_type' => trim($_POST['fuel_type'] ?? ''),
                'mileage' => (int)($_POST['mileage'] ?? 0),
                'car_type' => trim($_POST['car_type'] ?? ''),
                'car_condition' => trim($_POST['car_condition'] ?? 'second_hand'),
                'drive_type' => trim($_POST['drive_type'] ?? ''),
                'transmission' => trim($_POST['transmission'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'whatsapp_number' => trim($_POST['whatsapp_number'] ?? ''),
                'latitude' => isset($_POST['latitude']) ? (float)$_POST['latitude'] : null,
                'longitude' => isset($_POST['longitude']) ? (float)$_POST['longitude'] : null,
                'location_text' => trim($_POST['location_text'] ?? ''),
                'installment_available' => $installmentAvailable,
                'installment_amount' => $installmentAmount,
                'installment_tenor' => $installmentTenor,
                'installment_monthly' => $installmentMonthly
            ];

            // Validation
            $errors = [];

            if (empty($data['name'])) {
                $errors[] = 'Nama mobil harus diisi';
            }

            if (empty($data['brand'])) {
                $errors[] = 'Brand harus diisi';
            }

            if ($data['year'] < 1990 || $data['year'] > date('Y') + 1) {
                $errors[] = 'Tahun tidak valid';
            }

            if ($data['price'] <= 0) {
                $errors[] = 'Harga harus lebih dari 0';
            }

            if (empty($data['fuel_type'])) {
                $errors[] = 'Jenis bahan bakar harus diisi';
            }

            if ($data['mileage'] < 0) {
                $errors[] = 'Kilometer tidak boleh negatif';
            }

            if (empty($data['car_type'])) {
                $errors[] = 'Jenis mobil harus diisi';
            }

            if (empty($data['description'])) {
                $errors[] = 'Deskripsi harus diisi';
            }

            if (empty($data['whatsapp_number'])) {
                $errors[] = 'Nomor WhatsApp harus diisi';
            }

            // Installment validation
            if ($installmentAvailable) {
                if (!in_array($installmentTenor, [12, 24, 36, 48, 60])) {
                    $errors[] = 'Tenor cicilan tidak valid';
                }
                if ($data['price'] > 0 && $installmentTenor > 0) {
                    $data['installment_amount'] = $data['price'];
                    $data['installment_monthly'] = $data['price'] / $installmentTenor;
                }
            }

            if ($data['latitude'] !== null && ($data['latitude'] < -90 || $data['latitude'] > 90)) {
                $errors[] = 'Latitude tidak valid';
            }
            if ($data['longitude'] !== null && ($data['longitude'] < -180 || $data['longitude'] > 180)) {
                $errors[] = 'Longitude tidak valid';
            }

            if (!empty($errors)) {
                $_SESSION['error_message'] = implode(', ', $errors);
                header('Location: index.php?page=seller/edit-car&id=' . $id);
                exit;
            }

            if ($this->carModel->update($id, $data)) {
                // Handle image upload if new images provided
                if (!empty($_FILES['images']['name'][0])) {
                    $this->handleImageUpload($id);
                }
                
                $_SESSION['success_message'] = 'Mobil berhasil diperbarui';
                header('Location: index.php?page=seller/dashboard');
                exit;
            } else {
                $_SESSION['error_message'] = 'Terjadi kesalahan saat memperbarui mobil';
                header('Location: index.php?page=seller/edit-car&id=' . $id);
                exit;
            }
        }

        header('Location: index.php?page=seller/dashboard');
        exit;
    }

    /**
     * Delete car
     */
    public function delete() {
        $this->requireSeller();
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: index.php?page=seller/dashboard');
            exit;
        }

        $car = $this->carModel->getById($id);
        
        if (!$car || $car['seller_id'] != $_SESSION['user_id']) {
            header('Location: index.php?page=seller/dashboard');
            exit;
        }

        if ($this->carModel->delete($id)) {
            $_SESSION['success_message'] = 'Mobil berhasil dihapus';
        } else {
            $_SESSION['error_message'] = 'Terjadi kesalahan saat menghapus mobil';
        }

        header('Location: index.php?page=seller/dashboard');
        exit;
    }

    /**
     * Mark car as sold
     */
    public function markSold() {
        $this->requireSeller();
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: index.php?page=seller/dashboard');
            exit;
        }

        $car = $this->carModel->getById($id);
        
        if (!$car || $car['seller_id'] != $_SESSION['user_id']) {
            header('Location: index.php?page=seller/dashboard');
            exit;
        }

        if ($this->carModel->markAsSold($id)) {
            $_SESSION['success_message'] = 'Mobil berhasil ditandai sebagai terjual';
        } else {
            $_SESSION['error_message'] = 'Terjadi kesalahan saat menandai mobil';
        }

        header('Location: index.php?page=seller/dashboard');
        exit;
    }

    /**
     * Handle image upload
     */
    private function handleImageUpload($carId) {
        if (!empty($_FILES['images']['name'][0])) {
            $uploadDir = 'uploads/cars/';
            
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $maxSize = 5 * 1024 * 1024; // 5MB

            foreach ($_FILES['images']['name'] as $key => $filename) {
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                    $fileType = $_FILES['images']['type'][$key];
                    $fileSize = $_FILES['images']['size'][$key];

                    if (in_array($fileType, $allowedTypes) && $fileSize <= $maxSize) {
                        $extension = pathinfo($filename, PATHINFO_EXTENSION);
                        $newFilename = 'car_' . $carId . '_' . time() . '_' . $key . '.' . $extension;
                        $uploadPath = $uploadDir . $newFilename;

                        if (move_uploaded_file($_FILES['images']['tmp_name'][$key], $uploadPath)) {
                            $isPrimary = $key === 0; // First image is primary
                            $this->carModel->addImage($carId, $uploadPath, $isPrimary);
                        }
                    }
                }
            }
        }
    }

    /**
     * Admin dashboard - manage pending cars
     */
    public function adminDashboard() {
        $this->requireAdmin();
        
        $pendingCars = $this->carModel->getPendingCars();
        $stats = $this->carModel->getStats();
        
        include 'views/admin/dashboard.php';
    }

    /**
     * Approve car (admin only)
     */
    public function approveCar() {
        $this->requireAdmin();
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: index.php?page=admin/dashboard');
            exit;
        }

        if ($this->carModel->approve($id)) {
            $_SESSION['success_message'] = 'Mobil berhasil disetujui';
        } else {
            $_SESSION['error_message'] = 'Terjadi kesalahan saat menyetujui mobil';
        }

        header('Location: index.php?page=admin/dashboard');
        exit;
    }

    /**
     * Reject car (admin only)
     */
    public function rejectCar() {
        $this->requireAdmin();
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: index.php?page=admin/dashboard');
            exit;
        }

        if ($this->carModel->reject($id)) {
            $_SESSION['success_message'] = 'Mobil berhasil ditolak';
        } else {
            $_SESSION['error_message'] = 'Terjadi kesalahan saat menolak mobil';
        }

        header('Location: index.php?page=admin/dashboard');
        exit;
    }

    /**
     * Delete single car image
     */
    public function deleteImage() {
        $this->requireSeller();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $imageId = (int)($_POST['image_id'] ?? 0);
            $carId = (int)($_POST['car_id'] ?? 0);
            
            if (!$imageId || !$carId) {
                return $this->jsonResponse(false, 'ID gambar atau mobil tidak valid');
            }
            
            // Verify car ownership
            $car = $this->carModel->getById($carId);
            if (!$car || $car['seller_id'] != $_SESSION['user_id']) {
                return $this->jsonResponse(false, 'Anda tidak memiliki akses untuk menghapus gambar ini');
            }
            
            if ($this->carModel->deleteImage($imageId)) {
                return $this->jsonResponse(true, 'Gambar berhasil dihapus');
            } else {
                return $this->jsonResponse(false, 'Terjadi kesalahan saat menghapus gambar');
            }
        }
        
        return $this->jsonResponse(false, 'Metode request tidak valid');
    }

    /**
     * JSON response helper
     */
    private function jsonResponse($success, $message, $data = null) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'data' => $data
        ]);
        exit;
    }

    /**
     * Require seller role
     */
    private function requireSeller() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller') {
            header('Location: index.php?page=login');
            exit;
        }
    }

    /**
     * Require admin role
     */
    private function requireAdmin() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php?page=login');
            exit;
        }
    }
}
?>

