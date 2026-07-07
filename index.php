<?php
// Root router for Home
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/controllers/HomeController.php';

$controller = new HomeController();
$controller->handleHome();
