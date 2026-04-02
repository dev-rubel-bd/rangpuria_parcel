<?php
// admin/coupons.php
$pageTitle = 'Coupons Management';
require_once 'includes/admin-header.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_coupon'])) {
        $code    = strtoupper(sanitize($_POST['code']));
        $type    = sanitize($_POST['type']);
        $value   = (float)$_POST['value'];
        $min     = (float)($_POST['min_order']??0);
        $max_uses= (int)($_POST['max_uses']??100);
        $expires = sanitize($_POST['expires_at']);
        $active  = isset($_POST['is_active'])?1:0;

        if (isset($_POST['coupon_id']) && $_POST['coupon_id']) {
            $db->prepare('UPDATE coupons SET code=:c,type=:t,value=:v,min_order=:m,max_uses=:mx,expires_at=:e,is_active=:a WHERE id=:id')
               ->execute([':c'=>$code,':t'=>$type,':v'=>$value,':m'=>$min,':mx'=>$max_uses,':e'=>$expires?:null,':a'=>$active,':id'=>(int)$_POST['coupon_id']]);
            $msg = 'success|Coupon updated.';
        } else {
            $db->prepare('INSERT INTO coupons (code,type,value,min_order,max_uses,expires_at,is_active) VALUES (:c,:t,:v,:m,:mx,:e,:a)')
               ->execute([':c'=>$code,':t'=>$type,':v'=>$value,':m'=>$min,':mx'=>$max_uses,':e'=>$expires?:null,':a'=>$active]);
            $msg = 'success|Coupon created.';
        }
    }
    if (isset($_POST['delete_coupon'])) {
        $db->prepare('DELETE FROM coupons WHERE id=:id')->execute([':id'=>(int)$_POST['coupon_id']]);
        $msg = 'success|Coupon deleted.';
    }
}

$coupons = $db->query('SELECT * FROM coupons ORDER BY created_at DESC')->fetchAll();
[$msgType,$msgText] = $msg ? explode('|',$msg,2) : [null,null];
?>

<?php if($msgText): ?>
<div class="alert alert-<?= $msgType==='success'?'success':'danger' ?> alert-auto alert-dismissible fade show">
  <?= $msgText ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Coupons</h5>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#couponModal">
    <i class="fas fa-plus me-2"></i>Add Coupon
  </button>
</div>

<div class="card border-0 shadow-soft">
  <div class="card-body p-0">
    <table class="table table-hover admin-table mb-0">
      <thead class="table-light"><tr><th>Code</th><th>Type</th><th>Value</th><th>Min Order</th><th>Used/Max</th><th>Expires</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach($coupons as $c): ?>
      <tr>
        <td><code class="fs-6 fw-bold"><?= sanitize($c['code']) ?></code></td>
        <td><span class="badge bg-info"><?= ucfirst($c['type']) ?></span></td>
        <td><?= $c['type']==='percent' ? $c['value'].'%' : formatPrice($c['value']) ?></td>
        <td><?= formatPrice($c['min_order']) ?></td>
        <td>
          <div class="progress" style="height:6px;width:80px;display:inline-block;vertical-align:middle">
            <div class="progress-bar bg-primary" style="width:<?= min(100,$c['used_count']/$c['max_uses']*100) ?>%"></div>
          </div>
          <span class="ms-2 small"><?= $c['used_count'] ?>/<?= $c['max_uses'] ?></span>
        </td>
        <td><?= $c['expires_at'] ? date('d M Y',strtotime($c['expires_at'])) : '—' ?></td>
        <td><span class="badge <?= $c['is_active']?'bg-success':'bg-secondary' ?>"><?= $c['is_active']?'Active':'Inactive' ?></span></td>
        <td>
          <div class="d-flex gap-1">
            <button class="btn btn-sm btn-outline-primary edit-coupon-btn"
              data-id="<?= $c['id'] ?>" data-code="<?= sanitize($c['code']) ?>"
              data-type="<?= $c['type'] ?>" data-value="<?= $c['value'] ?>"
              data-min="<?= $c['min_order'] ?>" data-max="<?= $c['max_uses'] ?>"
              data-expires="<?= $c['expires_at'] ?>" data-active="<?= $c['is_active'] ?>"
              data-bs-toggle="modal" data-bs-target="#couponModal"><i class="fas fa-edit"></i></button>
            <form method="POST" style="display:inline">
              <input type="hidden" name="coupon_id" value="<?= $c['id'] ?>">
              <button type="submit" name="delete_coupon" class="btn btn-sm btn-outline-danger btn-delete"><i class="fas fa-trash"></i></button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Coupon Modal -->
<div class="modal fade" id="couponModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="couponModalTitle">Add Coupon</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="coupon_id" id="couponId">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Coupon Code *</label>
              <input type="text" name="code" id="couponCode" class="form-control text-uppercase" required placeholder="e.g. SAVE20">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Type *</label>
              <select name="type" id="couponType" class="form-select">
                <option value="percent">Percentage (%)</option>
                <option value="fixed">Fixed Amount (৳)</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Value *</label>
              <input type="number" name="value" id="couponValue" class="form-control" step="0.01" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Min Order (৳)</label>
              <input type="number" name="min_order" id="couponMin" class="form-control" value="0">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Max Uses</label>
              <input type="number" name="max_uses" id="couponMaxUses" class="form-control" value="100">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Expires On</label>
              <input type="date" name="expires_at" id="couponExpires" class="form-control">
            </div>
            <div class="col-12">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" id="couponActive" checked>
                <label class="form-check-label" for="couponActive">Active</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" name="save_coupon" class="btn btn-primary" id="couponSubmitBtn">Add Coupon</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.edit-coupon-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    document.getElementById('couponModalTitle').textContent = 'Edit Coupon';
    document.getElementById('couponSubmitBtn').textContent = 'Update Coupon';
    document.getElementById('couponId').value = this.dataset.id;
    document.getElementById('couponCode').value = this.dataset.code;
    document.getElementById('couponType').value = this.dataset.type;
    document.getElementById('couponValue').value = this.dataset.value;
    document.getElementById('couponMin').value = this.dataset.min;
    document.getElementById('couponMaxUses').value = this.dataset.max;
    document.getElementById('couponExpires').value = this.dataset.expires;
    document.getElementById('couponActive').checked = this.dataset.active == 1;
  });
});
</script>

<?php require_once 'includes/admin-footer.php'; ?>
