<?php
$body_class = 'page-experiences';
$page_title = 'Traveler Experiences - Vandila Tours';
$extra_css = ['assets/css/experiences.css'];
$hero_image = 'assets/images/experiencebanner.webp';

function exp_flag(string $country): string {
    $map = [
        'United Kingdom' => '🇬🇧',
        'Switzerland' => '🇨🇭',
        'Australia' => '🇦🇺',
        'France' => '🇫🇷',
        'Germany' => '🇩🇪',
        'Sri Lanka' => '🇱🇰',
        'Japan' => '🇯🇵',
    ];
    return $map[$country] ?? '🌍';
}

function exp_stars($rating): string {
    $rating = max(1, min(5, (int)$rating));
    return str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
}

include_once __DIR__ . '/partials/header.php';
?>

<main>
    <section class="experience-hero" style="background-image: url('<?php echo htmlspecialchars($hero_image); ?>');">
        <div class="experience-hero-overlay"></div>
        <div class="container experience-hero-content">
            <span>REAL PEOPLE. REAL JOURNEYS.</span>
            <h1>Traveler Experiences</h1>
            <p>Our guests share their authentic stories from exciting adventures around the world, so discover the places, and people of your dreams across Sri Lanka.</p>
            <a href="#share-experience" class="experience-hero-btn">Share Your Experience <i class="fas fa-chevron-right"></i></a>
        </div>
    </section>

    <section class="experience-stories" id="experience-stories">
        <div class="container">
            <h2 class="experience-section-kicker">FEATURED TRAVELER STORIES</h2>

            <?php if (!empty($success)): ?>
                <div class="experience-alert success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="experience-alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="experience-card-grid">
                <?php foreach (($experiences ?? []) as $index => $experience): ?>
                    <?php
                        $experiencePhotos = $experience['photos'] ?? [];
                        $coverImage = $experience['photo_path'] ?: ($experiencePhotos[0] ?? '');
                        $hasImage = $coverImage !== '';
                        $cardClass = $hasImage ? 'experience-card image-card' : 'experience-card text-card';
                        $modalPayload = [
                            'title' => $experience['title'] ?? '',
                            'full_name' => $experience['full_name'] ?? '',
                            'email' => $experience['email'] ?? '',
                            'country' => $experience['country'] ?? '',
                            'destination' => $experience['destination'] ?? '',
                            'trip_date' => $experience['trip_date'] ?? '',
                            'rating' => (int)($experience['rating'] ?? 5),
                            'story' => $experience['story'] ?? '',
                            'trip_type' => $experience['trip_type'] ?? 'Solo Trip',
                            'photos' => $experiencePhotos,
                        ];
                    ?>
                    <article class="<?php echo $cardClass; ?>" tabindex="0" role="button" data-experience-card data-experience='<?php echo htmlspecialchars(json_encode($modalPayload, JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8'); ?>'>
                        <?php if ($hasImage): ?>
                            <div class="experience-card-image-wrapper">
                                <img src="<?php echo htmlspecialchars($coverImage); ?>" alt="<?php echo htmlspecialchars($experience['title']); ?>">
                                <?php if (count($experiencePhotos) > 1): ?>
                                    <div class="experience-photo-badge"><i class="fas fa-images"></i> +<?php echo count($experiencePhotos) - 1; ?> Photos</div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <div class="experience-card-body">
                            <div class="experience-card-head">
                                <h3><?php echo htmlspecialchars($experience['title']); ?></h3>
                                <div class="experience-rating">
                                    <span><?php echo exp_stars($experience['rating']); ?></span>
                                    <strong><?php echo number_format((float)$experience['rating'], 1); ?></strong>
                                </div>
                            </div>
                            <div class="experience-meta-line">
                                <span><?php echo exp_flag((string)$experience['country']); ?> <?php echo htmlspecialchars($experience['country']); ?></span>
                                <span><i class="fas fa-location-dot"></i> <?php echo htmlspecialchars($experience['trip_type'] ?? 'Solo Trip'); ?></span>
                            </div>
                            <p class="experience-story-text">"<?php echo htmlspecialchars($experience['story']); ?>"</p>
                            <div class="experience-card-foot">
                                <span><i class="fas fa-user-group"></i> <?php echo htmlspecialchars($experience['full_name']); ?></span>
                                <span><i class="far fa-gem"></i> Visited<br><?php echo htmlspecialchars($experience['destination']); ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if (($totalExperiencePages ?? 1) > 1): ?>
                <nav class="experience-pagination" aria-label="Experience pages">
                    <?php if (($experiencePage ?? 1) > 1): ?>
                        <?php $qs = $_GET; $qs['page'] = $experiencePage - 1; ?>
                        <a href="experiences.php?<?php echo http_build_query($qs); ?>#experience-stories" aria-label="Previous page"><i class="fas fa-chevron-left"></i></a>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalExperiencePages; $i++): ?>
                        <?php $qs = $_GET; $qs['page'] = $i; ?>
                        <a class="<?php echo $i === ($experiencePage ?? 1) ? 'active' : ''; ?>" href="experiences.php?<?php echo http_build_query($qs); ?>#experience-stories" <?php echo $i === ($experiencePage ?? 1) ? 'aria-current="page"' : ''; ?>><?php echo $i; ?></a>
                    <?php endfor; ?>
                    <?php if (($experiencePage ?? 1) < $totalExperiencePages): ?>
                        <?php $qs = $_GET; $qs['page'] = $experiencePage + 1; ?>
                        <a href="experiences.php?<?php echo http_build_query($qs); ?>#experience-stories" aria-label="Next page"><i class="fas fa-chevron-right"></i></a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>

            <div class="experience-share-banner">
                <div class="share-banner-photo"></div>
                <div class="share-banner-copy">
                    <h2>Share Your Sri Lanka Story</h2>
                    <p>Your experience could inspire other travelers.</p>
                    <a href="#share-experience" class="experience-hero-btn">Share Your Experience <i class="fas fa-chevron-right"></i></a>
                </div>
                <div class="share-banner-route"><i class="fas fa-plane"></i></div>
            </div>
        </div>
    </section>

    <section class="experience-form-section" id="share-experience">
        <div class="container">
            <div class="experience-form-head">
                <h2>WE'D LOVE TO HEAR YOUR STORY</h2>
                <p>Please fill out as much detail as possible.<br>Use simple, direct language.</p>
            </div>

            <form class="experience-form" action="experiences.php#share-experience" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="submit_experience" value="1">
                <div class="experience-form-grid">
                    <label>
                        <span>Full Name *</span>
                        <input type="text" name="full_name" required placeholder="Enter your full name">
                    </label>
                    <label>
                        <span>Email Address *</span>
                        <input type="email" name="email" required placeholder="Your email example@sure">
                    </label>
                    <label>
                        <span>Country *</span>
                        <select name="country" required>
                            <option value="">Select your country</option>
                            <option>Australia</option>
                            <option>France</option>
                            <option>Germany</option>
                            <option>Sri Lanka</option>
                            <option>Switzerland</option>
                            <option>United Kingdom</option>
                            <option>United States</option>
                        </select>
                    </label>
                    <label>
                        <span>Your / Destination Visited *</span>
                        <input type="text" name="destination" required placeholder="e.g., Kandy, Sigiriya">
                    </label>
                    <label>
                        <span>Trip Date *</span>
                        <input type="date" name="trip_date">
                    </label>
                    <fieldset class="rating-field">
                        <legend>Rating *</legend>
                        <div class="rating-stars">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" id="rating-<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" <?php echo $i === 5 ? 'checked' : ''; ?>>
                                <label for="rating-<?php echo $i; ?>">★</label>
                            <?php endfor; ?>
                            <span>Start rating</span>
                        </div>
                    </fieldset>
                </div>
                <label>
                    <span>Experience Title *</span>
                    <input type="text" name="title" required placeholder="Write your experience scene">
                </label>
                <label>
                    <span>Share Your Story *</span>
                    <textarea name="story" required placeholder="Write about your experience, highlights, simple you and places you involve..."></textarea>
                </label>
                <label class="upload-box">
                    <span>Upload Photos</span>
                    <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple data-experience-photo>
                    <div class="upload-prompt" data-upload-prompt><i class="fas fa-cloud-arrow-up"></i> Drag &amp; drop your photos here<br><small>or browse files (up to 5 photos)</small></div>
                    <div class="upload-preview" data-upload-preview hidden>
                        <div class="upload-preview-grid" data-upload-preview-grid></div>
                        <strong data-upload-file-name></strong>
                        <small>Click or drop again to choose different photos</small>
                    </div>
                </label>
                <label class="consent-row">
                    <input type="checkbox" required>
                    <span>I agree to let Vandila Tours use my story and photos on the website and social media.</span>
                </label>
                <button type="submit" class="experience-submit">Submit Experience <i class="fas fa-inbox"></i></button>
            </form>
        </div>
    </section>
