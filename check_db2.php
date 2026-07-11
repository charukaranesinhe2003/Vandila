<?php
require_once __DIR__ . '/config/db.php';
global $pdo;
$stmt = $pdo->query("SELECT id, place_name, place_type, sort_order FROM tour_places WHERE tour_id = 8 ORDER BY sort_order ASC, id ASC");
$places = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Places:\n";
print_r($places);
