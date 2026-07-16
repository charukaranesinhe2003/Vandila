<?php
$clientName = $_SESSION['user_name'] ?? '';
$isDirect = isset($tour) && $tour !== null;
$fixedDate = '';
$minDate = date('Y-m-d'); // Prevent past dates

if (!$isDirect) {
    $fixedDate = $request['start_date'] ?? '';
    $tourCategory = $request['tour_category'];
    $destination = $request['destination'];
    $refId = str_pad($request['id'], 4, '0', STR_PAD_LEFT);
    $totalPrice = $quote['total_amount'];
    $adults = isset($editBooking) ? $editBooking['adults'] : $request['adults'];
    $children = isset($editBooking) ? $editBooking['children'] : $request['children'];
} else {
    // For direct pre-packaged tours
    // Dynamic Pricing Variables
    $tourCategory = $tour['title'];
    $destination = $tour['location'];
    $refId = 'T-' . str_pad($tour['id'], 4, '0', STR_PAD_LEFT);
    $adults = isset($editBooking) ? $editBooking['adults'] : ($_GET['travelers'] ?? 2);
    $children = isset($editBooking) ? $editBooking['children'] : ($_GET['children'] ?? 0);
    
    $adultPrice = (float)$tour['price'];
    $childPrice = $tour['child_price_same_as_adult'] ? $adultPrice : (float)$tour['child_price'];
    $totalPrice = isset($editBooking) ? $editBooking['total_price'] : (($adults * $adultPrice) + ($children * $childPrice));
}

// Edit Booking Initializations
$editBookingId = isset($editBooking) ? $editBooking['id'] : '';
$travelDateVal = isset($editBooking) ? $editBooking['travel_date'] : (isset($_GET['date']) ? $_GET['date'] : '');

// Determine Pickup Location and if it should be readonly
$tourDefaultPickup = $isDirect && !empty($tour['default_pickup_location']) ? $tour['default_pickup_location'] : '';
$pickupLocationVal = isset($editBooking) ? $editBooking['pickup_location'] : ($tourDefaultPickup ?: ($request['pickup_location'] ?? ''));
$isPickupReadonly = !empty($tourDefaultPickup) ? 'readonly style="background: #f1f5f9; cursor: not-allowed;"' : '';

