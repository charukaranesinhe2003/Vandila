-- Additive support for traceable hotel contracts and production tour seed metadata.
-- This migration does not remove or rewrite existing records.

ALTER TABLE destinations
    ADD COLUMN IF NOT EXISTS district VARCHAR(120) NULL AFTER region,
    ADD COLUMN IF NOT EXISTS province VARCHAR(120) NULL AFTER district,
    ADD COLUMN IF NOT EXISTS latitude DECIMAL(10,8) NULL AFTER province,
    ADD COLUMN IF NOT EXISTS longitude DECIMAL(11,8) NULL AFTER latitude,
    ADD COLUMN IF NOT EXISTS best_season VARCHAR(255) NULL AFTER best_for,
    ADD COLUMN IF NOT EXISTS traveler_types VARCHAR(255) NULL AFTER best_season,
    ADD COLUMN IF NOT EXISTS accessibility_notes TEXT NULL AFTER traveler_types,
    ADD COLUMN IF NOT EXISTS environmental_notes TEXT NULL AFTER accessibility_notes,
    ADD COLUMN IF NOT EXISTS seo_title VARCHAR(255) NULL AFTER environmental_notes,
    ADD COLUMN IF NOT EXISTS seo_description VARCHAR(500) NULL AFTER seo_title,
    ADD COLUMN IF NOT EXISTS seo_keywords VARCHAR(500) NULL AFTER seo_description,
    ADD COLUMN IF NOT EXISTS verification_status ENUM('pending','internet_verified','pdf_verified') NOT NULL DEFAULT 'pending' AFTER seo_keywords,
    ADD COLUMN IF NOT EXISTS source_url VARCHAR(500) NULL AFTER verification_status,
    ADD COLUMN IF NOT EXISTS seed_key VARCHAR(190) NULL AFTER source_url,
    ADD UNIQUE KEY IF NOT EXISTS uq_destinations_seed_key (seed_key);

ALTER TABLE places
    ADD COLUMN IF NOT EXISTS seed_key VARCHAR(190) NULL AFTER updated_at,
    ADD UNIQUE KEY IF NOT EXISTS uq_places_seed_key (seed_key);

ALTER TABLE tour_places
    MODIFY COLUMN place_type ENUM('visit','activity','viewpoint','temple','beach','wildlife','cultural','food','hotel','other') DEFAULT 'visit',
    ADD COLUMN IF NOT EXISTS nights INT NOT NULL DEFAULT 1 AFTER day_number;

ALTER TABLE tours
    ADD COLUMN IF NOT EXISTS slug VARCHAR(190) NULL AFTER id,
    ADD COLUMN IF NOT EXISTS currency CHAR(3) NOT NULL DEFAULT 'LKR' AFTER price,
    ADD COLUMN IF NOT EXISTS pricing_status ENUM('confirmed','estimated_inactive','quote_required') NOT NULL DEFAULT 'confirmed' AFTER currency,
    ADD COLUMN IF NOT EXISTS publication_status ENUM('draft','published','archived') NOT NULL DEFAULT 'published' AFTER badge_label,
    ADD COLUMN IF NOT EXISTS seo_title VARCHAR(255) NULL AFTER publication_status,
    ADD COLUMN IF NOT EXISTS seo_description VARCHAR(500) NULL AFTER seo_title,
    ADD COLUMN IF NOT EXISTS seo_keywords VARCHAR(500) NULL AFTER seo_description,
    ADD COLUMN IF NOT EXISTS seed_key VARCHAR(190) NULL AFTER seo_keywords,
    ADD COLUMN IF NOT EXISTS seeded_at DATETIME NULL AFTER seed_key,
    ADD UNIQUE KEY IF NOT EXISTS uq_tours_slug (slug),
    ADD UNIQUE KEY IF NOT EXISTS uq_tours_seed_key (seed_key);

