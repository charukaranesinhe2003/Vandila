<?php
// admin_newsletter.php - Router for admin newsletter management
require_once __DIR__ . '/config/init.php';

// Ensure user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/controllers/AdminNewsletterController.php';
$controller = new AdminNewsletterController();
$controller->handleList();
