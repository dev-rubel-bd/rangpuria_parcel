<?php
// includes/header.php
require_once __DIR__ . '/../includes/functions.php';
startSession();
$cartCount = getCartCount();
$categories = getCategories();
$currentUser = null;
if (isLoggedIn()) {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM users WHERE id=:id');
    $stmt->execute([':id' => $_SESSION['user_id']]);
    $currentUser = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Rangpuria Parcel - Your trusted online shopping destination in Bangladesh">
<title><?= $pageTitle ?? SITE_NAME ?></title>
<link rel="icon" href="<?= SITE_URL ?>/assets/images/favicon.png">
<!-- Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@400;500;600;700;800&family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<!-- Swiper -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
<!-- Custom CSS -->
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6 text-center text-md-start">
        <small><i class="fas fa-phone-alt me-1"></i> <?= SITE_PHONE ?> &nbsp;|&nbsp; <i class="fas fa-envelope me-1"></i> <?= SITE_EMAIL ?></small>
      </div>
      <div class="col-md-6 text-center text-md-end">
        <small>
          Free shipping on orders over <?= formatPrice(FREE_SHIPPING_MIN) ?> &nbsp;|&nbsp;
          <?php if(isLoggedIn()): ?>
            <a href="<?= SITE_URL ?>/pages/dashboard.php"><i class="fas fa-user-circle me-1"></i><?= sanitize($currentUser['name']) ?></a>
            &nbsp;|&nbsp; <a href="<?= SITE_URL ?>/pages/logout.php">Logout</a>
          <?php else: ?>
            <a href="<?= SITE_URL ?>/pages/login.php">Login</a> / <a href="<?= SITE_URL ?>/pages/register.php">Register</a>
          <?php endif; ?>
        </small>
      </div>
    </div>
  </div>
</div>

<!-- MAIN NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top main-nav">
  <div class="container">
    <a class="navbar-brand" href="<?= SITE_URL ?>">
      <span class="brand-logo">🎁 Rangpuria<span class="text-accent">Parcel</span></span>
    </a>

    <!-- Search Bar -->
    <form class="search-form d-none d-lg-flex" action="<?= SITE_URL ?>/pages/shop.php" method="GET">
      <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Search products..." value="<?= sanitize($_GET['q'] ?? '') ?>">
        <button class="btn btn-accent" type="submit"><i class="fas fa-search"></i></button>
      </div>
    </form>

    <div class="d-flex align-items-center gap-2 ms-auto me-2">
      <a href="<?= SITE_URL ?>/pages/wishlist.php" class="nav-icon-btn" title="Wishlist">
        <i class="fas fa-heart"></i>
      </a>
      <a href="<?= SITE_URL ?>/pages/cart.php" class="nav-icon-btn cart-btn" title="Cart">
        <i class="fas fa-shopping-cart"></i>
        <?php if($cartCount > 0): ?>
          <span class="cart-badge"><?= $cartCount ?></span>
        <?php endif; ?>
      </a>
      <button class="navbar-toggler border-0 ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>">Home</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Shop</a>
          <ul class="dropdown-menu mega-menu">
            <li><a class="dropdown-item" href="<?= SITE_URL ?>/pages/shop.php">All Products</a></li>
            <li><hr class="dropdown-divider"></li>
            <?php foreach($categories as $cat): ?>
              <li><a class="dropdown-item" href="<?= SITE_URL ?>/pages/shop.php?category=<?= $cat['slug'] ?>">
                <i class="fas <?= $cat['icon'] ?> me-2 text-accent"></i><?= sanitize($cat['name']) ?>
              </a></li>
            <?php endforeach; ?>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/pages/shop.php?featured=1">Deals</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/pages/contact.php">Contact</a></li>
        <?php if(isLoggedIn()): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <img src="<?= SITE_URL ?>/uploads/products/<?= $currentUser['profile_image'] ?>" class="rounded-circle" width="28" height="28" alt="">
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= SITE_URL ?>/pages/dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
              <li><a class="dropdown-item" href="<?= SITE_URL ?>/pages/orders.php"><i class="fas fa-box me-2"></i>My Orders</a></li>
              <li><a class="dropdown-item" href="<?= SITE_URL ?>/pages/wishlist.php"><i class="fas fa-heart me-2"></i>Wishlist</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>/pages/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link btn-nav-login" href="<?= SITE_URL ?>/pages/login.php">Login</a></li>
        <?php endif; ?>
      </ul>
      <!-- Mobile search -->
      <form class="d-lg-none mt-3" action="<?= SITE_URL ?>/pages/shop.php" method="GET">
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="Search products...">
          <button class="btn btn-accent" type="submit"><i class="fas fa-search"></i></button>
        </div>
      </form>
    </div>
  </div>
</nav>
