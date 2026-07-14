<?php
require_once __DIR__ . '/config/db.php';
$stmt = $pdo->query("SELECT id, title, reviews_json FROM tours");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($rows);
