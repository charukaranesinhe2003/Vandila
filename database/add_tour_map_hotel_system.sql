-- database/add_tour_map_hotel_system.sql

CREATE TABLE IF NOT EXISTS tour_destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tour_id INT NOT NULL,
    destination_id INT NOT NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tour_places (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tour_id INT NOT NULL,
    destination_id INT NULL,
    place_name VARCHAR(255) NOT NULL,
    place_type ENUM('visit', 'activity', 'viewpoint', 'temple', 'beach', 'wildlife', 'cultural', 'food', 'other') DEFAULT 'visit',
    short_description TEXT,
    full_description TEXT,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    day_number INT DEFAULT 1,
    sort_order INT DEFAULT 0,
    estimated_duration VARCHAR(100),
    main_image VARCHAR(255),
    gallery_images JSON,
    activities JSON,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS hotels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    type ENUM('hotel', 'villa', 'lodge', 'resort', 'restaurant', 'guesthouse', 'other') DEFAULT 'hotel',
    tier ENUM('premium', 'gold', 'silver') DEFAULT 'gold',
    location_name VARCHAR(255),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    short_description TEXT,
    full_description TEXT,
    website_url VARCHAR(255),
    contact_email VARCHAR(255),
    contact_phone VARCHAR(50),
    main_image VARCHAR(255),
    gallery_images JSON,
    amenities JSON,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS hotel_rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_id INT NOT NULL,
    room_name VARCHAR(255) NOT NULL,
    room_type VARCHAR(100),
    short_description TEXT,
    full_description TEXT,
    capacity_adults INT DEFAULT 2,
    capacity_children INT DEFAULT 0,
    price_per_night DECIMAL(10, 2),
    currency VARCHAR(10) DEFAULT 'USD',
    main_image VARCHAR(255),
    gallery_images JSON,
    amenities JSON,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tour_hotel_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tour_id INT NOT NULL,
    hotel_id INT NOT NULL,
    day_number INT NULL,
    option_label VARCHAR(255),
    tier ENUM('premium', 'gold', 'silver', 'custom') DEFAULT 'gold',
    sort_order INT DEFAULT 0,
    is_default BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE
);
