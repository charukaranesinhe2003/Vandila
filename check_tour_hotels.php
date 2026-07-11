<?php
require_once __DIR__ . '/config/db.php';
global $pdo;
$stmt = $pdo->query("DESCRIBE tour_hotel_options");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
