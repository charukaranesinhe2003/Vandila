<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/controllers/BookingController.php';

$controller = new BookingController();
$controller->handleClientBookingDetails();
