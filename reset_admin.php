<?php
require_once 'config/db.php';

$password = 'Admin@123';
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@jtours.lk'");
$stmt->execute([$hash]);

$clientPassword = 'Client@123';
$clientHash = password_hash($clientPassword, PASSWORD_DEFAULT);

$stmt2 = $pdo->prepare("INSERT INTO users (full_name, email, mobile, country, password, role) VALUES ('Test Client', 'client@jtours.lk', '0771234567', 'Sri Lanka', ?, 'CLIENT') ON DUPLICATE KEY UPDATE password = ?");
$stmt2->execute([$clientHash, $clientHash]);

if ($stmt) {
    echo "<h2 style='color: green;'>Accounts updated successfully!</h2>";
    echo "<p>You can now test the <strong>Client Dashboard (Customize Tour)</strong> by logging in with:</p>";
    echo "<ul><li>Email: <strong>client@jtours.lk</strong></li><li>Password: <strong>Client@123</strong></li></ul>";
    echo "<br><a href='login.php'>Go back to Login</a>";
} else {
    echo "<h2 style='color: red;'>Failed to reset password.</h2>";
}
?>
