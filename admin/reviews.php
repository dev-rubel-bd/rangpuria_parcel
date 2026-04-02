<?php
// admin/reviews.php
$pageTitle = 'Reviews Moderation';
require_once 'includes/admin-header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve'])) {
        $db->prepare('UPDATE reviews SET is_approved=1 WHERE id=:id')->execute([':id'=>(int)$_POST['review_id']]);
    }
    if (isset($_POST['delete_review'])) {
        $db->prepare('DELETE FROM reviews WHERE id=:id')->execute([':id'=>(int)$_POST['review_id']]);
    }
}

$filter = sanitize($_GET['f'] ?? 'pending');
$where  = $filter === 'pending' ? 'WHERE r.is_approved=0' : ($filter === 'approved' ? 'WHERE r.is_approved=1' : '');
$reviews = $db->query("SELECT r.*,u.name AS user_name,p.name AS product_name FROM reviews r
    JOIN users u ON u.id=r.user_id JOIN products p ON p.id=r.product_id
    $where ORDER BY r.created_at DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Reviews <span class="badge bg-secondary"><?= count($reviews) ?></span></h5>
  <div class="btn-group">
    <a href="reviews.php?f=pending" class="btn btn-sm <?= $filter==='pending'?'btn-warning':'btn-outline-warning' ?>">Pending</a>
    <a href="reviews.php?f=approved" class="btn btn-sm <?= $filter==='approved'?'btn-success':'btn-outline-success' ?>">Approved</a>
    <a href="reviews.php?f=all" class="btn btn-sm <?= $filter==='all'?'btn-secondary':'btn-outline-secondary' ?>">All</a>
  </div>
</div>

<div class="card border-0 shadow-soft">
  <div class="card-body p-0">
    <table class="table table-hover admin-table mb-0">
      <thead class="table-light"><tr><th>Product</th><th>User</th><th>Rating</th><th>Comment</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach($reviews as $r): ?>
      <tr>
        <td><strong><?= sanitize($r['product_name']) ?></strong></td>
        <td><?= sanitize($r['user_name']) ?></td>
        <td>
          <span style="color:#FFB800">
            <?php for($i=1;$i<=5;$i++) echo '<i class="fa'.($i<=$r['rating']?'s':'r').' fa-star"></i>'; ?>
          </span>
          <span class="ms-1 small">(<?= $r['rating'] ?>/5)</span>
        </td>
        <td>
          <?php if($r['title']): ?><strong class="d-block"><?= sanitize($r['title']) ?></strong><?php endif; ?>
          <span class="text-muted small"><?= sanitize(substr($r['comment'],0,100)) . (strlen($r['comment'])>100?'...':'') ?></span>
        </td>
        <td><small><?= date('d M Y',strtotime($r['created_at'])) ?></small></td>
        <td><span class="badge <?= $r['is_approved']?'bg-success':'bg-warning text-dark' ?>"><?= $r['is_approved']?'Approved':'Pending' ?></span></td>
        <td>
          <div class="d-flex gap-1">
            <?php if(!$r['is_approved']): ?>
            <form method="POST" style="display:inline">
              <input type="hidden" name="review_id" value="<?= $r['id'] ?>">
              <button type="submit" name="approve" class="btn btn-sm btn-success"><i class="fas fa-check"></i></button>
            </form>
            <?php endif; ?>
            <form method="POST" style="display:inline">
              <input type="hidden" name="review_id" value="<?= $r['id'] ?>">
              <button type="submit" name="delete_review" class="btn btn-sm btn-outline-danger btn-delete"><i class="fas fa-trash"></i></button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if(!$reviews): ?><tr><td colspan="7" class="text-center py-4 text-muted">No reviews found</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once 'includes/admin-footer.php'; ?>
