<?php
$adminName = $_SESSION['user_name'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Feedbacks - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    <style>
        .full-width-card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            margin-top: 20px;
            overflow: hidden;
        }
        .full-width-card .card-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .feedback-message {
            white-space: pre-wrap;
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            font-size: 0.9rem;
            color: #475569;
            margin-top: 10px;
        }
        
        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .dashboard-content { padding: 15px; }
            .table-responsive { overflow-x: hidden; }
            
            .mobile-card-table, .mobile-card-table thead, .mobile-card-table tbody, .mobile-card-table th, .mobile-card-table td, .mobile-card-table tr { display: block; box-sizing: border-box; }
            .mobile-card-table { width: 100%; border: none; background: transparent; }
            .mobile-card-table thead tr { display: none; }
            .mobile-card-table tr.feedback-row { margin-bottom: 5px; border: 1px solid var(--border-color); border-radius: 8px; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
            .mobile-card-table tr.feedback-row td { 
                display: flex; 
                justify-content: space-between; 
                align-items: center; 
                text-align: right; 
                border: none; 
                border-bottom: 1px solid #f1f5f9; 
                padding: 12px 15px !important;
                gap: 10px;
            }
            .mobile-card-table tr.feedback-row td > * { max-width: 100%; word-break: break-word; }
            .mobile-card-table tr.feedback-row td:last-child { border-bottom: none; }
            .mobile-card-table tr.feedback-row td::before { 
                content: attr(data-label); 
                font-weight: 600; 
                color: var(--text-gray); 
                text-align: left; 
                font-size: 0.85rem;
                flex-shrink: 0;
            }
            .client-avatar { display: none; }
            .client-cell { justify-content: flex-end; text-align: right; }
            .client-info { text-align: right; }
            .mobile-card-table tr.details-row { border: 1px solid var(--border-color); border-top: none; background: white; border-radius: 0 0 8px 8px; margin-top: -5px; margin-bottom: 15px; }
            .mobile-card-table tr.details-row td { padding: 0 15px 15px 15px !important; border: none !important; }
            .mobile-card-table tr.empty-row td { display: block; text-align: center !important; }
        }
    </style>
</head>
<body>

<div class="dashboard-layout">
    
    <!-- Admin Sidebar -->
    <?php include __DIR__ . '/../partials/admin_sidebar.php'; ?>

    <!-- Main Area -->
    <div class="main-area">
        
        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle"><i class="fas fa-bars"></i></button>
                <div class="breadcrumb">
                    <i class="fas fa-home"></i> Admin Dashboard / <span>System Feedbacks</span>
                </div>
            </div>
            
            <div class="topbar-center">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="feedbackSearch" placeholder="Search feedbacks...">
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
                <a href="logout.php" class="icon-btn" title="Logout" style="color: #ef4444; border: 1px solid #fee2e2; background: #fef2f2; margin-left: 15px; text-decoration: none; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>
        
        <!-- Dashboard Content -->
        <main class="dashboard-content">
            <div class="content-wrapper">
                
                <div class="page-header">
                    <div class="page-title">
                        <h2>System Feedbacks</h2>
                        <p>Review bug reports, feature requests, and user suggestions.</p>
                    </div>
                </div>

                <!-- Feedbacks Table -->
                <div class="full-width-card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="far fa-comment-dots"></i> User Feedbacks</h3>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="table-responsive">
                            <table class="mobile-card-table" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Date Submitted</th>
                                        <th>User Details</th>
                                        <th>Subject</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($feedbacks)): ?>
                                        <?php foreach ($feedbacks as $f): ?>
                                            <tr class="feedback-row">
                                                <td data-label="Date Submitted"><?php echo date('M d, Y h:i A', strtotime($f['created_at'])); ?></td>
                                                <td class="searchable" data-label="User Details">
                                                    <div class="client-cell">
                                                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($f['name']); ?>&background=random" class="client-avatar">
                                                        <div class="client-info">
                                                            <strong><?php echo htmlspecialchars($f['name']); ?></strong>
                                                            <span><?php echo htmlspecialchars($f['email']); ?></span>
                                                            <?php if(!empty($f['phone'])): ?>
                                                                <span style="font-size: 0.75rem; color: #94a3b8;"><i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($f['phone']); ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="searchable" data-label="Subject">
                                                    <?php 
                                                        $badgeColor = '#3b82f6';
                                                        if($f['subject'] === 'Bug Report') $badgeColor = '#ef4444';
                                                        if($f['subject'] === 'Feature Request') $badgeColor = '#8b5cf6';
                                                    ?>
                                                    <span class="badge" style="background-color: <?php echo $badgeColor; ?>; color: white;">
                                                        <?php echo htmlspecialchars($f['subject']); ?>
                                                    </span>
                                                </td>
                                                <td data-label="Actions" style="display:flex; justify-content:flex-end;">
                                                    <button class="btn-outline-sm toggle-details-btn" data-id="<?php echo $f['id']; ?>"><i class="fas fa-eye"></i> View Message</button>
                                                </td>
                                            </tr>
                                            <!-- Message Details Row -->
                                            <tr id="details-<?php echo $f['id']; ?>" class="details-row" style="display: none;">
                                                <td colspan="4" style="padding: 0 20px 20px 20px; border-bottom: 2px solid #e2e8f0;">
                                                    <div class="feedback-message"><?php echo nl2br(htmlspecialchars($f['message'])); ?></div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr class="empty-row"><td colspan="4" style="text-align: center; padding: 30px; color: var(--text-gray);">No feedbacks received yet.</td></tr>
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
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('feedbackSearch');
    const rows = document.querySelectorAll('.feedback-row');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        
        rows.forEach(row => {
            const searchables = Array.from(row.querySelectorAll('.searchable')).map(td => td.textContent.toLowerCase());
            let searchMatch = searchables.some(text => text.includes(searchTerm));
            row.style.display = searchMatch ? '' : 'none';
            
            // Hide the details row if search doesn't match
            if (!searchMatch) {
                const id = row.querySelector('.toggle-details-btn').getAttribute('data-id');
                document.getElementById('details-' + id).style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterTable);
    
    // Toggle details
    document.querySelectorAll('.toggle-details-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const detailsRow = document.getElementById('details-' + id);
            if (detailsRow.style.display === 'none') {
                detailsRow.style.display = '';
                this.innerHTML = '<i class="fas fa-eye-slash"></i> Hide Message';
            } else {
                detailsRow.style.display = 'none';
                this.innerHTML = '<i class="fas fa-eye"></i> View Message';
            }
        });
    });
    
    // Ctrl+K shortcut
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            searchInput.focus();
        }
    });
});
</script>
</body>
</html>
