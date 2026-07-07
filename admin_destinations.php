<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/controllers/DestinationController.php';

$controller = new DestinationController();
$controller->handleAdminDestinations();
