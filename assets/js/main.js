/* ============================================================
   Premium Coaching Centre Website - main.js
   Hamburger, counters, FAQ, filters, reveal, sticky header
   ============================================================ */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Mobile hamburger menu ---------- */
    var hamburger = document.querySelector('.hamburger');
    var navMenu   = document.querySelector('.nav-menu');
    var overlay   = document.querySelector('.nav-overlay');

    function openMenu() {
      if (!navMenu) return;
      navMenu.classList.add('open');
      if (hamburger) hamburger.classList.add('open');
      if (overlay) overlay.classList.add('show');
      if (hamburger) hamburger.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
    }
    function closeMenu() {
      if (!navMenu) return;
      navMenu.classList.remove('open');
      if (hamburger) hamburger.classList.remove('open');
      if (overlay) overlay.classList.remove('show');
      if (hamburger) hamburger.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    }

    if (hamburger && navMenu) {
      hamburger.addEventListener('click', function (e) {
        e.stopPropagation();
        if (navMenu.classList.contains('open')) {
          closeMenu();
        } else {
          openMenu();
        }
      });
      // Close when a menu link is clicked
      navMenu.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', closeMenu);
      });
    }
    if (overlay) overlay.addEventListener('click', closeMenu);
    // Close on Escape
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeMenu();
    });
    // Reset menu state when resizing to desktop
    window.addEventListener('resize', function () {
      if (window.innerWidth > 860) closeMenu();
    });

    /* ---------- Sticky header shadow ---------- */
    var header = document.querySelector('.site-header');
    if (header) {
      var onScroll = function () {
        if (window.scrollY > 12) header.classList.add('scrolled');
        else header.classList.remove('scrolled');
      };
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    }

    /* ---------- Animated counters ---------- */
    var counters = document.querySelectorAll('[data-count]');
    if (counters.length) {
      var animateCounter = function (el) {
        var target = parseFloat(el.getAttribute('data-count')) || 0;
        var suffix = el.getAttribute('data-suffix') || '';
        var dur = 1600, start = 0, startTime = null;
        function step(ts) {
          if (!startTime) startTime = ts;
          var p = Math.min((ts - startTime) / dur, 1);
          var eased = 1 - Math.pow(1 - p, 3);
          var val = Math.floor(eased * (target - start) + start);
          el.textContent = val.toLocaleString() + suffix;
          if (p < 1) requestAnimationFrame(step);
          else el.textContent = target.toLocaleString() + suffix;
        }
        requestAnimationFrame(step);
      };
      var cObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) {
            animateCounter(en.target);
            cObserver.unobserve(en.target);
          }
        });
      }, { threshold: 0.4 });
      counters.forEach(function (c) { cObserver.observe(c); });
    }

    /* ---------- Reveal on scroll ---------- */
    var reveals = document.querySelectorAll('.reveal');
    if (reveals.length) {
      var rObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) {
            en.target.classList.add('in');
            rObserver.unobserve(en.target);
          }
        });
      }, { threshold: 0.12 });
      reveals.forEach(function (r) { rObserver.observe(r); });
    }

    /* ---------- FAQ accordion ---------- */
    document.querySelectorAll('.faq-q').forEach(function (q) {
      q.addEventListener('click', function () {
        var item = q.closest('.faq-item');
        var ans = item.querySelector('.faq-a');
        var isOpen = item.classList.contains('open');
        // close siblings (optional single-open)
        var parent = item.parentElement;
        parent.querySelectorAll('.faq-item.open').forEach(function (other) {
          if (other !== item) {
            other.classList.remove('open');
            other.querySelector('.faq-a').style.maxHeight = null;
          }
        });
        if (isOpen) {
          item.classList.remove('open');
          ans.style.maxHeight = null;
        } else {
          item.classList.add('open');
          ans.style.maxHeight = ans.scrollHeight + 'px';
        }
      });
    });

    /* ---------- Generic client-side filtering ----------
       Works for course/faculty/result/batch listings.
       Containers: [data-filterable], items: [data-filter-item]
       Controls:  [data-filter-search], [data-filter-key="category"] (select)
       Items expose data-* attrs matching the select's key.
    ------------------------------------------------------ */
    document.querySelectorAll('[data-filterable]').forEach(function (wrap) {
      var search = wrap.querySelector('[data-filter-search]');
      var selects = wrap.querySelectorAll('[data-filter-key]');
      var items = wrap.querySelectorAll('[data-filter-item]');
      var empty = wrap.querySelector('[data-filter-empty]');

      function apply() {
        var term = search ? search.value.trim().toLowerCase() : '';
        var visible = 0;
        items.forEach(function (item) {
          var ok = true;
          if (term) {
            ok = (item.getAttribute('data-search') || item.textContent).toLowerCase().indexOf(term) !== -1;
          }
          selects.forEach(function (sel) {
            if (!ok) return;
            var key = sel.getAttribute('data-filter-key');
            var val = sel.value;
            if (val) {
              var itemVal = (item.getAttribute('data-' + key) || '').toLowerCase();
              if (itemVal !== val.toLowerCase()) ok = false;
            }
          });
          item.style.display = ok ? '' : 'none';
          if (ok) visible++;
        });
        if (empty) empty.style.display = visible === 0 ? '' : 'none';
      }
      if (search) search.addEventListener('input', apply);
      selects.forEach(function (sel) { sel.addEventListener('change', apply); });
    });

    /* ---------- Form submit lock (prevent double submit) ---------- */
    document.querySelectorAll('form[data-lock]').forEach(function (form) {
      form.addEventListener('submit', function () {
        var btn = form.querySelector('[type="submit"]');
        if (btn) {
          btn.disabled = true;
          btn.dataset.label = btn.textContent;
          btn.textContent = 'Please wait...';
          // safety: re-enable after 6s in case of validation block
          setTimeout(function () {
            btn.disabled = false;
            if (btn.dataset.label) btn.textContent = btn.dataset.label;
          }, 6000);
        }
      });
    });

  });
})();
