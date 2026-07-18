<?php
// admin_ai_importer.php
require_once __DIR__ . '/config/init.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
    header("Location: login.php");
    exit();
}

// Load the view directly since this feature is entirely JS-driven via API
require_once __DIR__ . '/views/admin/admin_ai_importer.php';
