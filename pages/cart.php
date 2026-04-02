<?php
// pages/cart.php
require_once '../includes/functions.php';
$pageTitle = 'Shopping Cart — Rangpuria Parcel';
$cartItems = getCartItems();
$subtotal = getCartTotal();
$shipping = $subtotal >= FREE_SHIPPING_MIN ? 0 : SHIPPING_COST;
$total = $subtotal + $shipping;
require_once '../includes/header.php';
?>

<div class="page-breadcrumb">
  <div class="container">
    <nav><ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
      <li class="breadcrumb-item active">Shopping Cart</li>
    </ol></nav>
  </div>
</div>

<section class="section py-5">
  <div class="container">
    <?php showFlash(); ?>
    <h3 class="fw-bold mb-4">🛒 Shopping Cart <?php if($cartItems): ?><span class="text-muted fs-5">(<?= count($cartItems) ?> items)</span><?php endif; ?></h3>

    <?php if($cartItems): ?>
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="table-responsive">
          <table class="table cart-table align-middle">
            <thead>
              <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($cartItems as $item): ?>
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-3">
                    <img src="<?= productImage($item['image']) ?>" class="cart-item-img" alt="<?= sanitize($item['name']) ?>" onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.jpg'">
                    <div>
                      <a href="product.php?slug=<?php
                        $prod = getProductById($item['product_id']);
                        echo urlencode($prod['slug'] ?? '');
                      ?>" class="fw-bold text-dark"><?= sanitize($item['name']) ?></a>
                      <div class="text-muted small"><?= formatPrice($item['price']) ?> each</div>
                    </div>
                  </div>
                </td>
                <td><?= formatPrice($item['price']) ?></td>
                <td>
                  <input type="number" class="form-control qty-input cart-qty"
                         value="<?= $item['quantity'] ?>"
                         min="1" max="<?= $item['stock'] ?>"
                         data-id="<?= $item['id'] ?>">
                </td>
                <td class="fw-bold"><?= formatPrice($item['price'] * $item['quantity']) ?></td>
                <td>
                  <button class="btn btn-sm btn-outline-danger btn-remove-cart" data-id="<?= $item['id'] ?>">
                    <i class="fas fa-trash"></i>
                  </button>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="d-flex justify-content-between">
          <a href="shop.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Continue Shopping</a>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="order-summary-card">
          <h5>Order Summary</h5>
          <div class="summary-row"><span>Subtotal</span><span><?= formatPrice($subtotal) ?></span></div>
          <div class="summary-row" id="discountRow" style="display:none;color:green">
            <span>Discount</span><span id="discountAmount"></span>
          </div>
          <div class="summary-row"><span>Shipping</span><span><?= $shipping > 0 ? formatPrice($shipping) : '<span class="text-success">FREE</span>' ?></span></div>
          <?php if($shipping > 0): ?>
          <div class="mb-2"><small class="text-muted">Add <?= formatPrice(FREE_SHIPPING_MIN - $subtotal) ?> more for free shipping</small></div>
          <?php endif; ?>
          <hr>
          <div class="summary-row summary-total">
            <span>Total</span>
            <span id="finalTotal" data-total="<?= $total ?>"><?= formatPrice($total) ?></span>
          </div>
          <input type="hidden" id="cartTotal" data-total="<?= $total ?>">

          <!-- Coupon -->
          <div class="mt-3 mb-3">
            <div class="input-group">
              <input type="text" id="couponCode" class="form-control" placeholder="Coupon code">
              <button id="applyCoupon" class="btn btn-outline-primary">Apply</button>
            </div>
          </div>
          <input type="hidden" id="hiddenCoupon" value="">
          <input type="hidden" id="hiddenDiscount" value="0">

          <a href="checkout.php?coupon=<?= '' ?>" class="btn btn-primary w-100 btn-lg" id="checkoutBtn">
            <i class="fas fa-lock me-2"></i>Proceed to Checkout
          </a>
        </div>
      </div>
    </div>

    <script>
    document.getElementById('applyCoupon').addEventListener('click', function() {
      const code = document.getElementById('couponCode').value;
      const discount = document.getElementById('hiddenDiscount').value;
      const btn = document.getElementById('checkoutBtn');
      btn.href = 'checkout.php?coupon=' + encodeURIComponent(code) + '&discount=' + discount;
    });
    </script>

    <?php else: ?>
    <div class="empty-state">
      <i class="fas fa-shopping-cart"></i>
      <h5>Your cart is empty</h5>
      <p class="text-muted">Add some products to get started!</p>
      <a href="shop.php" class="btn btn-primary btn-lg">Start Shopping</a>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
