<?php
$body_class = 'page-tour-details';
$page_title = ($tour['title'] ?? 'Tour') . ' - Vandila Tours';
$extra_css = ['assets/css/tour-details.css'];

function td_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$gallery = !empty($tour['gallery_images']) ? array_values($tour['gallery_images']) : [$tour['cover_image']];
$adultPrice = (float)$tour['price'];
$childPrice = !empty($tour['child_price_same_as_adult']) ? $adultPrice : (float)($tour['child_price'] ?: $adultPrice * 0.7);
$whatsapp = '94776288279';
$wechat = 'Vandila Tours';
$reviews = $tour['reviews_json'] ?? [];

include_once __DIR__ . '/partials/header.php';
?>

<section class="td-hero" style="background-image:url('<?php echo td_h($tour['cover_image']); ?>')">
    <div class="td-hero__shade"></div>
    <div class="td-wrap td-hero__content">
        <nav><a href="index.php">Home</a><i class="fas fa-chevron-right"></i><a href="tours.php">Tours</a><i class="fas fa-chevron-right"></i><span><?php echo td_h($tour['title']); ?></span></nav>
        <h1><?php echo td_h($tour['title']); ?></h1>
        <p><?php echo td_h($tour['subtitle']); ?></p>
        <div class="td-hero__meta">
            <span><i class="fas fa-location-dot"></i><?php echo td_h($tour['tour_type'] ?: $tour['category']); ?></span>
            <span><i class="far fa-clock"></i><?php echo td_h($tour['duration']); ?></span>
            <span><i class="fas fa-users"></i><?php echo td_h($tour['group_size']); ?></span>
        </div>
        <aside class="td-hero-price">
            <span>From</span>
            <strong data-lkr="<?php echo td_h($adultPrice); ?>"><?php echo vt_money($adultPrice); ?></strong>
            <small>Per Person</small>
            <label class="td-currency-switcher">
                <span>Currency</span>
                <select data-currency-select aria-label="Tour currency">
                    <?php foreach (vt_currency_options() as $code => $meta): ?>
                        <option value="<?php echo td_h($code); ?>" <?php echo vt_currency_code() === $code ? 'selected' : ''; ?>>
                            <?php echo td_h($code); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <a href="javascript:void(0);" data-open-availability>Check Availability</a>
        </aside>
    </div>
</section>

<nav class="td-tabs" id="tdTabs">
    <button class="active" data-tab="overview"><i class="fas fa-hand-holding-heart"></i>Overview</button>
    <button data-tab="itinerary"><i class="far fa-calendar-alt"></i>Itinerary</button>
    <button data-tab="important"><i class="fas fa-circle-info"></i>Important Info</button>
    <button data-tab="reviews"><i class="far fa-star"></i>Reviews</button>
</nav>

