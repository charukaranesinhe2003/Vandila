<?php
$currentPage = 'client_wishlist.php';
$clientName = $_SESSION['user_name'] ?? 'Client';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - J Tours Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <!-- Inherit tours layout styles for the grid -->
    <style>
        .tours-layout { display: block; }
        .tours-sidebar { background: white; border-radius: 12px; padding: 25px; border: 1px solid var(--border-color); position: sticky; top: 20px; }
        .sidebar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color); }
        .sidebar-header h3 { margin: 0; font-size: 1.1rem; color: var(--text-dark); }
        .clear-all { color: var(--text-gray); font-size: 0.85rem; text-decoration: none; }
        .filter-group { margin-bottom: 25px; }
        .filter-title { font-size: 0.95rem; color: var(--text-dark); margin-bottom: 15px; display: flex; align-items: center; gap: 8px; }
        .filter-options { display: flex; flex-direction: column; gap: 10px; }
        .filter-item { display: flex; justify-content: space-between; font-size: 0.9rem; color: var(--text-gray); cursor: pointer; }
        .filter-item .count { background: #f1f5f9; padding: 2px 8px; border-radius: 10px; font-size: 0.75rem; }
        
        .tours-main { min-width: 0; }
        .tours-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px; }
        .tours-header h2 { margin: 0 0 5px 0; color: #003B95; }
        .tours-header p { margin: 0; color: var(--text-gray); font-size: 0.9rem; }
        .sort-by select { padding: 8px 15px; border: 1px solid var(--border-color); border-radius: 6px; outline: none; background: white; margin-left: 10px; font-family: 'Inter'; }
        
        .tours-grid-main { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }
        .tour-card-full { background: white; border-radius: 12px; overflow: hidden; border: 1px solid var(--border-color); transition: transform 0.2s, box-shadow 0.2s; position: relative; }
        .tour-card-full:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .card-img { position: relative; height: 200px; overflow: hidden; }
        .card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
        .tour-card-full:hover .card-img img { transform: scale(1.05); }
        .tag { position: absolute; top: 15px; left: 15px; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; color: white; z-index: 1;}
        .tag-green { background: #10b981; }
        .tag-blue { background: #0ea5e9; }
        .tag-dark { background: #0f172a; }
        .duration-badge { position: absolute; bottom: 15px; right: 15px; background: rgba(0,0,0,0.7); color: white; padding: 5px 10px; border-radius: 6px; font-size: 0.75rem; backdrop-filter: blur(4px); z-index: 1;}
        .card-body { padding: 20px; }
        .card-body h3 { margin: 0 0 10px 0; font-size: 1.1rem; color: var(--text-dark); line-height: 1.4; }
        .card-body p { margin: 0 0 15px 0; color: var(--text-gray); font-size: 0.9rem; }
        .card-footer { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-color); padding-top: 15px; margin-top: auto; }
        .price { font-size: 0.9rem; color: var(--text-gray); }
        .price strong { font-size: 1.1rem; color: #003B95; }
        .rating { font-size: 0.85rem; color: var(--text-dark); font-weight: 600; }
        .text-warning { color: #f59e0b; }
        .text-danger { color: #ef4444; }
        
        .wishlist-btn:hover { transform: scale(1.1); }
        
        .custom-checkbox { display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: var(--text-gray); cursor: pointer; }
        .custom-checkbox input { display: none; }
        .checkmark { width: 18px; height: 18px; border: 1px solid #cbd5e1; border-radius: 4px; display: flex; align-items: center; justify-content: center; }
        .custom-checkbox input:checked + .checkmark { background: #003B95; border-color: #003B95; }
        .custom-checkbox input:checked + .checkmark::after { content: '\f00c'; font-family: 'Font Awesome 5 Free'; font-weight: 900; color: white; font-size: 0.65rem; }

        @media (max-width: 768px) {
            .tours-grid-main {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            .card-img { height: 160px; }
            .card-body h3 { font-size: 0.95rem; }
            .card-body { padding: 12px; }
            .card-footer { flex-direction: column; align-items: flex-start; gap: 5px; }
            .price { font-size: 0.85rem; }
            .rating { font-size: 0.8rem; }
            
            /* Make the top filter bar stack better on mobile */
            form[action="client_wishlist.php"] {
                flex-direction: column;
            }
            form[action="client_wishlist.php"] > div, 
            form[action="client_wishlist.php"] > button {
                width: 100% !important;
            }
            form[action="client_wishlist.php"] > button {
                padding: 12px !important;
            }
            .tours-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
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
        $pageTitle = 'My Wishlist';
        include __DIR__ . '/../partials/client_topbar.php'; 
        ?>
        
        <!-- Dashboard Content -->
        <main class="dashboard-content">
            
            <form action="client_wishlist.php" method="GET" style="display: flex; gap: 15px; margin-bottom: 30px; background: white; padding: 20px; border-radius: 12px; border: 1px solid var(--border-color);">
                <div style="flex: 2; position: relative;">
                    <i class="fas fa-search" style="position: absolute; left: 15px; top: 12px; color: #94a3b8;"></i>
                    <input type="text" name="q" placeholder="Search wishlist..." value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>" style="width: 100%; padding: 10px 10px 10px 40px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box;">
                </div>
                <div style="flex: 1;">
                    <select name="destination" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;">
                        <option value="">All Destinations</option>
                        <option value="India" <?= ($_GET['destination'] ?? '') == 'India' ? 'selected' : '' ?>>India</option>
                        <option value="Sri Lanka" <?= ($_GET['destination'] ?? '') == 'Sri Lanka' ? 'selected' : '' ?>>Sri Lanka</option>
                        <option value="Singapore" <?= ($_GET['destination'] ?? '') == 'Singapore' ? 'selected' : '' ?>>Singapore</option>
                        <option value="Malaysia" <?= ($_GET['destination'] ?? '') == 'Malaysia' ? 'selected' : '' ?>>Malaysia</option>
                        <option value="Nepal" <?= ($_GET['destination'] ?? '') == 'Nepal' ? 'selected' : '' ?>>Nepal</option>
                    </select>
                </div>
                <div style="flex: 1;">
                    <select name="type" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;">
                        <option value="">All Tours</option>
                        <option value="Family" <?= ($_GET['type'] ?? '') == 'Family' ? 'selected' : '' ?>>Family Tours</option>
                        <option value="Adventure" <?= ($_GET['type'] ?? '') == 'Adventure' ? 'selected' : '' ?>>Adventure Tours</option>
                        <option value="Cricket" <?= ($_GET['type'] ?? '') == 'Cricket' ? 'selected' : '' ?>>Cricket Tours</option>
                    </select>
                </div>
                <div style="flex: 1;">
                    <select name="duration" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px;">
                        <option value="">Any Duration</option>
                        <option value="short" <?= ($_GET['duration'] ?? '') == 'short' ? 'selected' : '' ?>>1 - 3 Days</option>
                        <option value="medium" <?= ($_GET['duration'] ?? '') == 'medium' ? 'selected' : '' ?>>4 - 7 Days</option>
                        <option value="long" <?= ($_GET['duration'] ?? '') == 'long' ? 'selected' : '' ?>>8+ Days</option>
                    </select>
                </div>
                <button type="submit" class="btn-blue-sm" style="width: auto; padding: 10px 25px;"><i class="fas fa-filter"></i> Filter</button>
            </form>

            <div class="tours-layout">
                
                <div class="tours-main">
                    <div class="tours-header">
                        <div>
                            <h2>Saved to Wishlist</h2>
                            <p>Showing <?php echo count($tours); ?> tours</p>
                        </div>
                        <div class="sort-by">
                            Sort by: 
                            <form action="client_wishlist.php" method="GET" style="display: inline;">
                                <!-- Preserve other params -->
                                <?php foreach($_GET as $k => $v) { if($k != 'sort') echo "<input type='hidden' name='$k' value='$v'>"; } ?>
                                <select name="sort" onchange="this.form.submit()">
                                    <option value="">Default</option>
                                    <option value="Popular" <?= ($_GET['sort'] ?? '') == 'Popular' ? 'selected' : '' ?>>Popular</option>
                                    <option value="Price: Low to High" <?= ($_GET['sort'] ?? '') == 'Price: Low to High' ? 'selected' : '' ?>>Price: Low to High</option>
                                    <option value="Price: High to Low" <?= ($_GET['sort'] ?? '') == 'Price: High to Low' ? 'selected' : '' ?>>Price: High to Low</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    <div class="tours-grid-main">
                        <?php if (empty($tours)): ?>
                            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: white; border-radius: 12px; border: 1px dashed #cbd5e1;">
                                <i class="far fa-heart" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 15px;"></i>
                                <h3 style="color: #334155; margin-bottom: 10px;">Your wishlist is empty</h3>
                                <p style="color: #64748b; margin-bottom: 20px;">Explore our tours and click the heart icon to save them for later.</p>
                                <a href="tours.php" class="btn-green-sm" style="text-decoration: none; display: inline-block; width: auto; padding: 10px 20px;">Explore Tours</a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($tours as $tour): ?>
                                <div class="tour-card-full" id="tour-card-<?= $tour['id'] ?>" onclick="if(!event.target.closest('.wishlist-btn')) window.location.href='tour-details.php?id=<?= $tour['id'] ?>'" style="cursor: pointer;">
                                    <button type="button" class="wishlist-btn" onclick="toggleWishlist(event, <?= $tour['id'] ?>)" style="position: absolute; top: 15px; right: 15px; background: white; border: none; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); cursor: pointer; z-index: 10; transition: transform 0.2s;">
                                        <i class="<?= in_array($tour['id'], $wishlistIds ?? []) ? 'fas fa-heart text-danger' : 'far fa-heart' ?>" id="wishlist-icon-<?= $tour['id'] ?>" style="font-size: 1.2rem; color: <?= in_array($tour['id'], $wishlistIds ?? []) ? '#ef4444' : '#94a3b8' ?>;"></i>
                                    </button>
                                    <div class="card-img">
                                        <img src="<?= htmlspecialchars($tour['cover_image'] ?? 'assets/images/home.webp') ?>" alt="<?= htmlspecialchars($tour['title']) ?>">
                                        
                                        <?php if (!empty($tour['is_popular'])): ?>
                                            <span class="tag tag-green">Popular</span>
                                        <?php elseif (!empty($tour['is_best_seller'])): ?>
                                            <span class="tag tag-dark">Best Seller</span>
                                        <?php elseif (stripos($tour['category'], 'Cricket') !== false): ?>
                                            <span class="tag tag-blue">Cricket</span>
                                        <?php endif; ?>
                                        
                                        <span class="duration-badge"><?= htmlspecialchars($tour['duration']) ?></span>
                                    </div>
                                    <div class="card-body">
                                        <h3><?= htmlspecialchars($tour['title']) ?></h3>
                                        <p><?= htmlspecialchars($tour['subtitle'] ?? $tour['location']) ?></p>
                                        <div class="card-footer">
                                            <span class="price">From <strong>LKR <?= number_format($tour['price']) ?></strong></span>
                                            <span class="rating"><i class="fas fa-star text-warning"></i> 4.8</span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
        </main>
    </div>
</div>

<script>
function toggleWishlist(e, tourId) {
    e.stopPropagation();
    
    fetch('api_wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'toggle', tour_id: tourId })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const icon = document.getElementById('wishlist-icon-' + tourId);
            const card = document.getElementById('tour-card-' + tourId);
            
            if (data.status === 'added') {
                icon.className = 'fas fa-heart text-danger';
                icon.style.color = '#ef4444';
            } else {
                icon.className = 'far fa-heart';
                icon.style.color = '#94a3b8';
                // If we are on the wishlist page, removing it should hide the card
                if (card) {
                    card.style.opacity = '0.5';
                    setTimeout(() => card.remove(), 300);
                }
            }
        } else {
            if (data.error === 'You must be logged in to save to your wishlist.') {
                alert('Please login first to use the wishlist feature.');
                window.location.href = 'login.php';
            } else {
                alert(data.error || 'Error toggling wishlist');
            }
        }
    });
}
</script>

</body>
</html>
