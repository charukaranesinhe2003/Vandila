<?php
// Ensure session is started and user is client
if (!isset($_SESSION['user_id']) || (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'ADMIN')) {
    header("Location: login.php");
    exit();
}

$clientName = $_SESSION['user_name'] ?? 'Client';
$profilePhoto = $_SESSION['profile_photo'] ?? '';
$avatarUrl = $profilePhoto ? $profilePhoto : 'https://ui-avatars.com/api/?name=' . urlencode($clientName) . '&background=0b2559&color=fff';
require_once __DIR__ . '/../../helpers/BannerHelper.php';
$bannerData = BannerHelper::getBanner('client-dashboard', 'Welcome', 'Your Travel Dashboard', 'Manage bookings, payments, quotes and travel plans in one place.', 'assets/images/dashboard-hero-new.webp');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - J Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/banner-runtime.css') : 'assets/css/banner-runtime.css'); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/banner-shade.css') : 'assets/css/banner-shade.css'); ?>">
    <style>
        .welcome-banner {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.85) 0%, rgba(30, 58, 138, 0.85) 100%);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: white;
            border-radius: 20px;
            padding: 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 35px;
            box-shadow: 0 10px 30px -10px rgba(30, 58, 138, 0.4);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .welcome-banner::before {
            content: '';
            position: absolute;
            top: 0; right: 0; bottom: 0; left: 0;
            background: url('assets/images/pattern.svg') center/cover opacity(0.05);
            pointer-events: none;
        }
        .welcome-text {
            position: relative;
            z-index: 1;
        }
        .welcome-text h2 {
            margin: 0 0 12px 0;
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .welcome-text p {
            margin: 0;
            color: #94a3b8;
            font-size: 1.1rem;
            max-width: 500px;
            line-height: 1.5;
        }
        .welcome-avatar {
            width: 120px;
            height: 120px;
            border-radius: 12px;
            border: 2px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 0 20px 5px rgba(255, 255, 255, 0.15), inset 0 0 15px rgba(255, 255, 255, 0.2);
            object-fit: cover;
            position: relative;
            z-index: 1;
        }
        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }
        .quick-action-card {
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 16px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
            transition: var(--transition);
            text-decoration: none;
            color: var(--text-dark);
            display: block;
            border: 1px solid rgba(255, 255, 255, 0.7);
            position: relative;
            overflow: hidden;
        }
        .quick-action-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 3px;
            background: transparent;
            transition: var(--transition);
        }
        .quick-action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.1);
            background: rgba(255, 255, 255, 0.6);
            border-color: rgba(255, 255, 255, 0.9);
        }
        .quick-action-card:hover::after {
            background: var(--primary-blue);
        }
        .quick-action-card.green:hover::after {
            background: var(--accent-green);
        }
        .quick-action-icon {
            width: 64px;
            height: 64px;
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(5px);
            color: var(--primary-blue);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 20px auto;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }
        .quick-action-card:hover .quick-action-icon {
            background: var(--primary-blue);
            color: white;
            transform: scale(1.05);
        }
        .quick-action-card.green:hover .quick-action-icon {
            background: var(--accent-green);
            color: white;
        }
        .quick-action-title {
            font-weight: 700;
            margin-bottom: 8px;
            font-size: 1.1rem;
            color: var(--text-dark);
        }
        .quick-action-desc {
            font-size: 0.9rem;
            color: var(--text-gray);
            line-height: 1.4;
        }
    </style>
</head>
<body>

