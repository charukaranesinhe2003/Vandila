<?php
require_once __DIR__ . '/config/init.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
    header('Location: login.php');
    exit();
}

$pageTitle = 'System Reports';
require_once __DIR__ . '/views/admin/admin_reports.php';
