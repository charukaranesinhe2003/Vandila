<?php
// views/admin/bookings.php
$adminName = $_SESSION['user_name'] ?? 'Jaliya Weerasinghe';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Vandila Admin</title>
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
        /* Ensure collapsible row forms don't stretch awkwardly */
        .details-row form { margin: 0; }
        
        /* Mobile Responsive Table */
        @media (max-width: 768px) {
            .dashboard-content { padding: 15px; } /* Reduce padding on mobile */
            .table-responsive { overflow-x: hidden; }
            table, thead, tbody, th, td, tr { display: block; box-sizing: border-box; }
            table { width: 100%; }
            thead tr { display: none; }
            tr.booking-row { margin-bottom: 15px; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
            tr.booking-row td { 
                display: flex; 
                justify-content: space-between; 
                align-items: center; 
                text-align: right; 
                border: none; 
                border-bottom: 1px solid #f1f5f9; 
                padding: 12px 15px !important;
                gap: 10px;
            }
            tr.booking-row td > * {
                max-width: 100%;
                word-break: break-word;
            }
            tr.booking-row td:last-child { border-bottom: none; }
            tr.booking-row td::before { 
                content: attr(data-label); 
                font-weight: 600; 
                color: var(--text-gray); 
                text-align: left; 
                font-size: 0.85rem;
                flex-shrink: 0;
            }
            .client-cell { justify-content: flex-end; text-align: right; }
            .client-info { text-align: right; }
            
            tr.details-row td { display: block; padding: 15px !important; box-sizing: border-box; }
            tr.details-row > td::before { display: none; }
            .details-row > td > div { grid-template-columns: 1fr !important; }
            .details-row form { flex-direction: column; align-items: stretch !important; gap: 15px; }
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
                    <i class="fas fa-home"></i> Admin Dashboard / <span>Bookings</span>
                </div>
            </div>
            
            <div class="topbar-center">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="bookingSearch" placeholder="Search by Ref, Client, or Tour...">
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
                        <h2>Manage Bookings</h2>
                        <p>Track all pre-packaged and confirmed custom tour bookings.</p>
                    </div>
                </div>

                <!-- Bookings Table -->
                <div class="full-width-card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="far fa-calendar-check"></i> Bookings List</h3>
                        <div>
                            <select id="statusFilter" style="padding: 8px 12px; border-radius: 6px; border: 1px solid #cbd5e1; font-family: 'Inter';">
                                <option value="Confirmed">Confirmed / Paid (Default)</option>
                                <option value="Draft">Drafts</option>
                                <option value="All">All Bookings</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="table-responsive">
                            <table style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Booking Ref</th>
                                        <th>Client</th>
                                        <th>Package / Tour</th>
                                        <th>Travel Date</th>
                                        <th>Payment Status</th>
                                        <th>Booking Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($bookings)): ?>
                                        <?php foreach ($bookings as $b): ?>
                                                <?php 
                                                // Badges
                                                $paymentBadge = 'orange'; // default
                                                if ($b['payment_status'] === 'Paid') $paymentBadge = 'green';
                                                if ($b['payment_status'] === 'Pending') $paymentBadge = 'red';
                                                
                                                $statusBadgeStyle = 'border: 1px solid var(--badge-orange-text); color: var(--badge-orange-text); background: rgba(243, 156, 18, 0.1);';
                                                if ($b['booking_status'] === 'Confirmed') $statusBadgeStyle = 'border: 1px solid var(--badge-green-text); color: var(--badge-green-text); background: rgba(46, 204, 113, 0.1);';
                                                if ($b['booking_status'] === 'Draft') $statusBadgeStyle = 'border: 1px solid #64748b; color: #475569; background: #f1f5f9;';
                                                if ($b['booking_status'] === 'Cancelled') $statusBadgeStyle = 'border: 1px solid #e74c3c; color: #e74c3c; background: rgba(231, 76, 60, 0.1);';
                                            ?>
                                            <tr class="booking-row" data-status="<?php echo htmlspecialchars($b['booking_status']); ?>">
                                                <td class="searchable" data-label="Booking Ref" style="font-family: monospace; color: var(--primary-blue);"><strong><?php echo htmlspecialchars($b['booking_ref']); ?></strong></td>
                                                <td class="searchable" data-label="Client">
                                                    <div class="client-cell">
                                                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($b['full_name']); ?>&background=random" class="client-avatar">
                                                        <div class="client-info">
                                                            <strong><?php echo htmlspecialchars($b['full_name']); ?></strong>
                                                            <span><?php echo htmlspecialchars($b['email']); ?></span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="searchable" data-label="Package / Tour">
                                                    <div style="text-align: right;">
                                                        <?php echo htmlspecialchars($b['tour_name']); ?>
                                                        <div style="font-size: 0.75rem; color: #64748b; margin-top: 4px;">
                                                            <?php echo $b['adults'] ?? 0; ?> Adults, <?php echo $b['children'] ?? 0; ?> Children
                                                        </div>
                                                    </div>
                                                </td>
                                                <td data-label="Travel Date"><?php echo date('d M Y', strtotime($b['travel_date'])); ?></td>
                                                <td data-label="Payment Status"><span class="badge <?php echo $paymentBadge; ?>"><?php echo htmlspecialchars($b['payment_status']); ?></span></td>
                                                <td data-label="Booking Status"><span class="badge" style="border-radius: 4px; padding: 4px 8px; font-size: 0.75rem; font-weight: 600; <?php echo $statusBadgeStyle; ?>"><?php echo htmlspecialchars($b['booking_status']); ?></span></td>
                                                <td data-label="Actions" style="display:flex; justify-content:flex-end; gap:5px;">
                                                    <a href="admin_booking_details.php?id=<?php echo $b['id']; ?>" class="btn-outline-sm" style="padding: 4px 8px; font-size: 0.75rem; text-decoration: none;"><i class="fas fa-eye"></i> View</a>
                                                    <button class="btn-outline-sm toggle-details-btn" data-id="<?php echo $b['id']; ?>" style="padding: 4px 8px; font-size: 0.75rem;"><i class="far fa-edit"></i> Update</button>
                                                </td>
                                            </tr>
                                            <!-- Collapsible Details Row -->
                                            <tr id="details-<?php echo $b['id']; ?>" class="details-row" style="display: none; background: #f8fafc;">
                                                <td colspan="7" style="padding: 20px;">
                                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--border-color);">
                                                        <div>
                                                            <h5 style="margin: 0 0 10px 0; color: var(--primary-blue);"><i class="fas fa-info-circle"></i> Booking Info</h5>
                                                            <div style="font-size: 0.85rem; line-height: 1.6;">
                                                                <div><strong>Quote ID:</strong> <?php echo !empty($b['quote_id']) ? '#'.$b['quote_id'] : 'N/A'; ?></div>
                                                                <div><strong>Guests:</strong> <?php echo $b['total_guests'] ?? 0; ?> (<?php echo $b['adults'] ?? 0; ?> Adults, <?php echo $b['children'] ?? 0; ?> Children)</div>
                                                                <div><strong>Total Price:</strong> LKR <?php echo number_format($b['total_price'] ?? 0, 2); ?></div>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <h5 style="margin: 0 0 10px 0; color: var(--primary-blue);"><i class="fas fa-map-marker-alt"></i> Logistics & Emergency</h5>
                                                            <div style="font-size: 0.85rem; line-height: 1.6;">
                                                                <div><strong>Pickup:</strong> <?php echo htmlspecialchars($b['pickup_location'] ?? 'N/A'); ?> at <?php echo htmlspecialchars($b['pickup_time'] ?? 'N/A'); ?></div>
                                                                <div><strong>Emergency Contact:</strong> <?php echo htmlspecialchars($b['emergency_contact'] ?? 'N/A'); ?></div>
                                                                <?php if (!empty($b['special_requests'])): ?>
                                                                    <div style="margin-top: 5px; color: #d97706;"><strong>Special Requests:</strong> <?php echo nl2br(htmlspecialchars($b['special_requests'])); ?></div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <form method="POST" action="admin_bookings.php" style="display: flex; gap: 20px; align-items: flex-end;">
                                                        <input type="hidden" name="action" value="update_status">
                                                        <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                                                        
                                                        <div style="flex: 1;">
                                                            <label style="display:block; margin-bottom:5px; font-size:0.8rem; font-weight:600;">Payment Status</label>
                                                            <select name="payment_status" style="width: 100%; padding: 8px; border: 1px solid var(--border-color); border-radius: 4px;">
                                                                <option value="Pending" <?php echo ($b['payment_status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                                <option value="Partial" <?php echo ($b['payment_status'] == 'Partial') ? 'selected' : ''; ?>>Partial</option>
                                                                <option value="Paid" <?php echo ($b['payment_status'] == 'Paid') ? 'selected' : ''; ?>>Paid</option>
                                                            </select>
                                                        </div>
                                                        <div style="flex: 1;">
                                                            <label style="display:block; margin-bottom:5px; font-size:0.8rem; font-weight:600;">Booking Status</label>
                                                            <select name="booking_status" style="width: 100%; padding: 8px; border: 1px solid var(--border-color); border-radius: 4px;">
                                                                <option value="Pending" <?php echo ($b['booking_status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                                <option value="Confirmed" <?php echo ($b['booking_status'] == 'Confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                                                                <option value="Cancelled" <?php echo ($b['booking_status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <button type="submit" class="btn-green-sm" style="padding: 8px 15px;"><i class="fas fa-save"></i> Save Changes</button>
                                                        </div>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="7" style="text-align: center; padding: 20px;">No bookings found.</td></tr>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtns = document.querySelectorAll('.toggle-details-btn');
    toggleBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const reqId = this.getAttribute('data-id');
            const detailsRow = document.getElementById('details-' + reqId);
            if (detailsRow.style.display === 'none') {
                detailsRow.style.display = 'table-row';
                this.innerHTML = '<i class="fas fa-times"></i> Close';
                this.classList.remove('btn-outline-sm');
                this.classList.add('btn-blue-sm');
            } else {
                detailsRow.style.display = 'none';
                this.innerHTML = '<i class="far fa-edit"></i> Update';
                this.classList.remove('btn-blue-sm');
                this.classList.add('btn-outline-sm');
            }
        });
    });
    
    // Filtering and Searching Logic
    const searchInput = document.getElementById('bookingSearch');
    const statusFilter = document.getElementById('statusFilter');
    const bookingRows = document.querySelectorAll('.booking-row');
    
    function filterBookings() {
        const searchTerm = searchInput.value.toLowerCase();
        const filterStatus = statusFilter.value;
        
        bookingRows.forEach(row => {
            const status = row.getAttribute('data-status');
            const searchableCells = row.querySelectorAll('.searchable');
            let textContent = '';
            searchableCells.forEach(cell => {
                textContent += cell.innerText.toLowerCase() + ' ';
            });
            
            const matchesSearch = textContent.includes(searchTerm);
            let matchesStatus = true;
            
            if (filterStatus === 'Confirmed') {
                matchesStatus = (status === 'Confirmed' || status === 'Paid');
            } else if (filterStatus === 'Draft') {
                matchesStatus = (status === 'Draft');
            }
            
            if (matchesSearch && matchesStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
                
                // Hide details row if open
                const nextRow = row.nextElementSibling;
                if (nextRow && nextRow.id && nextRow.id.startsWith('details-')) {
                    nextRow.style.display = 'none';
                    const toggleBtn = row.querySelector('.toggle-details-btn');
                    if (toggleBtn) {
                        toggleBtn.innerHTML = '<i class="far fa-edit"></i> Update';
                        toggleBtn.classList.remove('btn-blue-sm');
                        toggleBtn.classList.add('btn-outline-sm');
                    }
                }
            }
        });
    }
    
    searchInput.addEventListener('input', filterBookings);
    statusFilter.addEventListener('change', filterBookings);
    
    // Initial trigger to set default filter (Confirmed)
    filterBookings();
});
</script>

</body>
</html>
