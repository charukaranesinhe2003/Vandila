<?php
// admin_api_ai_import.php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/services/AIContentImporter/ImportController.php';

$controller = new ImportController($pdo);
$controller->handleRequest();
