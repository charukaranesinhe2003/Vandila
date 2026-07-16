<?php
$adminName = $_SESSION['user_name'] ?? 'Jaliya Weerasinghe';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quote Templates - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    <style>
        .full-width-card { background: white; border-radius: 12px; border: 1px solid var(--border-color); margin-top: 20px; overflow: hidden; }
        .full-width-card .card-header { padding: 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; }
        .template-form { display: none; padding: 20px; background: #f8fafc; border-bottom: 1px solid var(--border-color); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.85rem; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; font-family: 'Inter'; }
        
        table.items-table th, table.items-table td { padding: 10px; }
        .btn-add-item { background: transparent; border: 1px dashed var(--primary-blue); color: var(--primary-blue); padding: 8px 15px; border-radius: 6px; cursor: pointer; width: 100%; text-align: center; margin-top: 10px; }
        
        /* Mobile Responsive Table */
        @media (max-width: 768px) {
            .dashboard-content { padding: 15px; }
            .table-responsive { overflow-x: hidden; }
            
            .mobile-card-table, .mobile-card-table thead, .mobile-card-table tbody, .mobile-card-table th, .mobile-card-table td, .mobile-card-table tr { display: block; box-sizing: border-box; }
            .mobile-card-table { width: 100%; }
            .mobile-card-table thead tr { display: none; }
            .mobile-card-table tr.card-row { margin-bottom: 15px; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
            .mobile-card-table tr.card-row td { 
                display: flex; 
                justify-content: space-between; 
                align-items: center; 
                text-align: right; 
                border: none; 
                border-bottom: 1px solid #f1f5f9; 
                padding: 12px 15px !important;
                gap: 10px;
            }
            .mobile-card-table tr.card-row td > * { max-width: 100%; word-break: break-word; }
            .mobile-card-table tr.card-row td:last-child { border-bottom: none; }
            .mobile-card-table tr.card-row td::before { 
                content: attr(data-label); 
                font-weight: 600; 
                color: var(--text-gray); 
                text-align: left; 
                font-size: 0.85rem;
                flex-shrink: 0;
            }
            .mobile-card-table tr.empty-row td { display: block; text-align: center !important; }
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
                    <i class="fas fa-home"></i> Admin Dashboard / <span>Quote Templates</span>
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
                
                <div class="page-header">
                    <div class="page-title">
                        <h2>Quote Templates Manager</h2>
                        <p>Pre-build standard packages and line items to save time quoting custom tours.</p>
                    </div>
                </div>

                <!-- Pending Quote Tasks Section -->
                <?php if (!empty($pending_quote_tasks)): ?>
                <div class="full-width-card" style="margin-bottom: 30px; border-color: #f39c12;">
                    <div class="card-header" style="background: rgba(243, 156, 18, 0.05);">
                        <h3 class="card-title" style="color: #d35400;"><i class="fas fa-exclamation-circle"></i> Pending Quote Tasks</h3>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="table-responsive">
                            <table class="mobile-card-table" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Request ID</th>
                                        <th>Client Name</th>
                                        <th>Destination</th>
                                        <th>Travel Dates</th>
                                        <th>Submitted</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pending_quote_tasks as $task): ?>
                                        <tr class="card-row">
                                            <td data-label="Request ID" style="font-family: monospace; color: var(--primary-blue);">REQ-<?php echo str_pad($task['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                            <td data-label="Client Name"><strong><?php echo htmlspecialchars($task['full_name']); ?></strong></td>
                                            <td data-label="Destination"><?php echo htmlspecialchars($task['destination']); ?></td>
                                            <td data-label="Travel Dates"><?php echo date('d M Y', strtotime($task['start_date'])); ?></td>
                                            <td data-label="Submitted" style="color: var(--text-gray); font-size: 0.85rem;"><?php echo date('d M Y, h:i A', strtotime($task['created_at'])); ?></td>
                                            <td data-label="Action" style="display:flex; justify-content:flex-end;">
                                                <a href="admin_quote_builder.php?request_id=<?php echo $task['id']; ?>" class="btn-green-sm" style="text-decoration: none; display: inline-block; padding: 6px 12px; font-size: 0.75rem; width: auto;"><i class="fas fa-hammer"></i> Build Quote</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="full-width-card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="far fa-copy"></i> Saved Templates</h3>
                        <button class="btn-green-sm" style="width: auto;" onclick="openCreateForm()">+ Create New Template</button>
                    </div>
                    
                    <div id="newTemplateForm" class="template-form">
                        <h4 id="formTitle" style="margin-bottom: 15px;">Create New Template</h4>
                        <div class="form-group">
                            <label>Template Name</label>
                            <input type="text" id="tplName" placeholder="e.g. Honeymoon Luxury Package">
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" id="tplDesc" list="tourPrefsList" placeholder="Select or type description (e.g., Honeymoon)">
                            <datalist id="tourPrefsList">
                                <?php foreach ($formOptions['tour_categories'] ?? [] as $opt): ?>
                                    <option value="<?= htmlspecialchars($opt) ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                        
                        <h5 style="margin: 20px 0 10px;">Default Line Items</h5>
                        <div class="table-responsive">
                            <table class="items-table" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th style="width: 150px;">Unit Cost (LKR)</th>
                                        <th style="width: 100px;">Quantity</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="tplItemsBody">
                                    <tr>
                                        <td><input type="text" class="item-desc" placeholder="e.g. Luxury Accommodation (5 Nights)"></td>
                                        <td><input type="number" class="item-cost" placeholder="0.00"></td>
                                        <td><input type="number" class="item-qty" value="1"></td>
                                        <td><button type="button" onclick="this.parentElement.parentElement.remove()" style="color: red; border:none; background:transparent; cursor:pointer;"><i class="fas fa-trash"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>
                            <button type="button" class="btn-add-item" onclick="addTemplateItemRow()">+ Add Line Item</button>
                        </div>
                        
                        <div style="margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px;">
                            <button type="button" class="btn-blue-sm" style="background: var(--text-gray);" onclick="document.getElementById('newTemplateForm').style.display='none'">Cancel</button>
                            <button type="button" class="btn-green-sm" onclick="saveTemplate()">Save Template</button>
                        </div>
                    </div>

                    <div class="card-body" style="padding: 0;">
                        <div class="table-responsive">
                            <table class="mobile-card-table" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Template Name</th>
                                        <th>Description</th>
                                        <th>Base Price</th>
                                        <th>Created Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($templates)): ?>
                                        <?php foreach ($templates as $tpl): ?>
                                            <tr class="card-row">
                                                <td data-label="ID" style="color: var(--text-gray);">#<?php echo $tpl['id']; ?></td>
                                                <td data-label="Template Name"><strong><?php echo htmlspecialchars($tpl['name']); ?></strong></td>
                                                <td data-label="Description" style="color: var(--text-gray);"><?php echo htmlspecialchars($tpl['description']); ?></td>
                                                <td data-label="Base Price"><strong>LKR <?php echo number_format($tpl['total_price'] ?? 0, 2); ?></strong></td>
                                                <td data-label="Created Date"><?php echo date('d M Y', strtotime($tpl['created_at'])); ?></td>
                                                <td data-label="Actions" style="display:flex; justify-content:flex-end;">
                                                    <button class="btn-blue-sm" style="padding: 4px 8px; font-size: 0.7rem; width: auto;" onclick="editTemplate(<?php echo $tpl['id']; ?>, '<?php echo addslashes($tpl['name']); ?>', '<?php echo addslashes($tpl['description']); ?>')"><i class="far fa-edit"></i> Edit</button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr class="empty-row"><td colspan="6" style="text-align: center; padding: 20px;">No templates found.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
let currentTemplateId = null;

function addTemplateItemRow(desc = '', cost = '', qty = '1') {
    const tbody = document.getElementById('tplItemsBody');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" class="item-desc" placeholder="Item description..." value="${desc}"></td>
        <td><input type="number" class="item-cost" placeholder="0.00" value="${cost}"></td>
        <td><input type="number" class="item-qty" value="${qty}"></td>
        <td><button type="button" onclick="this.parentElement.parentElement.remove()" style="color: red; border:none; background:transparent; cursor:pointer;"><i class="fas fa-trash"></i></button></td>
    `;
    tbody.appendChild(tr);
}

function openCreateForm() {
    currentTemplateId = null;
    document.getElementById('formTitle').innerText = 'Create New Template';
    document.getElementById('newTemplateForm').style.display='block';
    document.getElementById('tplName').value='';
    document.getElementById('tplDesc').value='';
    document.getElementById('tplItemsBody').innerHTML='';
    addTemplateItemRow();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function saveTemplate() {
    const name = document.getElementById('tplName').value;
    const desc = document.getElementById('tplDesc').value;
    const itemRows = document.querySelectorAll('#tplItemsBody tr');
    
    let items = [];
    itemRows.forEach(row => {
        let d = row.querySelector('.item-desc').value;
        let c = row.querySelector('.item-cost').value;
        let q = row.querySelector('.item-qty').value;
        if (d && c) {
            items.push({ desc: d, cost: parseFloat(c), qty: parseInt(q) });
        }
    });
    
    if (!name || items.length === 0) {
        alert("Please enter a template name and at least one line item.");
        return;
    }
    
    const payload = {
        action: currentTemplateId ? 'update_template' : 'save_template',
        name: name,
        description: desc,
        items: items
    };
    if (currentTemplateId) {
        payload.id = currentTemplateId;
    }
    
    fetch('api_quote.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(currentTemplateId ? 'Template Updated!' : 'Template Saved!');
            window.location.reload();
        } else {
            alert('Error: ' + data.error);
        }
    });
}

function editTemplate(id, name, desc) {
    currentTemplateId = id;
    document.getElementById('formTitle').innerText = 'Edit Template #' + id;
    document.getElementById('newTemplateForm').style.display='block';
    document.getElementById('tplName').value = name;
    document.getElementById('tplDesc').value = desc;
    document.getElementById('tplItemsBody').innerHTML = '<tr><td colspan="4">Loading items...</td></tr>';
    
    fetch('api_quote.php?action=get_template_items&template_id=' + id)
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.getElementById('tplItemsBody').innerHTML = '';
            if (data.items.length > 0) {
                data.items.forEach(item => {
                    addTemplateItemRow(item.description, item.default_cost, item.default_quantity);
                });
            } else {
                addTemplateItemRow();
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            alert('Error loading items.');
        }
    });
}
</script>

<?php include __DIR__ . '/partials/form_options_modal.php'; ?>

</body>
</html>
