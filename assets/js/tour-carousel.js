(function () {
  'use strict';

  var ROTATION_DELAY = 5000;
  var MANUAL_DELAY = 8000;

  function initializeTourCarousel(carousel) {
    var rail = carousel.querySelector('[data-tour-rail]');
    var cards = Array.prototype.slice.call(carousel.querySelectorAll('.tour-card'));
    var section = carousel.closest('.home-featured-tours') || carousel.parentElement;
    var previous = carousel.querySelector('[data-tour-prev]');
    var next = carousel.querySelector('[data-tour-next]');
    var dotsContainer = section.querySelector('[data-tour-dots]');
    var status = section.querySelector('[data-tour-status]');
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    var visibleCount = 1;
    var pageCount = 1;
    var activePage = 0;
    var timer = null;
    var hovering = false;
    var focusing = false;
    var dragging = false;

    if (!rail || !cards.length) return;

    function cardStep() {
      if (cards.length < 2) return cards[0].getBoundingClientRect().width;
      return Math.max(1, cards[1].offsetLeft - cards[0].offsetLeft);
    }

    function calculateLayout() {
      var step = cardStep();
      var gap = Math.max(0, step - cards[0].getBoundingClientRect().width);
      visibleCount = Math.max(1, Math.floor((rail.clientWidth + gap + 1) / step));
      pageCount = Math.max(1, Math.ceil(cards.length / visibleCount));
      activePage = Math.min(activePage, pageCount - 1);
    }

    function updateStatus() {
      var dots = dotsContainer ? dotsContainer.querySelectorAll('.story-carousel-dot') : [];
      Array.prototype.forEach.call(dots, function (dot, index) {
        var selected = index === activePage;
        dot.classList.toggle('is-active', selected);
        dot.setAttribute('aria-current', selected ? 'true' : 'false');
      });
      if (status) status.textContent = 'Featured tour page ' + (activePage + 1) + ' of ' + pageCount;
      if (previous) previous.disabled = pageCount === 1;
      if (next) next.disabled = pageCount === 1;
    }

    function buildDots() {
      if (!dotsContainer) return;
      dotsContainer.innerHTML = '';
      for (var index = 0; index < pageCount; index += 1) {
        var dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'story-carousel-dot';
        dot.dataset.tourPage = String(index);
        dot.setAttribute('aria-label', 'Go to featured tour page ' + (index + 1));
        dot.addEventListener('click', function (event) {
          goToPage(Number(event.currentTarget.dataset.tourPage), true);
        });
        dotsContainer.appendChild(dot);
      }
      updateStatus();
    }

    function stopTimer() {
      if (timer !== null) window.clearTimeout(timer);
      timer = null;
    }

    function canRotate() {
      return pageCount > 1 && !reduceMotion.matches && !hovering && !focusing && !dragging && !document.hidden;
    }

    function scheduleRotation(delay) {
      stopTimer();
      if (!canRotate()) return;
      timer = window.setTimeout(function () {
        goToPage(activePage >= pageCount - 1 ? 0 : activePage + 1, false);
        scheduleRotation(ROTATION_DELAY);
      }, delay || ROTATION_DELAY);
    }

    function goToPage(page, userInitiated) {
      activePage = Math.min(pageCount - 1, Math.max(0, page));
      var maximumStart = Math.max(0, cards.length - visibleCount);
      var cardIndex = Math.min(activePage * visibleCount, maximumStart);
      rail.scrollTo({ left: cards[cardIndex].offsetLeft, behavior: reduceMotion.matches ? 'auto' : 'smooth' });
      updateStatus();
      if (userInitiated) scheduleRotation(MANUAL_DELAY);
    }

    function move(direction) {
      var target = activePage + direction;
      if (target >= pageCount) target = 0;
      if (target < 0) target = pageCount - 1;
      goToPage(target, true);
    }

    function syncFromScroll() {
      var maximumScroll = Math.max(0, rail.scrollWidth - rail.clientWidth);
      if (rail.scrollLeft >= maximumScroll - 2) {
        activePage = pageCount - 1;
      } else {
        activePage = Math.min(pageCount - 1, Math.max(0, Math.round(rail.scrollLeft / (cardStep() * visibleCount))));
      }
      updateStatus();
    }

    function refresh() {
      var oldPageCount = pageCount;
      calculateLayout();
      if (oldPageCount !== pageCount || !dotsContainer || !dotsContainer.children.length) buildDots();
      goToPage(activePage, false);
      scheduleRotation(ROTATION_DELAY);
    }

    if (previous) previous.addEventListener('click', function () { move(-1); });
    if (next) next.addEventListener('click', function () { move(1); });
    rail.addEventListener('scroll', syncFromScroll, { passive: true });
    rail.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowLeft') {
        event.preventDefault();
        move(-1);
      } else if (event.key === 'ArrowRight') {
        event.preventDefault();
        move(1);
      }
    });
    carousel.addEventListener('mouseenter', function () { hovering = true; stopTimer(); });
    carousel.addEventListener('mouseleave', function () { hovering = false; scheduleRotation(ROTATION_DELAY); });
    carousel.addEventListener('focusin', function () { focusing = true; stopTimer(); });
    carousel.addEventListener('focusout', function (event) {
      if (!carousel.contains(event.relatedTarget)) {
        focusing = false;
        scheduleRotation(ROTATION_DELAY);
      }
    });
    rail.addEventListener('pointerdown', function () { dragging = true; stopTimer(); });
    window.addEventListener('pointerup', function () {
      if (!dragging) return;
      dragging = false;
      syncFromScroll();
      scheduleRotation(MANUAL_DELAY);
    });
    document.addEventListener('visibilitychange', function () {
      if (document.hidden) stopTimer();
      else scheduleRotation(ROTATION_DELAY);
    });
    reduceMotion.addEventListener('change', function () { scheduleRotation(ROTATION_DELAY); });

    if ('ResizeObserver' in window) new ResizeObserver(refresh).observe(rail);
    window.addEventListener('load', refresh, { once: true });
    refresh();
  }

  document.querySelectorAll('[data-tour-carousel]').forEach(initializeTourCarousel);
}());
