<?php
require_once __DIR__ . '/config/db.php';
$stmt = $pdo->query("DESCRIBE testimonials");
$res = $stmt->fetchAll();
print_r($res);
echo "=== TOUR REVIEWS ===\n";
$stmt2 = $pdo->query("DESCRIBE tour_reviews");
$res2 = $stmt2->fetchAll();
print_r($res2);
?>
