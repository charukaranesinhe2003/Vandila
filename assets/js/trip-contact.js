/**
 * VandilaTripContact – Messenger contact modal
 * WhatsApp number: +94776288279
 * WeChat QR link: https://u.wechat.com/kOZaCfwhkOQDUgIovIqa_0w?s=4
 */
(function () {
  'use strict';

  var WHATSAPP_NUMBER = '94776288279';
  var WECHAT_QR_IMAGE = 'assets/images/wechat-qr.jpeg';
  var storageKey      = 'vandila_trip_contact_last';

  /* ── Helpers ─────────────────────────────────────────── */
  function escHtml(v) {
    return String(v || '').replace(/[&<>"']/g, function (c) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[c];
    });
  }

  function asText(value) {
    if (Array.isArray(value)) return value.filter(Boolean).join(', ');
    return String(value || '').trim();
  }

  function formatMessage(payload) {
    var title  = payload.title || 'Trip Request';
    var fields = payload.fields || {};
    var lines  = ['🌴 Vandila Tours – ' + title];
    lines.push('──────────────────────');
    Object.keys(fields).forEach(function (label) {
      var val = asText(fields[label]);
      if (val) lines.push('• ' + label + ': ' + val);
    });
    if (payload.notes) lines.push('📝 Notes: ' + payload.notes);
    lines.push('──────────────────────');
    lines.push('Thank you for choosing Vandila Tours!');
    return lines.join('\n');
  }

  /* ── QR code URL (QR Server API) ─────────────────────── */
  function whatsappQrUrl(message) {
    var waLink = 'https://wa.me/' + WHATSAPP_NUMBER + '?text=' + encodeURIComponent(message);
    return 'https://api.qrserver.com/v1/create-qr-code/?size=260x260&margin=10&data=' + encodeURIComponent(waLink);
  }

  /* ── Inject CSS ──────────────────────────────────────── */
  function injectStyles() {
    if (document.getElementById('tripContactStyles')) return;
    var style = document.createElement('style');
    style.id = 'tripContactStyles';
    style.textContent = [
      ':root{--tc-gold:#c9a227;--tc-gold-d:#a0801c;--tc-green:#25d366;--tc-green-d:#128c7e;--tc-wechat:#07c160;--tc-bg:#0f1318;--tc-panel:#1a2030;--tc-card:#212a3a;--tc-border:rgba(255,255,255,.08);--tc-text:#e8e4dc;--tc-muted:#8a8e98;--tc-radius:18px}',
      '.tc-modal{position:fixed;inset:0;z-index:99999;display:flex;align-items:center;justify-content:center;opacity:0;visibility:hidden;transition:opacity .35s,visibility .35s}',
      '.tc-modal.is-open{opacity:1;visibility:visible}',
      '.tc-backdrop{position:absolute;inset:0;background:rgba(10,14,20,.88);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px)}',
      '.tc-panel{position:relative;width:min(520px,96vw);background:var(--tc-panel);border:1px solid var(--tc-border);border-radius:var(--tc-radius);padding:36px 32px 32px;box-shadow:0 32px 80px rgba(0,0,0,.6);transform:translateY(28px) scale(.97);transition:transform .35s cubic-bezier(.34,1.56,.64,1);max-height:90vh;overflow-y:auto}',
      '.tc-modal.is-open .tc-panel{transform:none}',
      '.tc-close{position:absolute;top:14px;right:16px;width:36px;height:36px;border:none;background:rgba(255,255,255,.07);border-radius:50%;color:var(--tc-muted);font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s,color .2s}',
      '.tc-close:hover{background:rgba(255,255,255,.14);color:#fff}',
      '.tc-eyebrow{display:block;font-size:11px;font-weight:700;letter-spacing:.12em;color:var(--tc-gold);text-transform:uppercase;margin-bottom:6px}',
      '.tc-panel h2{margin:0 0 6px;font-size:22px;font-weight:700;color:#fff;font-family:"Playfair Display",serif}',
      '.tc-lead{margin:0 0 24px;font-size:13.5px;color:var(--tc-muted);line-height:1.5}',
      '.tc-chooser{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:4px}',
      '.tc-choice{display:flex;flex-direction:column;align-items:center;gap:12px;padding:28px 16px;border-radius:14px;border:2px solid var(--tc-border);background:var(--tc-card);cursor:pointer;transition:border-color .2s,transform .18s,box-shadow .2s}',
      '.tc-choice:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(0,0,0,.35)}',
      '.tc-choice--wa:hover{border-color:var(--tc-green)}',
      '.tc-choice--wc:hover{border-color:var(--tc-wechat)}',
      '.tc-choice__logo{width:80px;height:80px;border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:44px;color:#fff;flex-shrink:0}',
      '.tc-choice--wa .tc-choice__logo{background:linear-gradient(135deg,#25d366,#128c7e)}',
      '.tc-choice--wc .tc-choice__logo{background:linear-gradient(135deg,#07c160,#05974d)}',
      '.tc-choice__name{font-size:16px;font-weight:700;color:#fff}',
      '.tc-choice__hint{font-size:11.5px;color:var(--tc-muted);text-align:center;line-height:1.4}',
      '.tc-step{display:none}',
      '.tc-step.active{display:block}',
      '.tc-back{display:inline-flex;align-items:center;gap:6px;font-size:13px;color:var(--tc-muted);background:none;border:none;cursor:pointer;padding:0;margin-bottom:18px;transition:color .2s}',
      '.tc-back:hover{color:var(--tc-gold)}',
      '.tc-messenger-header{display:flex;align-items:center;gap:14px;margin-bottom:20px;padding-bottom:18px;border-bottom:1px solid var(--tc-border)}',
      '.tc-messenger-icon{width:56px;height:56px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:30px;color:#fff;flex-shrink:0}',
      '.tc-messenger-icon--wa{background:linear-gradient(135deg,#25d366,#128c7e)}',
      '.tc-messenger-icon--wc{background:linear-gradient(135deg,#07c160,#05974d)}',
      '.tc-messenger-header h3{margin:0;font-size:18px;font-weight:700;color:#fff}',
      '.tc-messenger-header p{margin:3px 0 0;font-size:12px;color:var(--tc-muted)}',
      '.tc-qr-box{display:flex;flex-direction:column;align-items:center;gap:10px;padding:20px;background:var(--tc-card);border-radius:12px;border:1px solid var(--tc-border);margin-bottom:16px}',
      '.tc-qr-box img{width:220px;height:220px;border-radius:8px;background:#fff;object-fit:contain}',
      '.tc-qr-label{font-size:12px;color:var(--tc-muted);text-align:center}',
      '.tc-btn-group{display:flex;flex-direction:column;gap:10px}',
      '.tc-btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:13px 20px;border-radius:10px;font-size:14px;font-weight:700;border:none;cursor:pointer;transition:transform .15s,box-shadow .15s,filter .15s;text-decoration:none;width:100%;box-sizing:border-box}',
      '.tc-btn:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,0,0,.35)}',
      '.tc-btn--green{background:linear-gradient(135deg,#25d366,#128c7e);color:#fff}',
      '.tc-btn--green:hover{filter:brightness(1.1)}',
      '.tc-btn--copy{background:rgba(7,193,96,.12);border:1.5px solid var(--tc-wechat);color:var(--tc-wechat)}',
      '.tc-btn--copy:hover{background:rgba(7,193,96,.22)}',
      '.tc-summary{background:rgba(0,0,0,.3);border:1px solid var(--tc-border);border-radius:10px;padding:14px 16px;margin-bottom:16px;max-height:110px;overflow-y:auto}',
      '.tc-summary pre{margin:0;font-size:12px;color:var(--tc-muted);white-space:pre-wrap;word-break:break-word;line-height:1.6;font-family:"Inter",system-ui,sans-serif}',
      '.tc-wc-note{background:rgba(7,193,96,.08);border:1px solid rgba(7,193,96,.2);border-radius:10px;padding:14px 16px;margin-bottom:16px;font-size:12.5px;color:#b8f5d4;line-height:1.8}',
      '.tc-wc-note strong{display:block;margin-bottom:4px;color:var(--tc-wechat)}',
      '@media(max-width:500px){.tc-panel{padding:24px 16px 20px}.tc-chooser{gap:10px}.tc-choice{padding:20px 10px}.tc-choice__logo{width:60px;height:60px;font-size:32px}}'
    ].join('');
    document.head.appendChild(style);
  }

  /* ── Build modal DOM ─────────────────────────────────── */
  function buildModal() {
    var modal = document.createElement('div');
    modal.id = 'tripContactModal';
    modal.className = 'tc-modal';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.setAttribute('aria-label', 'Contact via WhatsApp or WeChat');

    modal.innerHTML = [
      '<div class="tc-backdrop" data-tc-close></div>',
      '<div class="tc-panel" role="document">',
        '<button class="tc-close" type="button" data-tc-close aria-label="Close">&times;</button>',

        /* ── STEP 1: Chooser ── */
        '<div class="tc-step active" id="tcStep1">',
          '<span class="tc-eyebrow">Send Your Request</span>',
          '<h2>How would you like to contact us?</h2>',
          '<p class="tc-lead">Your tour details are ready. Choose a messenger to send them to our team.</p>',
          '<div class="tc-chooser">',
            '<button class="tc-choice tc-choice--wa" type="button" id="tcChooseWa" aria-label="Contact via WhatsApp">',
              '<span class="tc-choice__logo"><i class="fab fa-whatsapp"></i></span>',
              '<span class="tc-choice__name">WhatsApp</span>',
              '<span class="tc-choice__hint">Scan QR or open app with your details pre-loaded</span>',
            '</button>',
            '<button class="tc-choice tc-choice--wc" type="button" id="tcChooseWc" aria-label="Contact via WeChat">',
              '<span class="tc-choice__logo"><i class="fab fa-weixin"></i></span>',
              '<span class="tc-choice__name">WeChat</span>',
              '<span class="tc-choice__hint">Scan QR code &amp; paste your tour details</span>',
            '</button>',
          '</div>',
        '</div>',

        /* ── STEP 2a: WhatsApp ── */
        '<div class="tc-step" id="tcStep2Wa">',
          '<button class="tc-back" type="button" data-tc-back><i class="fas fa-chevron-left"></i> Back</button>',
          '<div class="tc-messenger-header">',
            '<span class="tc-messenger-icon tc-messenger-icon--wa"><i class="fab fa-whatsapp"></i></span>',
            '<div><h3>WhatsApp</h3><p>+94 77 628 8279 &bull; Vandila Tours</p></div>',
          '</div>',
          '<div class="tc-summary"><pre id="tcWaSummary"></pre></div>',
          '<div class="tc-qr-box">',
            '<img id="tcWaQr" src="" alt="WhatsApp QR Code">',
            '<span class="tc-qr-label"><i class="fas fa-mobile-alt"></i> &nbsp;Scan with your phone camera to open WhatsApp</span>',
          '</div>',
          '<div class="tc-btn-group">',
            '<a class="tc-btn tc-btn--green" id="tcWaOpen" href="#" target="_blank" rel="noopener">',
              '<i class="fab fa-whatsapp"></i> Open WhatsApp',
            '</a>',
          '</div>',
        '</div>',

        /* ── STEP 2b: WeChat ── */
        '<div class="tc-step" id="tcStep2Wc">',
          '<button class="tc-back" type="button" data-tc-back><i class="fas fa-chevron-left"></i> Back</button>',
          '<div class="tc-messenger-header">',
            '<span class="tc-messenger-icon tc-messenger-icon--wc"><i class="fab fa-weixin"></i></span>',
            '<div><h3>WeChat</h3><p>Scan the QR code to add Vandila Tours</p></div>',
          '</div>',
          '<div class="tc-wc-note">',
            '<strong><i class="fas fa-info-circle"></i> &nbsp;How to contact us on WeChat</strong>',
            '1. Scan the QR code below with WeChat to add our contact.<br>',
            '2. Tap the Copy button and paste your tour details in the chat.',
          '</div>',
          '<div class="tc-qr-box">',
            '<img src="' + WECHAT_QR_IMAGE + '" alt="WeChat QR Code – scan to add Vandila Tours">',
            '<span class="tc-qr-label"><i class="fab fa-weixin"></i> &nbsp;Scan with WeChat to add our contact</span>',
          '</div>',
          '<div class="tc-summary"><pre id="tcWcSummary"></pre></div>',
          '<div class="tc-btn-group">',
            '<button class="tc-btn tc-btn--copy" type="button" id="tcWcCopy">',
              '<i class="far fa-copy"></i> Copy Tour Details to Paste in WeChat',
            '</button>',
          '</div>',
        '</div>',

      '</div>'
    ].join('');

    return modal;
  }

  /* ── Modal management ─────────────────────────────────── */
  function ensureModal() {
    var existing = document.getElementById('tripContactModal');
    if (existing) return existing;

    injectStyles();
    var modal = buildModal();
    document.body.appendChild(modal);

    // Backdrop / close buttons
    modal.querySelectorAll('[data-tc-close]').forEach(function (el) {
      el.addEventListener('click', closeModal);
    });

    // Escape key
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeModal();
    });

    // Chooser buttons
    document.getElementById('tcChooseWa').addEventListener('click', function () {
      showStep('tcStep2Wa');
    });
    document.getElementById('tcChooseWc').addEventListener('click', function () {
      showStep('tcStep2Wc');
    });

    // Back buttons
    modal.querySelectorAll('[data-tc-back]').forEach(function (btn) {
      btn.addEventListener('click', function () { showStep('tcStep1'); });
    });

    // WeChat copy
    document.getElementById('tcWcCopy').addEventListener('click', function () {
      var text = (document.getElementById('tcWcSummary') || {}).textContent || '';
      var btn = this;
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(function () {
          btn.innerHTML = '<i class="fas fa-check"></i> Copied! Paste it in WeChat';
          setTimeout(function () {
            btn.innerHTML = '<i class="far fa-copy"></i> Copy Tour Details to Paste in WeChat';
          }, 3000);
        }).catch(function () {
          window.prompt('Copy this message and paste it in WeChat:', text);
        });
      } else {
        window.prompt('Copy this message and paste it in WeChat:', text);
      }
    });

    return modal;
  }

  function showStep(stepId) {
    ['tcStep1', 'tcStep2Wa', 'tcStep2Wc'].forEach(function (id) {
      var el = document.getElementById(id);
      if (el) el.classList.remove('active');
    });
    var target = document.getElementById(stepId);
    if (target) target.classList.add('active');
  }

  /* ── Public: open(payload) ───────────────────────────── */
  function open(payload) {
    var modal   = ensureModal();
    var message = payload.message || formatMessage(payload);
    var waNum   = String(payload.whatsappNumber || WHATSAPP_NUMBER).replace(/\D/g, '') || WHATSAPP_NUMBER;

    // WhatsApp step
    var waSummary = document.getElementById('tcWaSummary');
    if (waSummary) waSummary.textContent = message;

    var waQrImg = document.getElementById('tcWaQr');
    if (waQrImg) waQrImg.src = whatsappQrUrl(message);

    var waOpen = document.getElementById('tcWaOpen');
    if (waOpen) waOpen.href = 'https://wa.me/' + waNum + '?text=' + encodeURIComponent(message);

    // WeChat step
    var wcSummary = document.getElementById('tcWcSummary');
    if (wcSummary) wcSummary.textContent = message;

    // Reset copy button
    var wcCopy = document.getElementById('tcWcCopy');
    if (wcCopy) wcCopy.innerHTML = '<i class="far fa-copy"></i> Copy Tour Details to Paste in WeChat';

    // Persist
    try {
      localStorage.setItem(storageKey, JSON.stringify({
        payload: payload,
        message: message,
        savedAt: new Date().toISOString()
      }));
    } catch (e) {}

    // Show chooser step first
    showStep('tcStep1');
    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    var modal = document.getElementById('tripContactModal');
    if (!modal) return;
    modal.classList.remove('is-open');
    document.body.style.overflow = '';
  }

  /* ── Expose global ───────────────────────────────────── */
  window.VandilaTripContact = {
    open: open,
    close: closeModal,
    formatMessage: formatMessage
  };

})();
