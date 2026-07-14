<?php
require_once __DIR__ . '/config/db.php';

try {
    $sql = "
        ALTER TABLE places 
        ADD COLUMN place_label VARCHAR(120) NULL AFTER type,
        ADD COLUMN highlight_label VARCHAR(120) NULL AFTER estimated_duration,
        ADD COLUMN activities LONGTEXT NULL AFTER gallery_images;
    ";
    $pdo->exec($sql);
    echo "Columns added successfully.\n";
} catch (PDOException $e) {
    echo "Error adding columns (might already exist): " . $e->getMessage() . "\n";
}

try {
    $sql = "
        UPDATE places 
        SET place_label = 'City Stop', 
            highlight_label = 'Scenic Intro', 
            activities = '[\"Meet your guide\", \"City orientation\", \"Scenic coastal drive\"]'
        WHERE name LIKE 'Colombo%';
        
        UPDATE places 
        SET place_label = 'Historic Fort', 
            highlight_label = 'Sunset Views', 
            activities = '[\"Walk the ramparts\", \"Visit Dutch Hospital\", \"Lighthouse tour\"]'
        WHERE name LIKE 'Galle Fort%';
    ";
    $pdo->exec($sql);
    echo "Data seeded successfully.\n";
} catch (PDOException $e) {
    echo "Error seeding: " . $e->getMessage() . "\n";
}