ALTER TABLE hotels
    ADD COLUMN IF NOT EXISTS address VARCHAR(255) NULL AFTER location_name,
    ADD COLUMN IF NOT EXISTS city VARCHAR(120) NULL AFTER address,
    ADD COLUMN IF NOT EXISTS district VARCHAR(120) NULL AFTER city,
    ADD COLUMN IF NOT EXISTS province VARCHAR(120) NULL AFTER district,
    ADD COLUMN IF NOT EXISTS country VARCHAR(120) NULL DEFAULT 'Sri Lanka' AFTER province,
    ADD COLUMN IF NOT EXISTS gallery_alt_json LONGTEXT NULL AFTER certifications_json,
    ADD COLUMN IF NOT EXISTS publication_status ENUM('draft','published','archived') NOT NULL DEFAULT 'draft' AFTER is_active,
    ADD COLUMN IF NOT EXISTS verification_status ENUM('pending','pdf_verified','internet_verified','pdf_and_internet_verified') NOT NULL DEFAULT 'pending' AFTER publication_status,
    ADD COLUMN IF NOT EXISTS seed_key VARCHAR(190) NULL AFTER verification_status,
    ADD UNIQUE KEY IF NOT EXISTS uq_hotels_seed_key (seed_key);

ALTER TABLE hotel_rooms
    ADD COLUMN IF NOT EXISTS max_occupancy INT NULL AFTER capacity_children,
    ADD COLUMN IF NOT EXISTS bed_count INT NOT NULL DEFAULT 1 AFTER max_occupancy,
    ADD COLUMN IF NOT EXISTS bed_types VARCHAR(255) NULL AFTER bed_count,
    ADD COLUMN IF NOT EXISTS rooms_available INT NULL AFTER bed_types,
    ADD COLUMN IF NOT EXISTS sort_order INT NOT NULL DEFAULT 0 AFTER is_active,
    ADD COLUMN IF NOT EXISTS source_status ENUM('pdf_verified','internet_verified','generated_pending') NOT NULL DEFAULT 'generated_pending' AFTER sort_order,
    ADD COLUMN IF NOT EXISTS seed_key VARCHAR(190) NULL AFTER source_status,
    ADD UNIQUE KEY IF NOT EXISTS uq_hotel_rooms_seed_key (seed_key);

