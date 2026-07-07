<?php
// Root router for register
require_once __DIR__ . '/config/init.php';

$authController = new AuthController();
$authController->handleRegister();
