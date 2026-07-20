(function () {
  'use strict';

  var ROTATION_DELAY = 5000;
  var MANUAL_DELAY = 8000;

  function initializeStoryCarousel(section) {
    var carousel = section.querySelector('[data-story-carousel]');
    var rail = section.querySelector('[data-story-scroll]');
    var cards = Array.prototype.slice.call(section.querySelectorAll('.story-collection-card'));
    var previous = section.querySelector('[data-story-prev]');
    var next = section.querySelector('[data-story-next]');
    var dotsContainer = section.querySelector('[data-story-dots]');
    var status = section.querySelector('[data-story-status]');
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    var activeIndex = 0;
    var maximumIndex = 0;
    var timer = null;
    var hovering = false;
    var focusing = false;
    var dragging = false;

    if (!carousel || !rail || !cards.length) return;

    function cardStep() {
      if (cards.length < 2) return cards[0].getBoundingClientRect().width;
      return Math.max(1, cards[1].offsetLeft - cards[0].offsetLeft);
    }

    function visibleCardCount() {
      var step = cardStep();
      var gap = Math.max(0, step - cards[0].getBoundingClientRect().width);
      return Math.max(1, Math.floor((rail.clientWidth + gap + 1) / step));
    }

    function calculateMaximumIndex() {
      maximumIndex = Math.max(0, cards.length - visibleCardCount());
      activeIndex = Math.min(activeIndex, maximumIndex);
    }

    function updateStatus() {
      var dots = dotsContainer ? dotsContainer.querySelectorAll('.story-carousel-dot') : [];
      Array.prototype.forEach.call(dots, function (dot, index) {
        var selected = index === activeIndex;
        dot.classList.toggle('is-active', selected);
        dot.setAttribute('aria-current', selected ? 'true' : 'false');
      });
      if (status) status.textContent = 'Carousel position ' + (activeIndex + 1) + ' of ' + (maximumIndex + 1);
      if (previous) previous.disabled = maximumIndex === 0;
      if (next) next.disabled = maximumIndex === 0;
    }

    function buildDots() {
      if (!dotsContainer) return;
      dotsContainer.innerHTML = '';
      for (var index = 0; index <= maximumIndex; index += 1) {
        var dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'story-carousel-dot';
        dot.dataset.storyDot = String(index);
        dot.setAttribute('aria-label', 'Go to carousel position ' + (index + 1));
        dot.addEventListener('click', function (event) {
          goTo(Number(event.currentTarget.dataset.storyDot), true);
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
      return maximumIndex > 0 && !reduceMotion.matches && !hovering && !focusing && !dragging && !document.hidden;
    }

    function scheduleRotation(delay) {
      stopTimer();
      if (!canRotate()) return;
      timer = window.setTimeout(function () {
        goTo(activeIndex >= maximumIndex ? 0 : activeIndex + 1, false);
        scheduleRotation(ROTATION_DELAY);
      }, delay || ROTATION_DELAY);
    }

    function goTo(index, userInitiated) {
      activeIndex = Math.min(maximumIndex, Math.max(0, index));
      rail.scrollTo({ left: cards[activeIndex].offsetLeft, behavior: reduceMotion.matches ? 'auto' : 'smooth' });
      updateStatus();
      if (userInitiated) scheduleRotation(MANUAL_DELAY);
    }

    function move(direction) {
      var target = activeIndex + direction;
      if (target > maximumIndex) target = 0;
      if (target < 0) target = maximumIndex;
      goTo(target, true);
    }

    function syncFromScroll() {
      activeIndex = Math.min(maximumIndex, Math.max(0, Math.round(rail.scrollLeft / cardStep())));
      updateStatus();
    }

    function refresh() {
      var previousMaximum = maximumIndex;
      calculateMaximumIndex();
      if (previousMaximum !== maximumIndex || !dotsContainer || !dotsContainer.children.length) buildDots();
      goTo(activeIndex, false);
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

  document.querySelectorAll('.story-collections').forEach(initializeStoryCarousel);
}());
