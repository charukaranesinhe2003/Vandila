<?php
require_once __DIR__ . '/config/init.php';

try {
    // 1. Alter tours table
    $pdo->exec("ALTER TABLE tours ADD COLUMN child_price DECIMAL(10,2) NULL DEFAULT NULL AFTER price");
    $pdo->exec("ALTER TABLE tours ADD COLUMN child_price_same_as_adult TINYINT(1) DEFAULT 1 AFTER child_price");
    
    // 2. Alter bookings table ENUM for booking_status
    // In MySQL, you can redefine the ENUM values.
    $pdo->exec("ALTER TABLE bookings MODIFY COLUMN booking_status ENUM('Draft', 'Pending', 'Confirmed', 'Cancelled') DEFAULT 'Draft'");
    
    echo json_encode(["status" => "success", "message" => "Database upgraded successfully"]);
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        // If columns already exist, we just attempt the ENUM change
        try {
            $pdo->exec("ALTER TABLE bookings MODIFY COLUMN booking_status ENUM('Draft', 'Pending', 'Confirmed', 'Cancelled') DEFAULT 'Draft'");
            echo json_encode(["status" => "success", "message" => "ENUM updated. Columns already existed."]);
        } catch (PDOException $e2) {
             echo json_encode(["status" => "error", "message" => $e2->getMessage()]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}
