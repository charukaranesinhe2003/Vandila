<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-logo" style="text-align: center; margin-bottom: 30px; padding-top: 10px;">
        <a href="index.php">
            <img src="assets/images/logo.png" alt="J Tours" style="max-width: 180px; width: 100%; height: auto; margin: 0 auto; display: block;">
        </a>
    </div>
    <div class="sidebar-nav">
        <a href="index.php" class="nav-item"><i class="fas fa-home"></i> Home</a>
        <a href="client_dashboard.php" class="nav-item <?php echo ($currentPage == 'client_dashboard.php') ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="tours.php" class="nav-item <?php echo ($currentPage == 'tours.php') ? 'active' : ''; ?>"><i class="fas fa-map-marked-alt"></i> Tour Packages</a>
        <a href="client_bookings.php" class="nav-item <?php echo ($currentPage == 'client_bookings.php' || $currentPage == 'book_tour.php' || $currentPage == 'client_booking_details.php') ? 'active' : ''; ?>"><i class="far fa-calendar-check"></i> My Bookings</a>
        <a href="client_payments.php" class="nav-item <?php echo ($currentPage == 'client_payments.php') ? 'active' : ''; ?>"><i class="far fa-credit-card"></i> Paid Tours</a>
        <a href="client_quotes.php" class="nav-item <?php echo ($currentPage == 'client_quotes.php') ? 'active' : ''; ?>"><i class="far fa-file-alt"></i> My Quotes</a>
        <a href="customize-tour.php" class="nav-item <?php echo ($currentPage == 'customize-tour.php') ? 'active' : ''; ?>"><i class="far fa-edit"></i> Customize Tour</a>
        <a href="client_wishlist.php" class="nav-item <?php echo ($currentPage == 'client_wishlist.php') ? 'active' : ''; ?>"><i class="far fa-heart"></i> Wishlist</a>
        <div class="nav-divider"></div>
        <a href="logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
    
    <div class="sidebar-cards">
        <div class="promo-card green">
            <img src="assets/images/dashboard-hero-new.webp" alt="Explore">
            <h4>Need travel inspiration?</h4>
            <p>Explore popular destinations and get ideas for your next unforgettable journey.</p>
            <button class="btn-green-sm" onclick="window.location.href='tours.php';" style="width: 100%; font-size: 0.85rem; padding: 10px;">Explore Tours</button>
        </div>
        <div class="promo-card blue">
            <i class="fas fa-headset" style="font-size: 2rem; color: var(--primary-blue); margin-bottom: 10px;"></i>
            <h4>Need Help?</h4>
            <p>Our travel experts are here to assist you 24/7.</p>
            <button class="btn-outline-blue" onclick="window.location.href='contact.php';" style="width: 100%; font-size: 0.85rem; padding: 10px;">Contact Support</button>
        </div>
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
