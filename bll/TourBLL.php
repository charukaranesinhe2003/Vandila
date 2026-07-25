<?php

class TourBLL {
    private $tourDAL;

    public function __construct(TourDAL $tourDAL) {
        $this->tourDAL = $tourDAL;
    }

    public function getAllTours($search = '', $destination = '', $type = '', $duration = '', $sortBy = '', $wishlistUserId = null, $limit = 6, $offset = 0, $includeUnpublished = false) {
        $tours = $this->tourDAL->getAllTours($search, $destination, $type, $duration, $sortBy, $wishlistUserId, $limit, $offset, $includeUnpublished);
        
        // We can do any formatting here if necessary, but returning them directly is fine for the grid
        return $tours;
    }

    public function getTotalToursCount($search = '', $destination = '', $type = '', $duration = '', $wishlistUserId = null) {
        return $this->tourDAL->getTotalToursCount($search, $destination, $type, $duration, $wishlistUserId);
    }
    
    public function getAllTourCategories() {
        return $this->tourDAL->getAllTourCategories();
    }

    public function getTourById($id) {
        $tour = $this->tourDAL->getTourById($id);
        
        if ($tour) {
            // Decode JSON fields to arrays for easy access in views
            $tour['gallery_images'] = json_decode($tour['gallery_images'] ?? '[]', true);
            $tour['highlights'] = json_decode($tour['highlights'] ?? '[]', true);
            $tour['itinerary'] = json_decode($tour['itinerary'] ?? '[]', true);
            $tour['inclusions'] = json_decode($tour['inclusions'] ?? '[]', true);
            $tour['exclusions'] = json_decode($tour['exclusions'] ?? '[]', true);
            $tour['important_info'] = json_decode($tour['important_info'] ?? '[]', true);
            $tour['fixed_dates'] = json_decode($tour['fixed_dates'] ?? '[]', true);
            $tour['feature_points'] = json_decode($tour['feature_points'] ?? '[]', true);
            $tour['reviews_json'] = json_decode($tour['reviews_json'] ?? '[]', true);
            $tour['legal_notes'] = json_decode($tour['legal_notes'] ?? '[]', true);

            foreach (['gallery_images', 'highlights', 'itinerary', 'inclusions', 'exclusions', 'important_info', 'fixed_dates', 'feature_points', 'reviews_json', 'legal_notes'] as $field) {
                if (!is_array($tour[$field])) {
                    $tour[$field] = [];
                }
            }
        }
        
        return $tour;
    }
    
    public function toggleWishlist($userId, $tourId) {
        return $this->tourDAL->toggleWishlist($userId, $tourId);
    }
    
    public function getUserWishlistTourIds($userId) {
        return $this->tourDAL->getUserWishlistTourIds($userId);
    }

    // Wrappers for new DAL methods
    public function getTourPlaces($tourId) {
        $places = $this->tourDAL->getTourPlaces($tourId);
        foreach ($places as &$place) {
            $place['gallery_images'] = json_decode($place['gallery_images'] ?? '[]', true) ?: [];
            $place['activities'] = json_decode($place['activities'] ?? '[]', true) ?: [];
        }
        return $places;
    }

    public function getTourHotelOptions($tourId) {
        $options = $this->tourDAL->getTourHotelOptions($tourId);
        foreach ($options as &$opt) {
            $opt['amenities'] = json_decode($opt['amenities'] ?? '[]', true) ?: [];
        }
        return $options;
    }

    public function getHotelById($id) {
        $hotel = $this->tourDAL->getHotelById($id);
        if ($hotel) {
            $hotel['gallery_images'] = json_decode($hotel['gallery_images'] ?? '[]', true) ?: [];
            $hotel['amenities'] = json_decode($hotel['amenities'] ?? '[]', true) ?: [];
            foreach (['detail_highlights','quick_facts','dining_json','map_points_json','policies_json','reviews_json','certifications_json'] as $field) {
                $hotel[$field] = json_decode($hotel[$field] ?? '[]', true) ?: [];
            }
            $hotel['gallery_alt_json'] = json_decode($hotel['gallery_alt_json'] ?? '{}', true) ?: [];
            $hotel['cancellation_policy'] = $hotel['cancellation_policy'] ?? '';
            $hotel['meal_plan'] = $hotel['meal_plan'] ?? '';
            $hotel['check_in_time'] = $hotel['check_in_time'] ?? '';
            $hotel['check_out_time'] = $hotel['check_out_time'] ?? '';
            $hotel['distance_note'] = $hotel['distance_note'] ?? '';
            $hotel['best_for'] = $hotel['best_for'] ?? '';
            $hotel['badge_label'] = $hotel['badge_label'] ?? '';
        }
        return $hotel;
    }

    public function getHotelRooms($hotelId) {
        $rooms = $this->tourDAL->getHotelRooms($hotelId);
        foreach ($rooms as &$room) {
            $room['gallery_images'] = json_decode($room['gallery_images'] ?? '[]', true) ?: [];
            $room['amenities'] = json_decode($room['amenities'] ?? '[]', true) ?: [];
            $room['facilities_json'] = json_decode($room['facilities_json'] ?? '[]', true) ?: [];
            $room['details_json'] = json_decode($room['details_json'] ?? '[]', true) ?: [];
        }
        return $rooms;
    }

    public function getAllHotels($filters = []) {
        $hotels = $this->tourDAL->getAllHotels($filters);
        foreach ($hotels as &$hotel) {
            $hotel['gallery_images'] = json_decode($hotel['gallery_images'] ?? '[]', true) ?: [];
            $hotel['amenities'] = json_decode($hotel['amenities'] ?? '[]', true) ?: [];
        }
        return $hotels;
    }

    public function getAllHotelRooms() {
        return $this->tourDAL->getAllHotelRooms();
    }

    public function getHotelRoomCatalog() {
        return $this->tourDAL->getHotelRoomCatalog();
    }

    public function addReviewJson($tourId, $name, $rating, $comment) {
        return $this->tourDAL->addReviewJson($tourId, $name, $rating, $comment);
    }
}
