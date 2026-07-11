<?php
require_once __DIR__ . '/config/db.php';
global $pdo;
$stmt = $pdo->query("SELECT id, day_number, place_type, place_name FROM tour_places WHERE tour_id=8 ORDER BY day_number");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
