/**
 * PC Fabric Hub — frontend interactions.
 *
 * Vanilla JS, no build step. Everything degrades gracefully when a
 * dependency (Swiper, Bootstrap) is unavailable.
 */
(function () {
  'use strict';

  /* =============================================================
     Toast notifications
     ============================================================= */
  var toastStack = document.getElementById('toastStack');

  window.pcToast = function (title, message, type) {
    if (!toastStack) { return; }

    type = type || 'success';

    var icons = {
      success: 'bi-check-circle-fill',
      error:   'bi-exclamation-triangle-fill',
      info:    'bi-info-circle-fill'
    };

    var el = document.createElement('div');
    el.className = 'pc-toast' + (type === 'success' ? '' : ' is-' + type);
    el.innerHTML =
      '<i class="bi ' + (icons[type] || icons.success) + '"></i>' +
      '<div><strong></strong><span></span></div>';

    el.querySelector('strong').textContent = title || '';
    var span = el.querySelector('span');
    if (message) { span.textContent = message; } else { span.remove(); }

    toastStack.appendChild(el);

    window.setTimeout(function () {
      el.classList.add('is-leaving');
      window.setTimeout(function () { el.remove(); }, 300);
    }, 3600);
  };

  /* =============================================================
     AJAX helper
     ============================================================= */
  function csrfToken() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
  }

  function post(url, payload) {
    return fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken()
      },
      body: JSON.stringify(payload || {})
    }).then(function (res) {
      return res.json()
        .catch(function () { return { message: 'Unexpected server response.' }; })
        .then(function (data) { return { ok: res.ok, status: res.status, data: data }; });
    });
  }

  /* =============================================================
     Cart badge
     ============================================================= */
  function updateCartCount(count) {
    if (typeof count === 'undefined' || count === null) { return; }

    document.querySelectorAll('[data-cart-count]').forEach(function (el) {
      el.textContent = count;
      el.style.display = count > 0 ? '' : 'none';
      el.classList.add('is-bumped');
      window.setTimeout(function () { el.classList.remove('is-bumped'); }, 320);
    });
  }

  /* =============================================================
     Wishlist badge
     ============================================================= */
  function updateWishlistCount(count) {
    if (typeof count === 'undefined' || count === null) { return; }

    document.querySelectorAll('[data-wishlist-count]').forEach(function (el) {
      el.textContent = count;
      el.style.display = count > 0 ? '' : 'none';
      el.classList.add('is-bumped');
      window.setTimeout(function () { el.classList.remove('is-bumped'); }, 320);
    });
  }

  /* =============================================================
     Add to cart (AJAX) — used on home, shop and category cards
     ============================================================= */
  function bindAddToCart() {
    document.querySelectorAll('.js-add-to-cart').forEach(function (btn) {
      if (btn.dataset.pcBound) { return; }
      btn.dataset.pcBound = '1';

      btn.addEventListener('click', function () {
        if (btn.disabled) { return; }

        var original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Adding...';

        post(btn.dataset.url, {
          product_id: parseInt(btn.dataset.productId, 10),
          qty: parseInt(btn.dataset.qty, 10) || 1
        }).then(function (r) {
          if (!r.ok) {
            // Products with variants need an option choice first.
            if (r.data && r.data.redirect) {
              window.location.href = r.data.redirect;
              return;
            }
            throw new Error((r.data && r.data.message) || 'Could not add to cart.');
          }

          updateCartCount(r.data.cart_count);
          btn.classList.add('is-added');
          btn.innerHTML = '<i class="bi bi-check2"></i> Added';
          window.pcToast('Added to cart', r.data.message || 'Your item is in the cart.');
        }).catch(function (err) {
          btn.innerHTML = original;
          btn.disabled = false;
          window.pcToast('Could not add to cart', err.message, 'error');
        }).then(function () {
          window.setTimeout(function () {
            btn.classList.remove('is-added');
            btn.innerHTML = original;
            btn.disabled = false;
          }, 1800);
        });
      });
    });
  }

  /* =============================================================
     Wishlist (AJAX)
     ============================================================= */
  function bindWishlist() {
    document.querySelectorAll('.js-wishlist').forEach(function (btn) {
      if (btn.dataset.pcBound) { return; }
      btn.dataset.pcBound = '1';

      btn.addEventListener('click', function () {
        var icon = btn.querySelector('i');
        var wasActive = btn.classList.contains('is-active');

        // Optimistic flip
        btn.classList.toggle('is-active', !wasActive);
        if (icon) { icon.className = wasActive ? 'bi bi-heart' : 'bi bi-heart-fill'; }

        var url = btn.dataset.url || (window.APP && window.APP.wishlistUrl);

        post(url, { product_id: parseInt(btn.dataset.productId, 10) })
          .then(function (r) {
            if (!r.ok) { throw new Error((r.data && r.data.message) || 'Wishlist failed.'); }
            updateWishlistCount(r.data.wishlist_count);
            window.pcToast(r.data.added ? 'Saved' : 'Removed', r.data.message, r.data.added ? 'success' : 'info');
          })
          .catch(function (err) {
            // Roll back the optimistic flip
            btn.classList.toggle('is-active', wasActive);
            if (icon) { icon.className = wasActive ? 'bi bi-heart-fill' : 'bi bi-heart'; }
            window.pcToast('Wishlist error', err.message, 'error');
          });
      });
    });
  }

  /* =============================================================
     Hero slider
     ============================================================= */
  function bindHeroSlider() {
    var heroEl = document.querySelector('.hero-swiper');
    if (!heroEl || typeof Swiper === 'undefined') { return; }

    var slideCount = heroEl.querySelectorAll('.swiper-slide').length;

    new Swiper(heroEl, {
      loop: slideCount > 1,
      speed: 700,
      autoplay: slideCount > 1 ? { delay: 5200, disableOnInteraction: false } : false,
      pagination: {
        el: '.hero-swiper .swiper-pagination',
        clickable: true
      }
    });
  }

  /* =============================================================
     Sticky header shadow
     ============================================================= */
  function bindStickyHeader() {
    var header = document.getElementById('siteHeader');
    if (!header) { return; }

    var onScroll = function () {
      header.classList.toggle('is-stuck', window.scrollY > 8);
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* =============================================================
     Scroll reveal
     ============================================================= */
  function bindReveal() {
    var items = document.querySelectorAll('.pc-reveal');
    if (!items.length) { return; }

    if (!('IntersectionObserver' in window)) {
      items.forEach(function (el) { el.classList.add('is-in'); });
      return;
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-in');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    items.forEach(function (el) { observer.observe(el); });
  }

  /* =============================================================
     Client-side form validation
     ============================================================= */
  function bindValidation() {
    document.querySelectorAll('form[data-validate]').forEach(function (form) {
      if (form.dataset.pcBound) { return; }
      form.dataset.pcBound = '1';

      form.addEventListener('submit', function (e) {
        if (!form.checkValidity()) {
          e.preventDefault();
          e.stopPropagation();
          form.classList.add('was-validated');
          var firstInvalid = form.querySelector(':invalid');
          if (firstInvalid) { firstInvalid.focus(); }
        } else {
          form.classList.add('was-validated');
        }
      });
    });
  }

  /* =============================================================
     Bootstrap tooltip initialisation (if available)
     ============================================================= */
  function bindTooltips() {
    if (typeof bootstrap === 'undefined' || !bootstrap.Tooltip) { return; }

    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
      new bootstrap.Tooltip(el);
    });
  }

  /* =============================================================
     Boot
     ============================================================= */
  function init() {
    bindHeroSlider();
    bindAddToCart();
    bindWishlist();
    bindStickyHeader();
    bindReveal();
    bindValidation();
    bindTooltips();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
