<?php
$page_title = 'Craft Your Perfect Journey - Vandila Tours';
$body_class = 'page-customize-tour';
$extra_css = ['assets/css/customize-tour.css'];
include_once __DIR__ . '/partials/header.php';

$h = fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$countries = ['Sri Lanka', 'India', 'United Kingdom', 'Australia', 'France', 'Germany', 'United States', 'China', 'Singapore', 'Malaysia', 'Other'];
$categories = ['Classic Sri Lanka', 'Wildlife & Safari', 'Culture & Heritage', 'Beach & Relaxation', 'Nature & Hiking', 'Adventure Sports', 'Honeymoon', 'Family Holiday'];
$interests = ['Wildlife & Safaris', 'Beaches & Relaxation', 'Culture & Heritage', 'Nature & Hiking', 'Adventure Sports', 'Local Food & Culinary', 'City Life & Shopping'];
$dietary = ['Vegetarian', 'Vegan', 'Halal', 'Gluten-Free', 'Pescatarian'];
$purposes = ['Family Vacation', 'Honeymoon', 'Anniversary', 'Birthday', 'Solo Adventure', 'Friend Group'];
?>

<section class="custom-hero">
    <div class="custom-hero__media"></div>
    <div class="container custom-hero__inner">
        <span class="custom-eyebrow">CUSTOM TRIP PLANNER</span>
        <h1>Craft Your Perfect Journey</h1>
        <p>Tell us your travel preferences and our experts will design a personalized Sri Lanka itinerary just for you.</p>
        <div class="custom-hero__chips">
            <span><i class="far fa-pen-to-square"></i>Tailor-made<br>itineraries</span>
            <span><i class="far fa-user"></i>Local<br>experts</span>
            <span><i class="far fa-clock"></i>Fast<br>response</span>
            <span><i class="far fa-heart"></i>No<br>obligation</span>
        </div>
    </div>
</section>

