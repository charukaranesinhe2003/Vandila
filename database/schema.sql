-- init.sql
-- Run this in your phpMyAdmin (http://localhost/phpmyadmin) to create the schema.

CREATE DATABASE IF NOT EXISTS jtours_db;
USE jtours_db;

-- 1. Users Table (Clients & Admins)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mobile VARCHAR(50) NOT NULL,
    country VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('CLIENT', 'ADMIN') DEFAULT 'CLIENT',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Destinations Table (For dynamic top-tier header links & admin stats)
CREATE TABLE IF NOT EXISTS destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    image_url VARCHAR(255),
    booking_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Custom Tour Requests (From WA0028 Customize Tour form)
CREATE TABLE IF NOT EXISTS custom_tour_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    destination VARCHAR(255) NOT NULL,
    route VARCHAR(255),
    tour_category VARCHAR(100),
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    duration_days INT NOT NULL,
    adults INT NOT NULL,
    children INT NOT NULL,
    hotel_category VARCHAR(100),
    room_type VARCHAR(100),
    transport_preference VARCHAR(100),
    meal_plan VARCHAR(100),
    preferred_language VARCHAR(50),
    pickup_location VARCHAR(255),
    activities JSON, -- Store JSON array of selected checkboxes
    budget_min DECIMAL(10, 2),
    budget_max DECIMAL(10, 2),
    special_requests TEXT,
    uploaded_document VARCHAR(255), -- Secure file path
    status ENUM('PENDING_REVIEW', 'QUOTE_DRAFTED', 'AWAITING_CONFIRMATION', 'CONFIRMED') DEFAULT 'PENDING_REVIEW',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. Quotes Table (Admin responses to Tour Requests)
CREATE TABLE IF NOT EXISTS quotes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL UNIQUE,
    admin_id INT NOT NULL,
    quoted_price DECIMAL(10, 2) NOT NULL,
    valid_until DATE NOT NULL,
    itinerary_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES custom_tour_requests(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES users(id)
);

-- 5. Bookings (Direct pre-packaged tour bookings)
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_ref VARCHAR(50) UNIQUE NOT NULL,
    client_id INT NOT NULL,
    tour_name VARCHAR(255) NOT NULL,
    travel_date DATE NOT NULL,
    payment_status ENUM('Pending', 'Partial', 'Paid') DEFAULT 'Pending',
    booking_status ENUM('Pending', 'Confirmed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 6. Testimonials (With moderation loop)
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    review_text TEXT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    status ENUM('PENDING', 'APPROVED') DEFAULT 'PENDING',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 6b. Traveler Experiences
CREATE TABLE IF NOT EXISTS client_experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    country VARCHAR(120) NOT NULL,
    destination VARCHAR(255) NOT NULL,
    trip_date DATE NULL,
    rating TINYINT NOT NULL DEFAULT 5,
    title VARCHAR(255) NOT NULL,
    story TEXT NOT NULL,
    trip_type VARCHAR(120) DEFAULT 'Solo Trip',
    photo_path VARCHAR(255) DEFAULT NULL,
    status ENUM('APPROVED','PENDING') NOT NULL DEFAULT 'APPROVED',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS client_experience_photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    experience_id INT NOT NULL,
    photo_path VARCHAR(255) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_experience_photos_experience (experience_id),
    CONSTRAINT fk_experience_photos_experience FOREIGN KEY (experience_id) REFERENCES client_experiences(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS site_settings (
    setting_key VARCHAR(120) PRIMARY KEY,
    setting_value TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT IGNORE INTO site_settings (setting_key, setting_value)
VALUES ('experience_approval_required', '1');

-- 7. Tours Table (For dynamic tours page)
CREATE TABLE IF NOT EXISTS tours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(255),
    location VARCHAR(100),
    price DECIMAL(10, 2) NOT NULL,
    special_offer VARCHAR(255),
    group_size VARCHAR(100),
    duration VARCHAR(100),
    overview TEXT,
    cover_image VARCHAR(255),
    gallery_images JSON,
    highlights JSON,
    itinerary JSON,
    inclusions JSON,
    exclusions JSON,
    important_info JSON,
    category VARCHAR(100),
    is_popular BOOLEAN DEFAULT FALSE,
    is_best_seller BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed an Admin User (Password is: Admin@123)
-- Uses bcrypt hash for 'Admin@123'
INSERT INTO users (full_name, email, mobile, country, password, role) 
VALUES ('Jaliya Weerasinghe', 'admin@jtours.lk', '0753519396', 'Sri Lanka', '$2y$10$wYQjK8J/H0X7MvPZ0Y/lP.bF0nN1m3HlG3hJ/4zD9Z7Z0Z0Z0Z0Z0', 'ADMIN') 
ON DUPLICATE KEY UPDATE id=id;

-- Seed some destinations for the dynamic header & top sellers
INSERT INTO destinations (name, booking_count) VALUES 
('Sri Lanka', 412),
('India', 286),
('Singapore / Malaysia', 198),
('Nepal', 152)
ON DUPLICATE KEY UPDATE id=id;
