<?php
$current_page = 'admin_tours.php';
$adminName = $_SESSION['user_name'] ?? 'Administrator';
$isEdit = isset($tour) && $tour !== null;
$pageTitle = $isEdit ? 'Edit Tour' : 'Create New Tour';

global $pdo;
$allDestinations = $pdo->query("SELECT id, name FROM destinations ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$allHotels = $pdo->query("SELECT id, name, location_name FROM hotels ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

if (!isset($tour_destination_ids)) $tour_destination_ids = [];
if (!isset($tour_places)) $tour_places = [];
if (!isset($tour_hotel_options)) $tour_hotel_options = [];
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
                            
                            <h5 class="mt-5 mb-3 border-bottom pb-3" style="color:var(--primary-blue); font-weight:600;">Destinations & Routing</h5>
                            <div class="row g-4 mb-4">
                                <div class="col-12">
                                    <label class="form-label">Linked Destinations (Check all that apply)</label>
                                    <div class="d-flex flex-wrap gap-3">
                                        <?php foreach($allDestinations as $dest): ?>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="destination_ids[]" value="<?= $dest['id'] ?>" id="dest_<?= $dest['id'] ?>" <?= in_array($dest['id'], $tour_destination_ids) ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="dest_<?= $dest['id'] ?>">
                                                    <?= htmlspecialchars($dest['name']) ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>

                            <h5 class="mt-4 mb-3 border-bottom pb-3" style="color:var(--primary-blue); font-weight:600;">Map Route Locations</h5>
                            <div class="mb-4">
                                <div id="placesContainer">
                                    <?php foreach ($tour_places as $index => $place): ?>
                                        <div class="place-row border rounded p-3 mb-2 bg-light position-relative">
                                            <button type="button" class="btn-close position-absolute top-0 end-0 m-2" onclick="this.closest('.place-row').remove()"></button>
                                            <div class="row place-inputs-row">
                                                <div class="col-md-3 mb-2">
                                                    <label>Place Name</label>
                                                    <input type="text" name="places[<?= $index ?>][place_name]" class="form-control form-control-sm" value="<?= htmlspecialchars($place['place_name']) ?>" required>
                                                </div>
                                                <div class="col-md-3 mb-2">
                                                    <label>Item Type</label>
                                                    <select name="places[<?= $index ?>][place_type]" class="form-select form-select-sm" onchange="togglePlaceTypeFields(this)">
                                                        <option value="visit" <?= ($place['place_type'] ?? '') == 'visit' ? 'selected' : '' ?>>Destination / Visit</option>
                                                        <option value="activity" <?= ($place['place_type'] ?? '') == 'activity' ? 'selected' : '' ?>>Activity</option>
                                                        <option value="viewpoint" <?= ($place['place_type'] ?? '') == 'viewpoint' ? 'selected' : '' ?>>Viewpoint</option>
                                                        <option value="hotel" <?= ($place['place_type'] ?? '') == 'hotel' ? 'selected' : '' ?>>Hotel / Stay</option>
                                                        <option value="other" <?= ($place['place_type'] ?? '') == 'other' ? 'selected' : '' ?>>Other</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2 mb-2">
                                                    <label>Dest Link (Opt)</label>
                                                    <select name="places[<?= $index ?>][destination_id]" class="form-select form-select-sm">
                                                        <option value="">None</option>
                                                        <?php foreach($allDestinations as $dest): ?>
                                                            <option value="<?= $dest['id'] ?>" <?= $place['destination_id'] == $dest['id'] ? 'selected' : '' ?>><?= htmlspecialchars($dest['name']) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-2 mb-2 lat-lng-col" style="display: <?= ($place['place_type'] ?? '') == 'hotel' ? 'none' : 'block' ?>;">
                                                    <label>Latitude (Opt)</label>
                                                    <input type="text" name="places[<?= $index ?>][lat]" class="form-control form-control-sm" value="<?= htmlspecialchars($place['latitude'] ?? '') ?>">
                                                </div>
                                                <div class="col-md-2 mb-2 lat-lng-col" style="display: <?= ($place['place_type'] ?? '') == 'hotel' ? 'none' : 'block' ?>;">
                                                    <label>Longitude (Opt)</label>
                                                    <input type="text" name="places[<?= $index ?>][lng]" class="form-control form-control-sm" value="<?= htmlspecialchars($place['longitude'] ?? '') ?>">
                                                </div>
                                            </div>
                                            
                                            <?php 
                                            // Pre-load selected rooms for this place
                                            $place_rooms = [];
                                            $default_room = null;
                                            if (isset($tour_hotel_options)) {
                                                foreach ($tour_hotel_options as $opt) {
                                                    if ($opt['tour_place_id'] == $place['id'] && !empty($opt['room_id'])) {
                                                        $place_rooms[] = $opt['room_id'];
                                                        if ($opt['is_default']) $default_room = $opt['room_id'];
                                                    }
                                                }
                                            }
                                            ?>
                                            <div class="row mt-2 hotel-options-row bg-white p-2 border rounded" style="display: <?= ($place['place_type'] ?? '') == 'hotel' ? 'flex' : 'none' ?>;">
                                                <div class="col-md-2 mb-2">
                                                    <label class="fw-bold">Nights Stay</label>
                                                    <input type="number" name="places[<?= $index ?>][nights]" class="form-control form-control-sm" value="<?= htmlspecialchars($place['nights'] ?? 1) ?>" min="1">
                                                </div>
                                                <div class="col-md-10 mb-2">
                                                    <label class="text-primary fw-bold">Select Hotel Rooms</label>
                                                    
                                                    <div class="selected-rooms-container" id="selected-rooms-<?= $index ?>">
                                                        <!-- Render previously selected rooms -->
                                                        <?php foreach ($place_rooms as $rId): ?>
                                                            <?php 
                                                                $rData = array_filter($allRooms, fn($r) => $r['id'] == $rId);
                                                                $rData = array_shift($rData);
                                                                if (!$rData) continue;
                                                            ?>
                                                            <div class="selected-room-item d-flex align-items-center justify-content-between p-2 mb-1 bg-light border rounded">
                                                                <div>
                                                                    <strong><?= htmlspecialchars($rData['hotel_name'] . ' - ' . $rData['room_name']) ?></strong> <span class="text-muted">($<?= $rData['price_per_night'] ?>)</span>
                                                                    <input type="hidden" name="places[<?= $index ?>][room_ids][]" value="<?= $rId ?>">
                                                                </div>
                                                                <div class="d-flex align-items-center gap-3">
                                                                    <div class="form-check mb-0">
                                                                        <input class="form-check-input" type="radio" name="places[<?= $index ?>][default_room_id]" value="<?= $rId ?>" <?= $default_room == $rId ? 'checked' : '' ?> required>
                                                                        <label class="form-check-label small text-muted">Default</label>
                                                                    </div>
                                                                    <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="this.closest('.selected-room-item').remove()"><i class="fas fa-trash"></i></button>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                    
                                                    <div class="dropdown mt-2">
                                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                                                            <i class="fas fa-plus"></i> Add Room
                                                        </button>
                                                        <div class="dropdown-menu p-2 shadow-lg" style="width: 350px;">
                                                            <input type="text" class="form-control form-control-sm mb-2" placeholder="Search rooms..." onkeyup="filterRooms(this)">
                                                            <div class="room-options-list" style="max-height: 250px; overflow-y: auto;">
                                                                <?php foreach($allRooms as $r): ?>
                                                                    <div class="room-option p-2 border-bottom text-dark" style="cursor: pointer;" onclick="addRoomToPlace(<?= $index ?>, <?= $r['id'] ?>, '<?= htmlspecialchars(addslashes($r['hotel_name'] . ' - ' . $r['room_name'])) ?>', <?= $r['price_per_night'] ?>)">
                                                                        <strong><?= htmlspecialchars($r['hotel_name']) ?></strong><br>
                                                                        <span class="text-muted small"><?= htmlspecialchars($r['room_name']) ?> - $<?= $r['price_per_night'] ?></span>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addPlaceRow()"><i class="fas fa-map-marker-alt"></i> Add Map Location</button>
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

    let placeIndex = <?= isset($tour_places) ? count($tour_places) : 0 ?>;
    function addPlaceRow() {
        const container = document.getElementById('placesContainer');
        const html = `
            <div class="place-row border rounded p-3 mb-2 bg-light position-relative">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-2" onclick="this.closest('.place-row').remove()"></button>
                <div class="row place-inputs-row">
                    <div class="col-md-3 mb-2">
                        <label>Place Name</label>
                        <input type="text" name="places[${placeIndex}][place_name]" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label>Item Type</label>
                        <select name="places[${placeIndex}][place_type]" class="form-select form-select-sm" onchange="togglePlaceTypeFields(this)">
                            <option value="visit">Destination / Visit</option>
                            <option value="activity">Activity</option>
                            <option value="viewpoint">Viewpoint</option>
                            <option value="hotel">Hotel / Stay</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label>Dest Link (Opt)</label>
                        <select name="places[${placeIndex}][destination_id]" class="form-select form-select-sm">
                            <option value="">None</option>
                            <?php foreach($allDestinations as $dest): ?>
                                <option value="<?= $dest['id'] ?>"><?= htmlspecialchars(addslashes($dest['name'])) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2 lat-lng-col">
                        <label>Latitude (Opt)</label>
                        <input type="text" name="places[${placeIndex}][lat]" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2 mb-2 lat-lng-col">
                        <label>Longitude (Opt)</label>
                        <input type="text" name="places[${placeIndex}][lng]" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="row mt-2 hotel-options-row bg-white p-2 border rounded" style="display: none;">
                    <div class="col-md-2 mb-2">
                        <label class="fw-bold">Nights Stay</label>
                        <input type="number" name="places[${placeIndex}][nights]" class="form-control form-control-sm" value="1" min="1">
                    </div>
                    <div class="col-md-10 mb-2">
                        <label class="text-primary fw-bold">Select Hotel Rooms</label>
                        
                        <div class="selected-rooms-container" id="selected-rooms-${placeIndex}"></div>
                        
                        <div class="dropdown mt-2">
                            <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                                <i class="fas fa-plus"></i> Add Room
                            </button>
                            <div class="dropdown-menu p-2 shadow-lg" style="width: 350px;">
                                <input type="text" class="form-control form-control-sm mb-2" placeholder="Search rooms..." onkeyup="filterRooms(this)">
                                <div class="room-options-list" style="max-height: 250px; overflow-y: auto;">
                                    <?php foreach($allRooms as $r): ?>
                                        <div class="room-option p-2 border-bottom text-dark" style="cursor: pointer;" onclick="addRoomToPlace(${placeIndex}, <?= $r['id'] ?>, '<?= htmlspecialchars(addslashes($r['hotel_name'] . ' - ' . $r['room_name'])) ?>', <?= $r['price_per_night'] ?>)">
                                            <strong><?= htmlspecialchars(addslashes($r['hotel_name'])) ?></strong><br>
                                            <span class="text-muted small"><?= htmlspecialchars(addslashes($r['room_name'])) ?> - $<?= $r['price_per_night'] ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        placeIndex++;
    }

    function toggleChildPrice() {
        const checkbox = document.getElementById('childSameAsAdult');
        const childPriceInput = document.getElementById('childPriceInput');
        if(checkbox.checked) {
            childPriceInput.disabled = true;
            childPriceInput.style.backgroundColor = '#e9ecef';
        } else {
            childPriceInput.disabled = false;
            childPriceInput.style.backgroundColor = '#fff';
            childPriceInput.focus();
        }
    }

    function togglePlaceTypeFields(selectElem) {
        const row = selectElem.closest('.place-row');
        const hotelRow = row.querySelector('.hotel-options-row');
        const latLngCols = row.querySelectorAll('.lat-lng-col');
        
        if (selectElem.value === 'hotel') {
            hotelRow.style.display = 'flex';
            latLngCols.forEach(col => col.style.display = 'none');
        } else {
            hotelRow.style.display = 'none';
            latLngCols.forEach(col => col.style.display = 'block');
        }
    }

    function filterRooms(input) {
        const filter = input.value.toLowerCase();
        const options = input.closest('.dropdown-menu').querySelectorAll('.room-option');
        options.forEach(opt => {
            const text = opt.innerText.toLowerCase();
            opt.style.display = text.indexOf(filter) > -1 ? 'block' : 'none';
        });
    }

    function addRoomToPlace(placeIndex, roomId, roomName, price) {
        const container = document.getElementById('selected-rooms-' + placeIndex);
        
        // Check if already added
        if(container.querySelector(`input[value="${roomId}"]`)) {
            alert('Room already added to this place!');
            return;
        }

        const isFirst = container.children.length === 0;

        const html = `
            <div class="selected-room-item d-flex align-items-center justify-content-between p-2 mb-1 bg-light border rounded">
                <div>
                    <strong>${roomName}</strong> <span class="text-muted">($${price})</span>
                    <input type="hidden" name="places[${placeIndex}][room_ids][]" value="${roomId}">
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="radio" name="places[${placeIndex}][default_room_id]" value="${roomId}" ${isFirst ? 'checked' : ''} required>
                        <label class="form-check-label small text-muted">Default</label>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="this.closest('.selected-room-item').remove()"><i class="fas fa-trash"></i></button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }
</script>
</body>
</html>
