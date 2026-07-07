<?php
require_once __DIR__ . '/config/db.php';

try {
    $schema = file_get_contents(__DIR__ . '/database/schema.sql');
    $pdo->exec($schema);
    echo "Schema updated successfully.\n";
    
    $seed = file_get_contents(__DIR__ . '/database/seed_tours.sql');
    $pdo->exec($seed);
    echo "Tours seeded successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
