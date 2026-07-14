<?php
require_once __DIR__ . '/config/init.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
    header('Location: login.php');
    exit;
}

require_once 'config/db.php';
require_once 'controllers/AdminPlaceController.php';

$controller = new AdminPlaceController($pdo);
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'create') {
    $controller->create();
} elseif ($action === 'edit' && $id) {
    $controller->edit($id);
} elseif ($action === 'save') {
    $controller->save();
} elseif ($action === 'delete' && $id) {
    $controller->delete($id);
} else {
    $controller->index();
}
