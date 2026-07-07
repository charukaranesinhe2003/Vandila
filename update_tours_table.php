<?php
require_once __DIR__ . '/config/db.php';

try {
    global $pdo;
    $sql = "ALTER TABLE tours ADD COLUMN default_pickup_location VARCHAR(255) DEFAULT NULL";
    $pdo->exec($sql);
    echo "Successfully updated tours table schema in DB.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
