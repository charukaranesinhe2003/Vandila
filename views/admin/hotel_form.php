<?php
$current_page = 'admin_hotels.php';
$adminName = $_SESSION['user_name'] ?? 'Administrator';
$isEdit = isset($hotel) && $hotel;
$pageTitle = $isEdit ? 'Edit Hotel' : 'Create Hotel';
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
        .dashboard-content { padding: 20px; }
        .topbar { display: flex; align-items: center; justify-content: space-between; padding: 0 30px; height: 70px; background: white; border-bottom: 1px solid var(--border-color); }
        .breadcrumb { margin-bottom: 0; background: transparent; padding: 0; }
        a { text-decoration: none; }
        @media (max-width: 768px) {
            .topbar { padding: 0 15px; }
            .user-info, .breadcrumb { display: none !important; }
            .dashboard-content { padding: 15px; }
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
                    <i class="fas fa-home"></i>&nbsp; <a href="admin_hotels.php" style="color:inherit">Admin Dashboard</a> / <span><?= $pageTitle ?></span>
                </div>
            </div>
        </header>
        <main class="dashboard-content">
            <div class="content-wrapper">
                <h2 class="mb-4 fs-3" style="font-weight:600; color:var(--text-dark);"><?= $pageTitle ?></h2>
                <form action="admin_hotels.php?action=<?= $isEdit ? 'edit&id='.$hotel['id'] : 'create' ?>" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card mb-4">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($hotel['name'] ?? '') ?>" required>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label>Tier</label>
                                            <select name="tier" class="form-select">
                                                <option value="premium" <?= ($hotel['tier']??'')=='premium'?'selected':'' ?>>Premium</option>
                                                <option value="gold" <?= ($hotel['tier']??'gold')=='gold'?'selected':'' ?>>Gold</option>
                                                <option value="silver" <?= ($hotel['tier']??'')=='silver'?'selected':'' ?>>Silver</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>Type</label>
                                            <select name="type" class="form-select">
                                                <option value="hotel" <?= ($hotel['type']??'hotel')=='hotel'?'selected':'' ?>>Hotel</option>
                                                <option value="villa" <?= ($hotel['type']??'')=='villa'?'selected':'' ?>>Villa</option>
                                                <option value="lodge" <?= ($hotel['type']??'')=='lodge'?'selected':'' ?>>Lodge</option>
                                                <option value="restaurant" <?= ($hotel['type']??'')=='restaurant'?'selected':'' ?>>Restaurant</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label>Location Name</label>
                                        <input type="text" name="location_name" class="form-control" value="<?= htmlspecialchars($hotel['location_name'] ?? '') ?>">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3"><label>Latitude</label><input type="text" name="latitude" class="form-control" value="<?= htmlspecialchars($hotel['latitude'] ?? '') ?>"></div>
                                        <div class="col-md-6 mb-3"><label>Longitude</label><input type="text" name="longitude" class="form-control" value="<?= htmlspecialchars($hotel['longitude'] ?? '') ?>"></div>
                                    </div>
                                    <div class="mb-3"><label>Short Description</label><textarea name="short_description" class="form-control" rows="2"><?= htmlspecialchars($hotel['short_description'] ?? '') ?></textarea></div>
                                    <div class="mb-3"><label>Full Description</label><textarea name="full_description" class="form-control" rows="4"><?= htmlspecialchars($hotel['full_description'] ?? '') ?></textarea></div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_active" id="isActive" <?= (!isset($hotel) || $hotel['is_active']) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="isActive">Is Active</label>
                                        </div>
                                    </div>
                            </div>
                            
                            <!-- Rooms Section -->
                            <div class="card mb-4">
                                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Manage Rooms</h5>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="addRoomBtn"><i class="fas fa-plus"></i> Add Room</button>
                                </div>
                                <div class="card-body" id="roomsContainer">
                                    <?php if (isset($hotel_rooms) && is_array($hotel_rooms)): ?>
                                        <?php foreach ($hotel_rooms as $index => $room): ?>
                                            <div class="room-row border rounded p-3 mb-3 position-relative">
                                                <button type="button" class="btn-close position-absolute top-0 end-0 m-2 remove-room" aria-label="Close"></button>
                                                <div class="row">
                                                    <div class="col-md-4 mb-2">
                                                        <label>Room Name</label>
                                                        <input type="text" name="rooms[<?= $index ?>][room_name]" class="form-control form-control-sm" value="<?= htmlspecialchars($room['room_name']) ?>" required>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <label>Room Type</label>
                                                        <input type="text" name="rooms[<?= $index ?>][room_type]" class="form-control form-control-sm" value="<?= htmlspecialchars($room['room_type']??'') ?>">
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <label>Tier</label>
                                                        <select name="rooms[<?= $index ?>][tier]" class="form-select form-select-sm">
                                                            <option value="premium" <?= ($room['tier']??'')=='premium'?'selected':'' ?>>Premium</option>
                                                            <option value="gold" <?= ($room['tier']??'')=='gold'?'selected':'' ?>>Gold</option>
                                                            <option value="silver" <?= ($room['tier']??'')=='silver'?'selected':'' ?>>Silver</option>
                                                            <option value="standard" <?= ($room['tier']??'standard')=='standard'?'selected':'' ?>>Standard</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4 mb-2"><label>Adults</label><input type="number" name="rooms[<?= $index ?>][capacity_adults]" class="form-control form-control-sm" value="<?= $room['capacity_adults']??2 ?>"></div>
                                                    <div class="col-md-4 mb-2"><label>Children</label><input type="number" name="rooms[<?= $index ?>][capacity_children]" class="form-control form-control-sm" value="<?= $room['capacity_children']??0 ?>"></div>
                                                    <div class="col-md-4 mb-2"><label>Price / Night</label><input type="number" step="0.01" name="rooms[<?= $index ?>][price_per_night]" class="form-control form-control-sm" value="<?= $room['price_per_night']??0.0 ?>"></div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12"><label>Short Description</label><input type="text" name="rooms[<?= $index ?>][short_description]" class="form-control form-control-sm" value="<?= htmlspecialchars($room['short_description']??'') ?>"></div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="card-title">Images</h5>
                                    <div class="mb-3">
                                        <label>Main Image</label>
                                        <input type="file" name="main_image_file" class="form-control" accept="image/*">
                                        <?php if (!empty($hotel['main_image'])): ?>
                                            <input type="hidden" name="existing_main_image" value="<?= htmlspecialchars($hotel['main_image']) ?>">
                                            <img src="<?= htmlspecialchars($hotel['main_image']) ?>" class="img-thumbnail mt-2" style="max-height:150px;">
                                        <?php endif; ?>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Save Hotel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>

<template id="roomTemplate">
    <div class="room-row border rounded p-3 mb-3 position-relative">
        <button type="button" class="btn-close position-absolute top-0 end-0 m-2 remove-room" aria-label="Close"></button>
        <div class="row">
            <div class="col-md-4 mb-2">
                <label>Room Name</label>
                <input type="text" name="rooms[{INDEX}][room_name]" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-4 mb-2">
                <label>Room Type</label>
                <input type="text" name="rooms[{INDEX}][room_type]" class="form-control form-control-sm">
            </div>
            <div class="col-md-4 mb-2">
                <label>Tier</label>
                <select name="rooms[{INDEX}][tier]" class="form-select form-select-sm">
                    <option value="premium">Premium</option>
                    <option value="gold">Gold</option>
                    <option value="silver">Silver</option>
                    <option value="standard" selected>Standard</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-2"><label>Adults</label><input type="number" name="rooms[{INDEX}][capacity_adults]" class="form-control form-control-sm" value="2"></div>
            <div class="col-md-4 mb-2"><label>Children</label><input type="number" name="rooms[{INDEX}][capacity_children]" class="form-control form-control-sm" value="0"></div>
            <div class="col-md-4 mb-2"><label>Price / Night</label><input type="number" step="0.01" name="rooms[{INDEX}][price_per_night]" class="form-control form-control-sm" value="0"></div>
        </div>
        <div class="row">
            <div class="col-12"><label>Short Description</label><input type="text" name="rooms[{INDEX}][short_description]" class="form-control form-control-sm"></div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let roomIndex = <?= isset($hotel_rooms) ? count($hotel_rooms) : 0 ?>;
    const addRoomBtn = document.getElementById('addRoomBtn');
    const roomsContainer = document.getElementById('roomsContainer');
    const roomTemplate = document.getElementById('roomTemplate').innerHTML;

    if(addRoomBtn) {
        addRoomBtn.addEventListener('click', () => {
            const html = roomTemplate.replace(/{INDEX}/g, roomIndex++);
            roomsContainer.insertAdjacentHTML('beforeend', html);
        });
    }

    if(roomsContainer) {
        roomsContainer.addEventListener('click', (e) => {
            if(e.target.classList.contains('remove-room')) {
                e.target.closest('.room-row').remove();
            }
        });
    }
});
</script>
</body>
</html>
