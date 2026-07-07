<?php
// Root router for Contact
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/controllers/PageController.php';

$controller = new PageController();
$controller->handleContact();
