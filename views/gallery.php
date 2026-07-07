<?php
$body_class = 'page-gallery';
$page_title = 'Gallery - Vandila Tours';
$extra_css = ['assets/css/gallery.css'];
$activeCategory = $selectedCategory ?: 'All';

include_once __DIR__ . '/partials/header.php';
?>

<main>
    <section class="gallery-hero" style="background-image: url('assets/images/seabeauty.webp');">
        <div class="gallery-hero-overlay"></div>
        <div class="container gallery-hero-content">
            <span>SRI LANKA THROUGH OUR LENS</span>
            <h1>Moments from<br><em>Sri Lanka</em></h1>
            <p>Discover the island's breathtaking beauty through curated travel photography. From golden beaches to ancient wonders, every frame tells a story.</p>
        </div>
    </section>

    <section class="gallery-main" id="gallery-grid">
        <div class="container">
            <nav class="gallery-filters" aria-label="Gallery filters">
                <a href="gallery.php" class="<?php echo strcasecmp($activeCategory, 'All') === 0 ? 'active' : ''; ?>">All</a>
                <?php
                $preferred = ['Beaches', 'Wildlife', 'Culture', 'Landscapes', 'Tea Country', 'Adventure', 'Sunsets'];
                $orderedCategories = array_values(array_unique(array_merge($preferred, $galleryCategories ?? [])));
                foreach ($orderedCategories as $category):
                ?>
                    <a href="gallery.php?category=<?php echo urlencode($category); ?>" class="<?php echo strcasecmp($activeCategory, $category) === 0 ? 'active' : ''; ?>"><?php echo htmlspecialchars($category); ?></a>
                <?php endforeach; ?>
            </nav>

            <div class="gallery-masonry" aria-label="Sri Lanka gallery">
                <?php foreach (($galleryColumns ?? []) as $column): ?>
                    <div class="gallery-column">
                        <?php foreach ($column as $image): ?>
                            <?php
                                $ratio = max(0.5, min(2.1, (float)($image['aspect_ratio'] ?? 1)));
                                $padding = 100 / $ratio;
                            ?>
                            <button
                                type="button"
                                class="gallery-tile"
                                style="--tile-pad: <?php echo number_format($padding, 2); ?>%;"
                                data-name="<?php echo htmlspecialchars($image['name']); ?>"
                                data-category="<?php echo htmlspecialchars($image['category']); ?>"
                                data-location="<?php echo htmlspecialchars($image['location']); ?>"
                                data-description="<?php echo htmlspecialchars($image['description']); ?>"
                                data-image="<?php echo htmlspecialchars($image['image_path']); ?>"
                                data-story="<?php echo htmlspecialchars($image['story_topic'] ?? ''); ?>"
                                data-story-url="<?php echo !empty($image['story_slug']) ? 'gallery-story.php?story=' . urlencode($image['story_slug']) : ''; ?>"
                            >
                                <span class="tile-ratio">
                                    <img src="<?php echo htmlspecialchars($image['image_path']); ?>" alt="<?php echo htmlspecialchars($image['name']); ?>">
                                    <span class="tile-shade"></span>
                                    <?php if (!empty($image['location']) && in_array($image['name'], ['Sigiriya Rock Fortress', 'Nuwara Eliya Tea Country', 'Kitulgala Rafting'], true)): ?>
                                        <span class="tile-caption"><i class="fas fa-location-dot"></i><strong><?php echo htmlspecialchars($image['name']); ?></strong><small><?php echo htmlspecialchars($image['location']); ?></small></span>
                                    <?php endif; ?>
                                </span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php
                $storyCollections = $galleryStories ?? [];
                include __DIR__ . '/partials/story-collections.php';
            ?>
        </div>
    </section>
    </section>
</main>

<div class="gallery-modal" id="galleryModal" hidden>
    <div class="gallery-modal-backdrop" data-close-gallery-modal></div>
    <div class="gallery-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="galleryModalTitle">
        <button type="button" class="gallery-modal-close" data-close-gallery-modal aria-label="Close"><i class="fas fa-times"></i></button>
        <img id="galleryModalImage" src="assets/images/logo.png" alt="">
        <div class="gallery-modal-info">
            <span id="galleryModalCategory"></span>
            <h2 id="galleryModalTitle"></h2>
            <p class="modal-location"><i class="fas fa-location-dot"></i> <span id="galleryModalLocation"></span></p>
            <p id="galleryModalDescription"></p>
            <a id="galleryModalStory" href="#" class="gallery-modal-story">Open connected story <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/partials/footer.php'; ?>

<script>
(function () {
    const modal = document.getElementById('galleryModal');
    if (!modal) return;
    const img = document.getElementById('galleryModalImage');
    const title = document.getElementById('galleryModalTitle');
    const category = document.getElementById('galleryModalCategory');
    const location = document.getElementById('galleryModalLocation');
    const description = document.getElementById('galleryModalDescription');
    const story = document.getElementById('galleryModalStory');

    document.querySelectorAll('.gallery-tile').forEach((tile) => {
        tile.addEventListener('click', () => {
            img.src = tile.dataset.image || '';
            img.alt = tile.dataset.name || '';
            title.textContent = tile.dataset.name || '';
            category.textContent = tile.dataset.category || '';
            location.textContent = tile.dataset.location || '';
            description.textContent = tile.dataset.description || '';
            if (tile.dataset.storyUrl) {
                story.hidden = false;
                story.href = tile.dataset.storyUrl;
                story.innerHTML = 'Open ' + (tile.dataset.story || 'connected story') + ' <i class="fas fa-arrow-right"></i>';
            } else {
                story.hidden = true;
            }
            modal.hidden = false;
            document.body.classList.add('gallery-modal-open');
        });
    });

    function closeModal() {
        modal.hidden = true;
        document.body.classList.remove('gallery-modal-open');
    }

    modal.querySelectorAll('[data-close-gallery-modal]').forEach((node) => node.addEventListener('click', closeModal));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.hidden) closeModal();
    });
})();
</script>
