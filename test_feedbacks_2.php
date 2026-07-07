<?php
require 'config/init.php';
global $pdo;
$stmt = $pdo->query("SELECT * FROM feedbacks ORDER BY created_at DESC");
$feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($feedbacks, JSON_PRETTY_PRINT);
