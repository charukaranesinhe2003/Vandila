<?php
class UserBLL {
    private $userDAL;
    
    public function __construct(UserDAL $userDAL) {
        $this->userDAL = $userDAL;
    }
    
    public function authenticate($identifier, $password) {
        if (empty($identifier) || empty($password)) {
            return ['success' => false, 'error' => 'Please enter both email/phone and password.'];
        }
        
        $user = $this->userDAL->findByEmailOrMobile($identifier);
        
        if ($user && password_verify($password, $user['password'])) {
            if (isset($user['status']) && $user['status'] === 'DISABLED') {
                return ['success' => false, 'error' => 'Your account has been disabled. Please contact support.'];
            }
            return ['success' => true, 'user' => $user];
        }
        
        return ['success' => false, 'error' => 'Invalid email or password.'];
    }
    
    public function registerUser($data) {
        if (empty($data['full_name']) || empty($data['email']) || empty($data['mobile']) || empty($data['country']) || empty($data['password'])) {
            return ['success' => false, 'error' => 'All fields are required.'];
        }
        
        if ($data['password'] !== $data['confirm_password']) {
            return ['success' => false, 'error' => 'Passwords do not match.'];
        }
        
        if (strlen($data['password']) < 6) {
            return ['success' => false, 'error' => 'Password must be at least 6 characters.'];
        }
        
        if ($this->userDAL->findByEmail($data['email'])) {
            return ['success' => false, 'error' => 'Email is already registered.'];
        }
        
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        if ($this->userDAL->createUser($data['full_name'], $data['email'], $data['mobile'], $data['country'], $hashedPassword)) {
            return ['success' => true, 'message' => 'Account created successfully! You can now login.'];
        }
        
        return ['success' => false, 'error' => 'An error occurred during registration. Please try again.'];
    }
    
    public function getAllClients() {
        return $this->userDAL->getAllClients();
    }
    
    public function toggleClientStatus($clientId) {
        return $this->userDAL->toggleClientStatus($clientId);
    }
    
    public function handleOAuthUser($provider, $oauthData) {
        $uid = $oauthData['id'] ?? null;
        $email = $oauthData['email'] ?? null;
        $fullName = $oauthData['name'] ?? 'OAuth User';
        $profilePhoto = $oauthData['picture'] ?? null;
        
        if (!$uid || !$email) {
            return ['success' => false, 'error' => 'Invalid OAuth data received.'];
        }
        
        // 1. Check if user exists by OAuth provider & uid
        $user = $this->userDAL->findByOAuth($provider, $uid);
        
        if ($user) {
            if (isset($user['status']) && $user['status'] === 'DISABLED') {
                return ['success' => false, 'error' => 'Your account has been disabled.'];
            }
            return ['success' => true, 'user' => $user];
        }
        
        // 2. Check if user exists by email (to link accounts)
        $user = $this->userDAL->findByEmail($email);
        
        if ($user) {
            if (isset($user['status']) && $user['status'] === 'DISABLED') {
                return ['success' => false, 'error' => 'Your account has been disabled.'];
            }
            // Link account
            if ($this->userDAL->linkOAuthAccount($user['id'], $provider, $uid, $profilePhoto)) {
                $user = $this->userDAL->findByEmail($email);
                return ['success' => true, 'user' => $user];
            } else {
                return ['success' => false, 'error' => 'Failed to link your account.'];
            }
        }
        
        // 3. Create new user
        $newId = $this->userDAL->createOAuthUser($fullName, $email, $provider, $uid, $profilePhoto);
        if ($newId) {
            $user = $this->userDAL->findByEmail($email);
            return ['success' => true, 'user' => $user];
        }
        
        return ['success' => false, 'error' => 'Failed to create your account.'];
    }
}