<div class="dashboard-layout">
    
    <!-- Client Sidebar -->
    <?php include __DIR__ . '/../partials/client_sidebar.php'; ?>

    <!-- Main Area -->
    <div class="main-area">
        
        <!-- Topbar -->
        <?php 
        $pageTitle = 'Dashboard';
        include __DIR__ . '/../partials/client_topbar.php'; 
        ?>
        
        <!-- Dashboard Content -->
        <main class="dashboard-content">
            <div class="content-wrapper">
                
                <!-- Welcome Banner -->
                <?php if ($bannerData['has_custom']) echo BannerHelper::renderBannerCSS('client-dashboard', $bannerData, '.welcome-banner'); ?>
                <div class="welcome-banner">
                    <div class="welcome-text">
                        <h2>Welcome back, <?php echo htmlspecialchars(explode(' ', trim($clientName))[0]); ?>!</h2>
                        <p>Ready for your next adventure? Here's an overview of your travel plans.</p>
                    </div>
                    <div>
                        <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Profile" class="welcome-avatar">
                    </div>
                </div>

                <!-- KPI Cards -->
                <div class="kpi-grid">
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon blue"><i class="far fa-file-alt"></i></div>
                            <span class="kpi-title">Quotes Requested</span>
                        </div>
                        <div class="kpi-value"><?php echo $dashboardData['total_quotes'] ?? 0; ?></div>
                    </div>
                    
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon green"><i class="fas fa-check-circle"></i></div>
                            <span class="kpi-title">Confirmed Quotes</span>
                        </div>
                        <div class="kpi-value"><?php echo $dashboardData['confirmed_quotes'] ?? 0; ?></div>
                    </div>
                    
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon orange"><i class="far fa-calendar-check"></i></div>
                            <span class="kpi-title">Total Bookings</span>
                        </div>
                        <div class="kpi-value"><?php echo $dashboardData['total_bookings'] ?? 0; ?></div>
                    </div>
                    
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon blue"><i class="fas fa-suitcase-rolling"></i></div>
                            <span class="kpi-title">Upcoming Tours</span>
                        </div>
                        <div class="kpi-value"><?php echo $dashboardData['upcoming_tours'] ?? 0; ?></div>
                    </div>
                </div>

                <div class="page-header" style="margin-top: 20px;">
                    <div class="page-title">
                        <h3>Quick Actions</h3>
                    </div>
                </div>

                <!-- Quick Actions Grid -->
                <div class="quick-actions-grid">
                    <a href="customize-tour.php" class="quick-action-card green">
                        <div class="quick-action-icon"><i class="fas fa-map-marked-alt"></i></div>
                        <div class="quick-action-title">Request Custom Tour</div>
                        <div class="quick-action-desc">Build your dream itinerary</div>
                    </a>
                    
                    <a href="tours.php" class="quick-action-card">
                        <div class="quick-action-icon"><i class="fas fa-globe-asia"></i></div>
                        <div class="quick-action-title">Browse Tours</div>
                        <div class="quick-action-desc">Explore ready-made packages</div>
                    </a>
                    
                    <a href="client_quotes.php" class="quick-action-card">
                        <div class="quick-action-icon"><i class="far fa-file-alt"></i></div>
                        <div class="quick-action-title">My Quotes</div>
                        <div class="quick-action-desc">Review and confirm quotes</div>
                    </a>
                    
                    <a href="client_bookings.php" class="quick-action-card">
                        <div class="quick-action-icon"><i class="far fa-calendar-check"></i></div>
                        <div class="quick-action-title">My Bookings</div>
                        <div class="quick-action-desc">Manage your reservations</div>
                    </a>
                    
                    <a href="client_wishlist.php" class="quick-action-card">
                        <div class="quick-action-icon"><i class="far fa-heart"></i></div>
                        <div class="quick-action-title">Wishlist</div>
                        <div class="quick-action-desc">View saved tours</div>
                    </a>
                    
                    <a href="profile.php" class="quick-action-card">
                        <div class="quick-action-icon"><i class="far fa-user"></i></div>
                        <div class="quick-action-title">Edit Profile</div>
                        <div class="quick-action-desc">Update personal details</div>
                    </a>
                </div>

                <!-- Main Layout Grid -->
                <div class="main-grid">
                    <!-- LEFT COLUMN -->
                    <div class="left-col">
                        <div class="card">
                            <div class="card-header">
                                <h3>Recent Quote Requests</h3>
                                <a href="client_quotes.php" class="btn-outline-blue" style="font-size: 0.85rem; padding: 6px 12px;">View All</a>
                            </div>
                            <div class="card-body" style="padding: 0;">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Destination</th>
                                                <th>Dates</th>
                                                <th>Status</th>
                                                <th>Requested On</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($dashboardData['recent_quotes'])): ?>
                                                <tr>
                                                    <td colspan="4" style="text-align: center; padding: 30px; color: #64748b;">
                                                        <i class="far fa-folder-open" style="font-size: 2rem; margin-bottom: 10px; display: block; color: #cbd5e1;"></i>
                                                        No recent quotes found.<br>
                                                        <a href="customize-tour.php" style="color: var(--primary-blue); font-weight: 500; text-decoration: none; display: inline-block; margin-top: 10px;">Request a Quote</a>
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <?php foreach ($dashboardData['recent_quotes'] as $quote): ?>
                                                    <tr>
                                                        <td>
                                                            <div style="font-weight: 600; color: #1e293b;"><?php echo htmlspecialchars($quote['destination'] ?? 'Custom Tour'); ?></div>
                                                        </td>
                                                        <td style="color: #64748b; font-size: 0.9rem;">
                                                            <?php echo date('M d, Y', strtotime($quote['start_date'])); ?>
                                                        </td>
                                                        <td>
                                                            <?php 
                                                            $statusClass = 'status-pending';
                                                            if ($quote['status'] === 'DRAFT') $statusClass = 'status-draft';
                                                            else if ($quote['status'] === 'ACCEPTED') $statusClass = 'status-confirmed';
                                                            else if ($quote['status'] === 'REJECTED' || $quote['status'] === 'EXPIRED') $statusClass = 'status-cancelled';
                                                            ?>
                                                            <span class="status-badge <?php echo $statusClass; ?>">
                                                                <?php echo str_replace('_', ' ', $quote['status']); ?>
                                                            </span>
                                                        </td>
                                                        <td style="color: #64748b; font-size: 0.9rem;">
                                                            <?php echo date('M d, Y', strtotime($quote['created_at'])); ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- RIGHT COLUMN -->
                    <div class="right-col">
                        <div class="card">
                            <div class="card-header">
                                <h3>Recent Bookings</h3>
                                <a href="client_bookings.php" class="btn-outline-blue" style="font-size: 0.85rem; padding: 6px 12px;">View All</a>
                            </div>
                            <div class="card-body" style="padding: 0;">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Tour</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($dashboardData['recent_bookings'])): ?>
                                                <tr>
                                                    <td colspan="2" style="text-align: center; padding: 30px; color: #64748b;">
                                                        <i class="far fa-calendar-times" style="font-size: 2rem; margin-bottom: 10px; display: block; color: #cbd5e1;"></i>
                                                        No recent bookings.
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <?php foreach ($dashboardData['recent_bookings'] as $booking): ?>
                                                    <tr>
                                                        <td>
                                                            <div style="font-weight: 600; color: #1e293b;"><?php echo htmlspecialchars($booking['tour_name']); ?></div>
                                                            <div style="color: #64748b; font-size: 0.85rem;"><?php echo date('M d, Y', strtotime($booking['travel_date'])); ?></div>
                                                        </td>
                                                        <td>
                                                            <?php 
                                                            $bStatusClass = 'status-pending';
                                                            if ($booking['booking_status'] === 'Draft') $bStatusClass = 'status-draft';
                                                            else if ($booking['booking_status'] === 'Confirmed') $bStatusClass = 'status-confirmed';
                                                            else if ($booking['booking_status'] === 'Cancelled') $bStatusClass = 'status-cancelled';
                                                            ?>
                                                            <span class="status-badge <?php echo $bStatusClass; ?>">
                                                                <?php echo htmlspecialchars($booking['booking_status']); ?>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<script>
    // Mobile menu toggle
    document.querySelector('.menu-toggle').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('active');
    });
</script>
<script src="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/js/banner-runtime.js') : 'assets/js/banner-runtime.js'); ?>" defer></script>

</body>
</html>
