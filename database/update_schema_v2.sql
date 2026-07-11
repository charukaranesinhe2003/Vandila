-- database/update_schema_v2.sql

-- 1. Create junction table for multiple destinations per tour
CREATE TABLE IF NOT EXISTS tour_destinations_link (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tour_id INT NOT NULL,
    destination_id INT NOT NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
);

-- Note: In a production script we would migrate `destination_id` from `tours` to `tour_destinations_link`.
-- We will handle this in PHP before dropping or ignoring the old column.

-- 2. Add tier to hotel_rooms
ALTER TABLE hotel_rooms 
ADD COLUMN IF NOT EXISTS tier ENUM('premium', 'gold', 'silver', 'standard') DEFAULT 'standard' AFTER room_type;

-- 3. Update tour_hotel_options to link to a destination (so a tour's hotels can be grouped by stop)
ALTER TABLE tour_hotel_options
ADD COLUMN IF NOT EXISTS destination_id INT NULL AFTER tour_id,
ADD CONSTRAINT fk_tour_hotel_options_dest FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL;
