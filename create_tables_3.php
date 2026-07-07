<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/init.php';

global $pdo;
if (!$pdo) {
    die("No PDO connection.");
}

$sql = "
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
";

try {
    $pdo->exec($sql);
    echo "Tables created successfully!\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
