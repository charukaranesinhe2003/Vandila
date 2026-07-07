<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/dal/TourDAL.php';
require_once __DIR__ . '/bll/TourBLL.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'You must be logged in to save to your wishlist.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

$action = $input['action'] ?? '';
$tourId = $input['tour_id'] ?? 0;

if ($action === 'toggle' && $tourId > 0) {
    global $pdo;
    $tourDAL = new TourDAL($pdo);
    $tourBLL = new TourBLL($tourDAL);
    
    try {
        $result = $tourBLL->toggleWishlist($_SESSION['user_id'], $tourId);
        echo json_encode(['success' => true, 'status' => $result['status']]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => 'Database error.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid action or missing parameters.']);
}
