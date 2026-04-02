<?php // includes/footer.php ?>
<footer class="main-footer">
  <div class="footer-top">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <h5 class="footer-heading">🎁 Rangpuria<span>Parcel</span></h5>
          <p class="text-muted">Your trusted online shopping destination in Rangpur, Bangladesh. Quality products, fast delivery, and excellent customer service.</p>
          <div class="social-links mt-3">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
            <a href="#"><i class="fab fa-whatsapp"></i></a>
          </div>
        </div>
        <div class="col-lg-2 col-md-6">
          <h6 class="footer-title">Quick Links</h6>
          <ul class="footer-links">
            <li><a href="<?= SITE_URL ?>">Home</a></li>
            <li><a href="<?= SITE_URL ?>/pages/shop.php">Shop</a></li>
            <li><a href="<?= SITE_URL ?>/pages/cart.php">Cart</a></li>
            <li><a href="<?= SITE_URL ?>/pages/contact.php">Contact</a></li>
            <li><a href="<?= SITE_URL ?>/pages/faq.php">FAQ</a></li>
          </ul>
        </div>
        <div class="col-lg-2 col-md-6">
          <h6 class="footer-title">Categories</h6>
          <ul class="footer-links">
            <?php foreach(array_slice($categories ?? [], 0, 6) as $cat): ?>
              <li><a href="<?= SITE_URL ?>/pages/shop.php?category=<?= $cat['slug'] ?>"><?= sanitize($cat['name']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="col-lg-4 col-md-6">
          <h6 class="footer-title">Contact Us</h6>
          <ul class="footer-contact">
            <li><i class="fas fa-map-marker-alt"></i> Rangpur City, Bangladesh</li>
            <li><i class="fas fa-phone-alt"></i> <?= SITE_PHONE ?></li>
            <li><i class="fas fa-envelope"></i> <?= SITE_EMAIL ?></li>
            <li><i class="fas fa-clock"></i> Sat–Thu: 9:00 AM – 9:00 PM</li>
          </ul>
          <div class="mt-3">
            <img src="<?= SITE_URL ?>/assets/images/payment-icons.png" alt="Payment Methods" class="img-fluid" style="max-height:40px" onerror="this.style.display='none'">
            <div class="payment-badges mt-2">
              <span class="badge bg-success me-1"><i class="fas fa-money-bill me-1"></i>COD</span>
              <span class="badge" style="background:#E2136E"><i class="fas fa-mobile-alt me-1"></i>bKash</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container text-center">
      <small>&copy; <?= date('Y') ?> Rangpuria Parcel. All rights reserved. | Developed with ❤️ in Bangladesh</small>
    </div>
  </div>
</footer>

<!-- Toast Notification -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="liveToast" class="toast align-items-center text-white border-0" role="alert">
    <div class="d-flex">
      <div class="toast-body" id="toastMsg"></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
