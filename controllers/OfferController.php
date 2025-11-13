<?php
/**
 * Offer Controller
 * KOKOGARAGE - Used Car Buying & Selling Platform
 */

require_once 'models/Offer.php';
require_once 'models/Car.php';
require_once 'utils/phone_utils.php';

class OfferController {
    private $offerModel;
    private $carModel;

    public function __construct() {
        $this->offerModel = new Offer();
        $this->carModel = new Car();
    }

    /**
     * Make offer
     */
    public function makeOffer() {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            return $this->jsonResponse(false, 'Silakan login terlebih dahulu');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $carId = (int)($_POST['car_id'] ?? 0);
            $message = trim($_POST['message'] ?? '');

            if (!$carId) {
                return $this->jsonResponse(false, 'ID mobil tidak valid');
            }

            // Get car details
            $car = $this->carModel->getById($carId);
            
            if (!$car) {
                return $this->jsonResponse(false, 'Mobil tidak ditemukan');
            }

            // Create offer
            $this->offerModel->car_id = $carId;
            $this->offerModel->buyer_id = $_SESSION['user_id'];
            $this->offerModel->message = $message;

            if ($this->offerModel->create()) {
                // Redirect to WhatsApp
                $whatsappUrl = $this->generateWhatsAppUrl($car);
                return $this->jsonResponse(true, 'Penawaran berhasil dibuat', [
                    'whatsapp_url' => $whatsappUrl
                ]);
            } else {
                return $this->jsonResponse(false, 'Terjadi kesalahan saat membuat penawaran');
            }
        }

        return $this->jsonResponse(false, 'Metode request tidak valid');
    }

    /**
     * Buyer offers history
     */
    public function buyerOffers() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
            header('Location: index.php');
            exit;
        }

        $offers = $this->offerModel->getByBuyerId($_SESSION['user_id']);
        
        include 'views/buyer/offers.php';
    }

    /**
     * Seller offers management
     */
    public function sellerOffers() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller') {
            header('Location: index.php');
            exit;
        }

        // Get seller's cars
        $cars = $this->carModel->getBySeller($_SESSION['user_id']);
        $carIds = array_column($cars, 'id');
        
        $offers = [];
        if (!empty($carIds)) {
            foreach ($carIds as $carId) {
                $carOffers = $this->offerModel->getByCarId($carId);
                $offers = array_merge($offers, $carOffers);
            }
        }
        
        include 'views/seller/offers.php';
    }

    /**
     * Generate WhatsApp URL
     */
    private function generateWhatsAppUrl($car) {
        $message = "Halo, saya tertarik dengan mobil {$car['name']} ({$car['brand']} {$car['year']}) dengan harga Rp " . number_format($car['price'], 0, ',', '.') . " di KOKOGARAGE.";
        return generateWhatsAppLink($car['whatsapp_number'], $message);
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
}
?>

