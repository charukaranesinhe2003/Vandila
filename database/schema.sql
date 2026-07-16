-- init.sql
-- Run this in your phpMyAdmin (http://localhost/phpmyadmin) to create the schema.

CREATE DATABASE IF NOT EXISTS vandila_tours_db;
USE vandila_tours_db;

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
    slug VARCHAR(180) DEFAULT NULL,
    name VARCHAR(255) NOT NULL,
    header_text VARCHAR(255),
    description TEXT,
    region VARCHAR(160) DEFAULT NULL,
    category VARCHAR(120) DEFAULT NULL,
    best_for VARCHAR(255) DEFAULT NULL,
    image_url VARCHAR(255),
    hero_image VARCHAR(255) DEFAULT NULL,
    banner_image VARCHAR(255) DEFAULT NULL,
    quote_text TEXT DEFAULT NULL,
    quote_credit VARCHAR(255) DEFAULT NULL,
    quote_image VARCHAR(255) DEFAULT NULL,
    spotlight_title VARCHAR(255) DEFAULT NULL,
    spotlight_description TEXT DEFAULT NULL,
    stat_one_value VARCHAR(80) DEFAULT NULL,
    stat_one_label VARCHAR(120) DEFAULT NULL,
    stat_two_value VARCHAR(80) DEFAULT NULL,
    stat_two_label VARCHAR(120) DEFAULT NULL,
    stat_three_value VARCHAR(80) DEFAULT NULL,
    stat_three_label VARCHAR(120) DEFAULT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    booking_count INT DEFAULT 0,
    selected_tours JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY idx_destinations_slug (slug)
);

CREATE TABLE IF NOT EXISTS destination_photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    destination_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    description TEXT,
    image_path VARCHAR(255) NOT NULL,
    aspect_ratio DECIMAL(5,2) NOT NULL DEFAULT 1.00,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_destination_photos_destination (destination_id),
    CONSTRAINT fk_destination_photos_destination FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS destination_tours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    destination_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(120) NOT NULL,
    duration VARCHAR(80) NOT NULL,
    route VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price_label VARCHAR(120) NOT NULL,
    cover_image VARCHAR(255) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_destination_tours_destination (destination_id),
    CONSTRAINT fk_destination_tours_destination FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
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
    activities JSON,
    budget_min DECIMAL(10, 2),
    budget_max DECIMAL(10, 2),
    special_requests TEXT,
    uploaded_document VARCHAR(255),
    status ENUM('PENDING_REVIEW', 'QUOTE_DRAFTED', 'AWAITING_CONFIRMATION', 'CONFIRMED') DEFAULT 'PENDING_REVIEW',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. Quotes Table (Admin responses to Tour Requests)
CREATE TABLE IF NOT EXISTS quotes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    client_id INT NOT NULL,
    status ENUM('DRAFT', 'PENDING_CLIENT_APPROVAL', 'ACCEPTED', 'REJECTED', 'EXPIRED') DEFAULT 'DRAFT',
    total_amount DECIMAL(10, 2) DEFAULT 0.00,
    valid_until DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES custom_tour_requests(id) ON DELETE CASCADE,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 7. Tours Table (For dynamic tours page)
