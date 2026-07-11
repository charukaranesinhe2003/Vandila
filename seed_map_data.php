<?php
require_once __DIR__ . '/config/db.php';

global $pdo;

// Check if tour ID 8 exists
$stmt = $pdo->prepare("SELECT id FROM tours WHERE id = 8");
$stmt->execute();
if (!$stmt->fetch()) {
    // Insert dummy tour ID 8 if it doesn't exist
    $pdo->exec("INSERT INTO tours (id, title, price) VALUES (8, 'Yala Wildlife Safari', 1000)");
}

// Clear old data for 8
$pdo->exec("DELETE FROM tour_places WHERE tour_id = 8");
$pdo->exec("DELETE FROM tour_hotel_options WHERE tour_id = 8");
$pdo->exec("DELETE FROM hotels WHERE id IN (101, 102, 103, 104)");

// Seed Places
$places = [
    [8, 'Colombo (Start)', 'visit', 'Start from Colombo', 6.927079, 79.861244, 1, 1],
    [8, 'Galle Fort', 'visit', 'Explore the historic Galle Fort', 6.027419, 80.217351, 1, 2],
    [8, 'Mirissa Beach', 'beach', 'Relax at the beach', 5.948293, 80.457193, 2, 1],
    [8, 'Yala National Park', 'wildlife', 'Wildlife Safari', 6.3686, 81.5168, 2, 2]
];
$stmt = $pdo->prepare("INSERT INTO tour_places (tour_id, place_name, place_type, short_description, latitude, longitude, day_number, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
foreach ($places as $p) {
    $stmt->execute($p);
}

// Seed Hotels
$hotels = [
    [101, 'Premium Safari Lodge', 'premium-safari-lodge', 'premium', 'Yala', 6.3, 81.5, 'Luxury lodge'],
    [102, 'Gold Safari Camp', 'gold-safari-camp', 'gold', 'Yala', 6.32, 81.45, 'Great camp'],
    [103, 'Silver Rest', 'silver-rest', 'silver', 'Tissamaharama', 6.28, 81.28, 'Basic rest'],
    [104, 'Mirissa Premium Resort', 'mirissa-premium', 'premium', 'Mirissa', 5.95, 80.45, 'Beach resort']
];
$stmt = $pdo->prepare("INSERT INTO hotels (id, name, slug, tier, location_name, latitude, longitude, short_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
foreach ($hotels as $h) {
    $stmt->execute($h);
}

// Link Hotels to Tour
$options = [
    [8, 101, 2, 'Premium Safari Lodge', 'premium'],
    [8, 102, 2, 'Gold Safari Camp', 'gold'],
    [8, 103, 2, 'Silver Rest', 'silver'],
    [8, 104, 1, 'Mirissa Premium Resort', 'premium']
];
$stmt = $pdo->prepare("INSERT INTO tour_hotel_options (tour_id, hotel_id, day_number, option_label, tier) VALUES (?, ?, ?, ?, ?)");
foreach ($options as $o) {
    $stmt->execute($o);
}

echo "Seed successful.\n";
