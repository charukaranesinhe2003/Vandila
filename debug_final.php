<?php
require_once __DIR__ . '/config/db.php';
$stmt = $pdo->query("SELECT id, name, short_description FROM places WHERE id IN (5,6,7)");
$res = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($res, JSON_PRETTY_PRINT);