</main>

<div class="experience-modal" id="experienceModal" hidden>
    <div class="experience-modal-backdrop" data-close-experience-modal></div>
    <div class="experience-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="experienceModalTitle">
        <button type="button" class="experience-modal-close" data-close-experience-modal aria-label="Close"><i class="fas fa-times"></i></button>
        <div class="experience-modal-gallery" id="experienceModalGallery"></div>
        <div class="experience-modal-copy">
            <span id="experienceModalMeta"></span>
            <h2 id="experienceModalTitle"></h2>
            <div class="experience-modal-rating" id="experienceModalRating"></div>
            <p class="experience-modal-story" id="experienceModalStory"></p>
            <dl>
                <div><dt>Traveler</dt><dd id="experienceModalTraveler"></dd></div>
                <div><dt>Country</dt><dd id="experienceModalCountry"></dd></div>
                <div><dt>Destination</dt><dd id="experienceModalDestination"></dd></div>
                <div><dt>Trip Date</dt><dd id="experienceModalDate"></dd></div>
                <div><dt>Trip Type</dt><dd id="experienceModalType"></dd></div>
            </dl>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ratingInputs = Array.from(document.querySelectorAll('.rating-stars input[name="rating"]'));
    const ratingLabels = Array.from(document.querySelectorAll('.rating-stars label[for^="rating-"]'));
    const ratingText = document.querySelector('.rating-stars span');

    function setRating(value) {
        const rating = Math.max(1, Math.min(5, parseInt(value, 10) || 5));
        ratingInputs.forEach(function(input) {
            input.checked = parseInt(input.value, 10) === rating;
        });
        ratingLabels.forEach(function(label) {
            const input = document.getElementById(label.getAttribute('for'));
            const labelValue = input ? parseInt(input.value, 10) : 0;
            label.classList.toggle('active', labelValue <= rating);
        });
        if (ratingText) {
            ratingText.textContent = rating + '.0 rating';
        }
    }

    ratingLabels.forEach(function(label) {
        label.addEventListener('click', function(event) {
            event.preventDefault();
            const input = document.getElementById(label.getAttribute('for'));
            if (input) {
                setRating(input.value);
            }
        });
    });

    const checkedRating = ratingInputs.find(function(input) { return input.checked; });
    if (checkedRating) {
        setRating(checkedRating.value);
    }

    const photoInput = document.querySelector('[data-experience-photo]');
    const uploadPrompt = document.querySelector('[data-upload-prompt]');
    const preview = document.querySelector('[data-upload-preview]');
    if (photoInput && uploadPrompt && preview) {
        const previewGrid = preview.querySelector('[data-upload-preview-grid]');
        const fileName = preview.querySelector('[data-upload-file-name]');

        let selectedFiles = []; // Array to store File objects

        function updateInputFiles() {
            const dataTransfer = new DataTransfer();
            selectedFiles.forEach(function(file) { dataTransfer.items.add(file); });
            photoInput.files = dataTransfer.files;
        }

        function renderSelectedFiles() {
            if (!selectedFiles.length) {
                preview.hidden = true;
                uploadPrompt.hidden = false;
                previewGrid.innerHTML = '';
                fileName.textContent = '';
                updateInputFiles();
                return;
            }

            previewGrid.innerHTML = '';
            selectedFiles.forEach(function(file, index) {
                const wrapper = document.createElement('div');
                wrapper.className = 'upload-preview-item';
                
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'upload-preview-remove';
                removeBtn.innerHTML = '<i class="fas fa-times"></i>';
                removeBtn.onclick = function(e) {
                    e.preventDefault();
                    selectedFiles.splice(index, 1);
                    renderSelectedFiles();
                };

                wrapper.appendChild(img);
                wrapper.appendChild(removeBtn);
                previewGrid.appendChild(wrapper);
            });
            
            fileName.textContent = selectedFiles.length === 1 ? selectedFiles[0].name : selectedFiles.length + ' photos selected';
            uploadPrompt.hidden = false; // keep prompt visible to add more
            uploadPrompt.style.marginTop = '15px';
            preview.hidden = false;
            
            updateInputFiles();
        }

        function handleFiles(fileList) {
            const files = Array.from(fileList || []);
            if (!files.length) return;

            if (files.some(function(file) { return !file.type.match(/^image\//); })) {
                alert('Please select only image files.');
                return;
            }
            
            if (selectedFiles.length + files.length > 5) {
                alert('You can only upload up to 5 photos.');
                return;
            }
            
            selectedFiles = selectedFiles.concat(files);
            renderSelectedFiles();
        }

        photoInput.addEventListener('change', function() {
            if (photoInput.files && photoInput.files.length > 0) {
                const filesToAdd = Array.from(photoInput.files);
                handleFiles(filesToAdd);
            }
        });

        ['dragenter', 'dragover'].forEach(function(eventName) {
            uploadPrompt.addEventListener(eventName, function(event) {
                event.preventDefault();
                uploadPrompt.classList.add('drag-over');
            });
            preview.addEventListener(eventName, function(event) {
                event.preventDefault();
                preview.classList.add('drag-over');
            });
        });

        ['dragleave', 'drop'].forEach(function(eventName) {
            uploadPrompt.addEventListener(eventName, function(event) {
                event.preventDefault();
                uploadPrompt.classList.remove('drag-over');
            });
            preview.addEventListener(eventName, function(event) {
                event.preventDefault();
                preview.classList.remove('drag-over');
            });
        });

        [uploadPrompt, preview].forEach(function(dropTarget) {
            dropTarget.addEventListener('drop', function(event) {
                event.preventDefault();
                dropTarget.classList.remove('drag-over');
                const files = event.dataTransfer && event.dataTransfer.files;
                handleFiles(files);
            });
        });

        const form = photoInput.closest('form');
        if (form) {
            form.addEventListener('submit', function() {
                updateInputFiles();
            });
        }
    }

    const modal = document.getElementById('experienceModal');
    if (modal) {
        const gallery = document.getElementById('experienceModalGallery');
        const title = document.getElementById('experienceModalTitle');
        const meta = document.getElementById('experienceModalMeta');
        const rating = document.getElementById('experienceModalRating');
        const story = document.getElementById('experienceModalStory');
        const traveler = document.getElementById('experienceModalTraveler');
        const country = document.getElementById('experienceModalCountry');
        const destination = document.getElementById('experienceModalDestination');
        const date = document.getElementById('experienceModalDate');
        const type = document.getElementById('experienceModalType');

        function stars(value) {
            const count = Math.max(1, Math.min(5, parseInt(value, 10) || 5));
            return '★'.repeat(count) + '☆'.repeat(5 - count) + ' ' + count + '.0';
        }

        function openModal(data) {
            gallery.innerHTML = '';
            const photos = Array.isArray(data.photos) ? data.photos.filter(Boolean) : [];
            if (photos.length) {
                modal.querySelector('.experience-modal-dialog').classList.remove('no-photo');
                gallery.hidden = false;
                photos.forEach(function(path) {
                    const img = document.createElement('img');
                    img.src = path;
                    img.alt = data.title || 'Experience photo';
                    gallery.appendChild(img);
                });
            } else {
                modal.querySelector('.experience-modal-dialog').classList.add('no-photo');
                gallery.hidden = true;
            }
            title.textContent = data.title || '';
            meta.textContent = (data.destination || '') + (data.country ? ' · ' + data.country : '');
            rating.textContent = stars(data.rating);
            story.textContent = '"' + (data.story || '') + '"';
            traveler.textContent = data.full_name || '-';
            country.textContent = data.country || '-';
            destination.textContent = data.destination || '-';
            date.textContent = data.trip_date || '-';
            type.textContent = data.trip_type || '-';
            modal.hidden = false;
            document.body.classList.add('experience-modal-open');
        }

        function closeModal() {
            modal.hidden = true;
            document.body.classList.remove('experience-modal-open');
        }

        document.querySelectorAll('[data-experience-card]').forEach(function(card) {
            function show() {
                try {
                    openModal(JSON.parse(card.getAttribute('data-experience') || '{}'));
                } catch (error) {}
            }
            card.addEventListener('click', show);
            card.addEventListener('keydown', function(event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    show();
                }
            });
        });

        modal.querySelectorAll('[data-close-experience-modal]').forEach(function(node) {
            node.addEventListener('click', closeModal);
        });
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && !modal.hidden) {
                closeModal();
            }
        });
    }
});
</script>
<?php include_once __DIR__ . '/partials/footer.php'; ?>
