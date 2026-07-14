<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/dal/TourDAL.php';
require_once __DIR__ . '/bll/TourBLL.php';

$tourDAL = new TourDAL($pdo);
$tourBLL = new TourBLL($tourDAL);

$tourBLL->addReviewJson(8, 'Ghost User', 5, 'Ghost comment');

$stmt = $pdo->query("SELECT reviews_json FROM tours WHERE id = 8");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "DB Value Immediately: " . $row['reviews_json'] . "\n";
