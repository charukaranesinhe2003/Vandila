<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'ADMIN') {
    require_once __DIR__ . '/views/client/profile.php';
    exit;
}

require_once __DIR__ . '/views/client/profile.php';
exit;
?>
