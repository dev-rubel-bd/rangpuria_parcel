<?php
// pages/checkout.php
require_once '../includes/functions.php';
requireLogin();

$cartItems = getCartItems();
if (!$cartItems) { header('Location: cart.php'); exit; }

$couponCode = sanitize($_GET['coupon'] ?? '');
$couponDiscount = (float)($_GET['discount'] ?? 0);

$subtotal = getCartTotal();
$shipping = $subtotal >= FREE_SHIPPING_MIN ? 0 : SHIPPING_COST;
$total = $subtotal + $shipping - $couponDiscount;

// Get user info
$db = getDB();
$stmt = $db->prepare('SELECT * FROM users WHERE id=:id');
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $district = sanitize($_POST['district']);
    $zip = sanitize($_POST['zip']);
    $payment_method = sanitize($_POST['payment_method']);
    $bkash_number = sanitize($_POST['bkash_number'] ?? '');
    $notes = sanitize($_POST['notes'] ?? '');
    $coupon_used = sanitize($_POST['coupon_code'] ?? '');
    $discount_used = (float)$_POST['discount_amount'];

    $orderNumber = generateOrderNumber();
    $finalTotal = $subtotal + $shipping - $discount_used;

    // Insert order
    $stmt = $db->prepare('INSERT INTO orders (user_id,order_number,full_name,phone,email,address,city,district,zip,subtotal,discount,shipping,total,coupon_code,payment_method,notes) VALUES (:uid,:on,:fn,:ph,:em,:ad,:ci,:di,:zi,:sub,:dis,:sh,:tot,:cc,:pm,:no)');
    $stmt->execute([
        ':uid' => $_SESSION['user_id'],':on' => $orderNumber,
        ':fn' => $full_name,':ph' => $phone,':em' => $email,
        ':ad' => $address,':ci' => $city,':di' => $district,':zi' => $zip,
        ':sub' => $subtotal,':dis' => $discount_used,':sh' => $shipping,':tot' => $finalTotal,
        ':cc' => $coupon_used,':pm' => $payment_method,':no' => $notes
    ]);
    $orderId = $db->lastInsertId();

    // Insert order items & reduce stock
    foreach ($cartItems as $item) {
        $db->prepare('INSERT INTO order_items (order_id,product_id,product_name,product_image,quantity,price,total) VALUES (:o,:p,:n,:i,:q,:pr,:t)')
           ->execute([':o'=>$orderId,':p'=>$item['product_id'],':n'=>$item['name'],':i'=>$item['image'],':q'=>$item['quantity'],':pr'=>$item['price'],':t'=>$item['price']*$item['quantity']]);
        $db->prepare('UPDATE products SET stock=stock-:q WHERE id=:id')
           ->execute([':q'=>$item['quantity'],':id'=>$item['product_id']]);
    }

    // Payment record
    $db->prepare('INSERT INTO payments (order_id,method,bkash_number,amount,status) VALUES (:o,:m,:b,:a,:s)')
       ->execute([':o'=>$orderId,':m'=>$payment_method,':b'=>$bkash_number,':a'=>$finalTotal,':s'=>$payment_method==='bkash'?'paid':'pending']);

    // Update coupon usage
    if ($coupon_used) {
        $db->prepare('UPDATE coupons SET used_count=used_count+1 WHERE code=:c')->execute([':c' => $coupon_used]);
    }

    clearCart();
    header('Location: order-confirm.php?order=' . urlencode($orderNumber));
    exit;
}

$pageTitle = 'Checkout — Rangpuria Parcel';
require_once '../includes/header.php';
?>

<div class="page-breadcrumb">
  <div class="container">
    <nav><ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="cart.php">Cart</a></li>
      <li class="breadcrumb-item active">Checkout</li>
    </ol></nav>
  </div>
</div>

