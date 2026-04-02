<?php
// pages/orders.php
require_once '../includes/functions.php';
requireLogin();
$orders = getUserOrders($_SESSION['user_id']);
$pageTitle = 'My Orders — Rangpuria Parcel';
require_once '../includes/header.php';
?>

<div class="page-breadcrumb">
  <div class="container">
    <nav><ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
      <li class="breadcrumb-item active">My Orders</li>
    </ol></nav>
  </div>
</div>

<section class="section py-5">
  <div class="container">
    <h3 class="fw-bold mb-4">📦 My Orders</h3>
    <?php if($orders): ?>
    <?php foreach($orders as $o): ?>
    <div class="card border-0 shadow-soft rounded-lg mb-3">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-md-3">
            <div class="text-muted small">Order Number</div>
            <div class="fw-bold text-primary"><?= sanitize($o['order_number']) ?></div>
          </div>
          <div class="col-md-2">
            <div class="text-muted small">Date</div>
            <div><?= date('d M Y', strtotime($o['created_at'])) ?></div>
          </div>
          <div class="col-md-2">
            <div class="text-muted small">Total</div>
            <div class="fw-bold"><?= formatPrice($o['total']) ?></div>
          </div>
          <div class="col-md-2">
            <div class="text-muted small">Payment</div>
            <div><?= strtoupper($o['payment_method']) ?></div>
          </div>
          <div class="col-md-2">
            <span class="order-status-badge status-<?= $o['order_status'] ?>"><?= ucfirst($o['order_status']) ?></span>
          </div>
          <div class="col-md-1 text-end">
            <a href="order-detail.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-primary">Details</a>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php else: ?>
    <div class="empty-state">
      <i class="fas fa-box"></i>
      <h5>No orders yet</h5>
      <p class="text-muted">Start shopping to place your first order</p>
      <a href="shop.php" class="btn btn-primary">Shop Now</a>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
