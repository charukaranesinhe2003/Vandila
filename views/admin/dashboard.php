<?php
// Ensure session is started and user is admin (this is usually handled in the controller)
$adminName = $_SESSION['user_name'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vandila Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(255, 255, 255, 0.4);
            --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
        }
        
        body { font-family: 'Outfit', sans-serif; background-color: #f4f7f6; }
        
        .main-area { background-color: #f4f7f6; }
        
        /* Premium Glassmorphism Cards */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            box-shadow: var(--glass-shadow);
            border-radius: 16px;
            padding: 24px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .glass-card:hover { transform: translateY(-5px); box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.1); }
        
        .card-header-glass {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;
        }
        .card-title-glass { font-size: 1.25rem; font-weight: 600; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 10px; }
        .card-title-glass i { color: #3b82f6; }
        
        /* New KPI Grid */
        .kpi-grid-premium {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; margin-bottom: 30px;
        }
        
        .kpi-item {
            display: flex; align-items: flex-start; justify-content: space-between;
        }
        .kpi-details h4 { margin: 0; font-size: 0.9rem; color: #64748b; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }
        .kpi-details h2 { margin: 10px 0 0; font-size: 2.2rem; color: #0f172a; font-weight: 700; line-height: 1; }
        .kpi-icon-wrap {
            width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
        }
        
        .bg-blue { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
        .bg-green { background: rgba(16, 185, 129, 0.1); color: #10b981; }
        .bg-purple { background: rgba(139, 92, 246, 0.1); color: #8b5cf6; }
        .bg-orange { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
        .bg-pink { background: rgba(236, 72, 153, 0.1); color: #ec4899; }
        
        /* Secondary Metrics */
        .secondary-metrics {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 30px;
        }
        .sec-metric-card {
            background: #fff; border-radius: 12px; padding: 16px; display: flex; align-items: center; gap: 15px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0;
        }
        .sec-metric-card .icon { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
        .sec-metric-card .info p { margin: 0; font-size: 0.8rem; color: #64748b; font-weight: 500; }
        .sec-metric-card .info h3 { margin: 4px 0 0; font-size: 1.4rem; color: #0f172a; font-weight: 700; }

        /* Tables & Lists */
        .premium-table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
        .premium-table th { padding: 0 15px 10px; font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .premium-table td { padding: 15px; background: #fff; vertical-align: middle; }
        .premium-table tr td:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
        .premium-table tr td:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
        .premium-table tbody tr { box-shadow: 0 2px 5px rgba(0,0,0,0.02); transition: transform 0.2s; }
        .premium-table tbody tr:hover { transform: scale(1.01); box-shadow: 0 5px 15px rgba(0,0,0,0.05); }

        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .status-badge.confirmed { background: rgba(16, 185, 129, 0.1); color: #10b981; }
        .status-badge.pending { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
        .status-badge.cancelled { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

        .msg-list { display: flex; flex-direction: column; gap: 12px; }
        .msg-item { display: flex; align-items: flex-start; gap: 15px; padding: 12px; background: #fff; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        .msg-avatar { width: 40px; height: 40px; border-radius: 50%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; font-weight: 600; color: #475569; flex-shrink: 0; }
        .msg-content h5 { margin: 0 0 4px; font-size: 0.95rem; color: #1e293b; }
        .msg-content p { margin: 0; font-size: 0.85rem; color: #64748b; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
        .msg-meta { font-size: 0.7rem; color: #94a3b8; margin-top: 5px; display: block; }
        
        .main-grid-new { display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px; margin-bottom: 40px; }
        
        @media (max-width: 992px) {
            .main-grid-new { grid-template-columns: 1fr; }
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
                <div class="breadcrumb" style="font-family: 'Outfit'; font-weight: 500;">
                    <i class="fas fa-home"></i> Admin Dashboard
                </div>
            </div>
            
            <div class="topbar-right">
                <a href="profile.php" class="user-profile" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="user-avatar">
                        <?php 
                        $profilePhoto = $_SESSION['profile_photo'] ?? '';
                        $avatarUrl = $profilePhoto ? $profilePhoto : 'https://ui-avatars.com/api/?name=' . urlencode($adminName) . '&background=0b2559&color=fff';
                        ?>
                        <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <div class="user-info">
                        <span class="user-name" style="font-family: 'Outfit';"><?php echo htmlspecialchars($adminName); ?></span>
                        <span class="user-id">Administrator</span>
                    </div>
                </a>
                <a href="logout.php" class="icon-btn" title="Logout" style="color: #ef4444; border: 1px solid #fee2e2; background: #fef2f2; margin-left: 15px; text-decoration: none; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>
        
        <!-- Dashboard Content -->
        <main class="dashboard-content">
            <div class="content-wrapper" style="max-width: 1400px; margin: 0 auto;">
                
                <div class="page-header" style="margin-bottom: 30px;">
                    <div class="page-title">
                        <h2 style="font-family: 'Outfit'; font-weight: 700; color: #0f172a;">Overview</h2>
                        <p style="color: #64748b; margin-top: 5px;">Here is what's happening with your platform today.</p>
                    </div>
                    <form id="dateFilterForm" method="GET" action="admin_dashboard.php">
                        <div class="date-picker glass-card" id="datePickerWrapper" style="padding: 10px 20px; border-radius: 30px; cursor: pointer; display: flex; align-items: center; gap: 10px; box-shadow: none;">
                            <i class="far fa-calendar-alt" style="color: #3b82f6;"></i>
                            <input type="text" name="daterange" placeholder="Select Date Range" 
                                   style="border:none; background:transparent; font-family:'Outfit'; font-size:0.9rem; font-weight:600; color:#1e293b; outline:none; width:220px; cursor:pointer;" 
                                   value="<?php echo htmlspecialchars(date('d M Y', strtotime($startDate)) . ' to ' . date('d M Y', strtotime($endDate))); ?>" data-input readonly>
                            <input type="hidden" id="startDate" name="start" value="<?php echo htmlspecialchars($startDate); ?>">
                            <input type="hidden" id="endDate" name="end" value="<?php echo htmlspecialchars($endDate); ?>">
                            <i class="fas fa-chevron-down" style="color: #94a3b8; font-size: 0.8rem;"></i>
                        </div>
                    </form>
                </div>

                <!-- Primary KPI Grid -->
                <div class="kpi-grid-premium">
                    <div class="glass-card kpi-item">
                        <div class="kpi-details">
                            <h4>Total Bookings</h4>
                            <h2><?php echo number_format($total_bookings ?? 0); ?></h2>
                        </div>
                        <div class="kpi-icon-wrap bg-blue"><i class="fas fa-suitcase-rolling"></i></div>
                    </div>
                    
                    <div class="glass-card kpi-item">
                        <div class="kpi-details">
                            <h4>Active Tours</h4>
                            <h2><?php echo number_format($active_tours ?? 0); ?></h2>
                        </div>
                        <div class="kpi-icon-wrap bg-green"><i class="fas fa-route"></i></div>
                    </div>
                    
                    <div class="glass-card kpi-item">
                        <div class="kpi-details">
                            <h4>Newsletter Subs</h4>
                            <h2><?php echo number_format($total_subscribers ?? 0); ?></h2>
                        </div>
                        <div class="kpi-icon-wrap bg-purple"><i class="fas fa-users"></i></div>
                    </div>
                    
                    <div class="glass-card kpi-item">
                        <div class="kpi-details">
                            <h4>Custom Requests</h4>
                            <h2><?php echo number_format($pending_requests ?? 0); ?></h2>
                        </div>
                        <div class="kpi-icon-wrap bg-orange"><i class="fas fa-clipboard-list"></i></div>
                    </div>
                </div>
                
                <!-- Secondary Inventory Metrics -->
                <div class="secondary-metrics">
                    <div class="sec-metric-card">
                        <div class="icon bg-blue"><i class="fas fa-map-marked-alt"></i></div>
                        <div class="info">
                            <p>Destinations</p>
                            <h3><?php echo number_format($total_destinations ?? 0); ?></h3>
                        </div>
                    </div>
                    <div class="sec-metric-card">
                        <div class="icon bg-pink"><i class="fas fa-camera"></i></div>
                        <div class="info">
                            <p>Places & Activities</p>
                            <h3><?php echo number_format($total_places ?? 0); ?></h3>
                        </div>
                    </div>
                    <div class="sec-metric-card">
                        <div class="icon bg-orange"><i class="fas fa-hotel"></i></div>
                        <div class="info">
                            <p>Hotels</p>
                            <h3><?php echo number_format($total_hotels ?? 0); ?></h3>
                        </div>
                    </div>
                    <div class="sec-metric-card">
                        <div class="icon bg-green"><i class="fas fa-envelope"></i></div>
                        <div class="info">
                            <p>Contact Messages</p>
                            <h3><?php echo number_format($total_contact_messages ?? 0); ?></h3>
                        </div>
                    </div>
                </div>

                <!-- Main Grid -->
                <div class="main-grid-new">
                    
                    <!-- LEFT COLUMN -->
                    <div class="left-col">
                        <!-- Recent Bookings -->
                        <div class="glass-card mb-4">
                            <div class="card-header-glass">
                                <h3 class="card-title-glass"><i class="fas fa-ticket-alt"></i> Recent Bookings</h3>
                                <a href="admin_bookings.php" style="color: #3b82f6; font-size: 0.9rem; text-decoration: none; font-weight: 500;">View All &rarr;</a>
                            </div>
                            <div style="overflow-x: auto;">
                                <table class="premium-table">
                                    <thead>
                                        <tr>
                                            <th>Client</th>
                                            <th>Tour / Package</th>
                                            <th>Status</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($recentBookings)): ?>
                                            <?php foreach ($recentBookings as $b): ?>
                                                <tr>
                                                    <td>
                                                        <div style="display: flex; align-items: center; gap: 10px;">
                                                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($b['full_name']); ?>&background=random" style="width:32px; height:32px; border-radius:50%;">
                                                            <span style="font-weight: 500; color: #1e293b; font-size: 0.9rem;"><?php echo htmlspecialchars($b['full_name']); ?></span>
                                                        </div>
                                                    </td>
                                                    <td style="font-size: 0.9rem; color: #475569;"><?php echo htmlspecialchars($b['tour_name']); ?></td>
                                                    <td>
                                                        <?php 
                                                            $statClass = strtolower($b['booking_status']) == 'confirmed' ? 'confirmed' : (strtolower($b['booking_status']) == 'cancelled' ? 'cancelled' : 'pending');
                                                        ?>
                                                        <span class="status-badge <?php echo $statClass; ?>"><?php echo htmlspecialchars($b['booking_status']); ?></span>
                                                    </td>
                                                    <td style="font-weight: 600; color: #0f172a; font-size: 0.9rem;">
                                                        LKR <?php echo number_format($b['total_price'] ?? 0); ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr><td colspan="4" class="text-center py-4" style="color: #94a3b8;">No recent bookings found.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Recent Subscribers -->
                        <div class="glass-card">
                            <div class="card-header-glass">
                                <h3 class="card-title-glass"><i class="fas fa-paper-plane"></i> New Newsletter Subscribers</h3>
                                <a href="admin_newsletter.php" style="color: #3b82f6; font-size: 0.9rem; text-decoration: none; font-weight: 500;">Manage &rarr;</a>
                            </div>
                            <div class="msg-list" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <?php if (!empty($recent_subscribers)): ?>
                                    <?php foreach ($recent_subscribers as $sub): ?>
                                        <div class="msg-item" style="align-items: center;">
                                            <div class="msg-avatar bg-purple" style="color: #8b5cf6;"><i class="fas fa-at"></i></div>
                                            <div class="msg-content">
                                                <h5 style="margin:0; font-size:0.9rem; font-weight:600; word-break: break-all;"><?php echo htmlspecialchars($sub['email']); ?></h5>
                                                <span class="msg-meta"><i class="far fa-clock"></i> <?php echo date('M d, g:i A', strtotime($sub['subscribed_at'])); ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div style="grid-column: 1 / -1; padding: 20px; text-align: center; color: #94a3b8;">No subscribers yet.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="right-col">
                        
                        <!-- Recent Contact Messages -->
                        <div class="glass-card mb-4">
                            <div class="card-header-glass">
                                <h3 class="card-title-glass"><i class="far fa-envelope"></i> Contact Messages</h3>
                                <a href="admin_contact_messages.php" style="color: #3b82f6; font-size: 0.9rem; text-decoration: none; font-weight: 500;">Inbox &rarr;</a>
                            </div>
                            <div class="msg-list">
                                <?php if (!empty($recent_contact_messages)): ?>
                                    <?php foreach ($recent_contact_messages as $msg): ?>
                                        <div class="msg-item">
                                            <div class="msg-avatar"><?php echo strtoupper(substr($msg['name'], 0, 1)); ?></div>
                                            <div class="msg-content">
                                                <h5><?php echo htmlspecialchars($msg['name']); ?> <span style="font-weight: 400; color: #94a3b8; font-size: 0.8rem;">- <?php echo htmlspecialchars($msg['subject'] ?? 'No Subject'); ?></span></h5>
                                                <p><?php echo htmlspecialchars($msg['message']); ?></p>
                                                <span class="msg-meta"><?php echo date('M d, Y h:i A', strtotime($msg['created_at'])); ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div style="padding: 20px; text-align: center; color: #94a3b8;">No recent messages.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="glass-card">
                            <div class="card-header-glass">
                                <h3 class="card-title-glass"><i class="fas fa-bolt"></i> Quick Actions</h3>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 10px;">
                                <a href="admin_tours.php?action=create" style="display:flex; align-items:center; gap:15px; padding: 12px 15px; background: #fff; border-radius: 8px; text-decoration:none; color: #1e293b; font-weight: 500; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; transition: 0.2s;"><i class="fas fa-plus-circle" style="color:#10b981; font-size:1.2rem;"></i> Create New Tour</a>
                                <a href="admin_places.php" style="display:flex; align-items:center; gap:15px; padding: 12px 15px; background: #fff; border-radius: 8px; text-decoration:none; color: #1e293b; font-weight: 500; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; transition: 0.2s;"><i class="fas fa-camera" style="color:#ec4899; font-size:1.2rem;"></i> Add New Place</a>
                                <a href="admin_reports.php" style="display:flex; align-items:center; gap:15px; padding: 12px 15px; background: #fff; border-radius: 8px; text-decoration:none; color: #1e293b; font-weight: 500; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; transition: 0.2s;"><i class="fas fa-chart-bar" style="color:#f59e0b; font-size:1.2rem;"></i> Generate Report</a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </main>
        
        <!-- Footer -->
        <footer class="dash-footer" style="background: transparent; border-top: 1px solid #e2e8f0; margin-top: 20px; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; max-width: 1400px; margin: 0 auto; color: #64748b; font-size: 0.9rem;">
                <div>&copy; <?php echo date('Y'); ?> Vandila (Pvt) Ltd. All Rights Reserved.</div>
                <div>Developed by <a href="https://chandila.site" target="_blank" style="color: #3b82f6; text-decoration: none; font-weight: 600;">CHANDILA</a></div>
            </div>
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
