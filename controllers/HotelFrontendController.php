<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../dal/TourDAL.php';
require_once __DIR__ . '/../bll/TourBLL.php';

class HotelFrontendController {
    private $tourBLL;

    public function __construct() {
        global $pdo;
        $tourDAL = new TourDAL($pdo);
        $this->tourBLL = new TourBLL($tourDAL);
    }

    public function handleHotels() {
        $search = $_GET['q'] ?? '';
        $type = $_GET['type'] ?? '';
        $tier = $_GET['tier'] ?? '';

        $filters = [];
        if ($type !== '') $filters['type'] = $type;
        if ($tier !== '') $filters['tier'] = $tier;

        $allHotels = $this->tourBLL->getAllHotels($filters);
        
        // Simple search filtering since getAllHotels doesn't natively support text search yet
        if ($search !== '') {
            $searchLower = strtolower($search);
            $hotels = array_filter($allHotels, function($h) use ($searchLower) {
                return strpos(strtolower($h['name']), $searchLower) !== false || 
                       strpos(strtolower($h['location_name']), $searchLower) !== false;
            });
        } else {
            $hotels = $allHotels;
        }

        require_once __DIR__ . '/../views/hotels.php';
    }

    public function handleHotelDetails() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if (!$id) {
            header("Location: hotels.php");
            exit;
        }

        $hotel = $this->tourBLL->getHotelById($id);
        if (!$hotel || empty($hotel['is_active'])) {
            header("Location: hotels.php");
            exit;
        }

        $rooms = $this->tourBLL->getHotelRooms($id);
        $connectedTours = $this->getConnectedTours($id);

        require_once __DIR__ . '/../views/hotel-details.php';
    }

    private function getConnectedTours($hotelId) {
        global $pdo;
        $stmt = $pdo->prepare("
            SELECT DISTINCT t.id, t.title, t.duration, t.price, t.cover_image, t.location
            FROM tours t
            INNER JOIN tour_hotel_options tho ON tho.tour_id = t.id
            WHERE tho.hotel_id = ? AND COALESCE(tho.is_active, 1) = 1
            ORDER BY t.id DESC
            LIMIT 6
        ");
        $stmt->execute([$hotelId]);
        $tours = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!$tours) {
            $tours = $pdo->query("SELECT id, title, duration, price, cover_image, location FROM tours ORDER BY id DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
        }
        return $tours ?: [];
    }
}
