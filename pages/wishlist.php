<?php
// pages/wishlist.php
require_once '../includes/functions.php';
requireLogin();

$db = getDB();
$stmt = $db->prepare('SELECT w.*, p.name, p.slug, p.image, p.price, p.discount_percent, p.discounted_price, p.stock, c.name AS category_name
                      FROM wishlist w
                      JOIN products p ON p.id = w.product_id
                      LEFT JOIN categories c ON c.id = p.category_id
                      WHERE w.user_id = :u ORDER BY w.created_at DESC');
$stmt->execute([':u' => $_SESSION['user_id']]);
$wishItems = $stmt->fetchAll();

$pageTitle = 'My Wishlist — Rangpuria Parcel';
require_once '../includes/header.php';
?>

<div class="page-breadcrumb">
  <div class="container">
    <nav><ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
      <li class="breadcrumb-item active">Wishlist</li>
    </ol></nav>
  </div>
</div>

<section class="section py-5">
  <div class="container">
    <h3 class="fw-bold mb-4">❤️ My Wishlist <span class="text-muted fs-5">(<?= count($wishItems) ?> items)</span></h3>

    <?php if($wishItems): ?>
    <div class="row g-3">
      <?php foreach($wishItems as $p): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="product-card card h-100">
          <div class="card-img-wrap">
            <a href="product.php?slug=<?= urlencode($p['slug']) ?>">
              <img src="<?= productImage($p['image']) ?>" class="card-img-top" alt="<?= sanitize($p['name']) ?>"
                   onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.jpg'">
            </a>
            <div class="product-actions" style="opacity:1">
              <button class="action-btn btn-wishlist wishlisted" data-id="<?= $p['product_id'] ?>" title="Remove from Wishlist">
                <i class="fas fa-heart" style="color:var(--danger)"></i>
              </button>
            </div>
          </div>
          <div class="card-body d-flex flex-column">
            <div class="product-category"><?= sanitize($p['category_name']) ?></div>
            <a href="product.php?slug=<?= urlencode($p['slug']) ?>" class="product-name"><?= sanitize($p['name']) ?></a>
            <div class="product-price">
              <span class="price-current"><?= formatPrice($p['discounted_price'] ?? $p['price']) ?></span>
              <?php if($p['discount_percent'] > 0): ?>
                <span class="price-original"><?= formatPrice($p['price']) ?></span>
              <?php endif; ?>
            </div>
            <div class="mt-auto">
              <?php if($p['stock'] > 0): ?>
                <button class="btn-add-cart" data-id="<?= $p['product_id'] ?>">
                  <i class="fas fa-cart-plus me-1"></i>Add to Cart
                </button>
              <?php else: ?>
                <button class="btn-add-cart" disabled style="background:#9CA3AF">Out of Stock</button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
      <i class="fas fa-heart"></i>
      <h5>Your wishlist is empty</h5>
      <p class="text-muted">Save products you love for later!</p>
      <a href="shop.php" class="btn btn-primary btn-lg">Browse Products</a>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
