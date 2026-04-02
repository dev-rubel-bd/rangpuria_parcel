<?php
// admin/includes/admin-header.php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$db = getDB();
// Live counts for sidebar badges
$pendingOrders = $db->query('SELECT COUNT(*) FROM orders WHERE order_status="pending"')->fetchColumn();
$pendingReviews = $db->query('SELECT COUNT(*) FROM reviews WHERE is_approved=0')->fetchColumn();
$unreadMessages = $db->query('SELECT COUNT(*) FROM contact_messages WHERE is_read=0')->fetchColumn();

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'Admin Panel' ?> — Rangpuria Parcel</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
<style>
body { font-family:'Hind Siliguri',sans-serif; }
</style>
</head>
<body>

<!-- ADMIN SIDEBAR -->
<div class="admin-sidebar">
  <div class="admin-brand">
    <h5>🎁 RP Admin</h5>
    <small style="color:#64748B;font-size:0.75rem"><?= sanitize($_SESSION['admin_name']) ?></small>
  </div>

  <div class="admin-nav">
    <div class="admin-nav-section">Main</div>
    <a href="index.php" class="<?= $currentPage==='index.php'?'active':'' ?>">
      <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>

    <div class="admin-nav-section">Catalogue</div>
    <a href="products.php" class="<?= $currentPage==='products.php'?'active':'' ?>">
      <i class="fas fa-box-open"></i> Products
    </a>
    <a href="categories.php" class="<?= $currentPage==='categories.php'?'active':'' ?>">
      <i class="fas fa-tags"></i> Categories
    </a>

    <div class="admin-nav-section">Sales</div>
    <a href="orders.php" class="<?= $currentPage==='orders.php'?'active':'' ?>">
      <i class="fas fa-shopping-bag"></i> Orders
      <?php if($pendingOrders): ?>
        <span class="badge bg-danger ms-auto"><?= $pendingOrders ?></span>
      <?php endif; ?>
    </a>
    <a href="payments.php" class="<?= $currentPage==='payments.php'?'active':'' ?>">
      <i class="fas fa-credit-card"></i> Payments
    </a>
    <a href="coupons.php" class="<?= $currentPage==='coupons.php'?'active':'' ?>">
      <i class="fas fa-ticket-alt"></i> Coupons
    </a>

    <div class="admin-nav-section">Community</div>
    <a href="users.php" class="<?= $currentPage==='users.php'?'active':'' ?>">
      <i class="fas fa-users"></i> Users
    </a>
    <a href="reviews.php" class="<?= $currentPage==='reviews.php'?'active':'' ?>">
      <i class="fas fa-star"></i> Reviews
      <?php if($pendingReviews): ?>
        <span class="badge bg-warning ms-auto"><?= $pendingReviews ?></span>
      <?php endif; ?>
    </a>
    <a href="messages.php" class="<?= $currentPage==='messages.php'?'active':'' ?>">
      <i class="fas fa-envelope"></i> Messages
      <?php if($unreadMessages): ?>
        <span class="badge bg-info ms-auto"><?= $unreadMessages ?></span>
      <?php endif; ?>
    </a>

    <div class="admin-nav-section">Account</div>
    <a href="<?= SITE_URL ?>" target="_blank">
      <i class="fas fa-external-link-alt"></i> View Store
    </a>
    <a href="logout.php" style="color:#F87171">
      <i class="fas fa-sign-out-alt"></i> Logout
    </a>
  </div>
</div>

<!-- ADMIN MAIN CONTENT WRAPPER -->
<div class="admin-main">
  <div class="admin-topbar d-flex justify-content-between align-items-center">
    <h6 class="mb-0 fw-bold"><?= $pageTitle ?? 'Dashboard' ?></h6>
    <div class="d-flex align-items-center gap-3">
      <span class="text-muted small"><i class="fas fa-calendar me-1"></i><?= date('d M Y') ?></span>
      <span class="badge bg-success">Online</span>
    </div>
  </div>
  <div class="admin-content">
