<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/dal/TourDAL.php';
require_once __DIR__ . '/bll/TourBLL.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'CLIENT') {
    header("Location: login.php");
    exit();
}

global $pdo;
$tourDAL = new TourDAL($pdo);
$tourBLL = new TourBLL($tourDAL);

// Handle Search and Filter logic just like in TourController
$search = $_GET['q'] ?? '';
$destination = $_GET['destination'] ?? '';
$type = $_GET['type'] ?? '';
$duration = $_GET['duration'] ?? '';
$sortBy = $_GET['sort'] ?? '';

// Pass the user ID as the 6th parameter to filter only wishlisted tours
$tours = $tourBLL->getAllTours($search, $destination, $type, $duration, $sortBy, $_SESSION['user_id']);

// Get the wishlist array to light up the hearts
$wishlistIds = $tourBLL->getUserWishlistTourIds($_SESSION['user_id']);

require_once __DIR__ . '/views/client/wishlist.php';
