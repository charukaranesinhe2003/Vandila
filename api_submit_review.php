<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/dal/ReviewDAL.php';
require_once __DIR__ . '/bll/ReviewBLL.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'You must be logged in to submit a review.']);
    exit;
}

$userId = $_SESSION['user_id'];
$tourId = $_POST['tour_id'] ?? null;
$rating = $_POST['rating'] ?? 0;
$comment = $_POST['comment'] ?? '';

global $pdo;
$reviewDAL = new ReviewDAL($pdo);
$reviewBLL = new ReviewBLL($reviewDAL);

$result = $reviewBLL->submitReview($tourId, $userId, $rating, $comment);

echo json_encode($result);
exit;
