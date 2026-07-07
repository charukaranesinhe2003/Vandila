<?php

class ReviewDAL {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS tour_reviews (
                id INT AUTO_INCREMENT PRIMARY KEY,
                tour_id INT NOT NULL,
                user_id INT NOT NULL,
                rating INT NOT NULL CHECK(rating >= 1 AND rating <= 5),
                comment TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY unique_user_tour_review (user_id, tour_id)
            )");
        } catch (PDOException $e) {
            // Ignore
        }
    }

    public function insertReview($tourId, $userId, $rating, $comment) {
        $stmt = $this->pdo->prepare("INSERT INTO tour_reviews (tour_id, user_id, rating, comment) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment), created_at = CURRENT_TIMESTAMP");
        return $stmt->execute([$tourId, $userId, $rating, $comment]);
    }

    public function getReviewsByTourId($tourId) {
        $stmt = $this->pdo->prepare("SELECT r.*, u.full_name as user_name FROM tour_reviews r JOIN users u ON r.user_id = u.id WHERE r.tour_id = ? ORDER BY r.created_at DESC");
        $stmt->execute([$tourId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
