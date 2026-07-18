<?php
require_once __DIR__ . '/config/init.php';
global $pdo;

$sql = "
ALTER TABLE `page_banners` 
ADD COLUMN `zoom` float DEFAULT 100 AFTER `mobile_focal_y`,
ADD COLUMN `mobile_zoom` float DEFAULT 100 AFTER `zoom`;
";

try {
    $pdo->exec($sql);
    echo "Columns added successfully.\n";
} catch (PDOException $e) {
    echo "Error adding columns (they might already exist): " . $e->getMessage() . "\n";
}
