<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/init.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$email = trim($data['email'] ?? '');

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Valid email is required.']);
    exit();
}

try {
    global $pdo;
    $db = $pdo;
    
    // Auto-create table if it doesn't exist
    $db->exec("CREATE TABLE IF NOT EXISTS newsletter_subscribers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        subscribed_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $stmt = $db->prepare("INSERT INTO newsletter_subscribers (email) VALUES (:email)");
    $stmt->execute(['email' => $email]);
    
    echo json_encode(['success' => true, 'message' => 'Subscribed successfully!']);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) { // Duplicate entry
        // Silently succeed so users don't know who is subscribed
        echo json_encode(['success' => true, 'message' => 'Subscribed successfully!']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Internal Server Error.']);
    }
}
