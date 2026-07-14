<?php
require_once __DIR__ . '/config/init.php';

try {
    $sql = "CREATE TABLE IF NOT EXISTS newsletter_subscribers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        subscribed_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    
    $db = Database::getInstance()->getConnection();
    $db->exec($sql);
    echo "Table 'newsletter_subscribers' created successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
