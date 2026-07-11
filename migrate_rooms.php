<?php
require_once __DIR__ . '/config/db.php';
global $pdo;
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

try {
    // 1. Create hotel_rooms table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS hotel_rooms (
            id INT AUTO_INCREMENT PRIMARY KEY,
            hotel_id INT NOT NULL,
            room_name VARCHAR(255) NOT NULL,
            tier ENUM('premium','gold','silver','custom') NOT NULL DEFAULT 'gold',
            price_per_night DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE
        )
    ");
    echo "Created hotel_rooms table\n";

    // 2. Migrate existing hotels to have a default room of $10
    $stmt = $pdo->query("SELECT id, tier FROM hotels");
    $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $insertRoom = $pdo->prepare("INSERT INTO hotel_rooms (hotel_id, room_name, tier, price_per_night) VALUES (?, ?, ?, ?)");
    foreach ($hotels as $h) {
        $check = $pdo->prepare("SELECT id FROM hotel_rooms WHERE hotel_id = ?");
        $check->execute([$h['id']]);
        if (!$check->fetch()) {
            $insertRoom->execute([$h['id'], 'Standard Room', $h['tier'], 10.00]);
        }
    }
    echo "Inserted default rooms\n";

    // 3. Add nights to tour_places
    try {
        $pdo->exec("ALTER TABLE tour_places ADD COLUMN nights INT NOT NULL DEFAULT 1 AFTER place_type");
        echo "Added nights to tour_places\n";
    } catch (Exception $e) { echo "Nights already exists or error: " . $e->getMessage() . "\n"; }

    // 4. Update tour_hotel_options to use room_id instead of hotel_id
    try {
        $pdo->exec("ALTER TABLE tour_hotel_options ADD COLUMN room_id INT NULL AFTER hotel_id");
        $pdo->exec("ALTER TABLE tour_hotel_options ADD FOREIGN KEY (room_id) REFERENCES hotel_rooms(id) ON DELETE CASCADE");
        $pdo->exec("
            UPDATE tour_hotel_options tho
            JOIN hotel_rooms hr ON hr.hotel_id = tho.hotel_id
            SET tho.room_id = hr.id
        ");
        $pdo->exec("ALTER TABLE tour_hotel_options MODIFY hotel_id INT NULL");
        echo "Updated tour_hotel_options room_id\n";
    } catch (Exception $e) { echo "room_id already exists or error: " . $e->getMessage() . "\n"; }

    // 5. Ensure is_default exists
    try {
        $pdo->exec("ALTER TABLE tour_hotel_options ADD COLUMN is_default BOOLEAN NOT NULL DEFAULT 0");
        echo "Added is_default to tour_hotel_options\n";
    } catch (Exception $e) { echo "is_default already exists or error: " . $e->getMessage() . "\n"; }

    echo "Migration Successful!";
} catch (Exception $e) {
    echo "Migration Failed: " . $e->getMessage();
}
