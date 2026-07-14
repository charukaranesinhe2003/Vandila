<?php
require_once __DIR__ . '/config/init.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'ADMIN') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/controllers/AdminTourCategoryController.php';
(new AdminTourCategoryController())->handle();
