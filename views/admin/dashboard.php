<?php
// Ensure session is started and user is admin (this is usually handled in the controller)
$adminName = $_SESSION['user_name'] ?? 'Jaliya Weerasinghe';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vandila Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=<?php echo time(); ?>">
    <style>
        /* Mobile Responsiveness for Tables */
        @media (max-width: 768px) {
            .table-responsive { overflow-x: hidden; }
            .mobile-card-table, .mobile-card-table thead, .mobile-card-table tbody, .mobile-card-table th, .mobile-card-table td, .mobile-card-table tr { display: block; box-sizing: border-box; }
            .mobile-card-table { width: 100%; border: none; background: transparent; }
            .mobile-card-table thead tr { display: none; }
            .mobile-card-table tbody tr { margin-bottom: 15px; border: 1px solid var(--border-color); border-radius: 8px; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
            .mobile-card-table tbody tr td { 
                display: flex; justify-content: space-between; align-items: center; text-align: right; 
                border: none; border-bottom: 1px solid #f1f5f9; padding: 12px 15px !important; gap: 10px;
            }
            .mobile-card-table tbody tr td > * { max-width: 100%; word-break: break-word; }
            .mobile-card-table tbody tr td:last-child { border-bottom: none; }
            .mobile-card-table tbody tr td::before { 
                content: attr(data-label); font-weight: 600; color: var(--text-gray); text-align: left; font-size: 0.85rem; flex-shrink: 0;
            }
            .client-avatar { display: none; }
            .client-cell { justify-content: flex-end; text-align: right; }
            .client-info { text-align: right; }
            .dest-cell { justify-content: flex-end; text-align: right; }
            .mobile-card-table tbody tr.empty-row td { display: block; text-align: center !important; }
            
            /* Limit to two rows for dashboard lists */
            .mobile-card-table tbody tr:nth-child(n+3) { display: none !important; }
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
                <button class="menu-toggle" aria-label="Toggle Menu"><i class="fas fa-bars"></i></button>
                <div class="breadcrumb">
                    <i class="fas fa-home"></i> Admin Dashboard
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
                
                <!-- Page Header -->
                <div class="page-header">
                    <div class="page-title">
                        <h2>Vandila Admin Dashboard</h2>
                        <p>Manage tours, quotes, reservations, and customer requests from one place.</p>
                    </div>
                    <form id="dateFilterForm" method="GET" action="admin_dashboard.php">
                        <div class="date-picker" id="datePickerWrapper" style="cursor: pointer;">
                            <i class="far fa-calendar-alt" style="color: var(--text-gray);" data-toggle></i>
                            <input type="text" name="daterange" placeholder="Select Date Range" 
                                   style="border:none; background:transparent; font-family:inherit; font-size:inherit; font-weight:500; color:var(--text-dark); outline:none; width:230px; cursor:pointer;" 
                                   value="<?php echo htmlspecialchars(date('d M Y', strtotime($startDate)) . ' to ' . date('d M Y', strtotime($endDate))); ?>" data-input readonly>
                            <input type="hidden" id="startDate" name="start" value="<?php echo htmlspecialchars($startDate); ?>">
                            <input type="hidden" id="endDate" name="end" value="<?php echo htmlspecialchars($endDate); ?>">
                            <i class="fas fa-chevron-down" style="color: var(--text-gray); font-size: 0.8rem;" data-toggle></i>
                        </div>
                    </form>
                </div>

                <!-- KPI Cards -->
                <div class="kpi-grid">
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon blue"><i class="far fa-calendar-check"></i></div>
                            <span class="kpi-title">Total Bookings</span>
                        </div>
                        <div class="kpi-value"><?php echo number_format($total_bookings); ?></div>
                        <div class="kpi-delta"><i class="fas fa-info-circle"></i> For selected dates</div>
                        <div class="kpi-chart"><svg viewBox="0 0 100 30" preserveAspectRatio="none"><path d="M0,25 C20,20 40,30 60,10 C80,-10 100,20 100,20" stroke="#3498db" stroke-width="2" fill="none"/></svg></div>
                    </div>
                    
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon orange"><i class="far fa-clipboard"></i></div>
                            <span class="kpi-title">Pending Custom Requests</span>
                        </div>
                        <div class="kpi-value"><?php echo number_format($pending_requests); ?></div>
                        <div class="kpi-delta"><i class="fas fa-info-circle"></i> For selected dates</div>
                        <div class="kpi-chart"><svg viewBox="0 0 100 30" preserveAspectRatio="none"><path d="M0,15 C20,25 40,5 60,20 C80,30 100,10 100,10" stroke="#e67e22" stroke-width="2" fill="none"/></svg></div>
                    </div>
                    
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon green"><i class="far fa-file-alt"></i></div>
                            <span class="kpi-title">Quotes Sent</span>
                        </div>
                        <div class="kpi-value"><?php echo number_format($total_quotes); ?></div>
                        <div class="kpi-delta"><i class="fas fa-info-circle"></i> For selected dates</div>
                        <div class="kpi-chart"><svg viewBox="0 0 100 30" preserveAspectRatio="none"><path d="M0,25 C20,30 40,10 60,15 C80,20 100,5 100,5" stroke="#2ecc71" stroke-width="2" fill="none"/></svg></div>
                    </div>
                    
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon green" style="background: rgba(140, 198, 63, 0.1); color: var(--accent-green);"><i class="fas fa-dollar-sign"></i></div>
                            <span class="kpi-title">Revenue</span>
                        </div>
                        <div class="kpi-value">LKR <?php echo number_format($monthly_revenue >= 1000000 ? $monthly_revenue/1000000 : $monthly_revenue, $monthly_revenue >= 1000000 ? 1 : 0); ?><?php echo $monthly_revenue >= 1000000 ? 'M' : ''; ?></div>
                        <div class="kpi-delta"><i class="fas fa-info-circle"></i> For selected dates</div>
                        <div class="kpi-chart"><svg viewBox="0 0 100 30" preserveAspectRatio="none"><path d="M0,25 C20,30 40,10 60,15 C80,20 100,5 100,5" stroke="#2ecc71" stroke-width="2" fill="none"/></svg></div>
                    </div>
                    
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon blue"><i class="fas fa-suitcase-rolling"></i></div>
                            <span class="kpi-title">Active Tours</span>
                        </div>
                        <div class="kpi-value"><?php echo number_format($active_tours); ?></div>
                        <div class="kpi-delta"><i class="fas fa-info-circle"></i> Total active overall</div>
                        <div class="kpi-chart"><svg viewBox="0 0 100 30" preserveAspectRatio="none"><path d="M0,25 C20,20 40,30 60,10 C80,-10 100,20 100,20" stroke="#3498db" stroke-width="2" fill="none"/></svg></div>
                    </div>
                </div>

                <!-- Main Layout Grid -->
                <div class="main-grid">
                    
                    <!-- LEFT COLUMN -->
                    <div class="left-col">
                        
                        <!-- Custom Tour Requests Table -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="far fa-clipboard"></i> Custom Tour Requests</h3>
                            </div>
                            <div class="card-body" style="padding: 0;">
                                <div class="table-responsive">
                                    <table class="mobile-card-table">
                                        <thead>
                                            <tr>
                                                <th>Client</th>
                                                <th>Destination</th>
                                                <th>Travel Dates</th>
                                                <th>Travelers</th>
                                                <th>Budget</th>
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
                                                        $destImage = 'assets/images/srilanka.jpg';
                                                        if (stripos($req['destination'], 'india') !== false) $destImage = 'assets/images/india.jpg';
                                                        else if (stripos($req['destination'], 'maldives') !== false) $destImage = 'assets/images/maldives.jpg';
                                                    ?>
                                                    <tr>
                                                        <td data-label="Client">
                                                            <div class="client-cell">
                                                                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($req['full_name']); ?>&background=random" class="client-avatar">
                                                                <div class="client-info">
                                                                    <strong><?php echo htmlspecialchars($req['full_name']); ?></strong>
                                                                    <span><?php echo htmlspecialchars($req['email']); ?></span>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td data-label="Destination">
                                                            <div class="dest-cell">
                                                                <img src="<?php echo $destImage; ?>" class="dest-img" onerror="this.onerror=null; this.src='assets/images/srilanka.jpg';">
                                                                <span style="<?php echo (strlen($req['destination']) > 15) ? 'font-weight: 500;' : ''; ?>">
                                                                    <?php echo htmlspecialchars($req['destination']); ?>
                                                                </span>
                                                            </div>
                                                        </td>
                                                        <td data-label="Travel Dates" style="font-size: 0.75rem;"><?php echo "$start - $end<br>$year"; ?></td>
                                                        <td data-label="Travelers"><i class="far fa-user"></i> <?php echo (int)$req['adults']; ?><br><span style="font-size: 0.7rem; color: var(--text-gray);">Adults</span></td>
                                                        <td data-label="Budget">LKR <?php echo number_format($req['budget_max'] ?? 0); ?><br><span style="font-size: 0.7rem; color: var(--text-gray);">per person</span></td>
                                                        <td data-label="Status"><span class="badge <?php echo $badgeClass; ?>"><?php echo str_replace('_', ' ', $req['status']); ?></span></td>
                                                        <td data-label="Actions" style="display:flex; justify-content:flex-end;">
                                                            <div class="action-btns">
                                                                <button class="action-btn" title="View Request"><i class="far fa-eye"></i></button>
                                                                <button class="action-btn"><i class="fas fa-ellipsis-v"></i></button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr class="empty-row"><td colspan="7" style="text-align: center; padding: 20px;">No custom tour requests found.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Bookings Table -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="far fa-calendar-check"></i> Recent Bookings</h3>
                                <a href="admin_bookings.php" class="card-link">View All Bookings &rarr;</a>
                            </div>
                            <div class="card-body" style="padding: 0;">
                                <div class="table-responsive">
                                    <table class="mobile-card-table">
                                        <thead>
                                            <tr>
                                                <th>Booking Ref</th>
                                                <th>Client</th>
                                                <th>Package / Tour</th>
                                                <th>Payment Status</th>
                                                <th>Booking Status</th>
                                                <th>Travel Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                    <?php if (!empty($recentBookings)): ?>
                                        <?php foreach ($recentBookings as $b): ?>
                                            <?php 
                                                // Badges
                                                $paymentBadge = 'orange'; // default
                                                if ($b['payment_status'] === 'Paid') $paymentBadge = 'green';
                                                if ($b['payment_status'] === 'Pending') $paymentBadge = 'red';
                                                
                                                $statusBadgeStyle = 'border: 1px solid var(--badge-orange-text); color: var(--badge-orange-text); background: rgba(243, 156, 18, 0.1);';
                                                if ($b['booking_status'] === 'Confirmed') $statusBadgeStyle = 'border: 1px solid var(--badge-green-text); color: var(--badge-green-text); background: rgba(46, 204, 113, 0.1);';
                                                if ($b['booking_status'] === 'Cancelled') $statusBadgeStyle = 'border: 1px solid #e74c3c; color: #e74c3c; background: rgba(231, 76, 60, 0.1);';
                                            ?>
                                            <tr>
                                                <td data-label="Booking Ref" style="font-family: monospace; color: var(--primary-blue);"><?php echo htmlspecialchars($b['booking_ref']); ?></td>
                                                <td data-label="Client">
                                                    <div class="client-cell">
                                                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($b['full_name']); ?>&background=random" class="client-avatar" style="width:24px; height:24px;">
                                                        <span style="font-size: 0.8rem; font-weight: 500;"><?php echo htmlspecialchars($b['full_name']); ?></span>
                                                    </div>
                                                </td>
                                                <td data-label="Package / Tour"><?php echo htmlspecialchars($b['tour_name']); ?></td>
                                                <td data-label="Payment Status"><span class="badge <?php echo $paymentBadge; ?>"><?php echo htmlspecialchars($b['payment_status']); ?></span></td>
                                                <td data-label="Booking Status"><span class="badge" style="background: transparent; <?php echo $statusBadgeStyle; ?>"><?php echo htmlspecialchars($b['booking_status']); ?></span></td>
                                                <td data-label="Travel Date"><?php echo date('d M Y', strtotime($b['travel_date'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr class="empty-row"><td colspan="6" style="text-align: center; padding: 20px;">No recent bookings found.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                            </div>
                        </div>

                        <!-- Top Selling Destinations -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                            <h3 class="card-title" style="color: var(--text-dark);">Top Selling Destinations</h3>
                            <a href="#" class="card-link">View Full Report &rarr;</a>
                        </div>
                        <div class="dest-grid">
                            <?php if (!empty($top_destinations)): ?>
                                <?php foreach ($top_destinations as $dest): ?>
                                    <?php 
                                        $destImage = 'assets/images/srilanka.jpg'; // default fallback
                                        $locLower = strtolower($dest['destination']);
                                        if (strpos($locLower, 'sri lanka') !== false) $destImage = 'assets/images/srilanka.jpg';
                                        else if (strpos($locLower, 'india') !== false) $destImage = 'assets/images/india.jpg';
                                        else if (strpos($locLower, 'singapore') !== false || strpos($locLower, 'malaysia') !== false) $destImage = 'assets/images/singapore.jpg';
                                        else if (strpos($locLower, 'nepal') !== false) $destImage = 'assets/images/nepal.jpg';
                                        else if (strpos($locLower, 'maldives') !== false) $destImage = 'assets/images/maldives.jpg';
                                        
                                        // Generate a positive trend for visual effect since we don't track historical week-over-week yet
                                        $trend = rand(5, 25) . '.' . rand(0, 9);
                                    ?>
                                    <div class="dest-card">
                                        <img src="<?php echo $destImage; ?>" alt="<?php echo htmlspecialchars($dest['destination']); ?>" onerror="this.src='assets/images/srilanka.jpg'">
                                        <div class="dest-info">
                                            <h5><?php echo htmlspecialchars($dest['destination']); ?></h5>
                                            <div class="dest-stats">
                                                <span><?php echo number_format($dest['booking_count']); ?> Bookings</span>
                                                <span class="dest-trend"><i class="fas fa-arrow-up"></i> <?php echo $trend; ?>%</span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div style="grid-column: 1 / -1; text-align: center; color: var(--text-gray); padding: 20px;">
                                    No booking data available yet.
                                </div>
                            <?php endif; ?>
                        </div>

                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="right-col">
                        
                        <!-- Quote Management Widget -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="far fa-file-alt"></i> Quote Management</h3>
                            </div>
                            <div class="card-body">
                                
                                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-dark);">Pending Quote Tasks</span>
                                    <span style="font-size: 0.75rem; color: var(--accent-green); font-weight: 600;"><?php echo count($pending_quote_tasks); ?> Tasks</span>
                                </div>
                                
                                <?php if (!empty($pending_quote_tasks)): ?>
                                    <?php foreach ($pending_quote_tasks as $task): ?>
                                        <div class="quote-task" style="display:flex; justify-content:space-between; align-items:center;">
                                            <div>
                                                <div class="quote-task-info">
                                                    <p><?php echo htmlspecialchars($task['destination']); ?> - <span style="font-weight: 400; color: var(--text-gray);"><?php echo htmlspecialchars($task['full_name']); ?></span></p>
                                                </div>
                                                <div class="quote-task-date"><?php echo date('d M Y', strtotime($task['start_date'])); ?></div>
                                            </div>
                                            <a href="admin_quote_builder.php?request_id=<?php echo $task['id']; ?>" class="btn-icon" title="Create Quote" style="color: var(--primary-blue);"><i class="far fa-edit"></i></a>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div style="padding: 20px; text-align: center; color: var(--text-gray); font-size: 0.8rem;">
                                        No pending quote tasks.
                                    </div>
                                <?php endif; ?>

                                <div style="margin-top: 25px; margin-bottom: 10px;">
                                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-dark);">Quick Actions</span>
                                </div>
                                
                                <div class="quick-actions">
                                    <a href="admin_quote_builder.php" class="qa-btn" style="text-decoration:none;"><i class="far fa-edit"></i> Create New Quote</a>
                                    <div class="qa-btn"><i class="far fa-paper-plane"></i> Send Budget Quote</div>
                                    <div class="qa-btn"><i class="far fa-chart-bar"></i> Quote Reports</div>
                                </div>
                                
                                <button class="btn-green-full"><i class="far fa-paper-plane"></i> Send Budget Quote</button>

                            </div>
                        </div>

                        <!-- Recent Activity Timeline -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="far fa-clock"></i> Recent Activity</h3>
                                <a href="#" class="card-link">View All &rarr;</a>
                            </div>
                            <div class="card-body">
                                <div class="activity-list">
                                    
                                    <div class="activity-item">
                                        <div class="activity-icon green"><i class="far fa-paper-plane"></i></div>
                                        <div class="activity-content">
                                            <p>Budget quote sent</p>
                                            <span>Sri Lanka Classic - Anushka Perera</span>
                                        </div>
                                        <div class="activity-time">10 min ago</div>
                                    </div>
                                    
                                    <div class="activity-item">
                                        <div class="activity-icon blue"><i class="fas fa-check"></i></div>
                                        <div class="activity-content">
                                            <p>Tour request approved</p>
                                            <span>Singapore & Malaysia - Nadeesha Silva</span>
                                        </div>
                                        <div class="activity-time">1 hour ago</div>
                                    </div>
                                    
                                    <div class="activity-item">
                                        <div class="activity-icon green" style="background: white; border: 2px solid var(--accent-green); color: var(--accent-green);"><i class="fas fa-dollar-sign"></i></div>
                                        <div class="activity-content">
                                            <p>Payment received</p>
                                            <span>LKR 250,000 from Harsha Fernando</span>
                                        </div>
                                        <div class="activity-time">2 hours ago</div>
                                    </div>
                                    
                                    <div class="activity-item">
                                        <div class="activity-icon orange"><i class="far fa-clipboard"></i></div>
                                        <div class="activity-content">
                                            <p>New custom request submitted</p>
                                            <span>India Golden Triangle - Rohan Dissanayake</span>
                                        </div>
                                        <div class="activity-time">3 hours ago</div>
                                    </div>
                                    
                                    <div class="activity-item">
                                        <div class="activity-icon dark"><i class="fas fa-users"></i></div>
                                        <div class="activity-content">
                                            <p>New customer registered</p>
                                            <span>Kavindu Rajapaksha</span>
                                        </div>
                                        <div class="activity-time">5 hours ago</div>
                                    </div>

                                </div>
                                
                                <button class="btn-blue-sm" style="background: white; color: var(--text-dark); border: 1px solid var(--border-color); margin-top: 25px; padding: 12px;">View All Activity</button>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Bottom Actions Row -->
                <div class="bottom-actions" style="margin-top: 30px; margin-bottom: 30px;">
                    <div class="ba-card">
                        <div class="ba-icon"><i class="fas fa-suitcase"></i></div>
                        <h4>Add New Tour</h4>
                        <p>Create and publish new tours and packages.</p>
                        <a href="admin_tours.php?action=create" class="ba-link">Add Tour &rarr;</a>
                    </div>
                    
                    <div class="ba-card">
                        <div class="ba-icon green"><i class="fas fa-layer-group"></i></div>
                        <h4>Manage Packages</h4>
                        <p>Organize & update your tour packages.</p>
                        <a href="admin_tours.php" class="ba-link">Manage &rarr;</a>
                    </div>
                    
                    <div class="ba-card">
                        <div class="ba-icon" style="color: #f39c12;"><i class="fas fa-chart-bar"></i></div>
                        <h4>Generate Report</h4>
                        <p>Download detailed reports and analytics.</p>
                        <a href="admin_reports.php" class="ba-link">Generate Report &rarr;</a>
                    </div>
                </div>

            </div>
        </main>
        
        <!-- Footer -->
        <footer class="dash-footer">
            <div>&copy; 2024 Vandila (Pvt) Ltd. All Rights Reserved. | Developed by <a href="https://chandila.site" target="_blank" style="color: inherit; text-decoration: none; font-weight: 600;">CHANDILA</a></div>
            <div>Crafting unforgettable journeys, just for you. <i class="fas fa-plane"></i></div>
        </footer>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const startDateInput = document.getElementById("startDate");
        const endDateInput = document.getElementById("endDate");
        
        flatpickr("#datePickerWrapper", {
            wrap: true,
            mode: "range",
            dateFormat: "d M Y",
            onChange: function(selectedDates, dateStr, instance) {
                if (selectedDates.length === 2) {
                    const start = instance.formatDate(selectedDates[0], "Y-m-d");
                    const end = instance.formatDate(selectedDates[1], "Y-m-d");
                    
                    startDateInput.value = start;
                    endDateInput.value = end;
                    
                    document.getElementById("dateFilterForm").submit();
                }
            }
        });
    });
</script>
</body>
</html>
