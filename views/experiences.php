<?php
$body_class='page-experiences';$page_title='Traveler Experiences | Vandila Tours';$extra_css=['assets/css/experiences.css'];
require_once __DIR__ . '/../helpers/BannerHelper.php';
$bannerData = BannerHelper::getBanner('experiences', 'Real People. Real Journeys.', 'Traveler<br>Experiences', 'Honest stories, unforgettable places, and the moments that made Sri Lanka feel extraordinary.', 'assets/images/experiencebanner.webp');
$hero_image = $bannerData['image_path'];
$e=static fn($value)=>htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');
$old=static fn($name,$fallback='')=>htmlspecialchars((string)($formValues[$name]??$fallback),ENT_QUOTES,'UTF-8');
$initials=static function($name){$parts=preg_split('/\s+/',trim((string)$name));return strtoupper(substr($parts[0]??'T',0,1).substr($parts[1]??'',0,1));};
$storyPayload=static function(array $item):array{return ['title'=>$item['title']??'','full_name'=>$item['full_name']??'','country'=>$item['country']??'','destination'=>$item['destination']??'','trip_date'=>$item['trip_date']??'','published_date'=>$item['published_at']??$item['created_at']??'','rating'=>(int)($item['rating']??5),'story'=>$item['story']??'','highlight'=>$item['highlight']??'','trip_type'=>$item['trip_type']??'Traveler','photos'=>$item['photos']??[]];};
$getValidExperiencePhotos = static function(array $item): array {
    $photos = array_values(array_filter($item['photos'] ?? []));
    if (empty($photos) && !empty($item['photo_path'])) {
        $photos = [$item['photo_path']];
    }
    return array_values(array_unique(array_filter($photos)));
};
$card=function(array $item,bool $featured=false)use($e,$initials,$storyPayload,$getValidExperiencePhotos){
    $photos=$getValidExperiencePhotos($item);
    $photoCount=count($photos);
    $payload=$storyPayload($item);
    $date=$item['trip_date']?:($item['published_at']??$item['created_at']??'');
    if ($photoCount === 0): ?>
    <article class="story-card experience-card--text-only" data-experience-card data-experience='<?= $e(json_encode($payload,JSON_HEX_APOS|JSON_HEX_QUOT)) ?>'>
        <button type="button" class="story-card__open" data-open-story aria-label="Read full story: <?= $e($item['title']) ?>"></button>
        <div class="story-card__top-meta">
            <span class="story-pill"><i class="fas fa-location-dot"></i> <?= $e($item['destination']??'Sri Lanka') ?></span>
            <span class="story-rating" aria-label="<?= (int)$item['rating'] ?> out of 5 stars"><i class="fas fa-star"></i> <?= number_format((float)$item['rating'],1) ?></span>
        </div>
        <div class="story-card__body">
            <span class="story-category"><?= $e($item['trip_type']??'Sri Lanka journey') ?></span>
            <h3><?= $e($item['title']) ?></h3>
            <p><?= $e($item['highlight']?:$item['story']) ?></p>
            <div class="story-card__decorative-quote" aria-hidden="true">“</div>
            <footer><span class="traveler-avatar" aria-hidden="true"><?= $e($initials($item['full_name'])) ?></span><span><strong><?= $e($item['full_name']) ?></strong><small><?= $e($item['country']) ?><?= $date?' · '.$e(date('M Y',strtotime($date))):'' ?></small></span><span class="read-story">Read story <i class="fas fa-arrow-right"></i></span></footer>
        </div>
    </article>
    <?php else: $isCarousel = $photoCount > 1; ?>
    <article class="story-card experience-card--with-media" data-experience-card data-experience='<?= $e(json_encode($payload,JSON_HEX_APOS|JSON_HEX_QUOT)) ?>'>
        <button type="button" class="story-card__open" data-open-story aria-label="Read full story: <?= $e($item['title']) ?>"></button>
        <div class="story-card__media">
            <span class="story-pill"><i class="fas fa-location-dot"></i> <?= $e($item['destination']??'Sri Lanka') ?></span>
            <span class="story-rating" aria-label="<?= (int)$item['rating'] ?> out of 5 stars"><i class="fas fa-star"></i> <?= number_format((float)$item['rating'],1) ?></span>
            <?php if ($isCarousel): ?>
                <div class="story-carousel" data-experience-carousel>
                    <div class="story-carousel__track" data-carousel-track>
                        <?php foreach ($photos as $index => $photoSrc): ?>
                            <div class="story-carousel__slide <?= $index === 0 ? 'is-active' : '' ?>" data-carousel-slide>
                                <img src="<?= $e($photoSrc) ?>" alt="<?= $e(($item['title']??'Traveler experience').' in '.($item['destination']??'Sri Lanka')) ?>" loading="lazy" decoding="async">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="story-carousel__btn prev" data-carousel-prev aria-label="Previous image"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="story-carousel__btn next" data-carousel-next aria-label="Next image"><i class="fas fa-chevron-right"></i></button>
                    <div class="story-carousel__dots" aria-hidden="true">
                        <?php foreach ($photos as $index => $photoSrc): ?><span class="<?= $index === 0 ? 'is-active' : '' ?>"></span><?php endforeach; ?>
                    </div>
                    <div class="story-carousel__count"><i class="fas fa-images"></i> <?= $photoCount ?></div>
                </div>
            <?php else: ?>
                <img src="<?= $e($photos[0]) ?>" alt="<?= $e(($item['title']??'Traveler experience').' in '.($item['destination']??'Sri Lanka')) ?>" loading="lazy" decoding="async">
            <?php endif; ?>
        </div>
        <div class="story-card__body">
            <span class="story-category"><?= $e($item['trip_type']??'Sri Lanka journey') ?></span>
            <h3><?= $e($item['title']) ?></h3>
            <p><?= $e($item['highlight']?:$item['story']) ?></p>
            <footer><span class="traveler-avatar" aria-hidden="true"><?= $e($initials($item['full_name'])) ?></span><span><strong><?= $e($item['full_name']) ?></strong><small><?= $e($item['country']) ?><?= $date?' · '.$e(date('M Y',strtotime($date))):'' ?></small></span><span class="read-story">Read story <i class="fas fa-arrow-right"></i></span></footer>
        </div>
    </article>
<?php endif; };
include_once __DIR__.'/partials/header.php';
?>
<?php if ($bannerData['has_custom']) echo BannerHelper::renderBannerCSS('experiences', $bannerData, '.experience-hero-bg'); ?>
<main>
    <section class="experience-hero is-ready">
        <div class="experience-hero-bg" style="background-image:url('<?= $e($hero_image) ?>');"></div>
        <div class="experience-hero-overlay"></div>
        <div class="experience-hero-glow" aria-hidden="true"></div>
        <div class="container experience-hero__content">
            <span class="eyebrow exp-anim" data-anim="fade-up"><?= $bannerData['eyebrow'] ?></span>
            <h1 class="exp-anim" data-anim="fade-up" data-delay="80"><?= $bannerData['title'] ?></h1>
            <div class="exp-gold-line exp-anim" data-anim="line" data-delay="140"></div>
            <p class="exp-anim" data-anim="fade-up" data-delay="180"><?= $bannerData['subtitle'] ?></p>
            <div class="hero-actions exp-anim" data-anim="fade-up" data-delay="240">
                <a class="exp-btn exp-btn--gold" href="#share-experience">Share Your Experience <i class="fas fa-arrow-right"></i></a>
                <a class="exp-btn exp-btn--glass" href="#story-collection">Explore Stories</a>
            </div>
            <dl class="experience-proof exp-anim" data-anim="fade-up" data-delay="300">
                <div><dt><?= number_format($experienceStats['stories']??0) ?></dt><dd>Approved stories</dd></div>
                <div><dt><?= number_format($experienceStats['average_rating']??0,1) ?></dt><dd>Average rating</dd></div>
                <div><dt><?= number_format($experienceStats['destinations']??0) ?></dt><dd>Destinations</dd></div>
            </dl>
        </div>
        <div class="experience-hero-scroll" aria-hidden="true"><span></span></div>
    </section>

    <?php if(!empty($success)||!empty($error)): ?><div class="container experience-message-wrap"><div class="experience-alert <?= $error?'error':'success' ?>" role="status"><i class="fas <?= $error?'fa-circle-exclamation':'fa-circle-check' ?>"></i><span><?= $e($error?:$success) ?></span></div></div><?php endif; ?>

    <?php if(!empty($featuredExperiences)): ?>
    <section class="featured-story-section exp-anim" data-anim="fade-up" aria-labelledby="featured-heading"><div class="container">
        <div class="section-heading">
            <div><span class="eyebrow">Editor's choice</span><h2 id="featured-heading">Featured Traveler Stories</h2><div class="exp-small-line"></div></div>
            <?php if (count($featuredExperiences) > 1): ?>
            <div class="featured-slider-dots">
                <?php foreach($featuredExperiences as $index => $item): ?>
                    <span class="<?= $index === 0 ? 'is-active' : '' ?>" data-featured-dot="<?= $index ?>" aria-label="Go to slide <?= $index + 1 ?>"></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <div class="featured-slider" data-featured-slider>
            <?php foreach($featuredExperiences as $featuredExperience): $featurePhotos=$getValidExperiencePhotos($featuredExperience);$featureCover=$featurePhotos[0]??''; ?>
            <article class="featured-story" data-experience-card data-experience='<?= $e(json_encode($storyPayload($featuredExperience),JSON_HEX_APOS|JSON_HEX_QUOT)) ?>'>
                <div class="featured-story__media"><?php if($featureCover): ?><img src="<?= $e($featureCover) ?>" alt="<?= $e($featuredExperience['title']) ?>" decoding="async"><?php else: ?><div class="featured-fallback"><i class="fas fa-compass"></i><span><?= $e($featuredExperience['destination']) ?></span></div><?php endif; ?><?php if(count($featurePhotos)>1): ?><span class="story-photo-count"><i class="fas fa-images"></i> <?= count($featurePhotos) ?> photos</span><?php endif; ?></div>
                <div class="featured-story__copy"><span class="story-category"><?= $e($featuredExperience['destination']) ?> · <?= $e($featuredExperience['trip_type']) ?></span><div class="featured-rating"><span><?= str_repeat('★',(int)$featuredExperience['rating']) ?></span> <?= number_format((float)$featuredExperience['rating'],1) ?></div><h3><?= $e($featuredExperience['title']) ?></h3><blockquote>“<?= $e($featuredExperience['highlight']?:mb_substr($featuredExperience['story'],0,310)) ?><?= mb_strlen($featuredExperience['story'])>310?'…':'' ?>”</blockquote><div class="featured-traveler"><span class="traveler-avatar"><?= $e($initials($featuredExperience['full_name'])) ?></span><span><strong><?= $e($featuredExperience['full_name']) ?></strong><small>Traveler from <?= $e($featuredExperience['country']) ?></small></span></div><button class="story-text-link" type="button" data-open-story>Read Full Story <i class="fas fa-arrow-right"></i></button></div>
            </article>
            <?php endforeach; ?>
        </div>
    </div></section><?php endif; ?>

    <section class="story-collection exp-anim" data-anim="fade-up" id="story-collection" aria-labelledby="collection-heading"><div class="container">
        <div class="collection-heading"><div><span class="eyebrow">Journeys shared with us</span><h2 id="collection-heading">Traveler Experience Collection</h2><div class="exp-small-line"></div><p>Explore authentic moments from across the island.</p></div><button class="filter-mobile-toggle" type="button" data-filter-toggle aria-expanded="false"><i class="fas fa-sliders"></i> Filters</button></div>
        <form class="experience-filters" method="GET" action="experiences.php#story-collection" data-filter-form>
            <label class="filter-search"><span>Search stories</span><div><i class="fas fa-search"></i><input name="q" value="<?= $e($filters['q']??'') ?>" placeholder="Title, traveler, or destination"></div></label>
            <label><span>Destination</span><select name="destination"><option value="">All destinations</option><?php foreach($experienceFilterOptions['destinations']??[] as $option): ?><option <?= ($filters['destination']??'')===$option?'selected':'' ?>><?= $e($option) ?></option><?php endforeach; ?></select></label>
            <label><span>Trip type</span><select name="trip_type"><option value="">All trip types</option><?php foreach($experienceFilterOptions['trip_types']??[] as $option): ?><option <?= ($filters['trip_type']??'')===$option?'selected':'' ?>><?= $e($option) ?></option><?php endforeach; ?></select></label>
            <label><span>Rating</span><select name="rating"><option value="0">Any rating</option><?php for($i=5;$i>=3;$i--): ?><option value="<?= $i ?>" <?= (int)($filters['rating']??0)===$i?'selected':'' ?>><?= $i ?>+ stars</option><?php endfor; ?></select></label>
            <label><span>Sort by</span><select name="sort"><option value="featured" <?= ($filters['sort']??'')==='featured'?'selected':'' ?>>Featured</option><option value="newest" <?= ($filters['sort']??'')==='newest'?'selected':'' ?>>Newest</option><option value="rating" <?= ($filters['sort']??'')==='rating'?'selected':'' ?>>Highest rated</option></select></label>
            <div class="filter-actions"><button class="exp-btn exp-btn--dark" type="submit">Show stories</button><a href="experiences.php#story-collection">Clear</a></div>
        </form>
        <div class="results-summary"><span><?= number_format($totalExperiences) ?> stor<?= $totalExperiences===1?'y':'ies' ?> found</span><?php if(array_filter([$filters['q'],$filters['destination'],$filters['trip_type'],$filters['rating']])): ?><a href="experiences.php#story-collection"><i class="fas fa-xmark"></i> Clear active filters</a><?php endif; ?></div>
        <?php if($experiences): ?><div class="story-grid"><?php foreach($experiences as $experience)$card($experience); ?></div><?php else: ?><div class="experience-empty"><i class="fas fa-map-signs"></i><h3>No journeys match those filters</h3><p>Try a broader search or clear the filters to discover more traveler stories.</p><a class="exp-btn exp-btn--gold" href="experiences.php#story-collection">View all stories</a></div><?php endif; ?>
        <?php if($totalExperiencePages>1):
            $query = $_GET;
            $pageFrom = (($experiencePage - 1) * $experienceLimit) + 1;
            $pageTo = min($totalExperiences, $experiencePage * $experienceLimit);
        ?>
        <nav class="experience-pagination" aria-label="Experience pages">
            <p class="experience-pagination__meta">Showing <?= (int)$pageFrom ?>–<?= (int)$pageTo ?> of <?= (int)$totalExperiences ?> · Page <?= (int)$experiencePage ?> of <?= (int)$totalExperiencePages ?></p>
            <div class="experience-pagination__links">
                <?php if ($experiencePage > 1): $query['page'] = $experiencePage - 1; ?>
                    <a class="experience-pagination__nav" href="?<?= $e(http_build_query($query)) ?>#story-collection" aria-label="Previous page"><i class="fas fa-arrow-left"></i><span>Prev</span></a>
                <?php else: ?>
                    <span class="experience-pagination__nav is-disabled" aria-hidden="true"><i class="fas fa-arrow-left"></i><span>Prev</span></span>
                <?php endif; ?>
                <?php for ($i = max(1, $experiencePage - 2); $i <= min($totalExperiencePages, $experiencePage + 2); $i++): $query['page'] = $i; ?>
                    <a class="<?= $i === $experiencePage ? 'active' : '' ?>" href="?<?= $e(http_build_query($query)) ?>#story-collection" <?= $i === $experiencePage ? 'aria-current="page"' : '' ?>><?= $i ?></a>
                <?php endfor; ?>
                <?php if ($experiencePage < $totalExperiencePages): $query['page'] = $experiencePage + 1; ?>
                    <a class="experience-pagination__nav" href="?<?= $e(http_build_query($query)) ?>#story-collection" aria-label="Next page"><span>Next</span><i class="fas fa-arrow-right"></i></a>
                <?php else: ?>
                    <span class="experience-pagination__nav is-disabled" aria-hidden="true"><span>Next</span><i class="fas fa-arrow-right"></i></span>
                <?php endif; ?>
            </div>
        </nav>
        <?php endif; ?>
    </div></section>

    <section class="experience-cta"><div class="container"><div class="experience-cta__inner exp-anim" data-anim="scale-in"><div class="experience-cta__image" role="img" aria-label="Traveler overlooking a Sri Lankan landscape"></div><div class="experience-cta__copy"><span class="eyebrow">Your journey matters</span><h2>Share Your Sri Lanka Story</h2><div class="exp-small-line light"></div><p>Your memories can help another traveler discover their next unforgettable place.</p><a class="exp-btn exp-btn--gold" href="#share-experience">Start Your Story <i class="fas fa-arrow-right"></i></a><small><i class="fas fa-shield-heart"></i> No account required. Every story is reviewed before publishing.</small></div></div></div></section>

    <section class="experience-form-section exp-anim" data-anim="fade-up" id="share-experience" aria-labelledby="form-heading"><div class="container experience-form-layout"><aside><span class="eyebrow">Tell us your story</span><h2 id="form-heading">A few details.<br>One lasting memory.</h2><div class="exp-small-line"></div><p>Share the people, places, and moments that made your journey special.</p><ul><li><i class="fas fa-lock"></i><span><strong>Your email stays private</strong>It is used only for submission communication.</span></li><li><i class="fas fa-clock"></i><span><strong>About five minutes</strong>Your progress is kept while moving between steps.</span></li><li><i class="fas fa-check-double"></i><span><strong>Reviewed before publishing</strong>Nothing appears publicly until approved.</span></li></ul></aside>
        <form class="experience-form" action="experiences.php#share-experience" method="POST" enctype="multipart/form-data" data-experience-form>
            <input type="hidden" name="submit_experience" value="1"><input type="hidden" name="csrf_token" value="<?= $e($_SESSION['experience_csrf']) ?>"><input type="text" name="website" class="experience-honeypot" tabindex="-1" autocomplete="off" aria-hidden="true"><input type="hidden" name="cover_index" value="0" data-cover-index>
            <div class="form-progress" aria-label="Form progress"><span data-progress-text>Step 1 of 3</span><div class="form-progress__track"><i data-progress-bar></i></div><ol><li class="active">Traveler</li><li>Experience</li><li>Photos</li></ol></div>
            <div class="form-step active" data-step="1"><div class="form-step__heading"><span>01</span><div><h3>About you</h3><p>Tell us who took this journey.</p></div></div><div class="exp-form-grid">
                <label><span>Full name <em>Required</em></span><input name="full_name" value="<?= $old('full_name') ?>" required maxlength="120" autocomplete="name"><small data-field-error></small></label>
                <label><span>Email address <em>Private · Required</em></span><input type="email" name="email" value="<?= $old('email') ?>" required maxlength="190" autocomplete="email"><small>Your email is never displayed publicly.</small><small data-field-error></small></label>
                <label><span>Country <em>Required</em></span><input name="country" value="<?= $old('country') ?>" required maxlength="120" list="country-options" autocomplete="country-name"><datalist id="country-options"><?php foreach(['Australia','Canada','China','France','Germany','India','Japan','Netherlands','New Zealand','Singapore','Sri Lanka','Switzerland','United Kingdom','United States'] as $country): ?><option value="<?= $country ?>"><?php endforeach; ?></datalist><small data-field-error></small></label>
                <label><span>Phone <i>Optional</i></span><input type="tel" name="phone" value="<?= $old('phone') ?>" maxlength="50" autocomplete="tel"><small>Only used if we need help verifying your story.</small></label>
            </div><fieldset class="trip-type-field"><legend>What kind of trip was it? <em>Required</em></legend><div class="trip-chips"><?php foreach(['Solo Trip'=>'fa-person-walking-luggage','Couple Holiday'=>'fa-heart','Family Trip'=>'fa-people-roof','Friends Trip'=>'fa-user-group','Cultural Trip'=>'fa-landmark','Wildlife Trip'=>'fa-paw'] as $type=>$icon): ?><label><input type="radio" name="trip_type" value="<?= $e($type) ?>" <?= ($formValues['trip_type']??'Solo Trip')===$type?'checked':'' ?>><span><i class="fas <?= $icon ?>"></i><?= $e($type) ?></span></label><?php endforeach; ?></div></fieldset></div>
            <div class="form-step" data-step="2"><div class="form-step__heading"><span>02</span><div><h3>Your experience</h3><p>Capture the moment in your own words.</p></div></div><div class="exp-form-grid">
                <label><span>Destination visited <em>Required</em></span><input name="destination" value="<?= $old('destination') ?>" required maxlength="180" list="destination-options"><datalist id="destination-options"><?php foreach($experienceFilterOptions['destinations']??[] as $destination): ?><option value="<?= $e($destination) ?>"><?php endforeach; ?></datalist><small data-field-error></small></label>
                <label><span>Trip date <em>Required</em></span><input type="date" name="trip_date" value="<?= $old('trip_date') ?>" max="<?= date('Y-m-d') ?>" required><small data-field-error></small></label>
                <label class="wide"><span>Experience title <em>Required</em></span><input name="title" value="<?= $old('title') ?>" required maxlength="180" placeholder="e.g. Sunrise above the clouds at Adam's Peak"><small data-field-error></small></label>
            </div><fieldset class="rating-field"><legend>Your rating <em>Required</em></legend><div class="rating-control" role="radiogroup" aria-label="Trip rating"><?php for($i=1;$i<=5;$i++): ?><label><input type="radio" name="rating" value="<?= $i ?>" <?= (int)($formValues['rating']??5)===$i?'checked':'' ?>><span aria-hidden="true">★</span><b class="sr-only"><?= $i ?> star<?= $i===1?'':'s' ?></b></label><?php endfor; ?><output data-rating-label>5 — Excellent</output></div></fieldset>
                <label><span>Memorable moment <i>Optional</i></span><input name="highlight" value="<?= $old('highlight') ?>" maxlength="300" placeholder="The one moment you will always remember"><small data-character-count="highlight">0 / 300</small></label>
                <label><span>Share your full story <em>Required</em></span><textarea name="story" required maxlength="5000" rows="9" placeholder="What happened, who did you meet, and what made the experience meaningful?"><?= $old('story') ?></textarea><small data-character-count="story">0 / 5000</small><small data-field-error></small></label>
            </div>
            <div class="form-step" data-step="3"><div class="form-step__heading"><span>03</span><div><h3>Photos & permission</h3><p>Add up to five images. Photos are optional.</p></div></div>
                <div class="experience-uploader" data-uploader><input type="file" id="experiencePhotos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple data-photo-input><label for="experiencePhotos" data-dropzone><i class="fas fa-cloud-arrow-up"></i><strong>Drop your travel photos here</strong><span>or click to browse · JPG, PNG, WebP · 5 MB each</span></label><div class="upload-status" data-upload-status hidden><span></span><button type="button" data-clear-photos>Clear all</button></div><div class="photo-preview-grid" data-photo-previews></div></div>
                <div class="consent-stack"><label><input type="checkbox" name="consent_given" value="1" required <?= !empty($formValues['consent_given'])?'checked':'' ?>><span>I give Vandila Tours permission to review and publish my story and selected photos.</span></label><label><input type="checkbox" name="privacy_consent" value="1" required <?= !empty($formValues['privacy_consent'])?'checked':'' ?>><span>I understand my name and country may be shown publicly, but my email and phone will remain private.</span></label></div>
            </div>
            <div class="form-navigation"><button class="exp-btn exp-btn--outline" type="button" data-prev-step hidden><i class="fas fa-arrow-left"></i> Back</button><button class="exp-btn exp-btn--dark" type="button" data-next-step>Continue <i class="fas fa-arrow-right"></i></button><button class="exp-btn exp-btn--gold" type="submit" data-submit-experience hidden>Submit for Review <i class="fas fa-paper-plane"></i></button></div>
        </form>
    </div></section>
