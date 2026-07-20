-- Vandila Banner Studio v2. This is additive: the legacy page_banners table is retained.
CREATE TABLE IF NOT EXISTS page_banner_configs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_key VARCHAR(80) NOT NULL,
    entity_type VARCHAR(40) DEFAULT NULL,
    entity_id INT DEFAULT NULL,
    entity_key VARCHAR(100) NOT NULL DEFAULT 'global',
    status ENUM('DRAFT','PUBLISHED') NOT NULL DEFAULT 'DRAFT',
    draft_json LONGTEXT DEFAULT NULL,
    published_json LONGTEXT DEFAULT NULL,
    draft_version INT NOT NULL DEFAULT 0,
    published_version INT NOT NULL DEFAULT 0,
    created_by INT DEFAULT NULL,
    updated_by INT DEFAULT NULL,
    published_by INT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    published_at DATETIME DEFAULT NULL,
    UNIQUE KEY uq_banner_target (page_key, entity_key),
    INDEX idx_banner_page (page_key),
    INDEX idx_banner_entity (entity_type, entity_id),
    INDEX idx_banner_status (status),
    INDEX idx_banner_updated (updated_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS page_banner_revisions (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    banner_config_id INT NOT NULL,
    revision_number INT NOT NULL,
    action VARCHAR(40) NOT NULL,
    config_json LONGTEXT NOT NULL,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_banner_revision (banner_config_id, revision_number),
    INDEX idx_banner_revision_created (created_at),
    CONSTRAINT fk_banner_revision_config FOREIGN KEY (banner_config_id)
        REFERENCES page_banner_configs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
