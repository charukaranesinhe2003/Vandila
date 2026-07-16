<?php
$adminName = $_SESSION['user_name'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Booking Details - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        .details-card { background: #fff; border-radius: 12px; border: 1px solid var(--border-color); padding: 25px; margin-bottom: 25px; }
        .section-title { font-size: 1.1rem; color: var(--primary-blue); border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; margin-bottom: 20px; font-weight: 600; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .info-item label { display: block; font-size: 0.8rem; color: #64748b; font-weight: 600; margin-bottom: 5px; text-transform: uppercase; }
        .info-item div { font-size: 1rem; color: var(--text-dark); font-weight: 500; }
        
        .badge { padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 700; display: inline-block; }
        .badge-status { border: 1px solid var(--border-color); }
        .badge.Paid { background: #ecfdf5; color: #059669; border-color: #10b981; }
        .badge.Pending { background: #fffbeb; color: #d97706; border-color: #f59e0b; }
        .badge.Confirmed { background: #eff6ff; color: #2563eb; border-color: #3b82f6; }
        .badge.Cancelled { background: #fef2f2; color: #dc2626; border-color: #ef4444; }
        
        .client-profile-box { display: flex; gap: 15px; align-items: center; background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0; }
        .client-avatar { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; }
        
        .btn-back { display: inline-flex; align-items: center; gap: 8px; color: #64748b; text-decoration: none; font-weight: 600; margin-bottom: 20px; transition: color 0.2s; }
        .btn-back:hover { color: var(--primary-blue); }
        
        .line-items-table { width: 100%; border-collapse: collapse; font-size: 0.95rem; }
        .line-items-table th, .line-items-table td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        .line-items-table th { background: #f8fafc; color: #64748b; font-weight: 600; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; }
        .form-control { width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; font-family: 'Inter'; }
    </style>
</head>
<body>

<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/admin_sidebar.php'; ?>
    <div class="main-area">
        <?php $pageTitle = 'Booking Details'; ?>
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle"><i class="fas fa-bars"></i></button>
                <div class="breadcrumb">
                    <i class="fas fa-home"></i> Admin Dashboard / <span><?php echo $pageTitle; ?></span>
                </div>
            </div>
            <div class="topbar-right">
                <a href="profile.php" class="user-profile" style="text-decoration: none; color: inherit;">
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
                </a>
                <a href="logout.php" class="icon-btn" title="Logout" style="color: #ef4444; background: #fef2f2; margin-left: 15px; text-decoration: none; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%;">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>

        <main class="dashboard-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <a href="admin_bookings.php" class="btn-back" style="margin-bottom: 0;"><i class="fas fa-arrow-left"></i> Back to Bookings</a>
                <div>
                    <span class="badge badge-status <?php echo htmlspecialchars($booking['booking_status']); ?>"><i class="fas fa-calendar-check"></i> <?php echo htmlspecialchars($booking['booking_status']); ?></span>
                    <span class="badge badge-status <?php echo htmlspecialchars($booking['payment_status']); ?>" style="margin-left: 10px;"><i class="fas fa-credit-card"></i> <?php echo htmlspecialchars($booking['payment_status']); ?></span>
                </div>
            </div>
            
            <div class="details-card">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <h2 style="margin: 0 0 5px 0; color: var(--primary-blue);">Booking #<?php echo htmlspecialchars($booking['booking_ref']); ?></h2>
                        <p style="margin: 0; color: #64748b;">Created on <?php echo date('d M Y, h:i A', strtotime($booking['created_at'])); ?></p>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 0.9rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Total Price</div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: var(--accent-green);">LKR <?php echo number_format($booking['total_price'], 2); ?></div>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
                <!-- Left Column -->
                <div>
                    <!-- Tour Overview -->
                    <div class="details-card">
                        <h3 class="section-title">Tour Information</h3>
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Tour / Package</label>
                                <div><?php echo htmlspecialchars($booking['tour_name'] ?: 'Custom Tour'); ?></div>
                            </div>
                            <div class="info-item">
                                <label>Travel Date</label>
                                <div><?php echo date('d M Y', strtotime($booking['travel_date'])); ?></div>
                            </div>
                            <div class="info-item">
                                <label>Guests</label>
                                <div><?php echo $booking['total_guests']; ?> (<?php echo $booking['adults']; ?>A, <?php echo $booking['children']; ?>C)</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Logistics -->
                    <div class="details-card">
                        <h3 class="section-title">Logistics & Requests</h3>
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Pickup Location</label>
                                <div><?php echo htmlspecialchars($booking['pickup_location']); ?></div>
                            </div>
                            <div class="info-item">
                                <label>Pickup Time</label>
                                <div><?php echo htmlspecialchars($booking['pickup_time']); ?></div>
                            </div>
                            <div class="info-item">
                                <label>Emergency Contact</label>
                                <div><?php echo htmlspecialchars($booking['emergency_contact']); ?></div>
                            </div>
                        </div>
                        <?php if (!empty($booking['special_requests'])): ?>
                        <div style="margin-top: 20px; padding-top: 20px; border-top: 1px dashed #e2e8f0;">
                            <label style="display: block; font-size: 0.8rem; color: #64748b; font-weight: 600; margin-bottom: 5px; text-transform: uppercase;">Special Requests</label>
                            <div style="color: #475569; background: #fffbeb; border-left: 4px solid #f59e0b; padding: 15px; border-radius: 4px;"><?php echo nl2br(htmlspecialchars($booking['special_requests'])); ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Quote Data -->
                    <?php if ($quote): ?>
                    <div class="details-card">
                        <h3 class="section-title">Linked Quote (#<?php echo htmlspecialchars($quote['quote_ref']); ?>) Breakdown</h3>
                        <table class="line-items-table">
                            <thead>
                                <tr>
                                    <th>Item Description</th>
                                    <th style="text-align: center;">Qty</th>
                                    <th style="text-align: right;">Cost</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($quote['items'] as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['description']); ?></td>
                                        <td style="text-align: center;"><?php echo $item['quantity']; ?></td>
                                        <td style="text-align: right;">LKR <?php echo number_format($item['unit_cost'] * $item['quantity'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Right Column -->
                <div>
                    <!-- Client Profile -->
                    <div class="details-card">
                        <h3 class="section-title">Client Details</h3>
                        <div class="client-profile-box">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($client['full_name']); ?>&background=0b2559&color=fff" class="client-avatar">
                            <div>
                                <div style="font-weight: 700; color: var(--primary-blue);"><?php echo htmlspecialchars($client['full_name']); ?></div>
                                <div style="font-size: 0.85rem; color: #64748b; margin-top: 2px;"><i class="far fa-envelope"></i> <?php echo htmlspecialchars($client['email']); ?></div>
                                <?php if (!empty($client['phone'])): ?>
                                    <div style="font-size: 0.85rem; color: #64748b; margin-top: 2px;"><i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($client['phone']); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Status Updates -->
                    <div class="details-card">
                        <h3 class="section-title">Update Status</h3>
                        <?php if (isset($_GET['success'])): ?>
                            <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.9rem;">
                                <i class="fas fa-check-circle"></i> Status updated successfully.
                            </div>
                        <?php endif; ?>
                        <form method="POST" action="admin_booking_details.php?id=<?php echo $booking['id']; ?>">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                            
                            <div class="form-group">
                                <label>Payment Status</label>
                                <select name="payment_status" class="form-control">
                                    <option value="Pending" <?php echo ($booking['payment_status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Partial" <?php echo ($booking['payment_status'] == 'Partial') ? 'selected' : ''; ?>>Partial</option>
                                    <option value="Paid" <?php echo ($booking['payment_status'] == 'Paid') ? 'selected' : ''; ?>>Paid</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Booking Status</label>
                                <select name="booking_status" class="form-control">
                                    <option value="Pending" <?php echo ($booking['booking_status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Confirmed" <?php echo ($booking['booking_status'] == 'Confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="Cancelled" <?php echo ($booking['booking_status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </div>
                            <button type="submit" class="btn-green-full" style="margin-top: 10px; width: 100%;"><i class="fas fa-save"></i> Save Changes</button>
                        </form>
                    </div>
                    
                    <!-- Admin Notes -->
                    <div class="details-card" style="background: #f8fafc;">
                        <h3 class="section-title" style="border-bottom-color: #e2e8f0;">Internal Admin Notes</h3>
                        <textarea class="form-control" rows="4" placeholder="Add private notes about this booking here... (Coming soon)"></textarea>
                        <button type="button" class="btn-outline-sm" style="margin-top: 10px; width: 100%;">Save Note</button>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

</body>
</html>
