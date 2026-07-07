<?php
// Root router for Cricket Tours
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/controllers/PageController.php';

$controller = new PageController();
$controller->handleCricket();
