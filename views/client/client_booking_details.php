<?php
$clientName = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details - J Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        .details-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 25px; margin-bottom: 25px; border: 1px solid var(--border-color); }
        .section-title { font-size: 1.1rem; color: var(--primary-blue); border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; margin-bottom: 20px; font-weight: 600; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .info-item label { display: block; font-size: 0.8rem; color: #64748b; font-weight: 600; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-item div { font-size: 1rem; color: var(--text-dark); font-weight: 500; }
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; display: inline-block; }
        .badge.Pending { background: #fef3c7; color: #d97706; }
        .badge.Confirmed { background: #d1fae5; color: #059669; }
        .badge.Paid { background: #d1fae5; color: #059669; border: 1px solid #10b981; }
        .badge.Cancelled { background: #fee2e2; color: #dc2626; }
        
        .line-items-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 0.95rem; }
        .line-items-table th, .line-items-table td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        .line-items-table th { color: #64748b; font-weight: 600; background: #f8fafc; }
        
        .timeline-box { background: #f8fafc; padding: 20px; border-radius: 8px; border-left: 4px solid var(--primary-blue); }
        
        .btn-back { display: inline-flex; align-items: center; gap: 8px; color: #64748b; text-decoration: none; font-weight: 600; margin-bottom: 20px; transition: color 0.2s; }
        .btn-back:hover { color: var(--primary-blue); }
    </style>
</head>
<body>

<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/client_sidebar.php'; ?>
    <div class="main-area">
        <?php 
        $pageTitle = 'Booking Details';
        include __DIR__ . '/../partials/client_topbar.php'; 
        ?>

        <main class="dashboard-content">
            <a href="client_bookings.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to My Bookings</a>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="color: var(--primary-blue); margin: 0;">Booking #<?php echo htmlspecialchars($booking['booking_ref']); ?></h2>
                <div>
                    <span class="badge <?php echo htmlspecialchars($booking['booking_status']); ?>">Status: <?php echo htmlspecialchars($booking['booking_status']); ?></span>
                    <span class="badge <?php echo htmlspecialchars($booking['payment_status']); ?>" style="margin-left: 10px;">Payment: <?php echo htmlspecialchars($booking['payment_status']); ?></span>
                </div>
            </div>
            
            <!-- Overview Section -->
            <div class="details-card">
                <h3 class="section-title"><i class="fas fa-suitcase"></i> Tour Overview</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Tour Name</label>
                        <div><?php echo htmlspecialchars($booking['tour_name'] ?: 'Custom Tour'); ?></div>
                    </div>
                    <div class="info-item">
                        <label>Travel Date</label>
                        <div><i class="far fa-calendar-alt" style="color:#64748b; margin-right:5px;"></i> <?php echo date('d M Y', strtotime($booking['travel_date'])); ?></div>
                    </div>
                    <div class="info-item">
                        <label>Travelers</label>
                        <div><i class="fas fa-users" style="color:#64748b; margin-right:5px;"></i> <?php echo $booking['total_guests']; ?> (<?php echo $booking['adults']; ?> Adults, <?php echo $booking['children']; ?> Children)</div>
                    </div>
                    <div class="info-item">
                        <label>Total Price</label>
                        <div style="color: var(--accent-green); font-weight: 700;">LKR <?php echo number_format($booking['total_price'], 2); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Logistics Section -->
            <div class="details-card">
                <h3 class="section-title"><i class="fas fa-map-marker-alt"></i> Logistics & Contact</h3>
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
                    <div class="info-item">
                        <label>Special Requests</label>
                        <div style="font-style: italic; color: #475569;"><?php echo nl2br(htmlspecialchars($booking['special_requests'])); ?></div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Quote Details Section (if Custom Tour) -->
            <?php if ($quote): ?>
            <div class="details-card">
                <h3 class="section-title"><i class="fas fa-file-invoice"></i> Custom Itinerary & Budget Details</h3>
                <p style="font-size: 0.9rem; color: #64748b; margin-bottom: 15px;">This booking was generated from Quote <strong>#<?php echo htmlspecialchars($quote['quote_ref']); ?></strong></p>
                <table class="line-items-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th style="text-align: center;">Qty</th>
                            <th style="text-align: right;">Total</th>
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
                        <tr style="font-weight: 700; background: #f8fafc;">
                            <td colspan="2" style="text-align: right;">Grand Total:</td>
                            <td style="text-align: right; color: var(--primary-blue);">LKR <?php echo number_format($quote['total_amount'], 2); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
            
            <!-- Timeline Section -->
            <div class="timeline-box">
                <h4 style="margin: 0 0 10px 0; color: var(--primary-blue);"><i class="fas fa-clock"></i> Booking Timeline</h4>
                <div style="font-size: 0.9rem; line-height: 1.6; color: #475569;">
                    <div><strong>Booking Created:</strong> <?php echo date('d M Y, h:i A', strtotime($booking['created_at'])); ?></div>
                    <?php if ($booking['updated_at']): ?>
                        <div><strong>Last Updated:</strong> <?php echo date('d M Y, h:i A', strtotime($booking['updated_at'])); ?></div>
                    <?php endif; ?>
                    <?php if ($booking['payment_status'] === 'Paid'): ?>
                        <div style="color: #059669; font-weight: 600; margin-top: 5px;"><i class="fas fa-check-circle"></i> Payment Completed successfully.</div>
                    <?php endif; ?>
                </div>
            </div>

        </main>
    </div>
</div>

</body>
</html>
