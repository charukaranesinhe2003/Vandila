<?php
// config/db.php

$host = '127.0.0.1';
$port = '3307';
$db   = 'vandila_tours_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on error
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Use real prepared statements
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // In production, log the error instead of displaying it.
    die("Database connection failed. Please ensure your XAMPP MySQL server is running and you have created a database named 'vandila_tours_db'. Error: " . $e->getMessage());
}
?>
