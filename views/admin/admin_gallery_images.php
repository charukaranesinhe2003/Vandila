<?php
$adminName = $_SESSION['user_name'] ?? 'Administrator';
$image = $editingImage ?? [
    'id' => '',
    'story_id' => '',
    'name' => '',
    'category' => '',
    'location' => '',
    'description' => '',
    'image_path' => '',
    'aspect_ratio' => 1,
    'sort_order' => 0,
];
$isEdit = !empty($image['id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gallery Images - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    <style>
        .gallery-admin-head { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; }
        .gallery-admin-head h2 { margin: 0 0 6px; color: var(--primary-blue); }
        .gallery-admin-head p { margin: 0; color: var(--text-gray); }
        .admin-alert { margin-bottom: 18px; padding: 12px 14px; border-radius: 8px; font-weight: 600; }
        .admin-alert.success { color: #047857; background: #ecfdf5; border: 1px solid #a7f3d0; }
        .admin-alert.error { color: #b91c1c; background: #fef2f2; border: 1px solid #fecaca; }
        .image-table-wrap { background: #fff; border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; margin-bottom: 24px; }
        .image-table { width: 100%; border-collapse: collapse; }
        .image-table th { background: #f8fafc; color: var(--text-gray); text-align: left; font-size: .78rem; text-transform: uppercase; padding: 14px 16px; border-bottom: 1px solid var(--border-color); }
        .image-table td { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .image-table tr:last-child td { border-bottom: 0; }
        .gallery-thumb { width: 84px; height: 58px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color); background: #f8fafc; }
        .image-title strong { display: block; color: var(--text-dark); margin-bottom: 4px; }
        .image-title span { color: var(--text-gray); font-size: .8rem; word-break: break-all; }
        .image-actions { display: flex; justify-content: flex-end; gap: 8px; }
        .icon-action { width: 36px; height: 36px; border: 1px solid var(--border-color); border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; background: #fff; color: var(--primary-blue); text-decoration: none; cursor: pointer; }
        .icon-action.delete { color: #dc2626; }
        .image-form-panel { background: #fff; border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; }
        .image-form-head { display: flex; justify-content: space-between; gap: 16px; align-items: flex-start; border-bottom: 1px solid var(--border-color); padding-bottom: 16px; margin-bottom: 20px; }
        .image-form-head h3 { margin: 0 0 6px; color: var(--text-dark); }
        .image-form-head p { margin: 0; color: var(--text-gray); font-size: .9rem; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { display: block; margin-bottom: 6px; font-size: .85rem; font-weight: 600; color: var(--text-dark); }
        .form-group input, .form-group textarea, .form-group select { width: 100%; border: 1px solid var(--border-color); border-radius: 8px; padding: 11px 12px; font-family: 'Inter', sans-serif; color: var(--text-dark); background: #fff; }
        .form-group textarea { min-height: 110px; resize: vertical; }
        .form-help { color: var(--text-gray); font-size: .75rem; margin-top: 5px; }
        .current-preview { display: flex; gap: 14px; align-items: center; padding: 12px; border: 1px dashed var(--border-color); border-radius: 8px; background: #f8fafc; }
        .current-preview img { width: 110px; height: 72px; object-fit: cover; border-radius: 6px; }
        .gallery-image-uploader { width: 100%; }
        .gallery-dropzone { min-height: 150px; display: flex; align-items: center; justify-content: center; gap: 16px; padding: 22px; border: 1.5px dashed #c7b178; border-radius: 12px; background: #fffdf7; cursor: pointer; text-align: center; transition: border-color .2s ease, background .2s ease, box-shadow .2s ease; }
        .gallery-dropzone:hover, .gallery-dropzone.drag-over { border-color: var(--primary-gold); background: #fffaf0; box-shadow: 0 8px 24px rgba(209, 157, 64, .12); }
        .gallery-dropzone.has-files { border-color: #5eaa82; background: #f5fcf8; }
        .gallery-dropzone input[type="file"] { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
        .gallery-drop-copy { display: flex; flex-direction: column; align-items: center; gap: 5px; min-width: 0; color: var(--text-dark); }
        .gallery-drop-copy > i { margin-bottom: 5px; color: var(--primary-gold); font-size: 1.8rem; }
        .gallery-drop-copy strong { font-size: .95rem; }
        .gallery-drop-copy span { color: var(--text-gray); font-size: .82rem; line-height: 1.45; }
        .gallery-drop-copy small { color: #2563eb; font-weight: 700; }
        .gallery-preview-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 13px; margin-top: 14px; }
        .gallery-upload-preview { position: relative; overflow: hidden; border: 1px solid var(--border-color); border-radius: 11px; background: #fff; box-shadow: 0 5px 16px rgba(15, 35, 65, .05); animation: image-preview-in .22s ease-out both; }
        .gallery-upload-preview img { display: block; width: 100%; height: 120px; object-fit: cover; }
        .gallery-upload-preview footer { display: flex; align-items: center; gap: 7px; min-height: 47px; padding: 7px 8px; }
        .gallery-upload-preview footer > div { min-width: 0; flex: 1; }.gallery-upload-preview footer strong,.gallery-upload-preview footer small { display: block; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }.gallery-upload-preview footer strong { color: var(--text-dark); font-size: .7rem; }.gallery-upload-preview footer small { margin-top: 2px; color: #29805a; font-size: .64rem; font-weight: 700; }
        .gallery-upload-preview button { display: grid; width: 34px; height: 34px; flex: 0 0 34px; place-items: center; border: 1px solid #fecaca; border-radius: 8px; color: #dc2626; background: #fff; cursor: pointer; }
        .gallery-upload-summary { display: none; align-items: center; justify-content: space-between; gap: 12px; margin-top: 12px; padding: 10px 12px; border-radius: 9px; color: #176844; background: #eef9f3; font-size: .78rem; font-weight: 700; }
        .gallery-upload-summary.is-visible { display: flex; }
        .gallery-upload-summary button { border: 0; color: #9d232b; background: transparent; font-weight: 700; cursor: pointer; }
        @keyframes image-preview-in { from { opacity: 0; transform: translateY(7px) scale(.98); } to { opacity: 1; transform: none; } }
        .form-actions { display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-top: 20px; }
        .btn-primary-admin, .btn-secondary-admin { border-radius: 8px; padding: 11px 16px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: 1px solid transparent; cursor: pointer; font-family: 'Inter', sans-serif; }
        .btn-primary-admin { background: var(--primary-blue); color: #fff; }
        .btn-secondary-admin { background: #fff; color: var(--text-dark); border-color: var(--border-color); }
        @media (max-width: 900px) {
            .gallery-admin-head, .image-form-head { flex-direction: column; align-items: stretch; }
            .form-grid { grid-template-columns: 1fr; }
            .image-table, .image-table thead, .image-table tbody, .image-table tr, .image-table th, .image-table td { display: block; }
            .image-table thead { display: none; }
            .image-table tr { border-bottom: 1px solid var(--border-color); }
            .image-table td { display: flex; justify-content: space-between; gap: 16px; text-align: right; }
            .image-table td::before { content: attr(data-label); color: var(--text-gray); font-weight: 700; text-align: left; }
            .gallery-preview-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .gallery-preview-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .gallery-upload-preview img { height: 105px; }
        }
        /* Fix scrollable void by letting the body scroll natively */
        html, body { height: auto !important; min-height: 100vh; }
        .dashboard-layout { height: auto !important; min-height: 100vh; overflow: visible !important; }
        .main-area { overflow: visible !important; }
        .dashboard-content { overflow: visible !important; padding-bottom: 40px !important; }
        @media (min-width: 769px) {
            .sidebar { position: sticky !important; top: 0; height: 100vh !important; }
        }
        .image-form-panel { margin-bottom: 0 !important; }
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
                    <i class="fas fa-home"></i> Admin Dashboard / <span>Gallery Images</span>
                </div>
            </div>
            <div class="topbar-right">
                <a href="profile.php" class="user-profile" style="text-decoration: none; color: inherit;">
                    <div class="user-avatar">
                        <?php
                        $profilePhoto = $_SESSION['profile_photo'] ?? '';
                        $avatarUrl = $profilePhoto ? $profilePhoto : 'https://ui-avatars.com/api/?name=' . urlencode($adminName) . '&background=0b2559&color=fff';
                        ?>
                        <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <div class="user-info">
                        <span class="user-name"><?php echo htmlspecialchars($adminName); ?></span>
                        <span class="user-id">Administrator</span>
                    </div>
                </a>
                <a href="logout.php" class="icon-btn" title="Logout" style="color: #ef4444; background: #fef2f2; margin-left: 15px; text-decoration: none; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%;">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>

        <main class="dashboard-content">
            <div class="gallery-admin-head">
                <div>
                    <h2>Manage Gallery Images</h2>
                    <p>View gallery photos, edit their details, connect them to stories, or add new images.</p>
                </div>
                <a href="admin_gallery_images.php#image-form" class="btn-primary-admin"><i class="fas fa-plus"></i> Add Images</a>
            </div>

            <?php if ($success): ?>
                <div class="admin-alert success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="admin-alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="image-table-wrap">
                <table class="image-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Details</th>
                            <th>Category</th>
                            <th>Story</th>
                            <th>Ratio</th>
                            <th>Sort</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($images as $row): ?>
                            <tr>
                                <td data-label="Image"><img class="gallery-thumb" src="<?php echo htmlspecialchars($row['image_path']); ?>" alt=""></td>
                                <td data-label="Details">
                                    <div class="image-title">
                                        <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                                        <span><?php echo htmlspecialchars($row['location']); ?> · <?php echo htmlspecialchars($row['image_path']); ?></span>
                                    </div>
                                </td>
                                <td data-label="Category"><?php echo htmlspecialchars($row['category']); ?></td>
                                <td data-label="Story"><?php echo htmlspecialchars($row['story_topic'] ?: '-'); ?></td>
                                <td data-label="Ratio"><?php echo htmlspecialchars((string)$row['aspect_ratio']); ?></td>
                                <td data-label="Sort"><?php echo (int)$row['sort_order']; ?></td>
                                <td data-label="Actions">
                                    <div class="image-actions">
                                        <a class="icon-action" href="gallery.php" title="Open gallery"><i class="far fa-eye"></i></a>
                                        <a class="icon-action" href="admin_gallery_images.php?edit=<?php echo (int)$row['id']; ?>#image-form" title="Edit image"><i class="fas fa-edit"></i></a>
                                        <form method="POST" onsubmit="return confirm('Delete this image from the gallery?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                                            <button class="icon-action delete" type="submit" title="Delete image"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($images)): ?>
                            <tr><td colspan="7" style="text-align:center; color: var(--text-gray); padding: 28px;">No gallery images found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <section class="image-form-panel" id="image-form">
                <div class="image-form-head">
                    <div>
                        <h3><?php echo $isEdit ? 'Edit Gallery Image' : 'Add Gallery Images'; ?></h3>
                        <p><?php echo $isEdit ? 'Update this image and its gallery details.' : 'Upload several images together and apply these details to the whole selection.'; ?></p>
                    </div>
                    <?php if ($isEdit): ?>
                        <a href="admin_gallery_images.php#image-form" class="btn-secondary-admin"><i class="fas fa-plus"></i> New Image</a>
                    <?php endif; ?>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$image['id']); ?>">

                    <div class="form-grid">
                        <?php if (!empty($image['image_path'])): ?>
                            <div class="form-group full">
                                <label>Current Image</label>
                                <div class="current-preview">
                                    <img src="<?php echo htmlspecialchars($image['image_path']); ?>" alt="">
                                    <div>
                                        <strong><?php echo htmlspecialchars($image['name'] ?: 'Selected image'); ?></strong>
                                        <div class="form-help"><?php echo htmlspecialchars($image['image_path']); ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="name">Image Name *</label>
                            <input id="name" name="name" type="text" required value="<?php echo htmlspecialchars($image['name']); ?>" placeholder="Galle Lighthouse Coast">
                        </div>
                        <div class="form-group">
                            <label for="category">Category *</label>
                            <input id="category" name="category" type="text" required value="<?php echo htmlspecialchars($image['category']); ?>" placeholder="Beaches">
                        </div>

                        <div class="form-group">
                            <label for="location">Location *</label>
                            <input id="location" name="location" type="text" required value="<?php echo htmlspecialchars($image['location']); ?>" placeholder="Galle Fort">
                        </div>
                        <div class="form-group">
                            <label for="story_id">Connected Story</label>
                            <select id="story_id" name="story_id">
                                <option value="">No story</option>
                                <?php foreach ($stories as $story): ?>
                                    <option value="<?php echo (int)$story['id']; ?>" <?php echo ((int)($image['story_id'] ?? 0) === (int)$story['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($story['topic']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group full">
                            <label for="description">Description *</label>
                            <textarea id="description" name="description" required><?php echo htmlspecialchars($image['description']); ?></textarea>
                        </div>

                        <div class="form-group full">
                            <label for="image_files"><?php echo $isEdit ? 'Replace Image' : 'Upload Gallery Images'; ?></label>
                            <div class="gallery-image-uploader" data-gallery-image-field>
                                <label class="gallery-dropzone" for="image_files" data-gallery-dropzone>
                                    <span class="gallery-drop-copy">
                                        <i class="fas fa-images"></i>
                                        <strong><?php echo $isEdit ? 'Choose a replacement image' : 'Add gallery images'; ?></strong>
                                        <span>Drop images here or click to browse. JPG, PNG, WEBP, and GIF up to 8 MB each.</span>
                                        <small data-gallery-file-name><?php echo $isEdit ? 'One replacement image' : 'Select multiple images at once or add more later'; ?></small>
                                    </span>
                                    <input id="image_files" name="image_files[]" type="file" accept="image/jpeg,image/png,image/webp,image/gif" <?php echo $isEdit ? '' : 'multiple required'; ?> data-gallery-file data-multiple="<?php echo $isEdit ? '0' : '1'; ?>">
                                </label>
                                <div class="gallery-upload-summary" data-gallery-upload-summary><span data-gallery-upload-count></span><button type="button" data-gallery-clear>Clear selection</button></div>
                                <div class="gallery-preview-grid" data-gallery-previews aria-live="polite"></div>
                            </div>
                            <div class="form-help"><?php echo $isEdit ? 'The selected file replaces the current image when saving.' : 'Each preview will be saved as a separate gallery image with the shared details above.'; ?></div>
                        </div>
                        <div class="form-group">
                            <label for="sort_order">Sort Order</label>
                            <input id="sort_order" name="sort_order" type="number" value="<?php echo (int)$image['sort_order']; ?>">
                        </div>
                    </div>

                    <input name="image_path" type="hidden" value="<?php echo htmlspecialchars($image['image_path']); ?>">
                    <input name="aspect_ratio" type="hidden" value="<?php echo htmlspecialchars((string)$image['aspect_ratio']); ?>">


                    <div class="form-actions">
                        <a href="admin_gallery_images.php" class="btn-secondary-admin">Cancel</a>
                        <button type="submit" class="btn-primary-admin"><i class="fas fa-save"></i> <?php echo $isEdit ? 'Save Image' : 'Add Images'; ?></button>
                    </div>
                </form>
            </section>
        </main>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const uploader = document.querySelector('[data-gallery-image-field]');
    if (!uploader) return;
    const dropzone = uploader.querySelector('[data-gallery-dropzone]');
    const fileInput = uploader.querySelector('[data-gallery-file]');
    const previews = uploader.querySelector('[data-gallery-previews]');
    const fileName = uploader.querySelector('[data-gallery-file-name]');
    const summary = uploader.querySelector('[data-gallery-upload-summary]');
    const countLabel = uploader.querySelector('[data-gallery-upload-count]');
    const clearButton = uploader.querySelector('[data-gallery-clear]');
    const pathDisplay = document.querySelector('[data-gallery-path-display]');
    const ratioDisplay = document.querySelector('[data-gallery-ratio-display]');
    const multiple = fileInput.dataset.multiple === '1';
    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    const maximumSize = 8 * 1024 * 1024;
    const maximumTotalSize = 32 * 1024 * 1024;
    const maximumFiles = 20;
    let pending = [];

    const fileKey = function (file) {
        return [file.name, file.size, file.lastModified].join('::');
    };
    const syncInput = function () {
        try {
            const transfer = new DataTransfer();
            pending.forEach(function (item) { transfer.items.add(item.file); });
            fileInput.files = transfer.files;
        } catch (error) {
            if (pending.length > 1) {
                alert('This browser cannot combine separate file selections. Select all images together in one selection.');
            }
        }
    };
    const updateSummary = function () {
        const count = pending.length;
        dropzone.classList.toggle('has-files', count > 0);
        summary.classList.toggle('is-visible', count > 0);
        countLabel.textContent = count + ' image' + (count === 1 ? '' : 's') + ' ready to upload';
        fileName.textContent = count ? 'Click or drop to add more images' : (multiple ? 'Select multiple images at once or add more later' : 'One replacement image');
        if (pathDisplay) pathDisplay.value = count ? (count === 1 ? 'A secure path will be generated when saved' : 'Secure paths will be generated for all ' + count + ' images') : pathDisplay.dataset.originalValue;
        if (ratioDisplay) {
            const ratios = pending.filter(function (item) { return item.ratio; }).map(function (item) { return item.ratio; });
            ratioDisplay.value = !count ? ratioDisplay.dataset.originalValue : (count === 1 && ratios[0] ? ratios[0] : (ratios.length === count ? 'Calculated per image: ' + ratios.join(', ') : 'Calculating image dimensions...'));
        }
    };
    const render = function () {
        previews.innerHTML = '';
        pending.forEach(function (item) {
            const card = document.createElement('article');
            card.className = 'gallery-upload-preview';
            card.dataset.fileKey = item.key;
            const image = document.createElement('img');
            image.src = item.url;
            image.alt = 'Preview of ' + item.file.name;
            const footer = document.createElement('footer');
            const info = document.createElement('div');
            const label = document.createElement('strong');
            label.textContent = item.file.name;
            label.title = item.file.name;
            const metadata = document.createElement('small');
            metadata.textContent = item.ratio ? item.width + ' × ' + item.height + ' • ratio ' + item.ratio : 'Calculating dimensions...';
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.dataset.removeUpload = '';
            remove.setAttribute('aria-label', 'Remove ' + item.file.name);
            remove.innerHTML = '<i class="far fa-trash-alt"></i>';
            info.append(label, metadata);
            footer.append(info, remove);
            card.append(image, footer);
            previews.appendChild(card);
        });
        updateSummary();
    };
    const addFiles = function (files) {
        const chosen = Array.from(files || []);
        let valid = chosen.filter(function (file) { return allowedTypes.includes(file.type) && file.size <= maximumSize; });
        const invalidCount = chosen.length - valid.length;
        if (invalidCount) alert(invalidCount + ' image' + (invalidCount === 1 ? ' was' : 's were') + ' skipped. Use JPG, PNG, WEBP, or GIF files up to 8 MB.');
        if (!multiple && valid.length) {
            pending.forEach(function (item) { URL.revokeObjectURL(item.url); });
            pending = [];
            valid.splice(1);
        }
        const known = new Set(pending.map(function (item) { return item.key; }));
        let totalSize = pending.reduce(function (total, item) { return total + item.file.size; }, 0);
        valid.forEach(function (file) {
            const key = fileKey(file);
            if (!known.has(key) && pending.length < maximumFiles && totalSize + file.size <= maximumTotalSize) {
                const item = { key: key, file: file, url: URL.createObjectURL(file), width: 0, height: 0, ratio: '' };
                pending.push(item);
                known.add(key);
                totalSize += file.size;
                const probe = new Image();
                probe.onload = function () {
                    item.width = probe.naturalWidth;
                    item.height = probe.naturalHeight;
                    item.ratio = item.height ? (item.width / item.height).toFixed(2) : '';
                    render();
                };
                probe.src = item.url;
            }
        });
        if (valid.length && (pending.length >= maximumFiles || totalSize >= maximumTotalSize)) {
            const acceptedKeys = new Set(pending.map(function (item) { return item.key; }));
            if (valid.some(function (file) { return !acceptedKeys.has(fileKey(file)); })) alert('Some images were not added. Select up to 20 images with a combined size below 32 MB.');
        }
        syncInput();
        render();
    };

    fileInput.addEventListener('change', function () { addFiles(fileInput.files); });
    previews.addEventListener('click', function (event) {
        const button = event.target.closest('[data-remove-upload]');
        if (!button) return;
        const card = button.closest('[data-file-key]');
        const item = pending.find(function (entry) { return entry.key === card.dataset.fileKey; });
        if (item) URL.revokeObjectURL(item.url);
        pending = pending.filter(function (entry) { return entry.key !== card.dataset.fileKey; });
        syncInput();
        render();
    });
    clearButton.addEventListener('click', function () {
        pending.forEach(function (item) { URL.revokeObjectURL(item.url); });
        pending = [];
        syncInput();
        render();
    });

    ['dragenter', 'dragover'].forEach(function (eventName) {
        dropzone.addEventListener(eventName, function (event) {
            event.preventDefault();
            dropzone.classList.add('drag-over');
        });
    });

    ['dragleave', 'drop'].forEach(function (eventName) {
        dropzone.addEventListener(eventName, function (event) {
            event.preventDefault();
            dropzone.classList.remove('drag-over');
        });
    });

    dropzone.addEventListener('drop', function (event) {
        addFiles(event.dataTransfer.files);
    });
});
</script>
</body>
</html>
