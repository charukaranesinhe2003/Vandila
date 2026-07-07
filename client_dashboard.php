<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'ADMIN') {
    header("Location: admin_dashboard.php");
    exit;
}

require_once 'config/db.php';
require_once 'dal/DashboardDAL.php';
require_once 'bll/DashboardBLL.php';
require_once 'controllers/DashboardController.php';

$controller = new DashboardController();
$controller->handleClientDashboard();
?>
