<?php
require_once __DIR__ . '/config/db.php';
$stmt = $pdo->query("SELECT reviews_json FROM tours WHERE id = 8");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "DB Value: " . $row['reviews_json'];
