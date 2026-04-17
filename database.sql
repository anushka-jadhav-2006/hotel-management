-- =====================================================
-- Royal Stay Hotel Management Database Setup
-- Database Name: royal_stay_hotel
-- Compatible with phpMyAdmin / XAMPP
-- =====================================================

-- Create Database
CREATE DATABASE IF NOT EXISTS royal_stay_hotel;
USE royal_stay_hotel;

-- =====================================================
-- Table 1: users
-- =====================================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- Table 2: bookings
-- =====================================================

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    fullname VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL,
    room_type VARCHAR(100) NOT NULL,
    checkin_date DATE NOT NULL,
    checkout_date DATE NOT NULL,
    guests INT NOT NULL,
    special_request TEXT,
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_user_booking
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

-- =====================================================
-- Table 3: rooms
-- =====================================================

CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_name VARCHAR(150) NOT NULL,
    room_type VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    availability VARCHAR(50) DEFAULT 'Available'
);

-- =====================================================
-- Insert Sample Room Data
-- =====================================================

INSERT INTO rooms (room_name, room_type, price, description, image, availability) VALUES
('Deluxe Room', 'Deluxe', 4500.00, 'Spacious deluxe room with king size bed, AC, WiFi and balcony.', 'deluxe.jpg', 'Available'),

('Standard Room', 'Standard', 2500.00, 'Comfortable standard room with basic facilities and free WiFi.', 'standard.jpg', 'Available'),

('Suite Room', 'Suite', 7500.00, 'Luxury suite room with living area, premium interiors and city view.', 'suite.jpg', 'Available');

-- =====================================================
-- End of File
-- =====================================================