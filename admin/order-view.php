<?php
// admin/order-view.php
$pageTitle = 'Order Details';
require_once 'includes/admin-header.php';

$id    = (int)($_GET['id'] ?? 0);
$order = $db->prepare('SELECT * FROM orders WHERE id=:id');
$order->execute([':id' => $id]);
$order = $order->fetch();
if (!$order) { echo '<div class="alert alert-danger">Order not found.</div>'; require_once 'includes/admin-footer.php'; exit; }

$items = getOrderItems($id);
$payment = $db->prepare('SELECT * FROM payments WHERE order_id=:o');
$payment->execute([':o' => $id]);
$payment = $payment->fetch();
?>

<div class="mb-3">
  <a href="orders.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back to Orders</a>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <!-- Order Items -->
    <div class="card border-0 shadow-soft mb-4">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Order Items</h6>
        <div class="table-responsive">
          <table class="table admin-table mb-0">
            <thead class="table-light"><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead>
            <tbody>
            <?php foreach($items as $item): ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <img src="<?= productImage($item['product_image']) ?>" style="width:45px;height:45px;object-fit:cover;border-radius:8px" onerror="this.style.display='none'">
                  <span class="fw-semibold"><?= sanitize($item['product_name']) ?></span>
                </div>
              </td>
              <td><?= formatPrice($item['price']) ?></td>
              <td><?= $item['quantity'] ?></td>
              <td><strong><?= formatPrice($item['total']) ?></strong></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light">
              <tr><td colspan="3" class="text-end fw-bold">Subtotal:</td><td><?= formatPrice($order['subtotal']) ?></td></tr>
              <?php if($order['discount'] > 0): ?>
              <tr><td colspan="3" class="text-end fw-bold text-success">Discount:</td><td class="text-success">- <?= formatPrice($order['discount']) ?></td></tr>
              <?php endif; ?>
              <tr><td colspan="3" class="text-end fw-bold">Shipping:</td><td><?= formatPrice($order['shipping']) ?></td></tr>
              <tr><td colspan="3" class="text-end fw-bold fs-5">Total:</td><td class="fw-bold fs-5 text-primary"><?= formatPrice($order['total']) ?></td></tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <!-- Order Info -->
    <div class="card border-0 shadow-soft mb-3">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Order Information</h6>
        <p class="mb-1"><strong>Order #:</strong> <span class="text-primary"><?= sanitize($order['order_number']) ?></span></p>
        <p class="mb-1"><strong>Date:</strong> <?= date('d M Y, g:ia', strtotime($order['created_at'])) ?></p>
        <p class="mb-1"><strong>Status:</strong> <span class="order-status-badge status-<?= $order['order_status'] ?>"><?= ucfirst($order['order_status']) ?></span></p>
        <p class="mb-1"><strong>Payment:</strong>
          <span class="badge <?= $order['payment_method']==='bkash'?'text-white':'bg-secondary' ?>" style="<?= $order['payment_method']==='bkash'?'background:#E2136E':'' ?>"><?= strtoupper($order['payment_method']) ?></span>
          <span class="badge <?= $order['payment_status']==='paid'?'bg-success':'bg-warning text-dark' ?>"><?= ucfirst($order['payment_status']) ?></span>
        </p>
        <?php if($order['coupon_code']): ?>
        <p class="mb-1"><strong>Coupon:</strong> <code><?= sanitize($order['coupon_code']) ?></code></p>
        <?php endif; ?>
        <?php if($order['notes']): ?>
        <p class="mb-0"><strong>Notes:</strong> <?= sanitize($order['notes']) ?></p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Customer -->
    <div class="card border-0 shadow-soft mb-3">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Customer Details</h6>
        <p class="mb-1"><strong><?= sanitize($order['full_name']) ?></strong></p>
        <p class="mb-1"><i class="fas fa-phone me-1 text-muted"></i><?= sanitize($order['phone']) ?></p>
        <?php if($order['email']): ?><p class="mb-1"><i class="fas fa-envelope me-1 text-muted"></i><?= sanitize($order['email']) ?></p><?php endif; ?>
        <p class="mb-0"><i class="fas fa-map-marker-alt me-1 text-muted"></i><?= sanitize($order['address']) ?>, <?= sanitize($order['city']) ?>, <?= sanitize($order['district']) ?></p>
      </div>
    </div>

    <!-- Update Status -->
    <div class="card border-0 shadow-soft">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Update Status</h6>
        <form method="POST" action="orders.php">
          <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
          <div class="mb-3">
            <select name="order_status" class="form-select">
              <?php foreach(['pending','confirmed','processing','shipped','delivered','cancelled'] as $s): ?>
                <option value="<?= $s ?>" <?= $order['order_status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <select name="payment_status" class="form-select">
              <option value="pending" <?= $order['payment_status']==='pending'?'selected':'' ?>>Payment Pending</option>
              <option value="paid" <?= $order['payment_status']==='paid'?'selected':'' ?>>Paid</option>
              <option value="failed" <?= $order['payment_status']==='failed'?'selected':'' ?>>Failed</option>
            </select>
          </div>
          <button type="submit" name="update_status" class="btn btn-primary w-100">Update Order</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/admin-footer.php'; ?>
