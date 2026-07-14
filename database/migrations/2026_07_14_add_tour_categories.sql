-- Central tour categories used by the admin tour editor and public tour filters.
CREATE TABLE IF NOT EXISTS tour_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    icon_class VARCHAR(80) NOT NULL DEFAULT 'fas fa-map-marked-alt',
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_tour_categories_name (name),
    UNIQUE KEY uq_tour_categories_slug (slug),
    KEY idx_tour_categories_public (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- The application performs these ALTER statements idempotently at runtime and
-- backfills category_id from the existing tours.category values.
ALTER TABLE tours ADD COLUMN IF NOT EXISTS category_id INT UNSIGNED NULL AFTER category;
ALTER TABLE tours ADD INDEX IF NOT EXISTS idx_tours_category_id (category_id);

INSERT IGNORE INTO tour_categories (name, slug, icon_class, sort_order) VALUES
('Adventure', 'adventure', 'fas fa-mountain', 10),
('Wildlife', 'wildlife', 'fas fa-paw', 20),
('Culture', 'culture', 'fas fa-landmark', 30),
('Luxury', 'luxury', 'fas fa-gem', 40),
('Family', 'family', 'fas fa-users', 50),
('Beach', 'beach', 'fas fa-umbrella-beach', 60);

UPDATE tours t
INNER JOIN tour_categories c
    ON LOWER(TRIM(t.category)) COLLATE utf8mb4_unicode_ci = LOWER(c.name)
SET t.category_id = c.id
WHERE t.category_id IS NULL;

ALTER TABLE tours
    ADD CONSTRAINT fk_tours_category
    FOREIGN KEY (category_id) REFERENCES tour_categories(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;
