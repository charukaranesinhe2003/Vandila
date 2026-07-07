<?php
class FeedbackDAL {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        
        // Self-healing: Create feedbacks table if it doesn't exist
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS feedbacks (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL,
                phone VARCHAR(50),
                subject VARCHAR(255),
                message TEXT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
            $this->ensureColumn('phone', "ALTER TABLE feedbacks ADD COLUMN phone VARCHAR(50) NULL AFTER email");
            $this->ensureColumn('subject', "ALTER TABLE feedbacks ADD COLUMN subject VARCHAR(255) NULL AFTER phone");
        } catch (PDOException $e) {
            // Silently ignore if already exists or other minor issue, 
            // though it's good practice to log it in a real production env.
        }
    }

    private function ensureColumn($column, $sql) {
        try {
            $stmt = $this->pdo->prepare("SHOW COLUMNS FROM feedbacks LIKE ?");
            $stmt->execute([$column]);
            if (!$stmt->fetch()) {
                $this->pdo->exec($sql);
            }
        } catch (PDOException $e) {
            // Keep contact form usable even if an older MySQL variant rejects an optional migration.
        }
    }

    public function createFeedback($data) {
        $stmt = $this->pdo->prepare("INSERT INTO feedbacks (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['name'],
            $data['email'],
            $data['phone'] ?? '',
            $data['subject'] ?? 'General Inquiry',
            $data['message']
        ]);
    }

    public function getAllFeedbacks() {
        $stmt = $this->pdo->query("SELECT * FROM feedbacks ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
