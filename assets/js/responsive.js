(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn);
    } else {
      fn();
    }
  }

  ready(function () {
    var header = document.getElementById('mainHeader');
    var toggle = header ? header.querySelector('.mobile-menu-btn') : null;
    var nav = document.getElementById('primaryNav');

    if (header && toggle && nav) {
      toggle.addEventListener('click', function (event) {
        event.stopPropagation();
        var open = header.classList.toggle('menu-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.innerHTML = open ? '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
      });

      nav.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
          header.classList.remove('menu-open');
          toggle.setAttribute('aria-expanded', 'false');
          toggle.innerHTML = '<i class="fas fa-bars"></i>';
        });
      });

      document.addEventListener('click', function (event) {
        if (!header.classList.contains('menu-open')) return;
        if (header.contains(event.target)) return;
        header.classList.remove('menu-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.innerHTML = '<i class="fas fa-bars"></i>';
      });

      document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && header.classList.contains('menu-open')) {
          header.classList.remove('menu-open');
          toggle.setAttribute('aria-expanded', 'false');
          toggle.innerHTML = '<i class="fas fa-bars"></i>';
        }
      });
    }

    document.querySelectorAll('img:not([loading])').forEach(function (img) {
      var inHero = img.closest('.hero,.custom-hero,.td-hero,.vt-hero,.vd-dest-hero,.vd-detail-hero,.about-hero,.contact-hero,.gallery-hero,.experience-hero');
      if (!inHero) {
        img.loading = 'lazy';
      }
      if (!img.decoding) {
        img.decoding = 'async';
      }
    });

    document.querySelectorAll('table').forEach(function (table) {
      var headings = Array.from(table.querySelectorAll('thead th')).map(function (th) {
        return th.textContent.trim();
      });
      if (!headings.length) return;
      table.querySelectorAll('tbody tr').forEach(function (row) {
        Array.from(row.children).forEach(function (cell, index) {
          if (headings[index] && !cell.hasAttribute('data-label')) {
            cell.setAttribute('data-label', headings[index]);
          }
        });
      });
    });

    var publicPages = document.body && !document.body.classList.contains('page-login') && !document.body.classList.contains('page-register');
    if (publicPages && header && !document.querySelector('.vandila-bottom-nav')) {
      var items = [
        ['index.php', 'fa-house', 'Home'],
        ['tours.php', 'fa-map-location-dot', 'Tours'],
        ['destinations.php', 'fa-location-dot', 'Places'],
        ['customize-tour.php', 'fa-pen-to-square', 'Plan'],
        ['contact.php', 'fa-headset', 'Help']
      ];
      var current = (location.pathname.split('/').pop() || 'index.php').toLowerCase();
      var bottomNav = document.createElement('nav');
      bottomNav.className = 'vandila-bottom-nav';
      bottomNav.setAttribute('aria-label', 'Mobile quick navigation');
      bottomNav.innerHTML = items.map(function (item) {
        var active = current === item[0].toLowerCase() ? ' active' : '';
        return '<a class="' + active + '" href="' + item[0] + '"><i class="fas ' + item[1] + '"></i><span>' + item[2] + '</span></a>';
      }).join('');
      document.body.appendChild(bottomNav);
      document.body.classList.add('has-mobile-nav');
    }
  });
})();


