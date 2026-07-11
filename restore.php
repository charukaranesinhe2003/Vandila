<?php
require_once __DIR__ . '/config/db.php';
global $pdo;

$pdo->exec("ALTER TABLE tour_hotel_options ADD COLUMN tour_place_id INT NULL AFTER tour_id;");
echo "DB Updated: Added tour_place_id to tour_hotel_options.";
