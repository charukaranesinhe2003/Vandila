<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/dal/TourDAL.php';
require_once __DIR__ . '/bll/TourBLL.php';

$tourDAL = new TourDAL($pdo);
$tourBLL = new TourBLL($tourDAL);

$stmt = $pdo->query("SELECT reviews_json FROM tours WHERE id = 8");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "1. DB Value initially: " . $row['reviews_json'] . "\n\n";

$tourBLL->addReviewJson(8, 'Ghost User 2', 5, 'Ghost comment 2');

$stmt = $pdo->query("SELECT reviews_json FROM tours WHERE id = 8");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "2. DB Value immediately after update: " . $row['reviews_json'] . "\n\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://localhost/vandila/tour-details.php?id=8");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$stmt = $pdo->query("SELECT reviews_json FROM tours WHERE id = 8");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "3. DB Value after tour page load: " . $row['reviews_json'] . "\n\n";
