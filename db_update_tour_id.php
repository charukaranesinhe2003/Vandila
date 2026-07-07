<?php
require_once __DIR__ . '/config/init.php';
try {
    $pdo->exec("ALTER TABLE bookings ADD COLUMN tour_id INT NULL DEFAULT NULL AFTER quote_id");
    $pdo->exec("ALTER TABLE bookings ADD CONSTRAINT fk_bookings_tours FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE SET NULL");
    echo "Successfully added tour_id to bookings table.";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Column tour_id already exists.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
