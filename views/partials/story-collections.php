<?php
$stories = $storyCollections ?? $galleryStories ?? [];
$storySectionClass = $storySectionClass ?? '';
$storyKicker = $storyKicker ?? 'FEATURED COLLECTIONS';
$storyTitle = $storyTitle ?? 'Explore by Story';
?>

<?php if (!empty($stories)): ?>
<section class="story-collections <?php echo htmlspecialchars($storySectionClass); ?>" id="<?php echo htmlspecialchars($storySectionId ?? 'story-collections'); ?>" aria-label="Featured story collections">
    <div class="story-collections-head">
        <span><?php echo htmlspecialchars($storyKicker); ?></span>
        <h2><?php echo htmlspecialchars($storyTitle); ?></h2>
    </div>
    <div class="story-collections-grid">
        <?php foreach (array_slice($stories, 0, 3) as $story): ?>
            <article class="story-collection-card" style="background-image:url('<?php echo htmlspecialchars($story['cover_image'] ?? 'assets/images/home.webp'); ?>')">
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
</section>
<?php endif; ?>
