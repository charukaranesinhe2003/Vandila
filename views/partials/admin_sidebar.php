<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
?>
<aside class="sidebar">
    <div class="sidebar-logo">
        <a href="index.php"><img src="assets/images/logo.png" alt="Vandila"></a>
    </div>
    
    <div class="sidebar-nav">
        <a href="admin_dashboard.php" class="nav-item <?php echo ($currentPage == 'admin_dashboard.php') ? 'active' : ''; ?>"><i class="fas fa-home"></i> Dashboard</a>
        <a href="admin_ai_importer.php" class="nav-item <?= strpos($requestUri, 'admin_ai_importer') !== false ? 'active' : '' ?>"><i class="fas fa-robot"></i> AI Importer</a>
        <a href="admin_tours.php" class="nav-item <?php echo ($currentPage == 'admin_tours.php') ? 'active' : ''; ?>"><i class="fas fa-map"></i> Tours</a>
        <a href="admin_tour_categories.php" class="nav-item <?php echo ($currentPage == 'admin_tour_categories.php') ? 'active' : ''; ?>"><i class="fas fa-tags"></i> Tour Categories</a>
        <a href="admin_accounts.php" class="nav-item <?php echo ($currentPage == 'admin_accounts.php') ? 'active' : ''; ?>"><i class="fas fa-user-shield"></i> Admin Accounts</a>
        <a href="admin_hotels.php" class="nav-item <?php echo ($currentPage == 'admin_hotels.php') ? 'active' : ''; ?>"><i class="fas fa-bed"></i> Hotels</a>
        <a href="admin_hotel_offers.php" class="nav-item <?php echo ($currentPage == 'admin_hotel_offers.php') ? 'active' : ''; ?>"><i class="fas fa-file-contract"></i> Hotel Offers</a>
        <a href="admin_bookings.php" class="nav-item <?php echo ($currentPage == 'admin_bookings.php') ? 'active' : ''; ?>"><i class="far fa-calendar-check"></i> Bookings</a>
        <a href="admin_destinations.php" class="nav-item <?= strpos($requestUri, 'admin_destinations') !== false ? 'active' : '' ?>">
            <i class="fas fa-map-marker-alt"></i> <span>Destinations</span>
        </a>
        <a href="admin_places.php" class="nav-item <?= strpos($requestUri, 'admin_places') !== false ? 'active' : '' ?>">
            <i class="fas fa-camera"></i> <span>Places & Activities</span>
        </a>
        <a href="admin_stories.php" class="nav-item <?= strpos($requestUri, 'admin_stories') !== false ? 'active' : '' ?>"><i class="far fa-images"></i> Stories</a>
        <a href="admin_gallery_images.php" class="nav-item <?php echo ($currentPage == 'admin_gallery_images.php') ? 'active' : ''; ?>"><i class="far fa-image"></i> Gallery Images</a>
        <a href="admin_experiences.php" class="nav-item <?php echo ($currentPage == 'admin_experiences.php') ? 'active' : ''; ?>"><i class="far fa-star"></i> Experiences</a>
        <a href="admin_reports.php" class="nav-item <?php echo ($currentPage == 'admin_reports.php') ? 'active' : ''; ?>"><i class="fas fa-chart-bar"></i> Reports</a>
        <a href="admin_contact_messages.php" class="nav-item <?php echo ($currentPage == 'admin_contact_messages.php') ? 'active' : ''; ?>"><i class="far fa-envelope"></i> Contact Messages</a>
        <a href="admin_newsletter.php" class="nav-item <?php echo ($currentPage == 'admin_newsletter.php') ? 'active' : ''; ?>"><i class="fas fa-paper-plane"></i> Newsletters</a>
        <a href="admin_page_banners.php" class="nav-item <?= strpos($requestUri, 'admin_page_banners') !== false ? 'active' : '' ?>"><i class="fas fa-image"></i> Page Banners</a>
    </div>
</aside>

<div class="sidebar-overlay"></div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.querySelector('.menu-toggle');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    if (toggleBtn && sidebar && overlay) {
        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        });
        
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        });
    }
});
</script>
<script src="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/js/dashboard-responsive.js') : 'assets/js/dashboard-responsive.js'); ?>" defer></script>
