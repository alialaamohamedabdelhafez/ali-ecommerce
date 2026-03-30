/* ============================================================
   PremiumShop – Main JavaScript
   Handles: AJAX cart/wishlist (NO page reload), navbar scroll,
   toast notifications, scroll animations, quantity controls,
   search toggle, countdown timer, lazy loading.
   ============================================================ */

'use strict';

/* ──────────────────────────────────────────
   Constants
   ────────────────────────────────────────── */
const SITE_URL = document.documentElement.dataset.siteUrl ||
                 window.location.origin + '/e-commerce';

/* ──────────────────────────────────────────
   Page Loader – remove after load
   ────────────────────────────────────────── */
window.addEventListener('load', () => {
  const loader = document.getElementById('page-loader');
  if (loader) {
    loader.classList.add('hidden');
    setTimeout(() => loader.remove(), 500);
  }
});

/* ──────────────────────────────────────────
   Navbar – scroll effect
   ────────────────────────────────────────── */
(function initNavbar() {
  const nav = document.getElementById('mainNav');
  if (!nav) return;
  const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 40);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();

/* ──────────────────────────────────────────
   Search Bar Toggle
   ────────────────────────────────────────── */
(function initSearch() {
  const toggle  = document.getElementById('searchToggle');
  const close   = document.getElementById('searchClose');
  const wrap    = document.getElementById('search-bar-wrap');
  if (!toggle || !wrap) return;

  toggle.addEventListener('click', () => {
    const isOpen = wrap.classList.toggle('open');
    wrap.setAttribute('aria-hidden', String(!isOpen));
    if (isOpen) wrap.querySelector('input')?.focus();
  });
  close && close.addEventListener('click', () => {
    wrap.classList.remove('open');
    wrap.setAttribute('aria-hidden', 'true');
  });
})();

/* ──────────────────────────────────────────
   Toast Notifications
   ────────────────────────────────────────── */
function showToast(message, type = 'success', duration = 3500) {
  const container = document.getElementById('toast-container');
  if (!container) return;

  const icons = { success: 'bi-check-circle-fill', error: 'bi-x-circle-fill', info: 'bi-info-circle-fill', warning: 'bi-exclamation-triangle-fill' };
  const icon  = icons[type] || icons.info;

  const id   = 'toast-' + Date.now();
  const html = `
    <div id="${id}" class="shop-toast ${type} d-flex align-items-start gap-3 p-3 mb-2" role="alert">
      <i class="bi ${icon} toast-icon fs-5 flex-shrink-0 mt-1"></i>
      <div class="flex-grow-1">
        <p class="mb-0 fw-500" style="font-size:.875rem;">${message}</p>
      </div>
      <button type="button" class="btn-close btn-close-white btn-close-sm ms-auto" aria-label="Close"></button>
    </div>`;

  container.insertAdjacentHTML('beforeend', html);
  const el = document.getElementById(id);
  el.querySelector('.btn-close').addEventListener('click', () => removeToast(el));
  setTimeout(() => removeToast(el), duration);
}

function removeToast(el) {
  if (!el) return;
  el.style.transition = 'opacity .3s ease, transform .3s ease';
  el.style.opacity    = '0';
  el.style.transform  = 'translateX(30px)';
  setTimeout(() => el.remove(), 350);
}

/* ──────────────────────────────────────────
   Badge Count Helper
   ────────────────────────────────────────── */
function updateBadge(id, count) {
  const el = document.getElementById(id);
  if (!el) return;
  if (count > 0) {
    el.textContent = count > 99 ? '99+' : count;
    el.classList.remove('d-none');
    el.animate([{ transform: 'scale(0)' }, { transform: 'scale(1.3)' }, { transform: 'scale(1)' }], { duration: 300, easing: 'ease-out' });
  } else {
    el.classList.add('d-none');
  }
}

/* ──────────────────────────────────────────
   AJAX Fetch Utility
   ────────────────────────────────────────── */
async function ajaxPost(url, data) {
  const body = new URLSearchParams(data);
  try {
    const res  = await fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'X-Requested-With': 'XMLHttpRequest',
      },
      body,
    });
    return await res.json();
  } catch (err) {
    console.error('AJAX error:', err);
    return { success: false, message: 'Network error. Please try again.' };
  }
}

