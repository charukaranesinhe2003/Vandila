<?php
require_once __DIR__ . '/config/db.php';
global $pdo;

// Create a new "Place to Stay" stop
$stmt = $pdo->prepare("INSERT INTO tour_places (tour_id, place_name, place_type, day_number, latitude, longitude, short_description) VALUES (8, 'Yala Safari Lodge Hub', 'hotel', 2, 6.262, 81.332, 'Choose your preferred stay in Yala')");
$stmt->execute();
$newPlaceId = $pdo->lastInsertId();

// Update existing hotels to link to this new place
$stmt2 = $pdo->prepare("UPDATE tour_hotel_options SET tour_place_id = :pid WHERE tour_id = 8");
$stmt2->execute(['pid' => $newPlaceId]);

echo "Migrated hotels to new place ID: $newPlaceId";
