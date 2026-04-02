<?php
// admin/index.php — Admin Dashboard
$pageTitle = 'Dashboard';
require_once 'includes/admin-header.php';

// Stats
$totalOrders   = $db->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$totalRevenue  = $db->query('SELECT COALESCE(SUM(total),0) FROM orders WHERE order_status != "cancelled"')->fetchColumn();
$totalUsers    = $db->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalProducts = $db->query('SELECT COUNT(*) FROM products')->fetchColumn();
$pendingCount  = $db->query('SELECT COUNT(*) FROM orders WHERE order_status="pending"')->fetchColumn();
$deliveredCount= $db->query('SELECT COUNT(*) FROM orders WHERE order_status="delivered"')->fetchColumn();

// Recent orders
$recentOrders = $db->query('SELECT o.*, u.name AS user_name FROM orders o LEFT JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC LIMIT 8')->fetchAll();

// Revenue last 7 days (for chart)
$revenueChart = $db->query('
    SELECT DATE(created_at) AS day, COALESCE(SUM(total),0) AS rev
    FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) AND order_status != "cancelled"
    GROUP BY DATE(created_at) ORDER BY day
')->fetchAll();
$chartLabels = json_encode(array_column($revenueChart, 'day'));
$chartData   = json_encode(array_column($revenueChart, 'rev'));

// Top products
$topProducts = $db->query('SELECT p.name, SUM(oi.quantity) AS sold, SUM(oi.total) AS revenue
    FROM order_items oi JOIN products p ON p.id=oi.product_id
    GROUP BY oi.product_id ORDER BY sold DESC LIMIT 5')->fetchAll();

// Orders by status
$orderStats = $db->query('SELECT order_status, COUNT(*) AS cnt FROM orders GROUP BY order_status')->fetchAll();
$statusColors = ['pending'=>'#FFB800','confirmed'=>'#3B82F6','processing'=>'#8B5CF6','shipped'=>'#F97316','delivered'=>'#22C55E','cancelled'=>'#EF4444'];
?>

<!-- STAT CARDS -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="admin-stat-card bg-primary-gradient">
      <div class="small opacity-75 mb-1">Total Orders</div>
      <div class="h3 fw-bold mb-0"><?= number_format($totalOrders) ?></div>
      <div class="small opacity-75 mt-1"><?= $pendingCount ?> pending</div>
      <i class="fas fa-shopping-bag stat-icon"></i>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="admin-stat-card bg-success-gradient">
      <div class="small opacity-75 mb-1">Total Revenue</div>
      <div class="h3 fw-bold mb-0"><?= formatPrice($totalRevenue) ?></div>
      <div class="small opacity-75 mt-1"><?= $deliveredCount ?> delivered</div>
      <i class="fas fa-money-bill-wave stat-icon"></i>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="admin-stat-card bg-navy-gradient">
      <div class="small opacity-75 mb-1">Total Users</div>
      <div class="h3 fw-bold mb-0"><?= number_format($totalUsers) ?></div>
      <div class="small opacity-75 mt-1">Registered customers</div>
      <i class="fas fa-users stat-icon"></i>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="admin-stat-card bg-purple-gradient">
      <div class="small opacity-75 mb-1">Total Products</div>
      <div class="h3 fw-bold mb-0"><?= number_format($totalProducts) ?></div>
      <div class="small opacity-75 mt-1">Active listings</div>
      <i class="fas fa-box-open stat-icon"></i>
    </div>
  </div>
</div>

<div class="row g-4 mb-4">
  <!-- Revenue Chart -->
  <div class="col-lg-8">
    <div class="card border-0 shadow-soft h-100">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Revenue (Last 7 Days)</h6>
        <canvas id="revenueChart" height="90"></canvas>
      </div>
    </div>
  </div>
  <!-- Order Status Donut -->
  <div class="col-lg-4">
    <div class="card border-0 shadow-soft h-100">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Orders by Status</h6>
        <canvas id="statusChart" height="180"></canvas>
        <div class="mt-3">
          <?php foreach($orderStats as $s): ?>
          <div class="d-flex justify-content-between small mb-1">
            <span><span class="me-1" style="color:<?= $statusColors[$s['order_status']] ?? '#999' ?>">●</span><?= ucfirst($s['order_status']) ?></span>
            <strong><?= $s['cnt'] ?></strong>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- Recent Orders -->
  <div class="col-lg-8">
    <div class="card border-0 shadow-soft">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="fw-bold mb-0">Recent Orders</h6>
          <a href="orders.php" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="table-responsive">
          <table class="table table-hover admin-table mb-0">
            <thead class="table-light"><tr>
              <th>Order #</th><th>Customer</th><th>Amount</th><th>Payment</th><th>Status</th><th></th>
            </tr></thead>
            <tbody>
            <?php foreach($recentOrders as $o): ?>
            <tr>
              <td><strong class="text-primary"><?= sanitize($o['order_number']) ?></strong></td>
              <td><?= sanitize($o['full_name']) ?></td>
              <td><?= formatPrice($o['total']) ?></td>
              <td><span class="badge <?= $o['payment_method']==='bkash'?'text-white':'bg-secondary' ?>" style="<?= $o['payment_method']==='bkash'?'background:#E2136E':'' ?>"><?= strtoupper($o['payment_method']) ?></span></td>
              <td><span class="order-status-badge status-<?= $o['order_status'] ?>"><?= ucfirst($o['order_status']) ?></span></td>
              <td><a href="order-view.php?id=<?= $o['id'] ?>" class="btn btn-xs btn-outline-secondary btn-sm">View</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Top Products -->
  <div class="col-lg-4">
    <div class="card border-0 shadow-soft">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Top Selling Products</h6>
        <?php foreach($topProducts as $i => $tp): ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill" style="background:var(--primary);min-width:24px"><?= $i+1 ?></span>
            <div class="small fw-semibold" style="max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= sanitize($tp['name']) ?></div>
          </div>
          <div class="text-end">
            <div class="small fw-bold"><?= $tp['sold'] ?> sold</div>
            <div class="text-muted" style="font-size:.75rem"><?= formatPrice($tp['revenue']) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if(!$topProducts): ?><p class="text-muted text-center">No sales data yet</p><?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php
$extraScript = <<<JS
<script>
// Revenue Chart
new Chart(document.getElementById('revenueChart'), {
  type: 'line',
  data: {
    labels: {$chartLabels},
    datasets: [{
      label: 'Revenue (৳)',
      data: {$chartData},
      borderColor: '#FF6B00',
      backgroundColor: 'rgba(255,107,0,0.1)',
      fill: true,
      tension: 0.4,
      pointBackgroundColor: '#FF6B00',
      pointRadius: 5
    }]
  },
  options: { responsive:true, plugins:{ legend:{display:false} }, scales:{ y:{ beginAtZero:true } } }
});

// Status Donut
const statusData = <?= json_encode(array_column($orderStats,'cnt')) ?>;
const statusLabels = <?= json_encode(array_map(fn($s) => ucfirst($s['order_status']), $orderStats)) ?>;
const statusColors = ['#FFB800','#3B82F6','#8B5CF6','#F97316','#22C55E','#EF4444'];
new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: {
    labels: statusLabels,
    datasets: [{ data: statusData, backgroundColor: statusColors, borderWidth: 2 }]
  },
  options: { responsive:true, plugins:{ legend:{display:false} }, cutout:'70%' }
});
</script>
JS;
require_once 'includes/admin-footer.php';
?>