<main class="td-wrap td-layout">
    <section class="td-main">
        <article class="td-panel active" id="tab-overview">
            <h2>Tour Overview</h2>
            <p><?php echo nl2br(td_h($tour['overview'])); ?></p>

            <div class="td-feature-row">
                <?php foreach (($tour['feature_points'] ?? []) as $feature): ?>
                    <div>
                        <i class="fas <?php echo td_h($feature['icon'] ?? 'fa-check'); ?>"></i>
                        <h3><?php echo td_h($feature['title'] ?? 'Included'); ?></h3>
                        <p><?php echo td_h($feature['text'] ?? ''); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="td-gallery">
                <img class="td-gallery-main" src="<?php echo td_h($gallery[0]); ?>" alt="<?php echo td_h($tour['title']); ?>">
                <div class="td-thumbs">
                    <?php foreach (array_slice($gallery, 0, 6) as $index => $image): ?>
                        <button type="button" data-image="<?php echo td_h($image); ?>">
                            <img src="<?php echo td_h($image); ?>" alt="Tour photo <?php echo $index + 1; ?>">
                        </button>
                    <?php endforeach; ?>
                    <?php if (count($gallery) > 6): ?><span>+<?php echo count($gallery) - 6; ?><br>Photos</span><?php endif; ?>
                </div>
            </div>

            <h2>Tour Highlights</h2>
            <ul class="td-check-grid">
                <?php foreach (($tour['highlights'] ?? []) as $highlight): ?>
                    <li><i class="fas fa-check"></i><?php echo td_h($highlight); ?></li>
                <?php endforeach; ?>
            </ul>

            <div class="td-ready">
                <i class="far fa-calendar-days"></i>
                <div>
                    <h3>Ready to Explore Sri Lanka's Heritage?</h3>
                    <p>Book this tour now and create memories that last a lifetime.</p>
                </div>
                <button type="button" data-open-availability>Enquire Now</button>
            </div>
        </article>

        <article class="td-panel" id="tab-itinerary">
            <h2>Generated Tour Documentation</h2>
            <div class="td-document">
                <h3>Vandila Tours - Provisional Travel Itinerary</h3>
                <p>This document summarizes the selected tour, travel dates, participant count, estimated charges, inclusions, exclusions and essential conditions. Final confirmation is issued only after availability is verified by Vandila Tours.</p>
                <dl>
                    <div><dt>Tour</dt><dd><?php echo td_h($tour['title']); ?></dd></div>
                    <div><dt>Duration</dt><dd><?php echo td_h($tour['duration']); ?></dd></div>
                    <div><dt>Tour Type</dt><dd><?php echo td_h($tour['tour_type']); ?></dd></div>
                    <div><dt>Start/End</dt><dd><?php echo td_h($tour['start_end_location']); ?></dd></div>
                    <div><dt>Transport</dt><dd><?php echo td_h($tour['transport']); ?></dd></div>
                </dl>
                <h3>Daily Itinerary</h3>
                <?php foreach (($tour['itinerary'] ?? []) as $day): ?>
                    <section>
                        <h4>Day <?php echo td_h($day['day'] ?? ''); ?>: <?php echo td_h($day['title'] ?? ''); ?></h4>
                        <p><?php echo td_h($day['description'] ?? ''); ?></p>
                    </section>
                <?php endforeach; ?>
                <h3>Legal Notes</h3>
                <ol>
                    <?php foreach (($tour['legal_notes'] ?? []) as $note): ?><li><?php echo td_h($note); ?></li><?php endforeach; ?>
                </ol>
            </div>
        </article>

        <article class="td-panel" id="tab-important">
            <h2>Important Info</h2>
            <ul class="td-info-list">
                <?php foreach (($tour['important_info'] ?? []) as $info): ?><li><i class="fas fa-circle-info"></i><?php echo td_h($info); ?></li><?php endforeach; ?>
            </ul>
            <h2>Included</h2>
            <ul class="td-check-grid">
                <?php foreach (($tour['inclusions'] ?? []) as $item): ?><li><i class="fas fa-check"></i><?php echo td_h($item); ?></li><?php endforeach; ?>
            </ul>
            <h2>Not Included</h2>
            <ul class="td-info-list">
                <?php foreach (($tour['exclusions'] ?? []) as $item): ?><li><i class="fas fa-xmark"></i><?php echo td_h($item); ?></li><?php endforeach; ?>
            </ul>
        </article>

        <article class="td-panel" id="tab-reviews">
            <h2>Reviews</h2>
            <?php foreach ($reviews as $review): ?>
                <div class="td-review">
                    <strong><?php echo td_h($review['name'] ?? 'Guest'); ?></strong>
                    <span><?php echo str_repeat('*', (int)($review['rating'] ?? 5)); ?></span>
                    <p><?php echo td_h($review['comment'] ?? ''); ?></p>
                </div>
            <?php endforeach; ?>
        </article>
    </section>

    <aside class="td-sidebar" id="availability">
        <div class="td-summary-card">
            <h2>Tour Summary</h2>
            <dl>
                <div><dt><i class="far fa-clock"></i>Duration</dt><dd><?php echo td_h($tour['duration']); ?></dd></div>
                <div><dt><i class="fas fa-location-dot"></i>Start/End Location</dt><dd><?php echo td_h($tour['start_end_location']); ?></dd></div>
                <div><dt><i class="fas fa-people-group"></i>Tour Type</dt><dd><?php echo td_h($tour['tour_type']); ?></dd></div>
                <div><dt><i class="fas fa-users"></i>Group Size</dt><dd><?php echo td_h($tour['group_size']); ?></dd></div>
                <div><dt><i class="fas fa-car"></i>Transport</dt><dd><?php echo td_h($tour['transport']); ?></dd></div>
                <div><dt><i class="far fa-calendar"></i>Best Time to Visit</dt><dd><?php echo td_h($tour['best_time_to_visit']); ?></dd></div>
            </dl>
        </div>

        <div class="td-booking-card">
            <span>Price Per Person</span>
            <strong data-lkr="<?php echo td_h($adultPrice); ?>"><?php echo vt_money($adultPrice); ?></strong>
            <small>Child price: <span data-lkr="<?php echo td_h($childPrice); ?>"><?php echo vt_money($childPrice); ?></span></small>
            <label class="td-booking-currency">Currency
                <select data-currency-select aria-label="Booking currency">
                    <?php foreach (vt_currency_options() as $code => $meta): ?>
                        <option value="<?php echo td_h($code); ?>" <?php echo vt_currency_code() === $code ? 'selected' : ''; ?>>
                            <?php echo td_h($code . ' - ' . $meta['label']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Adults<input id="adults" type="number" min="1" value="2"></label>
            <label>Children<input id="children" type="number" min="0" value="0"></label>
            <label>Travel Date<input id="travelDate" type="date"></label>
            <div class="td-total"><span>Total Estimate</span><strong id="totalPrice" data-lkr="<?php echo td_h($adultPrice * 2); ?>"><?php echo td_h(vt_currency_service()->format($adultPrice * 2)); ?></strong></div>
            <button type="button" data-open-availability>Check Availability</button>
            <button type="button" id="downloadDoc">Download Itinerary (PDF)</button>
        </div>

        <div class="td-help">
            <h3>Need Help?</h3>
            <p>Our travel experts are ready to assist you.</p>
            <a href="tel:+94776288279"><i class="fas fa-phone"></i>+94776288279</a>
            <a href="mailto:samithsisira1972@gmail.com"><i class="far fa-envelope"></i>samithsisira1972@gmail.com</a>
            <a href="https://wa.me/<?php echo td_h($whatsapp); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i>WhatsApp: +94776288279</a>
            <button type="button" class="td-help-wechat" data-td-wechat-open><i class="fab fa-weixin"></i>WeChat QR</button>
        </div>
    </aside>
</main>

<section class="td-trust">
    <div class="td-wrap">
        <div><i class="fas fa-shield-dollar"></i><strong>Best Price Guarantee</strong><span>No hidden fees.</span></div>
        <div><i class="far fa-calendar-check"></i><strong>Flexible Booking</strong><span>Easy date changes.</span></div>
        <div><i class="far fa-user-star"></i><strong>Trusted Local Experts</strong><span>Experienced guides.</span></div>
        <div><i class="fas fa-headset"></i><strong>24/7 Support</strong><span>We are here anytime.</span></div>
    </div>
</section>

<div class="td-modal" id="availabilityModal" role="dialog" aria-modal="true" aria-label="Tour availability">
    <div class="td-modal__panel">
        <button class="td-modal__close" type="button" aria-label="Close">&times;</button>
        <h2>Availability Summary</h2>
        <p id="modalSummary"></p>
        <div class="td-qr-row">
            <div>
                <div class="td-fake-qr" aria-label="WhatsApp QR"><span></span><span></span><span></span></div>
                <strong>WhatsApp</strong>
                <a id="whatsappBook" target="_blank" rel="noopener">Send Booking Details</a>
            </div>
            <div>
                <div class="td-fake-qr alt" aria-label="WeChat QR"><span></span><span></span><span></span></div>
                <strong>WeChat</strong>
                <button type="button" id="copyWechat">Copy WeChat Summary</button>
            </div>
        </div>
    </div>
</div>

<div class="td-wechat-modal" id="tdWechatModal" hidden>
    <div class="td-wechat-backdrop" data-td-wechat-close></div>
    <div class="td-wechat-dialog" role="dialog" aria-modal="true" aria-label="WeChat QR code">
        <button type="button" class="td-wechat-close" data-td-wechat-close aria-label="Close">&times;</button>
        <h2>Scan WeChat QR</h2>
        <img src="assets/images/wechat-qr.jpeg" alt="WeChat QR code">
    </div>
</div>

<?php include_once __DIR__ . '/partials/footer.php'; ?>

<script>
const adultPrice = <?php echo json_encode($adultPrice); ?>;
const childPrice = <?php echo json_encode($childPrice); ?>;
const tourTitle = <?php echo json_encode($tour['title']); ?>;
const whatsAppNumber = <?php echo json_encode($whatsapp); ?>;
const wechatId = <?php echo json_encode($wechat); ?>;

function bookingState() {
  const adults = Math.max(1, parseInt(document.getElementById('adults').value || '1', 10));
  const children = Math.max(0, parseInt(document.getElementById('children').value || '0', 10));
  const date = document.getElementById('travelDate').value || 'Flexible date';
  const total = adults * adultPrice + children * childPrice;
  return { adults, children, date, total };
}

function updatePrice() {
  const state = bookingState();
  const totalNode = document.getElementById('totalPrice');
  totalNode.dataset.lkr = String(state.total);
  if (window.VandilaCurrencyApi) {
    totalNode.textContent = window.VandilaCurrencyApi.formatFromLkr(state.total);
  } else {
    totalNode.textContent = 'LKR ' + new Intl.NumberFormat('en-US').format(state.total);
  }
}

function openAvailability() {
  const state = bookingState();
  const totalText = window.VandilaCurrencyApi ? window.VandilaCurrencyApi.formatFromLkr(state.total) : 'LKR ' + new Intl.NumberFormat('en-US').format(state.total);

  const fields = {
    'Tour': tourTitle,
    'Travel Date': state.date,
    'Adults': state.adults,
    'Children': state.children,
    'Estimated Total': totalText
  };

  if (window.VandilaTripContact) {
    window.VandilaTripContact.open({
      title: 'Tour Availability Request',
      whatsappNumber: '94776288279',
      fields: fields
    });
    return;
  }

  // Legacy fallback
  const summary = `Vandila Tours - Tour Availability Request\nTour: ${tourTitle}\nTravel Date: ${state.date}\nAdults: ${state.adults}\nChildren: ${state.children}\nEstimated Total: ${totalText}`;
  document.getElementById('modalSummary').textContent = summary;
  document.getElementById('whatsappBook').href = 'https://wa.me/94776288279?text=' + encodeURIComponent(summary);
  document.getElementById('availabilityModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}

document.querySelectorAll('#adults,#children').forEach(el => el.addEventListener('input', updatePrice));
document.querySelectorAll('[data-open-availability]').forEach(btn => btn.addEventListener('click', openAvailability));
const legacyModalClose = document.querySelector('.td-modal__close');
if (legacyModalClose) {
  legacyModalClose.addEventListener('click', () => {
    document.getElementById('availabilityModal').classList.remove('open');
    document.body.style.overflow = '';
  });
}
const legacyWechatCopy = document.getElementById('copyWechat');
if (legacyWechatCopy) {
  legacyWechatCopy.addEventListener('click', async () => {
    await navigator.clipboard.writeText(document.getElementById('modalSummary').textContent);
    legacyWechatCopy.textContent = 'Copied for WeChat';
  });
}
const tdWechatModal = document.getElementById('tdWechatModal');
if (tdWechatModal) {
  document.querySelectorAll('[data-td-wechat-open]').forEach(button => {
    button.addEventListener('click', () => {
      tdWechatModal.hidden = false;
      document.body.style.overflow = 'hidden';
    });
  });
  tdWechatModal.querySelectorAll('[data-td-wechat-close]').forEach(node => {
    node.addEventListener('click', () => {
      tdWechatModal.hidden = true;
      document.body.style.overflow = '';
    });
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !tdWechatModal.hidden) {
      tdWechatModal.hidden = true;
      document.body.style.overflow = '';
    }
  });
}
document.getElementById('downloadDoc').addEventListener('click', () => {
  document.querySelector('[data-tab="itinerary"]').click();
  window.print();
});
document.querySelectorAll('.td-tabs button').forEach(button => {
  button.addEventListener('click', () => {
    document.querySelectorAll('.td-tabs button').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.td-panel').forEach(p => p.classList.remove('active'));
    button.classList.add('active');
    document.getElementById('tab-' + button.dataset.tab).classList.add('active');
  });
});
document.querySelectorAll('.td-thumbs button').forEach(button => {
  button.addEventListener('click', () => document.querySelector('.td-gallery-main').src = button.dataset.image);
});
</script>
