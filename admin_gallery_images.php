<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/controllers/AdminGalleryImageController.php';

$controller = new AdminGalleryImageController();
$controller->handleAdminGalleryImages();
