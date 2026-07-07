<?php
require_once __DIR__ . '/config/init.php';

$authController = new AuthController();

$action = $_GET['action'] ?? '';
$provider = $_GET['provider'] ?? '';

// If no action is set but a code is present, it's a callback
if (!$action && isset($_GET['code'])) {
    // Determine provider based on context or state.
    // For now, if we reach oauth.php without an action but with a code, 
    // it's Google because Google doesn't easily append arbitrary query params 
    // unless passed in 'state'. Let's default to google for this project.
    $provider = 'google';
    $authController->processOAuthCallback($provider);
} elseif ($action === 'redirect' && $provider) {
    // Initiate the OAuth flow (redirects user to Google/Facebook)
    $authController->redirectOAuth($provider);
} else {
    // Invalid request
    header("Location: login.php?error=" . urlencode("Invalid OAuth request."));
    exit();
}
