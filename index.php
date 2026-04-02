<?php
// index.php — Home Page
$pageTitle = 'Rangpuria Parcel — Shop Online in Bangladesh';
require_once 'includes/header.php';
$featuredProducts = getProducts(8, 0, null, null, 'newest', true);
$newArrivals = getProducts(8, 0, null, null, 'newest');
?>

<!-- HERO SLIDER -->
<div class="swiper hero-swiper">
  <div class="swiper-wrapper">
    <!-- Slide 1 -->
    <div class="swiper-slide">
      <div class="hero-slide">
        <div class="container">
          <div class="hero-content">
            <div class="badge-tag"><i class="fas fa-bolt me-1"></i> Flash Sale — Up to 50% Off</div>
            <h1>Shop Smarter,<br>Live Better 🎁</h1>
            <p>Thousands of products delivered to your door.<br>Fast shipping across Bangladesh.</p>
            <a href="pages/shop.php" class="btn btn-primary btn-lg me-3">Shop Now <i class="fas fa-arrow-right ms-1"></i></a>
            <a href="pages/shop.php?featured=1" class="btn btn-outline-light btn-lg">View Deals</a>
          </div>
        </div>
      </div>
    </div>
    <!-- Slide 2 -->
    <div class="swiper-slide">
      <div class="hero-slide" style="background:linear-gradient(135deg,#1a1a2e,#16213e)">
        <div class="container">
          <div class="hero-content">
            <div class="badge-tag"><i class="fas fa-microchip me-1"></i> New Arrivals</div>
            <h1>Latest Electronics<br>& Gadgets 📱</h1>
            <p>Discover cutting-edge tech products at<br>unbeatable prices.</p>
            <a href="pages/shop.php?category=electronics" class="btn btn-primary btn-lg">Explore Electronics <i class="fas fa-arrow-right ms-1"></i></a>
          </div>
        </div>
      </div>
    </div>
    <!-- Slide 3 -->
    <div class="swiper-slide">
      <div class="hero-slide" style="background:linear-gradient(135deg,#2d1b69,#1a0a3d)">
        <div class="container">
          <div class="hero-content">
            <div class="badge-tag"><i class="fas fa-female me-1"></i> Women's Fashion</div>
            <h1>Dress to Impress<br>Every Day ✨</h1>
            <p>Explore the latest fashion trends curated<br>just for you.</p>
            <a href="pages/shop.php?category=womens-fashion" class="btn btn-primary btn-lg">Shop Fashion <i class="fas fa-arrow-right ms-1"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="swiper-pagination"></div>
</div>

<!-- PROMO BANNERS -->
<section class="py-4">
  <div class="container">
    <div class="row g-3">
      <div class="col-md-4">
        <div class="promo-banner h-100">
          <i class="fas fa-truck fa-2x mb-2"></i>
          <h6 class="fw-bold mb-1">Free Delivery</h6>
          <small>On orders above ৳1,000</small>
        </div>
      </div>
      <div class="col-md-4">
        <div class="promo-banner h-100" style="background:linear-gradient(135deg,#1A2332,#243447)">
          <i class="fas fa-undo fa-2x mb-2"></i>
          <h6 class="fw-bold mb-1">Easy Returns</h6>
          <small>7-day hassle-free return policy</small>
        </div>
      </div>
      <div class="col-md-4">
        <div class="promo-banner h-100" style="background:linear-gradient(135deg,#166534,#15803D)">
          <i class="fas fa-shield-alt fa-2x mb-2"></i>
          <h6 class="fw-bold mb-1">Secure Payment</h6>
          <small>COD & bKash accepted</small>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Shop by Category</h2>
      <p>Find exactly what you're looking for</p>
    </div>
    <div class="row g-3">
      <?php foreach($categories as $cat): ?>
      <div class="col-6 col-md-3 col-lg-<?= count($categories) <= 4 ? 3 : (count($categories) <= 6 ? 2 : 'auto') ?>">
        <a href="pages/shop.php?category=<?= $cat['slug'] ?>" class="cat-card d-block">
          <div class="cat-icon">
            <i class="fas <?= $cat['icon'] ?>"></i>
          </div>
          <h6><?= sanitize($cat['name']) ?></h6>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<?php if($featuredProducts): ?>
<section class="section" style="background:var(--bg-light)">
  <div class="container">
    <div class="section-title">
      <h2>🔥 Featured Products</h2>
      <p>Handpicked deals just for you</p>
    </div>
    <div class="row g-3">
      <?php foreach($featuredProducts as $p): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <?php include 'includes/product-card.php'; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="pages/shop.php?featured=1" class="btn btn-outline-primary btn-lg">View All Featured <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- DEAL BANNER -->
<section class="py-5">
  <div class="container">
    <div class="row align-items-center g-0 rounded-3 overflow-hidden" style="background:linear-gradient(135deg,#FF6B00,#FF9500)">
      <div class="col-md-8 p-5">
        <span class="badge bg-white text-primary fw-bold mb-3 px-3 py-2">Limited Time Offer</span>
        <h2 class="text-white fw-bold" style="font-size:2.2rem">Use Code <span class="bg-white text-primary px-3 rounded">WELCOME10</span></h2>
        <p class="text-white-50 mt-2 mb-4">Get 10% off on your first order. Minimum order ৳500.</p>
        <a href="pages/shop.php" class="btn btn-dark btn-lg">Start Shopping</a>
      </div>
      <div class="col-md-4 text-center p-4">
        <div style="font-size:6rem">🎁</div>
      </div>
    </div>
  </div>
</section>

<!-- NEW ARRIVALS -->
<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>✨ New Arrivals</h2>
      <p>Fresh products added to our collection</p>
    </div>
    <div class="row g-3">
      <?php foreach(array_slice($newArrivals, 0, 8) as $p): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <?php include 'includes/product-card.php'; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="pages/shop.php" class="btn btn-primary btn-lg px-5">Browse All Products <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="section" style="background:var(--navy)">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-md-3">
        <i class="fas fa-shipping-fast fa-2x text-primary mb-3"></i>
        <h6 class="text-white fw-bold">Fast Delivery</h6>
        <p class="text-muted small mb-0">Across all Bangladesh</p>
      </div>
      <div class="col-md-3">
        <i class="fas fa-lock fa-2x text-primary mb-3"></i>
        <h6 class="text-white fw-bold">Secure Payment</h6>
        <p class="text-muted small mb-0">COD & bKash</p>
      </div>
      <div class="col-md-3">
        <i class="fas fa-headset fa-2x text-primary mb-3"></i>
        <h6 class="text-white fw-bold">24/7 Support</h6>
        <p class="text-muted small mb-0">Always here to help</p>
      </div>
      <div class="col-md-3">
        <i class="fas fa-medal fa-2x text-primary mb-3"></i>
        <h6 class="text-white fw-bold">Quality Guarantee</h6>
        <p class="text-muted small mb-0">Authentic products only</p>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
