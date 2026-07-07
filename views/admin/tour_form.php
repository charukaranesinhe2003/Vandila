<?php
$current_page = 'admin_tours.php';
$adminName = $_SESSION['user_name'] ?? 'Administrator';
$isEdit = isset($tour) && $tour !== null;
$pageTitle = $isEdit ? 'Edit Tour' : 'Create New Tour';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=<?php echo time(); ?>">
    <style>
        .dynamic-field-group { border: 1px solid #dee2e6; padding: 15px; border-radius: 8px; margin-bottom: 15px; background: #f8f9fa; }
        .dashboard-content { padding: 20px; }
        /* Prevent bootstrap from messing up the topbar */
        .topbar { display: flex; align-items: center; justify-content: space-between; padding: 0 30px; height: 70px; background: white; border-bottom: 1px solid var(--border-color); }
        .breadcrumb { margin-bottom: 0; background: transparent; padding: 0; }
        a { text-decoration: none; }
        label.form-label { font-weight: 500; color: #333; }
        .card { border-radius: 12px; }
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
                    <i class="fas fa-home"></i>&nbsp; Admin Dashboard / <a href="admin_tours.php" style="color:var(--text-gray); margin-left:5px;">Tours</a> / <span style="margin-left:5px;"><?= $pageTitle ?></span>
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

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0 fs-3" style="font-weight:600; color:var(--text-dark);"><?= $pageTitle ?></h2>
                    <a href="admin_tours.php" class="btn btn-outline-secondary" style="border-radius:8px;"><i class="fas fa-arrow-left"></i> Back to Tours</a>
                </div>

                <div class="card shadow-sm border-0 mb-5">
                    <div class="card-body p-4">
                        <form action="admin_tours.php?action=<?= $isEdit ? 'edit&id='.$tour['id'] : 'create' ?>" method="POST" enctype="multipart/form-data">
                            
                            <h5 class="mb-3 border-bottom pb-3" style="color:var(--primary-blue); font-weight:600;">Basic Information</h5>
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Tour Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg" name="title" value="<?= $isEdit ? htmlspecialchars($tour['title']) : '' ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Subtitle</label>
                                    <input type="text" class="form-control form-control-lg" name="subtitle" value="<?= $isEdit ? htmlspecialchars($tour['subtitle']) : '' ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Location (Destination) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="location" value="<?= $isEdit ? htmlspecialchars($tour['location']) : '' ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Default Pickup Location</label>
                                    <input type="text" class="form-control" name="default_pickup_location" value="<?= $isEdit ? htmlspecialchars($tour['default_pickup_location'] ?? '') : '' ?>" placeholder="e.g. Hotel Lobby">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Category</label>
                                    <input type="text" class="form-control" name="category" value="<?= $isEdit ? htmlspecialchars($tour['category']) : '' ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Duration (e.g., 5 Days / 4 Nights) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="duration" value="<?= $isEdit ? htmlspecialchars($tour['duration']) : '' ?>" required>
                                </div>
                                <div class="col-md-12 mt-4 mb-2">
                                    <h6 style="color:var(--primary-blue); font-weight:600;"><i class="fas fa-tags"></i> Pricing Details</h6>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Adult Price (LKR) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control" name="price" value="<?= $isEdit ? htmlspecialchars($tour['price']) : '' ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label d-flex justify-content-between align-items-center">
                                        Child Price (LKR)
                                        <div class="form-check form-switch m-0" style="font-size: 0.85rem; font-weight: normal;">
                                            <?php 
                                            $childSameAsAdult = $isEdit ? (isset($tour['child_price_same_as_adult']) ? $tour['child_price_same_as_adult'] : 1) : 1; 
                                            ?>
                                            <input class="form-check-input" type="checkbox" id="childSameAsAdult" name="child_price_same_as_adult" value="1" <?= $childSameAsAdult ? 'checked' : '' ?> onchange="toggleChildPrice()">
                                            <label class="form-check-label" for="childSameAsAdult">Same as Adult</label>
                                        </div>
                                    </label>
                                    <input type="number" step="0.01" class="form-control" id="childPriceInput" name="child_price" value="<?= $isEdit ? htmlspecialchars($tour['child_price']) : '' ?>" <?= $childSameAsAdult ? 'disabled style="background-color: #e9ecef;"' : '' ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Group Size</label>
                                    <input type="text" class="form-control" name="group_size" value="<?= $isEdit ? htmlspecialchars($tour['group_size']) : '' ?>" placeholder="e.g., 2 - 15 People">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Special Offer Banner</label>
                                    <input type="text" class="form-control" name="special_offer" value="<?= $isEdit ? htmlspecialchars($tour['special_offer']) : '' ?>" placeholder="e.g., 10% OFF">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Overview Description</label>
                                    <textarea class="form-control" name="overview" rows="4"><?= $isEdit ? htmlspecialchars($tour['overview']) : '' ?></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check form-check-inline mt-2">
                                        <input class="form-check-input" type="checkbox" name="is_popular" value="1" <?= ($isEdit && $tour['is_popular']) ? 'checked' : '' ?>>
                                        <label class="form-check-label text-dark">Mark as Popular</label>
                                    </div>
                                    <div class="form-check form-check-inline mt-2">
                                        <input class="form-check-input" type="checkbox" name="is_best_seller" value="1" <?= ($isEdit && $tour['is_best_seller']) ? 'checked' : '' ?>>
                                        <label class="form-check-label text-dark">Mark as Best Seller</label>
                                    </div>
                                </div>
                            </div>

                            <h5 class="mt-5 mb-3 border-bottom pb-3" style="color:var(--primary-blue); font-weight:600;">Images</h5>
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Cover Image</label>
                                    <div class="p-3 border rounded bg-light">
                                        <div class="mb-3">
                                            <label class="form-label small text-muted">Upload File</label>
                                            <input type="file" class="form-control" name="cover_image_file" accept="image/*">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small text-muted">Or Image URL</label>
                                            <input type="text" class="form-control" name="cover_image_url" placeholder="https://..." value="<?= $isEdit ? htmlspecialchars($tour['cover_image']) : '' ?>">
                                        </div>
                                        <?php if($isEdit && !empty($tour['cover_image'])): ?>
                                            <div class="mt-3 position-relative d-inline-block" id="cover-image-preview">
                                                <img src="<?= htmlspecialchars($tour['cover_image']) ?>" alt="Cover" class="img-thumbnail" style="max-height: 120px; border-radius: 8px;">
                                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" onclick="document.getElementById('cover-image-preview').style.display='none'; document.getElementById('remove_cover').value='1';" title="Remove Cover Image"><i class="fas fa-times"></i></button>
                                                <input type="hidden" name="remove_cover" id="remove_cover" value="0">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Gallery Images</label>
                                    <div class="p-3 border rounded bg-light">
                                        <div id="gallery-container">
                                            <div class="input-group mb-2 shadow-sm">
                                                <input type="file" class="form-control" name="gallery_files[]" accept="image/*">
                                                <input type="text" class="form-control" name="gallery_urls[]" placeholder="Or URL...">
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-secondary mt-2" onclick="addGalleryField()"><i class="fas fa-plus"></i> Add Image Field</button>
                                        <?php if($isEdit && !empty($tour['gallery_images'])): ?>
                                            <div class="mt-3 d-flex gap-2 flex-wrap">
                                                <?php foreach($tour['gallery_images'] as $img): ?>
                                                    <div class="position-relative d-inline-block gallery-preview-item">
                                                        <img src="<?= htmlspecialchars($img) ?>" alt="Gallery" class="img-thumbnail" style="max-height: 80px; border-radius: 8px;">
                                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" style="padding: 0.1rem 0.3rem; margin: 2px;" onclick="this.parentElement.remove()" title="Remove Image"><i class="fas fa-times"></i></button>
                                                        <input type="hidden" name="existing_gallery_images[]" value="<?= htmlspecialchars($img) ?>">
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <h5 class="mt-5 mb-3 border-bottom pb-3" style="color:var(--primary-blue); font-weight:600;">Fixed Departure Dates (Optional)</h5>
                            <div class="mb-5">
                                <p class="text-muted small">If you add dates here, users must select one of these dates. If empty, users can pick any date.</p>
                                <div id="dates-container" class="d-flex flex-wrap gap-3 mb-3">
                                    <?php 
                                    $fixed_dates = $isEdit ? (is_array($tour['fixed_dates']) ? $tour['fixed_dates'] : json_decode($tour['fixed_dates'] ?? '[]', true)) : [];
                                    if (empty($fixed_dates) || !is_array($fixed_dates)) $fixed_dates = [''];
                                    foreach($fixed_dates as $date):
                                    ?>
                                    <div class="input-group shadow-sm" style="width: 200px;">
                                        <input type="date" class="form-control" name="fixed_dates[]" value="<?= htmlspecialchars($date) ?>">
                                        <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <button type="button" class="btn btn-outline-primary" onclick="addDateField()"><i class="fas fa-calendar-plus"></i> Add Specific Date</button>
                            </div>

                            <div class="row g-4 mb-5">
                                <div class="col-md-6">
                                    <h5 class="mb-3 border-bottom pb-2" style="font-weight:600;">Highlights</h5>
                                    <div id="highlights-container">
                                        <?php 
                                        $highlights = $isEdit ? $tour['highlights'] : [''];
                                        if(empty($highlights)) $highlights = [''];
                                        foreach($highlights as $h): ?>
                                        <div class="input-group mb-2 shadow-sm">
                                            <input type="text" class="form-control" name="highlights[]" value="<?= htmlspecialchars($h) ?>" placeholder="Highlight text...">
                                            <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" onclick="addListField('highlights-container', 'highlights[]', 'Highlight text...')"><i class="fas fa-plus"></i> Add Highlight</button>
                                </div>

                                <div class="col-md-6">
                                    <h5 class="mb-3 border-bottom pb-2" style="font-weight:600;">Inclusions</h5>
                                    <div id="inclusions-container">
                                        <?php 
                                        $inclusions = $isEdit ? $tour['inclusions'] : [''];
                                        if(empty($inclusions)) $inclusions = [''];
                                        foreach($inclusions as $inc): ?>
                                        <div class="input-group mb-2 shadow-sm">
                                            <input type="text" class="form-control" name="inclusions[]" value="<?= htmlspecialchars($inc) ?>" placeholder="Included item...">
                                            <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" onclick="addListField('inclusions-container', 'inclusions[]', 'Included item...')"><i class="fas fa-plus"></i> Add Inclusion</button>
                                </div>

                                <div class="col-md-6">
                                    <h5 class="mb-3 border-bottom pb-2" style="font-weight:600;">Exclusions</h5>
                                    <div id="exclusions-container">
                                        <?php 
                                        $exclusions = $isEdit ? $tour['exclusions'] : [''];
                                        if(empty($exclusions)) $exclusions = [''];
                                        foreach($exclusions as $exc): ?>
                                        <div class="input-group mb-2 shadow-sm">
                                            <input type="text" class="form-control" name="exclusions[]" value="<?= htmlspecialchars($exc) ?>" placeholder="Excluded item...">
                                            <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" onclick="addListField('exclusions-container', 'exclusions[]', 'Excluded item...')"><i class="fas fa-plus"></i> Add Exclusion</button>
                                </div>

                                <div class="col-md-6">
                                    <h5 class="mb-3 border-bottom pb-2" style="font-weight:600;">Important Info</h5>
                                    <div id="info-container">
                                        <?php 
                                        $info = $isEdit ? $tour['important_info'] : [''];
                                        if(empty($info)) $info = [''];
                                        foreach($info as $inf): ?>
                                        <div class="input-group mb-2 shadow-sm">
                                            <input type="text" class="form-control" name="important_info[]" value="<?= htmlspecialchars($inf) ?>" placeholder="Information...">
                                            <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" onclick="addListField('info-container', 'important_info[]', 'Information...')"><i class="fas fa-plus"></i> Add Info</button>
                                </div>
                            </div>

                            <h5 class="mt-5 mb-4 border-bottom pb-3" style="color:var(--primary-blue); font-weight:600;">Daily Itinerary</h5>
                            <div id="itinerary-container">
                                <?php 
                                $itinerary = $isEdit ? $tour['itinerary'] : [['title' => '', 'description' => '']];
                                if(empty($itinerary)) $itinerary = [['title' => '', 'description' => '']];
                                foreach($itinerary as $index => $day): ?>
                                <div class="dynamic-field-group position-relative shadow-sm">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 mt-3 me-3" onclick="this.parentElement.remove()"><i class="fas fa-trash"></i></button>
                                    <div class="mb-3 w-75">
                                        <label class="form-label fw-bold" style="color:var(--primary-blue);">Day <span class="day-number"><?= $index + 1 ?></span> Title</label>
                                        <input type="text" class="form-control" name="itinerary_title[]" value="<?= htmlspecialchars($day['title']) ?>" placeholder="e.g., Arrival in Colombo">
                                    </div>
                                    <div>
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="itinerary_desc[]" rows="3" placeholder="Describe the day's activities..."><?= htmlspecialchars($day['description'] ?? '') ?></textarea>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="btn btn-outline-primary mb-5" onclick="addItineraryDay()"><i class="fas fa-plus"></i> Add Another Day</button>

                            <div class="d-flex justify-content-end gap-3 pt-4 border-top">
                                <a href="admin_tours.php" class="btn btn-secondary btn-lg" style="border-radius:8px;">Cancel</a>
                                <button type="submit" class="btn btn-success btn-lg" style="background:var(--accent-green); border:none; border-radius:8px; padding:10px 30px;"><i class="fas fa-save"></i> <?= $isEdit ? 'Update Tour' : 'Create Tour' ?></button>
                            </div>
                        </form>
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
    function addListField(containerId, inputName, placeholder) {
        const container = document.getElementById(containerId);
        const div = document.createElement('div');
        div.className = 'input-group mb-2 shadow-sm';
        div.innerHTML = `
            <input type="text" class="form-control" name="${inputName}" placeholder="${placeholder}">
            <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
        `;
        container.appendChild(div);
    }

    function addGalleryField() {
        const container = document.getElementById('gallery-container');
        const div = document.createElement('div');
        div.className = 'input-group mb-2 shadow-sm';
        div.innerHTML = `
            <input type="file" class="form-control" name="gallery_files[]" accept="image/*">
            <input type="text" class="form-control" name="gallery_urls[]" placeholder="Or URL...">
            <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
        `;
        container.appendChild(div);
    }

    function addDateField() {
        const container = document.getElementById('dates-container');
        const div = document.createElement('div');
        div.className = 'input-group shadow-sm';
        div.style.width = '200px';
        div.innerHTML = `
            <input type="date" class="form-control" name="fixed_dates[]">
            <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
        `;
        container.appendChild(div);
    }

    function addItineraryDay() {
        const container = document.getElementById('itinerary-container');
        const dayCount = container.querySelectorAll('.dynamic-field-group').length + 1;
        const div = document.createElement('div');
        div.className = 'dynamic-field-group position-relative shadow-sm';
        div.innerHTML = `
            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 mt-3 me-3" onclick="this.parentElement.remove(); updateDayNumbers();"><i class="fas fa-trash"></i></button>
            <div class="mb-3 w-75">
                <label class="form-label fw-bold" style="color:var(--primary-blue);">Day <span class="day-number">${dayCount}</span> Title</label>
                <input type="text" class="form-control" name="itinerary_title[]" placeholder="e.g., Explore City">
            </div>
            <div>
                <label class="form-label">Description</label>
                <textarea class="form-control" name="itinerary_desc[]" rows="3" placeholder="Describe the day's activities..."></textarea>
            </div>
        `;
        container.appendChild(div);
    }

    function updateDayNumbers() {
        const spans = document.querySelectorAll('.day-number');
        spans.forEach((span, index) => {
            span.textContent = index + 1;
        });
    }
</script>
</body>
</html>
