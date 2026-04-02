<?php
// pages/dashboard.php
require_once '../includes/functions.php';
requireLogin();
$db = getDB();
$stmt = $db->prepare('SELECT * FROM users WHERE id=:id');
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

$orders = getUserOrders($_SESSION['user_id']);
$totalOrders = count($orders);
$totalSpent = array_sum(array_column($orders, 'total'));
$wishStmt = $db->prepare('SELECT COUNT(*) FROM wishlist WHERE user_id=:u');
$wishStmt->execute([':u' => $_SESSION['user_id']]);
$wishCount = $wishStmt->fetchColumn();

// Profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $db->prepare('UPDATE users SET name=:n,phone=:p,address=:a,city=:c WHERE id=:id')
       ->execute([':n'=>$name,':p'=>$phone,':a'=>$address,':c'=>$city,':id'=>$_SESSION['user_id']]);
    $_SESSION['user_name'] = $name;
    setFlash('success', 'Profile updated successfully!');
    header('Location: dashboard.php');
    exit;
}

$pageTitle = 'Dashboard — Rangpuria Parcel';
require_once '../includes/header.php';
?>

<div class="page-breadcrumb">
  <div class="container">
    <nav><ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
      <li class="breadcrumb-item active">My Dashboard</li>
    </ol></nav>
  </div>
</div>

<section class="section py-5">
  <div class="container">
    <?php showFlash(); ?>
    <div class="row g-4">
      <!-- Sidebar -->
      <div class="col-lg-3">
        <div class="card border-0 shadow-soft rounded-lg p-4 text-center mb-3">
          <div class="mb-3">
            <div style="width:80px;height:80px;background:var(--primary);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;margin:0 auto;font-weight:800">
              <?= strtoupper(substr($user['name'], 0, 1)) ?>
            </div>
          </div>
          <h6 class="fw-bold"><?= sanitize($user['name']) ?></h6>
          <small class="text-muted"><?= sanitize($user['email']) ?></small>
        </div>
        <ul class="sidebar-nav">
          <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li>
          <li><a href="orders.php"><i class="fas fa-box"></i>My Orders</a></li>
          <li><a href="wishlist.php"><i class="fas fa-heart"></i>Wishlist</a></li>
          <li><a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
        </ul>
      </div>

      <!-- Main -->
      <div class="col-lg-9">
        <!-- Stats -->
        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <div class="dashboard-card bg-primary-gradient">
              <div class="small opacity-75">Total Orders</div>
              <div class="stat-number"><?= $totalOrders ?></div>
              <i class="fas fa-box" style="position:absolute;right:20px;top:50%;transform:translateY(-50%);font-size:2.5rem;opacity:.2"></i>
            </div>
          </div>
          <div class="col-md-4">
            <div class="dashboard-card bg-success-gradient">
              <div class="small opacity-75">Total Spent</div>
              <div class="stat-number"><?= formatPrice($totalSpent) ?></div>
              <i class="fas fa-money-bill-wave" style="position:absolute;right:20px;top:50%;transform:translateY(-50%);font-size:2.5rem;opacity:.2"></i>
            </div>
          </div>
          <div class="col-md-4">
            <div class="dashboard-card bg-danger-gradient">
              <div class="small opacity-75">Wishlist Items</div>
              <div class="stat-number"><?= $wishCount ?></div>
              <i class="fas fa-heart" style="position:absolute;right:20px;top:50%;transform:translateY(-50%);font-size:2.5rem;opacity:.2"></i>
            </div>
          </div>
        </div>

        <!-- Edit Profile -->
        <div class="card border-0 shadow-soft rounded-lg p-4 mb-4">
          <h6 class="fw-bold mb-4">Edit Profile</h6>
          <form method="POST">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= sanitize($user['name']) ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="tel" name="phone" class="form-control" value="<?= sanitize($user['phone'] ?? '') ?>">
              </div>
              <div class="col-md-8">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="<?= sanitize($user['address'] ?? '') ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" value="<?= sanitize($user['city'] ?? '') ?>">
              </div>
            </div>
            <button type="submit" name="update_profile" class="btn btn-primary mt-3">Save Changes</button>
          </form>
        </div>

        <!-- Recent Orders -->
        <div class="card border-0 shadow-soft rounded-lg p-4">
          <div class="d-flex justify-content-between mb-3">
            <h6 class="fw-bold mb-0">Recent Orders</h6>
            <a href="orders.php" class="btn btn-sm btn-outline-primary">View All</a>
          </div>
          <?php if($orders): ?>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead><tr><th>Order #</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
              <tbody>
              <?php foreach(array_slice($orders, 0, 5) as $o): ?>
              <tr>
                <td><strong><?= sanitize($o['order_number']) ?></strong></td>
                <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                <td><?= formatPrice($o['total']) ?></td>
                <td><span class="order-status-badge status-<?= $o['order_status'] ?>"><?= ucfirst($o['order_status']) ?></span></td>
                <td><a href="order-detail.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-secondary">View</a></td>
              </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php else: ?>
          <div class="empty-state py-4">
            <i class="fas fa-box fa-2x text-muted mb-2"></i>
            <p class="text-muted">No orders yet. <a href="shop.php">Start shopping!</a></p>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
