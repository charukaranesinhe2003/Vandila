<?php
$adminName = $_SESSION['user_name'] ?? 'Jaliya Weerasinghe';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quote Builder - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    <style>
        .builder-layout { display: flex; gap: 20px; margin-top: 20px; align-items: flex-start; }
        .context-panel { flex: 0 0 320px; background: white; border-radius: 12px; border: 1px solid var(--border-color); padding: 20px; }
        .workspace-panel { flex: 1; background: white; border-radius: 12px; border: 1px solid var(--border-color); padding: 20px; }
        
        .context-item { margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color); }
        .context-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .context-label { display: block; font-size: 0.75rem; color: var(--text-gray); text-transform: uppercase; font-weight: 600; margin-bottom: 5px; }
        .context-value { font-weight: 500; color: var(--text-dark); }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.85rem; }
        .form-group select, .form-group input { width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; font-family: 'Inter'; }
        
        table.items-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table.items-table th { background: #f8fafc; padding: 12px; text-align: left; font-size: 0.8rem; color: var(--text-gray); text-transform: uppercase; border-bottom: 1px solid var(--border-color); }
        table.items-table td { padding: 10px; border-bottom: 1px solid #f1f5f9; }
        table.items-table input { width: 100%; padding: 8px; border: 1px solid var(--border-color); border-radius: 4px; }
        
        .totals-box { margin-top: 20px; padding: 15px; background: #f8fafc; border-radius: 8px; text-align: right; }
        .total-row { display: flex; justify-content: flex-end; gap: 20px; margin-bottom: 5px; font-size: 0.9rem; color: var(--text-gray); }
        .grand-total { display: flex; justify-content: flex-end; gap: 20px; margin-top: 10px; font-size: 1.25rem; font-weight: 700; color: var(--primary-blue); border-top: 1px solid var(--border-color); padding-top: 10px; }
        
        .btn-add-item { background: transparent; border: 1px dashed var(--primary-blue); color: var(--primary-blue); padding: 8px 15px; border-radius: 6px; cursor: pointer; display: inline-block; margin-top: 15px; }

        @media (max-width: 991px) {
            .page-header-flex { flex-direction: column !important; align-items: flex-start !important; gap: 15px; }
            .builder-layout { flex-direction: column; }
            .context-panel { flex: none; width: 100%; }
            .workspace-panel { flex: none; width: 100%; }
            .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
            table.items-table { min-width: 600px; }
        }
    </style>
</head>
<body>

<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/admin_sidebar.php'; ?>

    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle"><i class="fas fa-bars"></i></button>
                <div class="breadcrumb">
                    <i class="fas fa-home"></i> Admin Dashboard / <span>Quote Builder</span>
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
        
        <main class="dashboard-content">
            <div class="content-wrapper">
                
                <div class="page-header page-header-flex" style="display:flex; justify-content:space-between; align-items:center;">
                    <div class="page-title">
                        <h2>Quote Builder</h2>
                        <p>Draft and send a professional budget quote to the client.</p>
                    </div>
                    <div>
                    </div>
                </div>

                <div class="builder-layout">
                    <!-- Left Context Panel -->
                    <div class="context-panel">
                        <h4 style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid var(--primary-blue);">Request Context</h4>
                        
                        <?php if ($requestData): ?>
                            <input type="hidden" id="requestId" value="<?php echo $requestData['id']; ?>">
                            <input type="hidden" id="clientId" value="<?php echo $requestData['client_id']; ?>">
                            
                            <div class="context-item">
                                <span class="context-label">Client</span>
                                <div class="context-value">
                                    <i class="far fa-user" style="color:var(--text-gray);"></i> <?php echo htmlspecialchars($requestData['full_name']); ?><br>
                                    <span style="font-size:0.8rem; font-weight:400;"><?php echo htmlspecialchars($requestData['email']); ?></span>
                                </div>
                            </div>
                            <div class="context-item">
                                <span class="context-label">Destination & Route</span>
                                <div class="context-value">
                                    <i class="fas fa-map-marker-alt" style="color:var(--text-gray);"></i> <?php echo htmlspecialchars($requestData['destination']); ?><br>
                                    <span style="font-size:0.8rem; font-weight:400;">Route: <?php echo htmlspecialchars($requestData['route']); ?></span><br>
                                    <span style="font-size:0.8rem; font-weight:400;">Category: <?php echo htmlspecialchars($requestData['tour_category']); ?></span>
                                </div>
                            </div>
                            <div class="context-item">
                                <span class="context-label">Travel Dates & Duration</span>
                                <div class="context-value">
                                    <i class="far fa-calendar-alt" style="color:var(--text-gray);"></i> <?php echo date('d M Y', strtotime($requestData['start_date'])); ?> to <?php echo date('d M Y', strtotime($requestData['end_date'])); ?><br>
                                    <span style="font-size:0.8rem; font-weight:400;"><?php echo $requestData['duration_days']; ?> Days</span>
                                </div>
                            </div>
                            <div class="context-item">
                                <span class="context-label">Travelers</span>
                                <div class="context-value">
                                    <i class="fas fa-users" style="color:var(--text-gray);"></i> <?php echo $requestData['adults']; ?> Adults, <?php echo $requestData['children']; ?> Children
                                </div>
                            </div>
                            <div class="context-item">
                                <span class="context-label">Accommodation & Transport</span>
                                <div class="context-value">
                                    <span style="font-size:0.85rem;"><i class="fas fa-bed" style="color:var(--text-gray);"></i> <?php echo htmlspecialchars($requestData['hotel_category']); ?> (<?php echo htmlspecialchars($requestData['room_type']); ?>)</span><br>
                                    <span style="font-size:0.85rem;"><i class="fas fa-car" style="color:var(--text-gray);"></i> <?php echo htmlspecialchars($requestData['transport_preference']); ?></span>
                                </div>
                            </div>
                            <div class="context-item">
                                <span class="context-label">Requirements & Activities</span>
                                <div class="context-value">
                                    <span style="font-size:0.85rem;"><i class="fas fa-utensils" style="color:var(--text-gray);"></i> <?php echo htmlspecialchars($requestData['meal_plan']); ?></span><br>
                                    <span style="font-size:0.85rem;"><i class="fas fa-language" style="color:var(--text-gray);"></i> <?php echo htmlspecialchars($requestData['preferred_language']); ?></span><br>
                                    <span style="font-size:0.85rem;"><i class="fas fa-map-pin" style="color:var(--text-gray);"></i> <?php echo htmlspecialchars($requestData['pickup_location']); ?></span><br>
                                    <div style="margin-top: 5px; font-size: 0.8rem;">
                                        <strong>Activities:</strong> 
                                        <?php 
                                            $acts = json_decode($requestData['activities'], true);
                                            echo (!empty($acts) && is_array($acts)) ? implode(', ', $acts) : 'None';
                                        ?>
                                    </div>
                                    <?php if(!empty($requestData['special_requests'])): ?>
                                        <div style="margin-top: 5px; font-size: 0.8rem; background: #f8fafc; padding: 5px; border-radius: 4px;">
                                            <strong>Special Requests:</strong><br>
                                            <?php echo nl2br(htmlspecialchars($requestData['special_requests'])); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="context-item">
                                <span class="context-label">Client Budget Range</span>
                                <div class="context-value" style="color:var(--accent-green); font-size:1.1rem;">
                                    LKR <?php echo number_format($requestData['budget_min'], 2); ?> - <?php echo number_format($requestData['budget_max'], 2); ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <p style="color:red;">No valid request selected. Please select a pending task from the Dashboard.</p>
                        <?php endif; ?>
                    </div>

                    <!-- Right Workspace Panel -->
                    <div class="workspace-panel">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                            <h4 style="margin: 0;">Quotation Details</h4>
                            <div style="width: 250px;">
                                <select id="templateSelect" onchange="importTemplate()" style="padding: 8px; border-radius: 6px; border: 1px solid var(--border-color); width: 100%;">
                                    <option value="">-- Import a Template --</option>
                                    <?php foreach ($templates as $tpl): ?>
                                        <option value="<?php echo $tpl['id']; ?>"><?php echo htmlspecialchars($tpl['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="items-table">
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th style="width: 150px;">Unit Cost (LKR)</th>
                                        <th style="width: 100px;">Qty</th>
                                        <th style="width: 150px; text-align:right;">Subtotal</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="quoteItemsBody">
                                    <!-- Dynamic rows go here -->
                                </tbody>
                            </table>
                            <button type="button" class="btn-add-item" onclick="addLineItem()">+ Add Line Item</button>
                        </div>

                        <div class="totals-box">
                            <div class="grand-total">
                                <span>Grand Total:</span>
                                <span>LKR <span id="grandTotalLabel">0.00</span></span>
                            </div>
                            <p style="font-size:0.75rem; color:var(--text-gray); margin-top:5px;">Prices are inclusive of all taxes.</p>
                        </div>

                        <div style="margin-top: 30px; display: flex; justify-content: flex-end; gap: 15px;">
                            <button type="button" class="btn-blue-sm" style="background: white; color: var(--primary-blue); border: 1px solid var(--primary-blue);">Save as Draft</button>
                            <button type="button" class="btn-green-full" style="width: auto; padding: 12px 30px;" onclick="finalizeQuote()">
                                <i class="far fa-paper-plane"></i> Finalize & Send Quote
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<!-- Custom Finalize Modal -->
<div id="finalizeModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; padding: 30px; border-radius: 12px; width: 90%; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center; position: relative;">
        <div style="width: 60px; height: 60px; border-radius: 50%; background: #d1fae5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; margin: 0 auto 20px;">
            <i class="far fa-paper-plane"></i>
        </div>
        <h3 style="margin-top: 0; color: #0f172a; font-size: 1.25rem;">Finalize Quote</h3>
        <p style="color: #64748b; margin-bottom: 25px; line-height: 1.5; font-size: 0.95rem;">Are you sure you want to finalize and send this quote to the client?</p>
        <div style="display: flex; gap: 10px; justify-content: center;">
            <button type="button" onclick="hideFinalizeModal()" class="btn-blue-sm" style="flex: 1; background: white; color: #64748b; border: 1px solid #cbd5e1; font-weight: 600;">Cancel</button>
            <button type="button" id="confirmFinalizeBtn" onclick="executeFinalizeQuote()" class="btn-green-full" style="flex: 1; padding: 10px; font-weight: 600; width: auto; box-shadow: none;">Yes, Send</button>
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
// Format currency
const formatter = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

// Recalculate totals
function calculateTotals() {
    let total = 0;
    const rows = document.querySelectorAll('#quoteItemsBody tr');
    
    rows.forEach(row => {
        const costInput = row.querySelector('.item-cost');
        const qtyInput = row.querySelector('.item-qty');
        const subLabel = row.querySelector('.item-subtotal');
        
        const costStr = costInput.value.replace(/,/g, '');
        const cost = parseFloat(costStr) || 0;
        const qty = parseInt(qtyInput.value) || 0;
        const sub = cost * qty;
        
        subLabel.textContent = formatter.format(sub);
        total += sub;
    });
    
    document.getElementById('grandTotalLabel').textContent = formatter.format(total);
}

// Add a single blank line item
function addLineItem(desc = '', cost = '', qty = 1) {
    const tbody = document.getElementById('quoteItemsBody');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" class="item-desc" value="${desc}" placeholder="Item description..."></td>
        <td><input type="text" class="item-cost" value="${cost}" placeholder="0.00" oninput="calculateTotals()"></td>
        <td><input type="number" min="1" class="item-qty" value="${qty}" oninput="calculateTotals()"></td>
        <td style="text-align:right; font-weight:600; color:var(--text-dark);">LKR <span class="item-subtotal">0.00</span></td>
        <td><button type="button" onclick="this.parentElement.parentElement.remove(); calculateTotals();" style="color: red; border:none; background:transparent; cursor:pointer;"><i class="fas fa-trash"></i></button></td>
    `;
    tbody.appendChild(tr);
    calculateTotals();
}

// Import a template via AJAX
function importTemplate() {
    const sel = document.getElementById('templateSelect');
    const tid = sel.value;
    if (!tid) return;
    
    // Clear existing items
    document.getElementById('quoteItemsBody').innerHTML = '';
    
    fetch(`api_quote.php?action=get_template_items&template_id=${tid}`)
        .then(res => res.json())
        .then(data => {
            if (data.success && data.items) {
                data.items.forEach(item => {
                    addLineItem(item.description, item.default_cost, item.default_quantity);
                });
            }
        });
        
    // Reset dropdown
    sel.value = '';
}

// Submit Final Quote
function finalizeQuote() {
    const reqId = document.getElementById('requestId')?.value;
    const clientId = document.getElementById('clientId')?.value;
    
    if (!reqId || !clientId) {
        showAlert('Error', 'Cannot send quote: No associated Custom Tour Request.', 'error');
        return;
    }
    
    const itemRows = document.querySelectorAll('#quoteItemsBody tr');
    let items = [];
    itemRows.forEach(row => {
        let d = row.querySelector('.item-desc').value;
        let costStr = row.querySelector('.item-cost').value.replace(/,/g, '');
        let c = parseFloat(costStr);
        let q = parseInt(row.querySelector('.item-qty').value);
        if (d && c) {
            items.push({ desc: d, cost: c, qty: q });
        }
    });
    
    if (items.length === 0) {
        showAlert('Error', 'Please add at least one line item to the quote.', 'error');
        return;
    }
    
    // Show Modal instead of native confirm
    window.pendingQuotePayload = {
        action: 'save_quote',
        request_id: reqId,
        client_id: clientId,
        items: items
    };
    document.getElementById('finalizeModal').style.display = 'flex';
}

function hideFinalizeModal() {
    document.getElementById('finalizeModal').style.display = 'none';
}

function executeFinalizeQuote() {
    if (!window.pendingQuotePayload) return;
    
    const btn = document.getElementById('confirmFinalizeBtn');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    btn.disabled = true;
    
    fetch('api_quote.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(window.pendingQuotePayload)
    })
    .then(res => res.json())
    .then(data => {
        hideFinalizeModal();
        if (data.success) {
            showAlert('Success!', data.message, 'success', () => {
                window.location.href = 'admin_dashboard.php';
            });
        } else {
            showAlert('Error', data.error || 'An error occurred.', 'error');
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    })
    .catch(err => {
        hideFinalizeModal();
        showAlert('Error', 'A network error occurred.', 'error');
        console.error(err);
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

// Initialize with existing quote items if any, otherwise a blank row
document.addEventListener('DOMContentLoaded', () => {
    <?php if (!empty($existingQuote) && !empty($existingQuote['items'])): ?>
        const existingItems = <?php echo json_encode($existingQuote['items']); ?>;
        existingItems.forEach(item => {
            addLineItem(item.description, item.unit_cost, item.quantity);
        });
        
        // Also update button text
        const finalizeBtn = document.querySelector('button[onclick="finalizeQuote()"]');
        if(finalizeBtn) {
            finalizeBtn.innerHTML = '<i class="far fa-paper-plane"></i> Update & Re-send Quote';
        }
    <?php else: ?>
        if(document.getElementById('quoteItemsBody').children.length === 0) {
            addLineItem();
        }
    <?php endif; ?>
});
</script>
</body>
</html>