/* ──────────────────────────────────────────
   Add to Cart – AJAX (no page reload)
   ────────────────────────────────────────── */
document.addEventListener('click', async (e) => {
  const btn = e.target.closest('[data-action="add-cart"]');
  if (!btn) return;
  e.preventDefault();

  const productId = btn.dataset.id;
  const qty       = parseInt(document.getElementById('product-qty')?.value || '1', 10);

  btn.classList.add('loading');
  const originalHtml = btn.innerHTML;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Adding…';

  const data = await ajaxPost(SITE_URL + '/ajax/cart.php', { action: 'add', product_id: productId, qty });

  btn.classList.remove('loading');
  btn.innerHTML = originalHtml;

  if (data.success) {
    updateBadge('cart-count', data.cart_count);
    showToast(`<strong>${data.product_name}</strong> added to cart!`, 'success');
    // Animate button briefly
    btn.style.background = 'var(--success)';
    setTimeout(() => btn.style.background = '', 1000);
  } else {
    showToast(data.message || 'Could not add to cart.', 'error');
  }
});

/* ──────────────────────────────────────────
   Add / Remove Wishlist – AJAX (no page reload)
   ────────────────────────────────────────── */
document.addEventListener('click', async (e) => {
  const btn = e.target.closest('[data-action="toggle-wishlist"]');
  if (!btn) return;
  e.preventDefault();

  const productId = btn.dataset.id;
  btn.style.pointerEvents = 'none';

  const data = await ajaxPost(SITE_URL + '/ajax/wishlist.php', { action: 'toggle', product_id: productId });

  btn.style.pointerEvents = '';

  if (data.success) {
    updateBadge('wishlist-count', data.wishlist_count);

    // Toggle the wishlisted class on the button
    if (data.in_wishlist) {
      btn.classList.add('wishlisted');
      btn.title = 'Remove from wishlist';
      btn.querySelector('i')?.classList.replace('bi-heart', 'bi-heart-fill');
      showToast('Added to your wishlist!', 'success');
    } else {
      btn.classList.remove('wishlisted');
      btn.title = 'Add to wishlist';
      btn.querySelector('i')?.classList.replace('bi-heart-fill', 'bi-heart');
      showToast('Removed from wishlist.', 'info');
      // If on wishlist page, remove the card
      const card = btn.closest('[data-wishlist-card]');
      if (card) {
        card.style.transition = 'opacity .3s, transform .3s';
        card.style.opacity = '0';
        card.style.transform = 'scale(.9)';
        setTimeout(() => {
          card.remove();
          checkEmptyWishlist();
        }, 350);
      }
    }
    // Update heart icon in navbar
    const navHeart = document.querySelector('#site-header a[href$="wishlist.php"] i');
    if (navHeart) {
      navHeart.className = data.wishlist_count > 0 ? 'bi bi-heart-fill' : 'bi bi-heart';
    }
  } else {
    showToast(data.message || 'Could not update wishlist.', 'error');
  }
});

function checkEmptyWishlist() {
  const grid = document.getElementById('wishlist-grid');
  if (!grid) return;
  if (!grid.querySelector('[data-wishlist-card]')) {
    grid.innerHTML = `
      <div class="col-12">
        <div class="empty-state">
          <div class="empty-state-icon"><i class="bi bi-heart"></i></div>
          <h3>Your wishlist is empty</h3>
          <p>Browse our products and save the ones you love.</p>
          <a href="${SITE_URL}/products.php" class="btn btn-primary btn-lg px-5">Shop Now</a>
        </div>
      </div>`;
  }
}

/* ──────────────────────────────────────────
   Remove from Cart (cart page) – AJAX
   ────────────────────────────────────────── */
document.addEventListener('click', async (e) => {
  const btn = e.target.closest('[data-action="remove-cart"]');
  if (!btn) return;
  e.preventDefault();

  const productId = btn.dataset.id;
  const row = btn.closest('tr') || btn.closest('[data-cart-row]');

  const data = await ajaxPost(SITE_URL + '/ajax/cart.php', { action: 'remove', product_id: productId });

  if (data.success) {
    updateBadge('cart-count', data.cart_count);
    if (row) {
      row.style.transition = 'opacity .3s, transform .3s';
      row.style.opacity = '0';
      row.style.transform = 'translateX(20px)';
      setTimeout(() => { row.remove(); updateCartSummary(data); }, 350);
    }
    showToast('Item removed from cart.', 'info');
  } else {
    showToast(data.message || 'Could not remove item.', 'error');
  }
});

