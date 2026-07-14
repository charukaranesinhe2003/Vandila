<?php
// migrate_places2.php
require_once __DIR__ . '/config/db.php';

try {
    
    // 1. Create places table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS places (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            type VARCHAR(50) DEFAULT 'visit',
            destination_id INT NULL,
            short_description TEXT,
            full_description TEXT,
            latitude DECIMAL(10, 8),
            longitude DECIMAL(11, 8),
            estimated_duration VARCHAR(100),
            main_image VARCHAR(255),
            gallery_images TEXT,
            is_active BOOLEAN DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "Created places table.\n";

    // 2. Check if tour_places has place_id, if not add it
    $result = $pdo->query("SHOW COLUMNS FROM tour_places")->fetchAll(PDO::FETCH_ASSOC);
    $hasPlaceId = false;
    foreach ($result as $col) {
        if ($col['Field'] === 'place_id') $hasPlaceId = true;
    }
    
    if (!$hasPlaceId) {
        $pdo->exec("ALTER TABLE tour_places ADD COLUMN place_id INT NULL");
        echo "Added place_id to tour_places.\n";
    }

    // 3. Migrate existing distinct visit/activity points from tour_places to places
    $stmt = $pdo->query("SELECT * FROM tour_places WHERE place_type != 'hotel' AND place_name IS NOT NULL AND place_name != ''");
    $existingPlaces = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // To avoid duplicates, keep track of names we've added
    $addedPlaceNames = [];
    $nameToIdMap = [];

    $insertPlaceStmt = $pdo->prepare("
        INSERT INTO places (name, type, destination_id, short_description, full_description, latitude, longitude, main_image, gallery_images)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $updateTourPlaceStmt = $pdo->prepare("UPDATE tour_places SET place_id = ? WHERE id = ?");

    foreach ($existingPlaces as $row) {
        $name = trim($row['place_name']);
        if (empty($name)) continue;
        
        $placeId = null;
        if (!isset($nameToIdMap[$name])) {
            $insertPlaceStmt->execute([
                $name,
                $row['place_type'],
                $row['destination_id'],
                $row['short_description'],
                $row['full_description'],
                $row['latitude'],
                $row['longitude'],
                $row['main_image'],
                $row['gallery_images'] ?? '[]'
            ]);
            $placeId = $pdo->lastInsertId();
            $nameToIdMap[$name] = $placeId;
            echo "Migrated new global place: $name\n";
        } else {
            $placeId = $nameToIdMap[$name];
        }

        // Link the tour_place to the global place_id
        $updateTourPlaceStmt->execute([$placeId, $row['id']]);
    }
    
    echo "Migration completed successfully!\n";

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage() . "\n");
}
