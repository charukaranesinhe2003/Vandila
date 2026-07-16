<?php
$clientName = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - J Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        .booking-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 20px; border: 1px solid var(--border-color); }
        .booking-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #f1f5f9; }
        .booking-header h3 { margin: 0 0 5px 0; color: var(--text-dark); }
        .booking-ref { font-size: 0.85rem; color: #64748b; font-family: monospace; background: #f8fafc; padding: 4px 8px; border-radius: 4px; border: 1px solid #e2e8f0; }
        
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: inline-block; }
        .badge.Pending { background: #fef3c7; color: #d97706; }
        .badge.Draft { background: #e2e8f0; color: #475569; }
        .badge.Confirmed { background: #d1fae5; color: #059669; }
        .badge.Cancelled { background: #fee2e2; color: #dc2626; }
        
        .booking-details { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .detail-item { font-size: 0.9rem; }
        .detail-item span { display: block; color: #64748b; font-size: 0.8rem; margin-bottom: 3px; }
        
        .booking-footer { background: #f8fafc; padding: 15px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; }
        .price-tag { font-size: 1.2rem; font-weight: 700; color: var(--primary-blue); }
        
        .btn-view { background: white; color: var(--primary-blue); border: 1px solid var(--primary-blue); padding: 8px 20px; border-radius: 6px; font-weight: 600; cursor: pointer; text-decoration: none; }
        .btn-view:hover { background: #f8fafc; }
    </style>
</head>
<body>

<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/client_sidebar.php'; ?>
    <div class="main-area">
        <?php 
        $pageTitle = 'My Bookings';
        include __DIR__ . '/../partials/client_topbar.php'; 
        ?>

        <main class="dashboard-content">
            <h2 style="margin-bottom: 25px; color: var(--primary-blue);">My Bookings</h2>
            
            <?php if (empty($bookings)): ?>
                <div style="background: white; padding: 40px; text-align: center; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <i class="far fa-calendar-times" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 15px;"></i>
                    <h3 style="color: #475569; margin-bottom: 10px;">No bookings found</h3>
                    <p style="color: #64748b; margin-bottom: 20px;">You haven't booked any tours yet.</p>
                    <a href="tours.php" class="btn-green" style="text-decoration:none; padding: 10px 20px; background: #059669; color: white; border-radius: 8px;">Find a Tour</a>
                </div>
            <?php else: ?>
                <?php foreach ($bookings as $bk): ?>
                    <div class="booking-card">
                        <div class="booking-header">
                            <div>
                                <h3><?php echo htmlspecialchars($bk['tour_name']); ?></h3>
                                <div style="display: flex; gap: 10px; align-items: center; margin-top: 5px;">
                                    <span class="booking-ref"><?php echo htmlspecialchars($bk['booking_ref']); ?></span>
                                    <span style="font-size: 0.85rem; color: #64748b;">Booked on: <?php echo date('d M Y', strtotime($bk['created_at'])); ?></span>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="margin-bottom: 5px;">Status: <span class="badge <?php echo htmlspecialchars($bk['booking_status']); ?>"><?php echo htmlspecialchars($bk['booking_status']); ?></span></div>
                                <div style="font-size: 0.85rem;">Payment: <strong style="color: <?php echo $bk['payment_status'] === 'Paid' ? '#059669' : '#d97706'; ?>;"><?php echo htmlspecialchars($bk['payment_status']); ?></strong></div>
                            </div>
                        </div>
                        
                        <div class="booking-details">
                            <div class="detail-item">
                                <span>Travel Date</span>
                                <i class="far fa-calendar-alt"></i> <?php echo date('d M Y', strtotime($bk['travel_date'])); ?>
                            </div>
                            <div class="detail-item">
                                <span>Travelers</span>
                                <i class="fas fa-users"></i> <?php echo $bk['total_guests']; ?> (<?php echo $bk['adults']; ?> Adults, <?php echo $bk['children']; ?> Children)
                            </div>
                            <div class="detail-item">
                                <span>Pickup</span>
                                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($bk['pickup_location']); ?> at <?php echo htmlspecialchars($bk['pickup_time']); ?>
                            </div>
                        </div>
                        
                        <div class="booking-footer">
                            <div class="price-tag">Total: LKR <?php echo number_format($bk['total_price'], 2); ?></div>
                            <div style="display: flex; gap: 10px;">
                                <?php if ($bk['booking_status'] === 'Draft'): ?>
                                    <button class="btn-view" style="border-color: #ef4444; color: #ef4444; background: transparent; cursor: pointer;" onclick="deleteBooking(<?php echo $bk['id']; ?>)"><i class="fas fa-trash-alt"></i> Delete</button>
                                    <a href="book_tour.php?edit_booking=<?php echo $bk['id']; ?>" class="btn-view" style="border-color: #64748b; color: #64748b;"><i class="fas fa-edit"></i> Edit</a>
                                    <a href="checkout.php?booking_id=<?php echo $bk['id']; ?>" class="btn-view" style="background: #059669; color: white; border-color: #059669;"><i class="fas fa-credit-card"></i> Checkout</a>
                                <?php else: ?>
                                    <a href="client_booking_details.php?id=<?php echo $bk['id']; ?>" class="btn-view">View Full Details</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>
    </div>
</div>

<!-- Custom Delete Modal -->
<div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); align-items: center; justify-content: center; z-index: 1000; opacity: 0; transition: opacity 0.3s ease;">
    <div style="background: white; padding: 35px; border-radius: 16px; width: 400px; max-width: 90%; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.15); transform: translateY(20px); transition: transform 0.3s ease;" id="deleteModalContent">
        <i class="fas fa-trash-alt" style="font-size: 3rem; color: #ef4444; margin-bottom: 20px; background: #fee2e2; padding: 20px; border-radius: 50%;"></i>
        <h3 style="margin: 0 0 10px 0; color: #1e293b; font-size: 1.4rem;">Delete Draft?</h3>
        <p style="color: #64748b; margin-bottom: 30px; font-size: 0.95rem; line-height: 1.5;">Are you sure you want to delete this draft booking? This action cannot be undone and you will lose your selected details.</p>
        <div style="display: flex; gap: 15px; justify-content: center;">
            <button onclick="hideDeleteModal()" style="flex: 1; padding: 12px 20px; border: 1px solid #cbd5e1; background: white; border-radius: 10px; cursor: pointer; color: #475569; font-weight: 600; transition: background 0.2s;">Cancel</button>
            <button id="confirmDeleteBtn" onclick="executeDelete()" style="flex: 1; padding: 12px 20px; border: none; background: #ef4444; color: white; border-radius: 10px; cursor: pointer; font-weight: 600; box-shadow: 0 4px 6px rgba(239, 68, 68, 0.3); transition: background 0.2s;">Yes, Delete</button>
        </div>
    </div>
</div>

<script>
let bookingToDelete = null;

function deleteBooking(id) {
    bookingToDelete = id;
    const modal = document.getElementById('deleteModal');
    const modalContent = document.getElementById('deleteModalContent');
    
    modal.style.display = 'flex';
    // Trigger animation
    setTimeout(() => {
        modal.style.opacity = '1';
        modalContent.style.transform = 'translateY(0)';
    }, 10);
}

function hideDeleteModal() {
    bookingToDelete = null;
    const modal = document.getElementById('deleteModal');
    const modalContent = document.getElementById('deleteModalContent');
    
    modal.style.opacity = '0';
    modalContent.style.transform = 'translateY(20px)';
    
    setTimeout(() => {
        modal.style.display = 'none';
    }, 300);
}

function executeDelete() {
    if (!bookingToDelete) return;
    
    const btn = document.getElementById('confirmDeleteBtn');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
    btn.disabled = true;
    
    fetch('api_booking.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'delete_draft', booking_id: bookingToDelete })
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            window.location.reload();
        } else {
            alert(res.error || 'Failed to delete booking.');
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    })
    .catch(err => {
        console.error(err);
        alert('Network error occurred while trying to delete.');
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}
</script>
</body>
</html>
