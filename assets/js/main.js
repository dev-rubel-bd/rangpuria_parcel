/* ============================================================
   Rangpuria Parcel — Main JS
   ============================================================ */

'use strict';

// ── Toast ──────────────────────────────────────────────────────
function showToast(msg, type = 'success') {
  const el = document.getElementById('liveToast');
  const msgEl = document.getElementById('toastMsg');
  if (!el || !msgEl) return;
  el.className = `toast align-items-center text-white border-0 bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'primary'}`;
  msgEl.textContent = msg;
  bootstrap.Toast.getOrCreateInstance(el, { delay: 3000 }).show();
}

// ── Add to Cart (AJAX) ─────────────────────────────────────────
document.addEventListener('click', function(e) {
  const btn = e.target.closest('.btn-add-cart');
  if (!btn) return;
  e.preventDefault();
  const productId = btn.dataset.id;
  const qty = document.getElementById('qty-input') ? document.getElementById('qty-input').value : 1;

  fetch('/rangpuria-parcel/pages/ajax/cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `action=add&product_id=${productId}&quantity=${qty}`
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      showToast('Added to cart! 🛒');
      const badge = document.querySelector('.cart-badge');
      if (badge) badge.textContent = data.cart_count;
      else {
        const cartBtn = document.querySelector('.cart-btn');
        if (cartBtn) {
          const b = document.createElement('span');
          b.className = 'cart-badge';
          b.textContent = data.cart_count;
          cartBtn.appendChild(b);
        }
      }
      btn.innerHTML = '<i class="fas fa-check me-1"></i>Added!';
      setTimeout(() => { btn.innerHTML = '<i class="fas fa-cart-plus me-1"></i>Add to Cart'; }, 2000);
    } else {
      showToast(data.message || 'Failed to add to cart', 'error');
    }
  })
  .catch(() => showToast('Network error', 'error'));
});

// ── Wishlist Toggle ────────────────────────────────────────────
document.addEventListener('click', function(e) {
  const btn = e.target.closest('.btn-wishlist');
  if (!btn) return;
  e.preventDefault();
  fetch('/rangpuria-parcel/pages/ajax/wishlist.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `product_id=${btn.dataset.id}`
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      btn.classList.toggle('wishlisted', data.added);
      btn.querySelector('i').className = data.added ? 'fas fa-heart' : 'far fa-heart';
      showToast(data.added ? 'Added to wishlist ❤️' : 'Removed from wishlist');
    } else {
      if (data.redirect) window.location = data.redirect;
    }
  });
});

// ── Cart Quantity Update ───────────────────────────────────────
document.addEventListener('change', function(e) {
  if (!e.target.classList.contains('cart-qty')) return;
  const cartId = e.target.dataset.id;
  const qty = e.target.value;
  fetch('/rangpuria-parcel/pages/ajax/cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `action=update&cart_id=${cartId}&quantity=${qty}`
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) location.reload();
    else showToast('Update failed', 'error');
  });
});

// ── Cart Remove ────────────────────────────────────────────────
document.addEventListener('click', function(e) {
  const btn = e.target.closest('.btn-remove-cart');
  if (!btn) return;
  if (!confirm('Remove this item?')) return;
  fetch('/rangpuria-parcel/pages/ajax/cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `action=remove&cart_id=${btn.dataset.id}`
  })
  .then(r => r.json())
  .then(data => { if (data.success) location.reload(); });
});

// ── Coupon Apply ───────────────────────────────────────────────
const couponBtn = document.getElementById('applyCoupon');
if (couponBtn) {
  couponBtn.addEventListener('click', function() {
    const code = document.getElementById('couponCode').value.trim();
    if (!code) return showToast('Enter a coupon code', 'error');
    fetch('/rangpuria-parcel/pages/ajax/coupon.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `code=${encodeURIComponent(code)}`
    })
    .then(r => r.json())
    .then(data => {
      if (data.valid) {
        showToast(`Coupon applied! You save ৳${data.discount}`);
        document.getElementById('discountRow').style.display = '';
        document.getElementById('discountAmount').textContent = '- ৳' + data.discount;
        const total = parseFloat(document.getElementById('cartTotal').dataset.total) - data.discount;
        document.getElementById('finalTotal').textContent = '৳' + total.toFixed(2);
        document.getElementById('hiddenCoupon').value = code;
        document.getElementById('hiddenDiscount').value = data.discount;
      } else {
        showToast(data.message, 'error');
      }
    });
  });
}

