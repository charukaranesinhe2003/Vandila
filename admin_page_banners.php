<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/dal/PageBannerDAL.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
    header("Location: login.php");
    exit();
}

$pageSlug = $_GET['page'] ?? 'home';
$adminName = $_SESSION['user_name'] ?? 'Administrator';

global $pdo;
$dal = new PageBannerDAL($pdo);
$banners = $dal->getBannersByPage($pageSlug);

$pages = [
    'home' => 'Home Page',
    'about' => 'About Us',
    'tours' => 'Tours',
    'destinations' => 'Destinations',
    'experiences' => 'Experiences',
    'gallery' => 'Gallery',
    'contact' => 'Contact Us',
    'customize-tour' => 'Plan Your Trip'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WYSIWYG Page Banners - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <style>
        .banner-editor-grid { display: grid; grid-template-columns: 250px 1fr; gap: 30px; margin-top: 20px; }
        .page-list a { display: block; padding: 12px 15px; text-decoration: none; color: #334155; border-radius: 8px; margin-bottom: 5px; font-weight: 500; transition: 0.2s; }
        .page-list a:hover { background: #f1f5f9; }
        .page-list a.active { background: #0b2559; color: #fff; }
        
        .banner-cards { display: grid; gap: 40px; }
        .banner-card { background: #fff; border-radius: 12px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; }
        .banner-card h3 { margin-top: 0; margin-bottom: 20px; color: #0b2559; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; font-size: 1.2rem; }
        
        .wysiwyg-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        @media (max-width: 1200px) { .wysiwyg-layout { grid-template-columns: 1fr; } }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #475569; font-size: 0.9rem; }
        .form-control { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: 'Outfit'; transition: 0.2s; }
        .form-control:focus { outline: none; border-color: #0b2559; box-shadow: 0 0 0 3px rgba(11,37,89,0.1); }
        
        /* Live Preview Canvas */
        .preview-section { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; }
        .preview-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .preview-header h4 { margin: 0; color: #0b2559; }
        .device-toggles button { background: none; border: 1px solid #cbd5e1; padding: 5px 10px; border-radius: 6px; cursor: pointer; color: #64748b; }
        .device-toggles button.active { background: #0b2559; color: white; border-color: #0b2559; }
        
        .canvas-container {
            width: 100%; height: 350px; background: #e2e8f0; border-radius: 8px; overflow: hidden;
            position: relative; border: 2px dashed #cbd5e1;
            /* Flex center for the text overlay */
            display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;
        }
        .canvas-bg {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background-size: cover; background-position: 50% 50%; background-repeat: no-repeat;
            cursor: grab;
        }
        .canvas-bg:active { cursor: grabbing; }
        .canvas-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.4); pointer-events: none;
        }
        .canvas-content {
            position: relative; z-index: 10; color: white; pointer-events: none; padding: 20px;
        }
        .canvas-content .eyebrow { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px; display: block; color: #eab308; }
        .canvas-content h1 { font-size: 2.5rem; margin: 0 0 10px 0; font-family: 'Outfit'; font-weight: 700; line-height: 1.1; }
        .canvas-content p { font-size: 1rem; margin: 0; max-width: 400px; opacity: 0.9; }
        
        /* Mobile aspect ratio */
        .canvas-container.is-mobile { width: 300px; margin: 0 auto; height: 500px; }
        .canvas-container.is-mobile .canvas-content h1 { font-size: 2rem; }
        
        .zoom-slider-wrap { margin-top: 15px; display: flex; align-items: center; gap: 10px; }
        .zoom-slider-wrap label { font-size: 0.85rem; font-weight: 600; color: #475569; margin: 0; }
        .zoom-slider { flex: 1; }
        .zoom-value { font-size: 0.85rem; color: #0b2559; font-weight: 700; width: 40px; text-align: right; }
        
        .btn { padding: 10px 20px; border-radius: 8px; font-weight: 500; cursor: pointer; border: none; transition: 0.2s; }
        .btn-primary { background: #0b2559; color: #fff; }
        .btn-primary:hover { background: #1e3a8a; }
        .btn-danger { background: #ef4444; color: #fff; }
        .actions-bar { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #e2e8f0; }
        
        .toast {
            position: fixed; bottom: 20px; right: 20px; background: #10b981; color: white;
            padding: 12px 24px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transform: translateY(100px); opacity: 0; transition: 0.3s; z-index: 9999;
        }
        .toast.show { transform: translateY(0); opacity: 1; }
        .toast.error { background: #ef4444; }
    </style>
</head>
<body>

<div class="dashboard-layout">
    <?php include __DIR__ . '/views/partials/admin_sidebar.php'; ?>
    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle"><i class="fas fa-bars"></i></button>
                <div class="breadcrumb"><i class="fas fa-image"></i> Page Banners WYSIWYG</div>
            </div>
        </header>
        
        <main class="dashboard-content">
            <div class="content-wrapper" style="max-width: 1400px; margin: 0 auto;">
                <div class="page-header">
                    <div>
                        <h1 style="color: #0b2559; margin: 0 0 5px 0;">Banner Editor</h1>
                        <p style="color: #64748b; margin: 0;">Visually resize and position your images exactly as they will appear.</p>
                    </div>
                </div>
                
                <div class="banner-editor-grid">
                    <div class="page-list-sidebar">
                        <div class="glass-card" style="padding: 15px; border-radius: 12px; background: #fff; border: 1px solid #e2e8f0;">
                            <h3 style="margin: 0 0 15px 0; font-size: 1.1rem; color: #0b2559;">Select Page</h3>
                            <div class="page-list">
                                <?php foreach ($pages as $slug => $name): ?>
                                    <a href="?page=<?= $slug ?>" class="<?= $slug === $pageSlug ? 'active' : '' ?>">
                                        <?= $name ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="banner-editor-main">
                        <div class="banner-cards" id="bannerCardsContainer">
                            <?php 
                            // Add empty template if no banners
                            if (empty($banners)) {
                                $banners[] = [
                                    'id' => '', 'sort_order' => 0, 'focal_x' => 50, 'focal_y' => 50, 'mobile_focal_x' => 50, 'mobile_focal_y' => 50,
                                    'zoom' => 100, 'mobile_zoom' => 100
                                ];
                            }
                            ?>
                            
                            <?php foreach ($banners as $index => $banner): ?>
                                <div class="banner-card" data-id="<?= $banner['id'] ?>" data-index="<?= $index ?>">
                                    <h3><?= empty($banner['id']) ? 'Primary Banner' : 'Banner ' . ($index + 1) ?></h3>
                                    
                                    <form class="banner-form" onsubmit="saveBanner(event, this)">
                                        <input type="hidden" name="id" value="<?= $banner['id'] ?>">
                                        <input type="hidden" name="page_slug" value="<?= htmlspecialchars($pageSlug) ?>">
                                        <input type="hidden" name="sort_order" value="<?= $banner['sort_order'] ?>">
                                        
                                        <!-- Hidden coordinates & zoom -->
                                        <input type="hidden" name="focal_x" class="val-desktop-x" value="<?= $banner['focal_x'] ?? 50 ?>">
                                        <input type="hidden" name="focal_y" class="val-desktop-y" value="<?= $banner['focal_y'] ?? 50 ?>">
                                        <input type="hidden" name="mobile_focal_x" class="val-mobile-x" value="<?= $banner['mobile_focal_x'] ?? 50 ?>">
                                        <input type="hidden" name="mobile_focal_y" class="val-mobile-y" value="<?= $banner['mobile_focal_y'] ?? 50 ?>">
                                        <input type="hidden" name="zoom" class="val-desktop-zoom" value="<?= $banner['zoom'] ?? 100 ?>">
                                        <input type="hidden" name="mobile_zoom" class="val-mobile-zoom" value="<?= $banner['mobile_zoom'] ?? 100 ?>">
                                        <input type="hidden" name="existing_image_path" value="<?= htmlspecialchars($banner['image_path'] ?? '') ?>">
                                        <input type="hidden" name="existing_mobile_image_path" value="<?= htmlspecialchars($banner['mobile_image_path'] ?? '') ?>">
                                        
                                        <div class="wysiwyg-layout">
                                            <!-- LEFT: Form Controls -->
                                            <div class="form-section">
                                                <div class="form-group">
                                                    <label>Eyebrow Text</label>
                                                    <input type="text" name="eyebrow" class="form-control bind-eyebrow" placeholder="e.g. WELCOME" value="<?= htmlspecialchars($banner['eyebrow'] ?? '') ?>" oninput="updatePreviewText(this, 'eyebrow')">
                                                </div>
                                                <div class="form-group">
                                                    <label>Main Title (Use &lt;br&gt; for line breaks)</label>
                                                    <input type="text" name="title" class="form-control bind-title" placeholder="e.g. Discover Sri Lanka" value="<?= htmlspecialchars($banner['title'] ?? '') ?>" oninput="updatePreviewText(this, 'title')">
                                                </div>
                                                <div class="form-group">
                                                    <label>Subtitle</label>
                                                    <textarea name="subtitle" class="form-control bind-subtitle" rows="3" oninput="updatePreviewText(this, 'subtitle')"><?= htmlspecialchars($banner['subtitle'] ?? '') ?></textarea>
                                                </div>
                                                
                                                <div class="form-group" style="margin-top:25px; padding-top:15px; border-top:1px dashed #cbd5e1;">
                                                    <label>Desktop Background Image</label>
                                                    <input type="file" name="image" accept="image/*" class="form-control" onchange="loadCanvasImage(this, 'desktop')">
                                                </div>
                                                <div class="form-group">
                                                    <label>Mobile Background Image (Optional)</label>
                                                    <input type="file" name="mobile_image" accept="image/*" class="form-control" onchange="loadCanvasImage(this, 'mobile')">
                                                </div>
                                            </div>
                                            
                                            <!-- RIGHT: WYSIWYG Canvas -->
                                            <div class="preview-section">
                                                <div class="preview-header">
                                                    <h4>Live Preview</h4>
                                                    <div class="device-toggles">
                                                        <button type="button" class="active btn-toggle-desktop" onclick="toggleDevice(this, 'desktop')"><i class="fas fa-desktop"></i></button>
                                                        <button type="button" class="btn-toggle-mobile" onclick="toggleDevice(this, 'mobile')"><i class="fas fa-mobile-alt"></i></button>
                                                    </div>
                                                </div>
                                                
                                                <!-- Desktop Canvas -->
                                                <div class="canvas-wrapper wrap-desktop">
                                                    <div class="canvas-container desktop-canvas">
                                                        <div class="canvas-bg" 
                                                             style="background-image: url('<?= htmlspecialchars($banner['image_path'] ?? '') ?>');
                                                                    background-position: <?= $banner['focal_x'] ?? 50 ?>% <?= $banner['focal_y'] ?? 50 ?>%;
                                                                    background-size: <?= ($banner['zoom'] ?? 100) == 100 ? 'cover' : ($banner['zoom'] ?? 100) . '%' ?>;"></div>
                                                        <div class="canvas-overlay"></div>
                                                        <div class="canvas-content">
                                                            <span class="eyebrow prev-eyebrow"><?= htmlspecialchars($banner['eyebrow'] ?? 'EYEBROW TEXT') ?></span>
                                                            <h1 class="prev-title"><?= ($banner['title'] ?? '') ? htmlspecialchars_decode($banner['title']) : 'Main Title' ?></h1>
                                                            <p class="prev-subtitle"><?= htmlspecialchars($banner['subtitle'] ?? 'Subtitle description goes here') ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="zoom-slider-wrap">
                                                        <label><i class="fas fa-search-plus"></i> Size:</label>
                                                        <input type="range" class="zoom-slider slider-desktop" min="100" max="300" value="<?= $banner['zoom'] ?? 100 ?>" oninput="updateZoom(this, 'desktop')">
                                                        <span class="zoom-value val-txt-desktop"><?= $banner['zoom'] ?? 100 ?>%</span>
                                                    </div>
                                                    <p style="font-size:0.8rem; color:#64748b; margin-top:5px; text-align:center;"><i class="fas fa-arrows-alt"></i> Drag the image to position it perfectly.</p>
                                                </div>
                                                
                                                <!-- Mobile Canvas -->
                                                <div class="canvas-wrapper wrap-mobile" style="display:none;">
                                                    <div class="canvas-container is-mobile mobile-canvas">
                                                        <div class="canvas-bg" 
                                                             style="background-image: url('<?= htmlspecialchars(!empty($banner['mobile_image_path']) ? $banner['mobile_image_path'] : ($banner['image_path'] ?? '')) ?>');
                                                                    background-position: <?= $banner['mobile_focal_x'] ?? 50 ?>% <?= $banner['mobile_focal_y'] ?? 50 ?>%;
                                                                    background-size: <?= ($banner['mobile_zoom'] ?? 100) == 100 ? 'cover' : ($banner['mobile_zoom'] ?? 100) . '%' ?>;"></div>
                                                        <div class="canvas-overlay"></div>
                                                        <div class="canvas-content">
                                                            <span class="eyebrow prev-eyebrow"><?= htmlspecialchars($banner['eyebrow'] ?? 'EYEBROW TEXT') ?></span>
                                                            <h1 class="prev-title"><?= ($banner['title'] ?? '') ? htmlspecialchars_decode($banner['title']) : 'Main Title' ?></h1>
                                                            <p class="prev-subtitle"><?= htmlspecialchars($banner['subtitle'] ?? 'Subtitle description goes here') ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="zoom-slider-wrap">
                                                        <label><i class="fas fa-search-plus"></i> Size:</label>
                                                        <input type="range" class="zoom-slider slider-mobile" min="100" max="300" value="<?= $banner['mobile_zoom'] ?? 100 ?>" oninput="updateZoom(this, 'mobile')">
                                                        <span class="zoom-value val-txt-mobile"><?= $banner['mobile_zoom'] ?? 100 ?>%</span>
                                                    </div>
                                                    <p style="font-size:0.8rem; color:#64748b; margin-top:5px; text-align:center;"><i class="fas fa-arrows-alt"></i> Drag the image to position it perfectly.</p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="actions-bar">
                                            <?php if (!empty($banner['id'])): ?>
                                                <button type="button" class="btn btn-danger" onclick="deleteBanner(<?= $banner['id'] ?>, this)"><i class="far fa-trash-alt"></i> Delete</button>
                                            <?php else: ?>
                                                <div></div> <!-- spacer -->
                                            <?php endif; ?>
                                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Banner</button>
                                        </div>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                            
                            <?php if ($pageSlug === 'home' && !empty($banners[0]['id'])): ?>
                                <button type="button" class="add-banner-btn" onclick="window.location.reload()">
                                    <i class="fas fa-plus-circle"></i> Add Another Banner Slide
                                </button>
                            <?php endif; ?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<div class="toast" id="toast">Saved successfully!</div>

<script>
function showToast(message, isError = false) {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.className = 'toast' + (isError ? ' error' : '') + ' show';
    setTimeout(() => { toast.classList.remove('show'); }, 3000);
}

// Live Text Updates
function updatePreviewText(input, type) {
    const card = input.closest('.banner-card');
    let val = input.value;
    if (type === 'title') {
        // Decode simple <br> for preview
        const decoded = val ? val : 'Main Title';
        card.querySelectorAll('.prev-title').forEach(el => el.innerHTML = decoded);
    } else if (type === 'eyebrow') {
        card.querySelectorAll('.prev-eyebrow').forEach(el => el.textContent = val || 'EYEBROW TEXT');
    } else if (type === 'subtitle') {
        card.querySelectorAll('.prev-subtitle').forEach(el => el.textContent = val || 'Subtitle description goes here');
    }
}

// Device Toggle
function toggleDevice(btn, device) {
    const section = btn.closest('.preview-section');
    section.querySelectorAll('.device-toggles button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    
    if (device === 'desktop') {
        section.querySelector('.wrap-desktop').style.display = 'block';
        section.querySelector('.wrap-mobile').style.display = 'none';
    } else {
        section.querySelector('.wrap-desktop').style.display = 'none';
        section.querySelector('.wrap-mobile').style.display = 'block';
    }
}

// Load Local Image to Canvas
function loadCanvasImage(input, device) {
    const card = input.closest('.banner-card');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const canvasBg = card.querySelector(`.${device}-canvas .canvas-bg`);
            canvasBg.style.backgroundImage = 'url(' + e.target.result + ')';
            canvasBg.style.borderStyle = 'solid';
            
            // Auto fallback mobile to desktop if no mobile is set yet
            if (device === 'desktop') {
                const mobileInput = card.querySelector('input[name="mobile_image"]');
                if (!mobileInput.files || mobileInput.files.length === 0) {
                     const mobileBg = card.querySelector('.mobile-canvas .canvas-bg');
                     if (!mobileBg.style.backgroundImage || mobileBg.style.backgroundImage === 'url("")') {
                         mobileBg.style.backgroundImage = 'url(' + e.target.result + ')';
                     }
                }
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Zoom Slider Logic
function updateZoom(slider, device) {
    const card = slider.closest('.banner-card');
    const val = slider.value;
    card.querySelector(`.val-txt-${device}`).textContent = val + '%';
    card.querySelector(`.val-${device}-zoom`).value = val;
    const bgSize = val == 100 ? 'cover' : val + '%';
    card.querySelector(`.${device}-canvas .canvas-bg`).style.backgroundSize = bgSize;
}

// Draggable Background Logic (The WYSIWYG Magic)
document.querySelectorAll('.canvas-bg').forEach(bg => {
    let isDragging = false;
    let startX, startY;
    let startPosX, startPosY;

    bg.addEventListener('mousedown', function(e) {
        isDragging = true;
        startX = e.clientX;
        startY = e.clientY;
        
        // Parse current background-position
        const computed = window.getComputedStyle(bg).backgroundPosition; // e.g. "50% 50%" or "10px 20px"
        // It's safer to read from the hidden inputs since we explicitly set them as percentages
        const card = bg.closest('.banner-card');
        const isMobile = bg.closest('.canvas-container').classList.contains('is-mobile');
        const prefix = isMobile ? 'mobile_' : '';
        
        startPosX = parseFloat(card.querySelector(`input[name="${prefix}focal_x"]`).value) || 50;
        startPosY = parseFloat(card.querySelector(`input[name="${prefix}focal_y"]`).value) || 50;
        
        e.preventDefault(); // prevent image drag
    });

    window.addEventListener('mousemove', function(e) {
        if (!isDragging) return;
        
        const dx = e.clientX - startX;
        const dy = e.clientY - startY;
        
        const rect = bg.getBoundingClientRect();
        
        // Convert pixel drag to percentage shift based on container size
        // Note: Dragging right (positive dx) means we want the focal point to move left (negative %)
        // The sensitivity can be tweaked. Using container width is a safe bet.
        const sensitivity = 0.5;
        let newX = startPosX - (dx / rect.width * 100 * sensitivity);
        let newY = startPosY - (dy / rect.height * 100 * sensitivity);
        
        newX = Math.max(0, Math.min(100, newX));
        newY = Math.max(0, Math.min(100, newY));
        
        bg.style.backgroundPosition = `${newX}% ${newY}%`;
        
        const card = bg.closest('.banner-card');
        const isMobile = bg.closest('.canvas-container').classList.contains('is-mobile');
        const prefix = isMobile ? 'mobile_' : '';
        
        card.querySelector(`input[name="${prefix}focal_x"]`).value = newX;
        card.querySelector(`input[name="${prefix}focal_y"]`).value = newY;
    });

    window.addEventListener('mouseup', function() {
        isDragging = false;
    });
});


function saveBanner(event, form) {
    event.preventDefault();
    const formData = new FormData(form);
    formData.append('action', 'save');
    
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    submitBtn.disabled = true;
    
    fetch('admin_api_page_banners.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast('Banner saved successfully!');
            form.querySelector('input[name="id"]').value = data.id;
        } else {
            showToast(data.error || 'Failed to save', true);
        }
    })
    .catch(err => {
        showToast('Network error', true);
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

function deleteBanner(id, btn) {
    if (!confirm('Are you sure you want to delete this banner?')) return;
    
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', id);
    
    fetch('admin_api_page_banners.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            btn.closest('.banner-card').remove();
            showToast('Banner deleted');
        } else {
            showToast(data.error || 'Delete failed', true);
        }
    });
}
</script>

</body>
</html>
