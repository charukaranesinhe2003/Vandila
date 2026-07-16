<?php
$adminName = $_SESSION['user_name'] ?? 'Administrator';
$story = $editingStory ?? [
    'id' => '',
    'slug' => '',
    'topic' => '',
    'subtitle' => '',
    'description' => '',
    'best_for' => '',
    'cover_image' => '',
    'banner_image' => '',
    'category' => '',
    'intro_title' => '',
    'intro_body' => '',
    'quote_text' => '',
    'quote_image' => '',
    'cta_label' => '',
    'cta_image' => '',
    'photo_count' => 0,
    'sort_order' => 0,
];
$isEdit = !empty($story['id']);
$selectableTours = $selectableTours ?? [];
$selectedTourIds = array_map('intval', $selectedTourIds ?? []);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Stories - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css'); ?>">
    <style>
        .stories-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; }
        .stories-header h2 { margin: 0 0 6px; color: var(--primary-blue); }
        .stories-header p { margin: 0; color: var(--text-gray); }
        .admin-alert { margin-bottom: 18px; padding: 12px 14px; border-radius: 8px; font-weight: 600; }
        .admin-alert.success { color: #047857; background: #ecfdf5; border: 1px solid #a7f3d0; }
        .admin-alert.error { color: #b91c1c; background: #fef2f2; border: 1px solid #fecaca; }
        .stories-table-wrap { background: #fff; border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; margin-bottom: 24px; }
        .stories-table { width: 100%; border-collapse: collapse; }
        .stories-table th { background: #f8fafc; color: var(--text-gray); text-align: left; font-size: .78rem; text-transform: uppercase; padding: 14px 16px; border-bottom: 1px solid var(--border-color); }
        .stories-table td { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .stories-table tr:last-child td { border-bottom: 0; }
        .story-thumb { width: 72px; height: 48px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color); background: #f8fafc; }
        .story-title strong { display: block; color: var(--text-dark); margin-bottom: 3px; }
        .story-title span { color: var(--text-gray); font-size: .82rem; }
        .story-actions { display: flex; justify-content: flex-end; gap: 8px; }
        .icon-action { width: 36px; height: 36px; border: 1px solid var(--border-color); border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; background: #fff; color: var(--primary-blue); text-decoration: none; cursor: pointer; }
        .icon-action.delete { color: #dc2626; }
        .story-form-panel { background: #fff; border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; }
        .story-form-head { display: flex; justify-content: space-between; gap: 16px; align-items: flex-start; border-bottom: 1px solid var(--border-color); padding-bottom: 16px; margin-bottom: 20px; }
        .story-form-head h3 { margin: 0 0 6px; color: var(--text-dark); }
        .story-form-head p { margin: 0; color: var(--text-gray); font-size: .9rem; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { display: block; margin-bottom: 6px; font-size: .85rem; font-weight: 600; color: var(--text-dark); }
        .form-group input, .form-group textarea { width: 100%; border: 1px solid var(--border-color); border-radius: 8px; padding: 11px 12px; font-family: 'Inter', sans-serif; color: var(--text-dark); }
        .form-group textarea { min-height: 100px; resize: vertical; }
        .form-group textarea.tall { min-height: 160px; }
        .form-help { color: var(--text-gray); font-size: .75rem; margin-top: 5px; }
        .story-image-uploader { display: grid; gap: 10px; }
        .story-dropzone { position: relative; display: grid; grid-template-columns: 76px 1fr; gap: 12px; align-items: center; min-height: 92px; padding: 12px; border: 1px dashed #c8d3e1; border-radius: 10px; background: #f8fafc; color: var(--text-gray); cursor: pointer; transition: border-color .2s ease, background .2s ease, box-shadow .2s ease; }
        .story-dropzone:hover, .story-dropzone.drag-over { border-color: #2563eb; background: #eff6ff; box-shadow: 0 10px 24px rgba(37, 99, 235, .1); }
        .story-dropzone input[type="file"] { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
        .story-drop-preview { width: 76px; height: 66px; border-radius: 8px; border: 1px solid var(--border-color); background: #fff; object-fit: cover; }
        .story-drop-copy { display: grid; gap: 4px; min-width: 0; }
        .story-drop-copy strong { color: var(--text-dark); font-size: .9rem; }
        .story-drop-copy span { font-size: .78rem; line-height: 1.35; }
        .story-drop-copy small { color: #2563eb; font-weight: 700; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .story-tour-picker { display: grid; gap: 12px; padding: 14px; border: 1px solid var(--border-color); border-radius: 12px; background: #f8fafc; }
        .story-tour-picker-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .story-tour-picker-head p { margin: 0; color: var(--text-gray); font-size: .85rem; }
        .story-tour-picker-search { position: relative; }
        .story-tour-picker-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-gray); }
        .story-tour-picker-search input { padding-left: 36px; background: #fff; }
        .story-tour-options { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; max-height: 360px; overflow-y: auto; padding-right: 4px; }
        .story-tour-option { position: relative; display: grid; grid-template-columns: 76px 1fr auto; gap: 12px; align-items: center; min-width: 0; padding: 10px; border: 1px solid var(--border-color); border-radius: 10px; background: #fff; cursor: pointer; transition: border-color .2s ease, background .2s ease, box-shadow .2s ease; }
        .story-tour-option:hover { border-color: #93c5fd; box-shadow: 0 10px 24px rgba(37, 99, 235, .08); }
        .story-tour-option:has(input:checked) { border-color: #2563eb; background: #eff6ff; }
        .story-tour-option img { width: 76px; height: 58px; border-radius: 8px; object-fit: cover; background: #e5e7eb; }
        .story-tour-option-copy { min-width: 0; display: grid; gap: 4px; }
        .story-tour-option-copy strong { color: var(--text-dark); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .story-tour-option-copy span { color: var(--text-gray); font-size: .78rem; line-height: 1.35; }
        .story-tour-option input { width: 18px; height: 18px; accent-color: #2563eb; }
        .story-tour-empty { display: none; padding: 14px; border: 1px dashed var(--border-color); border-radius: 10px; background: #fff; color: var(--text-gray); text-align: center; }
        .form-actions { display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-top: 20px; }
        .btn-primary-admin, .btn-secondary-admin { border-radius: 8px; padding: 11px 16px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: 1px solid transparent; cursor: pointer; font-family: 'Inter', sans-serif; }
        .btn-primary-admin { background: var(--primary-blue); color: #fff; }
        .btn-secondary-admin { background: #fff; color: var(--text-dark); border-color: var(--border-color); }
        @media (max-width: 850px) {
            .stories-header, .story-form-head { flex-direction: column; align-items: stretch; }
            .form-grid { grid-template-columns: 1fr; }
            .stories-table, .stories-table thead, .stories-table tbody, .stories-table tr, .stories-table th, .stories-table td { display: block; }
            .stories-table thead { display: none; }
            .stories-table tr { border-bottom: 1px solid var(--border-color); }
            .stories-table td { display: flex; justify-content: space-between; gap: 16px; text-align: right; }
            .stories-table td::before { content: attr(data-label); color: var(--text-gray); font-weight: 700; text-align: left; }
            .story-actions { justify-content: flex-end; }
            .story-dropzone { grid-template-columns: 1fr; }
            .story-drop-preview { width: 100%; height: 160px; }
            .story-tour-picker-head { align-items: flex-start; flex-direction: column; }
            .story-tour-options { grid-template-columns: 1fr; max-height: none; }
            .story-tour-option { grid-template-columns: 70px 1fr auto; }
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
                    <i class="fas fa-home"></i> Admin Dashboard / <span>Stories</span>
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
            <div class="stories-header">
                <div>
                    <h2>Manage Gallery Stories</h2>
                    <p>View, add, edit, and delete the story collections shown on the gallery and story pages.</p>
                </div>
                <a href="admin_stories.php#story-form" class="btn-primary-admin"><i class="fas fa-plus"></i> Add Story</a>
            </div>

            <?php if ($success): ?>
                <div class="admin-alert success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="admin-alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="stories-table-wrap">
                <table class="stories-table">
                    <thead>
                        <tr>
                            <th>Cover</th>
                            <th>Story</th>
                            <th>Category</th>
                            <th>Photos</th>
                            <th>Sort</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stories as $row): ?>
                            <tr>
                                <td data-label="Cover"><img class="story-thumb" src="<?php echo htmlspecialchars($row['cover_image']); ?>" alt=""></td>
                                <td data-label="Story">
                                    <div class="story-title">
                                        <strong><?php echo htmlspecialchars($row['topic']); ?></strong>
                                        <span><?php echo htmlspecialchars($row['slug']); ?></span>
                                    </div>
                                </td>
                                <td data-label="Category"><?php echo htmlspecialchars($row['category'] ?: '-'); ?></td>
                                <td data-label="Photos"><?php echo (int)$row['photo_count']; ?></td>
                                <td data-label="Sort"><?php echo (int)$row['sort_order']; ?></td>
                                <td data-label="Actions">
                                    <div class="story-actions">
                                        <a class="icon-action" href="gallery-story.php?story=<?php echo urlencode($row['slug']); ?>" title="View public story"><i class="far fa-eye"></i></a>
                                        <a class="icon-action" href="admin_stories.php?edit=<?php echo (int)$row['id']; ?>#story-form" title="Edit story"><i class="fas fa-edit"></i></a>
                                        <form method="POST" onsubmit="return confirm('Delete this story? Connected story tour cards will be removed and gallery photos will be detached.');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                                            <button class="icon-action delete" type="submit" title="Delete story"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($stories)): ?>
                            <tr><td colspan="6" style="text-align:center; color: var(--text-gray); padding: 28px;">No stories found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <section class="story-form-panel" id="story-form">
                <div class="story-form-head">
                    <div>
                        <h3><?php echo $isEdit ? 'Edit Story Details' : 'Add New Story'; ?></h3>
                        <p>Use paths like <code>assets/images/example.jpg</code> or full image URLs.</p>
                    </div>
                    <?php if ($isEdit): ?>
                        <a href="admin_stories.php#story-form" class="btn-secondary-admin"><i class="fas fa-plus"></i> New Story</a>
                    <?php endif; ?>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$story['id']); ?>">

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="topic">Story Title *</label>
                            <input id="topic" name="topic" type="text" required value="<?php echo htmlspecialchars($story['topic']); ?>" placeholder="Coastal Escapes">
                        </div>
                        <div class="form-group">
                            <label for="slug">Slug</label>
                            <input id="slug" name="slug" type="text" value="<?php echo htmlspecialchars($story['slug']); ?>" placeholder="coastal-escapes">
                            <div class="form-help">Leave blank when adding to generate it from the title.</div>
                        </div>

                        <div class="form-group">
                            <label for="subtitle">Subtitle *</label>
                            <input id="subtitle" name="subtitle" type="text" required value="<?php echo htmlspecialchars($story['subtitle']); ?>" placeholder="Sun, sea & serenity">
                        </div>
                        <div class="form-group">
                            <label for="category">Category</label>
                            <input id="category" name="category" type="text" value="<?php echo htmlspecialchars($story['category'] ?? ''); ?>" placeholder="Beaches">
                        </div>

                        <div class="form-group full">
                            <label for="description">Hero Description *</label>
                            <textarea id="description" name="description" required><?php echo htmlspecialchars($story['description']); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="best_for">Best For *</label>
                            <input id="best_for" name="best_for" type="text" required value="<?php echo htmlspecialchars($story['best_for']); ?>" placeholder="Beach lovers, honeymoon travelers">
                        </div>
                        <div class="form-group">
                            <label for="photo_count">Photo Count</label>
                            <input id="photo_count" name="photo_count" type="number" min="0" value="<?php echo (int)$story['photo_count']; ?>">
                        </div>

                        <div class="form-group">
                            <label for="cover_image">Cover Image *</label>
                            <div class="story-image-uploader" data-story-image-field>
                                <input id="cover_image" name="cover_image" type="text" value="<?php echo htmlspecialchars($story['cover_image']); ?>" placeholder="assets/images/example.jpg">
                                <label class="story-dropzone" for="cover_image_file" data-story-dropzone>
                                    <img class="story-drop-preview" data-story-preview src="<?php echo htmlspecialchars($story['cover_image'] ?: 'assets/images/logo.png'); ?>" alt="Cover image preview">
                                    <span class="story-drop-copy">
                                        <strong>Drop cover image here</strong>
                                        <span>or click to browse. JPG, PNG, WEBP up to 5MB.</span>
                                        <small data-story-file-name><?php echo $story['cover_image'] ? htmlspecialchars($story['cover_image']) : 'No file selected'; ?></small>
                                    </span>
                                    <input id="cover_image_file" name="cover_image_file" type="file" accept="image/jpeg,image/png,image/webp" data-story-file>
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="banner_image">Banner Image</label>
                            <div class="story-image-uploader" data-story-image-field>
                                <input id="banner_image" name="banner_image" type="text" value="<?php echo htmlspecialchars($story['banner_image'] ?? ''); ?>" placeholder="assets/images/example.jpg">
                                <label class="story-dropzone" for="banner_image_file" data-story-dropzone>
                                    <img class="story-drop-preview" data-story-preview src="<?php echo htmlspecialchars(($story['banner_image'] ?? '') ?: 'assets/images/logo.png'); ?>" alt="Banner image preview">
                                    <span class="story-drop-copy">
                                        <strong>Drop banner image here</strong>
                                        <span>or click to browse. JPG, PNG, WEBP up to 5MB.</span>
                                        <small data-story-file-name><?php echo !empty($story['banner_image']) ? htmlspecialchars($story['banner_image']) : 'No file selected'; ?></small>
                                    </span>
                                    <input id="banner_image_file" name="banner_image_file" type="file" accept="image/jpeg,image/png,image/webp" data-story-file>
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="intro_title">Intro Title</label>
                            <input id="intro_title" name="intro_title" type="text" value="<?php echo htmlspecialchars($story['intro_title'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="sort_order">Sort Order</label>
                            <input id="sort_order" name="sort_order" type="number" value="<?php echo (int)$story['sort_order']; ?>">
                        </div>

                        <div class="form-group full">
                            <label for="intro_body">Intro Body</label>
                            <textarea id="intro_body" name="intro_body" class="tall"><?php echo htmlspecialchars($story['intro_body'] ?? ''); ?></textarea>
                            <div class="form-help">Separate paragraphs with a blank line.</div>
                        </div>

                        <div class="form-group full">
                            <label for="quote_text">Quote Text</label>
                            <textarea id="quote_text" name="quote_text"><?php echo htmlspecialchars($story['quote_text'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="quote_image">Quote Image</label>
                            <div class="story-image-uploader" data-story-image-field>
                                <input id="quote_image" name="quote_image" type="text" value="<?php echo htmlspecialchars($story['quote_image'] ?? ''); ?>" placeholder="assets/images/example.jpg">
                                <label class="story-dropzone" for="quote_image_file" data-story-dropzone>
                                    <img class="story-drop-preview" data-story-preview src="<?php echo htmlspecialchars(($story['quote_image'] ?? '') ?: 'assets/images/logo.png'); ?>" alt="Quote image preview">
                                    <span class="story-drop-copy">
                                        <strong>Drop quote image here</strong>
                                        <span>or click to browse. JPG, PNG, WEBP up to 5MB.</span>
                                        <small data-story-file-name><?php echo !empty($story['quote_image']) ? htmlspecialchars($story['quote_image']) : 'No file selected'; ?></small>
                                    </span>
                                    <input id="quote_image_file" name="quote_image_file" type="file" accept="image/jpeg,image/png,image/webp" data-story-file>
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="cta_image">CTA Image</label>
                            <div class="story-image-uploader" data-story-image-field>
                                <input id="cta_image" name="cta_image" type="text" value="<?php echo htmlspecialchars($story['cta_image'] ?? ''); ?>" placeholder="assets/images/example.jpg">
                                <label class="story-dropzone" for="cta_image_file" data-story-dropzone>
                                    <img class="story-drop-preview" data-story-preview src="<?php echo htmlspecialchars(($story['cta_image'] ?? '') ?: 'assets/images/logo.png'); ?>" alt="CTA image preview">
                                    <span class="story-drop-copy">
                                        <strong>Drop CTA image here</strong>
                                        <span>or click to browse. JPG, PNG, WEBP up to 5MB.</span>
                                        <small data-story-file-name><?php echo !empty($story['cta_image']) ? htmlspecialchars($story['cta_image']) : 'No file selected'; ?></small>
                                    </span>
                                    <input id="cta_image_file" name="cta_image_file" type="file" accept="image/jpeg,image/png,image/webp" data-story-file>
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="cta_label">CTA Button Label</label>
                            <input id="cta_label" name="cta_label" type="text" value="<?php echo htmlspecialchars($story['cta_label'] ?? ''); ?>" placeholder="Plan Your Coastal Trip">
                        </div>

                        <div class="form-group full">
                            <label for="storyTourSearch">Tours Connected to This Story</label>
                            <div class="story-tour-picker" data-story-tour-picker>
                                <div class="story-tour-picker-head">
                                    <p>Select one or more published tours to show in the story page section.</p>
                                    <strong data-selected-tour-count><?php echo count($selectedTourIds); ?> selected</strong>
                                </div>
                                <div class="story-tour-picker-search">
                                    <i class="fas fa-search"></i>
                                    <input id="storyTourSearch" type="search" placeholder="Search tours by title, category, or location" data-tour-search>
                                </div>
                                <div class="story-tour-options" data-tour-options>
                                    <?php foreach ($selectableTours as $tour): ?>
                                        <?php $tourId = (int)$tour['id']; ?>
                                        <label class="story-tour-option" data-tour-option data-search-text="<?php echo htmlspecialchars(strtolower(($tour['title'] ?? '') . ' ' . ($tour['category'] ?? '') . ' ' . ($tour['location'] ?? ''))); ?>">
                                            <img src="<?php echo htmlspecialchars($tour['cover_image'] ?: 'assets/images/home.webp'); ?>" alt="">
                                            <span class="story-tour-option-copy">
                                                <strong><?php echo htmlspecialchars($tour['title']); ?></strong>
                                                <span><?php echo htmlspecialchars(trim(($tour['category'] ?: 'Featured') . ' - ' . ($tour['duration'] ?: 'Flexible') . ' - ' . ($tour['location'] ?: 'Sri Lanka'))); ?></span>
                                            </span>
                                            <input type="checkbox" name="connected_tours[]" value="<?php echo $tourId; ?>" <?php echo in_array($tourId, $selectedTourIds, true) ? 'checked' : ''; ?>>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                                <div class="story-tour-empty" data-tour-empty>No tours match your search.</div>
                                <?php if (empty($selectableTours)): ?>
                                    <div class="form-help">No tours are available yet. Add tours first, then connect them to stories.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="admin_stories.php" class="btn-secondary-admin">Cancel</a>
                        <button type="submit" class="btn-primary-admin"><i class="fas fa-save"></i> <?php echo $isEdit ? 'Save Story' : 'Add Story'; ?></button>
                    </div>
                </form>
            </section>
        </main>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-story-image-field]').forEach(function(field) {
        const pathInput = field.querySelector('input[type="text"]');
        const fileInput = field.querySelector('[data-story-file]');
        const dropzone = field.querySelector('[data-story-dropzone]');
        const preview = field.querySelector('[data-story-preview]');
        const fileName = field.querySelector('[data-story-file-name]');

        function setPreviewFromPath() {
            const value = pathInput.value.trim();
            if (value) {
                preview.src = value;
                fileName.textContent = value;
            }
        }

        function setFile(file) {
            if (!file) return;
            if (!file.type.match(/^image\/(jpeg|png|webp)$/)) {
                alert('Please select a JPG, PNG, or WEBP image.');
                return;
            }
            if (file.size > 5242880) {
                alert('Image size must be 5MB or less.');
                return;
            }

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            fileInput.files = dataTransfer.files;
            preview.src = URL.createObjectURL(file);
            fileName.textContent = file.name;
        }

        pathInput.addEventListener('input', setPreviewFromPath);
        fileInput.addEventListener('change', function() {
            setFile(fileInput.files && fileInput.files[0]);
        });

        ['dragenter', 'dragover'].forEach(function(eventName) {
            dropzone.addEventListener(eventName, function(event) {
                event.preventDefault();
                dropzone.classList.add('drag-over');
            });
        });

        ['dragleave', 'drop'].forEach(function(eventName) {
            dropzone.addEventListener(eventName, function(event) {
                event.preventDefault();
                dropzone.classList.remove('drag-over');
            });
        });

        dropzone.addEventListener('drop', function(event) {
            const file = event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files[0];
            setFile(file);
        });
    });

    const tourPicker = document.querySelector('[data-story-tour-picker]');
    if (tourPicker) {
        const searchInput = tourPicker.querySelector('[data-tour-search]');
        const options = Array.from(tourPicker.querySelectorAll('[data-tour-option]'));
        const emptyState = tourPicker.querySelector('[data-tour-empty]');
        const selectedCount = tourPicker.querySelector('[data-selected-tour-count]');

        function updateSelectedCount() {
            const count = options.filter(option => option.querySelector('input').checked).length;
            selectedCount.textContent = count + ' selected';
        }

        function filterTours() {
            const term = (searchInput.value || '').trim().toLowerCase();
            let visibleCount = 0;
            options.forEach(function(option) {
                const visible = !term || option.dataset.searchText.includes(term);
                option.hidden = !visible;
                if (visible) visibleCount++;
            });
            if (emptyState) {
                emptyState.style.display = visibleCount ? 'none' : 'block';
            }
        }

        options.forEach(function(option) {
            option.querySelector('input').addEventListener('change', updateSelectedCount);
        });
        searchInput.addEventListener('input', filterTours);
        updateSelectedCount();
    }
});
</script>
</body>
</html>