// ── Payment Method Toggle ──────────────────────────────────────
document.querySelectorAll('.payment-option').forEach(opt => {
  opt.addEventListener('click', function() {
    document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('active'));
    this.classList.add('active');
    this.querySelector('input').checked = true;
    const bkashSection = document.getElementById('bkashSection');
    if (bkashSection) {
      bkashSection.style.display = this.querySelector('input').value === 'bkash' ? 'block' : 'none';
    }
  });
});

// ── Product Quantity ───────────────────────────────────────────
const qtyInput = document.getElementById('qty-input');
if (qtyInput) {
  document.getElementById('qty-minus')?.addEventListener('click', () => {
    if (parseInt(qtyInput.value) > 1) qtyInput.value = parseInt(qtyInput.value) - 1;
  });
  document.getElementById('qty-plus')?.addEventListener('click', () => {
    const max = parseInt(qtyInput.dataset.max) || 99;
    if (parseInt(qtyInput.value) < max) qtyInput.value = parseInt(qtyInput.value) + 1;
  });
}

// ── Image Gallery ──────────────────────────────────────────────
document.querySelectorAll('.gallery-thumb').forEach(thumb => {
  thumb.addEventListener('click', function() {
    document.getElementById('mainImage').src = this.src;
    document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
    this.classList.add('active');
  });
});

// ── Star Rating ────────────────────────────────────────────────
document.querySelectorAll('.star-rate').forEach(star => {
  star.addEventListener('click', function() {
    const rating = this.dataset.value;
    document.getElementById('ratingInput').value = rating;
    document.querySelectorAll('.star-rate').forEach((s, i) => {
      s.classList.toggle('fas', i < rating);
      s.classList.toggle('far', i >= rating);
      s.style.color = i < rating ? '#FFB800' : '#D1D5DB';
    });
  });
});

// ── Init Hero Swiper ───────────────────────────────────────────
if (document.querySelector('.hero-swiper')) {
  new Swiper('.hero-swiper', {
    loop: true,
    autoplay: { delay: 5000, disableOnInteraction: false },
    pagination: { el: '.swiper-pagination', clickable: true },
    effect: 'fade',
    speed: 600
  });
}

// ── Product Swiper ─────────────────────────────────────────────
if (document.querySelector('.products-swiper')) {
  new Swiper('.products-swiper', {
    slidesPerView: 2,
    spaceBetween: 16,
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    breakpoints: {
      576: { slidesPerView: 2 },
      768: { slidesPerView: 3 },
      992: { slidesPerView: 4 },
    }
  });
}

// ── Price Filter ───────────────────────────────────────────────
const priceRange = document.getElementById('priceRange');
if (priceRange) {
  priceRange.addEventListener('input', function() {
    document.getElementById('priceVal').textContent = '৳' + this.value;
  });
}

// ── Form Validation ────────────────────────────────────────────
document.querySelectorAll('form.needs-validation').forEach(form => {
  form.addEventListener('submit', function(e) {
    if (!form.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
    }
    form.classList.add('was-validated');
  });
});

// ── Scroll to top ──────────────────────────────────────────────
const scrollBtn = document.createElement('button');
scrollBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
scrollBtn.className = 'scroll-top-btn';
scrollBtn.style.cssText = 'position:fixed;bottom:24px;right:24px;width:44px;height:44px;background:var(--primary);color:#fff;border:none;border-radius:50%;display:none;z-index:999;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,.2);transition:all .3s';
document.body.appendChild(scrollBtn);
window.addEventListener('scroll', () => {
  scrollBtn.style.display = window.scrollY > 300 ? 'flex' : 'none';
  scrollBtn.style.alignItems = 'center';
  scrollBtn.style.justifyContent = 'center';
});
scrollBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
