<?php
$current_page = 'admin_hotels.php';
$adminName = $_SESSION['user_name'] ?? 'Administrator';
$pageTitle = 'Manage Hotels';
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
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
        .topbar { display: flex; align-items: center; justify-content: space-between; padding: 0 30px; height: 70px; background: white; border-bottom: 1px solid var(--border-color); }
        .breadcrumb { margin-bottom: 0; background: transparent; padding: 0; }
        a { text-decoration: none; }
        @media (max-width: 768px) {
            .topbar { padding: 0 15px; }
            .user-info { display: none !important; }
            .breadcrumb { display: none !important; }
            .topbar-right { gap: 10px !important; }
            .dashboard-content { padding: 15px; }
            .table-responsive { overflow-x: hidden; }
            table, thead, tbody, th, td, tr { display: block; box-sizing: border-box; }
            table { width: 100%; }
            thead tr { display: none; }
            tr.hotel-row { margin-bottom: 15px; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
            tr.hotel-row td { 
                display: flex; 
                justify-content: space-between; 
                align-items: center; 
                text-align: right; 
                border: none; 
                border-bottom: 1px solid #f1f5f9; 
                padding: 12px 15px !important;
                gap: 10px;
            }
            tr.hotel-row td > * {
                max-width: 100%;
                word-break: break-word;
            }
            tr.hotel-row td:last-child { border-bottom: none; }
            tr.hotel-row td::before { 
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
    <?php include __DIR__ . '/../partials/admin_sidebar.php'; ?>
    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle"><i class="fas fa-bars"></i></button>
                <div class="breadcrumb">
                    <i class="fas fa-home"></i>&nbsp; Admin Dashboard / <span><?= $pageTitle ?></span>
                </div>
            </div>
            <div class="topbar-right" style="display:flex; align-items:center; gap:20px;">
                <button class="icon-btn"><i class="far fa-bell"></i></button>
                <a href="profile.php" class="user-profile" style="text-decoration: none; color: inherit; display:flex; align-items:center; gap:10px;">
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
        <main class="dashboard-content">
            <div class="content-wrapper">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                    <h2 class="mb-0 fs-3" style="font-weight:600; color:var(--text-dark);"><?= $pageTitle ?></h2>
                    <a href="admin_hotels.php?action=create" class="btn btn-primary align-self-start align-self-sm-auto" style="background:var(--primary-blue); border:none; padding:10px 20px; border-radius:8px;"><i class="fas fa-plus"></i> Create New Hotel</a>
                </div>

                <?php if (isset($_GET['msg'])): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?> successful!</div>
                <?php endif; ?>

                <div class="card shadow-sm border-0" style="border-radius:12px; overflow:hidden;">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">ID</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Tier</th>
                                        <th>Location</th>
                                        <th>Type</th>
                                        <th class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($hotels)): ?>
                                        <?php foreach ($hotels as $h): ?>
                                            <tr class="hotel-row">
                                                <td class="ps-4" data-label="ID"><?= $h['id'] ?></td>
                                                <td data-label="Image">
                                                    <?php if (!empty($h['main_image'])): ?>
                                                        <img src="<?= htmlspecialchars($h['main_image']) ?>" alt="Cover" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                                    <?php else: ?>
                                                        <div style="width: 60px; height: 60px; background: #eee; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-image text-muted"></i></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td data-label="Name">
                                                    <div style="font-weight:600; color:var(--text-dark);">
                                                        <?= htmlspecialchars($h['name']) ?>
                                                    </div>
                                                </td>
                                                <td data-label="Tier"><span class="badge bg-secondary"><?= htmlspecialchars(ucfirst($h['tier'])) ?></span></td>
                                                <td data-label="Location"><?= htmlspecialchars($h['location_name']) ?></td>
                                                <td data-label="Type"><?= htmlspecialchars(ucfirst($h['type'])) ?></td>
                                                <td data-label="Actions" class="text-end pe-4">
                                                    <a href="admin_hotels.php?action=edit&id=<?= $h['id'] ?>" class="btn btn-sm btn-outline-primary" style="border-radius:6px;"><i class="fas fa-edit"></i></a>
                                                    <form action="admin_hotels.php?action=delete&id=<?= $h['id'] ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:6px;"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="7" class="text-center py-5 text-muted">No hotels found.</td></tr>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
