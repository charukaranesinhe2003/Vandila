<?php
require_once __DIR__ . '/config/db.php';
global $pdo;
$stmt = $pdo->query("SELECT * FROM tour_hotel_options");
$options = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($options);
