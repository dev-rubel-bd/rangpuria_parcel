<?php
// pages/order-confirm.php
require_once '../includes/functions.php';
requireLogin();

$orderNumber = sanitize($_GET['order'] ?? '');
$db = getDB();
$stmt = $db->prepare('SELECT * FROM orders WHERE order_number=:n AND user_id=:u');
$stmt->execute([':n' => $orderNumber, ':u' => $_SESSION['user_id']]);
$order = $stmt->fetch();
if (!$order) { header('Location: ' . SITE_URL); exit; }

$items = getOrderItems($order['id']);
$pageTitle = 'Order Confirmed — Rangpuria Parcel';
require_once '../includes/header.php';
?>

<section class="section py-5">
  <div class="container" style="max-width:700px">
    <div class="text-center mb-5">
      <div style="font-size:5rem;line-height:1">🎉</div>
      <h2 class="fw-bold text-success mt-3">Order Confirmed!</h2>
      <p class="text-muted">Thank you, your order has been placed successfully.</p>
    </div>

    <div class="card border-0 shadow-soft rounded-lg p-4 mb-4">
      <div class="row text-center g-3">
        <div class="col-md-4">
          <div class="text-muted small">Order Number</div>
          <div class="fw-bold text-primary fs-5"><?= sanitize($order['order_number']) ?></div>
        </div>
        <div class="col-md-4">
          <div class="text-muted small">Payment Method</div>
          <div class="fw-bold"><?= strtoupper($order['payment_method']) ?></div>
        </div>
        <div class="col-md-4">
          <div class="text-muted small">Order Status</div>
          <span class="order-status-badge status-<?= $order['order_status'] ?>"><?= ucfirst($order['order_status']) ?></span>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-soft rounded-lg p-4 mb-4">
      <h6 class="fw-bold mb-3">Order Items</h6>
      <?php foreach($items as $item): ?>
      <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
        <div class="d-flex align-items-center gap-3">
          <img src="<?= productImage($item['product_image']) ?>" style="width:55px;height:55px;object-fit:cover;border-radius:8px" alt="" onerror="this.style.display='none'">
          <div>
            <div class="fw-semibold"><?= sanitize($item['product_name']) ?></div>
            <small class="text-muted">Qty: <?= $item['quantity'] ?> × <?= formatPrice($item['price']) ?></small>
          </div>
        </div>
        <div class="fw-bold"><?= formatPrice($item['total']) ?></div>
      </div>
      <?php endforeach; ?>
      <div class="d-flex justify-content-between fw-bold fs-5 mt-2">
        <span>Total Paid</span>
        <span class="text-primary"><?= formatPrice($order['total']) ?></span>
      </div>
    </div>

    <div class="card border-0 shadow-soft rounded-lg p-4 mb-4">
      <h6 class="fw-bold mb-3">Delivery Address</h6>
      <p class="mb-0">
        <strong><?= sanitize($order['full_name']) ?></strong><br>
        <?= sanitize($order['phone']) ?><br>
        <?= sanitize($order['address']) ?>, <?= sanitize($order['city']) ?>, <?= sanitize($order['district']) ?>
      </p>
    </div>

    <?php if($order['payment_method'] === 'cod'): ?>
    <div class="alert alert-warning">
      <i class="fas fa-info-circle me-2"></i>
      <strong>Cash on Delivery:</strong> Please keep <?= formatPrice($order['total']) ?> ready when your order arrives.
    </div>
    <?php else: ?>
    <div class="alert alert-success">
      <i class="fas fa-check-circle me-2"></i>
      <strong>bKash Payment Received.</strong> Your order will be processed shortly.
    </div>
    <?php endif; ?>

    <div class="d-flex gap-3 justify-content-center mt-4">
      <a href="orders.php" class="btn btn-outline-primary btn-lg"><i class="fas fa-box me-2"></i>Track Orders</a>
      <a href="<?= SITE_URL ?>" class="btn btn-primary btn-lg"><i class="fas fa-home me-2"></i>Continue Shopping</a>
    </div>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