$pickupTimeVal = isset($editBooking) ? date('H:i', strtotime($editBooking['pickup_time'])) : '';
$emergencyContactVal = isset($editBooking) ? $editBooking['emergency_contact'] : '';
$specialRequestsVal = isset($editBooking) ? $editBooking['special_requests'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Tour - J Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        .booking-layout { display: grid; grid-template-columns: 1fr 350px; gap: 30px; align-items: start; }
        .form-card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; border: 1px solid var(--border-color); }
        .form-card h3 { color: var(--primary-blue); margin-top: 0; margin-bottom: 20px; font-size: 1.2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; }
        .form-row { display: flex; gap: 20px; margin-bottom: 20px; }
        .form-group { flex: 1; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: #475569; font-size: 0.9rem; }
        .form-group label span { color: #ef4444; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: 'Inter'; font-size: 0.95rem; box-sizing: border-box;
        }
        .summary-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid var(--border-color); position: sticky; top: 30px; }
        .summary-header { background: var(--primary-blue); color: white; padding: 20px; text-align: center; }
        .summary-header h4 { margin: 0 0 5px 0; font-size: 1.1rem; }
        .summary-header p { margin: 0; font-size: 0.85rem; opacity: 0.9; }
        .summary-body { padding: 20px; }
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 0.9rem; }
        .summary-item span:first-child { color: #64748b; }
        .summary-item span:last-child { color: #1e293b; font-weight: 500; text-align: right; }
        .summary-total { border-top: 2px dashed #cbd5e1; margin-top: 15px; padding-top: 15px; display: flex; justify-content: space-between; align-items: center; }
        .summary-total span { font-size: 1rem; font-weight: 600; color: #475569; }
        .summary-total strong { font-size: 1.4rem; color: var(--accent-green); }
        .btn-green { background: #059669; color: white; border: none; padding: 14px; border-radius: 8px; font-size: 1rem; font-weight: 600; cursor: pointer; width: 100%; display: block; text-align: center; text-decoration: none; transition: background 0.2s; }
        .btn-green:hover { background: #047857; }
        .btn-outline-primary { background: white; color: var(--primary-blue); border: 1px solid var(--primary-blue); padding: 14px; border-radius: 8px; font-size: 1rem; font-weight: 600; cursor: pointer; width: 100%; display: block; text-align: center; transition: background 0.2s; margin-bottom: 10px; }
        .btn-outline-primary:hover { background: #f8fafc; }
        @media (max-width: 1024px) {
            .booking-layout { grid-template-columns: 1fr; }
            .form-row { flex-direction: column; gap: 15px; margin-bottom: 15px; }
        }
    </style>
</head>
<body>

<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/client_sidebar.php'; ?>
    <div class="main-area">
        <?php 
        $pageTitle = 'Book Tour';
        include __DIR__ . '/../partials/client_topbar.php'; 
        ?>

        <main class="dashboard-content">
            <h2 style="margin-bottom: 25px; color: var(--primary-blue);">Complete Your Booking Details</h2>
            
            <form id="bookingForm" class="booking-layout">
                <div class="form-column">
                    
                    <div class="form-card">
                        <h3><i class="far fa-calendar-alt"></i> Tour Schedule</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Travel Date <span>*</span></label>
                                <?php if ($isDirect): ?>
                                    <input type="date" id="travel_date" name="travel_date" value="<?php echo htmlspecialchars($travelDateVal); ?>" min="<?php echo $minDate; ?>" required>
                                <?php else: ?>
                                    <input type="date" id="travel_date" name="travel_date" value="<?php echo htmlspecialchars($editBookingId ? $travelDateVal : $fixedDate); ?>" readonly style="background: #f1f5f9; cursor: not-allowed;" required>
                                    <small style="color: #64748b; font-size: 0.8rem; margin-top: 5px; display: block;">This date is fixed as per your custom quote.</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-card">
                        <h3><i class="fas fa-user-friends"></i> Traveller Details</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Adults <span>*</span></label>
                                <input type="number" id="adults" name="adults" min="1" value="<?php echo htmlspecialchars($adults); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Children</label>
                                <input type="number" id="children" name="children" min="0" value="<?php echo htmlspecialchars($children); ?>">
                            </div>
                            <div class="form-group">
                                <label>Total Travellers</label>
                                <input type="number" id="total_guests" name="total_guests" readonly style="background: #f1f5f9;">
                            </div>
                        </div>
                    </div>

                    <div class="form-card">
                        <h3><i class="fas fa-car"></i> Pickup & Emergency Details</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Pickup Location <span>*</span></label>
                                <input type="text" name="pickup_location" value="<?php echo htmlspecialchars($pickupLocationVal); ?>" placeholder="Hotel name or Airport..." <?php echo $isPickupReadonly; ?> required>
                                <?php if (!empty($tourDefaultPickup)): ?>
                                    <small style="color: #64748b; font-size: 0.8rem; margin-top: 5px; display: block;">Fixed pickup location for this tour.</small>
                                <?php endif; ?>
                            </div>
                            <div class="form-group">
                                <label>Pickup Time <span>*</span></label>
                                <input type="time" name="pickup_time" value="<?php echo htmlspecialchars($pickupTimeVal); ?>" required>
                            </div>
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label>Emergency Contact (Name & Phone) <span>*</span></label>
                            <input type="text" name="emergency_contact" value="<?php echo htmlspecialchars($emergencyContactVal); ?>" placeholder="e.g. John Doe +1 234 567 8900" required>
                        </div>
                        <div class="form-group">
                            <label>Additional Notes / Special Requests</label>
                            <textarea name="special_requests" rows="3" placeholder="Dietary requirements, accessibility needs..."><?php echo htmlspecialchars($specialRequestsVal); ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="sidebar-column">
                    <div class="summary-card">
                        <div class="summary-header">
                            <h4><?php echo htmlspecialchars($tourCategory); ?></h4>
                            <p>Ref: <?php echo $refId; ?></p>
                        </div>
                        <div class="summary-body">
                            
                            <?php if (!$isDirect && !empty($quote['items'])): ?>
                                <h5 style="margin: 0 0 10px 0; color: #475569;">Inclusions:</h5>
                                <?php foreach ($quote['items'] as $item): ?>
                                <div class="summary-item" style="font-size: 0.8rem;">
                                    <span><?php echo htmlspecialchars($item['description']); ?> (x<?php echo $item['quantity']; ?>)</span>
                                    <span>LKR <?php echo number_format($item['unit_cost'] * $item['quantity'], 2); ?></span>
                                </div>
                                <?php endforeach; ?>
                            <?php elseif ($isDirect): ?>
                                <div class="summary-item" style="font-size: 0.8rem;">
                                    <span>Adults (<span id="summary_adults"><?php echo $adults; ?></span> x LKR <?php echo number_format($adultPrice, 2); ?>)</span>
                                    <span id="summary_adults_total">LKR <?php echo number_format($adults * $adultPrice, 2); ?></span>
                                </div>
                                <div class="summary-item" style="font-size: 0.8rem;">
                                    <span>Children (<span id="summary_children"><?php echo $children; ?></span> x LKR <?php echo number_format($childPrice, 2); ?>)</span>
                                    <span id="summary_children_total">LKR <?php echo number_format($children * $childPrice, 2); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 15px 0;">
                            
                            <div class="summary-total">
                                <span>Total Price</span>
                                <strong>LKR <span id="display_price"><?php echo number_format($totalPrice, 2); ?></span></strong>
                            </div>
                            
                            <div style="margin-top: 20px;">
                                <input type="hidden" name="action" value="save_draft_booking">
                                <input type="hidden" name="edit_booking_id" value="<?php echo $editBookingId; ?>">
                                <input type="hidden" name="client_id" value="<?php echo $_SESSION['user_id']; ?>">
                                <input type="hidden" name="quote_id" value="<?php echo $isDirect ? '' : $quote['id']; ?>">
                                <input type="hidden" name="tour_id" value="<?php echo $isDirect ? $tour['id'] : ''; ?>">
                                <input type="hidden" name="tour_name" value="<?php echo htmlspecialchars($tourCategory); ?>">
                                <input type="hidden" name="total_price" id="total_price_hidden" value="<?php echo $totalPrice; ?>">
                                <input type="hidden" name="checkout_intent" id="checkout_intent" value="false">
                                
                                <button type="button" class="btn-outline-primary" id="btnDraft" onclick="submitBooking(false)"><i class="far fa-bookmark" style="margin-right: 8px;"></i> Add to My Bookings</button>
                                <button type="button" class="btn-green" id="btnCheckout" onclick="submitBooking(true)">Checkout <span id="checkout_btn_price">LKR <?php echo number_format($totalPrice, 2); ?></span> <i class="fas fa-arrow-right" style="margin-left: 8px;"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </main>
    </div>
</div>

<script>
    const isDirect = <?php echo $isDirect ? 'true' : 'false'; ?>;
    const basePrice = <?php echo $isDirect ? $adultPrice : $totalPrice; ?>;
    const childPrice = <?php echo $isDirect ? $childPrice : '0'; ?>;
    
    function updateGuests() {
        const adults = parseInt(document.getElementById('adults').value) || 0;
        const children = parseInt(document.getElementById('children').value) || 0;
        const total = adults + children;
        document.getElementById('total_guests').value = total;
        
        // If it's a direct tour, calculate dynamic price based on adults and children
        if (isDirect) {
            const adultsTotal = basePrice * adults;
            const childrenTotal = childPrice * children;
            const calculatedPrice = adultsTotal + childrenTotal;
            
            document.getElementById('summary_adults').innerText = adults;
            document.getElementById('summary_adults_total').innerText = 'LKR ' + new Intl.NumberFormat('en-US', { minimumFractionDigits: 2 }).format(adultsTotal);
            
            document.getElementById('summary_children').innerText = children;
            document.getElementById('summary_children_total').innerText = 'LKR ' + new Intl.NumberFormat('en-US', { minimumFractionDigits: 2 }).format(childrenTotal);
            
            document.getElementById('total_price_hidden').value = calculatedPrice;
            document.getElementById('display_price').innerText = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2 }).format(calculatedPrice);
            document.getElementById('checkout_btn_price').innerText = 'LKR ' + new Intl.NumberFormat('en-US', { minimumFractionDigits: 2 }).format(calculatedPrice);
        }
    }
    
    document.getElementById('adults').addEventListener('input', updateGuests);
    document.getElementById('children').addEventListener('input', updateGuests);
    updateGuests(); // initial call
    
    function submitBooking(isCheckout) {
        // Validate form
        const form = document.getElementById('bookingForm');
        if (!form.checkValidity()) {
            alert('Please fill out all required fields, including your Travel Date and Pickup details.');
            form.reportValidity();
            return;
        }
        
        const dateVal = document.getElementById('travel_date').value;
        if (!dateVal) {
            alert('Please select a valid travel date.');
            return;
        }
        
        document.getElementById('checkout_intent').value = isCheckout ? 'true' : 'false';
        
        const btnDraft = document.getElementById('btnDraft');
        const btnCheckout = document.getElementById('btnCheckout');
        
        const originalDraftText = btnDraft.innerHTML;
        const originalCheckoutText = btnCheckout.innerHTML;
        
        if (isCheckout) {
            btnCheckout.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Preparing Checkout...';
        } else {
            btnDraft.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        }
        
        btnDraft.disabled = true;
        btnCheckout.disabled = true;
        
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        
        fetch('api_booking.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                if (isCheckout) {
                    window.location.href = 'checkout.php?booking_id=' + res.booking_id;
                } else {
                    window.location.href = 'client_bookings.php';
                }
            } else {
                alert(res.error || 'Failed to process booking.');
                btnDraft.innerHTML = originalDraftText;
                btnCheckout.innerHTML = originalCheckoutText;
                btnDraft.disabled = false;
                btnCheckout.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            alert('A network error occurred.');
            btnDraft.innerHTML = originalDraftText;
            btnCheckout.innerHTML = originalCheckoutText;
            btnDraft.disabled = false;
            btnCheckout.disabled = false;
        });
    }
</script>
</body>
</html>
