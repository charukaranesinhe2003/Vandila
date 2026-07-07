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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gallery Images - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=<?php echo time(); ?>">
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
        .gallery-dropzone { min-height: 150px; display: flex; align-items: center; gap: 16px; padding: 14px; border: 1px dashed #cbd5e1; border-radius: 10px; background: #f8fafc; cursor: pointer; transition: border-color .2s ease, background .2s ease, box-shadow .2s ease; }
        .gallery-dropzone:hover, .gallery-dropzone.drag-over { border-color: var(--primary-gold); background: #fffaf0; box-shadow: 0 8px 24px rgba(209, 157, 64, .12); }
        .gallery-dropzone input[type="file"] { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
        .gallery-drop-preview { width: 132px; height: 96px; flex: 0 0 132px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color); background: #fff; }
        .gallery-drop-preview.is-empty { display: none; }
        .gallery-drop-copy { display: flex; flex-direction: column; gap: 4px; min-width: 0; color: var(--text-dark); }
        .gallery-drop-copy strong { font-size: .95rem; }
        .gallery-drop-copy span { color: var(--text-gray); font-size: .82rem; line-height: 1.45; }
        .gallery-drop-copy small { color: #2563eb; font-weight: 700; word-break: break-all; }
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
            .gallery-dropzone { align-items: flex-start; }
            .gallery-drop-preview { width: 104px; height: 78px; flex-basis: 104px; }
        }
        @media (max-width: 520px) {
            .gallery-dropzone { flex-direction: column; }
            .gallery-drop-preview { width: 100%; height: 160px; flex-basis: auto; }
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
                <a href="admin_gallery_images.php#image-form" class="btn-primary-admin"><i class="fas fa-plus"></i> Add Image</a>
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
                        <h3><?php echo $isEdit ? 'Edit Gallery Image' : 'Add New Gallery Image'; ?></h3>
                        <p>Upload a new file or enter an existing image path such as <code>assets/images/home.webp</code>.</p>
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

                        <div class="form-group">
                            <label for="image_file">Upload Image</label>
                            <div class="gallery-image-uploader" data-gallery-image-field>
                                <label class="gallery-dropzone" for="image_file" data-gallery-dropzone>
                                    <img
                                        class="gallery-drop-preview <?php echo empty($image['image_path']) ? 'is-empty' : ''; ?>"
                                        data-gallery-preview
                                        src="<?php echo htmlspecialchars($image['image_path']); ?>"
                                        alt="Gallery image preview"
                                    >
                                    <span class="gallery-drop-copy">
                                        <strong>Drop image here</strong>
                                        <span>or click to browse. JPG, PNG, WEBP, and GIF images are supported.</span>
                                        <small data-gallery-file-name><?php echo !empty($image['image_path']) ? htmlspecialchars($image['image_path']) : 'No file selected'; ?></small>
                                    </span>
                                    <input id="image_file" name="image_file" type="file" accept="image/*" data-gallery-file>
                                </label>
                            </div>
                            <div class="form-help">Uploading a file replaces the image path when saving.</div>
                        </div>
                        <div class="form-group">
                            <label for="image_path">Image Path *</label>
                            <input id="image_path" name="image_path" type="text" value="<?php echo htmlspecialchars($image['image_path']); ?>" placeholder="assets/images/gallery/photo.jpg" data-gallery-path>
                            <div class="form-help">Use an existing image path, or drop a new image on the upload area.</div>
                        </div>

                        <div class="form-group">
                            <label for="aspect_ratio">Aspect Ratio</label>
                            <input id="aspect_ratio" name="aspect_ratio" type="number" step="0.01" min="0.2" max="5" value="<?php echo htmlspecialchars((string)$image['aspect_ratio']); ?>">
                            <div class="form-help">Example: 1.78 for wide, 1.00 square, 0.75 vertical.</div>
                        </div>
                        <div class="form-group">
                            <label for="sort_order">Sort Order</label>
                            <input id="sort_order" name="sort_order" type="number" value="<?php echo (int)$image['sort_order']; ?>">
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="admin_gallery_images.php" class="btn-secondary-admin">Cancel</a>
                        <button type="submit" class="btn-primary-admin"><i class="fas fa-save"></i> <?php echo $isEdit ? 'Save Image' : 'Add Image'; ?></button>
                    </div>
                </form>
            </section>
        </main>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const uploader = document.querySelector('[data-gallery-image-field]');
    const pathInput = document.querySelector('[data-gallery-path]');
    if (!uploader) return;

    const dropzone = uploader.querySelector('[data-gallery-dropzone]');
    const fileInput = uploader.querySelector('[data-gallery-file]');
    const preview = uploader.querySelector('[data-gallery-preview]');
    const fileName = uploader.querySelector('[data-gallery-file-name]');
    let objectUrl = '';

    const showPreview = function (src, label) {
        if (preview && src) {
            preview.src = src;
            preview.classList.remove('is-empty');
        }
        if (fileName) {
            fileName.textContent = label || src || 'No file selected';
        }
    };

    const previewFile = function (file) {
        if (!file || !file.type || !file.type.startsWith('image/')) return;
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = URL.createObjectURL(file);
        showPreview(objectUrl, file.name);
    };

    fileInput.addEventListener('change', function () {
        previewFile(fileInput.files[0]);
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
        const file = event.dataTransfer.files[0];
        if (!file || !file.type.startsWith('image/')) return;

        const transfer = new DataTransfer();
        transfer.items.add(file);
        fileInput.files = transfer.files;
        previewFile(file);
    });

    if (pathInput) {
        pathInput.addEventListener('input', function () {
            const value = pathInput.value.trim();
            if (value) showPreview(value, value);
        });
    }
});
</script>
</body>
</html>
