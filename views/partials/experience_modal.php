<div class="experience-modal" id="experienceModal" hidden aria-hidden="true">
    <div class="experience-modal__backdrop" data-close-experience-modal></div>
    <div class="experience-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="experienceModalTitle" tabindex="-1">
        <button type="button" class="experience-modal__close" data-close-experience-modal aria-label="Close full story">
            <i class="fas fa-xmark"></i>
        </button>
        <div class="experience-modal__gallery" data-modal-gallery></div>
        <div class="experience-modal__copy">
            <span class="story-category" data-modal-meta></span>
            <h2 id="experienceModalTitle" data-modal-title></h2>
            <div class="featured-rating" data-modal-rating></div>
            <p class="experience-modal__story" data-modal-story></p>
            <dl>
                <div>
                    <dt>Traveler</dt>
                    <dd data-modal-traveler></dd>
                </div>
                <div>
                    <dt>Country</dt>
                    <dd data-modal-country></dd>
                </div>
                <div>
                    <dt>Destination</dt>
                    <dd data-modal-destination></dd>
                </div>
                <div>
                    <dt>Trip type</dt>
                    <dd data-modal-type></dd>
                </div>
                <div>
                    <dt>Journey date</dt>
                    <dd data-modal-date></dd>
                </div>
            </dl>
            <button class="story-share" type="button" data-share-story>
                <i class="fas fa-share-nodes"></i> Share this story
            </button>
        </div>
    </div>
</div>
