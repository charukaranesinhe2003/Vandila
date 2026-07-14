-- Additive migration for the public Traveler Experiences redesign.
-- The runtime DAL applies the same changes idempotently for existing installations.
ALTER TABLE client_experiences
    MODIFY status ENUM('PENDING','APPROVED','REJECTED','FEATURED','ARCHIVED') NOT NULL DEFAULT 'PENDING',
    ADD COLUMN IF NOT EXISTS slug VARCHAR(190) NULL AFTER id,
    ADD COLUMN IF NOT EXISTS phone VARCHAR(50) NULL AFTER email,
    ADD COLUMN IF NOT EXISTS highlight VARCHAR(500) NULL AFTER story,
    ADD COLUMN IF NOT EXISTS is_featured TINYINT(1) NOT NULL DEFAULT 0 AFTER status,
    ADD COLUMN IF NOT EXISTS moderation_note TEXT NULL AFTER is_featured,
    ADD COLUMN IF NOT EXISTS consent_given TINYINT(1) NOT NULL DEFAULT 0 AFTER moderation_note,
    ADD COLUMN IF NOT EXISTS privacy_consent TINYINT(1) NOT NULL DEFAULT 0 AFTER consent_given,
    ADD COLUMN IF NOT EXISTS ip_hash CHAR(64) NULL AFTER privacy_consent,
    ADD COLUMN IF NOT EXISTS approved_at DATETIME NULL AFTER ip_hash,
    ADD COLUMN IF NOT EXISTS published_at DATETIME NULL AFTER approved_at,
    ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at;

ALTER TABLE client_experience_photos
    ADD COLUMN IF NOT EXISTS alt_text VARCHAR(255) NULL AFTER photo_path,
    ADD COLUMN IF NOT EXISTS is_cover TINYINT(1) NOT NULL DEFAULT 0 AFTER sort_order;

CREATE INDEX IF NOT EXISTS idx_experience_public ON client_experiences (status, is_featured, created_at);
CREATE INDEX IF NOT EXISTS idx_experience_destination ON client_experiences (destination);
CREATE INDEX IF NOT EXISTS idx_experience_rating ON client_experiences (rating);
CREATE INDEX IF NOT EXISTS idx_experience_slug ON client_experiences (slug);
