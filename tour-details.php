<?php
// Root router for Tour Details
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/controllers/TourController.php';

$controller = new TourController();
$controller->handleTourDetails();
