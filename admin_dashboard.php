<?php
// Root router for admin dashboard
require_once __DIR__ . '/config/init.php';

$controller = new DashboardController();
$controller->handleAdminDashboard();
