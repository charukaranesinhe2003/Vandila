<?php

class ReviewBLL {
    private $dal;

    public function __construct($dal) {
        $this->dal = $dal;
    }

    public function submitReview($tourId, $userId, $rating, $comment) {
        if (!$tourId || !$userId) {
            return ['success' => false, 'error' => 'Missing tour or user information.'];
        }
        
        $rating = (int)$rating;
        if ($rating < 1 || $rating > 5) {
            return ['success' => false, 'error' => 'Rating must be between 1 and 5.'];
        }
        
        if (empty(trim($comment))) {
            return ['success' => false, 'error' => 'Review comment cannot be empty.'];
        }
        
        if ($this->dal->insertReview($tourId, $userId, $rating, trim($comment))) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => 'Failed to submit review.'];
        }
    }

    public function getReviewsForTour($tourId) {
        if (!$tourId) return [];
        return $this->dal->getReviewsByTourId($tourId);
    }
}
