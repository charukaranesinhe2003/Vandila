<?php
/**
 * setup_full_db.php
 * One-click script to initialize the entire database schema and seed data for Vandila Tours.
 * Run via browser: http://localhost/.../Vandila_tours/setup_full_db.php
 */

// 1. First, ensure the database exists. We connect without a specific database.
$host = '127.0.0.1';
$port = '3307'; // Update if your MySQL runs on a different port (e.g., 3306)
$user = 'root';
$pass = '';

try {
    $tempPdo = new PDO("mysql:host=$host;port=$port", $user, $pass);
    $tempPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $tempPdo->exec("DROP DATABASE IF EXISTS vandila_tours_db");
    $tempPdo->exec("CREATE DATABASE vandila_tours_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<h3>Database 'vandila_tours_db' dropped and recreated fresh.</h3>";
} catch (PDOException $e) {
    die("<h3 style='color:red;'>Failed to connect to MySQL server. Ensure XAMPP/MySQL is running. Error: " . $e->getMessage() . "</h3>");
}

// 2. Connect using the project's config
require_once __DIR__ . '/config/db.php';
global $pdo; // $pdo is created in config/db.php

// 3. Execute all SQL files in the correct order
$sqlFiles = [
    __DIR__ . '/database/schema.sql',
    __DIR__ . '/database/add_tour_map_hotel_system.sql',
    __DIR__ . '/database/update_schema_v2.sql'
];

echo "<h3>Running Schema Migrations...</h3>";

foreach ($sqlFiles as $file) {
    if (file_exists($file)) {
        $sql = file_get_contents($file);
        try {
            $pdo->exec($sql);
            echo "<p style='color:green;'>Successfully executed: " . basename($file) . "</p>";
        } catch (PDOException $e) {
            echo "<p style='color:orange;'>Warning/Error executing " . basename($file) . ": " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p style='color:red;'>File not found: " . basename($file) . "</p>";
    }
}

// 4. Run the realistic seeder to populate data
echo "<hr>";
echo "<h3>Running Data Seeder...</h3>";
// We include the realistic_seed.php which will populate the tables and output its own success messages.
require_once __DIR__ . '/database/realistic_seed.php';

echo "<hr>";
echo "<h2 style='color:blue;'>Full Database Setup Complete!</h2>";
echo "<p><a href='admin_dashboard.php'>Go to Admin Dashboard</a> (Login with admin@jtours.lk / Admin@123)</p>";
?>
