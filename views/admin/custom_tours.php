<?php
// views/admin/custom_tours.php
$adminName = $_SESSION['user_name'] ?? 'Jaliya Weerasinghe';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Custom Tours - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    <style>
        .full-width-card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            margin-top: 20px;
            overflow: hidden;
        }
        .full-width-card .card-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>

<div class="dashboard-layout">
    
    <!-- Admin Sidebar -->
    <?php include __DIR__ . '/../partials/admin_sidebar.php'; ?>

    <!-- Main Area -->
    <div class="main-area">
        
        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle"><i class="fas fa-bars"></i></button>
                <div class="breadcrumb">
                    <i class="fas fa-home"></i> Admin Dashboard / <span>Custom Tour Requests</span>
                </div>
            </div>
            
            <div class="topbar-center">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search bookings, clients, tours...">
                </div>
            </div>
            
            <div class="topbar-right">

                <a href="profile.php" class="user-profile" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="user-avatar">
                        <?php 
                        $adminName = $_SESSION['user_name'] ?? 'Administrator';
                        $profilePhoto = $_SESSION['profile_photo'] ?? '';
                        $avatarUrl = $profilePhoto ? $profilePhoto : 'https://ui-avatars.com/api/?name=' . urlencode($adminName) . '&background=0b2559&color=fff';
                        ?>
                        <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <div class="user-info">
                        <span class="user-name"><?php echo htmlspecialchars($adminName); ?></span>
                        <span class="user-id">Administrator</span>
                    </div>
                    <i class="fas fa-chevron-down" style="font-size: 0.8rem; color: var(--text-gray); margin-left: 5px;"></i>
                </a>
                <a href="logout.php" class="icon-btn" title="Logout" style="color: #ef4444; border: 1px solid #fee2e2; background: #fef2f2; margin-left: 15px; text-decoration: none; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>
        
        <!-- Dashboard Content -->
        <main class="dashboard-content">
            <div class="content-wrapper">
                
                <?php if (!empty($success)): ?>
                    <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500;">
                        <i class="fas fa-check-circle" style="margin-right: 8px;"></i> <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($error)): ?>
                    <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500;">
                        <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Page Header -->
                <div class="page-header">
                    <div class="page-title">
                        <h2>Manage Custom Tour Requests</h2>
                        <p>Review incoming requests, update statuses, and draft budget quotes.</p>
                    </div>
                </div>

                <!-- Custom Tour Requests Table -->
                <div class="full-width-card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="far fa-clipboard"></i> All Custom Tour Requests</h3>
                        <button class="btn-blue-sm" style="width: auto; margin-right: 10px;" onclick="openFormOptionsModal()"><i class="fas fa-sliders-h"></i> Edit Form Options</button>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="table-responsive">
                            <table style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Client</th>
                                        <th>Destination</th>
                                        <th>Travel Dates</th>
                                        <th>Travelers</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($requests)): ?>
                                        <?php foreach ($requests as $req): ?>
                                            <?php 
                                                // Determine badge class
                                                $badgeClass = 'orange'; // default PENDING_REVIEW
                                                if ($req['status'] == 'QUOTE_DRAFTED') $badgeClass = 'blue';
                                                if ($req['status'] == 'AWAITING_CONFIRMATION') $badgeClass = 'purple';
                                                if ($req['status'] == 'CONFIRMED') $badgeClass = 'green';
                                                
                                                // Format dates
                                                $start = date('d M', strtotime($req['start_date']));
                                                $end = date('d M', strtotime($req['end_date']));
                                                $year = date('Y', strtotime($req['start_date']));
                                                
                                                // Get appropriate image
                                                $destImage = 'assets/images/srilanka.webp';
                                                if (stripos($req['destination'], 'india') !== false) $destImage = 'assets/images/india.webp';
                                                else if (stripos($req['destination'], 'maldives') !== false) $destImage = 'assets/images/maldives.webp';
                                            ?>
                                            <tr>
                                                <td style="color: var(--text-gray);">#<?php echo $req['id']; ?></td>
                                                <td>
                                                    <div class="client-cell">
                                                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($req['full_name']); ?>&background=random" class="client-avatar">
                                                        <div class="client-info">
                                                            <strong><?php echo htmlspecialchars($req['full_name']); ?></strong>
                                                            <span><?php echo htmlspecialchars($req['email']); ?></span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="dest-cell">
                                                        <img src="<?php echo $destImage; ?>" class="dest-img" onerror="this.onerror=null; this.src='assets/images/srilanka.webp';">
                                                        <span style="<?php echo (strlen($req['destination']) > 15) ? 'font-weight: 500;' : ''; ?>">
                                                            <?php echo htmlspecialchars($req['destination']); ?>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td style="font-size: 0.75rem;"><?php echo "$start - $end<br>$year"; ?></td>
                                                <td><i class="far fa-user"></i> <?php echo (int)$req['adults']; ?><br><span style="font-size: 0.7rem; color: var(--text-gray);">Adults</span></td>
                                                <td><span class="badge <?php echo $badgeClass; ?>"><?php echo str_replace('_', ' ', $req['status']); ?></span></td>
                                                <td>
                                                    <div style="display: flex; gap: 5px;">
                                                        <button class="btn-outline-sm toggle-details-btn" data-id="<?php echo $req['id']; ?>" style="padding: 4px 8px; font-size: 0.75rem;"><i class="fas fa-eye"></i> Details</button>
                                                        <?php if ($req['status'] === 'PENDING_REVIEW'): ?>
                                                            <a href="admin_quote_builder.php?request_id=<?php echo $req['id']; ?>" class="btn-green-sm" style="text-decoration:none; padding: 4px 8px; font-size: 0.75rem;"><i class="far fa-edit"></i> Quote</a>
                                                        <?php else: ?>
                                                            <a href="admin_quote_builder.php?request_id=<?php echo $req['id']; ?>" class="btn-blue-sm" style="text-decoration:none; padding: 4px 8px; font-size: 0.75rem;"><i class="far fa-edit"></i> Edit Quote</a>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!-- Collapsible Details Row -->
                                            <tr id="details-<?php echo $req['id']; ?>" class="details-row" style="display: none; background: #f8fafc;">
                                                <td colspan="7" style="padding: 20px;">
                                                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; font-size: 0.85rem;">
                                                        <div>
                                                            <strong style="color:var(--text-dark); display:block; margin-bottom:10px;">Travel Preferences</strong>
                                                            <p style="margin: 0 0 5px 0;"><strong>Route:</strong> <?php echo htmlspecialchars($req['route']); ?></p>
                                                            <p style="margin: 0 0 5px 0;"><strong>Category:</strong> <?php echo htmlspecialchars($req['tour_category']); ?></p>
                                                            <p style="margin: 0 0 5px 0;"><strong>Duration:</strong> <?php echo $req['duration_days']; ?> Days</p>
                                                        </div>
                                                        <div>
                                                            <strong style="color:var(--text-dark); display:block; margin-bottom:10px;">Accommodation & Transport</strong>
                                                            <p style="margin: 0 0 5px 0;"><strong>Hotel:</strong> <?php echo htmlspecialchars($req['hotel_category']); ?></p>
                                                            <p style="margin: 0 0 5px 0;"><strong>Room:</strong> <?php echo htmlspecialchars($req['room_type']); ?></p>
                                                            <p style="margin: 0 0 5px 0;"><strong>Transport:</strong> <?php echo htmlspecialchars($req['transport_preference']); ?></p>
                                                        </div>
                                                        <div>
                                                            <strong style="color:var(--text-dark); display:block; margin-bottom:10px;">Additional Requirements</strong>
                                                            <p style="margin: 0 0 5px 0;"><strong>Meals:</strong> <?php echo htmlspecialchars($req['meal_plan']); ?></p>
                                                            <p style="margin: 0 0 5px 0;"><strong>Language:</strong> <?php echo htmlspecialchars($req['preferred_language']); ?></p>
                                                            <p style="margin: 0 0 5px 0;"><strong>Pickup:</strong> <?php echo htmlspecialchars($req['pickup_location']); ?></p>
                                                        </div>
                                                        <div>
                                                            <strong style="color:var(--text-dark); display:block; margin-bottom:10px;">Activities & Budget</strong>
                                                            <p style="margin: 0 0 5px 0;"><strong>Activities:</strong> 
                                                                <?php 
                                                                    $acts = json_decode($req['activities'], true);
                                                                    echo (!empty($acts) && is_array($acts)) ? implode(', ', $acts) : 'None';
                                                                ?>
                                                            </p>
                                                            <p style="margin: 0 0 5px 0;"><strong>Special Requests:</strong> <?php echo nl2br(htmlspecialchars($req['special_requests'])); ?></p>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="7" style="text-align: center; padding: 20px;">No custom tour requests found.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            
            <footer style="margin-top: 40px; padding-top: 20px; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; font-size: 0.8rem; color: var(--text-gray);">
                <div>© 2024 Vandila (Pvt) Ltd. All Rights Reserved. | Developed by <a href="https://chandila.site" target="_blank" style="color: inherit; text-decoration: none; font-weight: 600;">CHANDILA</a></div>
                <div>Crafting unforgettable journeys, just for you. <i class="fas fa-plane" style="color: var(--accent-green); margin-left: 5px;"></i></div>
            </footer>
        </main>
    </div>
</div>

<?php include __DIR__ . '/partials/form_options_modal.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtns = document.querySelectorAll('.toggle-details-btn');
    toggleBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const reqId = this.getAttribute('data-id');
            const detailsRow = document.getElementById('details-' + reqId);
            if (detailsRow.style.display === 'none') {
                detailsRow.style.display = 'table-row';
                this.innerHTML = '<i class="fas fa-eye-slash"></i> Hide';
                this.classList.remove('btn-outline-sm');
                this.classList.add('btn-blue-sm');
            } else {
                detailsRow.style.display = 'none';
                this.innerHTML = '<i class="fas fa-eye"></i> Details';
                this.classList.remove('btn-blue-sm');
                this.classList.add('btn-outline-sm');
            }
        });
    });
});
</script>

</body>
</html>
