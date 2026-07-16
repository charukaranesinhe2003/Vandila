<?php
$clientName = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Quotes - J Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        .quote-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid var(--border-color);
        }
        .quote-card.status-PENDING_REVIEW { border-left-color: #f59e0b; }
        .quote-card.status-QUOTE_DRAFTED { border-left-color: #3b82f6; }
        .quote-card.status-AWAITING_CONFIRMATION { border-left-color: #8b5cf6; }
        .quote-card.status-CONFIRMED { border-left-color: #10b981; }
        
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }
        .badge.PENDING_REVIEW { background: #fef3c7; color: #d97706; }
        .badge.QUOTE_DRAFTED { background: #dbeafe; color: #2563eb; }
        .badge.AWAITING_CONFIRMATION { background: #ede9fe; color: #7c3aed; }
        .badge.CONFIRMED { background: #d1fae5; color: #059669; }
        
        .quote-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f1f5f9;
        }
        .quote-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        .detail-item {
            font-size: 0.9rem;
        }
        .detail-item span {
            display: block;
            color: #64748b;
            font-size: 0.8rem;
            margin-bottom: 3px;
        }
        .quote-action-area {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn-accept {
            background: var(--accent-green);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-edit {
            background: transparent;
            color: var(--primary-blue);
            border: 1px solid var(--primary-blue);
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
        }
        .line-items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
        .line-items-table th, .line-items-table td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }
        .line-items-table th {
            color: #64748b;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="dashboard-layout">
    
    <!-- Sidebar -->
    <?php include __DIR__ . '/../partials/client_sidebar.php'; ?>

    <!-- Main Area -->
    <div class="main-area">
        
        <?php 
        $pageTitle = 'My Quotes';
        include __DIR__ . '/../partials/client_topbar.php'; 
        ?>
        
        <main class="dashboard-content">
            <h2 style="margin-bottom: 25px; color: var(--primary-blue);">My Custom Tour Quotes</h2>
            
            <?php if (empty($requests)): ?>
                <div style="background: white; padding: 40px; text-align: center; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <i class="far fa-folder-open" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 15px;"></i>
                    <h3 style="color: #475569; margin-bottom: 10px;">No requests found</h3>
                    <p style="color: #64748b; margin-bottom: 20px;">You haven't requested any custom tours yet.</p>
                    <a href="customize-tour.php" class="btn-green" style="text-decoration:none; padding: 10px 20px;">Customize a Tour Now</a>
                </div>
            <?php else: ?>
                <?php foreach ($requests as $req): ?>
                    <div class="quote-card status-<?php echo htmlspecialchars($req['status']); ?>">
                        <div class="quote-header">
                            <div>
                                <h3 style="margin:0 0 5px 0; color:var(--text-dark);"><?php echo htmlspecialchars($req['destination']); ?> - <?php echo htmlspecialchars($req['tour_category']); ?></h3>
                                <div style="font-size:0.85rem; color:#64748b;">
                                    Requested on: <?php echo date('d M Y', strtotime($req['created_at'])); ?>
                                </div>
                            </div>
                            <div class="badge <?php echo htmlspecialchars($req['status']); ?>">
                                <?php echo str_replace('_', ' ', htmlspecialchars($req['status'])); ?>
                            </div>
                        </div>
                        
                        <div class="quote-details">
                            <div class="detail-item">
                                <span>Travel Dates</span>
                                <i class="far fa-calendar-alt"></i> <?php echo date('d M', strtotime($req['start_date'])); ?> - <?php echo date('d M Y', strtotime($req['end_date'])); ?>
                            </div>
                            <div class="detail-item">
                                <span>Travelers</span>
                                <i class="fas fa-user-friends"></i> <?php echo $req['adults']; ?> Adults, <?php echo $req['children']; ?> Children
                            </div>
                            <div class="detail-item">
                                <span>Hotel & Transport</span>
                                <i class="fas fa-bed"></i> <?php echo htmlspecialchars($req['hotel_category']); ?><br>
                                <i class="fas fa-car"></i> <?php echo htmlspecialchars($req['transport_preference']); ?>
                            </div>
                        </div>
                        
                        <?php if ($req['status'] === 'AWAITING_CONFIRMATION' && !empty($req['quote'])): ?>
                            <!-- Show Quote Details -->
                            <div style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 15px; border: 1px solid #e2e8f0;">
                                <h4 style="margin-bottom: 15px; color: var(--primary-blue);"><i class="fas fa-file-invoice-dollar"></i> Proposed Itinerary & Budget</h4>
                                
                                <table class="line-items-table">
                                    <thead>
                                        <tr>
                                            <th>Description</th>
                                            <th>Qty</th>
                                            <th>Unit Cost</th>
                                            <th style="text-align: right;">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($req['quote']['items'] as $item): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($item['description']); ?></td>
                                                <td><?php echo $item['quantity']; ?></td>
                                                <td>LKR <?php echo number_format($item['unit_cost'], 2); ?></td>
                                                <td style="text-align: right;">LKR <?php echo number_format($item['unit_cost'] * $item['quantity'], 2); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                
                                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 2px solid #e2e8f0; padding-top: 15px; margin-top: 10px;">
                                    <div style="font-weight: 600; color: #475569;">Valid Until: <?php echo date('d M Y', strtotime($req['quote']['valid_until'])); ?></div>
                                    <div style="font-size: 1.2rem; font-weight: 700; color: var(--primary-blue);">Total: LKR <?php echo number_format($req['quote']['total_amount'], 2); ?></div>
                                </div>
                            </div>
                            
                            <div class="quote-action-area">
                                <span style="font-size: 0.9rem; color: #64748b;">Ready to proceed with this journey?</span>
                                <div>
                                    <button class="btn-edit" onclick="editPreferences(<?php echo $req['id']; ?>)">Change Preferences</button>
                                    <button class="btn-accept" onclick="acceptQuote(<?php echo $req['quote']['id']; ?>, <?php echo $req['id']; ?>)">Confirm & Reserve</button>
                                </div>
                            </div>
                            
                        <?php elseif ($req['status'] === 'CONFIRMED'): ?>
                            <div class="quote-action-area" style="background: #ecfdf5; border: 1px solid #a7f3d0; justify-content: space-between; align-items: center;">
                                <div style="display: flex; align-items: center;">
                                    <i class="fas fa-check-circle" style="color: #10b981; font-size: 1.5rem; margin-right: 15px;"></i>
                                    <div>
                                        <h4 style="color: #065f46; margin: 0 0 5px 0;">Tour Confirmed!</h4>
                                        <p style="margin: 0; font-size: 0.9rem; color: #047857;">Our team will contact you shortly to finalize payment and bookings. Total: LKR <?php echo number_format($req['quote']['total_amount'], 2); ?></p>
                                    </div>
                                </div>
                                <div>
                                    <?php if (!empty($req['booking'])): ?>
                                        <a href="client_bookings.php" class="btn-outline" style="border-color: #10b981; color: #10b981; text-decoration: none; display: inline-block;"><i class="far fa-calendar-check"></i> Tour Booked</a>
                                    <?php else: ?>
                                        <a href="book_tour.php?quote_id=<?php echo $req['quote']['id']; ?>" class="btn-accept" style="text-decoration: none; display: inline-block; background: #059669;"><i class="fas fa-ticket-alt"></i> Book Tour</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="quote-action-area" style="justify-content: space-between; align-items: center;">
                                <div style="display: flex; align-items: center;">
                                    <i class="fas fa-clock" style="color: #f59e0b; font-size: 1.5rem; margin-right: 15px;"></i>
                                    <div>
                                        <p style="margin: 0; font-size: 0.9rem; color: #475569;">Our travel experts are currently reviewing your preferences and drafting a custom quote. We'll notify you once it's ready.</p>
                                    </div>
                                </div>
                                <button class="btn-edit" onclick="editPreferences(<?php echo $req['id']; ?>)">Change Preferences</button>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
        </main>
    </div>
</div>

<!-- Custom Accept Quote Modal -->
<div id="acceptModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; padding: 30px; border-radius: 12px; width: 90%; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center; position: relative;">
        <div style="width: 60px; height: 60px; border-radius: 50%; background: #d1fae5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; margin: 0 auto 20px;">
            <i class="fas fa-check-circle"></i>
        </div>
        <h3 style="margin-top: 0; color: #0f172a; font-size: 1.25rem;">Confirm Quote</h3>
        <p style="color: #64748b; margin-bottom: 25px; line-height: 1.5; font-size: 0.95rem;">Are you sure you want to confirm and reserve this tour?</p>
        <div style="display: flex; gap: 10px; justify-content: center;">
            <button type="button" onclick="hideAcceptModal()" class="btn-blue-sm" style="flex: 1; background: white; color: #64748b; border: 1px solid #cbd5e1; font-weight: 600;">Cancel</button>
            <button type="button" id="confirmAcceptBtn" onclick="executeAcceptQuote()" class="btn-green-full" style="flex: 1; padding: 10px; font-weight: 600; width: auto; box-shadow: none;">Yes, Confirm</button>
        </div>
    </div>
</div>

<!-- Custom Success/Error Alert Modal -->
<div id="alertModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 1001; align-items: center; justify-content: center;">
    <div style="background: white; padding: 30px; border-radius: 12px; width: 90%; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center; position: relative;">
        <div id="alertIcon" style="width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; margin: 0 auto 20px;">
        </div>
        <h3 id="alertTitle" style="margin-top: 0; color: #0f172a; font-size: 1.25rem;">Notification</h3>
        <p id="alertMessage" style="color: #64748b; margin-bottom: 25px; line-height: 1.5; font-size: 0.95rem;"></p>
        <div style="display: flex; justify-content: center;">
            <button type="button" id="alertOkBtn" onclick="hideAlertModal()" class="btn-blue-sm" style="padding: 10px 30px; font-weight: 600;">OK</button>
        </div>
    </div>
</div>

<script>
function acceptQuote(quoteId, requestId) {
    window.pendingAcceptPayload = {
        action: 'accept_quote',
        quote_id: quoteId,
        request_id: requestId
    };
    document.getElementById('acceptModal').style.display = 'flex';
}

function hideAcceptModal() {
    document.getElementById('acceptModal').style.display = 'none';
}

function showAlert(title, message, type, onOk) {
    const iconContainer = document.getElementById('alertIcon');
    if (type === 'success') {
        iconContainer.style.background = '#d1fae5';
        iconContainer.style.color = '#059669';
        iconContainer.innerHTML = '<i class="fas fa-check"></i>';
    } else {
        iconContainer.style.background = '#fee2e2';
        iconContainer.style.color = '#dc2626';
        iconContainer.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
    }
    
    document.getElementById('alertTitle').textContent = title;
    document.getElementById('alertMessage').textContent = message;
    
    const okBtn = document.getElementById('alertOkBtn');
    okBtn.onclick = function() {
        document.getElementById('alertModal').style.display = 'none';
        if (typeof onOk === 'function') onOk();
    };
    
    document.getElementById('alertModal').style.display = 'flex';
}

function hideAlertModal() {
    document.getElementById('alertModal').style.display = 'none';
}

function executeAcceptQuote() {
    if (!window.pendingAcceptPayload) return;
    
    const btn = document.getElementById('confirmAcceptBtn');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Confirming...';
    btn.disabled = true;
    
    fetch('api_quote.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(window.pendingAcceptPayload)
    })
    .then(res => res.json())
    .then(data => {
        hideAcceptModal();
        if(data.success) {
            showAlert('Success!', 'Quote confirmed successfully!', 'success', () => window.location.reload());
        } else {
            showAlert('Error', data.error || 'Failed to confirm quote.', 'error');
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    })
    .catch(err => {
        hideAcceptModal();
        showAlert('Error', 'A network error occurred.', 'error');
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

function editPreferences(requestId) {
    window.location.href = 'customize-tour.php?id=' + requestId;
}
</script>

</body>
</html>
