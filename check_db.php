<?php
require_once __DIR__ . '/config/db.php';
global $pdo;
$stmt = $pdo->query("SELECT id, place_name, place_type, destination_id FROM tour_places WHERE tour_id = 8");
$places = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $pdo->query("SELECT hotel_id, tour_place_id FROM tour_hotel_options WHERE tour_id = 8");
$hotels = $stmt2->fetchAll(PDO::FETCH_ASSOC);

echo "Places:\n";
print_r($places);
echo "Hotels:\n";
print_r($hotels);