/* ──────────────────────────────────────────
   Update Cart Quantity – AJAX
   ────────────────────────────────────────── */
document.addEventListener('change', async (e) => {
  const input = e.target.closest('.cart-qty-input');
  if (!input) return;

  const productId = input.dataset.id;
  const qty       = Math.max(1, parseInt(input.value, 10));
  input.value     = qty;

  const data = await ajaxPost(SITE_URL + '/ajax/cart.php', { action: 'update', product_id: productId, qty });

  if (data.success) {
    updateBadge('cart-count', data.cart_count);
    updateCartSummary(data);
    // Update row subtotal
    const subtotalEl = document.getElementById(`subtotal-${productId}`);
    if (subtotalEl && data.items && data.items[productId]) {
      subtotalEl.textContent = '$' + (data.items[productId].price * qty).toFixed(2);
    }
  } else {
    showToast(data.message || 'Could not update quantity.', 'error');
  }
});

function updateCartSummary(data) {
  const subtotalEl = document.getElementById('cart-subtotal');
  const totalEl    = document.getElementById('cart-total');
  const shippingEl = document.getElementById('cart-shipping');

  if (subtotalEl && data.cart_total !== undefined) {
    const subtotal = parseFloat(data.cart_total);
    if (subtotalEl) subtotalEl.textContent = '$' + subtotal.toFixed(2);
    const shipping = subtotal >= 50 ? 0 : 9.99;
    if (shippingEl) shippingEl.textContent = shipping === 0 ? 'FREE' : '$' + shipping.toFixed(2);
    if (totalEl) totalEl.textContent = '$' + (subtotal + shipping).toFixed(2);
  }

  // If cart is empty, show empty state
  if (data.cart_count === 0) {
    const tableWrap = document.querySelector('.cart-table-wrap');
    if (tableWrap) tableWrap.outerHTML = `
      <div class="empty-state">
        <div class="empty-state-icon"><i class="bi bi-bag"></i></div>
        <h3>Your cart is empty</h3>
        <p>Looks like you haven't added anything yet. Start shopping!</p>
        <a href="${SITE_URL}/products.php" class="btn btn-primary btn-lg px-5 mt-2">Shop Now</a>
      </div>`;
    const summaryEl = document.querySelector('.order-summary');
    if (summaryEl) summaryEl.style.display = 'none';
  }
}

/* ──────────────────────────────────────────
   Product Quantity Controls (product detail)
   ────────────────────────────────────────── */
document.addEventListener('click', (e) => {
  const btn = e.target.closest('.qty-btn');
  if (!btn) return;
  const input = document.getElementById('product-qty');
  if (!input) return;
  let val = parseInt(input.value, 10) || 1;
  if (btn.dataset.dir === 'up')   val = Math.min(99, val + 1);
  if (btn.dataset.dir === 'down') val = Math.max(1, val - 1);
  input.value = val;
});

/* ──────────────────────────────────────────
   Contact Form – AJAX (no page reload)
   ────────────────────────────────────────── */
(function initContactForm() {
  const form = document.getElementById('contactForm');
  if (!form) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault(); // ← Prevents page reload
    if (!form.checkValidity()) { form.classList.add('was-validated'); return; }

    const submitBtn = form.querySelector('[type="submit"]');
    const origText  = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending…';

    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    const res = await ajaxPost(SITE_URL + '/ajax/contact.php', data);

    submitBtn.disabled = false;
    submitBtn.innerHTML = origText;

    if (res.success) {
      showToast('Message sent! We\'ll get back to you shortly.', 'success', 5000);
      form.reset();
      form.classList.remove('was-validated');
    } else {
      showToast(res.message || 'Failed to send message. Please try again.', 'error');
    }
  });
})();

/* ──────────────────────────────────────────
   Newsletter Form
   ────────────────────────────────────────── */
