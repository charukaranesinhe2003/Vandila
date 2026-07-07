<?php
require 'config/db.php';
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM `users` LIKE 'profile_photo'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE `users` ADD COLUMN `profile_photo` VARCHAR(255) DEFAULT NULL");
        echo "Column 'profile_photo' added successfully.\n";
    } else {
        echo "Column 'profile_photo' already exists.\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
