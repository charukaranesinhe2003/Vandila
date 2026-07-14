<?php
$file = 'f:\CHANDILA\Vandila\Vandila_tours\dal\TourDAL.php';
$content = file_get_contents($file);

// Find the position of 'public function getTourHotelOptions'
$pos = strpos($content, '    public function getTourHotelOptions');
if ($pos !== false) {
    $content = substr($content, 0, $pos);
}

$append = <<<'PHP'
    public function getTourHotelOptions($tourId) {
        $stmt = $this->pdo->prepare("
            SELECT tho.*, h.name as hotel_name, h.type, h.tier as hotel_tier, 
                   h.location_name, h.short_description as hotel_short_description, 
                   h.full_description as hotel_full_description, h.main_image as hotel_main_image, 
                   h.amenities as hotel_amenities, h.gallery_images as hotel_gallery_images, h.slug, h.website_url, h.latitude, h.longitude,
                   r.room_name, r.room_type, r.tier as room_tier, r.capacity_adults, r.capacity_children,
                   r.price_per_night, r.short_description as room_short_description, r.gallery_images as room_gallery_images, r.amenities as room_amenities
            FROM tour_hotel_options tho
            INNER JOIN hotel_rooms r ON tho.room_id = r.id
            INNER JOIN hotels h ON r.hotel_id = h.id
            WHERE tho.tour_id = :tour_id AND tho.is_active = 1 AND h.is_active = 1
            ORDER BY tho.day_number ASC, tho.sort_order ASC
        ");
        $stmt->execute(['tour_id' => $tourId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getHotelById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM hotels WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getHotelRooms($hotelId) {
        $stmt = $this->pdo->prepare("SELECT * FROM hotel_rooms WHERE hotel_id = :hotel_id AND is_active = 1");
        $stmt->execute(['hotel_id' => $hotelId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllHotels($filters = []) {
        $query = "SELECT * FROM hotels WHERE is_active = 1";
        $params = [];
        if (!empty($filters['tier'])) {
            $query .= " AND tier = :tier";
            $params['tier'] = $filters['tier'];
        }
        if (!empty($filters['type'])) {
            $query .= " AND type = :type";
            $params['type'] = $filters['type'];
        }
        $query .= " ORDER BY name ASC";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllHotelRooms() {
        $sql = "SELECT r.*, h.name as hotel_name, h.location_name 
                FROM hotel_rooms r 
                JOIN hotels h ON r.hotel_id = h.id 
                ORDER BY h.name ASC, r.room_name ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addReviewJson($tourId, $name, $rating, $comment) {
        $tour = $this->getTourById($tourId);
        if (!$tour) return false;
        
        $reviews = json_decode($tour['reviews_json'] ?? '[]', true);
        if (!is_array($reviews)) $reviews = [];
        
        // Add new review at the beginning
        array_unshift($reviews, [
            'name' => $name,
            'rating' => (int)$rating,
            'comment' => $comment,
            'date' => date('Y-m-d')
        ]);
        
        $stmt = $this->pdo->prepare("UPDATE tours SET reviews_json = :reviews WHERE id = :id");
        return $stmt->execute([
            'reviews' => json_encode($reviews),
            'id' => $tourId
        ]);
    }
}
PHP;

file_put_contents($file, $content . $append);
echo "TourDAL.php fixed completely.";
