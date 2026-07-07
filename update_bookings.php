<?php
require_once __DIR__ . '/config/init.php';
try {
    global $pdo;
    $stmt = $pdo->query("UPDATE bookings SET total_price = 250000 WHERE id = 1");
    $stmt = $pdo->query("UPDATE bookings SET total_price = 180000 WHERE id = 2");
    $stmt = $pdo->query("UPDATE bookings SET total_price = 420000 WHERE id = 3");
    $stmt = $pdo->query("UPDATE bookings SET total_price = 150000 WHERE id = 4");
    $stmt = $pdo->query("UPDATE bookings SET total_price = 300000 WHERE id = 5");
    $stmt = $pdo->query("UPDATE bookings SET total_price = 200000 WHERE id = 6");
    echo "SUCCESS";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
