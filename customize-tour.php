<?php
// Root router for customize-tour
require_once __DIR__ . '/config/init.php';

$controller = new TourRequestController();
$controller->handleCustomizeTour();