CREATE TABLE IF NOT EXISTS seed_import_batches (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    batch_key VARCHAR(190) NOT NULL,
    started_at DATETIME NOT NULL,
    completed_at DATETIME NULL,
    status ENUM('running','completed','failed','rolled_back') NOT NULL DEFAULT 'running',
    source_directory VARCHAR(255) NOT NULL,
    summary_json LONGTEXT NULL,
    error_message TEXT NULL,
    UNIQUE KEY uq_seed_import_batches_key (batch_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS source_documents (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    document_key VARCHAR(80) NOT NULL,
    filename VARCHAR(255) NOT NULL,
    relative_path VARCHAR(500) NOT NULL,
    file_size_bytes BIGINT UNSIGNED NOT NULL,
    page_count INT UNSIGNED NOT NULL,
    content_sha256 CHAR(64) NOT NULL,
    normalized_text_sha256 CHAR(64) NULL,
    document_date DATE NULL,
    validity_start DATE NULL,
    validity_end DATE NULL,
    extraction_method VARCHAR(120) NOT NULL,
    processing_status ENUM('Successfully processed','Partially processed','Duplicate','Unsupported','Failed') NOT NULL,
    verification_status ENUM('pending','visually_verified','manual_review') NOT NULL DEFAULT 'pending',
    extraction_notes TEXT NULL,
    imported_at DATETIME NOT NULL,
    import_batch_id BIGINT UNSIGNED NULL,
    UNIQUE KEY uq_source_documents_key (document_key),
    UNIQUE KEY uq_source_documents_hash (content_sha256),
    CONSTRAINT fk_source_documents_batch FOREIGN KEY (import_batch_id) REFERENCES seed_import_batches(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS hotel_offers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    offer_key VARCHAR(190) NOT NULL,
    hotel_id INT NOT NULL,
    source_document_id BIGINT UNSIGNED NOT NULL,
    offer_name VARCHAR(255) NOT NULL,
    offer_code VARCHAR(120) NULL,
    market VARCHAR(160) NULL,
    validity_start DATE NOT NULL,
    validity_end DATE NOT NULL,
    currency CHAR(3) NOT NULL,
    meal_basis VARCHAR(100) NULL,
    tax_status VARCHAR(255) NULL,
    commission_status VARCHAR(120) NULL,
    payment_conditions TEXT NULL,
    cancellation_policy TEXT NULL,
    child_policy TEXT NULL,
    restrictions_text TEXT NULL,
    original_rate_wording LONGTEXT NULL,
    verification_status ENUM('pdf_verified','pending_review','conflict') NOT NULL DEFAULT 'pdf_verified',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_hotel_offers_key (offer_key),
    KEY idx_hotel_offers_hotel_dates (hotel_id, validity_start, validity_end),
    CONSTRAINT fk_hotel_offers_hotel FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE,
    CONSTRAINT fk_hotel_offers_document FOREIGN KEY (source_document_id) REFERENCES source_documents(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS hotel_offer_rates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rate_key VARCHAR(190) NOT NULL,
    hotel_offer_id BIGINT UNSIGNED NOT NULL,
    hotel_room_id INT NOT NULL,
    source_page INT UNSIGNED NOT NULL,
    season_start DATE NOT NULL,
    season_end DATE NOT NULL,
    occupancy_basis ENUM('single','double','triple','quad','per_room','per_person','other') NOT NULL,
    meal_plan VARCHAR(100) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    currency CHAR(3) NOT NULL,
    rate_basis VARCHAR(120) NOT NULL,
    taxes_included TINYINT(1) NULL,
    raw_source_text TEXT NOT NULL,
    verification_status ENUM('pdf_verified','pending_review','conflict') NOT NULL DEFAULT 'pdf_verified',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    UNIQUE KEY uq_hotel_offer_rates_key (rate_key),
    KEY idx_hotel_offer_rates_dates (season_start, season_end),
    CONSTRAINT fk_hotel_offer_rates_offer FOREIGN KEY (hotel_offer_id) REFERENCES hotel_offers(id) ON DELETE CASCADE,
    CONSTRAINT fk_hotel_offer_rates_room FOREIGN KEY (hotel_room_id) REFERENCES hotel_rooms(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS hotel_offer_supplements (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    supplement_key VARCHAR(190) NOT NULL,
    hotel_offer_id BIGINT UNSIGNED NOT NULL,
    source_page INT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    amount DECIMAL(12,2) NULL,
    currency CHAR(3) NULL,
    charge_basis VARCHAR(120) NULL,
    applicable_start DATE NULL,
    applicable_end DATE NULL,
    child_rule VARCHAR(255) NULL,
    raw_source_text TEXT NOT NULL,
    verification_status ENUM('pdf_verified','pending_review','conflict') NOT NULL DEFAULT 'pdf_verified',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    UNIQUE KEY uq_hotel_offer_supplements_key (supplement_key),
    CONSTRAINT fk_hotel_offer_supplements_offer FOREIGN KEY (hotel_offer_id) REFERENCES hotel_offers(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE tour_hotel_options
    ADD COLUMN IF NOT EXISTS nights INT NOT NULL DEFAULT 1 AFTER day_number,
    ADD COLUMN IF NOT EXISTS meal_plan VARCHAR(100) NULL AFTER nights,
    ADD COLUMN IF NOT EXISTS hotel_offer_rate_id BIGINT UNSIGNED NULL AFTER meal_plan,
    ADD COLUMN IF NOT EXISTS contract_rate DECIMAL(12,2) NULL AFTER hotel_offer_rate_id,
    ADD COLUMN IF NOT EXISTS contract_currency CHAR(3) NULL AFTER contract_rate,
    ADD COLUMN IF NOT EXISTS validity_start DATE NULL AFTER contract_currency,
    ADD COLUMN IF NOT EXISTS validity_end DATE NULL AFTER validity_start,
    ADD COLUMN IF NOT EXISTS seed_key VARCHAR(190) NULL AFTER validity_end,
    ADD UNIQUE KEY IF NOT EXISTS uq_tour_hotel_options_seed_key (seed_key),
    ADD CONSTRAINT fk_tour_hotel_options_offer_rate FOREIGN KEY (hotel_offer_rate_id) REFERENCES hotel_offer_rates(id) ON DELETE SET NULL;

CREATE TABLE IF NOT EXISTS seeded_entities (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    seed_namespace VARCHAR(100) NOT NULL,
    entity_type VARCHAR(100) NOT NULL,
    entity_key VARCHAR(190) NOT NULL,
    table_name VARCHAR(100) NOT NULL,
    record_id BIGINT UNSIGNED NOT NULL,
    import_batch_id BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_seeded_entities_identity (seed_namespace, entity_type, entity_key),
    CONSTRAINT fk_seeded_entities_batch FOREIGN KEY (import_batch_id) REFERENCES seed_import_batches(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
