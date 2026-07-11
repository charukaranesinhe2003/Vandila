<?php
require_once __DIR__ . '/config/init.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . '/controllers/AdminHotelController.php';
$controller = new AdminHotelController();

$action = $_GET['action'] ?? 'list';
switch ($action) {
    case 'create':
        $controller->handleCreate();
        break;
    case 'edit':
        $controller->handleEdit($_GET['id'] ?? 0);
        break;
    case 'delete':
        $controller->handleDelete($_GET['id'] ?? 0);
        break;
    case 'list':
    default:
        $controller->handleList();
        break;
}
