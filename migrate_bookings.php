<?php
require_once __DIR__ . '/config/init.php';

try {
    $sql = "
    ALTER TABLE bookings
    ADD COLUMN IF NOT EXISTS quote_id INT DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS adults INT DEFAULT 1,
    ADD COLUMN IF NOT EXISTS children INT DEFAULT 0,
    ADD COLUMN IF NOT EXISTS total_guests INT DEFAULT 1,
    ADD COLUMN IF NOT EXISTS pickup_location VARCHAR(255),
    ADD COLUMN IF NOT EXISTS pickup_time VARCHAR(100),
    ADD COLUMN IF NOT EXISTS emergency_contact VARCHAR(255),
    ADD COLUMN IF NOT EXISTS special_requests TEXT,
    ADD COLUMN IF NOT EXISTS total_price DECIMAL(10,2) DEFAULT 0.00,
    ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;
    ";

    $pdo->exec($sql);
    
    // Add foreign key separately to avoid syntax error if it already exists
    try {
        $pdo->exec("ALTER TABLE bookings ADD FOREIGN KEY (quote_id) REFERENCES quotes(id) ON DELETE SET NULL");
    } catch (PDOException $e) {
        // FK might already exist, ignore
    }

    echo "Migration completed successfully.";
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage();
}
