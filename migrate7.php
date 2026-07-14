<?php
require_once __DIR__ . '/config/db.php';

echo "Before:\n";
$stmt = $pdo->query("SELECT id, short_description FROM places WHERE id = 6");
print_r($stmt->fetch());

$updateSql = "UPDATE places SET short_description = 'Debug Test' WHERE id = 6";
$updateStmt = $pdo->query($updateSql);
echo "\nRows updated: " . $updateStmt->rowCount() . "\n";

echo "After:\n";
$stmt = $pdo->query("SELECT id, short_description FROM places WHERE id = 6");
print_r($stmt->fetch());
