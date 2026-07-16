<?php
$clientName = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - J Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        .checkout-layout { display: grid; grid-template-columns: 1fr 400px; gap: 30px; align-items: start; }
        .checkout-card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; border: 1px solid var(--border-color); }
        .checkout-card h3 { color: var(--primary-blue); margin-top: 0; margin-bottom: 20px; font-size: 1.3rem; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; }
        .payment-method { border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; margin-bottom: 15px; display: flex; align-items: center; gap: 15px; cursor: pointer; transition: all 0.2s; }
        .payment-method:hover { border-color: var(--primary-blue); background: #f8fafc; }
        .payment-method.active { border-color: var(--primary-blue); background: #eff6ff; }
        .payment-method input[type="radio"] { width: 18px; height: 18px; accent-color: var(--primary-blue); }
        .payment-method i { font-size: 1.5rem; color: #64748b; }
        .payment-method.active i { color: var(--primary-blue); }
        .card-details { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-top: 15px; }
        .form-row { display: flex; gap: 15px; margin-bottom: 15px; }
        .form-group { flex: 1; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: #475569; font-size: 0.9rem; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-family: 'Inter'; font-size: 0.95rem; box-sizing: border-box; }
        .summary-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid var(--border-color); position: sticky; top: 30px; }
        .summary-header { background: var(--primary-blue); color: white; padding: 20px; }
        .summary-header h4 { margin: 0 0 5px 0; font-size: 1.2rem; }
        .summary-header p { margin: 0; font-size: 0.9rem; opacity: 0.9; }
        .summary-body { padding: 25px; }
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 0.95rem; }
        .summary-item span:first-child { color: #64748b; }
        .summary-item span:last-child { color: #1e293b; font-weight: 500; text-align: right; }
        .summary-total { border-top: 2px dashed #cbd5e1; margin-top: 20px; padding-top: 20px; display: flex; justify-content: space-between; align-items: center; }
        .summary-total span { font-size: 1.1rem; font-weight: 600; color: #475569; }
        .summary-total strong { font-size: 1.6rem; color: var(--accent-green); }
        .btn-pay { background: #059669; color: white; border: none; padding: 16px; border-radius: 8px; font-size: 1.1rem; font-weight: 600; cursor: pointer; width: 100%; display: block; text-align: center; margin-top: 25px; transition: background 0.2s; }
        .btn-pay:hover { background: #047857; }
        .btn-pay:disabled { background: #94a3b8; cursor: not-allowed; }
        .secure-badge { display: flex; align-items: center; justify-content: center; gap: 8px; color: #64748b; font-size: 0.85rem; margin-top: 15px; }
        
        #success-screen { display: none; text-align: center; padding: 60px 20px; background: white; border-radius: 12px; border: 1px solid var(--border-color); grid-column: 1 / -1; }
        
        @media (max-width: 1024px) {
            .checkout-layout { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/client_sidebar.php'; ?>
    <div class="main-area">
        <?php 
        $pageTitle = 'Checkout';
        include __DIR__ . '/../partials/client_topbar.php'; 
        ?>

        <main class="dashboard-content">
            <h2 style="margin-bottom: 25px; color: var(--primary-blue);">Secure Checkout</h2>
            
            <div id="success-screen">
                <i class="fas fa-check-circle" style="font-size: 5rem; color: #10b981; margin-bottom: 25px;"></i>
                <h2 style="color: var(--text-dark); margin-bottom: 15px;">Payment Successful!</h2>
                <p style="color: var(--text-gray); max-width: 500px; margin: 0 auto; font-size: 1.1rem; line-height: 1.6;">Your payment has been processed securely and your booking is confirmed. Check your email for the receipt and itinerary.</p>
                <a href="client_bookings.php" class="btn-green" style="width: auto; padding: 14px 40px; display: inline-block; margin-top: 30px;">View My Bookings</a>
            </div>

            <div class="checkout-layout" id="checkout-container">
                <div class="form-column">
                    <div class="checkout-card">
                        <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
                        
                        <label class="payment-method active">
                            <input type="radio" name="payment_type" value="card" checked>
                            <i class="fab fa-cc-visa"></i>
                            <i class="fab fa-cc-mastercard"></i>
                            <i class="fab fa-cc-amex"></i>
                            <span style="font-weight: 500; font-size: 1.05rem;">Credit or Debit Card</span>
                        </label>
                        
                        <div class="card-details">
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label>Cardholder Name</label>
                                <input type="text" id="card_name" placeholder="John Doe" value="<?php echo htmlspecialchars($clientName); ?>" required>
                            </div>
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label>Card Number</label>
                                <input type="text" id="card_number" placeholder="XXXX XXXX XXXX XXXX" maxlength="19" required>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Expiry Date</label>
                                    <input type="text" id="card_expiry" placeholder="MM/YY" maxlength="5" required>
                                </div>
                                <div class="form-group">
                                    <label>CVC</label>
                                    <input type="text" id="card_cvc" placeholder="123" maxlength="4" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sidebar-column">
                    <div class="summary-card">
                        <div class="summary-header">
                            <h4>Order Summary</h4>
                            <p><?php echo htmlspecialchars($checkoutData['tour_name']); ?></p>
                        </div>
                        <div class="summary-body">
                            <div class="summary-item">
                                <span>Travel Date</span>
                                <span><?php echo date('d M Y', strtotime($checkoutData['travel_date'])); ?></span>
                            </div>
                            <div class="summary-item">
                                <span>Guests</span>
                                <span><?php echo (int)($checkoutData['total_guests']); ?> Person(s)</span>
                            </div>
                            <div class="summary-item">
                                <span>Pickup</span>
                                <span><?php echo htmlspecialchars($checkoutData['pickup_location'] ?? 'N/A'); ?> at <?php echo htmlspecialchars($checkoutData['pickup_time'] ?? ''); ?></span>
                            </div>
                            
                            <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 20px 0;">
                            
                            <div class="summary-item">
                                <span>Subtotal</span>
                                <span>LKR <?php echo number_format($checkoutData['total_price'], 2); ?></span>
                            </div>
                            <div class="summary-item">
                                <span>Taxes & Fees</span>
                                <span>Included</span>
                            </div>
                            
                            <div class="summary-total">
                                <span>Total to Pay</span>
                                <strong>LKR <?php echo number_format($checkoutData['total_price'], 2); ?></strong>
                            </div>
                            
                            <button type="button" class="btn-pay" id="payBtn">
                                <i class="fas fa-lock" style="margin-right: 8px;"></i> Pay LKR <?php echo number_format($checkoutData['total_price'], 2); ?>
                            </button>
                            
                            <div class="secure-badge">
                                <i class="fas fa-shield-alt"></i> 256-bit SSL Secure Checkout
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    // Simple mock formatting for the credit card form
    document.getElementById('card_number').addEventListener('input', function (e) {
        let value = e.target.value.replace(/\D/g, '');
        let formattedValue = '';
        for (let i = 0; i < value.length; i++) {
            if (i > 0 && i % 4 === 0) {
                formattedValue += ' ';
            }
            formattedValue += value[i];
        }
        e.target.value = formattedValue;
    });

    document.getElementById('card_expiry').addEventListener('input', function (e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
        }
        e.target.value = value;
    });
    
    document.getElementById('payBtn').addEventListener('click', function() {
        // Mock Validation
        const cardNum = document.getElementById('card_number').value;
        const cardExp = document.getElementById('card_expiry').value;
        const cardCvc = document.getElementById('card_cvc').value;
        
        if (cardNum.length < 15 || cardExp.length < 5 || cardCvc.length < 3) {
            alert('Please enter valid credit card details.');
            return;
        }
        
        const btn = this;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing Payment...';
        btn.disabled = true;
        
        // Simulate API call delay
        setTimeout(() => {
            fetch('api_booking.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'process_payment', payment_method: 'card', booking_id: <?php echo $checkoutData['id']; ?> })
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    document.getElementById('checkout-container').style.display = 'none';
                    document.getElementById('success-screen').style.display = 'block';
                } else {
                    alert(res.error || 'Payment failed.');
                    btn.innerHTML = '<i class="fas fa-lock" style="margin-right: 8px;"></i> Pay Now';
                    btn.disabled = false;
                }
            })
            .catch(err => {
                console.error(err);
                alert('A network error occurred.');
                btn.innerHTML = '<i class="fas fa-lock" style="margin-right: 8px;"></i> Pay Now';
                btn.disabled = false;
            });
        }, 1500);
    });
</script>
</body>
</html>
