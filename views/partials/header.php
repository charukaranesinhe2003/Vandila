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
    <title><?php echo isset($page_title) && $page_title !== '' ? htmlspecialchars($page_title) : 'Vandila Tours - Explore the World with Confidence'; ?></title>
    <meta name="description" content="Plan unforgettable tours in Sri Lanka with Vandila Tours.">
    <meta name="robots" content="index,follow">
    <link rel="icon" type="image/png" href="assets/images/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="all">
    <link rel="stylesheet" href="assets/css/vandila.css?v=<?php echo time(); ?>">
    <?php if (!empty($extra_css) && is_array($extra_css)): ?>
        <?php foreach ($extra_css as $cssFile): ?>
            <link rel="stylesheet" href="<?php echo htmlspecialchars($cssFile); ?>?v=<?php echo time(); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    <link rel="stylesheet" href="assets/css/responsive.css?v=<?php echo time(); ?>">
</head>
<body<?php echo !empty($body_class) ? ' class="' . htmlspecialchars($body_class) . '"' : ''; ?>>

    <!-- Main Header -->
    <header class="main-header" id="mainHeader">
        <div class="container header-inner">
            <a href="index.php" class="logo">
                <!-- logo2.png: shown only when header is transparent (over hero) -->
                <img src="assets/images/logo2.png" alt="Vandila Tours Logo" class="logo-transparent">
                <!-- logo.png: shown only when header is solid (after scrolling) -->
                <img src="assets/images/logo.png" alt="Vandila Tours Logo" class="logo-solid">
            </a>

            <button class="mobile-menu-btn" type="button" aria-label="Toggle menu" aria-controls="primaryNav" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>

            <nav class="nav-links" id="primaryNav" aria-label="Primary navigation">
                <a href="index.php" class="<?php echo isActive('index.php', $current_page); ?>">Home</a>
                <a href="about.php" class="<?php echo isActive('about.php', $current_page); ?>">About</a>
                <a href="tours.php" class="<?php echo isActive('tours.php', $current_page); ?>">Tours</a>
                <a href="destinations.php" class="<?php echo isActive('destinations.php', $current_page); ?>">Destinations</a>
                <a href="experiences.php" class="<?php echo isActive('experiences.php', $current_page); ?>">Experiences</a>
                <a href="gallery.php" class="<?php echo isActive('gallery.php', $current_page); ?>">Gallery</a>
                <a href="contact.php" class="<?php echo isActive('contact.php', $current_page); ?>">Contact</a>
            </nav>

            <div class="header-action">
                <a href="customize-tour.php" class="btn btn-plan">Plan Your Trip <i class="fas fa-plane"></i></a>
            </div>
        </div>
    </header>

    <script>
        // Header scroll effect
        (function() {
            var header = document.getElementById('mainHeader');
            var isHomePage = document.body.classList.contains('page-home');
            var lastScrollY = 0;
            var ticking = false;

            function onScroll() {
                lastScrollY = window.scrollY || window.pageYOffset || 0;
                if (!ticking) {
                    requestAnimationFrame(function() {
                        // Standard scrolled class for compact header
                        if (lastScrollY > 50) {
                            header.classList.add('scrolled');
                        } else {
                            header.classList.remove('scrolled');
                        }

                        // Home page: transparent → solid header transition
                        if (isHomePage) {
                            var heroHeight = window.innerHeight * 0.65;
                            if (lastScrollY > heroHeight) {
                                document.body.classList.add('header-solid');
                            } else {
                                document.body.classList.remove('header-solid');
                            }
                        }

                        ticking = false;
                    });
                    ticking = true;
                }
            }

            window.addEventListener('scroll', onScroll, { passive: true });
            // Run once on load
            onScroll();
        })();
    </script>
