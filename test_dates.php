<?php
require_once __DIR__ . '/config/init.php';
try {
    global $pdo;
    $stmt = $pdo->query("SELECT id, created_at, total_price FROM bookings");
    echo "Bookings:\n";
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    
    $stmt = $pdo->query("SELECT id, created_at FROM custom_tour_requests");
    echo "Requests:\n";
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
