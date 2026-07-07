<?php

class TourBLL {
    private $tourDAL;

    public function __construct(TourDAL $tourDAL) {
        $this->tourDAL = $tourDAL;
    }

    public function getAllTours($search = '', $destination = '', $type = '', $duration = '', $sortBy = '', $wishlistUserId = null, $limit = 6, $offset = 0) {
        $tours = $this->tourDAL->getAllTours($search, $destination, $type, $duration, $sortBy, $wishlistUserId, $limit, $offset);
        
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
}
