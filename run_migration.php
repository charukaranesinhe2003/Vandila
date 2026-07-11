<?php
require_once __DIR__ . '/config/db.php';

$sqlFile = __DIR__ . '/database/add_tour_map_hotel_system.sql';
if (file_exists($sqlFile)) {
    $sql = file_get_contents($sqlFile);
    try {
        global $pdo;
        $pdo->exec($sql);
        echo "Migration successful.\n";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
} else {
    echo "SQL file not found.\n";
}
