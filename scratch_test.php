<?php
require_once __DIR__ . '/../config/init.php';

$controller = new TourRequestController();

// Simulate POST data
$_POST = [
    'request_id' => 10,
    'client_id' => 2,
    'destination' => 'Sri Lanka',
    'route' => 'Colombo',
    'tour_category' => 'Adventure',
    'start_date' => '2025-08-15',
    'end_date' => '2025-08-22',
    'duration_days' => 8,
    'adults' => 2,
    'children' => 0,
    'hotel_category' => '3 Star',
    'room_type' => 'Standard',
    'transport_preference' => 'Car',
    'meal_plan' => 'Breakfast Only',
    'preferred_language' => 'English',
    'pickup_location' => 'Airport',
    'activities' => ['Sightseeing'],
    'special_requests' => 'None'
];

$_FILES = [];
$_SESSION['user_id'] = 2; // Test Client

$result = $controller->bll->processRequest($_POST, $_FILES, $_SESSION['user_id']);
var_dump($result);

if ($result['success']) {
    $quote = $controller->quoteDAL->getQuoteByRequestId($_POST['request_id']);
    if ($quote) {
        $controller->quoteDAL->updateQuoteStatus($quote['id'], 'DRAFT');
    }
}
echo "Done.";
