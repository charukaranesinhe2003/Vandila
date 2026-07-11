<?php
require_once __DIR__ . '/config/db.php';
global $pdo;
$stmt = $pdo->query("SELECT * FROM tour_places WHERE tour_id = 8 ORDER BY day_number, sort_order");
$places = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach($places as $p) {
    echo "ID: {$p['id']} | Day: {$p['day_number']} | Type: {$p['place_type']} | Name: {$p['place_name']}\n";
}