CREATE TABLE IF NOT EXISTS tours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(255),
    location VARCHAR(100),
    price DECIMAL(10, 2) NOT NULL,
    child_price DECIMAL(10, 2) NULL DEFAULT NULL,
    child_price_same_as_adult TINYINT(1) DEFAULT 1,
    special_offer VARCHAR(255),
    group_size VARCHAR(100),
    start_end_location VARCHAR(255) DEFAULT NULL,
    transport VARCHAR(255) DEFAULT NULL,
    best_time_to_visit VARCHAR(255) DEFAULT NULL,
    duration VARCHAR(100),
    nights VARCHAR(80) DEFAULT NULL,
    overview TEXT,
    cover_image VARCHAR(255),
    gallery_images JSON,
    highlights JSON,
    itinerary JSON,
    inclusions JSON,
    exclusions JSON,
    important_info JSON,
    feature_points JSON DEFAULT NULL,
    reviews_json JSON DEFAULT NULL,
    legal_notes JSON DEFAULT NULL,
    category VARCHAR(100),
    tour_type VARCHAR(120) DEFAULT NULL,
    badge_label VARCHAR(80) DEFAULT NULL,
    is_popular BOOLEAN DEFAULT FALSE,
    is_best_seller BOOLEAN DEFAULT FALSE,
    default_pickup_location VARCHAR(255) DEFAULT NULL,
    fixed_dates JSON DEFAULT NULL,
    whatsapp_number VARCHAR(50) DEFAULT NULL,
    wechat_id VARCHAR(100) DEFAULT NULL,
    whatsapp_qr VARCHAR(255) DEFAULT NULL,
    wechat_qr VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Bookings (Direct pre-packaged tour bookings)
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_ref VARCHAR(50) UNIQUE NOT NULL,
    client_id INT NOT NULL,
    quote_id INT DEFAULT NULL,
    tour_id INT DEFAULT NULL,
    tour_name VARCHAR(255) NOT NULL,
    travel_date DATE NOT NULL,
    adults INT DEFAULT 1,
    children INT DEFAULT 0,
    total_guests INT DEFAULT 1,
    pickup_location VARCHAR(255),
    pickup_time VARCHAR(100),
    emergency_contact VARCHAR(255),
    special_requests TEXT,
    total_price DECIMAL(10,2) DEFAULT 0.00,
    payment_status ENUM('Pending', 'Partial', 'Paid') DEFAULT 'Pending',
    booking_status ENUM('Draft', 'Pending', 'Confirmed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (quote_id) REFERENCES quotes(id) ON DELETE SET NULL,
    FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE SET NULL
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


-- Seed an Admin User
INSERT INTO users (full_name, email, mobile, country, password, role) 
VALUES ('Jaliya Weerasinghe', 'admin@jtours.lk', '0753519396', 'Sri Lanka', '$2y$10$wYQjK8J/H0X7MvPZ0Y/lP.bF0nN1m3HlG3hJ/4zD9Z7Z0Z0Z0Z0Z0', 'ADMIN') 
ON DUPLICATE KEY UPDATE id=id;

-- Seed some destinations
INSERT INTO destinations (name, booking_count) VALUES 
('Sri Lanka', 412),
('India', 286),
('Singapore / Malaysia', 198),
('Nepal', 152)
ON DUPLICATE KEY UPDATE id=id;

-- 8. Quote System Tables
CREATE TABLE IF NOT EXISTS quote_line_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quote_id INT NOT NULL,
    description VARCHAR(255) NOT NULL,
    unit_cost DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    FOREIGN KEY (quote_id) REFERENCES quotes(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS quote_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS quote_template_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    template_id INT NOT NULL,
    description VARCHAR(255) NOT NULL,
    default_cost DECIMAL(10, 2) NOT NULL,
    default_quantity INT NOT NULL DEFAULT 1,
    FOREIGN KEY (template_id) REFERENCES quote_templates(id) ON DELETE CASCADE
);

-- 9. Wishlists and Reviews (from TourDAL)
CREATE TABLE IF NOT EXISTS wishlists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tour_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_tour (user_id, tour_id)
);

CREATE TABLE IF NOT EXISTS tour_reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tour_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK(rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_tour_review (user_id, tour_id)
);

-- 10. Feedbacks (from FeedbackDAL)
CREATE TABLE IF NOT EXISTS feedbacks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 11. Notifications (from init.php)
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_type ENUM('ADMIN', 'CLIENT') NOT NULL DEFAULT 'CLIENT',
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    link VARCHAR(255) DEFAULT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 12. Places Table (from migrate_places)
CREATE TABLE IF NOT EXISTS places (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    type VARCHAR(50) DEFAULT 'visit',
    place_label VARCHAR(120) NULL,
    destination_id INT NULL,
    short_description TEXT,
    full_description TEXT,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    estimated_duration VARCHAR(100),
    highlight_label VARCHAR(120) NULL,
    main_image VARCHAR(255),
    gallery_images TEXT,
    activities LONGTEXT NULL,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 13. Additional Tables
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    subscribed_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tour_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    icon_class VARCHAR(80) NOT NULL DEFAULT 'fa-map-marked-alt',
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_tour_categories_name (name),
    UNIQUE KEY uq_tour_categories_slug (slug),
    KEY idx_tour_categories_public (is_active, sort_order)
);
