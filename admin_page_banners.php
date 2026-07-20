<?php
declare(strict_types=1);

require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/helpers/BannerRegistry.php';
require_once __DIR__ . '/dal/PageBannerDAL.php';

if (empty($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'ADMIN') {
    header('Location: login.php');
    exit;
}
if (empty($_SESSION['banner_csrf'])) $_SESSION['banner_csrf'] = bin2hex(random_bytes(32));

$pages = BannerRegistry::pages();
$groups = BannerRegistry::groups();
$pageKey = isset($pages[$_GET['page'] ?? '']) ? (string)$_GET['page'] : 'home';
$adminName = $_SESSION['user_name'] ?? 'Administrator';
global $pdo;
$dal = new PageBannerDAL($pdo);
$statuses = $dal->statuses();
$registryJson = json_encode([
    'pages' => $pages,
    'groups' => $groups,
    'animations' => BannerRegistry::animationPresets(),
    'welcomeModes' => BannerRegistry::welcomeModes(),
    'pageKey' => $pageKey,
    'csrf' => $_SESSION['banner_csrf'],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

function bannerAdminStatus(array $statuses, string $key): string {
    $row = $statuses[$key]['global'] ?? null;
    if (!$row) return 'default';
    return !empty($row['has_published']) ? 'published' : 'draft';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/views/partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Banner Studio - Vandila Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/dashboard.css') : 'assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/banner-editor.css') : 'assets/css/banner-editor.css') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/css/banner-editor-focus.css') : 'assets/css/banner-editor-focus.css') ?>">
</head>
<body class="banner-studio-page">
<div class="dashboard-layout">
    <?php include __DIR__ . '/views/partials/admin_sidebar.php'; ?>
    <div class="main-area banner-studio-main">
        <header class="topbar banner-studio-topbar">
            <div class="topbar-left"><button class="menu-toggle" type="button"><i class="fas fa-bars"></i></button><div class="breadcrumb"><i class="far fa-image"></i> Banner Studio / <span><?= htmlspecialchars($pages[$pageKey]['label']) ?></span></div></div>
            <div class="topbar-right"><span class="banner-user"><i class="far fa-user-circle"></i><?= htmlspecialchars($adminName) ?></span></div>
        </header>

        <main class="banner-studio" id="bannerStudio" data-page-key="<?= htmlspecialchars($pageKey) ?>">
            <aside class="banner-page-panel">
                <div class="banner-panel-title"><span><i class="fas fa-layer-group"></i> Pages</span><span class="status-dot" title="Published configurations are shown in green"></span></div>
                <label class="page-search"><i class="fas fa-search"></i><input type="search" id="pageSearch" placeholder="Search pages"></label>
                <nav class="banner-page-list" id="bannerPageList">
                    <?php foreach ($groups as $groupKey => $groupLabel): ?>
                        <?php $groupPages = array_filter($pages, static fn($page) => $page['group'] === $groupKey); if (!$groupPages) continue; ?>
                        <section data-page-group>
                            <h3><?= htmlspecialchars($groupLabel) ?></h3>
                            <?php foreach ($groupPages as $key => $page): $status = bannerAdminStatus($statuses, $key); ?>
                                <a href="?page=<?= urlencode($key) ?>" data-page-link data-search="<?= htmlspecialchars(strtolower($page['label'] . ' ' . $groupLabel)) ?>" class="<?= $key === $pageKey ? 'active' : '' ?>">
                                    <span><?= htmlspecialchars($page['label']) ?></span>
                                    <small class="page-status <?= $status ?>" title="<?= ucfirst($status) ?>"><?= $status === 'published' ? '<i class="fas fa-check"></i>' : ($status === 'draft' ? '<i class="fas fa-pen"></i>' : '<i class="fas fa-rotate-left"></i>') ?></small>
                                </a>
                            <?php endforeach; ?>
                        </section>
                    <?php endforeach; ?>
                </nav>
            </aside>

            <section class="banner-workspace">
                <header class="studio-heading">
                    <div><span class="studio-eyebrow">Visual page builder</span><h1><?= htmlspecialchars($pages[$pageKey]['label']) ?> Banner</h1><p>Edit the real page banner non-destructively, then save a draft or publish it.</p></div>
                    <div class="editor-state"><span id="saveState" class="is-clean"><i class="fas fa-circle"></i> Saved</span><span id="publishState">Using default</span></div>
                </header>

                <div class="banner-toolbar" role="toolbar" aria-label="Banner editor actions">
                    <div class="toolbar-group primary-actions">
                        <button type="button" data-action="save"><i class="far fa-save"></i><span>Save Draft</span></button>
                        <button type="button" class="publish" data-action="publish"><i class="fas fa-cloud-arrow-up"></i><span>Publish</span></button>
                        <button type="button" data-action="open-preview"><i class="fas fa-arrow-up-right-from-square"></i><span>Open Page</span></button>
                    </div>
                    <div class="toolbar-group">
                        <button type="button" data-action="undo" title="Undo (Ctrl+Z)"><i class="fas fa-rotate-left"></i></button>
                        <button type="button" data-action="redo" title="Redo (Ctrl+Y)"><i class="fas fa-rotate-right"></i></button>
                        <button type="button" data-action="restore-published" title="Restore published"><i class="fas fa-clock-rotate-left"></i></button>
                        <button type="button" data-action="reset" title="Restore system default"><i class="fas fa-eraser"></i></button>
                        <button type="button" data-action="duplicate" title="Duplicate configuration"><i class="far fa-copy"></i></button>
                    </div>
                    <div class="toolbar-group device-toolbar" aria-label="Preview device">
                        <button type="button" class="active" data-device="desktop" title="Desktop"><i class="fas fa-desktop"></i></button>
                        <button type="button" data-device="tablet" title="Tablet"><i class="fas fa-tablet-screen-button"></i></button>
                        <button type="button" data-device="mobile" title="Mobile"><i class="fas fa-mobile-screen"></i></button>
                    </div>
                    <div class="toolbar-group">
                        <button type="button" data-action="zoom-out" title="Zoom out"><i class="fas fa-magnifying-glass-minus"></i></button>
                        <button type="button" data-action="fit" title="Fit canvas"><span>Fit</span></button>
                        <button type="button" data-action="zoom-in" title="Zoom in"><i class="fas fa-magnifying-glass-plus"></i></button>
                        <button type="button" data-toggle="grid" title="Grid"><i class="fas fa-border-all"></i></button>
                        <button type="button" data-toggle="safe" title="Safe area"><i class="fas fa-vector-square"></i></button>
                        <button type="button" data-action="focus-preview" title="Open distraction-free full-window preview"><i class="fas fa-expand"></i></button>
                        <button type="button" data-action="replay" title="Replay animation"><i class="fas fa-play"></i></button>
                    </div>
                </div>

                <div class="entity-bar" id="entityBar" hidden>
                    <label><span>Configuration scope</span><select id="entityScope"><option value="global">Global default</option><option value="entity">Specific item override</option></select></label>
                    <label id="entitySelectWrap" hidden><span>Select item</span><select id="entitySelect"></select></label>
                    <p><i class="fas fa-circle-info"></i> An item override falls back to the global banner until it is published.</p>
                </div>

                <div class="workspace-grid">
                    <aside class="control-panel" id="controlPanel">
                        <div class="slide-strip-wrap">
                            <div class="slide-strip-heading"><strong>Slides</strong><div class="slide-heading-actions"><button type="button" class="remove-slide-button" id="removeSlideButton" data-action="delete-slide" title="Remove the selected slide"><i class="fas fa-trash"></i> Remove</button><button type="button" data-action="add-slide"><i class="fas fa-plus"></i> Add</button></div></div>
                            <div class="slide-strip" id="slideStrip"></div>
                        </div>

                        <details open data-panel="content"><summary><span><i class="fas fa-font"></i> Content</span><i class="fas fa-chevron-down"></i></summary><div class="panel-body">
                            <label class="switch-row"><span>Eyebrow</span><input type="checkbox" data-slide-path="elements.eyebrow.enabled"></label>
                            <label><span>Eyebrow text</span><input type="text" data-slide-path="elements.eyebrow.content" maxlength="500"></label>
                            <label><span>Heading line 1</span><input type="text" data-slide-path="elements.heading_1.content" maxlength="500"></label>
                            <label class="switch-row"><span>Highlighted line</span><input type="checkbox" data-slide-path="elements.heading_2.enabled"></label>
                            <label><span>Heading line 2</span><input type="text" data-slide-path="elements.heading_2.content" maxlength="500"></label>
                            <label><span>Description</span><textarea rows="4" data-slide-path="elements.description.content" maxlength="1500"></textarea></label>
                            <div class="field-pair"><label class="switch-row"><span>Primary button</span><input type="checkbox" data-slide-path="elements.primary_button.enabled"></label><label class="switch-row"><span>Secondary</span><input type="checkbox" data-slide-path="elements.secondary_button.enabled"></label></div>
                            <div class="field-pair"><label><span>Primary label</span><input type="text" data-slide-path="elements.primary_button.label"></label><label><span>Primary URL</span><input type="text" data-slide-path="elements.primary_button.url"></label></div>
                            <div class="field-pair"><label><span>Secondary label</span><input type="text" data-slide-path="elements.secondary_button.label"></label><label><span>Secondary URL</span><input type="text" data-slide-path="elements.secondary_button.url"></label></div>
                            <div class="field-pair"><label><span>Primary icon class</span><input type="text" data-slide-path="elements.primary_button.icon" placeholder="fas fa-arrow-right"></label><label><span>Icon position</span><select data-slide-path="elements.primary_button.icon_position"><option>right</option><option>left</option></select></label></div>
                            <div class="field-pair"><label class="switch-row"><span>Primary new tab</span><input type="checkbox" data-slide-path="elements.primary_button.new_tab"></label><label class="switch-row"><span>Secondary new tab</span><input type="checkbox" data-slide-path="elements.secondary_button.new_tab"></label></div>
                            <fieldset><legend>Primary button style</legend><div class="field-pair"><label><span>Background</span><input type="color" data-slide-path="elements.primary_button.style.background" data-empty-color></label><label><span>Text colour</span><input type="color" data-slide-path="elements.primary_button.style.color" data-empty-color></label></div><div class="field-pair"><label><span>Border</span><input type="color" data-slide-path="elements.primary_button.style.border" data-empty-color></label><label><span>Radius (0 = inherit)</span><input type="number" min="0" max="100" data-slide-path="elements.primary_button.style.radius"></label></div></fieldset>
                            <fieldset><legend>Secondary button style</legend><div class="field-pair"><label><span>Background</span><input type="color" data-slide-path="elements.secondary_button.style.background" data-empty-color></label><label><span>Text colour</span><input type="color" data-slide-path="elements.secondary_button.style.color" data-empty-color></label></div><div class="field-pair"><label><span>Border</span><input type="color" data-slide-path="elements.secondary_button.style.border" data-empty-color></label><label><span>Radius (0 = inherit)</span><input type="number" min="0" max="100" data-slide-path="elements.secondary_button.style.radius"></label></div></fieldset>
                        </div></details>

                        <details open data-panel="background"><summary><span><i class="far fa-image"></i> Background</span><i class="fas fa-chevron-down"></i></summary><div class="panel-body">
                            <div class="upload-row"><label><span>Desktop image</span><input type="file" accept="image/jpeg,image/png,image/webp" data-upload="desktop"></label><button type="button" data-action="remove-desktop" title="Remove"><i class="fas fa-trash"></i></button></div>
                            <div class="image-meta" id="desktopImageMeta">Uses the existing page fallback until an image is uploaded.</div>
                            <div class="upload-row"><label><span>Mobile image <em>optional</em></span><input type="file" accept="image/jpeg,image/png,image/webp" data-upload="mobile"></label><button type="button" data-action="remove-mobile" title="Remove"><i class="fas fa-trash"></i></button></div>
                            <div class="crop-stage" id="cropStage" aria-label="Drag image to reposition; click to set focal point"><div class="crop-image"></div><div class="crop-crosshair"></div><span>Drag to reposition · click to set focal point</span></div>
                            <div class="field-pair"><label><span>Fit</span><select data-slide-path="image.fit"><option>cover</option><option>contain</option><option>fill</option><option>custom</option></select></label><label><span>Zoom <output data-output="image.zoom"></output></span><input type="range" min="50" max="300" data-slide-path="image.zoom"></label></div>
                            <div class="field-pair"><label><span>Position X</span><input type="range" min="0" max="100" data-slide-path="image.position_x"></label><label><span>Position Y</span><input type="range" min="0" max="100" data-slide-path="image.position_y"></label></div>
                            <div class="field-pair"><label><span>Brightness</span><input type="range" min="20" max="180" data-path="settings.background.brightness"></label><label><span>Contrast</span><input type="range" min="20" max="180" data-path="settings.background.contrast"></label></div>
                            <div class="field-pair"><label><span>Saturation</span><input type="range" min="0" max="200" data-path="settings.background.saturation"></label><label><span>Blur</span><input type="range" min="0" max="16" step="0.5" data-path="settings.background.blur"></label></div>
                            <label><span>Alt text</span><input type="text" data-slide-path="image_alt" maxlength="255"></label>
                            <label><span>Image attribution</span><input type="text" data-slide-path="image_attribution" maxlength="255"></label>
                            <div class="button-row"><button type="button" data-action="reset-image"><i class="fas fa-crosshairs"></i> Reset position</button><button type="button" data-action="flip-image"><i class="fas fa-arrows-left-right"></i> Flip</button></div>
                        </div></details>

                        <details data-panel="layout"><summary><span><i class="fas fa-ruler-combined"></i> Layout & overlay</span><i class="fas fa-chevron-down"></i></summary><div class="panel-body">
                            <div class="field-pair"><label><span>Alignment</span><select data-path="settings.content.align"><option>left</option><option>center</option><option>right</option></select></label><label><span>Vertical</span><select data-path="settings.content.vertical"><option>top</option><option>middle</option><option>bottom</option></select></label></div>
                            <label><span>Content width</span><input type="range" min="280" max="1400" step="10" data-path="settings.content.max_width"></label>
                            <div class="field-pair"><label><span>X offset %</span><input type="number" min="-40" max="40" data-path="settings.content.x"></label><label><span>Y offset %</span><input type="number" min="-40" max="40" data-path="settings.content.y"></label></div>
                            <div class="field-pair"><label><span>Desktop height</span><input type="number" min="0" max="1400" data-path="settings.height.desktop" placeholder="Inherited"></label><label><span>Element gap</span><input type="number" min="0" max="80" data-path="settings.content.gap"></label></div>
                            <div class="field-pair"><label><span>Overlay colour</span><input type="color" data-path="settings.overlay.color"></label><label><span>Opacity</span><input type="range" min="0" max="95" data-path="settings.overlay.opacity"></label></div>
                            <label><span>Overlay gradient</span><input type="text" data-path="settings.overlay.gradient" placeholder="linear-gradient(...)"></label>
                            <label><span>Vignette</span><input type="range" min="0" max="100" data-path="settings.overlay.vignette"></label>
                        </div></details>

                        <details data-panel="typography"><summary><span><i class="fas fa-text-height"></i> Typography</span><i class="fas fa-chevron-down"></i></summary><div class="panel-body">
                            <?php foreach (['eyebrow'=>'Eyebrow','heading_1'=>'Heading line 1','heading_2'=>'Highlighted line','description'=>'Description'] as $elementKey => $elementLabel): ?>
                            <fieldset><legend><?= htmlspecialchars($elementLabel) ?></legend><div class="field-pair"><label><span>Colour</span><input type="color" data-slide-path="elements.<?= $elementKey ?>.style.color" data-empty-color></label><label><span>Font</span><select data-slide-path="elements.<?= $elementKey ?>.style.font"><option value="">Inherit</option><option>Outfit</option><option>Cormorant Garamond</option><option>Georgia</option><option>Arial</option></select></label></div><div class="field-pair"><label><span>Size (0 = inherit)</span><input type="number" min="0" max="180" data-slide-path="elements.<?= $elementKey ?>.style.size"></label><label><span>Weight</span><input type="number" min="0" max="900" step="100" data-slide-path="elements.<?= $elementKey ?>.style.weight"></label></div></fieldset>
                            <?php endforeach; ?>
                        </div></details>

                        <details data-panel="animation"><summary><span><i class="fas fa-wand-magic-sparkles"></i> Animation</span><i class="fas fa-chevron-down"></i></summary><div class="panel-body">
                            <label><span>Background effect</span><select data-path="settings.background.effect"><option value="none">None</option><option value="slow-pan">Slow pan</option><option value="ken-burns">Ken Burns zoom</option><option value="parallax">Subtle parallax</option><option value="mouse-depth">Mouse depth</option><option value="gradient-motion">Gradient movement</option><option value="particles">Floating particles</option></select></label>
                            <?php foreach (['eyebrow'=>'Eyebrow','heading_1'=>'Heading line 1','heading_2'=>'Highlighted line','description'=>'Description','primary_button'=>'Primary button','secondary_button'=>'Secondary button'] as $elementKey => $elementLabel): ?>
                            <fieldset><legend><?= htmlspecialchars($elementLabel) ?></legend><div class="field-pair"><label><span>Preset</span><select data-animation-select data-slide-path="elements.<?= $elementKey ?>.animation.preset"></select></label><label><span>Delay ms</span><input type="number" min="0" max="5000" step="50" data-slide-path="elements.<?= $elementKey ?>.animation.delay"></label></div><div class="field-pair"><label><span>Duration ms</span><input type="number" min="100" max="5000" step="50" data-slide-path="elements.<?= $elementKey ?>.animation.duration"></label><label class="switch-row"><span>Disable mobile</span><input type="checkbox" data-slide-path="elements.<?= $elementKey ?>.animation.disable_mobile"></label></div></fieldset>
                            <?php endforeach; ?>
                        </div></details>

                        <details data-panel="responsive"><summary><span><i class="fas fa-mobile-screen"></i> Responsive</span><i class="fas fa-chevron-down"></i></summary><div class="panel-body">
                            <p class="panel-note">Desktop values inherit to tablet and mobile unless overridden here.</p>
                            <div class="field-pair"><label><span>Tablet height</span><input type="number" min="0" max="1200" data-path="settings.height.tablet" placeholder="Inherit"></label><label><span>Mobile height</span><input type="number" min="0" max="1000" data-path="settings.height.mobile" placeholder="Inherit"></label></div>
                            <div class="field-pair"><label><span>Mobile X</span><input type="range" min="0" max="100" data-slide-path="image.mobile_position_x"></label><label><span>Mobile Y</span><input type="range" min="0" max="100" data-slide-path="image.mobile_position_y"></label></div>
                            <label><span>Mobile zoom</span><input type="range" min="50" max="300" data-slide-path="image.mobile_zoom"></label>
                            <div class="field-pair"><label class="switch-row"><span>Primary full-width</span><input type="checkbox" data-slide-path="elements.primary_button.mobile_full_width"></label><label class="switch-row"><span>Secondary full-width</span><input type="checkbox" data-slide-path="elements.secondary_button.mobile_full_width"></label></div>
                        </div></details>

                        <details data-panel="slideshow"><summary><span><i class="fas fa-images"></i> Slideshow & schedule</span><i class="fas fa-chevron-down"></i></summary><div class="panel-body">
                            <label><span>Banner mode</span><select data-path="banner_mode"><option value="single">Single banner</option><option value="slideshow">Slideshow</option></select></label>
                            <div class="field-pair"><label class="switch-row"><span>Autoplay</span><input type="checkbox" data-path="settings.slideshow.autoplay"></label><label><span>Interval ms</span><input type="number" min="2500" max="30000" step="100" data-path="settings.slideshow.interval"></label></div>
                            <div class="field-pair"><label><span>Transition</span><select data-path="settings.slideshow.transition"><option>fade</option><option>crossfade</option><option>slide</option><option>soft-zoom</option><option>mask</option></select></label><label><span>Duration ms</span><input type="number" min="200" max="5000" data-path="settings.slideshow.duration"></label></div>
                            <div class="field-pair"><label><span>Schedule start</span><input type="datetime-local" data-slide-path="schedule_start"></label><label><span>Schedule end</span><input type="datetime-local" data-slide-path="schedule_end"></label></div>
                            <div class="button-row"><button type="button" data-action="move-slide-left"><i class="fas fa-arrow-left"></i> Earlier</button><button type="button" data-action="move-slide-right">Later <i class="fas fa-arrow-right"></i></button><button type="button" data-action="duplicate-slide"><i class="far fa-copy"></i> Duplicate</button><button type="button" data-action="set-default-slide"><i class="fas fa-star"></i> Default</button><button type="button" class="danger" data-action="delete-slide"><i class="fas fa-trash"></i></button></div>
                        </div></details>

                        <details data-panel="welcome"><summary><span><i class="fas fa-door-open"></i> Welcome effect</span><i class="fas fa-chevron-down"></i></summary><div class="panel-body">
                            <label><span>Page-opening mode</span><select data-welcome-select data-path="settings.welcome.mode"></select></label>
                            <div class="field-pair"><label><span>Duration ms</span><input type="number" min="200" max="5000" data-path="settings.welcome.duration"></label><label><span>Delay ms</span><input type="number" min="0" max="3000" data-path="settings.welcome.delay"></label></div>
                            <label><span>Play frequency</span><select data-path="settings.welcome.frequency"><option value="every_visit">Every visit</option><option value="session">Once per session</option><option value="visitor">Once per visitor</option></select></label>
                            <div class="field-pair"><label class="switch-row"><span>Show logo</span><input type="checkbox" data-path="settings.welcome.show_logo"></label><label class="switch-row"><span>Show skip</span><input type="checkbox" data-path="settings.welcome.show_skip"></label></div>
                            <label class="switch-row"><span>Disable on mobile</span><input type="checkbox" data-path="settings.welcome.disable_mobile"></label>
                        </div></details>

                        <details data-panel="history"><summary><span><i class="fas fa-clock-rotate-left"></i> Revision history</span><i class="fas fa-chevron-down"></i></summary><div class="panel-body"><div id="revisionList" class="revision-list"><p class="panel-note">No revisions yet.</p></div></div></details>
                    </aside>

                    <section class="preview-panel" id="previewPanel">
                        <header class="preview-panel-header">
                            <div><strong>Live page preview</strong><span id="previewAddress"></span></div>
                            <div class="preview-header-actions">
                                <span id="previewSize">1366 × 768</span><span id="previewZoomLevel">100%</span>
                                <button type="button" data-action="zoom-out" title="Zoom out"><i class="fas fa-magnifying-glass-minus"></i></button>
                                <button type="button" data-action="fit" title="Fit page to preview"><span>Fit</span></button>
                                <button type="button" data-action="zoom-in" title="Zoom in"><i class="fas fa-magnifying-glass-plus"></i></button>
                                <select id="focusDevice" aria-label="Preview device"><option value="desktop">Desktop</option><option value="tablet">Tablet</option><option value="mobile">Mobile</option></select>
                                <button type="button" data-action="replay" title="Replay banner animation"><i class="fas fa-play"></i></button>
                                <button type="button" data-action="refresh-preview" title="Reload preview"><i class="fas fa-rotate"></i></button>
                                <button type="button" class="full-window-button" data-action="focus-preview" title="Open preview in full window"><i class="fas fa-up-right-and-down-left-from-center"></i><span>Full Window</span></button>
                                <button type="button" class="exit-focus-button" data-action="exit-focus" title="Exit full-window preview"><i class="fas fa-compress"></i><span>Exit</span></button>
                            </div>
                        </header>
                        <div class="preview-viewport" id="previewViewport" data-device="desktop">
                            <div class="preview-grid" aria-hidden="true"></div><div class="preview-safe" aria-hidden="true"></div>
                            <div class="preview-canvas" id="previewCanvas"><iframe id="bannerPreview" title="Real public page banner preview" loading="eager"></iframe></div>
                        </div>
                        <div class="preview-help"><span><i class="fas fa-bolt"></i> Changes update instantly without publishing.</span><span><i class="fas fa-universal-access"></i> Reduced-motion visitors receive a simplified experience.</span></div>
                    </section>
                </div>
            </section>
        </main>
    </div>
</div>

<div class="banner-toast" id="bannerToast" role="status" aria-live="polite"></div>
<div class="studio-loading" id="studioLoading"><i class="fas fa-circle-notch fa-spin"></i><span>Loading banner editor…</span></div>
<script>window.VandilaBannerEditorBootstrap = <?= $registryJson ?>;</script>
<script src="<?= htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/js/banner-editor.js') : 'assets/js/banner-editor.js') ?>" defer></script>
</body>
</html>
