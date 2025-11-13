<?php
/**
 * Admin Controller
 * KOKOGARAGE - Used Car Buying & Selling Platform
 */

require_once 'models/User.php';
require_once 'models/Car.php';
require_once 'models/Offer.php';

class AdminController {
    private $userModel;
    private $carModel;
    private $offerModel;

    public function __construct() {
        $this->userModel = new User();
        $this->carModel = new Car();
        $this->offerModel = new Offer();
    }

    /**
     * Admin dashboard
     */
    public function dashboard() {
        $this->requireAdmin();
        
        $userStats = $this->userModel->getStats();
        $carStats = $this->carModel->getStats();
        $offerStats = $this->offerModel->getStats();
        
        // Get recent cars
        $recentCars = $this->carModel->getAll(5);
        
        // Get recent offers
        $recentOffers = $this->offerModel->getAll();
        $recentOffers = array_slice($recentOffers, 0, 5);
        
        include 'views/admin/dashboard.php';
    }

    /**
     * Manage users
     */
    public function users() {
        $this->requireAdmin();
        
        $role = $_GET['role'] ?? null;
        $users = $this->userModel->getAll($role);
        
        include 'views/admin/users.php';
    }

    /**
     * Manage cars
     */
    public function cars() {
        $this->requireAdmin();
        
        $cars = $this->carModel->getAll();
        
        include 'views/admin/cars.php';
    }

    /**
     * Manage offers
     */
    public function offers() {
        $this->requireAdmin();
        
        $offers = $this->offerModel->getAll();
        
        include 'views/admin/offers.php';
    }

    /**
     * Approve car
     */
    public function approveCar() {
        $this->requireAdmin();
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: index.php?page=admin/cars');
            exit;
        }

        if ($this->carModel->approve($id)) {
            $_SESSION['success_message'] = 'Mobil berhasil disetujui';
        } else {
            $_SESSION['error_message'] = 'Terjadi kesalahan saat menyetujui mobil';
        }

        header('Location: index.php?page=admin/cars');
        exit;
    }

    /**
     * Delete car (admin)
     */
    public function deleteCar() {
        $this->requireAdmin();
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: index.php?page=admin/cars');
            exit;
        }

        if ($this->carModel->delete($id)) {
            $_SESSION['success_message'] = 'Mobil berhasil dihapus';
        } else {
            $_SESSION['error_message'] = 'Terjadi kesalahan saat menghapus mobil';
        }

        header('Location: index.php?page=admin/cars');
        exit;
    }

    /**
     * Delete user
     */
    public function deleteUser() {
        $this->requireAdmin();
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: index.php?page=admin/users');
            exit;
        }

        // Prevent admin from deleting themselves
        if ($id == $_SESSION['user_id']) {
            $_SESSION['error_message'] = 'Tidak dapat menghapus akun sendiri';
            header('Location: index.php?page=admin/users');
            exit;
        }

        if ($this->userModel->delete($id)) {
            $_SESSION['success_message'] = 'User berhasil dihapus';
        } else {
            $_SESSION['error_message'] = 'Terjadi kesalahan saat menghapus user';
        }

        header('Location: index.php?page=admin/users');
        exit;
    }

    /**
     * Update offer status
     */
    public function updateOfferStatus() {
        $this->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $status = $_POST['status'] ?? '';
            
            if (!$id || !in_array($status, ['pending', 'accepted', 'rejected', 'completed'])) {
                header('Location: index.php?page=admin/offers');
                exit;
            }

            if ($this->offerModel->updateStatus($id, $status)) {
                $_SESSION['success_message'] = 'Status penawaran berhasil diperbarui';
            } else {
                $_SESSION['error_message'] = 'Terjadi kesalahan saat memperbarui status';
            }
        }

        header('Location: index.php?page=admin/offers');
        exit;
    }

    /**
     * Require admin role
     */
    private function requireAdmin() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php');
            exit;
        }
    }
}
?>

