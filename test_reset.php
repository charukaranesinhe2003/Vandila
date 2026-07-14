<?php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://localhost/vandila/tour-details.php?id=8");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

require_once __DIR__ . '/config/db.php';
$stmt = $pdo->query("SELECT reviews_json FROM tours WHERE id = 8");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "DB Value After Tour Page Load: " . $row['reviews_json'] . "\n";