(function initNewsletter() {
  const form = document.getElementById('newsletterForm');
  if (!form) return;
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const input = form.querySelector('input[type="email"]');
    if (!input?.value) return;
    showToast('Thanks for subscribing! 🎉', 'success');
    input.value = '';
  });
})();

/* ──────────────────────────────────────────
   Scroll-based Animations (IntersectionObserver)
   ────────────────────────────────────────── */
(function initScrollAnimations() {
  const targets = document.querySelectorAll('.fade-in, .fade-in-left, .fade-in-right, .scale-in');
  if (!targets.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

  targets.forEach(el => observer.observe(el));
})();

/* ──────────────────────────────────────────
   Lazy Image Loading (native + fallback)
   ────────────────────────────────────────── */
(function initLazyImages() {
  const imgs = document.querySelectorAll('img[data-src]');
  if (!imgs.length) return;

  if ('IntersectionObserver' in window) {
    const obs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.src = img.dataset.src;
          img.removeAttribute('data-src');
          obs.unobserve(img);
        }
      });
    }, { rootMargin: '200px' });
    imgs.forEach(img => obs.observe(img));
  } else {
    imgs.forEach(img => { img.src = img.dataset.src; img.removeAttribute('data-src'); });
  }
})();

/* ──────────────────────────────────────────
   Countdown Timer (for special offer section)
   ────────────────────────────────────────── */
(function initCountdown() {
  const el = document.getElementById('offer-countdown');
  if (!el) return;

  // Target: 48 hours from now (persisted loosely in sessionStorage)
  let target = parseInt(sessionStorage.getItem('offerEnd') || '0', 10);
  if (!target || target < Date.now()) {
    target = Date.now() + 48 * 3600 * 1000;
    sessionStorage.setItem('offerEnd', target);
  }

  function pad(n) { return String(n).padStart(2, '0'); }

  function tick() {
    const diff = Math.max(0, target - Date.now());
    const h = Math.floor(diff / 3600000);
    const m = Math.floor((diff % 3600000) / 60000);
    const s = Math.floor((diff % 60000) / 1000);

    ['hours','minutes','seconds'].forEach((unit, i) => {
      const span = el.querySelector(`[data-unit="${unit}"]`);
      if (span) span.textContent = pad([h, m, s][i]);
    });

    if (diff > 0) setTimeout(tick, 1000);
  }
  tick();
})();

/* ──────────────────────────────────────────
   Products Page – Client-side price filter
   ────────────────────────────────────────── */
(function initPriceRange() {
  const range    = document.getElementById('price-range');
  const display  = document.getElementById('price-display');
  if (!range || !display) return;

  range.addEventListener('input', () => {
    display.textContent = '$0 – $' + range.value;
  });
})();

/* ──────────────────────────────────────────
   Product Image Gallery (detail page)
   ────────────────────────────────────────── */
(function initGallery() {
  const thumbs = document.querySelectorAll('.thumb-img');
  const main   = document.getElementById('main-product-img');
  if (!thumbs.length || !main) return;

  thumbs.forEach(thumb => {
    thumb.addEventListener('click', () => {
      main.style.opacity = '0';
      main.style.transform = 'scale(.97)';
      setTimeout(() => {
        main.src = thumb.dataset.full || thumb.src;
        main.style.opacity = '1';
        main.style.transform = 'scale(1)';
      }, 200);
      thumbs.forEach(t => t.classList.remove('active'));
      thumb.classList.add('active');
    });
  });

  main.style.transition = 'opacity .2s ease, transform .2s ease';
})();

/* ──────────────────────────────────────────
   Product Filter (products page – category)
   ────────────────────────────────────────── */
(function initFilterForm() {
  const form = document.getElementById('filter-form');
  if (!form) return;
  // Auto-submit on change for category/sort filters
  form.querySelectorAll('select, input[type="checkbox"], input[type="radio"]')
    .forEach(el => el.addEventListener('change', () => form.submit()));
})();

/* ──────────────────────────────────────────
   Active nav link highlight
   ────────────────────────────────────────── */
(function highlightNav() {
  const current = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('#mainNav .nav-link').forEach(link => {
    const href = link.getAttribute('href') || '';
    if (href.includes(current) && current !== '') {
      link.classList.add('active');
    }
  });
})();
