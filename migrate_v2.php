<?php
require_once __DIR__ . '/config/db.php';

try {
    $db = $pdo;
    
    // 1. Create junction table
    $db->exec("CREATE TABLE IF NOT EXISTS tour_destinations_link (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tour_id INT NOT NULL,
        destination_id INT NOT NULL,
        sort_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE,
        FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
    )");
    
    // 2. Add tier to hotel_rooms
    $stmt = $db->query("SHOW COLUMNS FROM hotel_rooms LIKE 'tier'");
    if ($stmt->rowCount() == 0) {
        $db->exec("ALTER TABLE hotel_rooms ADD COLUMN tier ENUM('premium', 'gold', 'silver', 'standard') DEFAULT 'standard' AFTER room_type");
    }
    
    // 3. Add destination_id to tour_hotel_options
    $stmt = $db->query("SHOW COLUMNS FROM tour_hotel_options LIKE 'destination_id'");
    if ($stmt->rowCount() == 0) {
        $db->exec("ALTER TABLE tour_hotel_options ADD COLUMN destination_id INT NULL AFTER tour_id");
        $db->exec("ALTER TABLE tour_hotel_options ADD CONSTRAINT fk_tour_hotel_options_dest FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL");
    }
    
    echo "Schema V2 updated successfully!<br>";
    
    // Migrate existing destination_id data from tours
    $stmt = $db->query("SHOW COLUMNS FROM tours LIKE 'destination_id'");
    if ($stmt->rowCount() > 0) {
        $stmt = $db->query("SELECT id, destination_id FROM tours WHERE destination_id IS NOT NULL AND destination_id > 0");
        $tours = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $insertStmt = $db->prepare("INSERT IGNORE INTO tour_destinations_link (tour_id, destination_id) VALUES (?, ?)");
        
        $migrated = 0;
        foreach ($tours as $tour) {
            $insertStmt->execute([$tour['id'], $tour['destination_id']]);
            $migrated++;
        }
        echo "Migrated $migrated tour destinations to new junction table.<br>";
    }
    
    // Update the Yala Tour (ID 8) map places to link to Yala destination
    $yalaStmt = $db->query("SELECT destination_id FROM tour_destinations_link WHERE tour_id = 8 LIMIT 1");
    $yalaDest = $yalaStmt->fetchColumn();
    if ($yalaDest) {
        $db->prepare("UPDATE tour_places SET destination_id = ? WHERE tour_id = 8")->execute([$yalaDest]);
        $db->prepare("UPDATE tour_hotel_options SET destination_id = ? WHERE tour_id = 8")->execute([$yalaDest]);
        echo "Updated Yala Tour (ID 8) places and hotels to link to destination ID $yalaDest.<br>";
    }
    
} catch (Exception $e) {
    die("Migration failed: " . $e->getMessage());
}

