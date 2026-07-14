<?php
require_once __DIR__ . '/config/db.php';
$stmt = $pdo->prepare("SELECT * FROM hotels WHERE id = 104");
$stmt->execute();
$hotel = $stmt->fetch(PDO::FETCH_ASSOC);

if ($hotel) {
    foreach ($hotel as $key => $value) {
        echo strtoupper($key) . ":\n";
        echo $value . "\n\n";
    }
} else {
    echo "Hotel 104 not found.\n";
}
