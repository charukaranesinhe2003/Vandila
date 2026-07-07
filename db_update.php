<?php
require_once __DIR__ . '/config/db.php';

try {
    global $pdo;
    $sql = "ALTER TABLE bookings MODIFY COLUMN booking_status ENUM('Pending', 'Confirmed', 'Cancelled', 'Draft') DEFAULT 'Pending'";
    $pdo->exec($sql);
    echo "Successfully updated booking_status ENUM in DB.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