</main>

<div class="experience-modal" id="experienceModal" hidden aria-hidden="true"><div class="experience-modal__backdrop" data-close-experience-modal></div><div class="experience-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="experienceModalTitle" tabindex="-1"><button type="button" class="experience-modal__close" data-close-experience-modal aria-label="Close full story"><i class="fas fa-xmark"></i></button><div class="experience-modal__gallery" data-modal-gallery></div><div class="experience-modal__copy"><span class="story-category" data-modal-meta></span><h2 id="experienceModalTitle" data-modal-title></h2><div class="featured-rating" data-modal-rating></div><p class="experience-modal__story" data-modal-story></p><dl><div><dt>Traveler</dt><dd data-modal-traveler></dd></div><div><dt>Country</dt><dd data-modal-country></dd></div><div><dt>Destination</dt><dd data-modal-destination></dd></div><div><dt>Trip type</dt><dd data-modal-type></dd></div><div><dt>Journey date</dt><dd data-modal-date></dd></div></dl><button class="story-share" type="button" data-share-story><i class="fas fa-share-nodes"></i> Share this story</button></div></div></div>
<script src="assets/js/experiences.js?v=<?= @filemtime(__DIR__.'/../assets/js/experiences.js') ?: time() ?>" defer></script>
<script>
(function () {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var items = Array.prototype.slice.call(document.querySelectorAll('.page-experiences .exp-anim'));
    function reveal(el) {
        var delay = parseInt(el.getAttribute('data-delay') || '0', 10);
        window.setTimeout(function () { el.classList.add('is-in'); }, reduced ? 0 : delay);
    }
    if (!('IntersectionObserver' in window) || reduced) {
        items.forEach(function (el) { el.classList.add('is-in'); });
        return;
    }
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            reveal(entry.target);
            io.unobserve(entry.target);
        });
    }, { threshold: 0.14, rootMargin: '0px 0px -36px 0px' });
    items.forEach(function (el) { io.observe(el); });
    document.querySelectorAll('.experience-hero .exp-anim').forEach(reveal);
})();
</script>
<?php include_once __DIR__.'/partials/footer.php'; ?>
