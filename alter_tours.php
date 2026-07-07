<?php
require_once __DIR__ . '/config/db.php';

try {
    // Check if column already exists
    $stmt = $pdo->query("SHOW COLUMNS FROM tours LIKE 'fixed_dates'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE tours ADD COLUMN fixed_dates JSON DEFAULT NULL");
        echo "Successfully added fixed_dates column to tours table.\n";
    } else {
        echo "Column fixed_dates already exists.\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