<main class="custom-page">
    <div class="container custom-layout">
        <section class="custom-form-card">
            <div class="custom-form-header">
                <h2>Plan Your Dream Trip</h2>
                <div class="custom-progress">
                    <i class="far fa-clock"></i> Takes 3–5 minutes
                </div>
            </div>

            <?php if (!empty($success)): ?>
                <div class="custom-alert custom-alert--success"><?php echo $h($success); ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="custom-alert custom-alert--error"><?php echo $h($error); ?></div>
            <?php endif; ?>

            <form id="customTourForm" method="post" action="customize-tour.php" enctype="multipart/form-data">
                <fieldset class="custom-section">
                    <legend><span>1</span><i class="far fa-user"></i>Primary Contact Information</legend>
                    <div class="custom-grid custom-grid--2">
                        <label>Full Name *<input type="text" name="full_name" placeholder="e.g. John Doe" required></label>
                        <label>Email Address *<input type="email" name="email" placeholder="e.g. john@example.com" required></label>
                        <label>Phone / WhatsApp *
                            <span class="custom-phone">
                                <select name="phone_code"><option value="+94">🇱🇰 +94</option><option value="+91">🇮🇳 +91</option><option value="+44">🇬🇧 +44</option><option value="+61">🇦🇺 +61</option><option value="+1">🇺🇸 +1</option></select>
                                <input type="tel" name="phone" placeholder="77 123 4567" required>
                            </span>
                        </label>
                        <label>Country of Residence / Nationality *
                            <select name="country" required>
                                <option value="">Select your country</option>
                                <?php foreach ($countries as $country): ?><option value="<?php echo $h($country); ?>"><?php echo $h($country); ?></option><?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                </fieldset>

                <fieldset class="custom-section">
                    <legend><span>2</span><i class="fas fa-location-dot"></i>Trip Basics</legend>
                    <div class="custom-grid custom-grid--2">
                        <label>Destination / Route<input type="text" name="destination_route" placeholder="e.g. Classic Sri Lanka Route" required></label>
                        <label>Tour Category
                            <select name="tour_category" required>
                                <option value="">Select category</option>
                                <?php foreach ($categories as $category): ?><option value="<?php echo $h($category); ?>"><?php echo $h($category); ?></option><?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                    <div class="custom-grid custom-grid--4">
                        <label>Start Date<input type="date" name="start_date"></label>
                        <label>Duration (Days)<input type="number" name="duration_days" min="1" placeholder="e.g. 7"></label>
                        <label>Adults
                            <select name="adults"><?php for ($i = 1; $i <= 12; $i++): ?><option value="<?php echo $i; ?>" <?php echo $i === 2 ? 'selected' : ''; ?>><?php echo $i; ?></option><?php endfor; ?></select>
                        </label>
                        <label>Children
                            <select name="children" id="childrenSelect"><?php for ($i = 0; $i <= 8; $i++): ?><option value="<?php echo $i; ?>"><?php echo $i; ?></option><?php endfor; ?></select>
                        </label>
                    </div>
                    <div class="custom-grid custom-grid--2 custom-align-end">
                        <label class="custom-check"><input type="checkbox" name="flexible_dates" value="1"> My dates are flexible by +/- 3 days</label>
                        <div id="childrenAgesWrapper" class="custom-conditional-field" hidden>
                            <label>Children Ages (if applicable)<input type="text" name="children_ages" placeholder="e.g. 5, 8"></label>
                        </div>
                    </div>
                    
                    <div class="custom-toggle-group">
                        <div class="custom-toggle-row">
                            <span>Have you already booked your flights?</span>
                            <input type="radio" id="flightYes" name="flights_booked" value="Yes"><label for="flightYes">Yes</label>
                            <input type="radio" id="flightNo" name="flights_booked" value="No" checked><label for="flightNo">No</label>
                        </div>
                        <div id="flightTimesWrapper" class="custom-conditional-field" hidden>
                            <div class="custom-grid custom-grid--2 custom-dashed">
                                <label>Arrival Time (Optional)<input type="time" name="arrival_time"></label>
                                <label>Departure Time (Optional)<input type="time" name="departure_time"></label>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="custom-section">
                    <legend><span>3</span><i class="fas fa-dollar-sign"></i>Budget & Travel Style</legend>
                    <div class="custom-grid custom-grid--2">
                        <div>
                            <b>Estimated Budget</b>
                            <div class="custom-segments">
                                <input type="radio" id="budgetStandard" name="budget_tier" value="Standard" checked><label for="budgetStandard">Standard</label>
                                <input type="radio" id="budgetPremium" name="budget_tier" value="Premium"><label for="budgetPremium">Premium</label>
                                <input type="radio" id="budgetLuxury" name="budget_tier" value="Luxury"><label for="budgetLuxury">Luxury</label>
                            </div>
                        </div>
                        <div>
                            <b>Pace of Travel</b>
                            <div class="custom-segments">
                                <input type="radio" id="paceFast" name="pace" value="Fast-paced"><label for="paceFast">Fast-paced</label>
                                <input type="radio" id="paceModerate" name="pace" value="Moderate" checked><label for="paceModerate">Moderate</label>
                                <input type="radio" id="paceRelaxed" name="pace" value="Relaxed"><label for="paceRelaxed">Relaxed</label>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="custom-section">
                    <legend><span>4</span><i class="far fa-star"></i>Interests & Experiences <small>(Select all that apply)</small></legend>
                    <div class="custom-pills">
                        <?php foreach ($interests as $interest): ?>
                            <label><input type="checkbox" name="interests[]" value="<?php echo $h($interest); ?>"><i class="far fa-square-check"></i><?php echo $h($interest); ?></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <fieldset class="custom-section">
                    <legend><span>5</span><i class="fas fa-wheelchair-move"></i>Health, Dietary & Accessibility</legend>
                    <div class="custom-grid custom-grid--2">
                        <div>
                            <b>Dietary Preferences <small>(Select all that apply)</small></b>
                            <div class="custom-mini-checks">
                                <?php foreach ($dietary as $item): ?><label><input type="checkbox" name="dietary[]" value="<?php echo $h($item); ?>"><?php echo $h($item); ?></label><?php endforeach; ?>
                            </div>
                            <label>Other / Allergies<input type="text" name="allergies" placeholder="Please specify any allergies or other requirements"></label>
                        </div>
                        <div>
                            <b>Mobility Restrictions / Accessibility Needs?</b>
                            <div class="custom-segments custom-segments--short">
                                <input type="radio" id="mobilityYes" name="mobility_restrictions" value="Yes"><label for="mobilityYes">Yes</label>
                                <input type="radio" id="mobilityNo" name="mobility_restrictions" value="No" checked><label for="mobilityNo">No</label>
                            </div>
                            <div id="accessibilityDetailsWrapper" class="custom-conditional-field" hidden>
                                <label>Please provide details (Optional)<textarea name="accessibility_details" rows="2" placeholder="Let us know how we can assist you better."></textarea></label>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="custom-section">
                    <legend><span>6</span><i class="far fa-heart"></i>Purpose of Trip</legend>
                    <div class="custom-pills custom-pills--purpose">
                        <?php foreach ($purposes as $purpose): ?>
                            <label><input type="radio" name="trip_purpose" value="<?php echo $h($purpose); ?>"><i class="far fa-heart"></i><?php echo $h($purpose); ?></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <fieldset class="custom-section">
                    <legend><span>7</span><i class="far fa-note-sticky"></i>Additional Notes</legend>
                    <label>Share any special requests, places you want to visit, celebrations, or anything else we should know.
                        <textarea name="special_requests" rows="3" placeholder="e.g. We would love to visit the hill country, enjoy local food experiences, and relax at the beach."></textarea>
                    </label>
                </fieldset>

                <div class="custom-submit-row">
                    <label class="custom-check"><input type="checkbox" name="agree_contact" value="1" required> I agree to be contacted regarding this custom trip request.</label>
                    <div class="custom-submit-actions">
                        <button type="button" class="custom-btn custom-btn--outline" id="saveCustomDraft">Save for Later <i class="far fa-bookmark"></i></button>
                        <button type="submit" class="custom-btn custom-btn--gold">Submit Custom Request <i class="fas fa-paper-plane"></i></button>
                    </div>
                </div>
            </form>
        </section>

        <aside class="custom-sidebar">
            <div class="custom-side-card custom-side-card--steps">
                <h2>What happens next?</h2>
                <ul class="custom-steps-list">
                    <li>
                        <div class="step-num">1</div>
                        <div class="step-text"><strong>Submit your preferences</strong><br>Tell us what you love.</div>
                    </li>
                    <li>
                        <div class="step-num">2</div>
                        <div class="step-text"><strong>Expert review</strong><br>Our travel designers craft your plan.</div>
                    </li>
                    <li>
                        <div class="step-num">3</div>
                        <div class="step-text"><strong>Get your itinerary</strong><br>Receive a personalized proposal.</div>
                    </li>
                    <li>
                        <div class="step-num">4</div>
                        <div class="step-text"><strong>Confirm & go!</strong><br>Tweak details, confirm, and enjoy.</div>
                    </li>
                </ul>
            </div>
            <div class="custom-side-card custom-side-card--why">
                <h2>Why plan with Vandila?</h2>
                <article><i class="fas fa-people-group"></i><div><h3>Local Expertise</h3><p>Our team lives and breathes Sri Lanka. We know the hidden gems.</p></div></article>
                <article><i class="far fa-clipboard"></i><div><h3>Tailor-Made Itineraries</h3><p>Every journey is designed around your preferences and travel style.</p></div></article>
                <article><i class="far fa-circle-check"></i><div><h3>Trusted & Reliable</h3><p>Hundreds of happy travelers trust us for seamless experiences.</p></div></article>
                <article><i class="far fa-building"></i><div><h3>Handpicked Stays</h3><p>Carefully selected hotels and unique stays for unforgettable comfort.</p></div></article>
                <img class="custom-line-art" src="assets/images/customtourart.webp" alt="" aria-hidden="true">
            </div>
            <div class="custom-side-card custom-side-card--help">
                <h3>Need Help?</h3>
                <p>Our travel experts are ready to assist you.</p>
                <a href="tel:+94776288279"><i class="fas fa-phone"></i>+94776288279</a>
                <a href="mailto:samithsisira1972@gmail.com"><i class="far fa-envelope"></i>samithsisira1972@gmail.com</a>
                <a href="https://wa.me/94776288279" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i>WhatsApp: +94776288279</a>
                <button type="button" class="custom-help-wechat" data-custom-wechat-open><i class="fab fa-weixin"></i>WeChat QR</button>
            </div>
        </aside>
    </div>
