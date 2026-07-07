<?php
class AuthController {
    private $userBLL;
    
    public function __construct() {
        global $pdo; // Get the global PDO instance from init.php
        $userDAL = new UserDAL($pdo);
        $this->userBLL = new UserBLL($userDAL);
    }
    
    public function handleLogin() {
        $error = '';
        if (isset($_GET['error'])) {
            if ($_GET['error'] === 'disabled') {
                $error = 'Your account has been disabled by the administrator.';
            } else {
                $error = htmlspecialchars(urldecode($_GET['error']));
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identifier = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            
            $result = $this->userBLL->authenticate($identifier, $password);
            
            if ($result['success']) {
                $user = $result['user'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['profile_photo'] = $user['profile_photo'] ?? '';
                
                if ($user['role'] === 'ADMIN') {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: client_dashboard.php");
                }
                exit();
            } else {
                $error = $result['error'];
            }
        }
        
        // Load the view (UI)
        require_once __DIR__ . '/../views/auth/login.php';
    }
    
    public function handleRegister() {
        $error = '';
        $success = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->userBLL->registerUser($_POST);
            if ($result['success']) {
                $success = $result['message'];
            } else {
                $error = $result['error'];
            }
        }
        
        // Load the view (UI)
        require_once __DIR__ . '/../views/auth/register.php';
    }
    
    public function redirectOAuth($provider) {
        if ($provider === 'google') {
            $client_id = GOOGLE_CLIENT_ID;
            $redirect_uri = OAUTH_REDIRECT_URI;
            
            if ($client_id === '[YOUR_GOOGLE_CLIENT_ID]') {
                header("Location: login.php?error=" . urlencode("Google Client ID is not configured. Please set GOOGLE_CLIENT_ID in config/init.php."));
                exit();
            }
            
            $url = "https://accounts.google.com/o/oauth2/v2/auth?client_id=" . urlencode($client_id) . "&redirect_uri=" . urlencode($redirect_uri) . "&response_type=code&scope=email%20profile";
            header("Location: $url");
            exit();
        }
        
        header("Location: login.php?error=" . urlencode("Unsupported OAuth provider."));
        exit();
    }
    
    public function processOAuthCallback($provider) {
        if ($provider === 'google' && isset($_GET['code'])) {
            $code = $_GET['code'];
            $client_id = GOOGLE_CLIENT_ID;
            $client_secret = GOOGLE_CLIENT_SECRET;
            $redirect_uri = OAUTH_REDIRECT_URI;
            
            // 1. Exchange code for access token
            $ch = curl_init("https://oauth2.googleapis.com/token");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, [
                'code' => $code,
                'client_id' => $client_id,
                'client_secret' => $client_secret,
                'redirect_uri' => $redirect_uri,
                'grant_type' => 'authorization_code'
            ]);
            $response = curl_exec($ch);
            curl_close($ch);
            
            $data = json_decode($response, true);
            if (isset($data['access_token'])) {
                // 2. Fetch user profile information from Google
                $ch2 = curl_init("https://www.googleapis.com/oauth2/v2/userinfo");
                curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch2, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . $data['access_token']]);
                $userResponse = curl_exec($ch2);
                curl_close($ch2);
                
                $oauthData = json_decode($userResponse, true);
                
                // 3. Process the user in the business logic layer
                $result = $this->userBLL->handleOAuthUser($provider, $oauthData);
                
                if ($result['success']) {
                    $user = $result['user'];
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['profile_photo'] = $user['profile_photo'] ?? '';
                    
                    if ($user['role'] === 'ADMIN') {
                        header("Location: admin_dashboard.php");
                    } else {
                        header("Location: client_dashboard.php");
                    }
                    exit();
                } else {
                    $error = $result['error'];
                    header("Location: login.php?error=" . urlencode($error));
                    exit();
                }
            } else {
                header("Location: login.php?error=" . urlencode("Failed to retrieve access token from Google."));
                exit();
            }
        }
        
        header("Location: login.php?error=" . urlencode("Invalid OAuth callback request."));
        exit();
    }
}
