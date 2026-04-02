<?php
// pages/product.php
require_once '../includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) { header('Location: shop.php'); exit; }

$product = getProductBySlug($slug);
if (!$product) { header('Location: shop.php'); exit; }

// Increment views
getDB()->prepare('UPDATE products SET views=views+1 WHERE id=:id')->execute([':id' => $product['id']]);

$reviews = getProductReviews($product['id']);
$relatedProducts = getProducts(4, 0, $product['category_id'], null, 'newest');

$pageTitle = sanitize($product['name']) . ' — Rangpuria Parcel';

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!isLoggedIn()) {
        setFlash('error', 'Please login to submit a review.');
    } else {
        $rating = (int)$_POST['rating'];
        $title = sanitize($_POST['review_title']);
        $comment = sanitize($_POST['comment']);
        if ($rating < 1 || $rating > 5) {
            setFlash('error', 'Please select a rating.');
        } else {
            $db = getDB();
            // Check duplicate
            $dup = $db->prepare('SELECT id FROM reviews WHERE product_id=:p AND user_id=:u');
            $dup->execute([':p' => $product['id'], ':u' => $_SESSION['user_id']]);
            if ($dup->fetch()) {
                setFlash('error', 'You have already reviewed this product.');
            } else {
                $db->prepare('INSERT INTO reviews (product_id,user_id,rating,title,comment) VALUES (:p,:u,:r,:t,:c)')
                   ->execute([':p'=>$product['id'],':u'=>$_SESSION['user_id'],':r'=>$rating,':t'=>$title,':c'=>$comment]);
                setFlash('success', 'Review submitted! It will appear after approval.');
            }
        }
    }
    header('Location: product.php?slug=' . urlencode($slug));
    exit;
}

require_once '../includes/header.php';
$isWish = isInWishlist($product['id']);
?>

<!-- BREADCRUMB -->
<div class="page-breadcrumb">
  <div class="container">
    <nav><ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="shop.php">Shop</a></li>
      <li class="breadcrumb-item"><a href="shop.php?category=<?= $product['slug'] ?>"><?= sanitize($product['category_name']) ?></a></li>
      <li class="breadcrumb-item active"><?= sanitize($product['name']) ?></li>
    </ol></nav>
  </div>
</div>

