<?php
class UserDAL {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function findByEmailOrMobile($identifier) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ? OR mobile = ?");
        $stmt->execute([$identifier, $identifier]);
        return $stmt->fetch();
    }
    
    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    
    public function findByOAuth($provider, $uid) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE oauth_provider = ? AND oauth_uid = ?");
        $stmt->execute([$provider, $uid]);
        return $stmt->fetch();
    }
    
    public function createOAuthUser($fullName, $email, $provider, $uid, $profilePhoto, $role = 'CLIENT') {
        $stmt = $this->pdo->prepare("INSERT INTO users (full_name, email, oauth_provider, oauth_uid, profile_photo, role) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$fullName, $email, $provider, $uid, $profilePhoto, $role])) {
            return $this->pdo->lastInsertId();
        }
        return false;
    }
    
    public function linkOAuthAccount($userId, $provider, $uid, $profilePhoto) {
        $stmt = $this->pdo->prepare("UPDATE users SET oauth_provider = ?, oauth_uid = ?, profile_photo = ? WHERE id = ?");
        return $stmt->execute([$provider, $uid, $profilePhoto, $userId]);
    }
    
    public function createUser($fullName, $email, $mobile, $country, $hashedPassword, $role = 'CLIENT') {
        $stmt = $this->pdo->prepare("INSERT INTO users (full_name, email, mobile, country, password, role) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$fullName, $email, $mobile, $country, $hashedPassword, $role]);
    }
    
    public function getAllClients() {
        // Ensure status column exists (self-healing for the DB)
        try {
            $this->pdo->exec("ALTER TABLE users ADD COLUMN status ENUM('ACTIVE', 'DISABLED') DEFAULT 'ACTIVE'");
        } catch (PDOException $e) {
            // Ignore, likely already exists
        }
        
        $stmt = $this->pdo->prepare("SELECT id, full_name, email, mobile, country, created_at, status FROM users WHERE role = 'CLIENT' ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function toggleClientStatus($clientId) {
        // First get current status
        $stmt = $this->pdo->prepare("SELECT status FROM users WHERE id = ? AND role = 'CLIENT'");
        $stmt->execute([$clientId]);
        $user = $stmt->fetch();
        if ($user) {
            $newStatus = ($user['status'] === 'ACTIVE') ? 'DISABLED' : 'ACTIVE';
            $update = $this->pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
            return $update->execute([$newStatus, $clientId]);
        }
        return false;
    }
}
