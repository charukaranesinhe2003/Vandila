<?php
// Root router for Hotels Listing
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/controllers/HotelFrontendController.php';

$controller = new HotelFrontendController();
$controller->handleHotels();