<section class="section py-5">
  <div class="container">
    <?php showFlash(); ?>
    <div class="row g-4">
      <!-- Images -->
      <div class="col-lg-5">
        <div class="product-detail-img mb-3">
          <img src="<?= productImage($product['image']) ?>" id="mainImage" alt="<?= sanitize($product['name']) ?>" onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.jpg'">
        </div>
      </div>

      <!-- Details -->
      <div class="col-lg-7">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="badge bg-light text-primary border border-primary"><?= sanitize($product['category_name']) ?></span>
          <?php if($product['is_featured']): ?>
            <span class="badge bg-warning text-dark">⭐ Featured</span>
          <?php endif; ?>
        </div>
        <h1 class="fw-bold mb-2" style="font-size:1.8rem"><?= sanitize($product['name']) ?></h1>

        <!-- Rating -->
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="stars text-warning" style="font-size:1.1rem">
            <?php for($i=1;$i<=5;$i++): ?>
              <i class="fa<?= $i <= round($product['avg_rating']) ? 's' : 'r' ?> fa-star"></i>
            <?php endfor; ?>
          </span>
          <span class="text-muted">(<?= (int)$product['review_count'] ?> reviews)</span>
          <span class="text-muted">|</span>
          <span class="text-muted"><?= (int)$product['views'] ?> views</span>
        </div>

        <!-- Price -->
        <div class="d-flex align-items-center gap-3 mb-3">
          <span class="product-detail-price"><?= formatPrice($product['discounted_price'] ?? $product['price']) ?></span>
          <?php if($product['discount_percent'] > 0): ?>
            <span class="product-detail-original"><?= formatPrice($product['price']) ?></span>
            <span class="badge bg-danger fs-6">-<?= (int)$product['discount_percent'] ?>% OFF</span>
          <?php endif; ?>
        </div>

        <!-- Stock -->
        <div class="mb-3">
          <?php if($product['stock'] > 10): ?>
            <span class="stock-badge bg-success-subtle text-success"><i class="fas fa-check-circle me-1"></i>In Stock (<?= $product['stock'] ?> available)</span>
          <?php elseif($product['stock'] > 0): ?>
            <span class="stock-badge bg-warning-subtle text-warning"><i class="fas fa-exclamation-circle me-1"></i>Only <?= $product['stock'] ?> left!</span>
          <?php else: ?>
            <span class="stock-badge bg-danger-subtle text-danger"><i class="fas fa-times-circle me-1"></i>Out of Stock</span>
          <?php endif; ?>
        </div>

        <p class="text-muted mb-4"><?= nl2br(sanitize($product['short_description'] ?? '')) ?></p>

        <?php if($product['stock'] > 0): ?>
        <!-- Quantity & Add to Cart -->
        <div class="qty-control mb-3">
          <label class="fw-bold me-2">Quantity:</label>
          <button id="qty-minus" type="button">−</button>
          <input type="number" id="qty-input" value="1" min="1" max="<?= $product['stock'] ?>" data-max="<?= $product['stock'] ?>" class="form-control">
          <button id="qty-plus" type="button">+</button>
        </div>
        <div class="d-flex gap-2 mb-4">
          <button class="btn btn-primary btn-lg flex-fill btn-add-cart" data-id="<?= $product['id'] ?>">
            <i class="fas fa-cart-plus me-2"></i>Add to Cart
          </button>
          <button class="btn btn-outline-danger btn-lg btn-wishlist <?= $isWish ? 'wishlisted' : '' ?>" data-id="<?= $product['id'] ?>">
            <i class="<?= $isWish ? 'fas' : 'far' ?> fa-heart"></i>
          </button>
        </div>
        <?php else: ?>
        <button class="btn btn-secondary btn-lg mb-4" disabled>Out of Stock</button>
        <?php endif; ?>

        <!-- Meta -->
        <div class="border-top pt-3">
          <?php if($product['sku']): ?><p class="mb-1 small"><strong>SKU:</strong> <?= sanitize($product['sku']) ?></p><?php endif; ?>
          <?php if($product['brand']): ?><p class="mb-1 small"><strong>Brand:</strong> <?= sanitize($product['brand']) ?></p><?php endif; ?>
          <p class="mb-1 small"><strong>Category:</strong> <?= sanitize($product['category_name']) ?></p>
        </div>
      </div>
    </div>

    <!-- TABS -->
    <div class="mt-5">
      <ul class="nav nav-tabs tab-reviews" id="productTabs">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#description">Description</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#reviews">Reviews (<?= count($reviews) ?>)</a></li>
      </ul>
      <div class="tab-content p-4 border border-top-0 rounded-bottom">
        <div class="tab-pane active" id="description">
          <?php if($product['description']): ?>
            <div><?= nl2br(sanitize($product['description'])) ?></div>
          <?php else: ?>
            <p class="text-muted">No description available.</p>
          <?php endif; ?>
        </div>
        <div class="tab-pane" id="reviews">
          <?php if($reviews): ?>
            <?php foreach($reviews as $r): ?>
            <div class="review-card">
              <div class="d-flex justify-content-between">
                <div>
                  <strong><?= sanitize($r['user_name']) ?></strong>
                  <span class="stars ms-2" style="color:#FFB800">
                    <?php for($i=1;$i<=5;$i++) echo '<i class="fa' . ($i<=$r['rating']?'s':'r') . ' fa-star"></i>'; ?>
                  </span>
                </div>
                <small class="text-muted"><?= timeAgo($r['created_at']) ?></small>
              </div>
              <?php if($r['title']): ?><p class="fw-bold mt-2 mb-1"><?= sanitize($r['title']) ?></p><?php endif; ?>
              <p class="mb-0 text-muted"><?= sanitize($r['comment']) ?></p>
            </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="text-muted">No reviews yet. Be the first to review!</p>
          <?php endif; ?>

          <!-- Review Form -->
          <?php if(isLoggedIn()): ?>
          <div class="mt-4">
            <h6 class="fw-bold">Write a Review</h6>
            <form method="POST">
              <div class="mb-3">
                <label class="fw-bold">Rating</label>
                <div>
                  <?php for($i=1;$i<=5;$i++): ?>
                    <i class="far fa-star star-rate fs-5 me-1" data-value="<?= $i ?>" style="color:#D1D5DB;cursor:pointer"></i>
                  <?php endfor; ?>
                  <input type="hidden" name="rating" id="ratingInput" required>
                </div>
              </div>
              <div class="mb-3">
                <input type="text" name="review_title" class="form-control" placeholder="Review title (optional)">
              </div>
              <div class="mb-3">
                <textarea name="comment" class="form-control" rows="4" placeholder="Share your experience..." required></textarea>
              </div>
              <button type="submit" name="submit_review" class="btn btn-primary">Submit Review</button>
            </form>
          </div>
          <?php else: ?>
          <p><a href="login.php">Login</a> to write a review.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- RELATED -->
    <?php if($relatedProducts): ?>
    <div class="mt-5">
      <h4 class="fw-bold mb-4">Related Products</h4>
      <div class="row g-3">
        <?php foreach(array_slice($relatedProducts, 0, 4) as $p): ?>
        <div class="col-6 col-md-3">
          <?php include '../includes/product-card.php'; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
