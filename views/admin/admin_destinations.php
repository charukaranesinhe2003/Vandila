<?php
$adminName = $_SESSION['user_name'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Destinations - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    <style>
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .page-title h2 { margin: 0 0 5px 0; color: var(--primary-blue); }
        .page-title p { margin: 0; color: var(--text-gray); }
        
        table.dest-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        table.dest-table th { background: #f8fafc; padding: 15px 20px; text-align: left; font-size: 0.8rem; color: var(--text-gray); text-transform: uppercase; border-bottom: 1px solid var(--border-color); }
        table.dest-table td { padding: 15px 20px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15,23,42,0.6); backdrop-filter: blur(4px); z-index: 1000; align-items: center; justify-content: center; }
        .modal-content { background: white; padding: 30px; border-radius: 12px; width: 90%; max-width: 600px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); max-height: 90vh; overflow-y: auto; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; }
        .modal-header h3 { margin: 0; color: var(--text-dark); }
        .close-btn { background: none; border: none; font-size: 1.2rem; cursor: pointer; color: var(--text-gray); }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.85rem; color: var(--text-dark); }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; font-family: 'Inter'; }
        
        .btn-green-full { background: var(--accent-green); color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-block; width: auto; }
        .action-btn { background: none; border: none; cursor: pointer; font-size: 1rem; margin-right: 10px; }
        .action-btn.edit { color: var(--primary-blue); }
        .action-btn.delete { color: #ef4444; }
        
        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .dashboard-content { padding: 15px; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 15px; }
            .btn-green-full { width: 100%; text-align: center; }
            
            table.dest-table, .dest-table thead, .dest-table tbody, .dest-table th, .dest-table td, .dest-table tr { display: block; box-sizing: border-box; }
            table.dest-table { width: 100%; border: none; background: transparent; box-shadow: none; }
            .dest-table thead tr { display: none; }
            .dest-table tr.dest-row { margin-bottom: 15px; border: 1px solid var(--border-color); border-radius: 8px; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
            .dest-table tr.dest-row td { 
                display: flex; 
                justify-content: space-between; 
                align-items: center; 
                text-align: right; 
                border: none; 
                border-bottom: 1px solid #f1f5f9; 
                padding: 12px 15px !important;
                gap: 10px;
            }
            .dest-table tr.dest-row td > * { max-width: 100%; word-break: break-word; }
            .dest-table tr.dest-row td:last-child { border-bottom: none; }
            .dest-table tr.dest-row td::before { 
                content: attr(data-label); 
                font-weight: 600; 
                color: var(--text-gray); 
                text-align: left; 
                font-size: 0.85rem;
                flex-shrink: 0;
            }
            .dest-table tr.empty-row td { display: block; text-align: center !important; }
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
                    <i class="fas fa-home"></i> Admin Dashboard / <span>Destinations</span>
                </div>
            </div>
            
            <div class="topbar-right">
                <a href="profile.php" class="user-profile" style="text-decoration: none; color: inherit;">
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
                <a href="logout.php" class="icon-btn" title="Logout" style="color: #ef4444; background: #fef2f2; margin-left: 15px; text-decoration: none; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%;">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>

        <main class="dashboard-content">
            <div class="page-header">
                <div class="page-title">
                    <h2>Manage Destinations</h2>
                    <p>Add and configure destinations and their associated tours.</p>
                </div>
                <button class="btn-green-full" onclick="openModal()"><i class="fas fa-plus"></i> Add Destination</button>
            </div>

            <table class="dest-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">Cover</th>
                        <th>Name</th>
                        <th>Header Text</th>
                        <th>Tours Assigned</th>
                        <th style="width: 100px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($destinations as $dest): ?>
                    <tr class="dest-row">
                        <td data-label="Cover">
                            <?php if (!empty($dest['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($dest['image_url']); ?>" style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                                <div style="width: 60px; height: 40px; background: #eee; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; color: #aaa;">No Img</div>
                            <?php endif; ?>
                        </td>
                        <td data-label="Name" style="font-weight: 600;"><?php echo htmlspecialchars($dest['name']); ?></td>
                        <td data-label="Header Text"><?php echo htmlspecialchars($dest['header_text'] ?? '-'); ?></td>
                        <td data-label="Tours Assigned">
                            <?php
                                $tours = isset($dest['selected_tours']) ? json_decode($dest['selected_tours'], true) : [];
                                echo is_array($tours) ? count($tours) : 0;
                            ?> Tours
                        </td>
                        <td data-label="Actions" style="display:flex; justify-content:flex-end;">
                            <button class="action-btn edit" onclick="editDestination(<?php echo htmlspecialchars(json_encode($dest), ENT_QUOTES, 'UTF-8'); ?>)"><i class="fas fa-edit"></i></button>
                            <button class="action-btn delete" onclick="deleteDestination(<?php echo $dest['id']; ?>)"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($destinations)): ?>
                    <tr class="empty-row">
                        <td colspan="5" style="text-align: center; color: var(--text-gray); padding: 30px;">No destinations found. Add one above!</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="destModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Add Destination</h3>
            <button class="close-btn" onclick="closeModal()"><i class="fas fa-times"></i></button>
        </div>
        <form id="destForm" onsubmit="saveDestination(event)">
            <input type="hidden" id="destId" value="">
            
            <div class="form-group">
                <label>Destination Name *</label>
                <input type="text" id="destName" required placeholder="e.g. Sri Lanka">
            </div>
            
            <div class="form-group">
                <label>Header Text</label>
                <input type="text" id="destHeader" placeholder="e.g. Explore the Pearl of the Indian Ocean">
            </div>
            
            <div class="form-group">
                <label>Description</label>
                <textarea id="destDesc" rows="4" placeholder="Brief description of the destination..."></textarea>
            </div>
            
            <div class="form-group">
                <label>Cover Image URL</label>
                <input type="text" id="destImage" placeholder="e.g. assets/images/srilanka.webp">
            </div>

            <div class="form-group">
                <label>Destination Gallery Images</label>
                <textarea id="destPhotos" rows="7" placeholder="One assets/... image path per line"></textarea>
                <p style="font-size: 0.75rem; color: var(--text-gray); margin-top: 5px;">One image path per line. Reorder the lines to change the gallery order. Existing photo names and captions are preserved.</p>
            </div>
            
            <div class="form-group">
                <label>Assign Tours (Hold Ctrl/Cmd to select multiple)</label>
                <select id="destTours" multiple style="height: 150px;">
                    <?php foreach ($allTours as $tour): ?>
                        <option value="<?php echo $tour['id']; ?>"><?php echo htmlspecialchars($tour['title']); ?> (<?php echo htmlspecialchars($tour['location']); ?>)</option>
                    <?php endforeach; ?>
                </select>
                <p style="font-size: 0.75rem; color: var(--text-gray); margin-top: 5px;">Selected tours will be displayed on the destination's page.</p>
            </div>
            
            <div style="text-align: right; margin-top: 20px;">
                <button type="button" class="btn-blue-sm" onclick="closeModal()" style="background: white; color: var(--text-gray); border: 1px solid #cbd5e1; width: auto; margin-right: 10px;">Cancel</button>
                <button type="submit" class="btn-green-full" style="width: auto;">Save Destination</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('modalTitle').textContent = 'Add Destination';
    document.getElementById('destId').value = '';
    document.getElementById('destForm').reset();
    
    // Clear multi-select
    const select = document.getElementById('destTours');
    for (let i = 0; i < select.options.length; i++) {
        select.options[i].selected = false;
    }
    
    document.getElementById('destModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('destModal').style.display = 'none';
}

// Auto-open modal with AI draft data if available
<?php if (isset($_GET['from_ai']) && !empty($_SESSION['ai_draft_data']) && $_SESSION['ai_draft_data']['entity_type'] === 'destination'): ?>
document.addEventListener('DOMContentLoaded', function() {
    const draft = <?php echo json_encode($_SESSION['ai_draft_data']); ?>;
    
    if (draft.operation === 'update' && draft.record_id) {
        document.getElementById('modalTitle').textContent = 'Edit Destination (AI Draft)';
        document.getElementById('destId').value = draft.record_id;
    } else {
        document.getElementById('modalTitle').textContent = 'Add Destination (AI Draft)';
        document.getElementById('destId').value = '';
    }
    
    const fields = draft.fields || {};
    if (fields.name) document.getElementById('destName').value = fields.name;
    if (fields.header_text) document.getElementById('destHeader').value = fields.header_text;
    if (fields.description) document.getElementById('destDesc').value = fields.description;
    
    document.getElementById('destModal').style.display = 'flex';
});
<?php 
// Clear draft after use
unset($_SESSION['ai_draft_data']);
endif; 
?>

function editDestination(dest) {
    document.getElementById('modalTitle').textContent = 'Edit Destination';
    document.getElementById('destId').value = dest.id;
    document.getElementById('destName').value = dest.name;
    document.getElementById('destHeader').value = dest.header_text || '';
    document.getElementById('destDesc').value = dest.description || '';
    document.getElementById('destImage').value = dest.image_url || '';
    document.getElementById('destPhotos').value = Array.isArray(dest.photos)
        ? dest.photos.map(photo => photo.image_path).filter(Boolean).join('\n')
        : '';
    
    // Handle multi-select
    const select = document.getElementById('destTours');
    for (let i = 0; i < select.options.length; i++) {
        select.options[i].selected = false;
    }
    
    if (dest.selected_tours) {
        try {
            const tours = JSON.parse(dest.selected_tours);
            if (Array.isArray(tours)) {
                for (let i = 0; i < select.options.length; i++) {
                    if (tours.includes(select.options[i].value) || tours.includes(parseInt(select.options[i].value))) {
                        select.options[i].selected = true;
                    }
                }
            }
        } catch(e) {}
    }
    
    document.getElementById('destModal').style.display = 'flex';
}

function saveDestination(e) {
    e.preventDefault();
    
    const id = document.getElementById('destId').value;
    const select = document.getElementById('destTours');
    const selectedTours = Array.from(select.selectedOptions).map(opt => parseInt(opt.value));
    
    const payload = {
        action: id ? 'update' : 'create',
        id: id || undefined,
        name: document.getElementById('destName').value,
        header_text: document.getElementById('destHeader').value,
        description: document.getElementById('destDesc').value,
        image_url: document.getElementById('destImage').value,
        photo_paths: document.getElementById('destPhotos').value
            .split(/\r?\n/)
            .map(path => path.trim())
            .filter(Boolean),
        selected_tours: selectedTours
    };
    
    const btn = e.target.querySelector('button[type="submit"]');
    const originalText = btn.textContent;
    btn.textContent = 'Saving...';
    btn.disabled = true;
    
    fetch('api_destinations.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            alert('Error: ' + (data.error || 'Unknown error'));
            btn.textContent = originalText;
            btn.disabled = false;
        }
    })
    .catch(err => {
        alert('Network Error');
        btn.textContent = originalText;
        btn.disabled = false;
    });
}

function deleteDestination(id) {
    if (!confirm('Are you sure you want to delete this destination?')) return;
    
    fetch('api_destinations.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'delete', id: id })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            alert('Error: ' + (data.error || 'Unknown error'));
        }
    });
}
</script>
</body>
</html>
