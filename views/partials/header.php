<?php
// Function to determine if a menu item is active based on current page
$current_page = basename($_SERVER['PHP_SELF']);
if (!function_exists('isActive')) {
    function isActive($page, $current_page) {
        return ($page == $current_page) ? 'active' : '';
    }
}
if (!function_exists('vt_asset_url')) {
    function vt_asset_url(string $relativePath): string {
        $normalized = ltrim(str_replace('\\', '/', $relativePath), '/');
        $absolute = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized);
        $version = is_file($absolute) ? (string) filemtime($absolute) : '1';
        return $normalized . '?v=' . $version;
    }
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
    <?php include __DIR__ . '/favicon.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>
    <link rel="stylesheet" href="<?php echo htmlspecialchars(vt_asset_url('assets/css/vandila.css')); ?>">
    <?php if (!empty($extra_css) && is_array($extra_css)): ?>
        <?php foreach ($extra_css as $cssFile): ?>
            <link rel="stylesheet" href="<?php echo htmlspecialchars(vt_asset_url($cssFile)); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars(vt_asset_url('assets/css/responsive.css')); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(vt_asset_url('assets/css/banner-runtime.css')); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(vt_asset_url('assets/css/banner-shade.css')); ?>">
</head>
<body<?php echo !empty($body_class) ? ' class="' . htmlspecialchars($body_class) . '"' : ''; ?>>

    <!-- Main Header -->
    <header class="main-header" id="mainHeader">
        <div class="container header-inner">
            <a href="index.php" class="logo">
                <img src="assets/images/logo2.png" alt="Vandila Tours Logo" class="logo-transparent" width="168" height="95" decoding="async">
                <img src="assets/images/logo.png" alt="Vandila Tours Logo" class="logo-solid" width="168" height="95" decoding="async">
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
        (function() {
            var header = document.getElementById('mainHeader');
            if (!header) return;
            var isHomePage = document.body.classList.contains('page-home');
            var lastScrollY = 0;
            var ticking = false;

            function onScroll() {
                lastScrollY = window.scrollY || window.pageYOffset || 0;
                if (!ticking) {
                    requestAnimationFrame(function() {
                        header.classList.toggle('scrolled', lastScrollY > 50);
                        if (isHomePage) {
                            document.body.classList.toggle('header-solid', lastScrollY > window.innerHeight * 0.65);
                        }
                        ticking = false;
                    });
                    ticking = true;
                }
            }

            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        })();
    </script>
