<?php
$current_page = 'admin_customers.php';
$adminName = $_SESSION['user_name'] ?? 'Administrator';
$pageTitle = 'Manage Customers';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    <style>
        .dashboard-content { padding: 20px; }
        .table > :not(caption) > * > * { padding: 1rem 0.75rem; }
        /* Prevent bootstrap from messing up the topbar */
        .topbar { display: flex; align-items: center; justify-content: space-between; padding: 0 30px; height: 70px; background: white; border-bottom: 1px solid var(--border-color); }
        .breadcrumb { margin-bottom: 0; background: transparent; padding: 0; }
        a { text-decoration: none; }
        .client-avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
        
        /* Mobile Responsive Table */
        @media (max-width: 768px) {
            .dashboard-content { padding: 15px; }
            .table-responsive { overflow-x: hidden; }
            
            .table, .table thead, .table tbody, .table th, .table td, .table tr { display: block; box-sizing: border-box; }
            .table { width: 100%; border: none; background: transparent; }
            .table thead tr { display: none; }
            .table tr.customer-row { margin-bottom: 15px; border: 1px solid var(--border-color); border-radius: 8px; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
            .table tr.customer-row td { 
                display: flex; 
                justify-content: space-between; 
                align-items: center; 
                text-align: right; 
                border: none; 
                border-bottom: 1px solid #f1f5f9; 
                padding: 12px 15px !important;
                gap: 10px;
            }
            .table tr.customer-row td > * { max-width: 100%; word-break: break-word; }
            .table tr.customer-row td:last-child { border-bottom: none; }
            .table tr.customer-row td::before { 
                content: attr(data-label); 
                font-weight: 600; 
                color: var(--text-gray); 
                text-align: left; 
                font-size: 0.85rem;
                flex-shrink: 0;
            }
            .mobile-client-info { text-align: right; }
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
                    <i class="fas fa-home"></i>&nbsp; Admin Dashboard / <span><?= $pageTitle ?></span>
                </div>
            </div>
            
            <div class="topbar-right" style="display:flex; align-items:center; gap:20px;">
                <button class="icon-btn">
                    <i class="far fa-bell"></i>
                </button>
                <a href="profile.php" class="user-profile" style="text-decoration: none; color: inherit; cursor: pointer; display:flex; align-items:center; gap:10px;">
                    <div class="user-avatar">
                        <?php 
                        $profilePhoto = $_SESSION['profile_photo'] ?? '';
                        $avatarUrl = $profilePhoto ? $profilePhoto : 'https://ui-avatars.com/api/?name=' . urlencode($adminName) . '&background=0b2559&color=fff';
                        ?>
                        <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <div class="user-info" style="display:flex; flex-direction:column;">
                        <span class="user-name" style="font-weight:600; font-size:0.9rem;"><?php echo htmlspecialchars($adminName); ?></span>
                        <span class="user-id" style="font-size:0.75rem; color:gray;">Administrator</span>
                    </div>
                    <i class="fas fa-chevron-down" style="font-size: 0.8rem; color: var(--text-gray);"></i>
                </a>
                <a href="logout.php" class="icon-btn" title="Logout" style="color: #ef4444; border: 1px solid #fee2e2; background: #fef2f2; margin-left: 15px; text-decoration: none; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>
        
        <!-- Dashboard Content -->
        <main class="dashboard-content">
            <div class="content-wrapper">

                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                    <h2 class="mb-0 fs-3" style="font-weight:600; color:var(--text-dark);"><?= $pageTitle ?></h2>
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <input type="text" id="customerSearch" placeholder="Search name, email..." class="form-control" style="max-width: 300px;">
                        <select id="customerStatusFilter" class="form-select" style="width: auto; min-width: 140px;">
                            <option value="ALL">All Status</option>
                            <option value="ACTIVE">Active</option>
                            <option value="DISABLED">Disabled</option>
                        </select>
                    </div>
                </div>

                <div class="card shadow-sm border-0" style="border-radius:12px; overflow:hidden;">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">ID</th>
                                        <th>Customer Info</th>
                                        <th>Contact Details</th>
                                        <th>Country</th>
                                        <th>Joined On</th>
                                        <th>Status</th>
                                        <th class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($clients)): ?>
                                        <?php foreach ($clients as $c): ?>
                                            <?php $isActive = ($c['status'] ?? 'ACTIVE') === 'ACTIVE'; ?>
                                            <tr class="customer-row" data-status="<?= $isActive ? 'ACTIVE' : 'DISABLED' ?>">
                                                <td class="ps-4" data-label="ID">#<?= $c['id'] ?></td>
                                                <td data-label="Customer Info">
                                                    <div class="d-flex align-items-center justify-content-end justify-content-sm-start gap-3">
                                                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($c['full_name']) ?>&background=random" alt="Avatar" class="client-avatar d-none d-sm-block">
                                                        <div class="mobile-client-info">
                                                            <strong style="color:var(--text-dark);"><?= htmlspecialchars($c['full_name']) ?></strong>
                                                            <div style="font-size: 0.8rem; color:var(--text-gray);">Client Account</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td data-label="Contact Details">
                                                    <div style="text-align: right;"><i class="far fa-envelope text-muted me-2 d-none d-sm-inline"></i><?= htmlspecialchars($c['email']) ?></div>
                                                    <div class="mt-1" style="text-align: right;"><i class="fas fa-mobile-alt text-muted me-2 d-none d-sm-inline"></i><?= htmlspecialchars($c['mobile']) ?></div>
                                                </td>
                                                <td data-label="Country"><i class="fas fa-globe-americas text-muted me-2 d-none d-sm-inline"></i><?= htmlspecialchars($c['country']) ?></td>
                                                <td data-label="Joined On">
                                                    <div style="color:var(--text-dark); text-align: right;"><?= date('M d, Y', strtotime($c['created_at'])) ?></div>
                                                    <div style="font-size: 0.75rem; color:var(--text-gray); text-align: right;"><?= date('h:i A', strtotime($c['created_at'])) ?></div>
                                                </td>
                                                <td data-label="Status">
                                                    <?php if ($isActive): ?>
                                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Active</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">Disabled</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td data-label="Actions" class="text-end pe-4" style="display:flex; justify-content:flex-end;">
                                                    <form method="POST" action="admin_customers.php" style="display:inline;">
                                                        <input type="hidden" name="action" value="toggle_status">
                                                        <input type="hidden" name="client_id" value="<?= $c['id'] ?>">
                                                        <?php if ($isActive): ?>
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:6px;">Disable</button>
                                                        <?php else: ?>
                                                            <button type="submit" class="btn btn-sm btn-outline-success" style="border-radius:6px;">Enable</button>
                                                        <?php endif; ?>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="7" class="text-center py-5 text-muted">No customers found.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            
            <footer style="margin-top: 40px; padding-top: 20px; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; font-size: 0.8rem; color: var(--text-gray);">
                <div>© 2024 Vandila (Pvt) Ltd. All Rights Reserved. | Developed by <a href="https://chandila.site" target="_blank" style="color: inherit; text-decoration: none; font-weight: 600;">CHANDILA</a></div>
                <div>Crafting unforgettable journeys, just for you. <i class="fas fa-plane" style="color: var(--accent-green); margin-left: 5px;"></i></div>
            </footer>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('customerSearch');
    const statusFilter = document.getElementById('customerStatusFilter');
    const rows = document.querySelectorAll('.customer-row');

    function filterCustomers() {
        const term = searchInput.value.toLowerCase();
        const status = statusFilter.value;

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            const rowStatus = row.getAttribute('data-status');
            
            const matchSearch = text.includes(term);
            const matchStatus = (status === 'ALL' || rowStatus === status);

            if (matchSearch && matchStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    if(searchInput) searchInput.addEventListener('input', filterCustomers);
    if(statusFilter) statusFilter.addEventListener('change', filterCustomers);
});
</script>
</body>
</html>
