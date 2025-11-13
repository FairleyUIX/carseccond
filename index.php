<?php
/**
 * Main Entry Point
 * KOKOGARAGE - Used Car Buying & Selling Platform
 */

require_once 'config/database.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/CarController.php';
require_once 'controllers/AdminController.php';
require_once 'controllers/OfferController.php';
require_once 'controllers/NewsController.php';

// Initialize controllers
$authController = new AuthController();
$carController = new CarController();
$adminController = new AdminController();
$offerController = new OfferController();
$newsController = new NewsController();

// Get page parameter
$page = $_GET['page'] ?? 'home';

// Route handling
switch ($page) {
    // Authentication
    case 'login':
        $authController->login();
        break;
        
    case 'register':
        $authController->register();
        break;
        
    case 'logout':
        $authController->logout();
        break;
        
    // Car pages
    case 'home':
    case 'cars':
        $carController->index();
        break;
        
    case 'car-detail':
        $carController->show();
        break;
        
    // Seller pages
    case 'seller/dashboard':
        $carController->sellerDashboard();
        break;
        
    case 'seller/add-car':
        $carController->addForm();
        break;
        
    case 'seller/add-car-action':
        $carController->add();
        break;
        
    case 'seller/edit-car':
        $carController->editForm();
        break;
        
    case 'seller/edit-car-action':
        $carController->edit();
        break;
        
    case 'seller/delete-car':
        $carController->delete();
        break;
        
    case 'seller/mark-sold':
        $carController->markSold();
        break;
        
    case 'seller/delete-image':
        $carController->deleteImage();
        break;
        
    case 'seller/offers':
        $offerController->sellerOffers();
        break;
        
    // Admin pages
    case 'admin/dashboard':
        $carController->adminDashboard();
        break;
        
    case 'admin/users':
        $adminController->users();
        break;
        
    case 'admin/cars':
        $adminController->cars();
        break;
        
    case 'admin/offers':
        $adminController->offers();
        break;
        
    case 'admin/approve-car':
        $adminController->approveCar();
        break;
        
    case 'admin/delete-car':
        $adminController->deleteCar();
        break;
        
    case 'admin/delete-user':
        $adminController->deleteUser();
        break;
        
    case 'admin/update-offer-status':
        $adminController->updateOfferStatus();
        break;
        
    // News management routes
    case 'admin/news':
        $newsController->adminNews();
        break;
        
    case 'admin/add-news':
        $newsController->addForm();
        break;
        
    case 'admin/add-news-action':
        $newsController->add();
        break;
        
    case 'admin/edit-news':
        $newsController->editForm();
        break;
        
    case 'admin/edit-news-action':
        $newsController->edit();
        break;
        
    case 'admin/delete-news':
        $newsController->delete();
        break;
        
    // Car approval routes
    case 'car-approve':
        $carController->approveCar();
        break;
        
    case 'car-reject':
        $carController->rejectCar();
        break;
        
    // Buyer pages
    case 'buyer/offers':
        $offerController->buyerOffers();
        break;
        
    // AJAX endpoints
    case 'ajax/make-offer':
        $offerController->makeOffer();
        break;
        
    // Default to home
    default:
        $carController->index();
        break;
}
?>

