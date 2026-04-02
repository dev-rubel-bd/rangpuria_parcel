<?php
// admin/orders.php
$pageTitle = 'Orders Management';
require_once 'includes/admin-header.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id     = (int)$_POST['order_id'];
    $order_status = sanitize($_POST['order_status']);
    $payment_status = sanitize($_POST['payment_status']);
    $db->prepare('UPDATE orders SET order_status=:os,payment_status=:ps WHERE id=:id')
       ->execute([':os'=>$order_status, ':ps'=>$payment_status, ':id'=>$order_id]);
    // Also update payments table
    if ($payment_status === 'paid') {
        $db->prepare("UPDATE payments SET status='paid',paid_at=NOW() WHERE order_id=:id")->execute([':id'=>$order_id]);
    }
    $msg = 'success|Order status updated.';
}

$statusFilter  = sanitize($_GET['status'] ?? '');
$payFilter     = sanitize($_GET['pay'] ?? '');
$search        = sanitize($_GET['q'] ?? '');
$page          = max(1, (int)($_GET['page'] ?? 1));
$perPage       = 15;
$offset        = ($page-1)*$perPage;

$where  = ['1=1'];
$params = [];
if ($statusFilter) { $where[] = 'o.order_status=:s'; $params[':s'] = $statusFilter; }
if ($payFilter)    { $where[] = 'o.payment_status=:p'; $params[':p'] = $payFilter; }
if ($search)       { $where[] = '(o.order_number LIKE :q OR o.full_name LIKE :q OR o.phone LIKE :q)'; $params[':q'] = "%$search%"; }

$sql = 'SELECT o.* FROM orders o WHERE '.implode(' AND ',$where).' ORDER BY o.created_at DESC LIMIT :l OFFSET :o';
$stmt = $db->prepare($sql);
foreach($params as $k=>$v) $stmt->bindValue($k,$v);
$stmt->bindValue(':l',$perPage,PDO::PARAM_INT);
$stmt->bindValue(':o',$offset,PDO::PARAM_INT);
$stmt->execute();
$orders = $stmt->fetchAll();

$countStmt = $db->prepare('SELECT COUNT(*) FROM orders o WHERE '.implode(' AND ',$where));
$countStmt->execute($params);
$total = $countStmt->fetchColumn();

[$msgType,$msgText] = $msg ? explode('|',$msg,2) : [null,null];
$statuses = ['pending','confirmed','processing','shipped','delivered','cancelled'];
?>

<?php if($msgText): ?>
<div class="alert alert-<?= $msgType==='success'?'success':'danger' ?> alert-auto alert-dismissible fade show">
  <?= $msgText ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Orders <span class="badge bg-secondary"><?= $total ?></span></h5>
</div>

<!-- Filters -->
<div class="card border-0 shadow-soft mb-4">
  <div class="card-body">
    <form method="GET" class="row g-2">
      <div class="col-md-4">
        <input type="text" name="q" class="form-control" placeholder="Order#, name, phone..." value="<?= $search ?>">
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select">
          <option value="">All Statuses</option>
          <?php foreach($statuses as $s): ?>
            <option value="<?= $s ?>" <?= $statusFilter===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <select name="pay" class="form-select">
          <option value="">All Payments</option>
          <option value="pending" <?= $payFilter==='pending'?'selected':'' ?>>Pending</option>
          <option value="paid" <?= $payFilter==='paid'?'selected':'' ?>>Paid</option>
        </select>
      </div>
      <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
      </div>
    </form>
  </div>
</div>

<div class="card border-0 shadow-soft">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover admin-table mb-0">
        <thead class="table-light">
          <tr><th>Order #</th><th>Customer</th><th>Total</th><th>Payment</th><th>Order Status</th><th>Date</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach($orders as $o): ?>
        <tr>
          <td><strong class="text-primary"><?= sanitize($o['order_number']) ?></strong></td>
          <td>
            <div class="fw-semibold"><?= sanitize($o['full_name']) ?></div>
            <small class="text-muted"><?= sanitize($o['phone']) ?></small>
          </td>
          <td><strong><?= formatPrice($o['total']) ?></strong></td>
          <td>
            <div><span class="badge <?= $o['payment_method']==='bkash'?'text-white':'bg-secondary' ?>" style="<?= $o['payment_method']==='bkash'?'background:#E2136E':'' ?>"><?= strtoupper($o['payment_method']) ?></span></div>
            <span class="badge <?= $o['payment_status']==='paid'?'bg-success':'bg-warning text-dark' ?>"><?= ucfirst($o['payment_status']) ?></span>
          </td>
          <td><span class="order-status-badge status-<?= $o['order_status'] ?>"><?= ucfirst($o['order_status']) ?></span></td>
          <td><small><?= date('d M Y, g:ia', strtotime($o['created_at'])) ?></small></td>
          <td>
            <button class="btn btn-sm btn-primary edit-order-btn"
              data-id="<?= $o['id'] ?>"
              data-status="<?= $o['order_status'] ?>"
              data-pay="<?= $o['payment_status'] ?>"
              data-bs-toggle="modal" data-bs-target="#orderModal">
              <i class="fas fa-edit me-1"></i>Update
            </button>
            <a href="order-view.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-secondary ms-1">
              <i class="fas fa-eye"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if(!$orders): ?>
        <tr><td colspan="7" class="text-center py-4 text-muted">No orders found</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= paginate($total,$perPage,$page,'orders.php?q='.urlencode($search).'&status='.urlencode($statusFilter).'&pay='.urlencode($payFilter)) ?>

<!-- Status Update Modal -->
<div class="modal fade" id="orderModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Update Order Status</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="order_id" id="orderId">
          <div class="mb-3">
            <label class="form-label fw-semibold">Order Status</label>
            <select name="order_status" id="orderStatus" class="form-select">
              <?php foreach($statuses as $s): ?>
                <option value="<?= $s ?>"><?= ucfirst($s) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Payment Status</label>
            <select name="payment_status" id="payStatus" class="form-select">
              <option value="pending">Pending</option>
              <option value="paid">Paid</option>
              <option value="failed">Failed</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.edit-order-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    document.getElementById('orderId').value = this.dataset.id;
    document.getElementById('orderStatus').value = this.dataset.status;
    document.getElementById('payStatus').value = this.dataset.pay;
  });
});
</script>

<?php require_once 'includes/admin-footer.php'; ?>
