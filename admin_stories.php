<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/controllers/AdminStoryController.php';

$controller = new AdminStoryController();
$controller->handleAdminStories();
