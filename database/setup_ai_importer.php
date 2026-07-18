<?php
// database/setup_ai_importer.php
require_once __DIR__ . '/../config/db.php';

try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS ai_import_drafts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            admin_id INT NOT NULL,
            entity_type VARCHAR(100) NOT NULL,
            operation ENUM('create', 'update') NOT NULL,
            target_id INT NULL,
            raw_response LONGTEXT,
            parsed_data JSON,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS ai_import_audits (
            id INT AUTO_INCREMENT PRIMARY KEY,
            admin_id INT NOT NULL,
            entity_type VARCHAR(100) NOT NULL,
            operation ENUM('create', 'update') NOT NULL,
            target_id INT NULL,
            format_detected VARCHAR(100),
            status ENUM('success', 'failed', 'pending') DEFAULT 'pending',
            parsing_result_json LONGTEXT,
            validation_errors_json LONGTEXT,
            changed_fields_json LONGTEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
        );
    ");
    echo "<h3 style='color:green;'>AI Importer tables created successfully!</h3>";
} catch (PDOException $e) {
    echo "<h3 style='color:red;'>Error creating AI Importer tables: " . $e->getMessage() . "</h3>";
}
