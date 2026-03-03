/**
 * Cerenna Theme — main.js
 * Vanilla JS, zero dependencies.
 */

document.addEventListener('DOMContentLoaded', function () {

  /* ═══════ 1. STICKY HEADER ═══════ */
  (function () {
    var header = document.querySelector('.site-header');
    if (!header) return;
    function onScroll() {
      header.classList.toggle('scrolled', window.scrollY > 10);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }());

  /* ═══════ 2. HERO SLIDER ═══════ */
  (function () {
    var slider = document.querySelector('.hero-slider');
    if (!slider) return;

    var slides = slider.querySelectorAll('.hero-slide');
    var dotsWrap = document.querySelector('.hero-dots');
    if (!slides.length) return;

    var current = 0, total = slides.length, timer = null, touchX0 = 0;

    function show(idx) {
      idx = ((idx % total) + total) % total;
      slides.forEach(function (s, i) {
        s.classList.toggle('active', i === idx);
      });
      if (dotsWrap) {
        dotsWrap.querySelectorAll('.hero-dot').forEach(function (d, i) {
          d.classList.toggle('active', i === idx);
        });
      }
      current = idx;
    }

    function next() { show(current + 1); }
    function startTimer() { timer = setInterval(next, 5000); }
    function resetTimer() { clearInterval(timer); startTimer(); }

    // Dot clicks
    if (dotsWrap) {
      dotsWrap.querySelectorAll('.hero-dot').forEach(function (dot, i) {
        dot.addEventListener('click', function () { show(i); resetTimer(); });
      });
    }

    // Touch swipe
    slider.addEventListener('touchstart', function (e) {
      touchX0 = e.changedTouches[0].clientX;
    }, { passive: true });
    slider.addEventListener('touchend', function (e) {
      var diff = touchX0 - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 40) { show(current + (diff > 0 ? 1 : -1)); resetTimer(); }
    }, { passive: true });

    // Pause on hover
    slider.addEventListener('mouseenter', function () { clearInterval(timer); });
    slider.addEventListener('mouseleave', startTimer);

    show(0);
    startTimer();
  }());

  /* ═══════ 3. MOBILE NAV ═══════ */
  (function () {
    var toggle  = document.querySelector('.nav-toggle');
    var nav     = document.querySelector('.primary-nav');
    var overlay = document.querySelector('.nav-overlay');
    if (!toggle || !nav) return;

    function openNav() {
      toggle.classList.add('open');
      nav.classList.add('open');
      toggle.setAttribute('aria-expanded', 'true');
      if (overlay) overlay.classList.add('visible');
      document.body.style.overflow = 'hidden';
    }

    function closeNav() {
      toggle.classList.remove('open');
      nav.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
      if (overlay) overlay.classList.remove('visible');
      document.body.style.overflow = '';
      nav.querySelectorAll('.primary-nav__item--has-dropdown.open').forEach(function (el) {
        el.classList.remove('open');
      });
    }

    toggle.addEventListener('click', function () {
      toggle.classList.contains('open') ? closeNav() : openNav();
    });

    if (overlay) overlay.addEventListener('click', closeNav);

    // Dropdown toggle on mobile
    nav.querySelectorAll('.primary-nav__item--has-dropdown > .primary-nav__link').forEach(function (link) {
      link.addEventListener('click', function (e) {
        if (window.innerWidth <= 768) {
          e.preventDefault();
          var li = link.parentElement;
          li.classList.toggle('open');
        }
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && toggle.classList.contains('open')) closeNav();
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth > 768) closeNav();
    });
  }());

  /* ═══════ 4. SEARCH TOGGLE ═══════ */
  (function () {
    var btn     = document.getElementById('search-toggle');
    var overlay = document.getElementById('search-overlay');
    if (!btn || !overlay) return;

    btn.addEventListener('click', function () {
      var isOpen = overlay.classList.toggle('open');
      overlay.setAttribute('aria-hidden', String(!isOpen));
      if (isOpen) {
        var input = overlay.querySelector('input[type="search"]');
        if (input) input.focus();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && overlay.classList.contains('open')) {
        overlay.classList.remove('open');
        overlay.setAttribute('aria-hidden', 'true');
      }
    });
  }());

  /* ═══════ 5. CART COUNT BADGE ═══════ */
  (function () {
    function syncBadge() {
      document.querySelectorAll('.cart-count').forEach(function (el) {
        var count = el.getAttribute('data-count') || el.textContent.trim();
        el.style.display = (count === '0') ? 'none' : '';
      });
    }
    syncBadge();
    // WooCommerce AJAX fragment events
    if (typeof jQuery !== 'undefined') {
      jQuery(document.body).on('wc_fragments_refreshed wc_fragments_loaded', syncBadge);
    }
  }());

  /* ═══════ 6. SMOOTH SCROLL ═══════ */
  (function () {
    document.querySelectorAll('a[href^="#"]').forEach(function (a) {
      a.addEventListener('click', function (e) {
        var id = a.getAttribute('href');
        var target = id !== '#' && document.querySelector(id);
        if (!target) return;
        e.preventDefault();
        var offset = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-h')) || 72;
        window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - offset, behavior: 'smooth' });
      });
    });
  }());

  /* ═══════ 7. SCROLL ANIMATIONS (fade-in) ═══════ */
  (function () {
    var elements = document.querySelectorAll('.fade-in');
    if (!elements.length || !('IntersectionObserver' in window)) return;

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });

    elements.forEach(function (el) { observer.observe(el); });
  }());

});
