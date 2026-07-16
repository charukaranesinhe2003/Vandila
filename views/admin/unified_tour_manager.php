<?php
$adminName = $_SESSION['user_name'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unified Tour Manager - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    <style>
        .unified-layout {
            display: flex;
            gap: 20px;
            margin-top: 20px;
            height: calc(100vh - 180px); /* Fill remaining height */
        }
        /* Left Pane - Request List */
        .master-pane {
            flex: 0 0 380px;
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .master-header {
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
            background: #f8fafc;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .master-header h3 { margin: 0; font-size: 1.1rem; color: var(--text-dark); }
        .master-list {
            flex: 1;
            overflow-y: auto;
            padding: 0;
            margin: 0;
            list-style: none;
        }
        .request-item {
            padding: 15px 20px;
            border-bottom: 1px solid #f1f5f9;
            cursor: pointer;
            transition: background 0.2s;
        }
        .request-item:hover { background: #f8fafc; }
        .request-item.active { background: #eff6ff; border-left: 4px solid var(--primary-blue); }
        .req-header { display: flex; justify-content: space-between; margin-bottom: 8px; }
        .req-client { font-weight: 600; color: var(--text-dark); font-size: 0.95rem; }
        .req-id { font-size: 0.75rem; color: var(--text-gray); }
        .req-dest { font-size: 0.85rem; color: #475569; margin-bottom: 8px; display: flex; align-items: center; gap: 5px; }
        .req-footer { display: flex; justify-content: space-between; align-items: center; }
        .req-date { font-size: 0.75rem; color: var(--text-gray); }
        
        /* Right Pane - Detail & Builder */
        .detail-pane {
            flex: 1;
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .detail-header {
            padding: 15px 25px;
            border-bottom: 1px solid var(--border-color);
            background: #f8fafc;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .detail-header h3 { margin: 0; font-size: 1.1rem; color: var(--text-dark); }
        .detail-content {
            flex: 1;
            overflow-y: auto;
            padding: 25px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        /* Context Summary */
        .context-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .cg-item { font-size: 0.85rem; }
        .cg-label { display: block; color: var(--text-gray); text-transform: uppercase; font-size: 0.7rem; font-weight: 600; margin-bottom: 4px; }
        .cg-value { color: var(--text-dark); font-weight: 500; }
        
        /* Builder Table */
        table.items-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table.items-table th { background: #f8fafc; padding: 12px; text-align: left; font-size: 0.8rem; color: var(--text-gray); text-transform: uppercase; border-bottom: 1px solid var(--border-color); }
        table.items-table td { padding: 10px; border-bottom: 1px solid #f1f5f9; }
        table.items-table input { width: 100%; padding: 8px; border: 1px solid var(--border-color); border-radius: 4px; }
        
        .totals-box { margin-top: 20px; padding: 15px; background: #f8fafc; border-radius: 8px; text-align: right; }
        .grand-total { display: flex; justify-content: flex-end; gap: 20px; margin-top: 10px; font-size: 1.25rem; font-weight: 700; color: var(--primary-blue); border-top: 1px solid var(--border-color); padding-top: 10px; }
        .btn-add-item { background: transparent; border: 1px dashed var(--primary-blue); color: var(--primary-blue); padding: 8px 15px; border-radius: 6px; cursor: pointer; display: inline-block; margin-top: 15px; }
        
        /* Empty State */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: var(--text-gray);
        }
        .empty-state i { font-size: 4rem; color: #cbd5e1; margin-bottom: 15px; }

        /* Custom Header Styles */
        .um-header {
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 0;
        }
        .um-header-actions {
            display: flex; 
            gap: 12px; 
            align-items: center;
        }

        /* Mobile Responsiveness */
        @media (max-width: 992px) {
            .um-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            .unified-layout {
                flex-direction: column;
                height: auto;
            }
            .master-pane {
                flex: none;
                width: 100%;
                max-height: 400px;
                margin-bottom: 20px;
            }
            .detail-pane {
                flex: none;
                width: 100%;
                min-height: 500px;
            }
            .context-grid {
                grid-template-columns: 1fr;
            }
            table.items-table {
                display: block;
                overflow-x: auto;
            }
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
                    <i class="fas fa-home"></i> Admin Dashboard / <span>Tour Manager</span>
                </div>
            </div>
            
            <div class="topbar-center">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search requests..." id="managerSearch" oninput="filterRequests()">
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
                        <span class="user-name"><?php echo htmlspecialchars($adminName); ?></span>
                        <span class="user-id">Administrator</span>
                    </div>
                </a>
                <a href="logout.php" class="icon-btn" title="Logout" style="color: #ef4444; background: #fef2f2; margin-left: 15px; text-decoration: none; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; transition: all 0.2s;">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>

        <main class="dashboard-content" style="padding-bottom: 0;">
            <div class="page-header um-header">
                <div class="page-title">
                    <h2>Unified Tour Manager</h2>
                    <p>Review requests, construct quotes, and manage templates in one place.</p>
                </div>
                <div class="um-header-actions">
                    <button class="btn-outline-sm" onclick="openFormOptionsModal()" style="white-space: nowrap; padding: 10px 16px; display: flex; align-items: center; gap: 8px; border-radius: 8px; border: 1px solid #cbd5e1; background: white; color: var(--text-dark); cursor: pointer; transition: all 0.2s; font-weight: 500; font-family: 'Inter', sans-serif;"><i class="fas fa-sliders-h" style="color: var(--text-gray);"></i> Form Options</button>
                </div>
            </div>

            <div class="unified-layout">
                <!-- Left Pane: Request List -->
                <div class="master-pane">
                    <?php
                    $statusCounts = [
                        'ALL' => count($requests),
                        'PENDING_REVIEW' => 0,
                        'QUOTE_DRAFTED' => 0,
                        'AWAITING_CONFIRMATION' => 0,
                        'CONFIRMED' => 0,
                        'COMPLETED' => 0,
                        'CANCELLED' => 0
                    ];
                    foreach($requests as $r) {
                        if (isset($statusCounts[$r['status']])) {
                            $statusCounts[$r['status']]++;
                        } else {
                            $statusCounts[$r['status']] = 1;
                        }
                    }
                    ?>
                    <div class="master-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="margin: 0;"><i class="far fa-clipboard"></i> Requests</h3>
                        <select id="statusFilter" class="badge blue" onchange="filterRequests()" style="border: none; outline: none; cursor: pointer; font-size: 0.75rem; font-weight: 600; padding: 4px 8px; border-radius: 6px; appearance: auto; background-color: #eff6ff; color: #1e40af; max-width: 140px;">
                            <option value=""><?php echo $statusCounts['ALL']; ?> TOTAL</option>
                            <option value="PENDING_REVIEW">PENDING REVIEW (<?php echo $statusCounts['PENDING_REVIEW']; ?>)</option>
                            <option value="QUOTE_DRAFTED">QUOTE DRAFTED (<?php echo $statusCounts['QUOTE_DRAFTED']; ?>)</option>
                            <option value="AWAITING_CONFIRMATION">AWAITING CONFIRMATION (<?php echo $statusCounts['AWAITING_CONFIRMATION']; ?>)</option>
                            <option value="CONFIRMED">CONFIRMED (<?php echo $statusCounts['CONFIRMED']; ?>)</option>
                            <option value="COMPLETED">COMPLETED (<?php echo $statusCounts['COMPLETED']; ?>)</option>
                            <option value="CANCELLED">CANCELLED (<?php echo $statusCounts['CANCELLED']; ?>)</option>
                        </select>
                    </div>
                    <ul class="master-list" id="requestList">
                        <?php foreach($requests as $req): 
                            $badgeClass = 'orange'; 
                            if ($req['status'] == 'QUOTE_DRAFTED') $badgeClass = 'blue';
                            if ($req['status'] == 'AWAITING_CONFIRMATION') $badgeClass = 'purple';
                            if ($req['status'] == 'CONFIRMED') $badgeClass = 'green';
                        ?>
                            <li class="request-item" onclick="selectRequest(<?php echo $req['id']; ?>)" id="req-item-<?php echo $req['id']; ?>" data-name="<?php echo strtolower(htmlspecialchars($req['full_name'])); ?>" data-status="<?php echo htmlspecialchars($req['status']); ?>">
                                <div class="req-header">
                                    <span class="req-client"><?php echo htmlspecialchars($req['full_name']); ?></span>
                                    <span class="req-id">#<?php echo $req['id']; ?></span>
                                </div>
                                <div class="req-dest">
                                    <i class="fas fa-map-marker-alt" style="color: var(--primary-blue);"></i> <?php echo htmlspecialchars($req['destination']); ?>
                                </div>
                                <div class="req-footer">
                                    <span class="badge <?php echo $badgeClass; ?>"><?php echo str_replace('_', ' ', $req['status']); ?></span>
                                    <span class="req-date"><?php echo date('d M Y', strtotime($req['start_date'])); ?></span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                        <?php if(empty($requests)): ?>
                            <li style="padding: 20px; text-align: center; color: var(--text-gray);">No requests found.</li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Right Pane: Detail & Quote Builder -->
                <div class="detail-pane">
                    <div id="emptyDetail" class="empty-state">
                        <i class="far fa-hand-pointer"></i>
                        <h3>Select a Request</h3>
                        <p>Click on a tour request from the list to view details and build a quote.</p>
                    </div>

                    <div id="activeDetail" style="display: none; height: 100%; flex-direction: column;">
                        <div class="detail-header">
                            <h3><span id="detClientName">Client Name</span> - Request #<span id="detReqId"></span></h3>
                            <div id="detStatusBadge" class="badge"></div>
                        </div>
                        <div class="detail-content">
                            
                            <!-- Context Grid -->
                            <div class="context-grid">
                                <div class="cg-item">
                                    <span class="cg-label">Destination & Route</span>
                                    <div class="cg-value" id="detRoute"></div>
                                </div>
                                <div class="cg-item">
                                    <span class="cg-label">Dates & Travelers</span>
                                    <div class="cg-value" id="detDatesTrav"></div>
                                </div>
                                <div class="cg-item">
                                    <span class="cg-label">Client Budget</span>
                                    <div class="cg-value" id="detBudget" style="color:var(--accent-green);"></div>
                                </div>
                                <div class="cg-item">
                                    <span class="cg-label">Hotel & Transport</span>
                                    <div class="cg-value" id="detHotelTrans"></div>
                                </div>
                                <div class="cg-item">
                                    <span class="cg-label">Special Requests & Activities</span>
                                    <div class="cg-value" id="detSpecial" style="font-size: 0.8rem;"></div>
                                </div>
                                <div class="cg-item">
                                    <span class="cg-label">Contact</span>
                                    <div class="cg-value" id="detContact"></div>
                                </div>
                            </div>

                            <hr style="border: none; border-top: 1px dashed var(--border-color); margin: 0;">

                            <!-- Quote Builder Section -->
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <h4 style="margin: 0; color: var(--primary-blue);">Quote Builder</h4>
                                <div style="width: 250px;">
                                    <select id="templateSelect" onchange="importTemplate()" style="padding: 8px; border-radius: 6px; border: 1px solid var(--border-color); width: 100%;">
                                        <option value="">-- Import Template --</option>
                                        <?php foreach ($templates as $tpl): ?>
                                            <option value="<?php echo $tpl['id']; ?>"><?php echo htmlspecialchars($tpl['name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div style="margin-top: -10px; flex-shrink: 0; min-height: min-content; overflow: visible; width: 100%;">
                                <table class="items-table" style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                                    <thead>
                                        <tr>
                                            <th style="background: #f8fafc; padding: 12px; text-align: left; font-size: 0.8rem; color: var(--text-gray); text-transform: uppercase; border-bottom: 1px solid var(--border-color);">Description</th>
                                            <th style="width: 150px; background: #f8fafc; padding: 12px; text-align: left; font-size: 0.8rem; color: var(--text-gray); text-transform: uppercase; border-bottom: 1px solid var(--border-color);">Unit Cost (LKR)</th>
                                            <th style="width: 100px; background: #f8fafc; padding: 12px; text-align: left; font-size: 0.8rem; color: var(--text-gray); text-transform: uppercase; border-bottom: 1px solid var(--border-color);">Qty</th>
                                            <th style="width: 150px; text-align:right; background: #f8fafc; padding: 12px; font-size: 0.8rem; color: var(--text-gray); text-transform: uppercase; border-bottom: 1px solid var(--border-color);">Subtotal</th>
                                            <th style="width: 50px; background: #f8fafc; border-bottom: 1px solid var(--border-color);"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="quoteItemsBody">
                                        <!-- Dynamic rows go here -->
                                    </tbody>
                                </table>
                                <button type="button" class="btn-add-item" onclick="addLineItem()" style="background: transparent; border: 1px dashed var(--primary-blue); color: var(--primary-blue); padding: 8px 15px; border-radius: 6px; cursor: pointer; display: inline-block; margin-top: 15px;">+ Add Line Item</button>
                            </div>

                            <div class="totals-box">
                                <div class="grand-total">
                                    <span>Grand Total:</span>
                                    <span>LKR <span id="grandTotalLabel">0.00</span></span>
                                </div>
                            </div>

                            <div style="display: flex; justify-content: flex-end; gap: 15px; margin-top: auto;">
                                <button type="button" class="btn-green-full" style="width: auto; padding: 12px 30px;" onclick="finalizeQuote()">
                                    <i class="far fa-paper-plane"></i> Finalize & Send Quote
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include __DIR__ . '/partials/form_options_modal.php'; ?>

<script>
const requestsData = <?php echo json_encode($requests); ?>;
let currentRequestId = null;
let currentClientId = null;
const formatter = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

function filterRequests() {
    const q = document.getElementById('managerSearch').value.toLowerCase();
    const status = document.getElementById('statusFilter').value;
    
    document.querySelectorAll('.request-item').forEach(item => {
        const nameMatch = item.getAttribute('data-name').includes(q);
        const itemStatus = item.getAttribute('data-status') || '';
        const statusMatch = status === '' || itemStatus === status;
        
        if (nameMatch && statusMatch) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function selectRequest(id) {
    currentRequestId = id;
    
    document.querySelectorAll('.request-item').forEach(el => el.classList.remove('active'));
    document.getElementById('req-item-' + id).classList.add('active');
    
    const req = requestsData.find(r => r.id == id);
    if (!req) return;
    
    currentClientId = req.client_id;
    
    document.getElementById('emptyDetail').style.display = 'none';
    document.getElementById('activeDetail').style.display = 'flex';
    
    document.getElementById('detClientName').textContent = req.full_name;
    document.getElementById('detReqId').textContent = req.id;
    
    let badgeClass = 'orange'; 
    if (req.status == 'QUOTE_DRAFTED') badgeClass = 'blue';
    if (req.status == 'AWAITING_CONFIRMATION') badgeClass = 'purple';
    if (req.status == 'CONFIRMED') badgeClass = 'green';
    document.getElementById('detStatusBadge').className = 'badge ' + badgeClass;
    document.getElementById('detStatusBadge').textContent = req.status.replace(/_/g, ' ');

    document.getElementById('detRoute').innerHTML = `<b>${req.destination}</b><br>${req.route}<br>(${req.tour_category})`;
    document.getElementById('detDatesTrav').innerHTML = `${req.start_date} to ${req.end_date}<br>${req.duration_days} Days<br>${req.adults} Adults, ${req.children} Children`;
    document.getElementById('detBudget').textContent = `LKR ${formatter.format(req.budget_min)} - ${formatter.format(req.budget_max)}`;
    document.getElementById('detHotelTrans').innerHTML = `${req.hotel_category} (${req.room_type})<br>${req.transport_preference}`;
    
    let acts = 'None';
    try {
        let parsed = JSON.parse(req.activities);
        if (parsed && Array.isArray(parsed)) acts = parsed.join(', ');
    } catch(e){}
    
    let special = req.special_requests ? `<br><i>"${req.special_requests}"</i>` : '';
    document.getElementById('detSpecial').innerHTML = acts + special;
    document.getElementById('detContact').innerHTML = req.email;

    const tbody = document.getElementById('quoteItemsBody');
    tbody.innerHTML = '';
    
    if (req.quote && req.quote.items && req.quote.items.length > 0) {
        req.quote.items.forEach(item => addLineItem(item.description, item.unit_cost, item.quantity));
        const btn = document.querySelector('.detail-pane .btn-green-full');
        btn.innerHTML = '<i class="far fa-paper-plane"></i> Update & Re-send Quote';
    } else {
        addLineItem(); 
        const btn = document.querySelector('.detail-pane .btn-green-full');
        btn.innerHTML = '<i class="far fa-paper-plane"></i> Finalize & Send Quote';
    }
}

function calculateTotals() {
    let total = 0;
    document.querySelectorAll('#quoteItemsBody tr').forEach(row => {
        const costStr = row.querySelector('.item-cost').value.replace(/,/g, '');
        const cost = parseFloat(costStr) || 0;
        const qty = parseInt(row.querySelector('.item-qty').value) || 0;
        const sub = cost * qty;
        row.querySelector('.item-subtotal').textContent = formatter.format(sub);
        total += sub;
    });
    document.getElementById('grandTotalLabel').textContent = formatter.format(total);
}

function addLineItem(desc = '', cost = '', qty = 1) {
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" class="item-desc" value="${desc}" placeholder="Item description..."></td>
        <td><input type="text" class="item-cost" value="${cost}" placeholder="0.00" oninput="calculateTotals()"></td>
        <td><input type="number" min="1" class="item-qty" value="${qty}" oninput="calculateTotals()"></td>
        <td style="text-align:right; font-weight:600; color:var(--text-dark);">LKR <span class="item-subtotal">0.00</span></td>
        <td><button type="button" onclick="this.parentElement.parentElement.remove(); calculateTotals();" style="color: red; border:none; background:transparent; cursor:pointer;"><i class="fas fa-trash"></i></button></td>
    `;
    document.getElementById('quoteItemsBody').appendChild(tr);
    calculateTotals();
}

function importTemplate() {
    const tid = document.getElementById('templateSelect').value;
    if (!tid) return;
    document.getElementById('quoteItemsBody').innerHTML = '';
    fetch(`api_quote.php?action=get_template_items&template_id=${tid}`)
        .then(res => res.json())
        .then(data => {
            if (data.success && data.items) {
                data.items.forEach(item => addLineItem(item.description, item.default_cost, item.default_quantity));
            }
        });
    document.getElementById('templateSelect').value = '';
}

function finalizeQuote() {
    if (!currentRequestId || !currentClientId) {
        if (window.JToursToast) window.JToursToast.show('No request selected.', 'error'); else alert('No request selected.'); 
        return;
    }
    
    let items = [];
    document.querySelectorAll('#quoteItemsBody tr').forEach(row => {
        let d = row.querySelector('.item-desc').value;
        let c = parseFloat(row.querySelector('.item-cost').value.replace(/,/g, ''));
        let q = parseInt(row.querySelector('.item-qty').value);
        if (d && c) items.push({ desc: d, cost: c, qty: q });
    });
    
    if (items.length === 0) {
        if (window.JToursToast) window.JToursToast.show('Please add at least one item.', 'error'); else alert('Please add at least one item.'); 
        return;
    }
    
    if (confirm('Send this quote to the client?')) {
        const btn = document.querySelector('.detail-pane .btn-green-full');
        const oldHTML = btn.innerHTML;
        btn.innerHTML = 'Sending...'; btn.disabled = true;
        
        fetch('api_quote.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'save_quote',
                request_id: currentRequestId,
                client_id: currentClientId,
                items: items
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if (window.JToursToast) window.JToursToast.show('Quote sent successfully!', 'success'); else alert('Quote sent successfully!');
                setTimeout(() => window.location.reload(), 1500);
            } else {
                if (window.JToursToast) window.JToursToast.show('Error: ' + data.error, 'error'); else alert('Error: ' + data.error);
                btn.innerHTML = oldHTML; btn.disabled = false;
            }
        });
    }
}
</script>
</body>
</html>
