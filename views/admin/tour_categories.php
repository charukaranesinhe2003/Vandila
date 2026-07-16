<?php
$current_page = 'admin_tour_categories.php';
$adminName = $_SESSION['user_name'] ?? 'Administrator';
$editing = is_array($editCategory ?? null);
$value = static function (string $key, $default = '') use ($editCategory, $editing) {
    return $editing ? ($editCategory[$key] ?? $default) : $default;
};
$e = static function ($text) { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); };
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include __DIR__ . '/../partials/favicon.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Categories - Vandila Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=<?= filemtime(__DIR__ . '/../../assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="assets/css/admin-tour-categories.css?v=<?= filemtime(__DIR__ . '/../../assets/css/admin-tour-categories.css') ?>">
</head>
<body>
<div class="dashboard-layout">
    <?php include __DIR__ . '/../partials/admin_sidebar.php'; ?>
    <div class="main-area">
        <header class="category-topbar">
            <div class="category-title-wrap">
                <button class="menu-toggle" type="button" aria-label="Open navigation"><i class="fas fa-bars"></i></button>
                <a class="back-button" href="admin_tours.php" aria-label="Back to tours"><i class="fas fa-arrow-left"></i></a>
                <div><span class="eyebrow">TOUR SETTINGS</span><h1>Tour Categories</h1><p>One source for the tour editor and public filter bar.</p></div>
            </div>
            <a href="tours.php" target="_blank" rel="noopener" class="btn btn-light"><i class="far fa-eye"></i> Preview Tours</a>
        </header>

        <main class="category-page">
            <?php if (!empty($_GET['success'])): ?><div class="notice notice--success"><i class="fas fa-check-circle"></i><?= $e($_GET['success']) ?></div><?php endif; ?>
            <?php if (!empty($_GET['error'])): ?><div class="notice notice--error"><i class="fas fa-exclamation-circle"></i><?= $e($_GET['error']) ?></div><?php endif; ?>

            <section class="category-summary">
                <div><span>Categories</span><strong><?= count($categories) ?></strong></div>
                <div><span>Visible on website</span><strong><?= count(array_filter($categories, fn($row) => !empty($row['is_active']))) ?></strong></div>
                <div><span>Assigned tours</span><strong><?= array_sum(array_column($categories, 'tour_count')) ?></strong></div>
            </section>

            <div class="category-layout">
                <section class="category-card category-form-card">
                    <div class="card-heading"><span class="heading-icon"><i class="fas <?= $editing ? 'fa-pen' : 'fa-plus' ?>"></i></span><div><h2><?= $editing ? 'Edit category' : 'Add category' ?></h2><p><?= $editing ? 'Changes appear across the admin and website immediately.' : 'Create a new option for tours and public filtering.' ?></p></div></div>
                    <form method="post" class="category-form">
                        <input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="category_action" value="<?= $editing ? 'update' : 'create' ?>">
                        <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int)$editCategory['id'] ?>"><?php endif; ?>
                        <label>Category name <em>Required</em><input name="name" value="<?= $e($value('name')) ?>" maxlength="100" required placeholder="e.g. Food & Culinary"></label>
                        <label>URL slug <span>Optional</span><input name="slug" value="<?= $e($value('slug')) ?>" maxlength="120" placeholder="Generated from the name"></label>
                        <div class="two-fields">
                            <label>Font Awesome icon<input name="icon_class" value="<?= $e($value('icon_class', 'fas fa-map-marked-alt')) ?>" maxlength="80" data-icon-input></label>
                            <label>Display order<input type="number" name="sort_order" value="<?= (int)$value('sort_order', 10) ?>" min="0" step="1"></label>
                        </div>
                        <div class="icon-preview"><span data-icon-preview><i class="<?= $e($value('icon_class', 'fas fa-map-marked-alt')) ?>"></i></span><div><strong>Filter preview</strong><small>The icon is shown beside the category name.</small></div></div>
                        <label class="visibility-toggle"><input type="checkbox" name="is_active" value="1" <?= (!$editing || !empty($editCategory['is_active'])) ? 'checked' : '' ?>><span></span><div><strong>Show on public tour page</strong><small>Hidden categories remain assigned to existing tours.</small></div></label>
                        <div class="form-actions">
                            <?php if ($editing): ?><a href="admin_tour_categories.php" class="btn btn-light">Cancel</a><?php endif; ?>
                            <button class="btn btn-primary" type="submit"><i class="fas fa-save"></i> <?= $editing ? 'Save Changes' : 'Add Category' ?></button>
                        </div>
                    </form>
                </section>

                <section class="category-card category-list-card">
                    <div class="card-heading"><span class="heading-icon"><i class="fas fa-layer-group"></i></span><div><h2>Current categories</h2><p>Ordered exactly as they appear in the public filter bar.</p></div></div>
                    <div class="category-list">
                        <?php foreach ($categories as $category): ?>
                            <article class="category-row<?= empty($category['is_active']) ? ' is-hidden' : '' ?>">
                                <span class="category-icon"><i class="<?= $e($category['icon_class']) ?>"></i></span>
                                <div class="category-info"><div><strong><?= $e($category['name']) ?></strong><?php if (empty($category['is_active'])): ?><span class="status hidden">Hidden</span><?php else: ?><span class="status">Visible</span><?php endif; ?></div><small>/<?= $e($category['slug']) ?> · Order <?= (int)$category['sort_order'] ?></small></div>
                                <span class="tour-count"><strong><?= (int)$category['tour_count'] ?></strong> tour<?= (int)$category['tour_count'] === 1 ? '' : 's' ?></span>
                                <div class="row-actions">
                                    <a href="admin_tour_categories.php?edit=<?= (int)$category['id'] ?>" aria-label="Edit <?= $e($category['name']) ?>"><i class="fas fa-pen"></i></a>
                                    <form method="post" onsubmit="return confirm('Delete this category?');">
                                        <input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token']) ?>"><input type="hidden" name="category_action" value="delete"><input type="hidden" name="id" value="<?= (int)$category['id'] ?>">
                                        <button type="submit" aria-label="Delete <?= $e($category['name']) ?>" <?= (int)$category['tour_count'] > 0 ? 'disabled title="Reassign its tours before deleting"' : '' ?>><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <?php if (!$categories): ?><div class="empty-state"><i class="fas fa-tags"></i><p>No tour categories yet.</p></div><?php endif; ?>
                </section>
            </div>
        </main>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.querySelector('[data-icon-input]');
    const preview = document.querySelector('[data-icon-preview]');
    if (input && preview) input.addEventListener('input', function () { preview.innerHTML = '<i class="' + input.value.replace(/[<>"']/g, '') + '"></i>'; });
});
</script>
</body>
</html>
