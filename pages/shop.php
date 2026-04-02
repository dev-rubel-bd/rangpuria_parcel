<?php
// pages/shop.php
require_once '../includes/functions.php';

$pageTitle = 'Shop — Rangpuria Parcel';
$perPage = 12;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;
$search = sanitize($_GET['q'] ?? '');
$catSlug = sanitize($_GET['category'] ?? '');
$sort = sanitize($_GET['sort'] ?? 'newest');
$featured = isset($_GET['featured']);
$minPrice = (float)($_GET['min_price'] ?? 0);
$maxPrice = (float)($_GET['max_price'] ?? 99999);

$currentCat = $catSlug ? getCategoryBySlug($catSlug) : null;
$category_id = $currentCat['id'] ?? null;

$products = getProducts($perPage, $offset, $category_id, $search, $sort, $featured);
$total = countProducts($category_id, $search);
$allCategories = getCategories();

$baseUrl = '?q=' . urlencode($search) . '&category=' . urlencode($catSlug) . '&sort=' . urlencode($sort);

require_once '../includes/header.php';
?>

<!-- BREADCRUMB -->
<div class="page-breadcrumb">
  <div class="container">
    <nav><ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
      <li class="breadcrumb-item active"><?= $currentCat ? sanitize($currentCat['name']) : 'Shop' ?></li>
    </ol></nav>
  </div>
</div>

<section class="section py-4">
  <div class="container">
    <div class="row g-4">

      <!-- SIDEBAR -->
      <div class="col-lg-3">
        <div class="card border-0 shadow-soft rounded-lg p-3 mb-3">
          <h6 class="fw-bold mb-3">Categories</h6>
          <ul class="list-unstyled">
            <li class="mb-1">
              <a href="shop.php" class="d-flex justify-content-between align-items-center text-decoration-none py-1 px-2 rounded <?= !$catSlug ? 'bg-primary text-white' : 'text-dark' ?>">
                <span>All Products</span>
                <span class="badge bg-secondary"><?= countProducts() ?></span>
              </a>
            </li>
            <?php foreach($allCategories as $cat): ?>
            <li class="mb-1">
              <a href="shop.php?category=<?= $cat['slug'] ?>" class="d-flex justify-content-between align-items-center text-decoration-none py-1 px-2 rounded <?= $catSlug === $cat['slug'] ? 'bg-primary text-white' : 'text-dark' ?>">
                <span><i class="fas <?= $cat['icon'] ?> me-2 text-primary"></i><?= sanitize($cat['name']) ?></span>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="card border-0 shadow-soft rounded-lg p-3 mb-3">
          <h6 class="fw-bold mb-3">Price Range</h6>
          <form method="GET" action="shop.php">
            <input type="hidden" name="q" value="<?= $search ?>">
            <input type="hidden" name="category" value="<?= $catSlug ?>">
            <div class="mb-2">
              <label class="form-label small">Min Price (৳)</label>
              <input type="number" name="min_price" class="form-control form-control-sm" value="<?= $minPrice ?>">
            </div>
            <div class="mb-3">
              <label class="form-label small">Max Price (৳)</label>
              <input type="number" name="max_price" class="form-control form-control-sm" value="<?= $maxPrice === 99999 ? '' : $maxPrice ?>">
            </div>
            <button class="btn btn-primary btn-sm w-100">Apply Filter</button>
          </form>
        </div>
      </div>

      <!-- PRODUCTS -->
      <div class="col-lg-9">
        <!-- Toolbar -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
          <div>
            <h5 class="mb-0 fw-bold">
              <?= $currentCat ? sanitize($currentCat['name']) : ($search ? 'Results for "' . $search . '"' : 'All Products') ?>
            </h5>
            <small class="text-muted"><?= $total ?> products found</small>
          </div>
          <form method="GET" action="shop.php" class="d-flex gap-2">
            <input type="hidden" name="q" value="<?= $search ?>">
            <input type="hidden" name="category" value="<?= $catSlug ?>">
            <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
              <option value="newest" <?= $sort==='newest'?'selected':'' ?>>Newest First</option>
              <option value="price_asc" <?= $sort==='price_asc'?'selected':'' ?>>Price: Low to High</option>
              <option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price: High to Low</option>
              <option value="popular" <?= $sort==='popular'?'selected':'' ?>>Most Popular</option>
            </select>
          </form>
        </div>

        <?php if($products): ?>
        <div class="row g-3">
          <?php foreach($products as $p): ?>
          <div class="col-6 col-md-4 col-xl-4">
            <?php include '../includes/product-card.php'; ?>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="mt-4">
          <?= paginate($total, $perPage, $page, 'shop.php' . $baseUrl) ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
          <i class="fas fa-search"></i>
          <h5>No products found</h5>
          <p class="text-muted">Try adjusting your search or filters</p>
          <a href="shop.php" class="btn btn-primary">Browse All</a>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
