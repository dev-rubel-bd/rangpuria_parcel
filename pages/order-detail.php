<?php
// pages/order-detail.php
require_once '../includes/functions.php';
requireLogin();

$order_id = (int)($_GET['id'] ?? 0);
$db = getDB();
$stmt = $db->prepare('SELECT * FROM orders WHERE id=:id AND user_id=:u');
$stmt->execute([':id' => $order_id, ':u' => $_SESSION['user_id']]);
$order = $stmt->fetch();
if (!$order) { header('Location: orders.php'); exit; }

$items = getOrderItems($order_id);
$pageTitle = 'Order #' . $order['order_number'] . ' — Rangpuria Parcel';
require_once '../includes/header.php';
?>

<div class="page-breadcrumb">
  <div class="container">
    <nav><ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="orders.php">My Orders</a></li>
      <li class="breadcrumb-item active"><?= sanitize($order['order_number']) ?></li>
    </ol></nav>
  </div>
</div>

<section class="section py-5">
  <div class="container" style="max-width:800px">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="fw-bold mb-0">Order: <span class="text-primary"><?= sanitize($order['order_number']) ?></span></h4>
      <span class="order-status-badge status-<?= $order['order_status'] ?> fs-6"><?= ucfirst($order['order_status']) ?></span>
    </div>

    <!-- Order Progress -->
    <div class="card border-0 shadow-soft rounded-lg p-4 mb-4">
      <?php
      $steps = ['pending','confirmed','processing','shipped','delivered'];
      $currentStep = array_search($order['order_status'], $steps);
      if ($order['order_status'] === 'cancelled') $currentStep = -1;
      ?>
      <div class="d-flex justify-content-between position-relative">
        <div style="position:absolute;top:20px;left:10%;right:10%;height:3px;background:var(--border);z-index:0">
          <div style="height:100%;background:var(--primary);width:<?= $currentStep < 0 ? 0 : ($currentStep / (count($steps)-1) * 100) ?>%"></div>
        </div>
        <?php foreach($steps as $i => $step): ?>
        <div class="text-center" style="z-index:1;flex:1">
          <div style="width:40px;height:40px;border-radius:50%;border:3px solid <?= $i <= $currentStep ? 'var(--primary)' : 'var(--border)' ?>;background:<?= $i <= $currentStep ? 'var(--primary)' : '#fff' ?>;color:<?= $i <= $currentStep ? '#fff' : 'var(--muted)' ?>;display:flex;align-items:center;justify-content:center;margin:0 auto 8px;font-size:.9rem">
            <i class="fas fa-<?= ['clock','check','cog','truck','home'][$i] ?>"></i>
          </div>
          <small class="text-<?= $i <= $currentStep ? 'primary' : 'muted' ?> fw-<?= $i === $currentStep ? 'bold' : 'normal' ?>"><?= ucfirst($step) ?></small>
        </div>
        <?php endforeach; ?>
      </div>
      <?php if($order['order_status'] === 'cancelled'): ?>
      <div class="alert alert-danger mt-3 mb-0 text-center"><i class="fas fa-times-circle me-2"></i>This order has been cancelled.</div>
      <?php endif; ?>
    </div>

    <!-- Items -->
    <div class="card border-0 shadow-soft rounded-lg p-4 mb-4">
      <h6 class="fw-bold mb-3">Order Items</h6>
      <?php foreach($items as $item): ?>
      <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
        <div class="d-flex align-items-center gap-3">
          <img src="<?= productImage($item['product_image']) ?>" style="width:60px;height:60px;object-fit:cover;border-radius:8px" alt="" onerror="this.style.display='none'">
          <div>
            <div class="fw-semibold"><?= sanitize($item['product_name']) ?></div>
            <small class="text-muted">Qty: <?= $item['quantity'] ?> × <?= formatPrice($item['price']) ?></small>
          </div>
        </div>
        <div class="fw-bold"><?= formatPrice($item['total']) ?></div>
      </div>
      <?php endforeach; ?>
      <div class="d-flex justify-content-between text-muted"><span>Subtotal</span><span><?= formatPrice($order['subtotal']) ?></span></div>
      <?php if($order['discount'] > 0): ?>
      <div class="d-flex justify-content-between text-success"><span>Discount</span><span>- <?= formatPrice($order['discount']) ?></span></div>
      <?php endif; ?>
      <div class="d-flex justify-content-between text-muted"><span>Shipping</span><span><?= $order['shipping'] > 0 ? formatPrice($order['shipping']) : 'FREE' ?></span></div>
      <hr>
      <div class="d-flex justify-content-between fw-bold fs-5"><span>Total</span><span class="text-primary"><?= formatPrice($order['total']) ?></span></div>
    </div>

    <!-- Delivery & Payment Info -->
    <div class="row g-3">
      <div class="col-md-6">
        <div class="card border-0 shadow-soft rounded-lg p-4">
          <h6 class="fw-bold mb-3">Delivery Address</h6>
          <p class="mb-0">
            <strong><?= sanitize($order['full_name']) ?></strong><br>
            <i class="fas fa-phone text-primary me-1"></i><?= sanitize($order['phone']) ?><br>
            <i class="fas fa-map-marker-alt text-primary me-1"></i><?= sanitize($order['address']) ?>, <?= sanitize($order['city']) ?>, <?= sanitize($order['district']) ?>
          </p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card border-0 shadow-soft rounded-lg p-4">
          <h6 class="fw-bold mb-3">Payment Info</h6>
          <p class="mb-1"><strong>Method:</strong> <?= strtoupper($order['payment_method']) ?></p>
          <p class="mb-1"><strong>Status:</strong>
            <span class="badge bg-<?= $order['payment_status'] === 'paid' ? 'success' : ($order['payment_status'] === 'failed' ? 'danger' : 'warning text-dark') ?>">
              <?= ucfirst($order['payment_status']) ?>
            </span>
          </p>
          <p class="mb-0"><strong>Date:</strong> <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></p>
        </div>
      </div>
    </div>

    <div class="mt-4 d-flex gap-2">
      <a href="orders.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back to Orders</a>
      <a href="<?= SITE_URL ?>" class="btn btn-primary"><i class="fas fa-shopping-bag me-1"></i>Continue Shopping</a>
    </div>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
