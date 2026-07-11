<?php
require_once __DIR__ . '/config/db.php';
global $pdo;
$stmt = $pdo->query("DESCRIBE hotels");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
