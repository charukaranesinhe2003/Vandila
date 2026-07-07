<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/controllers/AdminExperienceController.php';

$controller = new AdminExperienceController();
$controller->handleAdminExperiences();
