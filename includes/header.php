<?php
// Function to determine if a menu item is active based on current page
$current_page = basename($_SERVER['PHP_SELF']);
function isActive($page, $current_page) {
    return ($page == $current_page) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>J Tours - Journey. Discover. Experience.</title>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-left">
                <div class="top-bar-item">
                    <i class="fas fa-phone-alt"></i>
                    <span>075 351 9398</span>
                </div>
                <div class="top-bar-item">
                    <i class="fas fa-phone-alt"></i>
                    <span>072 656 9998</span>
                </div>
                <div class="top-bar-item">
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:info@jtours.lk">info@jtours.lk</a>
                </div>
                <div class="top-bar-item">
                    <i class="fas fa-globe"></i>
                    <a href="https://www.jtours.lk" target="_blank">www.jtours.lk</a>
                </div>
            </div>
            <div class="top-bar-right">
                <div class="top-bar-item">
                    <span>Owner: Jaliya Weerasinghe</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="main-header">
        <div class="container">
            <a href="index.php" class="logo">
                <img src="assets/images/logo.png" alt="J Tours Logo">
            </a>

            <nav class="nav-links">
                <a href="index.php" class="<?php echo isActive('index.php', $current_page); ?>">Home</a>
                <a href="tours.php" class="<?php echo isActive('tours.php', $current_page); ?>">Tours</a>
                <a href="customize.php" class="<?php echo isActive('customize.php', $current_page); ?>">Customize Tour</a>
                <a href="cricket.php" class="<?php echo isActive('cricket.php', $current_page); ?>">Cricket Tours</a>
                <a href="destinations.php" class="<?php echo isActive('destinations.php', $current_page); ?>">Destinations</a>
                <a href="about.php" class="<?php echo isActive('about.php', $current_page); ?>">About Us</a>
                <a href="contact.php" class="<?php echo isActive('contact.php', $current_page); ?>">Contact Us</a>
            </nav>

            <div class="header-actions">
                <a href="customize.php" class="btn btn-outline-green">
                    <i class="far fa-edit"></i> Customize Tour
                </a>
                <a href="#" class="btn btn-green">
                    <i class="far fa-calendar-alt"></i> Plan My Tour
                </a>
            </div>
        </div>
    </header>
