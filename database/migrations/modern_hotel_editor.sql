-- Backward-compatible columns used by the modern hotel editor.
-- Safe to run once on existing installations; the controller also guards older schemas.
ALTER TABLE hotels
    ADD COLUMN address VARCHAR(255) NULL AFTER location_name,
    ADD COLUMN city VARCHAR(120) NULL AFTER address,
    ADD COLUMN country VARCHAR(120) NULL DEFAULT 'Sri Lanka' AFTER city,
    ADD COLUMN gallery_alt_json LONGTEXT NULL AFTER certifications_json,
    ADD COLUMN publication_status ENUM('draft','published','archived') NOT NULL DEFAULT 'draft' AFTER is_active;

ALTER TABLE hotel_rooms
    ADD COLUMN max_occupancy INT NULL AFTER capacity_children,
    ADD COLUMN bed_count INT NOT NULL DEFAULT 1 AFTER max_occupancy,
    ADD COLUMN bed_types VARCHAR(255) NULL AFTER bed_count,
    ADD COLUMN rooms_available INT NOT NULL DEFAULT 1 AFTER bed_types,
    ADD COLUMN sort_order INT NOT NULL DEFAULT 0 AFTER is_active;

CREATE INDEX idx_hotel_rooms_hotel_sort ON hotel_rooms (hotel_id, sort_order);
