<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/dal/TourDAL.php';
require_once __DIR__ . '/bll/TourBLL.php';

$tourDAL = new TourDAL($pdo);
$tourBLL = new TourBLL($tourDAL);

$tourBLL->addReviewJson(8, 'Time Test User', 5, 'Testing time');

sleep(3);

$stmt = $pdo->query("SELECT reviews_json FROM tours WHERE id = 8");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "DB Value After 3 seconds: " . $row['reviews_json'] . "\n";
