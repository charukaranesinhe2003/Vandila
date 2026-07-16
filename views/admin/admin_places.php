<?php
$current_page = 'admin_places.php';
$adminName = $_SESSION['user_name'] ?? 'Administrator';
$pageTitle = 'Places & Activities';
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
        @media (max-width: 768px) {
            .topbar { padding: 0 15px; }
            .user-info { display: none !important; }
            .breadcrumb { display: none !important; }
            .topbar-right { gap: 10px !important; }
            
            /* Mobile Responsive Table */
            .dashboard-content { padding: 15px; } /* Reduce padding on mobile */
            .table-responsive { overflow-x: hidden; }
            table, thead, tbody, th, td, tr { display: block; box-sizing: border-box; }
            table { width: 100%; }
            thead tr { display: none; }
            tr.tour-row { margin-bottom: 15px; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
            tr.tour-row td { 
                display: flex; 
                justify-content: space-between; 
                align-items: center; 
                text-align: right; 
                border: none; 
                border-bottom: 1px solid #f1f5f9; 
                padding: 12px 15px !important;
                gap: 10px;
            }
            tr.tour-row td > * {
                max-width: 100%;
                word-break: break-word;
            }
            tr.tour-row td:last-child { border-bottom: none; }
            tr.tour-row td::before { 
                content: attr(data-label); 
                font-weight: 600; 
                color: var(--text-gray); 
                text-align: left; 
                font-size: 0.85rem;
                flex-shrink: 0;
            }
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
                    <div class="user-info">
                        <span class="user-name" style="font-weight:600; font-size:0.9rem;"><?php echo htmlspecialchars($adminName); ?></span>
                        <span class="user-id" style="font-size:0.75rem; color:gray; display:block;">Administrator</span>
                    </div>
                    <i class="fas fa-chevron-down" style="font-size: 0.8rem; color: var(--text-gray);"></i>
                </a>
                <a href="logout.php" class="icon-btn" title="Logout" style="color: #ef4444; border: 1px solid #fee2e2; background: #fef2f2; margin-left: 15px; text-decoration: none; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>

        <main class="dashboard-content pt-4" style="background:#f8f9fa;">
            <div class="container-fluid px-4">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold" style="color:var(--primary-blue); font-family: 'Outfit', sans-serif;">Places & Activities</h2>
                    <a href="admin_places.php?action=create" class="btn btn-primary shadow-sm" style="background:var(--accent-green); border:none; padding:10px 20px; font-weight:600;"><i class="fas fa-plus me-2"></i> Add New Place</a>
                </div>

                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-left:4px solid #10b981 !important;">
                        Action completed successfully.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="card shadow-sm border-0" style="border-radius:12px; overflow:hidden;">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead style="background-color:#f1f5f9; border-bottom:2px solid #e2e8f0;">
                                    <tr>
                                        <th class="px-4 py-3 text-secondary text-uppercase" style="font-size:0.75rem; font-weight:700; letter-spacing:0.5px;">Image</th>
                                        <th class="py-3 text-secondary text-uppercase" style="font-size:0.75rem; font-weight:700; letter-spacing:0.5px;">Place Name</th>
                                        <th class="py-3 text-secondary text-uppercase" style="font-size:0.75rem; font-weight:700; letter-spacing:0.5px;">Type</th>
                                        <th class="py-3 text-secondary text-uppercase" style="font-size:0.75rem; font-weight:700; letter-spacing:0.5px;">Destination</th>
                                        <th class="py-3 text-secondary text-uppercase text-center" style="font-size:0.75rem; font-weight:700; letter-spacing:0.5px;">Status</th>
                                        <th class="py-3 px-4 text-end text-secondary text-uppercase" style="font-size:0.75rem; font-weight:700; letter-spacing:0.5px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($places)): ?>
                                        <tr><td colspan="6" class="text-center py-5 text-muted">No places found. Create your first one to get started!</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($places as $place): ?>
                                            <tr class="tour-row">
                                                <td class="px-4 py-3" data-label="Image">
                                                    <img src="<?= htmlspecialchars($place['main_image'] ?: 'assets/images/home.webp') ?>" class="rounded object-fit-cover shadow-sm" width="60" height="60" alt="">
                                                </td>
                                                <td class="py-3 fw-bold text-dark" data-label="Place Name" style="font-size:0.95rem;">
                                                    <?= htmlspecialchars($place['name']) ?>
                                                </td>
                                                <td class="py-3" data-label="Type">
                                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2 text-capitalize" style="font-weight:600;"><?= htmlspecialchars($place['type']) ?></span>
                                                </td>
                                                <td class="py-3" data-label="Destination" style="color:var(--text-gray);">
                                                    <?= htmlspecialchars($place['destination_name'] ?? 'N/A') ?>
                                                </td>
                                                <td class="py-3 text-center" data-label="Status">
                                                    <?php if($place['is_active']): ?>
                                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2" style="font-weight:600;">Active</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-3 py-2" style="font-weight:600;">Inactive</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="py-3 px-4 text-end" data-label="Actions" style="display:flex; justify-content:flex-end; gap:5px;">
                                                    <a href="admin_places.php?action=edit&id=<?= $place['id'] ?>" class="btn btn-sm btn-outline-primary" style="border-radius:6px; padding:6px 10px;"><i class="fas fa-edit"></i></a>
                                                    <a href="admin_places.php?action=delete&id=<?= $place['id'] ?>" class="btn btn-sm btn-outline-danger" style="border-radius:6px; padding:6px 10px;" onclick="return confirm('Are you sure you want to delete this place?')"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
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
</body>
</html>
