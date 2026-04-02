<?php
// includes/product-card.php
// Expects: $p (product array from getProducts())
$isWish = isInWishlist($p['id']);
$hasDiscount = $p['discount_percent'] > 0;
?>
<div class="product-card card h-100">
  <div class="card-img-wrap">
    <a href="<?= SITE_URL ?>/pages/product.php?slug=<?= urlencode($p['slug']) ?>">
      <img src="<?= productImage($p['image']) ?>"
           class="card-img-top"
           alt="<?= sanitize($p['name']) ?>"
           onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.jpg'">
    </a>
    <?php if($hasDiscount): ?>
      <span class="product-badge">-<?= (int)$p['discount_percent'] ?>%</span>
    <?php elseif(strtotime($p['created_at']) > strtotime('-7 days')): ?>
      <span class="product-badge badge-new">NEW</span>
    <?php endif; ?>
    <div class="product-actions">
      <button class="action-btn btn-wishlist <?= $isWish ? 'wishlisted' : '' ?>" data-id="<?= $p['id'] ?>" title="Wishlist">
        <i class="<?= $isWish ? 'fas' : 'far' ?> fa-heart"></i>
      </button>
      <a href="<?= SITE_URL ?>/pages/product.php?slug=<?= urlencode($p['slug']) ?>" class="action-btn" title="Quick View">
        <i class="fas fa-eye"></i>
      </a>
    </div>
  </div>
  <div class="card-body d-flex flex-column">
    <div class="product-category"><?= sanitize($p['category_name'] ?? '') ?></div>
    <a href="<?= SITE_URL ?>/pages/product.php?slug=<?= urlencode($p['slug']) ?>" class="product-name"><?= sanitize($p['name']) ?></a>
    <div class="product-price">
      <span class="price-current"><?= formatPrice($p['discounted_price'] ?? $p['price']) ?></span>
      <?php if($hasDiscount): ?>
        <span class="price-original"><?= formatPrice($p['price']) ?></span>
      <?php endif; ?>
    </div>
    <div class="d-flex align-items-center gap-2 mb-3">
      <span class="stars">
        <?php for($i=1;$i<=5;$i++): ?>
          <i class="fa<?= $i <= round($p['avg_rating']) ? 's' : 'r' ?> fa-star"></i>
        <?php endfor; ?>
      </span>
      <span class="stars-count">(<?= (int)$p['review_count'] ?>)</span>
    </div>
    <div class="mt-auto">
      <?php if($p['stock'] > 0): ?>
        <button class="btn-add-cart" data-id="<?= $p['id'] ?>">
          <i class="fas fa-cart-plus me-1"></i>Add to Cart
        </button>
      <?php else: ?>
        <button class="btn-add-cart" disabled style="background:#9CA3AF">
          <i class="fas fa-ban me-1"></i>Out of Stock
        </button>
      <?php endif; ?>
    </div>
  </div>
</div>
