<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/dal/TourDAL.php';

$tourDal = new TourDAL($pdo);
$places = $tourDal->getTourPlaces(8);
header('Content-Type: application/json');
echo json_encode($places, JSON_PRETTY_PRINT);