</main>

<div class="custom-wechat-modal" id="customWechatModal" hidden>
    <div class="custom-wechat-backdrop" data-custom-wechat-close></div>
    <div class="custom-wechat-dialog" role="dialog" aria-modal="true" aria-label="WeChat QR code">
        <button type="button" class="custom-wechat-close" data-custom-wechat-close aria-label="Close">&times;</button>
        <h2>Scan WeChat QR</h2>
        <img src="assets/images/wechat-qr.jpeg" alt="WeChat QR code">
    </div>
</div>

<?php include_once __DIR__ . '/partials/footer.php'; ?>

<script>
(function() {
  const form = document.getElementById('customTourForm');
  const draftKey = 'vandila_custom_tour_draft';

  // --- Conditional Logic Handlers ---
  const childrenSelect = document.getElementById('childrenSelect');
  const childrenAgesWrapper = document.getElementById('childrenAgesWrapper');
  
  const flightRadios = document.querySelectorAll('input[name="flights_booked"]');
  const flightTimesWrapper = document.getElementById('flightTimesWrapper');
  
  const mobilityRadios = document.querySelectorAll('input[name="mobility_restrictions"]');
  const accessibilityDetailsWrapper = document.getElementById('accessibilityDetailsWrapper');

  function updateConditionalFields() {
      // Children ages
      if (parseInt(childrenSelect.value) > 0) {
          childrenAgesWrapper.hidden = false;
          setTimeout(() => childrenAgesWrapper.classList.add('is-visible'), 10);
      } else {
          childrenAgesWrapper.classList.remove('is-visible');
          setTimeout(() => { if(parseInt(childrenSelect.value) === 0) childrenAgesWrapper.hidden = true; }, 300);
      }

      // Flights
      const isFlightBooked = document.getElementById('flightYes').checked;
      if (isFlightBooked) {
          flightTimesWrapper.hidden = false;
          setTimeout(() => flightTimesWrapper.classList.add('is-visible'), 10);
      } else {
          flightTimesWrapper.classList.remove('is-visible');
          setTimeout(() => { if(!document.getElementById('flightYes').checked) flightTimesWrapper.hidden = true; }, 300);
      }

      // Mobility
      const hasMobility = document.getElementById('mobilityYes').checked;
      if (hasMobility) {
          accessibilityDetailsWrapper.hidden = false;
          setTimeout(() => accessibilityDetailsWrapper.classList.add('is-visible'), 10);
      } else {
          accessibilityDetailsWrapper.classList.remove('is-visible');
          setTimeout(() => { if(!document.getElementById('mobilityYes').checked) accessibilityDetailsWrapper.hidden = true; }, 300);
      }
  }

  // Bind change events for conditional logic
  childrenSelect.addEventListener('change', updateConditionalFields);
  flightRadios.forEach(r => r.addEventListener('change', updateConditionalFields));
  mobilityRadios.forEach(r => r.addEventListener('change', updateConditionalFields));


  // --- Form Draft & Submission ---
  function serializeForm() {
    const data = {};
    new FormData(form).forEach((value, key) => {
      if (key.endsWith('[]')) {
        data[key] = data[key] || [];
        data[key].push(value);
      } else {
        data[key] = value;
      }
    });
    return data;
  }

  function restoreDraft() {
    try {
      const draft = JSON.parse(localStorage.getItem(draftKey) || '{}');
      Object.keys(draft).forEach(key => {
        const nodes = form.querySelectorAll('[name="' + CSS.escape(key) + '"]');
        nodes.forEach(node => {
          if (node.type === 'checkbox' || node.type === 'radio') {
            const values = Array.isArray(draft[key]) ? draft[key] : [draft[key]];
            node.checked = values.includes(node.value);
          } else {
            node.value = draft[key];
          }
        });
      });
    } catch (err) {}
  }

  function saveDraft() {
    try {
      localStorage.setItem(draftKey, JSON.stringify(serializeForm()));
    } catch (err) {}
  }

  restoreDraft();
  updateConditionalFields(); // Apply conditional logic to restored draft data

  form.addEventListener('input', saveDraft);
  form.addEventListener('change', saveDraft);
  document.getElementById('saveCustomDraft').addEventListener('click', function() {
    saveDraft();
    this.innerHTML = 'Saved <i class="fas fa-check"></i>';
    setTimeout(() => this.innerHTML = 'Save for Later <i class="far fa-bookmark"></i>', 1600);
  });

  form.addEventListener('submit', function(event) {
    event.preventDefault();

    // Basic validation: agree_contact checkbox
    const agreeBox = form.querySelector('[name="agree_contact"]');
    if (agreeBox && !agreeBox.checked) {
      alert('Please agree to be contacted before submitting.');
      agreeBox.focus();
      return;
    }

    const button = form.querySelector('button[type="submit"]');
    const original = button.innerHTML;
    button.disabled = true;
    button.classList.add('is-loading');
    button.innerHTML = 'Preparing... <i class="fas fa-spinner fa-spin"></i>';

    // Build the payload from the form fields
    const fd = serializeForm();

    const fields = {};
    if (fd['full_name'])         fields['Name']              = fd['full_name'];
    if (fd['email'])             fields['Email']             = fd['email'];
    if (fd['phone_code'] || fd['phone'])
                                 fields['Phone / WhatsApp']  = (fd['phone_code'] || '') + ' ' + (fd['phone'] || '');
    if (fd['country'])           fields['Country']           = fd['country'];
    if (fd['destination_route']) fields['Destination / Route'] = fd['destination_route'];
    if (fd['tour_category'])     fields['Tour Category']     = fd['tour_category'];
    if (fd['start_date'])        fields['Start Date']        = fd['start_date'];
    if (fd['duration_days'])     fields['Duration (Days)']   = fd['duration_days'];
    if (fd['adults'])            fields['Adults']            = fd['adults'];
    
    // Only include conditional fields if they are relevant
    if (fd['children']) {
        fields['Children'] = fd['children'];
        if (parseInt(fd['children']) > 0 && fd['children_ages']) {
            fields['Children Ages'] = fd['children_ages'];
        }
    }
    
    if (fd['flights_booked']) {
        fields['Flights Booked'] = fd['flights_booked'];
        if (fd['flights_booked'] === 'Yes') {
            if (fd['arrival_time']) fields['Arrival Time'] = fd['arrival_time'];
            if (fd['departure_time']) fields['Departure Time'] = fd['departure_time'];
        }
    }

    if (fd['budget_tier'])      fields['Budget']            = fd['budget_tier'];
    if (fd['pace'])             fields['Pace']              = fd['pace'];
    if (fd['interests[]'])      fields['Interests']         = Array.isArray(fd['interests[]']) ? fd['interests[]'].join(', ') : fd['interests[]'];
    if (fd['dietary[]'])        fields['Dietary']           = Array.isArray(fd['dietary[]']) ? fd['dietary[]'].join(', ') : fd['dietary[]'];
    
    if (fd['mobility_restrictions']) {
        fields['Mobility Needs'] = fd['mobility_restrictions'];
        if (fd['mobility_restrictions'] === 'Yes' && fd['accessibility_details']) {
            fields['Accessibility Details'] = fd['accessibility_details'];
        }
    }

    if (fd['trip_purpose'])     fields['Purpose']           = fd['trip_purpose'];

    const notes = fd['special_requests'] || '';

    const payload = {
      title: 'Custom Tour Request',
      whatsappNumber: '94776288279',
      fields: fields,
      notes: notes
    };

    button.disabled = false;
    button.classList.remove('is-loading');
    button.innerHTML = original;

    // Save draft reference
    try {
      localStorage.setItem('vandila_custom_tour_last_submission', JSON.stringify(payload));
    } catch(e) {}

    // Open the messenger selection modal
    if (window.VandilaTripContact) {
      window.VandilaTripContact.open(payload);
    } else {
      // Fallback: direct WhatsApp
      let msg = '🌴 Vandila Tours – Custom Tour Request\n──────────────────────\n';
      Object.keys(fields).forEach(function(k){ if(fields[k]) msg += '• ' + k + ': ' + fields[k] + '\n'; });
      if (notes) msg += '📝 Notes: ' + notes + '\n';
      window.open('https://wa.me/94776288279?text=' + encodeURIComponent(msg), '_blank');
    }
  });

  <?php if (!empty($submittedContactPayload)): ?>
  window.addEventListener('load', function() {
    if (window.VandilaTripContact) {
      window.VandilaTripContact.open(<?php echo json_encode($submittedContactPayload); ?>);
    }
  });
  <?php endif; ?>

  // Auto-resize for Additional Notes text area
  const notesTextArea = document.querySelector('textarea[name="special_requests"]');
  if (notesTextArea) {
      notesTextArea.style.overflow = 'hidden';
      const resizeTextArea = function() {
          this.style.height = 'auto';
          this.style.height = (this.scrollHeight + 2) + 'px';
      };
      notesTextArea.addEventListener('input', resizeTextArea);
      // initial resize in case of restored draft
      setTimeout(resizeTextArea.bind(notesTextArea), 0);
  }

  const customWechatModal = document.getElementById('customWechatModal');
  if (customWechatModal) {
    document.querySelectorAll('[data-custom-wechat-open]').forEach(button => {
      button.addEventListener('click', () => {
        customWechatModal.hidden = false;
        document.body.style.overflow = 'hidden';
      });
    });
    customWechatModal.querySelectorAll('[data-custom-wechat-close]').forEach(node => {
      node.addEventListener('click', () => {
        customWechatModal.hidden = true;
        document.body.style.overflow = '';
      });
    });
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && !customWechatModal.hidden) {
        customWechatModal.hidden = true;
        document.body.style.overflow = '';
      }
    });
  }
})();
</script>
