<?php
// admin/payments.php
$pageTitle = 'Payments';
require_once 'includes/admin-header.php';

$page = max(1,(int)($_GET['page']??1));
$perPage = 20;
$offset = ($page-1)*$perPage;

$payments = $db->prepare("SELECT p.*,o.order_number,o.full_name,o.phone FROM payments p JOIN orders o ON o.id=p.order_id ORDER BY p.created_at DESC LIMIT :l OFFSET :off");
$payments->bindValue(':l',$perPage,PDO::PARAM_INT);
$payments->bindValue(':off',$offset,PDO::PARAM_INT);
$payments->execute();
$payments = $payments->fetchAll();

$total = $db->query('SELECT COUNT(*) FROM payments')->fetchColumn();
$totalRevenue = $db->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='paid'")->fetchColumn();
$pendingAmount = $db->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='pending'")->fetchColumn();
?>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card border-0 shadow-soft p-3">
      <div class="text-muted small">Total Revenue Collected</div>
      <div class="fw-bold fs-4 text-success"><?= formatPrice($totalRevenue) ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 shadow-soft p-3">
      <div class="text-muted small">Pending Amount (COD)</div>
      <div class="fw-bold fs-4 text-warning"><?= formatPrice($pendingAmount) ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 shadow-soft p-3">
      <div class="text-muted small">Total Transactions</div>
      <div class="fw-bold fs-4"><?= $total ?></div>
    </div>
  </div>
</div>

<div class="card border-0 shadow-soft">
  <div class="card-body p-0">
    <table class="table table-hover admin-table mb-0">
      <thead class="table-light"><tr><th>Order #</th><th>Customer</th><th>Method</th><th>Amount</th><th>Status</th><th>bKash #</th><th>Date</th></tr></thead>
      <tbody>
      <?php foreach($payments as $p): ?>
      <tr>
        <td><a href="order-view.php?id=<?= $p['order_id'] ?>" class="fw-bold text-primary"><?= sanitize($p['order_number']) ?></a></td>
        <td>
          <div><?= sanitize($p['full_name']) ?></div>
          <small class="text-muted"><?= sanitize($p['phone']) ?></small>
        </td>
        <td><span class="badge <?= $p['method']==='bkash'?'text-white':'bg-secondary' ?>" style="<?= $p['method']==='bkash'?'background:#E2136E':'' ?>"><?= strtoupper($p['method']) ?></span></td>
        <td><strong><?= formatPrice($p['amount']) ?></strong></td>
        <td><span class="badge <?= $p['status']==='paid'?'bg-success':($p['status']==='failed'?'bg-danger':'bg-warning text-dark') ?>"><?= ucfirst($p['status']) ?></span></td>
        <td><?= $p['bkash_number'] ? sanitize($p['bkash_number']) : '—' ?></td>
        <td><small><?= date('d M Y, g:ia',strtotime($p['created_at'])) ?></small></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= paginate($total,$perPage,$page,'payments.php') ?>

<?php require_once 'includes/admin-footer.php'; ?>
