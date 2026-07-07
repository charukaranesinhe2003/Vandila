<?php
// Standard Client Topbar
$topbarClientName = $_SESSION['user_name'] ?? 'Client';
$topbarProfilePhoto = $_SESSION['profile_photo'] ?? '';
$topbarAvatarUrl = $topbarProfilePhoto ? $topbarProfilePhoto : 'https://ui-avatars.com/api/?name=' . urlencode($topbarClientName) . '&background=0b2559&color=fff';
?>
<header class="topbar">
    <div class="topbar-left">
        <button class="menu-toggle" aria-label="Toggle Menu"><i class="fas fa-bars"></i></button>
        <div class="breadcrumb">
            <i class="fas fa-home" style="margin-right: 5px;"></i> Client Dashboard / <span><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Overview'; ?></span>
        </div>
    </div>
    
    <div class="topbar-center">
        <!-- Search bar omitted for clients for now -->
    </div>
    
    <div class="topbar-right">
        <a href="client_dashboard.php" class="user-profile" style="text-decoration: none; color: inherit; cursor: pointer;">
            <div class="user-avatar">
                <img src="<?php echo htmlspecialchars($topbarAvatarUrl); ?>" alt="Avatar">
            </div>
            <div class="user-info" style="text-align: right; margin-right: 5px;">
                <span class="user-name" style="font-weight: 600; font-size: 0.95rem; color: #1e293b;"><?php echo htmlspecialchars($topbarClientName); ?></span>
                <span class="user-id" style="font-size: 0.75rem; color: #64748b;">Client ID: JT-<?php echo str_pad($_SESSION['user_id'] ?? '', 4, '0', STR_PAD_LEFT); ?></span>
            </div>
        </a>
        <a href="logout.php" class="icon-btn" title="Logout" style="color: #ef4444; border: 1px solid #fee2e2; background: #fef2f2; margin-left: 15px; text-decoration: none; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>
</header>
