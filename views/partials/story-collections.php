<?php
$stories = $storyCollections ?? $galleryStories ?? [];
$storySectionClass = $storySectionClass ?? '';
$storyKicker = $storyKicker ?? 'FEATURED COLLECTIONS';
$storyTitle = $storyTitle ?? 'Explore by Story';
?>

<?php if (!empty($stories)): ?>
<section class="story-collections <?php echo htmlspecialchars($storySectionClass); ?>" id="<?php echo htmlspecialchars($storySectionId ?? 'story-collections'); ?>" aria-label="Featured story collections">
    <div class="story-collections-head">
        <div>
            <span><?php echo htmlspecialchars($storyKicker); ?></span>
            <h2><?php echo htmlspecialchars($storyTitle); ?></h2>
        </div>
    </div>
    <div class="story-carousel-shell" data-story-carousel>
        <?php if (count($stories) > 1): ?>
            <button class="story-carousel-control story-carousel-control--prev" type="button" data-story-prev aria-label="Show previous stories">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
            </button>
        <?php endif; ?>
        <div class="story-collections-scroll" data-story-scroll tabindex="0" aria-label="All story collections. Use the arrow keys or controls to browse.">
            <div class="story-collections-grid">
                <?php foreach ($stories as $story): ?>
                    <?php $storyCover = !empty($story['cover_image']) ? $story['cover_image'] : 'assets/images/home.webp'; ?>
                    <article class="story-collection-card" style="background-image:url('<?php echo htmlspecialchars($storyCover); ?>')">
                        <a href="gallery-story.php?story=<?php echo urlencode($story['slug']); ?>" aria-label="Open <?php echo htmlspecialchars($story['topic']); ?>"></a>
                        <div class="story-collection-copy">
                            <h3><?php echo htmlspecialchars($story['topic']); ?></h3>
                            <p><?php echo htmlspecialchars($story['subtitle']); ?></p>
                            <strong><?php echo (int)($story['photo_count'] ?? 0); ?> Photos</strong>
                        </div>
                        <span class="story-collection-arrow"><i class="fas fa-arrow-right"></i></span>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
        <?php if (count($stories) > 1): ?>
            <button class="story-carousel-control story-carousel-control--next" type="button" data-story-next aria-label="Show next stories">
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
        <?php endif; ?>
    </div>
    <?php if (count($stories) > 1): ?>
        <div class="story-carousel-indicators">
            <div class="story-carousel-dots" data-story-dots aria-label="Choose story carousel position"></div>
            <span class="story-carousel-status" data-story-status aria-live="polite">Position 1</span>
        </div>
    <?php endif; ?>
</section>
<?php endif; ?>