<section class="section py-5">
  <div class="container">
    <h3 class="fw-bold mb-4">🔒 Secure Checkout</h3>
    <form method="POST" class="needs-validation" novalidate>
      <input type="hidden" name="coupon_code" value="<?= $couponCode ?>">
      <input type="hidden" name="discount_amount" value="<?= $couponDiscount ?>">
      <div class="row g-4">
        <!-- Billing -->
        <div class="col-lg-7">
          <div class="checkout-card">
            <h5 class="fw-bold mb-4"><i class="fas fa-map-marker-alt text-primary me-2"></i>Delivery Information</h5>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Full Name *</label>
                <input type="text" name="full_name" class="form-control" value="<?= sanitize($user['name']) ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Phone *</label>
                <input type="tel" name="phone" class="form-control" value="<?= sanitize($user['phone'] ?? '') ?>" required>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="<?= sanitize($user['email']) ?>">
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold">Full Address *</label>
                <input type="text" name="address" class="form-control" value="<?= sanitize($user['address'] ?? '') ?>" required placeholder="House/Flat no, Road, Area">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold">City *</label>
                <input type="text" name="city" class="form-control" value="<?= sanitize($user['city'] ?? 'Rangpur') ?>" required>
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold">District *</label>
                <select name="district" class="form-select" required>
                  <option value="">Select District</option>
                  <?php
                  $districts = ['Dhaka','Chittagong','Rangpur','Rajshahi','Sylhet','Barisal','Khulna','Mymensingh',
                    'Gazipur','Comilla','Narsingdi','Narayanganj','Jessore','Bogra','Dinajpur','Tangail'];
                  foreach($districts as $d) echo "<option value=\"$d\" " . ($d==='Rangpur'?'selected':'') . ">$d</option>";
                  ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold">ZIP Code</label>
                <input type="text" name="zip" class="form-control" placeholder="5400">
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold">Order Notes (Optional)</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Any special instructions..."></textarea>
              </div>
            </div>
          </div>

          <!-- Payment -->
          <div class="checkout-card mt-4">
            <h5 class="fw-bold mb-4"><i class="fas fa-credit-card text-primary me-2"></i>Payment Method</h5>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="payment-option active">
                  <input type="radio" name="payment_method" value="cod" checked>
                  <div class="d-flex align-items-center gap-3">
                    <div style="font-size:2rem">💵</div>
                    <div>
                      <div class="fw-bold">Cash on Delivery</div>
                      <small class="text-muted">Pay when you receive</small>
                    </div>
                  </div>
                </label>
              </div>
              <div class="col-md-6">
                <label class="payment-option">
                  <input type="radio" name="payment_method" value="bkash">
                  <div class="d-flex align-items-center gap-3">
                    <div style="background:#E2136E;color:#fff;padding:8px 12px;border-radius:8px;font-weight:800;font-size:0.9rem">bKash</div>
                    <div>
                      <div class="fw-bold">bKash Payment</div>
                      <small class="text-muted">Mobile banking</small>
                    </div>
                  </div>
                </label>
              </div>
            </div>

            <div id="bkashSection" style="display:none" class="mt-3 p-3 rounded" style="background:#FFF0F7;border:1px solid #E2136E">
              <div class="alert" style="background:#FFF0F7;border:1px solid #E2136E;border-radius:8px">
                <h6 class="fw-bold" style="color:#E2136E"><i class="fas fa-mobile-alt me-2"></i>bKash Payment Instructions</h6>
                <ol class="mb-2 small">
                  <li>Send <strong><?= formatPrice($total) ?></strong> to <strong><?= BKASH_MERCHANT ?></strong></li>
                  <li>Use "Send Money" option</li>
                  <li>Enter your Transaction ID below</li>
                </ol>
              </div>
              <label class="form-label fw-semibold">bKash Number Used</label>
              <input type="text" name="bkash_number" id="bkashNumber" class="form-control" placeholder="01XXXXXXXXX">
            </div>
          </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-5">
          <div class="order-summary-card sticky-top" style="top:80px">
            <h5>Order Summary</h5>
            <?php foreach($cartItems as $item): ?>
            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
              <div class="d-flex align-items-center gap-2">
                <img src="<?= productImage($item['image']) ?>" style="width:45px;height:45px;object-fit:cover;border-radius:8px" alt="" onerror="this.style.display='none'">
                <div>
                  <div class="small fw-semibold" style="max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= sanitize($item['name']) ?></div>
                  <div class="text-muted small">×<?= $item['quantity'] ?></div>
                </div>
              </div>
              <span class="fw-bold"><?= formatPrice($item['price'] * $item['quantity']) ?></span>
            </div>
            <?php endforeach; ?>
            <div class="summary-row mt-3"><span>Subtotal</span><span><?= formatPrice($subtotal) ?></span></div>
            <?php if($couponDiscount > 0): ?>
            <div class="summary-row text-success"><span>Coupon Discount</span><span>- <?= formatPrice($couponDiscount) ?></span></div>
            <?php endif; ?>
            <div class="summary-row"><span>Shipping</span><span><?= $shipping > 0 ? formatPrice($shipping) : '<span class="text-success">FREE</span>' ?></span></div>
            <hr>
            <div class="summary-row summary-total">
              <span>Total</span>
              <span class="text-primary"><?= formatPrice($total) ?></span>
            </div>
            <button type="submit" class="btn btn-primary w-100 btn-lg mt-3">
              <i class="fas fa-check-circle me-2"></i>Place Order
            </button>
            <p class="text-center text-muted small mt-2"><i class="fas fa-lock me-1"></i>Secure & Encrypted Order</p>
          </div>
        </div>
      </div>
    </form>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
