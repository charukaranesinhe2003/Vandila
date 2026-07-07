<?php
// Root router for login
require_once __DIR__ . '/config/init.php';

$authController = new AuthController();
$authController->handleLogin();
