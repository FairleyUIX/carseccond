-- CARSEC Database Schema
-- Used Car Buying & Selling Platform

CREATE DATABASE IF NOT EXISTS carsec_db;
USE carsec_db;

-- Users table (Buyers, Sellers, Admin)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    role ENUM('buyer', 'seller', 'admin') DEFAULT 'buyer',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Cars table
CREATE TABLE cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    year INT NOT NULL,
    price DECIMAL(15,2) NOT NULL,
    description TEXT,
    whatsapp_number VARCHAR(20) NOT NULL,
    is_sold BOOLEAN DEFAULT FALSE,
    is_approved BOOLEAN DEFAULT FALSE,
    -- Installment fields
    installment_available BOOLEAN DEFAULT FALSE,
    installment_amount DECIMAL(15,2) DEFAULT NULL,
    installment_tenor INT DEFAULT NULL,
    installment_monthly DECIMAL(15,2) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Car images table
CREATE TABLE car_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
);

-- Offers/Inquiries table
CREATE TABLE offers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_id INT NOT NULL,
    buyer_id INT NOT NULL,
    message TEXT,
    status ENUM('pending', 'accepted', 'rejected', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert default admin user
-- Password: admin123 (hashed)
INSERT INTO users (username, email, password, full_name, phone, role) VALUES 
('admin', 'admin@carsec.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', '081234567890', 'admin');

-- Insert sample brands data
CREATE TABLE brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    logo VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO brands (name, logo) VALUES 
('BMW', 'bmw-logo.png'),
('Honda', 'honda-logo.png'),
('Toyota', 'toyota-logo.png'),
('Mercedes-Benz', 'mercedes-logo.png'),
('Mazda', 'mazda-logo.png'),
('Volkswagen', 'volkswagen-logo.png'),
('Ford', 'ford-logo.png'),
('Nissan', 'nissan-logo.png'),
('Hyundai', 'hyundai-logo.png'),
('Suzuki', 'suzuki-logo.png');

-- Insert sample seller and cars for testing
INSERT INTO users (username, email, password, full_name, phone, role) VALUES 
('seller1', 'seller1@carsec.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Seller', '081234567891', 'seller'),
('buyer1', 'buyer1@carsec.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Buyer', '081234567892', 'buyer');

-- Insert sample cars
INSERT INTO cars (seller_id, name, brand, year, price, description, whatsapp_number, is_approved) VALUES 
(2, 'Honda Civic Type R', 'Honda', 2020, 450000000, 'Mobil sport dengan performa tinggi, kondisi prima, servis rutin di dealer resmi.', '081234567891', TRUE),
(2, 'Toyota Camry Hybrid', 'Toyota', 2019, 380000000, 'Mobil hybrid yang irit bahan bakar, interior mewah, siap pakai.', '081234567891', TRUE),
(2, 'BMW 320i', 'BMW', 2021, 520000000, 'Mobil premium dengan teknologi canggih, garansi masih berlaku.', '081234567891', TRUE);

-- Insert sample car images
INSERT INTO car_images (car_id, image_path, is_primary) VALUES 
(1, 'uploads/cars/honda-civic-1.jpg', TRUE),
(1, 'uploads/cars/honda-civic-2.jpg', FALSE),
(2, 'uploads/cars/toyota-camry-1.jpg', TRUE),
(3, 'uploads/cars/bmw-320i-1.jpg', TRUE);
