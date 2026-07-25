<?php
$current_page = 'admin_tours.php';
$isEdit = !empty($tour['id']);
$pageTitle = $isEdit ? 'Edit Tour' : 'Create Tour';
$tour = is_array($tour ?? null) ? $tour : [];
$tour_destination_ids = $tour_destination_ids ?? [];
$tour_places = $tour_places ?? [];
$tour_hotel_options = $tour_hotel_options ?? [];
$hotelRoomCatalog = is_array($hotelRoomCatalog ?? null) ? $hotelRoomCatalog : [];
$hotelCatalogError = (string)($hotelCatalogError ?? '');
$allRooms = [];
foreach ($hotelRoomCatalog as $catalogHotel) {
    foreach (($catalogHotel['rooms'] ?? []) as $catalogRoom) $allRooms[] = $catalogRoom;
}
$allGlobalPlaces = $allGlobalPlaces ?? [];
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
global $pdo;
$allDestinations = $pdo->query('SELECT id, name FROM destinations ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
$e = function ($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
$list = function ($value) { return is_array($value) ? $value : []; };
$sections = [
    'overview' => ['fa-compass', 'Overview'],
    'pricing' => ['fa-tags', 'Pricing'],
    'route' => ['fa-route', 'Route & Stays'],
    'content' => ['fa-clipboard-list', 'Tour Content'],
    'itinerary' => ['fa-calendar-alt', 'Itinerary'],
    'media' => ['fa-images', 'Media Library'],
    'publishing' => ['fa-globe', 'Publishing'],
];
$actionUrl = 'admin_tours.php?action=' . ($isEdit ? 'edit&id=' . (int)$tour['id'] : 'create');
$placeRooms = function ($placeId) use ($tour_hotel_options) {
    return array_values(array_filter($tour_hotel_options, function ($option) use ($placeId) { return (int)($option['tour_place_id'] ?? 0) === (int)$placeId && !empty($option['room_id']); }));
};
$roomById = function ($id) use ($allRooms, $tour_hotel_options) {
    foreach ($allRooms as $room) if ((int)$room['id'] === (int)$id) return $room;
    foreach ($tour_hotel_options as $option) {
        if ((int)($option['room_id'] ?? 0) !== (int)$id) continue;
        return [
            'id' => (int)$id,
            'hotel_name' => $option['hotel_name'] ?? 'Unavailable hotel',
            'room_name' => $option['room_name'] ?? 'Unavailable room',
            'price_per_night' => $option['price_per_night'] ?? 0,
            'currency' => $option['currency'] ?? 'USD',
            'rooms_available' => $option['rooms_available'] ?? 0,
            'is_active' => !empty($option['room_is_active']) && !empty($option['hotel_is_active']),
        ];
    }
    return null;
};
$renderRoomCatalog = function () use ($hotelRoomCatalog, $hotelCatalogError, $e) {
    ob_start();
    if ($hotelCatalogError !== ''): ?>
        <div class="room-picker-empty room-picker-error" role="alert"><?= $e($hotelCatalogError) ?></div>
    <?php elseif (!$hotelRoomCatalog): ?>
        <div class="room-picker-empty" data-room-catalog-empty>No active draft or published hotels are available.</div>
    <?php else:
        foreach ($hotelRoomCatalog as $hotel):
            $hotelId = (int)$hotel['hotel_id'];
            $location = trim((string)($hotel['city'] ?: $hotel['location_name']));
            $tier = ucfirst((string)($hotel['hotel_tier'] ?? ''));
            $status = ucfirst((string)($hotel['hotel_status'] ?? 'draft'));
            $hotelSearch = strtolower(implode(' ', [$hotel['hotel_name'], $location, $tier, $status]));
            ?>
            <section class="hotel-room-group" data-hotel-group data-hotel-search="<?= $e($hotelSearch) ?>">
                <header class="hotel-room-group__header">
                    <div>
                        <strong><?= $e($hotel['hotel_name']) ?></strong>
                        <span><?= $e(implode(' · ', array_filter([$location, $tier]))) ?></span>
                    </div>
                    <span class="room-status-badge room-status-badge--<?= $e(strtolower($hotel['hotel_status'])) ?>"><?= $e($status) ?></span>
                </header>
                <div class="hotel-room-group__rooms">
                    <?php if (empty($hotel['rooms'])): ?>
                        <div class="hotel-room-empty">
                            <span>Rooms have not been configured for this hotel.</span>
                            <a href="admin_hotels.php?action=edit&amp;id=<?= $hotelId ?>#section-rooms" target="_blank" rel="noopener">Manage rooms</a>
                        </div>
                    <?php else: foreach ($hotel['rooms'] as $room):
                        $active = !empty($room['is_active']) && (int)($room['rooms_available'] ?? 0) > 0;
                        $currency = strtoupper((string)($room['currency'] ?? 'USD'));
                        $price = number_format((float)($room['price_per_night'] ?? 0), 2);
                        $roomSearch = strtolower(implode(' ', [
                            $hotel['hotel_name'], $location, $tier, $room['room_name'],
                            $room['room_type'] ?? '', $room['tier'] ?? '', $hotel['meal_plan'] ?? ''
                        ]));
                        ?>
                        <button type="button" class="hotel-room-option<?= $active ? '' : ' is-unavailable' ?>"
                            data-room-option data-room-search-text="<?= $e($roomSearch) ?>"
                            <?php if ($active): ?>
                                data-add-room-option
                                data-room-id="<?= (int)$room['id'] ?>"
                                data-room-name="<?= $e($hotel['hotel_name'] . ' - ' . $room['room_name']) ?>"
                                data-room-price="<?= $e($price) ?>"
                                data-room-currency="<?= $e($currency) ?>"
                                aria-pressed="false"
                            <?php else: ?>disabled aria-disabled="true"<?php endif; ?>>
                            <span><strong><?= $e($room['room_name']) ?></strong><small><?= $e($room['room_type'] ?: ucfirst($room['tier'] ?? 'Room')) ?></small></span>
                            <span class="hotel-room-option__price"><?= $e($currency . ' ' . $price) ?><?= $active ? '' : ' · Unavailable' ?></span>
                            <?php if ($active): ?><span class="hotel-room-option__action">Add</span><?php endif; ?>
                        </button>
                    <?php endforeach; endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
        <div class="room-picker-empty" data-room-search-empty hidden>No matching hotels or rooms.</div>
    <?php endif;
    return ob_get_clean();
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle) ?> - Vandila Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=<?= filemtime(__DIR__ . '/../../assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="assets/css/admin-form-modern.css?v=<?= filemtime(__DIR__ . '/../../assets/css/admin-form-modern.css') ?>">
    <link rel="stylesheet" href="assets/css/admin-tour-editor.css?v=<?= filemtime(__DIR__ . '/../../assets/css/admin-tour-editor.css') ?>">
</head>
<body class="admin-form-page tour-editor-page">
<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/admin_sidebar.php'; ?>
    <div class="main-area">
        <header class="editor-header">
            <div class="editor-header__identity">
                <button class="menu-toggle" type="button" aria-label="Open navigation"><i class="fas fa-bars"></i></button>
                <a class="back-button" href="admin_tours.php" aria-label="Back to tours"><i class="fas fa-arrow-left"></i></a>
                <div><div class="editor-eyebrow"><span class="status-dot status-dot--published"></span><?= $isEdit ? 'Tour #' . (int)$tour['id'] : 'New tour' ?></div><h1><?= $e($pageTitle) ?></h1><?php if ($isEdit): ?><p><?= $e($tour['title'] ?? '') ?></p><?php endif; ?></div>
            </div>
            <div class="editor-header__actions">
                <span class="save-state" data-tour-save-state><i class="fas fa-check-circle"></i> Ready</span>
                <?php if ($isEdit): ?><a class="btn btn-light" href="tour-details.php?id=<?= (int)$tour['id'] ?>" target="_blank" rel="noopener"><i class="far fa-eye"></i><span> Preview</span></a><?php endif; ?>
                <a class="btn btn-outline-secondary" href="admin_tours.php"><i class="fas fa-times"></i><span> Cancel</span></a>
                <button class="btn btn-primary" type="submit" form="tourEditor"><i class="fas fa-check"></i><span> <?= $isEdit ? 'Update Tour' : 'Create Tour' ?></span></button>
            </div>
        </header>

        <main class="hotel-editor tour-editor-scroll">
            <div class="editor-progress"><div><strong data-tour-progress>Checking section progress...</strong><span>Complete the required tour information before saving.</span></div><div class="progress-track"><span data-tour-progress-bar></span></div></div>
            <div class="section-select-wrap"><label for="tourMobileSection">Editor section</label><select id="tourMobileSection" class="form-select" data-tour-mobile-nav><?php foreach($sections as $key=>$section): ?><option value="<?= $key ?>"><?= $e($section[1]) ?></option><?php endforeach; ?></select></div>
            <nav class="section-tabs tour-tabs" aria-label="Tour editor sections" role="tablist">
                <?php $first=true; foreach($sections as $key=>$section): ?><button type="button" class="section-tab<?= $first?' is-active':'' ?>" data-tour-section-target="<?= $key ?>" role="tab" aria-selected="<?= $first?'true':'false' ?>"><i class="fas <?= $section[0] ?>"></i><span><?= $e($section[1]) ?></span><b class="section-state"></b></button><?php $first=false; endforeach; ?>
            </nav>

            <form id="tourEditor" action="<?= $e($actionUrl) ?>" method="POST" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token']) ?>">

                <section class="editor-section is-active" data-tour-section="overview" data-required="title,location,duration">
                    <div class="section-heading"><div><span class="section-kicker">01</span><h2>Tour Overview</h2><p>Core details shown on tour cards, search results, and the booking page.</p></div></div>
                    <div class="form-card form-grid">
                        <div class="field"><label for="tourTitle">Tour title <em>Required</em></label><input id="tourTitle" class="form-control" name="title" value="<?= $e($tour['title'] ?? '') ?>" required maxlength="255"></div>
                        <div class="field"><label for="tourSubtitle">Subtitle</label><input id="tourSubtitle" class="form-control" name="subtitle" value="<?= $e($tour['subtitle'] ?? '') ?>" maxlength="255"></div>
                        <div class="field"><label for="tourLocation">Main destination <em>Required</em></label><input id="tourLocation" class="form-control" name="location" value="<?= $e($tour['location'] ?? '') ?>" required></div>
                        <div class="field"><label for="tourCategory">Category <a href="admin_tour_categories.php" class="field-manage-link"><i class="fas fa-cog"></i> Manage</a></label><select id="tourCategory" class="form-select" name="category_id"><option value="">Select category</option><?php foreach (($tourCategories ?? []) as $category): ?><option value="<?= (int)$category['id'] ?>" <?= (int)($tour['category_id'] ?? 0) === (int)$category['id'] ? 'selected' : '' ?> <?= empty($category['is_active']) ? 'class="text-muted"' : '' ?>><?= $e($category['name']) ?><?= empty($category['is_active']) ? ' (hidden)' : '' ?></option><?php endforeach; ?></select><small>Categories and website filter icons are managed centrally.</small></div>
                        <div class="field"><label for="tourDuration">Duration <em>Required</em></label>
                            <input id="tourDuration" class="form-control" name="duration" value="<?= $e($tour['duration'] ?? '') ?>" required placeholder="5 Days / 4 Nights" list="durationOptions" autocomplete="off">
                            <datalist id="durationOptions">
                                <option value="1 Day"></option>
                                <option value="2 Days / 1 Night"></option>
                                <option value="3 Days / 2 Nights"></option>
                                <option value="4 Days / 3 Nights"></option>
                                <option value="5 Days / 4 Nights"></option>
                                <option value="6 Days / 5 Nights"></option>
                                <option value="7 Days / 6 Nights"></option>
                                <option value="8 Days / 7 Nights"></option>
                                <option value="9 Days / 8 Nights"></option>
                                <option value="10 Days / 9 Nights"></option>
                            </datalist>
                        </div>
                        <div class="field"><label for="tourPickup">Default pickup location</label><input id="tourPickup" class="form-control" name="default_pickup_location" value="<?= $e($tour['default_pickup_location'] ?? '') ?>" placeholder="Hotel lobby or airport"></div>
                        <div class="field field--wide"><label for="tourOverview">Overview description</label><textarea id="tourOverview" class="form-control" name="overview" rows="7" maxlength="3000" data-tour-counter><?= $e($tour['overview'] ?? '') ?></textarea><div class="field-meta"><small>Explain the experience and what makes it special.</small><span data-tour-count>0 / 3000</span></div></div>
                    </div>
                </section>

                <section class="editor-section" data-tour-section="pricing" data-required="price">
                    <div class="section-heading"><div><span class="section-kicker">02</span><h2>Pricing</h2><p>Set the base prices, group guidance, and promotional labels.</p></div></div>
                    <div class="form-card form-grid">
                        <div class="field"><label for="adultPrice">Adult price (LKR) <em>Required</em></label><div class="input-prefix"><span>Amount</span><input id="adultPrice" class="form-control" type="number" min="0" step="0.01" name="price" value="<?= $e($tour['price'] ?? '') ?>" required></div></div>
                        <div class="field"><label for="childPrice">Child price (LKR)</label><div class="input-prefix"><span>Amount</span><input id="childPrice" class="form-control" type="number" min="0" step="0.01" name="child_price" value="<?= $e($tour['child_price'] ?? '') ?>"></div></div>
                        <label class="toggle-field field--wide"><input id="childSameAsAdult" type="checkbox" name="child_price_same_as_adult" value="1" <?= !empty($tour['child_price_same_as_adult'])?'checked':'' ?>><span></span> Child price is the same as adult price</label>
                        <div class="field"><label for="groupSize">Group size</label><input id="groupSize" class="form-control" name="group_size" value="<?= $e($tour['group_size'] ?? '') ?>" placeholder="2 - 15 people"></div>
                        <div class="field"><label for="specialOffer">Special offer banner</label><input id="specialOffer" class="form-control" name="special_offer" value="<?= $e($tour['special_offer'] ?? '') ?>" placeholder="10% OFF or Free consultation"></div>
                        <div class="field field--wide"><label>Fixed departure dates <span>Optional</span></label><div class="tour-date-list" data-date-list><?php foreach(($list($tour['fixed_dates'] ?? []) ?: ['']) as $date): ?><div class="inline-repeat"><input class="form-control" type="date" name="fixed_dates[]" value="<?= $e($date) ?>"><button type="button" data-remove-item aria-label="Remove date"><i class="far fa-trash-alt"></i></button></div><?php endforeach; ?></div><button class="btn btn-light mt-2" type="button" data-add-date><i class="fas fa-plus"></i> Add departure date</button><small>If empty, guests can choose any available date.</small></div>
                    </div>
                </section>

                <section class="editor-section" data-tour-section="route">
                    <div class="section-heading"><div><span class="section-kicker">03</span><h2>Route & Stays</h2><p>Build the journey in order and attach hotel room choices to overnight stops.</p></div><button class="btn btn-primary" type="button" data-add-place><i class="fas fa-plus"></i> Add route stop</button></div>
                    <div class="form-card"><div class="field"><label>Linked destinations</label><div class="destination-grid"><?php foreach($allDestinations as $dest): ?><label class="check-card"><input type="checkbox" name="destination_ids[]" value="<?= (int)$dest['id'] ?>" <?= in_array($dest['id'],$tour_destination_ids)?'checked':'' ?>><span><i class="fas fa-map-marker-alt"></i><?= $e($dest['name']) ?></span></label><?php endforeach; ?></div></div></div>
                    <div class="route-list" data-route-list>
                        <?php foreach($tour_places as $index=>$place): $type=!empty($place['place_id'])?'global':(($place['place_type']??'')==='hotel'?'hotel':'custom'); $selected=$placeRooms($place['id']); ?>
                            <article class="route-card" data-route-card>
                                <div class="route-order"><i class="fas fa-grip-vertical"></i><b><?= $index+1 ?></b></div>
                                <div class="route-card__body"><div class="route-card__head"><div><h3 data-route-title><?= $e($place['place_name'] ?: ($type==='global'?'Global place':'Route stop')) ?></h3><span><?= $type==='hotel'?'Overnight stay':($type==='global'?'Linked place':'Custom stop') ?></span></div><div class="card-actions"><button type="button" data-route-up aria-label="Move up"><i class="fas fa-arrow-up"></i></button><button type="button" data-route-duplicate aria-label="Duplicate"><i class="far fa-copy"></i></button><button type="button" data-route-remove aria-label="Delete"><i class="far fa-trash-alt"></i></button></div></div>
                                    <div class="form-grid route-fields"><div class="field"><label>Stop type</label><select class="form-select" name="places[<?= $index ?>][place_type]" data-place-type><option value="global" <?= $type==='global'?'selected':'' ?>>Global place</option><option value="hotel" <?= $type==='hotel'?'selected':'' ?>>Hotel / stay</option><option value="custom" <?= $type==='custom'?'selected':'' ?>>Custom stop</option></select></div><div class="field" data-global-field><label>Select place</label><select class="form-select" name="places[<?= $index ?>][place_id]"><option value="">Choose place</option><?php foreach($allGlobalPlaces as $gp): ?><option value="<?= (int)$gp['id'] ?>" <?= (int)($place['place_id']??0)===(int)$gp['id']?'selected':'' ?>><?= $e($gp['name']) ?> (<?= $e(ucfirst($gp['type'])) ?>)</option><?php endforeach; ?></select></div><div class="field" data-custom-field><label>Place name</label><input class="form-control" name="places[<?= $index ?>][place_name]" value="<?= $e($place['place_name']??'') ?>"></div><div class="field" data-coordinate-field><label>Latitude</label><input class="form-control" type="number" step="0.00000001" name="places[<?= $index ?>][lat]" value="<?= $e($place['latitude']??'') ?>"></div><div class="field" data-coordinate-field><label>Longitude</label><input class="form-control" type="number" step="0.00000001" name="places[<?= $index ?>][lng]" value="<?= $e($place['longitude']??'') ?>"></div></div>
                                    <input type="hidden" name="places[<?= $index ?>][id]" value="<?= (int)$place['id'] ?>">
                                    <div class="stay-editor" data-stay-editor>
                                        <div class="field"><label>Nights</label><input class="form-control" type="number" min="0" name="places[<?= $index ?>][nights]" value="<?= (int)($place['nights']??1) ?>"></div>
                                        <div class="room-picker">
                                            <div class="builder-heading"><div><h4>Hotel room choices</h4><p>Select one or more rooms and mark the default.</p></div><button type="button" class="btn btn-outline-primary" data-toggle-room-picker><i class="fas fa-plus"></i> Add room</button></div>
                                            <div class="selected-route-rooms" data-selected-rooms>
                                                <?php foreach($selected as $option): $room=$roomById($option['room_id']); if(!$room)continue; $roomAvailable=!empty($room['is_active']) && (int)($room['rooms_available']??1)>0; $currency=strtoupper((string)($room['currency']??'USD')); ?>
                                                    <div class="selected-route-room<?= $roomAvailable?'':' is-unavailable' ?>">
                                                        <div><strong><?= $e($room['hotel_name'].' - '.$room['room_name']) ?></strong><span><?= $e($currency . ' ' . number_format((float)$room['price_per_night'], 2)) ?><?= $roomAvailable?'':' · Unavailable' ?></span><input type="hidden" name="places[<?= $index ?>][room_ids][]" value="<?= (int)$room['id'] ?>"></div>
                                                        <label><input type="radio" name="places[<?= $index ?>][default_room_id]" value="<?= (int)$room['id'] ?>" <?= !empty($option['is_default'])?'checked':'' ?>> Default</label>
                                                        <button type="button" data-remove-room aria-label="Remove room"><i class="far fa-trash-alt"></i></button>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <div class="room-picker-panel" data-room-picker-panel hidden>
                                                <label class="room-picker-search-label">Search hotels and rooms<input class="form-control" type="search" placeholder="Hotel, room, location or tier" autocomplete="off" data-room-search></label>
                                                <div class="room-picker-results" data-room-picker-results><?= $renderRoomCatalog() ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <div class="empty-state<?= $tour_places?' d-none':'' ?>" data-route-empty><i class="fas fa-route"></i><h3>No route stops yet</h3><p>Add destinations, activities, or overnight stays in journey order.</p><button class="btn btn-primary" type="button" data-add-place>Add first stop</button></div>
                </section>

                <section class="editor-section" data-tour-section="content">
                    <div class="section-heading"><div><span class="section-kicker">04</span><h2>Tour Content</h2><p>Organize the benefits, inclusions, exclusions, and important information.</p></div></div>
                    <div class="content-builders">
                        <?php foreach(['highlights'=>['Highlights','A memorable tour highlight'],'inclusions'=>['Inclusions','What the price includes'],'exclusions'=>['Exclusions','What guests pay separately'],'important_info'=>['Important information','Essential guest guidance']] as $name=>$config): ?>
                            <div class="builder-block tour-list-builder" data-list-builder data-list-name="<?= $name ?>[]"><div class="builder-heading"><div><h3><?= $config[0] ?></h3><p><?= $config[1] ?></p></div><button class="btn btn-outline-primary" type="button" data-add-list-item><i class="fas fa-plus"></i> Add</button></div><div class="compact-list" data-list-items><?php foreach(($list($tour[$name]??[]) ?: ['']) as $item): ?><div class="inline-repeat"><i class="fas fa-grip-vertical"></i><input class="form-control" name="<?= $name ?>[]" value="<?= $e($item) ?>"><button type="button" data-remove-item><i class="far fa-trash-alt"></i></button></div><?php endforeach; ?></div></div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="editor-section" data-tour-section="itinerary">
                    <div class="section-heading"><div><span class="section-kicker">05</span><h2>Daily Itinerary</h2><p>Build an easy-to-scan day-by-day plan.</p></div><button class="btn btn-primary" type="button" data-add-day><i class="fas fa-plus"></i> Add day</button></div>
                    <div class="itinerary-list" data-itinerary-list><?php foreach(($list($tour['itinerary']??[]) ?: [['title'=>'','description'=>'']]) as $index=>$day): ?><article class="itinerary-card is-open" data-day-card><header data-day-toggle tabindex="0" role="button"><span>Day <b data-day-number><?= $index+1 ?></b></span><strong data-day-title><?= $e($day['title']?:'Untitled day') ?></strong><i class="fas fa-chevron-down"></i></header><div class="itinerary-card__body"><div class="card-actions"><button type="button" data-day-up><i class="fas fa-arrow-up"></i></button><button type="button" data-day-duplicate><i class="far fa-copy"></i></button><button type="button" data-day-remove><i class="far fa-trash-alt"></i></button></div><div class="field"><label>Day title</label><input class="form-control" name="itinerary_title[]" value="<?= $e($day['title']??'') ?>" placeholder="Arrival and first experience"></div><div class="field"><label>Description</label><textarea class="form-control" name="itinerary_desc[]" rows="5"><?= $e($day['description']??'') ?></textarea></div></div></article><?php endforeach; ?></div>
                </section>

                <section class="editor-section" data-tour-section="media">
                    <div class="section-heading"><div><span class="section-kicker">06</span><h2>Media Library</h2><p>Upload a cover and gallery images for this tour.</p></div></div>
                    <div class="media-layout"><div class="form-card"><h3>Tour cover</h3><p class="card-intro">Recommended size: 1600 x 1000 px.</p><input type="hidden" name="cover_image_url" value="<?= $e($tour['cover_image']??'') ?>" data-tour-cover-path><input type="hidden" name="remove_cover" value="0" data-remove-cover-value><?php if(!empty($tour['cover_image'])): ?><div class="cover-preview" data-tour-cover-preview><img src="<?= $e($tour['cover_image']) ?>" alt="Current tour cover"><span>Current cover</span><button type="button" data-remove-tour-cover><i class="far fa-trash-alt"></i> Remove</button></div><?php endif; ?><label class="upload-zone"><i class="fas fa-cloud-upload-alt"></i><strong>Drop a cover image or click to browse</strong><span>JPG, PNG, WEBP - maximum 8 MB</span><input type="file" name="cover_image_file" accept="image/jpeg,image/png,image/webp" data-tour-image></label></div><div class="form-card"><h3>Tour gallery</h3><p class="card-intro">Upload several images and reorder existing photos.</p><label class="upload-zone upload-zone--compact"><i class="fas fa-images"></i><strong>Add gallery images</strong><span>Select multiple files</span><input type="file" name="gallery_files[]" accept="image/jpeg,image/png,image/webp" multiple data-tour-image></label><div class="gallery-grid" data-tour-gallery><?php foreach($list($tour['gallery_images']??[]) as $image): ?><article class="gallery-item"><input type="hidden" name="existing_gallery_images[]" value="<?= $e($image) ?>"><img src="<?= $e($image) ?>" alt="Tour gallery image"><div class="gallery-item__body"><span class="image-state">Existing</span></div><div class="gallery-actions"><button type="button" data-gallery-up><i class="fas fa-arrow-left"></i></button><button type="button" data-remove-gallery><i class="far fa-trash-alt"></i></button></div></article><?php endforeach; ?></div></div></div>
                </section>

                <section class="editor-section" data-tour-section="publishing">
                    <div class="section-heading"><div><span class="section-kicker">07</span><h2>Publishing</h2><p>Choose where the tour appears and how it is promoted.</p></div></div>
                    <div class="form-card"><div class="publishing-options"><label class="feature-toggle"><input type="checkbox" name="is_popular" value="1" <?= !empty($tour['is_popular'])?'checked':'' ?>><span><i class="far fa-heart"></i><strong>Popular tour</strong><small>Feature this tour in popular selections.</small></span></label><label class="feature-toggle"><input type="checkbox" name="is_best_seller" value="1" <?= !empty($tour['is_best_seller'])?'checked':'' ?>><span><i class="fas fa-award"></i><strong>Best seller</strong><small>Display the best-seller badge.</small></span></label></div></div>
                    <div class="save-review-card"><div><i class="fas fa-check-circle"></i><h3>Ready to save?</h3><p>Review each section, then update the tour. All routes, rooms, dates, and media will be saved together.</p></div><button class="btn btn-primary btn-lg" type="submit"><i class="fas fa-save"></i> <?= $isEdit?'Update Tour':'Create Tour' ?></button></div>
                </section>
            </form>
        </main>
    </div>
</div>

<template id="routeCardTemplate">
    <article class="route-card" data-route-card>
        <div class="route-order"><i class="fas fa-grip-vertical"></i><b>1</b></div>
        <div class="route-card__body">
            <div class="route-card__head"><div><h3 data-route-title>New route stop</h3><span>Linked place</span></div><div class="card-actions"><button type="button" data-route-up aria-label="Move up"><i class="fas fa-arrow-up"></i></button><button type="button" data-route-duplicate aria-label="Duplicate"><i class="far fa-copy"></i></button><button type="button" data-route-remove aria-label="Delete"><i class="far fa-trash-alt"></i></button></div></div>
            <input type="hidden" name="places[__INDEX__][id]" value="">
            <div class="form-grid route-fields">
                <div class="field"><label>Stop type</label><select class="form-select" name="places[__INDEX__][place_type]" data-place-type><option value="global">Global place</option><option value="hotel">Hotel / stay</option><option value="custom">Custom stop</option></select></div>
                <div class="field" data-global-field><label>Select place</label><select class="form-select" name="places[__INDEX__][place_id]"><option value="">Choose place</option><?php foreach($allGlobalPlaces as $gp): ?><option value="<?= (int)$gp['id'] ?>"><?= $e($gp['name']) ?> (<?= $e(ucfirst($gp['type'])) ?>)</option><?php endforeach; ?></select></div>
                <div class="field" data-custom-field><label>Place name</label><input class="form-control" name="places[__INDEX__][place_name]"></div>
                <div class="field" data-coordinate-field><label>Latitude</label><input class="form-control" type="number" step="0.00000001" name="places[__INDEX__][lat]"></div>
                <div class="field" data-coordinate-field><label>Longitude</label><input class="form-control" type="number" step="0.00000001" name="places[__INDEX__][lng]"></div>
            </div>
            <div class="stay-editor" data-stay-editor>
                <div class="field"><label>Nights</label><input class="form-control" type="number" min="0" name="places[__INDEX__][nights]" value="1"></div>
                <div class="room-picker">
                    <div class="builder-heading"><div><h4>Hotel room choices</h4><p>Select one or more rooms and mark the default.</p></div><button type="button" class="btn btn-outline-primary" data-toggle-room-picker><i class="fas fa-plus"></i> Add room</button></div>
                    <div class="selected-route-rooms" data-selected-rooms></div>
                    <div class="room-picker-panel" data-room-picker-panel hidden>
                        <label class="room-picker-search-label">Search hotels and rooms<input class="form-control" type="search" placeholder="Hotel, room, location or tier" autocomplete="off" data-room-search></label>
                        <div class="room-picker-results" data-room-picker-results><?= $renderRoomCatalog() ?></div>
                    </div>
                </div>
            </div>
        </div>
    </article>
</template>
<template id="dayTemplate"><article class="itinerary-card is-open" data-day-card><header data-day-toggle tabindex="0" role="button"><span>Day <b data-day-number>1</b></span><strong data-day-title>Untitled day</strong><i class="fas fa-chevron-down"></i></header><div class="itinerary-card__body"><div class="card-actions"><button type="button" data-day-up><i class="fas fa-arrow-up"></i></button><button type="button" data-day-duplicate><i class="far fa-copy"></i></button><button type="button" data-day-remove><i class="far fa-trash-alt"></i></button></div><div class="field"><label>Day title</label><input class="form-control" name="itinerary_title[]"></div><div class="field"><label>Description</label><textarea class="form-control" name="itinerary_desc[]" rows="5"></textarea></div></div></article></template>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/admin-tour-editor.js?v=<?= filemtime(__DIR__ . '/../../assets/js/admin-tour-editor.js') ?>"></script>
</body>
</html>
