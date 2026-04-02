<?php
// admin/users.php
$pageTitle = 'Users Management';
require_once 'includes/admin-header.php';

if (isset($_POST['toggle_user'])) {
    $uid = (int)$_POST['user_id'];
    $db->prepare('UPDATE users SET is_active = NOT is_active WHERE id=:id')->execute([':id'=>$uid]);
}

$page = max(1,(int)($_GET['page']??1));
$perPage = 20;
$offset = ($page-1)*$perPage;
$search = sanitize($_GET['q']??'');
$where = $search ? "WHERE name LIKE :q OR email LIKE :q OR phone LIKE :q" : '';
$params = $search ? [':q'=>"%$search%"] : [];

$stmt = $db->prepare("SELECT u.*, COUNT(o.id) AS order_count, COALESCE(SUM(o.total),0) AS total_spent FROM users u LEFT JOIN orders o ON o.user_id=u.id $where GROUP BY u.id ORDER BY u.created_at DESC LIMIT :l OFFSET :off");
foreach($params as $k=>$v) $stmt->bindValue($k,$v);
$stmt->bindValue(':l',$perPage,PDO::PARAM_INT);
$stmt->bindValue(':off',$offset,PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll();

$countStmt = $db->prepare("SELECT COUNT(*) FROM users $where");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Users <span class="badge bg-secondary"><?= $total ?></span></h5>
</div>

<div class="card border-0 shadow-soft mb-4">
  <div class="card-body">
    <form method="GET" class="row g-2">
      <div class="col-md-8"><input type="text" name="q" class="form-control" placeholder="Search by name, email, phone..." value="<?= $search ?>"></div>
      <div class="col-md-4"><button class="btn btn-primary w-100">Search</button></div>
    </form>
  </div>
</div>

<div class="card border-0 shadow-soft">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover admin-table mb-0">
        <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Spent</th><th>Joined</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach($users as $u): ?>
        <tr>
          <td><div class="d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;background:var(--primary);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem"><?= strtoupper(substr($u['name'],0,1)) ?></div>
            <strong><?= sanitize($u['name']) ?></strong>
          </div></td>
          <td><?= sanitize($u['email']) ?></td>
          <td><?= sanitize($u['phone']??'—') ?></td>
          <td><span class="badge bg-info"><?= $u['order_count'] ?></span></td>
          <td><?= formatPrice($u['total_spent']) ?></td>
          <td><small><?= date('d M Y',strtotime($u['created_at'])) ?></small></td>
          <td><span class="badge <?= $u['is_active']?'bg-success':'bg-danger' ?>"><?= $u['is_active']?'Active':'Blocked' ?></span></td>
          <td>
            <form method="POST" style="display:inline">
              <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
              <button type="submit" name="toggle_user" class="btn btn-sm <?= $u['is_active']?'btn-outline-danger':'btn-outline-success' ?>">
                <?= $u['is_active']?'Block':'Unblock' ?>
              </button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= paginate($total,$perPage,$page,'users.php?q='.urlencode($search)) ?>

<?php require_once 'includes/admin-footer.php'; ?>
