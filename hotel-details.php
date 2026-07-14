<?php
// Root router for Hotel Details
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/controllers/HotelFrontendController.php';

$controller = new HotelFrontendController();
$controller->handleHotelDetails();
