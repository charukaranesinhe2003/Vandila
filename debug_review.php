<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/dal/TourDAL.php';
require_once __DIR__ . '/bll/TourBLL.php';

$tourDAL = new TourDAL($pdo);
$tourBLL = new TourBLL($tourDAL);

$result = $tourBLL->addReviewJson(8, 'Debug User', 5, 'Debug comment');
echo "Result: " . ($result ? "Success" : "Failed") . "\n";

$tour = $tourBLL->getTourById(8);
echo "Current reviews: \n";
print_r($tour['reviews_json']);
