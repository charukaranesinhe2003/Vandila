<?php
// admin_tours.php - Router for admin tours management
require_once __DIR__ . '/config/init.php';

// Ensure user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/controllers/AdminTourController.php';
$controller = new AdminTourController();

// Check for action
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
