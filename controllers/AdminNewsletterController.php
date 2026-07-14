<?php
require_once __DIR__ . '/../config/db.php';

class AdminNewsletterController {
    private $db;

    public function __construct() {
        global $pdo;
        $this->db = $pdo;
    }

    public function handleList() {
        try {
            // Fetch subscribers safely (assuming the table exists, it's created on first POST or manually)
            $stmt = $this->db->query("SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC");
            $subscribers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // If the table doesn't exist yet because nobody has subscribed
            if ($e->getCode() == '42S02') {
                $subscribers = [];
            } else {
                die("Database error: " . $e->getMessage());
            }
        }

        require_once __DIR__ . '/../views/admin/newsletters.php';
    }
}
