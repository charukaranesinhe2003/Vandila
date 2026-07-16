<?php
$current_page = 'admin_places.php';
$isEdit = !empty($place['id']);
$place = is_array($place ?? null) ? $place : [];
$galleries = json_decode($place['gallery_images'] ?? '[]', true);
$activities = json_decode($place['activities'] ?? '[]', true);
if (!is_array($galleries)) $galleries = [];
if (!is_array($activities)) $activities = [];
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
$e = function ($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
$types = ['visit'=>'Destination / Visit','activity'=>'Activity','viewpoint'=>'Viewpoint','temple'=>'Temple','beach'=>'Beach','wildlife'=>'Wildlife','cultural'=>'Cultural','food'=>'Food','other'=>'Other'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit?'Edit Place':'Add Place' ?> - Vandila Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=<?= filemtime(__DIR__ . '/../../assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="assets/css/admin-form-modern.css?v=<?= filemtime(__DIR__ . '/../../assets/css/admin-form-modern.css') ?>">
    <link rel="stylesheet" href="assets/css/admin-place-editor.css?v=<?= filemtime(__DIR__ . '/../../assets/css/admin-place-editor.css') ?>">
</head>
<body class="admin-form-page place-editor-page">
<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/admin_sidebar.php'; ?>
    <div class="main-area">
        <header class="editor-header">
            <div class="editor-header__identity">
                <button class="menu-toggle" type="button" aria-label="Open navigation"><i class="fas fa-bars"></i></button>
                <a class="back-button" href="admin_places.php" aria-label="Back to places"><i class="fas fa-arrow-left"></i></a>
                <div><div class="editor-eyebrow"><span class="status-dot <?= !isset($place['is_active'])||$place['is_active']?'status-dot--published':'' ?>"></span><?= !isset($place['is_active'])||$place['is_active']?'Active':'Hidden' ?></div><h1><?= $isEdit?'Edit Place':'Add Place' ?></h1><?php if($isEdit): ?><p><?= $e($place['name']) ?></p><?php endif; ?></div>
            </div>
            <div class="editor-header__actions">
                <span class="save-state" data-place-save-state><i class="fas fa-check-circle"></i> Ready</span>
                <a class="btn btn-outline-secondary" href="admin_places.php"><i class="fas fa-times"></i><span> Cancel</span></a>
                <button class="btn btn-primary" type="submit" form="placeEditor"><i class="fas fa-save"></i><span> <?= $isEdit?'Update Place':'Save Place' ?></span></button>
            </div>
        </header>

        <main class="hotel-editor place-editor-scroll">
            <form id="placeEditor" class="place-editor-shell" action="admin_places.php?action=save" method="POST" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token']) ?>">
                <?php if($isEdit): ?><input type="hidden" name="id" value="<?= (int)$place['id'] ?>"><?php endif; ?>

                <div class="place-intro"><div><span>Places & Activities</span><h2><?= $isEdit?'Update place information':'Create a new place' ?></h2><p>Keep the essential details, map position, description, and images together on one simple page.</p></div><div class="place-completion"><i class="fas fa-check-circle"></i><strong data-place-completion>Checking details...</strong></div></div>

                <section class="form-card place-card">
                    <div class="simple-card-heading"><span><i class="fas fa-map-marker-alt"></i></span><div><h3>Place details</h3><p>Name, category, destination, and exact map location.</p></div></div>
                    <div class="form-grid">
                        <div class="field field--wide"><label for="placeName">Place name <em>Required</em></label><input id="placeName" class="form-control" name="name" value="<?= $e($place['name']??'') ?>" required maxlength="255"></div>
                        <div class="field"><label for="placeType">Place type</label><select id="placeType" class="form-select" name="type"><?php foreach($types as $value=>$label): ?><option value="<?= $value ?>" <?= ($place['type']??'visit')===$value?'selected':'' ?>><?= $label ?></option><?php endforeach; ?></select></div>
                        <div class="field"><label for="destinationId">Linked destination <span>Optional</span></label><select id="destinationId" class="form-select" name="destination_id"><option value="">No linked destination</option><?php foreach($allDestinations as $destination): ?><option value="<?= (int)$destination['id'] ?>" <?= (int)($place['destination_id']??0)===(int)$destination['id']?'selected':'' ?>><?= $e($destination['name']) ?></option><?php endforeach; ?></select></div>
                        <div class="field"><label for="estimatedDuration">Estimated duration</label><input id="estimatedDuration" class="form-control" name="estimated_duration" value="<?= $e($place['estimated_duration']??'') ?>" placeholder="2 hours"></div>
                        <div class="field"><label for="placeLabel">Map popup label</label><input id="placeLabel" class="form-control" name="place_label" value="<?= $e($place['place_label']??'') ?>" placeholder="City Tour"></div>
                        <div class="field field--wide"><label for="highlightLabel">Highlight label</label><input id="highlightLabel" class="form-control" name="highlight_label" value="<?= $e($place['highlight_label']??'') ?>" placeholder="Commercial Capital"></div>
                        <div class="map-preview place-map-preview" data-place-map-preview><div id="placePreviewMap"></div><div><i class="fas fa-map-marker-alt"></i><strong data-place-map-label><?= $e($place['name']??'No location selected') ?></strong><span data-place-coordinates><?= !empty($place['latitude'])&&!empty($place['longitude'])?$e($place['latitude'].', '.$place['longitude']):'Choose a point on the map' ?></span><button class="btn btn-outline-primary" type="button" data-open-place-map><i class="fas fa-map-marked-alt"></i> Choose on map</button></div></div>
                        <details class="advanced-fields field--wide"><summary>Advanced coordinates</summary><div class="form-grid"><div class="field"><label for="placeLatitude">Latitude</label><input id="placeLatitude" class="form-control" type="number" min="-90" max="90" step="0.00000001" name="latitude" value="<?= $e($place['latitude']??'') ?>"></div><div class="field"><label for="placeLongitude">Longitude</label><input id="placeLongitude" class="form-control" type="number" min="-180" max="180" step="0.00000001" name="longitude" value="<?= $e($place['longitude']??'') ?>"></div></div></details>
                    </div>
                </section>

                <section class="form-card place-card">
                    <div class="simple-card-heading"><span><i class="fas fa-align-left"></i></span><div><h3>Description & activities</h3><p>Explain the place and list the experiences available there.</p></div></div>
                    <div class="field"><label for="shortDescription">Short description</label><textarea id="shortDescription" class="form-control" name="short_description" rows="3" maxlength="320" data-place-counter><?= $e($place['short_description']??'') ?></textarea><div class="field-meta"><small>Used on cards and map popups.</small><span data-place-count>0 / 320</span></div></div>
                    <div class="field"><label for="fullDescription">Full description</label><textarea id="fullDescription" class="form-control" name="full_description" rows="6" maxlength="3000"><?= $e($place['full_description']??'') ?></textarea></div>
                    <div class="field"><div class="builder-heading"><div><label>Activities and bullet points</label><p>Add only the most useful visitor experiences.</p></div><button class="btn btn-outline-primary" type="button" data-add-activity><i class="fas fa-plus"></i> Add activity</button></div><div class="compact-list" data-activity-list><?php foreach(($activities?:['']) as $activity): ?><div class="inline-repeat"><i class="fas fa-grip-vertical"></i><input class="form-control" name="activities[]" value="<?= $e($activity) ?>" placeholder="Activity or visitor experience"><button type="button" data-remove-activity aria-label="Remove activity"><i class="far fa-trash-alt"></i></button></div><?php endforeach; ?></div></div>
                </section>

                <section class="form-card place-card">
                    <div class="simple-card-heading"><span><i class="fas fa-images"></i></span><div><h3>Images & visibility</h3><p>Add one cover image, an optional gallery, and choose whether the place is visible.</p></div></div>
                    <div class="place-media-grid">
                        <div><h4>Main image</h4><input type="hidden" name="existing_main_image" value="<?= $e($place['main_image']??'') ?>" data-existing-place-cover><?php if(!empty($place['main_image'])): ?><div class="cover-preview" data-place-cover-preview><img src="<?= $e($place['main_image']) ?>" alt="Current place cover"><span>Current cover</span><button type="button" data-remove-place-cover><i class="far fa-trash-alt"></i> Remove</button></div><?php endif; ?><label class="upload-zone upload-zone--compact"><i class="fas fa-cloud-upload-alt"></i><strong><?= !empty($place['main_image'])?'Replace cover image':'Upload cover image' ?></strong><span>JPG, PNG, WEBP - maximum 8 MB</span><input type="file" name="main_image" accept="image/jpeg,image/png,image/webp" <?= $isEdit?'':'required' ?> data-place-image></label></div>
                        <div><h4>Gallery</h4><label class="upload-zone upload-zone--compact place-gallery-upload"><i class="fas fa-images"></i><strong>Add gallery images</strong><span data-gallery-selection-status>Select multiple images at once or add more later</span><input type="file" name="gallery_images[]" accept="image/jpeg,image/png,image/webp" multiple data-place-gallery-input></label><div class="gallery-grid place-gallery" data-place-gallery><?php foreach($galleries as $image): ?><article class="gallery-item" data-existing-gallery-item><input type="hidden" name="existing_gallery_images[]" value="<?= $e($image) ?>"><img src="<?= $e($image) ?>" alt="Place gallery image"><div class="gallery-actions"><span class="gallery-image-state"><i class="fas fa-check-circle"></i> Saved</span><button type="button" data-gallery-up aria-label="Move left"><i class="fas fa-arrow-left"></i></button><button type="button" data-remove-gallery aria-label="Remove image"><i class="far fa-trash-alt"></i></button></div></article><?php endforeach; ?></div></div>
                    </div>
                    <div class="visibility-row"><div><strong>Place visibility</strong><p>Inactive places are hidden from public selections.</p></div><label class="toggle-field"><input type="checkbox" name="is_active" value="1" <?= !isset($place['is_active'])||$place['is_active']?'checked':'' ?>><span></span> Active and visible</label></div>
                </section>

                <div class="place-bottom-actions"><a class="btn btn-light" href="admin_places.php">Cancel</a><button class="btn btn-primary btn-lg" type="submit"><i class="fas fa-save"></i> <?= $isEdit?'Update Place':'Save Place' ?></button></div>
            </form>
        </main>
    </div>
</div>

<div class="map-modal" id="placeMapPicker" aria-hidden="true"><div class="map-dialog" role="dialog" aria-modal="true" aria-labelledby="placeMapTitle"><header><div><h2 id="placeMapTitle">Choose place location</h2><p>Search, click the map, or drag the marker.</p></div><button type="button" data-close-place-map aria-label="Close map"><i class="fas fa-times"></i></button></header><div class="map-search"><input class="form-control" data-place-map-search placeholder="Search for a place in Sri Lanka"><button class="btn btn-outline-primary" type="button" data-place-map-search-button><i class="fas fa-search"></i> Search</button></div><div id="placeMapCanvas"></div><footer><span data-place-modal-coordinates>Choose a location</span><div><button class="btn btn-light" type="button" data-place-current-location><i class="fas fa-crosshairs"></i> Current location</button><button class="btn btn-light" type="button" data-close-place-map>Cancel</button><button class="btn btn-primary map-save-place" type="button" data-confirm-place-map><i class="fas fa-map-marker-alt"></i> Select Place</button></div></footer></div></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="assets/js/admin-place-editor.js?v=<?= filemtime(__DIR__ . '/../../assets/js/admin-place-editor.js') ?>"></script>
</body>
</html>
